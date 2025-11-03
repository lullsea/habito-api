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
        // Make sure habits and todos tables exist first
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->unsignedBigInteger('habit_id')->nullable();
            $table->unsignedBigInteger('todo_id')->nullable();

            $table->string('action'); // e.g. "completed", "created", "deleted", "updated"
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Add foreign keys in a separate schema call
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreign('habit_id')->references('id')->on('habits')->onDelete('cascade');
            $table->foreign('todo_id')->references('id')->on('todos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign keys first
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['habit_id']);
            $table->dropForeign(['todo_id']);
        });

        Schema::dropIfExists('activity_logs');
    }
};
