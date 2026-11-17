<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_level_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('level_id')->constrained('levels')->cascadeOnDelete();
            $table->tinyInteger('is_unlocked')->default(0);
            $table->enum('unlocked_by', ['auto', 'admin'])->nullable();
            $table->timestamp('unlocked_at')->nullable();
            $table->decimal('best_score', 6, 2)->default(0);
            $table->integer('attempt_count')->default(0);
            $table->timestamps();

            $table->index('user_id');
            $table->index('level_id');
            $table->unique(['user_id', 'level_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_level_progress');
    }
};