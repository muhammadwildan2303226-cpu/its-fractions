<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosttestTables extends Migration
{
    public function up()
    {
        Schema::create('posttest_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->integer('score')->nullable();
            $table->json('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('posttest_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posttest_session_id')->constrained('posttest_sessions')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->json('selected');
            $table->boolean('is_correct')->nullable();
            $table->integer('points')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('posttest_answers');
        Schema::dropIfExists('posttest_sessions');
    }
}
