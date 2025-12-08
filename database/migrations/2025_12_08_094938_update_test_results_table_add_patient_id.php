<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('test_results', function (Blueprint $table) {
            // Add patient_id column if it doesn't exist
            if (!Schema::hasColumn('test_results', 'patient_id')) {
                $table->foreignId('patient_id')->nullable()->constrained('users')->onDelete('cascade')->after('id');
            }
            
            // Also check for appointment_id if needed
            if (!Schema::hasColumn('test_results', 'appointment_id')) {
                $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('cascade')->after('patient_id');
            }
        });
    }

    public function down()
    {
        Schema::table('test_results', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['appointment_id']);
            $table->dropColumn(['patient_id', 'appointment_id']);
        });
    }
};