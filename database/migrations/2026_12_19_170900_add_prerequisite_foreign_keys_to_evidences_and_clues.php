<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evidences', function (Blueprint $table) {
            $table->foreign('requires_evidence_id')
                ->references('id')
                ->on('evidences')
                ->nullOnDelete();
        });

        Schema::table('clues', function (Blueprint $table) {
            $table->foreign('requires_clue_id')
                ->references('id')
                ->on('clues')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('clues', function (Blueprint $table) {
            $table->dropForeign(['requires_clue_id']);
        });

        Schema::table('evidences', function (Blueprint $table) {
            $table->dropForeign(['requires_evidence_id']);
        });
    }
};