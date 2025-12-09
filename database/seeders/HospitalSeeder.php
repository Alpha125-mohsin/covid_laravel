<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hospital;
use App\Models\Vaccine;
use App\Models\User;
use Carbon\Carbon;

class HospitalSeeder extends Seeder
{
    public function run()
    {
        // Create Hospitals
        $hospitals = [
            [
                'hospital_name' => 'Central Medical Center',
                'address' => '123 Hospital Street',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'contact_phone' => '9876543211',
                'contact_person' => 'Dr. Johnson',
                'license_number' => 'HOS001',
                // 'established_date' => '2020-01-15',
                'status' => 'approved'
            ],
            [
                'hospital_name' => 'City COVID Care Hospital',
                'address' => '456 Medical Road',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'pincode' => '110001',
                'contact_phone' => '9876543212',
                'contact_person' => 'Dr. Sharma',
                'license_number' => 'HOS002',
               
                
                'status' => 'approved',
                'user_id' => 1
            ],
            [
                'hospital_name' => 'Metro Health Institute',
                'address' => '789 Health Avenue',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'pincode' => '560001',
                'contact_phone' => '9876543213',
                'contact_person' => 'Dr. Patel',
                'license_number' => 'HOS003',
                // 'established_date' => '2019-11-10',
                'status' => 'approved',
                   'user_id' => 2
            ],
            [
                'hospital_name' => 'Sunrise Vaccination Center',
                'address' => '321 Vaccine Lane',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'pincode' => '600001',
                'contact_phone' => '9876543214',
                'contact_person' => 'Dr. Gupta',
                'license_number' => 'HOS004',
                // 'established_date' => '2021-02-05',
                'status' => 'approved',
                   'user_id' => 3
            ],
            [
                'hospital_name' => 'National COVID Hospital',
                'address' => '654 Pandemic Road',
                'city' => 'Kolkata',
                'state' => 'West Bengal',
                'pincode' => '700001',
                'contact_phone' => '9876543215',
                'contact_person' => 'Dr. Das',
                'license_number' => 'HOS005',
                // 'established_date' => '2020-06-30',
                'status' => 'approved',
                   'user_id' => 4
            ]
        ];

        foreach ($hospitals as $hospitalData) {
            Hospital::create($hospitalData);
        }

        // Create Vaccines
        $vaccines = [
            [
                'name' => 'Covishield',
                'manufacturer' => 'Serum Institute of India',
                'type' => 'Viral Vector',
                'doses_required' => 2,
                'description' => 'Developed by Oxford-AstraZeneca',
                'status' => 'available'
            ],
            [
                'name' => 'Covaxin',
                'manufacturer' => 'Bharat Biotech',
                'type' => 'Inactivated Virus',
                'doses_required' => 2,
                'description' => 'Whole-Virion Inactivated Vaccine',
                'status' => 'available'
            ],
            [
                'name' => 'Sputnik V',
                'manufacturer' => 'Gamaleya Research Institute',
                'type' => 'Viral Vector',
                'doses_required' => 2,
                'description' => 'Russian COVID-19 vaccine',
                'status' => 'available'
            ],
            [
                'name' => 'Moderna',
                'manufacturer' => 'Moderna Inc',
                'type' => 'mRNA',
                'doses_required' => 2,
                'description' => 'mRNA-based vaccine',
                'status' => 'available'
            ],
            [
                'name' => 'Pfizer-BioNTech',
                'manufacturer' => 'Pfizer Inc',
                'type' => 'mRNA',
                'doses_required' => 2,
                'description' => 'First mRNA vaccine authorized for emergency use',
                'status' => 'available'
            ]
        ];

        foreach ($vaccines as $vaccineData) {
            Vaccine::create($vaccineData);
        }

        // Attach vaccines to hospitals (each hospital gets 2-3 vaccines)
        $allVaccines = Vaccine::all();
        $hospitals = Hospital::all();

        foreach ($hospitals as $hospital) {
            // Each hospital gets random 2-3 vaccines
            $randomVaccines = $allVaccines->random(rand(2, 3));
            $hospital->vaccines()->attach($randomVaccines->pluck('id'));
        }

        // Create a test patient if not exists
        if (!User::where('email', 'patient@example.com')->exists()) {
            User::create([
                'name' => 'John Patient',
                'email' => 'patient@example.com',
                'password' => bcrypt('password'),
                'role' => 'patient',
                'phone' => '9876543210',
                'address' => '123 Patient Street',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'dob' => '1990-01-01',
                'gender' => 'male',
                'blood_group' => 'O+',
                'status' => 'active'
            ]);
        }

        // Create a test hospital admin
        if (!User::where('email', 'admin@hospital.com')->exists()) {
            User::create([
                'name' => 'Hospital Admin',
                'email' => 'admin@hospital.com',
                'password' => bcrypt('password'),
                'role' => 'hospital',
                'hospital_id' => 1,
                'phone' => '9876543216',
                'address' => '123 Hospital Street',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'status' => 'active'
            ]);
        }
        if (!User::where('email', 'admin@hospital.com')->exists()) {
            User::create([
                'name' => 'Hospital Admin',
                'email' => 'admin@hospital.com',
                'password' => bcrypt('pakistan12'),
                'role' => 'admin',
                'hospital_id' => 1,
                'phone' => '9876543216',
                'address' => '123 Hospital Street',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400001',
                'status' => 'active'
            ]);
        }
    }
}