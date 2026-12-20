<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solution_evidences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('solution_id')
                ->constrained('solutions')
                ->cascadeOnDelete();

            $table->foreignId('evidence_id')
                ->constrained('evidences')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(['solution_id', 'evidence_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solution_evidences');
    }
};