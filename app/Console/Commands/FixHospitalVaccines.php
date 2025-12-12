<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Hospital;
use App\Models\Vaccine;

class FixHospitalVaccines extends Command
{
    protected $signature = 'fix:vaccines';
    protected $description = 'Attach vaccines to hospitals that don\'t have them';

    public function handle()
    {
        $hospitals = Hospital::all();
        $vaccines = Vaccine::all();
        
        if ($vaccines->count() == 0) {
            $this->error('No vaccines found in database. Please run your seeder first.');
            return;
        }
        
        $this->info('Checking ' . $hospitals->count() . ' hospitals...');
        
        foreach ($hospitals as $hospital) {
            $this->info('Processing: ' . $hospital->hospital_name);
            
            // Check if hospital has vaccines
            if ($hospital->vaccines->count() == 0) {
                $this->warn('  - No vaccines attached. Adding vaccines...');
                
                // Attach 3 random vaccines
                $randomVaccines = $vaccines->random(min(3, $vaccines->count()));
                
                foreach ($randomVaccines as $vaccine) {
                    $hospital->vaccines()->attach($vaccine->id, [
                        'quantity' => rand(100, 500),
                        'available_quantity' => rand(50, 200),
                        'price' => rand(0, 500)
                    ]);
                    $this->info('    + Attached: ' . $vaccine->name);
                }
            } else {
                $this->info('  - Has ' . $hospital->vaccines->count() . ' vaccines');
            }
        }
        
        $this->info('Done!');
    }
}