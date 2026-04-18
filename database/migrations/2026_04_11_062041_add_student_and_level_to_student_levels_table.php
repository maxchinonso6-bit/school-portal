<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_levels', function (Blueprint $table) {
            $table->foreignId('student_id')
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('level_id')
                ->after('student_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamp('started_at')->nullable()->after('level_id');
            $table->timestamp('ended_at')->nullable()->after('started_at');
        });
    }

    public function down(): void
    {
        Schema::table('student_levels', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['level_id']);

            $table->dropColumn(['student_id', 'level_id', 'started_at', 'ended_at']);
        });
    }
};