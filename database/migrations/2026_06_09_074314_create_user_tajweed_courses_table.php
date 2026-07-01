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
        Schema::create('user_tajweed_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('tajweed_course_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('certificate_number')
                ->nullable();
            $table->decimal('grade', 5, 2)
                ->nullable();
            $table->date('completed_at');
            $table->text('notes')
                ->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'tajweed_course_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tajweed_courses');
    }
};
