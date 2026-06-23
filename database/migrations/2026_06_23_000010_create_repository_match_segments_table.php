<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repository_match_segments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('repository_similarity_result_id');
            $table->unsignedBigInteger('hash');
            $table->unsignedInteger('source_position');
            $table->unsignedInteger('repository_position');
            $table->string('source_gram', 255)->nullable();
            $table->string('repository_gram', 255)->nullable();
            $table->text('source_excerpt')->nullable();
            $table->text('repository_excerpt')->nullable();
            $table->timestamps();

            $table->index(['repository_similarity_result_id', 'source_position'], 'repo_match_result_source_pos_index');
            $table->index(['hash', 'repository_position'], 'repo_match_hash_repo_pos_index');
            $table->foreign('repository_similarity_result_id', 'repo_match_result_fk')
                ->references('id')
                ->on('repository_similarity_results')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repository_match_segments');
    }
};
