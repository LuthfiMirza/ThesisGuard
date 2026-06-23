<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repository_fingerprints', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('repository_document_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('hash');
            $table->unsignedInteger('position');
            $table->unsignedSmallInteger('k_gram');
            $table->unsignedSmallInteger('window_size');
            $table->string('gram', 255)->nullable();

            $table->unique(['repository_document_id', 'position', 'hash'], 'repo_fp_doc_pos_hash_unique');
            $table->index(['hash', 'repository_document_id'], 'repo_fp_hash_doc_index');
            $table->index(['repository_document_id', 'k_gram', 'window_size'], 'repo_fp_doc_params_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repository_fingerprints');
    }
};
