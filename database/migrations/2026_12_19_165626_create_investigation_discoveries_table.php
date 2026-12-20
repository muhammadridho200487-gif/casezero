<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investigation_discoveries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('investigation_id')
                ->constrained('investigations')
                ->cascadeOnDelete();

            $table->foreignId('evidence_id')
                ->nullable()
                ->constrained('evidences')
                ->cascadeOnDelete();

            $table->foreignId('clue_id')
                ->nullable()
                ->constrained('clues')
                ->cascadeOnDelete();

            $table->timestamp('discovered_at')->useCurrent();

            $table->timestamps();

            $table->unique(['investigation_id', 'evidence_id']);
            $table->unique(['investigation_id', 'clue_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investigation_discoveries');
    }
};