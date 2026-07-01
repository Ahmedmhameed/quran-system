<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('student_progresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('circle_id')
                ->constrained('circles')
                ->cascadeOnDelete();
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->date('log_date');
            $table->boolean('attendance')
                ->default(true);
            $table->unsignedSmallInteger('memorization_pages')
                ->default(0);
            $table->unsignedSmallInteger('revision_pages')
                ->default(0);
            $table->string('memorization_from')
                ->nullable();
            $table->string('memorization_to')
                ->nullable();
            $table->string('revision_from')
                ->nullable();
            $table->string('revision_to')
                ->nullable();
            $table->text('notes')
                ->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'circle_id', 'log_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_progresses');
    }
};
