<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Check if appointment_type exists and rename to type
            if (Schema::hasColumn('appointments', 'appointment_type')) {
                $table->renameColumn('appointment_type', 'type');
            }
        });
    }

    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'type')) {
                $table->renameColumn('type', 'appointment_type');
            }
        });
    }
};