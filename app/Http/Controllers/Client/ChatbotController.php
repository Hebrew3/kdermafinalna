<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use App\Models\Service;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ChatbotController extends Controller
{
    /**
     * Display the chatbot interface.
     */
    public function index()
    {
        $conversation = ChatbotConversation::getOrCreateForClient(Auth::id());
        $messages = $conversation->recentMessages(20);

        // If this is a new conversation, send welcome message
        if ($messages->isEmpty()) {
            $this->sendWelcomeMessage($conversation);
            $messages = $conversation->recentMessages(20);
        }

        return view('client.chatbot.index', compact('conversation', 'messages'));
    }

    /**
     * Send a message to the chatbot.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'conversation_id' => 'required|exists:chatbot_conversations,id',
        ]);

        $conversation = ChatbotConversation::findOrFail($request->conversation_id);
        
        // Ensure the conversation belongs to the authenticated user
        if ($conversation->client_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Create client message
        $clientMessage = ChatbotMessage::createClientMessage(
            $conversation->id,
            $request->message
        );

        // Update conversation activity
        $conversation->updateActivity();

        // Generate bot response
        $botResponse = $this->generateBotResponse($request->message, $conversation);

        return response()->json([
            'success' => true,
            'client_message' => [
                'id' => $clientMessage->id,
                'message' => $clientMessage->message,
                'sender_type' => $clientMessage->sender_type,
                'formatted_time' => $clientMessage->formatted_time,
            ],
            'bot_message' => [
                'id' => $botResponse->id,
                'message' => $botResponse->message,
                'sender_type' => $botResponse->sender_type,
                'message_type' => $botResponse->message_type,
                'message_data' => $botResponse->message_data,
                'formatted_time' => $botResponse->formatted_time,
            ],
        ]);
    }

    /**
     * Get conversation messages.
     */
    public function getMessages($conversationId)
    {
        $conversation = ChatbotConversation::findOrFail($conversationId);
        
        if ($conversation->client_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $messages = $conversation->recentMessages(50);

        return response()->json([
            'messages' => $messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_type' => $message->sender_type,
                    'message_type' => $message->message_type,
                    'message_data' => $message->message_data,
                    'formatted_time' => $message->formatted_time,
                ];
            }),
        ]);
    }

    /**
     * Send welcome message to new conversation.
     */
    private function sendWelcomeMessage($conversation)
    {
        $user = Auth::user();
        $welcomeMessage = "Hello {$user->first_name}! 👋 Welcome to K-Derma's virtual assistant. I'm here to help you with:\n\n" .
            "🌟 Treatment recommendations\n" .
            "📅 Appointment scheduling\n" .
            "💡 Skincare advice\n" .
            "❓ General inquiries\n\n" .
            "How can I assist you today?";

        ChatbotMessage::createBotMessage(
            $conversation->id,
            $welcomeMessage,
            'text'
        );
    }

    /**
     * Generate bot response based on user message.
     */
    private function generateBotResponse($userMessage, $conversation)
    {
        $message = strtolower(trim($userMessage));
        $client = $conversation->client;

        // Analyze intent and generate appropriate response
        if ($this->containsKeywords($message, ['appointment', 'book', 'schedule', 'reserve'])) {
            return $this->handleAppointmentInquiry($conversation, $message);
        } elseif ($this->containsKeywords($message, ['treatment', 'service', 'facial', 'laser', 'peel'])) {
            return $this->handleTreatmentInquiry($conversation, $message);
        } elseif ($this->containsKeywords($message, ['price', 'cost', 'how much', 'pricing'])) {
            return $this->handlePricingInquiry($conversation, $message);
        } elseif ($this->containsKeywords($message, ['recommend', 'suggest', 'advice', 'help', 'skin'])) {
            return $this->handleRecommendationRequest($conversation, $message);
        } elseif ($this->containsKeywords($message, ['hello', 'hi', 'hey', 'good morning', 'good afternoon'])) {
            return $this->handleGreeting($conversation);
        } elseif ($this->containsKeywords($message, ['hours', 'open', 'time', 'when'])) {
            return $this->handleBusinessHours($conversation);
        } elseif ($this->containsKeywords($message, ['location', 'address', 'where'])) {
            return $this->handleLocationInquiry($conversation);
        } else {
            return $this->handleGeneralInquiry($conversation, $message);
        }
    }

    /**
     * Check if message contains specific keywords.
     */
    private function containsKeywords($message, $keywords)
    {
        foreach ($keywords as $keyword) {
            if (strpos($message, strtolower($keyword)) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Handle appointment-related inquiries.
     */
    private function handleAppointmentInquiry($conversation, $message)
    {
        $client = $conversation->client;
        $upcomingAppointments = $client->clientAppointments()
            ->upcoming()
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $response = "I'd be happy to help you with appointment scheduling! 📅\n\n";
        
        if ($upcomingAppointments > 0) {
            $response .= "I see you have {$upcomingAppointments} upcoming appointment(s). ";
        }

        $response .= "You can:\n" .
            "• Book a new appointment\n" .
            "• View your existing appointments\n" .
            "• Reschedule or cancel appointments\n\n" .
            "Would you like me to show you our available services or help you book directly?";

        $quickReplies = [
            ['text' => 'View Services', 'action' => 'view_services'],
            ['text' => 'Book Now', 'action' => 'book_appointment'],
            ['text' => 'My Appointments', 'action' => 'view_appointments'],
        ];

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'quick_reply',
            ['quick_replies' => $quickReplies]
        );
    }

    /**
     * Handle treatment/service inquiries.
     */
    private function handleTreatmentInquiry($conversation, $message)
    {
        // Get popular services
        $popularServices = Service::active()
            ->withCount(['appointments' => function($query) {
                $query->where('status', 'completed');
            }])
            ->orderBy('appointments_count', 'desc')
            ->limit(3)
            ->get();

        $response = "We offer a wide range of professional skincare treatments! ✨\n\n";
        $response .= "Here are our most popular services:\n\n";

        $serviceData = [];
        foreach ($popularServices as $service) {
            $response .= "🌟 **{$service->name}**\n";
            $response .= "   {$service->formatted_price} • {$service->formatted_duration}\n";
            $response .= "   {$service->short_description}\n\n";
            
            $serviceData[] = [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $service->formatted_price,
                'duration' => $service->formatted_duration,
                'description' => $service->short_description,
            ];
        }

        $response .= "Would you like to learn more about any of these treatments or see our full service menu?";

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'recommendation',
            [
                'services' => $serviceData,
                'quick_replies' => [
                    ['text' => 'All Services', 'action' => 'view_all_services'],
                    ['text' => 'Get Recommendation', 'action' => 'get_recommendation'],
                ]
            ]
        );
    }

    /**
     * Handle pricing inquiries.
     */
    private function handlePricingInquiry($conversation, $message)
    {
        $services = Service::active()->orderBy('price')->get();
        
        $response = "Here's our pricing information: 💰\n\n";
        
        $priceRanges = [
            'Basic Treatments' => $services->where('price', '<=', 2000),
            'Premium Treatments' => $services->where('price', '>', 2000)->where('price', '<=', 5000),
            'Luxury Treatments' => $services->where('price', '>', 5000),
        ];

        foreach ($priceRanges as $category => $categoryServices) {
            if ($categoryServices->count() > 0) {
                $response .= "**{$category}:**\n";
                foreach ($categoryServices->take(3) as $service) {
                    $response .= "• {$service->name}: {$service->formatted_price}\n";
                }
                $response .= "\n";
            }
        }

        $response .= "Prices may vary based on specific needs. Would you like to book a consultation for a personalized quote?";

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'text',
            [
                'quick_replies' => [
                    ['text' => 'Book Consultation', 'action' => 'book_consultation'],
                    ['text' => 'View All Prices', 'action' => 'view_services'],
                ]
            ]
        );
    }

    /**
     * Handle recommendation requests.
     */
    private function handleRecommendationRequest($conversation, $message)
    {
        $client = $conversation->client;
        
        // Get client's appointment history for personalized recommendations
        $pastAppointments = $client->clientAppointments()
            ->with('service')
            ->where('status', 'completed')
            ->orderBy('appointment_date', 'desc')
            ->limit(5)
            ->get();

        $response = "I'd love to help you find the perfect treatment! 💫\n\n";

        if ($pastAppointments->count() > 0) {
            $response .= "Based on your previous appointments, I can see you've enjoyed:\n";
            foreach ($pastAppointments->take(2) as $appointment) {
                $response .= "• {$appointment->service->name}\n";
            }
            $response .= "\n";
        }

        $response .= "To give you the best recommendations, could you tell me:\n\n";
        $response .= "🎯 What are your main skin concerns?\n";
        $response .= "⏰ How much time do you have for treatment?\n";
        $response .= "💰 What's your budget range?\n\n";
        $response .= "Or I can show you treatments based on popular choices for your age group!";

        $quickReplies = [
            ['text' => 'Acne Treatment', 'action' => 'recommend_acne'],
            ['text' => 'Anti-Aging', 'action' => 'recommend_antiaging'],
            ['text' => 'Skin Brightening', 'action' => 'recommend_brightening'],
            ['text' => 'General Maintenance', 'action' => 'recommend_maintenance'],
        ];

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'recommendation',
            ['quick_replies' => $quickReplies]
        );
    }

    /**
     * Handle greeting messages.
     */
    private function handleGreeting($conversation)
    {
        $greetings = [
            "Hello! Great to see you again! 😊",
            "Hi there! How can I help you today? 👋",
            "Hey! Ready for some skincare magic? ✨",
            "Good to see you! What can I do for you? 🌟",
        ];

        $response = $greetings[array_rand($greetings)] . "\n\n";
        $response .= "I'm here to help with appointments, treatment recommendations, or any questions you might have!";

        return ChatbotMessage::createBotMessage($conversation->id, $response);
    }

    /**
     * Handle business hours inquiry.
     */
    private function handleBusinessHours($conversation)
    {
        $response = "Our business hours are: 🕐\n\n";
        $response .= "**Monday - Friday:** 9:00 AM - 7:00 PM\n";
        $response .= "**Saturday - Sunday:** 9:00 AM - 6:00 PM\n\n";
        $response .= "We're open 7 days a week to serve you better! Would you like to book an appointment?";

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'text',
            [
                'quick_replies' => [
                    ['text' => 'Book Appointment', 'action' => 'book_appointment'],
                    ['text' => 'View Services', 'action' => 'view_services'],
                ]
            ]
        );
    }

    /**
     * Handle location inquiry.
     */
    private function handleLocationInquiry($conversation)
    {
        $response = "You can find us at: 📍\n\n";
        $response .= "**K-Derma Aesthetic Clinic**\n";
        $response .= "123 Beauty Street, Makati City\n";
        $response .= "Metro Manila, Philippines\n\n";
        $response .= "We're easily accessible by public transport and have parking available. Need directions or want to book an appointment?";

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'text',
            [
                'quick_replies' => [
                    ['text' => 'Get Directions', 'action' => 'get_directions'],
                    ['text' => 'Book Appointment', 'action' => 'book_appointment'],
                ]
            ]
        );
    }

    /**
     * Handle general inquiries.
     */
    private function handleGeneralInquiry($conversation, $message)
    {
        $responses = [
            "That's a great question! Let me help you with that. 🤔",
            "I understand you're looking for information. Here's what I can help with: 💡",
            "Thanks for reaching out! I'm here to assist you. 😊",
        ];

        $response = $responses[array_rand($responses)] . "\n\n";
        $response .= "I can help you with:\n";
        $response .= "• 📅 Booking appointments\n";
        $response .= "• 🌟 Treatment recommendations\n";
        $response .= "• 💰 Pricing information\n";
        $response .= "• 🕐 Business hours & location\n";
        $response .= "• 💡 Skincare advice\n\n";
        $response .= "What would you like to know more about?";

        $quickReplies = [
            ['text' => 'Book Appointment', 'action' => 'book_appointment'],
            ['text' => 'View Services', 'action' => 'view_services'],
            ['text' => 'Get Recommendations', 'action' => 'get_recommendation'],
            ['text' => 'Contact Info', 'action' => 'contact_info'],
        ];

        return ChatbotMessage::createBotMessage(
            $conversation->id,
            $response,
            'quick_reply',
            ['quick_replies' => $quickReplies]
        );
    }
}
