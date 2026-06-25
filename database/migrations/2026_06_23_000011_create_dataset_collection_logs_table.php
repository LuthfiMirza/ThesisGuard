<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataset_collection_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('source');
            $table->string('external_id')->nullable();
            $table->string('title');
            $table->string('authors')->nullable();
            $table->integer('year')->nullable();
            $table->text('abstract')->nullable();
            $table->string('pdf_url')->nullable();
            $table->string('local_path')->nullable();
            $table->enum('status', ['pending', 'downloaded', 'indexed', 'failed']);
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index(['source', 'status']);
            $table->index(['status', 'local_path']);
            $table->unique(['source', 'external_id'], 'dataset_source_external_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_collection_logs');
    }
};
