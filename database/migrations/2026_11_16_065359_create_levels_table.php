<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name_bn');
            $table->string('name_en');
            $table->integer('serial')->default(0);
            $table->integer('pass_mark')->default(60)->comment('percentage 0-100');
            $table->integer('duration_minutes')->default(10);
            $table->integer('total_marks')->default(0);
            $table->tinyInteger('negative_marking_enabled')->default(0);
            $table->decimal('negative_marks_per_wrong', 5, 2)->default(0);
            $table->enum('unlock_type', ['auto', 'manual'])->default('auto');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->index('category_id');
            $table->index('status');
            $table->unique(['category_id', 'serial']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};