<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->unsignedInteger('kc_id');   // KC yang dikerjakan
            $table->unsignedInteger('score');  // Jumlah benar
            $table->unsignedInteger('total');  // Total soal

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_results');
    }
};
