<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('mname')->nullable();
            $table->string('lname');
            $table->string('phone_number')->unique()->nullable();
            $table->string('fphone_number')->nullable();
            $table->string('mphone_number')->nullable();
            $table->string('parent_job')->nullable();
            $table->string('national_id_number')->unique()->nullable();
            $table->string('certificate_9')->nullable();
            $table->string('certificate_12')->nullable();
            $table->text('location')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
