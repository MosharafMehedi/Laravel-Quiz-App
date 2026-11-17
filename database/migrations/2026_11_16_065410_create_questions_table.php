<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained('levels')->cascadeOnDelete();
            $table->text('question_bn');
            $table->text('question_en');
            $table->enum('type', ['mcq'])->default('mcq');
            $table->decimal('marks', 5, 2)->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->index('level_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};