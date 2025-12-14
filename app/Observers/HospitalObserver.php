<?php

namespace App\Observers;

use App\Models\Hospital;
use App\Models\Vaccine;

class HospitalObserver
{
    /**
     * Handle the Hospital "created" event.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return void
     */
    public function created(Hospital $hospital)
    {
        //
    }

    /**
     * Handle the Hospital "updated" event.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return void
     */
    public function updated(Hospital $hospital)
    {
        // Run only when status changed to approved
        if ($hospital->wasChanged('status') && strtolower($hospital->status) === 'approved') {
            $vaccines = Vaccine::all();
            
            foreach ($vaccines as $vaccine) {
                if (!$hospital->vaccines()->where('vaccine_id', $vaccine->id)->exists()) {
                    $hospital->vaccines()->attach($vaccine->id, [
                        'quantity' => 100,
                        'available_quantity' => 100,
                        'price' => 0
                    ]);
                }
            }
        }
    }

    /**
     * Handle the Hospital "deleted" event.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return void
     */
    public function deleted(Hospital $hospital)
    {
        //
    }

    /**
     * Handle the Hospital "restored" event.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return void
     */
    public function restored(Hospital $hospital)
    {
        //
    }

    /**
     * Handle the Hospital "force deleted" event.
     *
     * @param  \App\Models\Hospital  $hospital
     * @return void
     */
    public function forceDeleted(Hospital $hospital)
    {
        //
    }
}
