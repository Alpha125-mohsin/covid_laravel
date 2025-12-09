<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('vaccines', function (Blueprint $table) {
        if (!Schema::hasColumn('vaccines', 'doses_required')) {
            $table->integer('doses_required')->nullable();
        }
    });
}

    public function down()
{
    Schema::table('vaccines', function (Blueprint $table) {
        if (Schema::hasColumn('vaccines', 'doses_required')) {
            $table->dropColumn('doses_required');
        }
    });
}

};
