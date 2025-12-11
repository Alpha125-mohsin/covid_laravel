// database/migrations/xxxx_create_services_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateServicesTable extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        
        // Insert default services
        DB::table('services')->insert([
            ['name' => 'COVID-19 Test', 'description' => 'RT-PCR and Rapid Antigen Testing', 'icon' => 'fa-virus', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vaccination', 'description' => 'COVID-19 Vaccination Services', 'icon' => 'fa-syringe', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
}