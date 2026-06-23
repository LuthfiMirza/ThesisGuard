<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fingerprints', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedBigInteger('hash');
            $table->unsignedInteger('position');
            $table->unsignedSmallInteger('k_gram');
            $table->unsignedSmallInteger('window_size');
            $table->string('gram', 255)->nullable();

            $table->unique(['document_id', 'position', 'hash']);
            $table->index(['hash', 'document_id']);
            $table->index(['document_id', 'k_gram', 'window_size']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fingerprints');
    }
};
