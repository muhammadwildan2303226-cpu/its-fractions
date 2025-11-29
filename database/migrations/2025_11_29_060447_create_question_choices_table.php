<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_choices', function (Blueprint $table) {
            $table->id();

            // Jika mau tetap pakai, FK ke questions
            $table->foreignId('question_id')
                ->constrained('questions')
                ->onDelete('cascade');

            $table->string('choice_key', 1); // A/B/C/D
            $table->string('choice_text');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_choices');
    }
};
