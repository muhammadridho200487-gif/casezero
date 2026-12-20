<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hints', function (Blueprint $table) {
            $table->id();

            $table->foreignId('case_id')
                ->constrained('cases')
                ->cascadeOnDelete();

            $table->unsignedInteger('sequence');
            $table->text('content');

            $table->timestamps();

            $table->unique(['case_id', 'sequence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hints');
    }
};