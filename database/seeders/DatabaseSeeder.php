<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Patient;
use App\Models\Trip;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dispatcher Admin
        $dispatcher = User::create([
            'name' => 'Dispatch Lead',
            'email' => 'dispatch@manaohana.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '808-555-0100',
        ]);

        // 2. The Two Drivers
        $driver1 = User::create([
            'name' => 'Koa Mitchell (Driver 1)',
            'email' => 'driver1@manaohana.com',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'phone' => '808-555-0101',
        ]);

        $driver2 = User::create([
            'name' => 'Leilani Santos (Driver 2)',
            'email' => 'driver2@manaohana.com',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'phone' => '808-555-0102',
        ]);

        // 3. Sample Patients
        $p1 = Patient::create([
            'first_name' => 'Malia',
            'last_name' => 'Akana',
            'phone' => '808-555-0211',
            'requires_wheelchair' => true,
            'notes' => 'Uses motorized wheelchair. Ramp required.',
        ]);

        $p2 = Patient::create([
            'first_name' => 'Kanoa',
            'last_name' => 'Silva',
            'phone' => '808-555-0222',
            'requires_wheelchair' => false,
            'notes' => 'Dialysis patient. Needs gentle escort to door.',
        ]);

        $p3 = Patient::create([
            'first_name' => 'Bernice',
            'last_name' => 'Kalani',
            'phone' => '808-555-0233',
            'requires_wheelchair' => false,
            'notes' => 'Physical therapy routine, gate code #4491.',
        ]);

        // 4. Sample Trips for Today
        Trip::create([
            'patient_id' => $p1->id,
            'driver_id' => null, // Unassigned on the board
            'pickup_address' => '1350 Ala Moana Blvd, Honolulu, HI',
            'dropoff_address' => 'The Queen\'s Medical Center, Honolulu, HI',
            'scheduled_at' => now()->addHours(1),
            'status' => 'pending',
            'trip_notes' => 'Wheelchair access essential.',
        ]);

        Trip::create([
            'patient_id' => $p2->id,
            'driver_id' => $driver1->id,
            'pickup_address' => '725 Kapiolani Blvd, Honolulu, HI',
            'dropoff_address' => 'Kuakini Medical Center, Honolulu, HI',
            'scheduled_at' => now()->addMinutes(45),
            'status' => 'assigned',
            'trip_notes' => 'Morning dialysis run.',
        ]);

        Trip::create([
            'patient_id' => $p3->id,
            'driver_id' => $driver2->id,
            'pickup_address' => '98-1005 Moanalua Rd, Aiea, HI',
            'dropoff_address' => 'Straub Medical Center, Honolulu, HI',
            'scheduled_at' => now()->addHours(2),
            'status' => 'en_route',
            'trip_notes' => 'Call granddaughter upon arrival.',
        ]);
    }
}