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
    

    // Link to users table (one-to-one)
    $table->foreignId('user_id')
          ->unique()
          ->constrained()
          ->cascadeOnDelete();

    // Unique matriculation number
    $table->string('matric_number')
          ->unique();
    $table->foreignId('level_id')->constrained()->cascadeOnDelete();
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