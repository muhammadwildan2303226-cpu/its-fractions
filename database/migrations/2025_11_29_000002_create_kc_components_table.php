<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKcComponentsTable extends Migration
{
    public function up()
    {
        Schema::create('kc_components', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g. KC4.2
            $table->string('title'); // short title
            $table->text('description')->nullable();
            $table->string('domain')->nullable(); // e.g. Operasi Pecahan, Desimal
            $table->integer('difficulty')->default(1); // 1..5
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kc_components');
    }
}
