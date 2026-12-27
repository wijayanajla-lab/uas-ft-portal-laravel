<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laboratory_id')->constrained()->cascadeOnDelete();
            $table->string('course_name');
            $table->string('class_name');
            $table->string('day_of_week');
            $table->string('time_slot');
            $table->string('instructor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_schedules');
    }
};