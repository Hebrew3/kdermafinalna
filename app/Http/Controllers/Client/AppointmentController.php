<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentBookedMail;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Display a listing of client's appointments.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->clientAppointments()->with(['service', 'staff']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
                             ->orderBy('appointment_time', 'desc')
                             ->paginate(10);

        // Get upcoming appointments
        $upcomingAppointments = Auth::user()->clientAppointments()
            ->with(['service', 'staff'])
            ->upcoming()
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(3)
            ->get();

        return view('appointments.index', compact('appointments', 'upcomingAppointments'));
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create(Request $request)
    {
        $services = Service::active()->orderBy('name')->get();
        $staff = User::whereIn('role', ['nurse', 'aesthetician'])->orderBy('first_name')->get();

        // Pre-select service if provided
        $selectedService = null;
        if ($request->has('service')) {
            $selectedService = Service::active()->find($request->service);
        }

        return view('appointments.create', compact('services', 'staff', 'selectedService'));
    }

    /**
     * Store a newly created appointment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'nullable|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'priority' => 'nullable|in:normal,urgent',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if the selected time slot is available
        $existingAppointment = Appointment::where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->when($request->staff_id, function($query, $staffId) {
                return $query->where('staff_id', $staffId);
            })
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'appointment_time' => 'This time slot is already booked. Please choose a different time.'
            ])->withInput();
        }

        $service = Service::with('assignedStaff')->findOrFail($request->service_id);

        if ($request->filled('staff_id')) {
            $staffMember = User::where('id', $request->staff_id)
                ->whereIn('role', ['nurse', 'aesthetician'])
                ->firstOrFail();

            if ($service->assignedStaff->isNotEmpty() && !$service->assignedStaff->contains('id', $staffMember->id)) {
                return back()->withErrors([
                    'staff_id' => 'Selected staff is not assigned to this service.',
                ])->withInput();
            }

            if (! $staffMember->isAvailableAt($request->appointment_date, $request->appointment_time)) {
                return back()->withErrors([
                    'staff_id' => 'Selected staff is not available for the chosen date and time.',
                ])->withInput();
            }
        }

        $appointment = Appointment::create([
            'client_id' => Auth::id(),
            'service_id' => $request->service_id,
            'staff_id' => $request->staff_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'total_amount' => $service->price,
            'priority' => $request->priority ?? 'normal',
            'client_notes' => $request->notes,
            'status' => 'pending', // Client bookings start as pending
        ]);

        // Send booking confirmation email to the client
        $client = Auth::user();
        if ($client && $client->email) {
            Mail::to($client->email)->send(new AppointmentBookedMail($appointment));
        }

        return redirect()->route('appointments.show', $appointment)
                        ->with('success', 'Appointment booked successfully! We will confirm your appointment shortly.');
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        // Ensure the appointment belongs to the authenticated client
        if ($appointment->client_id !== Auth::id()) {
            abort(403, 'Unauthorized access to appointment.');
        }

        $appointment->load(['service', 'staff']);
        return view('appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified appointment.
     */
    public function edit(Appointment $appointment)
    {
        // Ensure the appointment belongs to the authenticated client
        if ($appointment->client_id !== Auth::id()) {
            abort(403, 'Unauthorized access to appointment.');
        }

        // Only allow editing of pending or confirmed appointments that are in the future
        if (!$appointment->canBeRescheduled()) {
            return redirect()->route('appointments.show', $appointment)
                           ->with('error', 'This appointment cannot be rescheduled.');
        }

        $services = Service::active()->orderBy('name')->get();
        $staff = User::whereIn('role', ['nurse', 'aesthetician'])->orderBy('first_name')->get();

        return view('appointments.edit', compact('appointment', 'services', 'staff'));
    }

    /**
     * Update the specified appointment.
     */
    public function update(Request $request, Appointment $appointment)
    {
        // Ensure the appointment belongs to the authenticated client
        if ($appointment->client_id !== Auth::id()) {
            abort(403, 'Unauthorized access to appointment.');
        }

        // Only allow editing of pending or confirmed appointments that are in the future
        if (!$appointment->canBeRescheduled()) {
            return redirect()->route('appointments.show', $appointment)
                           ->with('error', 'This appointment cannot be rescheduled.');
        }

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'nullable|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'client_notes' => 'nullable|string|max:500',
        ]);

        // Check if the selected time slot is available (excluding current appointment)
        $existingAppointment = Appointment::where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('id', '!=', $appointment->id)
            ->when($request->staff_id, function($query, $staffId) {
                return $query->where('staff_id', $staffId);
            })
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'appointment_time' => 'This time slot is already booked. Please choose a different time.'
            ])->withInput();
        }

        $service = Service::findOrFail($request->service_id);

        $appointment->update([
            'service_id' => $request->service_id,
            'staff_id' => $request->staff_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'total_amount' => $service->price,
            'client_notes' => $request->client_notes,
            'status' => 'pending', // Reset to pending when rescheduled
            'confirmed_at' => null,
        ]);

        return redirect()->route('appointments.show', $appointment)
                        ->with('success', 'Appointment rescheduled successfully! We will confirm your new appointment time.');
    }

    /**
     * Cancel the specified appointment.
     */
    public function cancel(Request $request, Appointment $appointment)
    {
        // Ensure the appointment belongs to the authenticated client
        if ($appointment->client_id !== Auth::id()) {
            abort(403, 'Unauthorized access to appointment.');
        }

        // Only allow cancellation of appointments that can be cancelled
        if (!$appointment->canBeCancelled()) {
            return redirect()->route('appointments.show', $appointment)
                           ->with('error', 'This appointment cannot be cancelled.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:255',
        ]);

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        return redirect()->route('appointments.index')
                        ->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Store client feedback for a completed appointment.
     */
    public function storeFeedback(Request $request, Appointment $appointment)
    {
        if ($appointment->client_id !== Auth::id()) {
            abort(403, 'Unauthorized access to appointment.');
        }

        if ($appointment->status !== 'completed') {
            return back()->with('error', 'You can only leave feedback for completed appointments.');
        }

        $request->validate([
            'client_rating' => 'required|integer|min:1|max:5',
            'client_feedback' => 'nullable|string|max:1000',
        ]);

        $appointment->update([
            'client_rating' => $request->client_rating,
            'client_feedback' => $request->client_feedback,
        ]);

        return back()->with('success', 'Thank you for your feedback!');
    }

    /**
     * Get available time slots for a specific date and service.
     */
    public function getAvailableTimeSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'nullable|exists:users,id',
        ]);

        $date = $request->date;
        $serviceId = $request->service_id;
        $staffId = $request->staff_id;

        // Get service to determine required specialization
        $service = Service::with('assignedStaff')->findOrFail($serviceId);
        $duration = $service->duration; // in minutes
        $requiredSpecialization = $this->mapCategoryToSpecialization($service->category);
        $assignedStaffIds = $service->assignedStaff->pluck('id');

        // Debug: Log service and specialization info
        \Log::info('getAvailableTimeSlots - Service info:', [
            'service_id' => $serviceId,
            'service_name' => $service->name,
            'service_category' => $service->category,
            'required_specialization' => $requiredSpecialization,
            'date' => $date
        ]);

        // Get the day of week for schedule checking
        $dayOfWeek = date('l', strtotime($date));
        
        // Get all staff schedules for this day to determine actual working hours
        $staffSchedules = \App\Models\StaffSchedule::where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->get();
            
        // Debug: Log staff schedules for the day
        \Log::info('Staff schedules for day:', [
            'day_of_week' => $dayOfWeek,
            'schedules_count' => $staffSchedules->count(),
            'schedules' => $staffSchedules->map(function($schedule) {
                return [
                    'staff_id' => $schedule->staff_id,
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time
                ];
            })
        ]);

        // If no staff schedules found, use default business hours
        if ($staffSchedules->isEmpty()) {
            \Log::warning('No staff schedules found for day, using default hours', ['day' => $dayOfWeek]);
            $businessStart = Carbon::parse('09:00');
            $businessEnd = Carbon::parse('18:00');
        } else {
            // Use the earliest start time and latest end time from all staff schedules
            $earliestStart = $staffSchedules->min('start_time');
            $latestEnd = $staffSchedules->max('end_time');
            
            // Handle both H:i and H:i:s formats
            $businessStart = strlen($earliestStart) > 5 ?
                Carbon::createFromFormat('H:i:s', $earliestStart) :
                Carbon::createFromFormat('H:i', $earliestStart);
                
            $businessEnd = strlen($latestEnd) > 5 ?
                Carbon::createFromFormat('H:i:s', $latestEnd) :
                Carbon::createFromFormat('H:i', $latestEnd);
            
            \Log::info('Calculated business hours from staff schedules:', [
                'earliest_start' => $earliestStart,
                'latest_end' => $latestEnd,
                'business_start' => $businessStart->format('H:i'),
                'business_end' => $businessEnd->format('H:i')
            ]);
        }

        // Generate all possible time slots
        $timeSlots = [];
        $current = $businessStart->copy();

        while ($current->copy()->addMinutes($duration)->lte($businessEnd)) {
            $timeSlots[] = $current->format('H:i');
            $current->addMinutes(30); // 30-minute intervals
        }

        // Get booked appointments for the date with their durations
        $bookedAppointments = Appointment::where('appointment_date', $date)
            ->when($staffId, function($query, $staffId) {
                return $query->where('staff_id', $staffId);
            })
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->with('service')
            ->get();

        // Generate all blocked time slots considering service duration
        $blockedSlots = [];
        foreach ($bookedAppointments as $appointment) {
            try {
                // Handle both H:i and H:i:s formats for appointment_time
                $appointmentTime = $appointment->appointment_time;
                $startTime = strlen($appointmentTime) > 5 ?
                    Carbon::createFromFormat('H:i:s', $appointmentTime) :
                    Carbon::createFromFormat('H:i', $appointmentTime);

                $serviceDuration = $appointment->service->duration ?? 60; // Default to 60 minutes
                $endTime = $startTime->copy()->addMinutes($serviceDuration);

                // Block all 30-minute intervals that overlap with this appointment
                $current = $startTime->copy();
                while ($current->lt($endTime)) {
                    $blockedSlots[] = $current->format('H:i');
                    $current->addMinutes(30);
                }
            } catch (\Exception $e) {
                // Log the error but continue processing other appointments
                \Log::warning('Error processing appointment time: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                    'appointment_time' => $appointment->appointment_time
                ]);
                continue;
            }
        }

        $blockedSlots = array_unique($blockedSlots);

        // If specific staff requested, check their availability
        if ($staffId) {
            $staff = User::whereIn('role', ['nurse', 'aesthetician'])->find($staffId);

            if (!$staff) {
                return response()->json([
                    'error' => 'Invalid staff selection.',
                    'message' => 'Selected staff member could not be found or is not authorized.',
                ], 422);
            }

            if ($assignedStaffIds->isNotEmpty() && !$assignedStaffIds->contains($staff->id)) {
                return response()->json([
                    'error' => 'Staff not assigned to service.',
                    'message' => 'Please select a staff member assigned to this service.',
                ], 422);
            }

            $availableSlots = array_filter($timeSlots, function($time) use ($staff, $date, $blockedSlots) {
                return $staff->isAvailableAt($date, $time) && !in_array($time, $blockedSlots);
            });
        } else {
            // Find available staff for each time slot (restricted to service-assigned staff when applicable)
            $availableSlots = [];
            foreach ($timeSlots as $time) {
                // Skip if this time slot is blocked
                if (in_array($time, $blockedSlots)) {
                    continue;
                }

                // Get all staff first to check specializations
                $allStaffQuery = User::whereIn('role', ['nurse', 'aesthetician'])
                    ->with('staffSpecializations');

                if ($assignedStaffIds->isNotEmpty()) {
                    $allStaffQuery->whereIn('id', $assignedStaffIds);
                }

                $allStaff = $allStaffQuery->get();
                
                // Debug: Log all staff and their specializations
                \Log::info('All staff and specializations:', [
                    'total_staff' => $allStaff->count(),
                    'staff_details' => $allStaff->map(function($staff) {
                        return [
                            'id' => $staff->id,
                            'name' => $staff->name,
                            'specializations' => $staff->staffSpecializations->pluck('specialization')->toArray()
                        ];
                    })
                ]);

                $availableStaff = User::whereIn('role', ['nurse', 'aesthetician'])
                    ->when($assignedStaffIds->isNotEmpty(), function($query) use ($assignedStaffIds) {
                        $query->whereIn('id', $assignedStaffIds);
                    })
                    ->when($assignedStaffIds->isEmpty() && $requiredSpecialization, function($query) use ($requiredSpecialization) {
                        $query->whereHas('staffSpecializations', function($innerQuery) use ($requiredSpecialization) {
                            $innerQuery->where('specialization', $requiredSpecialization);
                        });
                    })
                    ->get()
                    ->filter(function($staff) use ($date, $time) {
                        $isAvailable = $staff->isAvailableAt($date, $time);
                        \Log::info('Staff availability check:', [
                            'staff_id' => $staff->id,
                            'staff_name' => $staff->name,
                            'date' => $date,
                            'time' => $time,
                            'is_available' => $isAvailable
                        ]);
                        return $isAvailable;
                    });

                // If no staff found with specialization, try all staff (fallback)
                if ($availableStaff->isEmpty()) {
                    \Log::info('No staff found with required specialization, trying all staff as fallback');
                    $availableStaff = User::whereIn('role', ['nurse', 'aesthetician'])
                        ->when($assignedStaffIds->isNotEmpty(), function($query) use ($assignedStaffIds) {
                            $query->whereIn('id', $assignedStaffIds);
                        })
                        ->get()
                        ->filter(function($staff) use ($date, $time) {
                            $isAvailable = $staff->isAvailableAt($date, $time);
                            \Log::info('Staff availability check (fallback):', [
                                'staff_id' => $staff->id,
                                'staff_name' => $staff->name,
                                'date' => $date,
                                'time' => $time,
                                'is_available' => $isAvailable
                            ]);
                            return $isAvailable;
                        });
                }

                \Log::info('Available staff for time slot:', [
                    'time' => $time,
                    'available_staff_count' => $availableStaff->count(),
                    'available_staff' => $availableStaff->pluck('name')->toArray()
                ]);

                if ($availableStaff->count() > 0) {
                    $availableSlots[] = $time;
                }
            }
        }

        // Format time slots for the frontend
        $formattedSlots = array_map(function($time) {
            return [
                'time' => $time,
                'formatted_time' => date('g:i A', strtotime($time))
            ];
        }, array_values($availableSlots));

        // Debug: Log final results
        \Log::info('getAvailableTimeSlots - Final results:', [
            'total_possible_slots' => count($timeSlots),
            'blocked_slots' => count($blockedSlots),
            'available_slots' => count($formattedSlots),
            'available_times' => array_column($formattedSlots, 'time'),
            'business_hours' => $businessStart->format('H:i') . ' - ' . $businessEnd->format('H:i')
        ]);

        return response()->json([
            'timeSlots' => $formattedSlots,
            'available_slots' => array_column($formattedSlots, 'time'),
            'total_slots' => count($timeSlots),
            'blocked_slots' => count($blockedSlots),
            'service_duration' => $duration,
            'required_specialization' => $requiredSpecialization,
        ]);
    }

    /**
     * Get available staff for a specific date.
     */
    public function getAvailableStaff(Request $request)
    {
        try {
            $request->validate([
                'date' => 'required|date|after_or_equal:today',
                'service_id' => 'required|exists:services,id',
                'time' => 'nullable|date_format:H:i',
            ]);

            $date = $request->date;
            $serviceId = $request->service_id;
            $time = $request->time;

            // Get service to determine required specialization
            $service = Service::with('assignedStaff')->findOrFail($serviceId);

            $requiredSpecialization = $this->mapCategoryToSpecialization($service->category);

            // Get day of week for schedule checking (match enum casing)
            $dayOfWeek = date('l', strtotime($date));

            // Get all staff with the required specialization who are available on this day
            $assignedStaffIds = $service->assignedStaff->pluck('id');

            $staffQuery = User::whereIn('role', ['nurse', 'aesthetician'])
                ->whereHas('staffSchedules', function($query) use ($dayOfWeek) {
                    $query->where('day_of_week', $dayOfWeek)
                          ->where('is_available', true);
                })
                ->whereDoesntHave('staffUnavailabilities', function($query) use ($date) {
                    $query->where('unavailable_date', $date)
                          ->where(function($q) {
                              $q->whereNull('start_time')
                                ->orWhere(function($subQ) {
                                    $subQ->where('start_time', '<=', '00:00')
                                         ->where('end_time', '>=', '23:59');
                                });
                          });
                })
                ->with(['staffSchedules' => function($query) use ($dayOfWeek) {
                    $query->where('day_of_week', $dayOfWeek);
                }])
                ->orderBy('first_name');

            if ($assignedStaffIds->isNotEmpty()) {
                $staffQuery->whereIn('id', $assignedStaffIds);
            } elseif ($requiredSpecialization) {
                $staffQuery->whereHas('staffSpecializations', function($query) use ($requiredSpecialization) {
                    $query->where('specialization', $requiredSpecialization);
                });
            }

            $availableStaff = $staffQuery->get()
                ->map(function($staff) use ($date, $time) {
                    $schedule = $staff->staffSchedules->first();
                    $isAvailable = $time
                        ? $staff->isAvailableAt($date, $time)
                        : $staff->isAvailableOnDate($date);
                    return [
                        'id' => $staff->id,
                        'first_name' => $staff->first_name,
                        'last_name' => $staff->last_name,
                        'name' => $staff->name,
                        'specialization' => $staff->getPrimarySpecialization()?->specialization ?? 'General',
                        'schedule' => $schedule ? [
                            'start_time' => $schedule->start_time,
                            'end_time' => $schedule->end_time,
                            'formatted_hours' => $schedule->formatted_hours
                        ] : null,
                        'is_available' => $isAvailable,
                    ];
                })
                ->filter(function($staff) {
                    return $staff['is_available'];
                })
                ->values();

            return response()->json([
                'staff' => $availableStaff,
                'available_staff' => $availableStaff,
                'date' => $date,
                'day_of_week' => $dayOfWeek,
                'required_specialization' => $requiredSpecialization,
                'service_name' => $service->name,
                'assigned_staff_only' => $assignedStaffIds->isNotEmpty(),
                'requested_time' => $time,
            ]);
        } catch (\Exception $e) {
            \Log::error('getAvailableStaff error: ' . $e->getMessage(), [
                'date' => $date,
                'service_id' => $serviceId,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to load available staff',
                'message' => $e->getMessage(),
                'available_staff' => [],
                'staff' => [],
            ], 500);
        }
    }

    /**
     * Map a service category to its corresponding staff specialization slug.
     */
    private function mapCategoryToSpecialization(?string $category): ?string
    {
        if (!$category) {
            return null;
        }

        $mapping = [
            'facial' => 'facial_treatments',
            'consultation' => 'consultation',
            'laser' => 'laser_therapy',
            'peel' => 'facial_treatments',
            'injection' => 'medical_procedures',
            'medical' => 'medical_procedures',
            'body' => 'body_treatments',
            'anti_aging' => 'anti_aging',
            'acne' => 'acne_treatment',
        ];

        return $mapping[$category] ?? $category;
    }
}
