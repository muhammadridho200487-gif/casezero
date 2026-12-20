<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_evidences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('submission_id')
                ->constrained('submissions')
                ->cascadeOnDelete();

            $table->foreignId('evidence_id')
                ->constrained('evidences')
                ->restrictOnDelete();

            $table->boolean('is_correct')->default(false);

            $table->timestamps();

            $table->unique(['submission_id', 'evidence_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_evidences');
    }
};