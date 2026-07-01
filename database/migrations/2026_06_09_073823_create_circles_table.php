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
        Schema::create('circles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('circle_type_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('teacher_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->time('start_time');
            $table->time('end_time');
            $table->enum("status", ["active", "paused", "closed"]);
            $table->timestamps();
        });

        //Add_circle_id_to_users_table
        Schema::table('users', function (Blueprint $table) {

            $table->foreignId('circle_id')
                ->nullable()
                ->after('memorized_parts')
                ->constrained()
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('circles');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId("circle_id");
        });
    }
};
