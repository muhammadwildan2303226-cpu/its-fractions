<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePretestTables extends Migration
{
    public function up()
    {
        Schema::create('pretest_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->integer('score')->nullable();
            $table->json('summary')->nullable(); // json summary of results
            $table->timestamps();
        });

        Schema::create('pretest_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pretest_session_id')->constrained('pretest_sessions')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->json('selected'); // array of selected choice ids or numeric answer
            $table->boolean('is_correct')->nullable();
            $table->integer('points')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pretest_answers');
        Schema::dropIfExists('pretest_sessions');
    }
}
