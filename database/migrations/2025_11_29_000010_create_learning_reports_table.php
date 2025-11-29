<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLearningReportsTable extends Migration
{
    public function up()
    {
        Schema::create('learning_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pretest_session_id')->nullable()->constrained('pretest_sessions')->nullOnDelete();
            $table->foreignId('posttest_session_id')->nullable()->constrained('posttest_sessions')->nullOnDelete();
            $table->json('summary')->nullable();
            $table->decimal('improvement_pct',5,2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('learning_reports');
    }
}
