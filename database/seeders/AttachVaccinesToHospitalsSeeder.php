<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hospital;
use App\Models\Vaccine;

class AttachVaccinesToHospitalsSeeder extends Seeder
{
    public function run()
    {
        $hospitals = Hospital::all();
        $vaccines = Vaccine::where('status', 'available')->get();
        
        foreach ($hospitals as $hospital) {
            // Skip if already has vaccines
            if ($hospital->vaccines()->count() > 0) {
                continue;
            }
            
            foreach ($vaccines as $vaccine) {
                $hospital->vaccines()->attach($vaccine->id, [
                    'quantity' => 100,
                    'available_quantity' => 100,
                    'price' => $vaccine->price ?? 0,
                ]);
            }
            
            $this->command->info("Attached vaccines to hospital: " . $hospital->hospital_name);
        }
        
        $this->command->info("Vaccine attachment completed!");
    }
}