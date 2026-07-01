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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('exam_request_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignId('examiner_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('parts');
            $table->decimal('result', 5, 2)
                ->nullable();
            $table->text('notes')
                ->nullable();
            $table->date('exam_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
