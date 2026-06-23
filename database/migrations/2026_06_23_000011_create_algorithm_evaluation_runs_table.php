<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('algorithm_evaluation_runs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('k_gram');
            $table->unsignedSmallInteger('window_size');
            $table->unsignedInteger('total_cases');
            $table->decimal('average_similarity', 5, 2);
            $table->decimal('highest_similarity', 5, 2);
            $table->decimal('lowest_similarity', 5, 2);
            $table->decimal('average_matched_fingerprints', 10, 2);
            $table->json('metrics')->nullable();
            $table->timestamps();
        });

        Schema::create('algorithm_evaluation_cases', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('algorithm_evaluation_run_id');
            $table->string('case_name');
            $table->string('expected_label')->nullable();
            $table->decimal('similarity_percentage', 5, 2);
            $table->unsignedInteger('matched_fingerprints');
            $table->unsignedInteger('source_fingerprints');
            $table->unsignedInteger('target_fingerprints');
            $table->timestamps();

            $table->foreign('algorithm_evaluation_run_id', 'algo_eval_case_run_fk')
                ->references('id')
                ->on('algorithm_evaluation_runs')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('algorithm_evaluation_cases');
        Schema::dropIfExists('algorithm_evaluation_runs');
    }
};
