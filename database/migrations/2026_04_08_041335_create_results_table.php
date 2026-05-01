<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {

            $table->id();

            $table->foreignId('student_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('course_assignment_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->integer('ca_score')->default(0);

            $table->integer('exam_score')->default(0);

            $table->integer('total')->default(0);

            $table->string('grade')->nullable();

            $table->integer('grade_point')->default(0);

            $table->timestamps();

            $table->unique([
                'student_id',
                'course_assignment_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
