<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repository_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('original_filename');
            $table->string('relative_path')->unique();
            $table->string('absolute_path');
            $table->string('extension', 16);
            $table->string('mime_type', 128)->nullable();
            $table->unsignedBigInteger('size_bytes');
            $table->string('sha256_hash', 64)->index();
            $table->longText('content')->nullable();
            $table->string('status', 32)->default('indexed');
            $table->text('notes')->nullable();
            $table->timestamp('indexed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'indexed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repository_documents');
    }
};
