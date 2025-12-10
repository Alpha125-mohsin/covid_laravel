<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->string('registration_certificate_path')->nullable()->after('status');
            $table->text('facilities')->nullable()->after('registration_certificate_path');
            $table->integer('bed_capacity')->nullable()->after('facilities');
            $table->integer('icu_beds')->nullable()->after('bed_capacity');
            $table->integer('ventilators')->nullable()->after('icu_beds');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hospitals', function (Blueprint $table) {
            //
        });
    }
};
