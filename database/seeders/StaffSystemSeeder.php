<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\StaffSchedule;
use App\Models\StaffSpecialization;
use Illuminate\Support\Facades\Hash;

class StaffSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 2 Staff Members
        $staff = [
            [
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'email' => 'maria.santos@kderma.com',
                'birth_date' => '1990-03-15',
                'specializations' => ['facial_treatments', 'anti_aging', 'acne_treatment'],
                'primary_specialization' => 'facial_treatments',
                'days_off' => ['tuesday', 'wednesday'],
            ],
            [
                'first_name' => 'Dr. Sofia',
                'last_name' => 'Martinez',
                'email' => 'sofia.martinez@kderma.com',
                'birth_date' => '1985-09-12',
                'specializations' => ['medical_procedures', 'laser_therapy', 'consultation'],
                'primary_specialization' => 'medical_procedures',
                'days_off' => ['thursday', 'friday'],
            ],
        ];

        foreach ($staff as $staffData) {
            // Create staff user
            $staffUser = User::create([
                'first_name' => $staffData['first_name'],
                'last_name' => $staffData['last_name'],
                'email' => $staffData['email'],
                'birth_date' => $staffData['birth_date'],
                'password' => Hash::make('password123'),
                'role' => 'nurse',
                'mobile_number' => '09' . rand(100000000, 999999999),
                'gender' => 'female',
                'address' => 'Manila, Philippines',
                'email_verified_at' => now(),
            ]);

            // Create specializations
            foreach ($staffData['specializations'] as $specialization) {
                StaffSpecialization::create([
                    'staff_id' => $staffUser->id,
                    'specialization' => $specialization,
                    'proficiency_level' => $specialization === $staffData['primary_specialization'] ? 'expert' : 'advanced',
                    'is_primary' => $specialization === $staffData['primary_specialization'],
                ]);
            }

            // Create weekly schedule
            $daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            
            foreach ($daysOfWeek as $day) {
                $isDayOff = in_array($day, $staffData['days_off']);
                
                // Weekend schedule - full team works
                if (in_array($day, ['saturday', 'sunday'])) {
                    StaffSchedule::create([
                        'staff_id' => $staffUser->id,
                        'day_of_week' => $day,
                        'start_time' => '09:00',
                        'end_time' => '18:00',
                        'is_available' => true,
                        'notes' => 'Weekend coverage - full team scheduled',
                    ]);
                } else {
                    // Weekday schedule
                    StaffSchedule::create([
                        'staff_id' => $staffUser->id,
                        'day_of_week' => $day,
                        'start_time' => $isDayOff ? null : '09:00',
                        'end_time' => $isDayOff ? null : '18:00',
                        'is_available' => !$isDayOff,
                        'notes' => $isDayOff ? 'Scheduled day off' : 'Regular working hours',
                    ]);
                }
            }
        }

        $this->command->info('Staff system seeded successfully!');
        $this->command->info('Created 2 staff members with schedules and specializations.');
        $this->command->info('Weekend coverage: All staff work Saturday and Sunday (9 AM - 6 PM)');
        $this->command->info('Each staff member has 2 days off per week during weekdays.');
    }
}
