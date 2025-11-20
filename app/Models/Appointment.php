<?php

namespace App\Models;

use App\Mail\AppointmentStatusUpdatedMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'service_id',
        'staff_id',
        'appointment_number',
        'appointment_date',
        'appointment_time',
        'status',
        'total_amount',
        'payment_status',
        'notes',
        'client_notes',
        'staff_notes',
        'reminder_sent',
        'confirmed_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
        'client_rating',
        'client_feedback',
        'admin_feedback_reply',
        'admin_feedback_replied_at',
        'walkin_customer_name',
        'walkin_customer_email',
        'walkin_customer_phone',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'string',
        'total_amount' => 'decimal:2',
        'reminder_sent' => 'array',
        'confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'client_rating' => 'integer',
        'admin_feedback_replied_at' => 'datetime',
    ];

    /**
     * Determine if the appointment has client feedback.
     */
    public function hasClientFeedback(): bool
    {
        return !is_null($this->client_rating) || !empty($this->client_feedback);
    }

    /**
     * Determine if an admin has replied to client feedback.
     */
    public function hasAdminFeedbackReply(): bool
    {
        return !empty($this->admin_feedback_reply);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($appointment) {
            if (empty($appointment->appointment_number)) {
                $appointment->appointment_number = self::generateAppointmentNumber();
            }
        });

        static::updating(function ($appointment) {
            if ($appointment->isDirty('status')) {
                $originalStatus = $appointment->getOriginal('status');
                $client = $appointment->client;

                if ($client && $client->email) {
                    Mail::to($client->email)->send(new AppointmentStatusUpdatedMail($appointment, $originalStatus));
                }
            }
        });
    }

    /**
     * Generate a unique appointment number.
     */
    public static function generateAppointmentNumber(): string
    {
        $prefix = 'KD';
        $date = now()->format('Ymd');
        
        // Get the last appointment number for today
        $lastAppointment = self::where('appointment_number', 'like', $prefix . $date . '%')
            ->orderBy('appointment_number', 'desc')
            ->first();

        if ($lastAppointment) {
            $lastNumber = (int) substr($lastAppointment->appointment_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the client that owns the appointment.
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Check if this is a walk-in customer appointment.
     */
    public function isWalkIn(): bool
    {
        return is_null($this->client_id);
    }

    /**
     * Get customer name (registered client or walk-in).
     */
    public function getCustomerNameAttribute(): string
    {
        if ($this->client) {
            return $this->client->name;
        }
        return $this->walkin_customer_name ?? 'Walk-in Customer';
    }

    /**
     * Get customer email (registered client or walk-in).
     */
    public function getCustomerEmailAttribute(): ?string
    {
        if ($this->client) {
            return $this->client->email;
        }
        return $this->walkin_customer_email;
    }

    /**
     * Get customer phone (registered client or walk-in).
     */
    public function getCustomerPhoneAttribute(): ?string
    {
        if ($this->client) {
            return $this->client->mobile_number;
        }
        return $this->walkin_customer_phone;
    }

    /**
     * Get the service for this appointment (primary service - for backward compatibility).
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get all services for this appointment (many-to-many).
     */
    public function services()
    {
        return $this->belongsToMany(Service::class, 'appointment_services')
                    ->withPivot('price')
                    ->withTimestamps();
    }

    /**
     * Get the staff member assigned to this appointment.
     */
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /**
     * Get the formatted appointment date and time.
     */
    public function getFormattedDateTimeAttribute(): string
    {
        try {
            // Handle various time formats safely
            if (empty($this->appointment_time)) {
                return $this->appointment_date->format('M d, Y') . ' at TBD';
            }

            // Try different time formats
            $timeFormats = ['H:i:s', 'H:i', 'h:i A', 'h:i:s A'];
            $time = null;
            
            foreach ($timeFormats as $format) {
                try {
                    $time = Carbon::createFromFormat($format, $this->appointment_time);
                    break;
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($time) {
                return $this->appointment_date->format('M d, Y') . ' at ' . $time->format('g:i A');
            } else {
                // Fallback: try to parse as string
                return $this->appointment_date->format('M d, Y') . ' at ' . $this->appointment_time;
            }
        } catch (\Exception $e) {
            // Ultimate fallback
            return $this->appointment_date->format('M d, Y') . ' at ' . ($this->appointment_time ?? 'TBD');
        }
    }

    /**
     * Get the formatted total amount.
     */
    public function getFormattedTotalAttribute(): string
    {
        return '₱' . number_format($this->total_amount, 2);
    }

    /**
     * Get the status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-blue-100 text-blue-800',
            'in_progress' => 'bg-purple-100 text-purple-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'no_show' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get the payment status badge color.
     */
    public function getPaymentStatusColorAttribute(): string
    {
        return match($this->payment_status) {
            'unpaid' => 'bg-red-100 text-red-800',
            'partial' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            'refunded' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Check if appointment can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && 
               $this->appointment_date->isFuture();
    }

    /**
     * Check if appointment can be rescheduled.
     */
    public function canBeRescheduled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']) && 
               $this->appointment_date->isFuture();
    }

    /**
     * Scope a query to only include appointments for a specific date.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('appointment_date', $date);
    }

    /**
     * Scope a query to only include appointments with specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include upcoming appointments.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->toDateString());
    }

    /**
     * Scope a query to only include past appointments.
     */
    public function scopePast($query)
    {
        return $query->where('appointment_date', '<', now()->toDateString());
    }

    /**
     * Scope a query to filter by client.
     */
    public function scopeForClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    /**
     * Scope a query to filter by staff.
     */
    public function scopeForStaff($query, $staffId)
    {
        return $query->where('staff_id', $staffId);
    }
}
