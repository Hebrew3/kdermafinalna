<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class StaffScheduleController extends Controller
{
    /**
     * Display staff schedules.
     */
    public function index()
    {
        $staff = User::whereIn('role', ['nurse', 'aesthetician'])
            ->with(['staffSchedules' => function($query) {
                $query->orderByRaw("FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
            }])
            ->orderBy('first_name')
            ->get();

        // Use capitalized day names to match the enum in the staff_schedules table
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.staff-schedule.index', compact('staff', 'daysOfWeek'));
    }

    /**
     * Show the form for editing staff schedules.
     */
    public function edit(User $staff)
    {
        $staff->load('staffSchedules');
        // Use capitalized day names to match the enum in the staff_schedules table
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        // Ensure all days have a schedule record (idempotent)
        foreach ($daysOfWeek as $day) {
            $existing = $staff->staffSchedules->where('day_of_week', $day)->first();

            StaffSchedule::updateOrCreate(
                [
                    'staff_id' => $staff->id,
                    'day_of_week' => $day,
                ],
                [
                    'is_available' => $existing ? (bool) $existing->is_available : false,
                ]
            );
        }

        // Reload with complete schedules collection
        $staff->load('staffSchedules');

        return view('admin.staff-schedule.edit', compact('staff', 'daysOfWeek'));
    }

    /**
     * Update staff schedules.
     */
    public function update(Request $request, User $staff)
    {
        $request->validate([
            'schedules' => 'required|array',
            // Use capitalized day names to match the enum in the staff_schedules table
            'schedules.*.day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'schedules.*.is_available' => 'boolean',
            'schedules.*.start_time' => 'nullable|date_format:H:i',
            'schedules.*.end_time' => 'nullable|date_format:H:i|after:schedules.*.start_time',
            'schedules.*.notes' => 'nullable|string|max:500',
        ]);

        foreach ($request->schedules as $scheduleData) {
            $isAvailable = !empty($scheduleData['is_available']);

            StaffSchedule::updateOrCreate(
                [
                    'staff_id' => $staff->id,
                    'day_of_week' => $scheduleData['day_of_week'],
                ],
                [
                    'is_available' => $isAvailable,
                    'start_time' => $isAvailable ? ($scheduleData['start_time'] ?? null) : null,
                    'end_time' => $isAvailable ? ($scheduleData['end_time'] ?? null) : null,
                    'notes' => $scheduleData['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.staff-schedule.index')
                        ->with('success', "Schedule updated for {$staff->full_name}.");
    }

    /**
     * Bulk update schedules for weekend coverage.
     */
    public function updateWeekendCoverage(Request $request)
    {
        $request->validate([
            'weekend_start_time' => 'required|date_format:H:i',
            'weekend_end_time' => 'required|date_format:H:i|after:weekend_start_time',
        ]);

        $staff = User::whereIn('role', ['nurse', 'aesthetician'])->get();

        foreach ($staff as $staffMember) {
            // Update Saturday and Sunday schedules (capitalized to match enum)
            foreach (['Saturday', 'Sunday'] as $day) {
                StaffSchedule::updateOrCreate(
                    [
                        'staff_id' => $staffMember->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'is_available' => true,
                        'start_time' => $request->weekend_start_time,
                        'end_time' => $request->weekend_end_time,
                        'notes' => 'Weekend coverage - full team scheduled',
                    ]
                );
            }
        }

        return redirect()->route('admin.staff-schedule.index')
                        ->with('success', 'Weekend coverage updated for all staff members.');
    }

    /**
     * Get staff availability for a specific date.
     */
    public function getAvailability(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'specialization' => 'nullable|string',
        ]);

        $date = $request->date;
        // Use capitalized day name (Monday, Tuesday, ...) to match enum
        $dayOfWeek = date('l', strtotime($date));
        $specialization = $request->specialization;

        $query = User::whereIn('role', ['nurse', 'aesthetician'])
            ->whereHas('staffSchedules', function($q) use ($dayOfWeek) {
                $q->where('day_of_week', $dayOfWeek)
                  ->where('is_available', true)
                  ->whereNotNull('start_time')
                  ->whereNotNull('end_time');
            })
            ->whereDoesntHave('staffUnavailabilities', function($q) use ($date) {
                $q->where('unavailable_date', $date);
            });

        if ($specialization) {
            $query->whereHas('staffSpecializations', function($q) use ($specialization) {
                $q->where('specialization', $specialization);
            });
        }

        $availableStaff = $query->with(['staffSchedules' => function($q) use ($dayOfWeek) {
            $q->where('day_of_week', $dayOfWeek);
        }, 'staffSpecializations'])->get();

        return response()->json([
            'available_staff' => $availableStaff->map(function($staff) {
                $schedule = $staff->staffSchedules->first();
                return [
                    'id' => $staff->id,
                    'name' => $staff->full_name,
                    'working_hours' => $schedule ? $schedule->formatted_hours : 'N/A',
                    'specializations' => $staff->getSpecializations(),
                    'primary_specialization' => $staff->getPrimarySpecialization()?->specialization,
                ];
            }),
            'date' => $date,
            'day_of_week' => $dayOfWeek,
        ]);
    }
}
