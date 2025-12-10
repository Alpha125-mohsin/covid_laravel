<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVaccinesTable extends Migration
{
    public function up()
    {
        Schema::create('vaccines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('manufacturer');
            $table->string('type')->nullable(); // mRNA, Viral Vector, etc.
            $table->integer('doses_required')->default(2);
            $table->integer('interval_days')->nullable(); // Days between doses
            $table->integer('total_doses')->default(0);
            $table->integer('available_doses')->default(0);
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'unavailable'])->default('available');
            $table->decimal('price', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vaccines');
    }
}