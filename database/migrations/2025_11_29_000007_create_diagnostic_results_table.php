<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pretest_results', function (Blueprint $table) {
            if (!Schema::hasColumn('pretest_results', 'answers')) {
                $table->json('answers')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pretest_results', function (Blueprint $table) {
            if (Schema::hasColumn('pretest_results', 'answers')) {
                $table->dropColumn('answers');
            }
        });
    }
};
