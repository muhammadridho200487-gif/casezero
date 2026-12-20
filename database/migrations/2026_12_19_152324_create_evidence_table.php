<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evidences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('case_id')
                ->constrained('cases')
                ->cascadeOnDelete();

            $table->string('code');
            $table->string('title');
            $table->string('type')->default('document');
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('unlock_hint')->nullable();
            $table->foreignId('requires_evidence_id')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['case_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidences');
    }
};