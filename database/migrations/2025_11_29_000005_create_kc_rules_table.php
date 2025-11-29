<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKcRulesTable extends Migration
{
    public function up()
    {
        Schema::create('kc_rules', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // human-friendly rule name
            $table->text('condition'); // machine-friendly condition expression (JSON or simple DSL)
            $table->text('action'); // e.g. mark KC4.2 as weak
            $table->integer('priority')->default(10);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kc_rules');
    }
}
