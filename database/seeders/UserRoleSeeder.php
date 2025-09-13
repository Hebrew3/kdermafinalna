<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Users
        User::firstOrCreate(
            ['email' => 'admin@kderma.com'],
            [
                'first_name' => 'Admin',
                'middle_name' => null,
                'last_name' => 'User',
                'gender' => 'other',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'mobile_number' => '+1-800-ADMIN-01',
                'address' => '1 Admin Plaza, Management District, K-Derma City, KD 10001',
                'birth_date' => '1980-01-01',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'sarah.admin@kderma.com'],
            [
                'first_name' => 'Sarah',
                'middle_name' => 'Marie',
                'last_name' => 'Johnson',
                'gender' => 'female',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'mobile_number' => '+1-555-ADM-2001',
                'address' => '456 Executive Way, Suite 200, Business District, KD 10002',
                'birth_date' => '1985-03-15',
                'email_verified_at' => now(),
            ]
        );

        // Create Staff Users
        User::firstOrCreate(
            ['email' => 'staff@kderma.com'],
            [
                'first_name' => 'Staff',
                'middle_name' => null,
                'last_name' => 'Member',
                'gender' => 'other',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'mobile_number' => '+1-555-STAF-001',
                'address' => '123 Clinic Street, Medical District, KD 20001',
                'birth_date' => '1990-05-10',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'emily.staff@kderma.com'],
            [
                'first_name' => 'Emily',
                'middle_name' => 'Rose',
                'last_name' => 'Chen',
                'gender' => 'female',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'mobile_number' => '+1-555-THER-002',
                'address' => '789 Wellness Avenue, Apt 4B, Treatment Center, KD 20002',
                'birth_date' => '1988-08-22',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'michael.staff@kderma.com'],
            [
                'first_name' => 'Michael',
                'middle_name' => 'Antonio',
                'last_name' => 'Rodriguez',
                'gender' => 'male',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'mobile_number' => '+1-555-SPEC-003',
                'address' => '321 Professional Blvd, Unit 15, Specialist Quarter, KD 20003',
                'birth_date' => '1987-11-03',
                'email_verified_at' => now(),
            ]
        );

        // Create Client Users
        User::firstOrCreate(
            ['email' => 'client@kderma.com'],
            [
                'first_name' => 'Client',
                'middle_name' => null,
                'last_name' => 'User',
                'gender' => 'other',
                'password' => Hash::make('password'),
                'role' => 'client',
                'mobile_number' => '+1-555-CLIE-001',
                'address' => '100 Main Street, Residential Area, KD 30001',
                'birth_date' => '1992-07-20',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'jessica.client@kderma.com'],
            [
                'first_name' => 'Jessica',
                'middle_name' => 'Lynn',
                'last_name' => 'Williams',
                'gender' => 'female',
                'password' => Hash::make('password'),
                'role' => 'client',
                'mobile_number' => '+1-555-JESS-002',
                'address' => '245 Oak Drive, Suburbia Heights, KD 30002',
                'birth_date' => '1991-04-18',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'david.client@kderma.com'],
            [
                'first_name' => 'David',
                'middle_name' => 'James',
                'last_name' => 'Brown',
                'gender' => 'male',
                'password' => Hash::make('password'),
                'role' => 'client',
                'mobile_number' => '+1-555-DAVE-003',
                'address' => '678 Pine Lane, Garden District, KD 30003',
                'birth_date' => '1989-12-05',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'lisa.client@kderma.com'],
            [
                'first_name' => 'Lisa',
                'middle_name' => 'Marie',
                'last_name' => 'Davis',
                'gender' => 'female',
                'password' => Hash::make('password'),
                'role' => 'client',
                'mobile_number' => '+1-555-LISA-004',
                'address' => '432 Maple Court, Downtown Plaza, KD 30004',
                'birth_date' => '1993-09-12',
                'email_verified_at' => now(),
            ]
        );
    }
}
