<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('similarity_results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('source_document_id')->constrained('documents')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('compared_document_id')->constrained('documents')->cascadeOnUpdate()->cascadeOnDelete();
            $table->decimal('similarity_percentage', 5, 2);
            $table->unsignedInteger('matched_fingerprints');
            $table->unsignedInteger('source_fingerprints');
            $table->unsignedInteger('compared_fingerprints');
            $table->unsignedInteger('union_fingerprints');
            $table->unsignedSmallInteger('k_gram');
            $table->unsignedSmallInteger('window_size');
            $table->timestamps();

            $table->unique(['source_document_id', 'compared_document_id'], 'sim_results_src_cmp_unique');
            $table->index(['source_document_id', 'similarity_percentage'], 'sim_results_src_score_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('similarity_results');
    }
};
