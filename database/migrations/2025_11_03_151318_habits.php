<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('habits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            // days the habit applies (for weekly)
            $table->json('days_of_week')->nullable(); // e.g. ["Mon","Wed","Fri"]
            // Type of habit: time-based (e.g. "study 60 min") or count-based (e.g. "drink 8 cups")
            $table->enum('habit_type', ['time', 'count', 'simple'])->default('simple');
            // Target value: e.g. 60 (minutes) in seconds or 8 (reps)
            $table->integer('target_value')->nullable();
            // Track current progress toward the daily goal
            $table->integer('current_progress')->default(0);
            // Status
            $table->boolean('is_active')->default(true);
            // Streak tracking
            $table->integer('streak')->default(0);
            // Last time the habit was completed
            $table->timestamp('last_completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habits');
    }
};
