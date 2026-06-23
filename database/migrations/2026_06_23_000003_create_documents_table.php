<?php

use App\Enums\DocumentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('title');
            $table->string('original_filename');
            $table->string('stored_filename');
            $table->string('storage_disk', 32)->default('public');
            $table->string('storage_path');
            $table->string('mime_type', 128);
            $table->string('extension', 16);
            $table->unsignedBigInteger('size_bytes');
            $table->string('sha256_hash', 64);
            $table->index('sha256_hash');
            $table->string('status', 32)->default(DocumentStatus::Uploaded->value);
            $table->text('notes')->nullable();
            $table->timestamp('uploaded_at');
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['assignment_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
