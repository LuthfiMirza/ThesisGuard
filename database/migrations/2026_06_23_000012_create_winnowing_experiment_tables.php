<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('winnowing_experiment_runs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('k_gram');
            $table->unsignedSmallInteger('window_size');
            $table->unsignedInteger('total_cases');
            $table->unsignedInteger('document_count');
            $table->unsignedInteger('indexing_time_ms')->default(0);
            $table->unsignedInteger('similarity_time_ms')->default(0);
            $table->decimal('average_similarity', 5, 2)->default(0);
            $table->decimal('average_accuracy', 5, 2)->default(0);
            $table->json('benchmark')->nullable();
            $table->timestamps();
        });

        Schema::create('winnowing_experiment_cases', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('winnowing_experiment_run_id');
            $table->string('scenario');
            $table->unsignedTinyInteger('modification_percentage');
            $table->decimal('expected_similarity', 5, 2);
            $table->decimal('similarity_score', 5, 2);
            $table->unsignedInteger('source_fingerprints');
            $table->unsignedInteger('target_fingerprints');
            $table->unsignedInteger('matched_fingerprints');
            $table->unsignedInteger('process_time_ms');
            $table->decimal('accuracy', 5, 2);
            $table->timestamps();

            $table->foreign('winnowing_experiment_run_id', 'win_exp_case_run_fk')
                ->references('id')
                ->on('winnowing_experiment_runs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('winnowing_experiment_cases');
        Schema::dropIfExists('winnowing_experiment_runs');
    }
};
