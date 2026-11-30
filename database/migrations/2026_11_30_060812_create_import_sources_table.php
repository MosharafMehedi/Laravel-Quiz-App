<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('base_url');
            $table->string('endpoint')->default('/api/export/full');
            $table->enum('method', ['GET', 'POST'])->default('GET');
            $table->text('api_key')->nullable()->comment('encrypted');
            $table->json('extra_headers')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=active, 0=inactive');
            $table->timestamp('last_synced_at')->nullable();
            $table->enum('last_status', ['success', 'failed', 'partial'])->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_sources');
    }
};