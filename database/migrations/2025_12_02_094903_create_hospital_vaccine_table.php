<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalVaccineTable extends Migration
{
    public function up()
    {
        Schema::create('hospital_vaccine', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->foreignId('vaccine_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('available_quantity')->default(0); // For tracking real-time availability
            $table->decimal('price', 8, 2)->nullable();
            $table->timestamps();
            
            // Unique constraint to prevent duplicate hospital-vaccine pairs
            $table->unique(['hospital_id', 'vaccine_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('hospital_vaccine');
    }
}