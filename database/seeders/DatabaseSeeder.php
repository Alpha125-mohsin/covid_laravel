<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@covid.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '1234567890',
            'address' => 'Admin Address',
            'city' => 'Admin City',
            'state' => 'Admin State',
            'pincode' => '123456'
        ]);

        // Create Vaccines
        $vaccines = [
            ['name' => 'Covishield', 'manufacturer' => 'Serum Institute', 'total_doses' => 1000, 'available_doses' => 800],
            ['name' => 'Covaxin', 'manufacturer' => 'Bharat Biotech', 'total_doses' => 800, 'available_doses' => 600],
            ['name' => 'Sputnik V', 'manufacturer' => 'Gamaleya', 'total_doses' => 500, 'available_doses' => 300],
            ['name' => 'Moderna', 'manufacturer' => 'Moderna Inc', 'total_doses' => 400, 'available_doses' => 200],
            ['name' => 'Pfizer', 'manufacturer' => 'Pfizer-BioNTech', 'total_doses' => 300, 'available_doses' => 100],
        ];

        foreach ($vaccines as $vaccine) {
            Vaccine::create($vaccine);
        }

        // Create Sample Hospitals
        $hospitalData = [
            [
                'name' => 'City General Hospital',
                'email' => 'hospital1@covid.com',
                'hospital_name' => 'City General Hospital',
                'license_number' => 'HOS001',
                'contact_person' => 'Dr. Smith',
                'contact_phone' => '9876543210'
            ],
            [
                'name' => 'Central Medical Center',
                'email' => 'hospital2@covid.com',
                'hospital_name' => 'Central Medical Center',
                'license_number' => 'HOS002',
                'contact_person' => 'Dr. Johnson',
                'contact_phone' => '9876543211'
            ]
        ];

        foreach ($hospitalData as $data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make('password'),
                'role' => 'hospital',
                'phone' => $data['contact_phone']
            ]);

            Hospital::create([
                'user_id' => $user->id,
                'hospital_name' => $data['hospital_name'],
                'license_number' => $data['license_number'],
                'contact_person' => $data['contact_person'],
                'contact_phone' => $data['contact_phone'],
                'address' => '123 Hospital Street',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'status' => 'approved'
            ]);
        }

        // Create Sample Patients
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => "Patient $i",
                'email' => "patient$i@covid.com",
                'password' => Hash::make('password'),
                'role' => 'patient',
                'phone' => '98765432' . $i,
                'address' => "Patient Address $i",
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '40000' . $i,
                'dob' => date('Y-m-d', strtotime("-" . (20 + $i) . " years")),
                'gender' => $i % 2 == 0 ? 'male' : 'female'
            ]);
        }
    }
}