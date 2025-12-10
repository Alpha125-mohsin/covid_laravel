<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hospital;
use App\Models\Vaccine;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@covidcare.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '9876543210',
            'status' => 'active'
        ]);

        // Create Sample Vaccines First
        $vaccines = [
            [
                'name' => 'Covishield',
                'manufacturer' => 'Serum Institute of India',
                'type' => 'Viral Vector',
                'doses_required' => 2,
                'interval_days' => 84,
                'total_doses' => 10000,
                'available_doses' => 5000,
                'description' => 'Oxford–AstraZeneca COVID-19 vaccine manufactured by Serum Institute of India',
                'price' => 0,
                'status' => 'available'
            ],
            [
                'name' => 'Covaxin',
                'manufacturer' => 'Bharat Biotech',
                'type' => 'Inactivated Virus',
                'doses_required' => 2,
                'interval_days' => 28,
                'total_doses' => 8000,
                'available_doses' => 4000,
                'description' => 'Whole Virion Inactivated Coronavirus Vaccine developed by Bharat Biotech',
                'price' => 0,
                'status' => 'available'
            ],
            [
                'name' => 'Sputnik V',
                'manufacturer' => 'Gamaleya Institute',
                'type' => 'Viral Vector',
                'doses_required' => 2,
                'interval_days' => 21,
                'total_doses' => 5000,
                'available_doses' => 2500,
                'description' => 'First registered COVID-19 vaccine developed by Gamaleya Institute, Russia',
                'price' => 0,
                'status' => 'available'
            ],
            [
                'name' => 'Moderna',
                'manufacturer' => 'Moderna Inc',
                'type' => 'mRNA',
                'doses_required' => 2,
                'interval_days' => 28,
                'total_doses' => 3000,
                'available_doses' => 1500,
                'description' => 'mRNA-based COVID-19 vaccine developed by Moderna',
                'price' => 0,
                'status' => 'available'
            ],
            [
                'name' => 'Pfizer',
                'manufacturer' => 'Pfizer-BioNTech',
                'type' => 'mRNA',
                'doses_required' => 2,
                'interval_days' => 21,
                'total_doses' => 2000,
                'available_doses' => 1000,
                'description' => 'mRNA-based COVID-19 vaccine developed by Pfizer and BioNTech',
                'price' => 0,
                'status' => 'available'
            ]
        ];

        foreach ($vaccines as $vaccineData) {
            Vaccine::create($vaccineData);
        }

        // Create Hospital Users and Hospitals
        $hospitals = [
            [
                'user' => [
                    'name' => 'Dr. Sharma',
                    'email' => 'hospital1@covidcare.com',
                    'password' => Hash::make('password123'),
                    'role' => 'hospital',
                    'phone' => '9876543211',
                    'status' => 'active'
                ],
                'hospital' => [
                    'hospital_name' => 'Central Medical Center',
                    'license_number' => 'HOS001',
                    'contact_person' => 'Dr. Sharma',
                    'contact_phone' => '9876543211',
                    'address' => '123 Hospital Street',
                    'city' => 'Mumbai',
                    'state' => 'Maharashtra',
                    'pincode' => '400001',
                    'status' => 'approved'
                ]
            ],
            [
                'user' => [
                    'name' => 'Dr. Patel',
                    'email' => 'hospital2@covidcare.com',
                    'password' => Hash::make('password123'),
                    'role' => 'hospital',
                    'phone' => '9876543212',
                    'status' => 'active'
                ],
                'hospital' => [
                    'hospital_name' => 'City General Hospital',
                    'license_number' => 'HOS002',
                    'contact_person' => 'Dr. Patel',
                    'contact_phone' => '9876543212',
                    'address' => '456 Medical Road',
                    'city' => 'Delhi',
                    'state' => 'Delhi',
                    'pincode' => '110001',
                    'status' => 'approved'
                ]
            ],
            [
                'user' => [
                    'name' => 'Dr. Gupta',
                    'email' => 'hospital3@covidcare.com',
                    'password' => Hash::make('password123'),
                    'role' => 'hospital',
                    'phone' => '9876543213',
                    'status' => 'active'
                ],
                'hospital' => [
                    'hospital_name' => 'Regional Health Center',
                    'license_number' => 'HOS003',
                    'contact_person' => 'Dr. Gupta',
                    'contact_phone' => '9876543213',
                    'address' => '789 Health Avenue',
                    'city' => 'Bangalore',
                    'state' => 'Karnataka',
                    'pincode' => '560001',
                    'status' => 'approved'
                ]
            ],
            [
                'user' => [
                    'name' => 'Dr. Kumar',
                    'email' => 'hospital4@covidcare.com',
                    'password' => Hash::make('password123'),
                    'role' => 'hospital',
                    'phone' => '9876543214',
                    'status' => 'active'
                ],
                'hospital' => [
                    'hospital_name' => 'Metro Specialty Hospital',
                    'license_number' => 'HOS004',
                    'contact_person' => 'Dr. Kumar',
                    'contact_phone' => '9876543214',
                    'address' => '101 Care Lane',
                    'city' => 'Chennai',
                    'state' => 'Tamil Nadu',
                    'pincode' => '600001',
                    'status' => 'pending'
                ]
            ],
            [
                'user' => [
                    'name' => 'Dr. Singh',
                    'email' => 'hospital5@covidcare.com',
                    'password' => Hash::make('password123'),
                    'role' => 'hospital',
                    'phone' => '9876543215',
                    'status' => 'active'
                ],
                'hospital' => [
                    'hospital_name' => 'Community Health Clinic',
                    'license_number' => 'HOS005',
                    'contact_person' => 'Dr. Singh',
                    'contact_phone' => '9876543215',
                    'address' => '202 Wellness Street',
                    'city' => 'Hyderabad',
                    'state' => 'Telangana',
                    'pincode' => '500001',
                    'status' => 'approved'
                ]
            ]
        ];

        foreach ($hospitals as $data) {
            // Create hospital user
            $user = User::create($data['user']);
            
            // Create hospital and associate with user
            $hospitalData = $data['hospital'];
            $hospitalData['user_id'] = $user->id;
            Hospital::create($hospitalData);
        }

        // Create Sample Patients
        $patients = [
            [
                'name' => 'Patient One',
                'email' => 'patient1@covidcare.com',
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '9876543221',
                'address' => '123 Patient Street',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400002',
                'dob' => '1990-01-01',
                'gender' => 'male',
                'status' => 'active'
            ],
            [
                'name' => 'Patient Two',
                'email' => 'patient2@covidcare.com',
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '9876543222',
                'address' => '456 Patient Road',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'pincode' => '110002',
                'dob' => '1985-05-15',
                'gender' => 'female',
                'status' => 'active'
            ],
            [
                'name' => 'Patient Three',
                'email' => 'patient3@covidcare.com',
                'password' => Hash::make('password123'),
                'role' => 'patient',
                'phone' => '9876543223',
                'address' => '789 Patient Avenue',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'pincode' => '560002',
                'dob' => '1995-12-30',
                'gender' => 'male',
                'status' => 'active'
            ]
        ];

        foreach ($patients as $patient) {
            User::create($patient);
        }

        // Attach vaccines to hospitals
        $allHospitals = Hospital::all();
        $allVaccines = Vaccine::all();

        foreach ($allHospitals as $hospital) {
            foreach ($allVaccines as $vaccine) {
                $hospital->vaccines()->attach($vaccine->id, [
                    'quantity' => rand(100, 500),
                    'available_quantity' => rand(50, 200),
                    'price' => rand(0, 500) // Some vaccines may have price, some free
                ]);
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin Login: admin@covidcare.com / password123');
        $this->command->info('Hospital Login: hospital1@covidcare.com / password123');
        $this->command->info('Patient Login: patient1@covidcare.com / password123');
    }
}