<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('academic_session_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('semester_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('level_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'course_id',
                'academic_session_id',
                'semester_id',
                'level_id'
            ], 'unique_course_assignment');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignments');
    }
};