<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vaccine;

class UpdateVaccineDosesRequiredSeeder extends Seeder
{
    public function run()
    {
        // Update existing vaccines with default dose requirements
        $vaccineDoses = [
            'Covaxin' => 2,
            'Sputnik V' => 2,
            'Moderna' => 2,
            'Pfizer' => 2,
            'Covishield' => 2,
            'Janssen' => 1,
            'Sinopharm' => 2,
            'Sinovac' => 2
        ];
        
        foreach ($vaccineDoses as $name => $doses) {
            Vaccine::where('name', 'like', '%' . $name . '%')
                   ->update(['doses_required' => $doses]);
        }
        
        // Set default for any remaining
        Vaccine::whereNull('doses_required')->orWhere('doses_required', 0)
               ->update(['doses_required' => 2]);
        
        $this->command->info('Vaccine doses_required updated successfully!');
    }
}