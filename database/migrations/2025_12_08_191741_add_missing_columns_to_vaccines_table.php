<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vaccines', function (Blueprint $table) {
            // Add doses_required column if it doesn't exist
            if (!Schema::hasColumn('vaccines', 'doses_required')) {
                $table->integer('doses_required')->default(2)->after('available_doses');
            }
            
            // Add type column if it doesn't exist
            if (!Schema::hasColumn('vaccines', 'type')) {
                $table->string('type')->nullable()->after('manufacturer');
            }
            
            // Add description column if it doesn't exist
            if (!Schema::hasColumn('vaccines', 'description')) {
                $table->text('description')->nullable()->after('type');
            }
        });
    }

    public function down()
    {
        Schema::table('vaccines', function (Blueprint $table) {
            $table->dropColumn(['doses_required', 'type', 'description']);
        });
    }
};