<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_source_id')->constrained('import_sources')->cascadeOnDelete();
            $table->enum('triggered_by', ['manual', 'schedule', 'api'])->default('manual');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['running', 'success', 'failed', 'partial'])->default('running');
            $table->integer('categories_created')->default(0);
            $table->integer('categories_skipped')->default(0);
            $table->integer('levels_created')->default(0);
            $table->integer('levels_skipped')->default(0);
            $table->integer('questions_created')->default(0);
            $table->integer('questions_skipped')->default(0);
            $table->text('error_message')->nullable();
            $table->integer('duration_seconds')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['import_source_id', 'status']);
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_logs');
    }
};