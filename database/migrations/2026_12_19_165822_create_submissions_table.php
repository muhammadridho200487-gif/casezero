<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('investigation_id')
                ->unique()
                ->constrained('investigations')
                ->cascadeOnDelete();

            $table->foreignId('selected_culprit_id')
                ->constrained('characters')
                ->restrictOnDelete();

            $table->foreignId('selected_motive_option_id')
                ->constrained('motive_options')
                ->restrictOnDelete();

            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('correct_evidence_count')->default(0);
            $table->unsignedInteger('wrong_evidence_count')->default(0);
            $table->unsignedInteger('hints_used')->default(0);

            $table->timestamp('submitted_at')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};