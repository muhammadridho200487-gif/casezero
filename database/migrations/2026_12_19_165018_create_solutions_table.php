<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solutions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('case_id')
                ->unique()
                ->constrained('cases')
                ->cascadeOnDelete();

            $table->foreignId('culprit_character_id')
                ->constrained('characters')
                ->restrictOnDelete();

            $table->foreignId('correct_motive_option_id')
                ->constrained('motive_options')
                ->restrictOnDelete();

            $table->longText('explanation');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solutions');
    }
};