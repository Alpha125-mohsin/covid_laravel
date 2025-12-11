// database/migrations/xxxx_create_hospital_service_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalServiceTable extends Migration
{
    public function up()
    {
        Schema::create('hospital_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->boolean('is_available')->default(true);
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('daily_capacity')->default(50);
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();
            $table->json('schedule')->nullable(); // JSON for weekly schedule
            $table->timestamps();
            
            $table->unique(['hospital_id', 'service_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('hospital_service');
    }
}