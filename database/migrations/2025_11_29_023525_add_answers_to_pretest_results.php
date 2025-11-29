<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom JSON, jika belum ada
        if (!Schema::hasColumn('pretest_results', 'answers')) {
            Schema::table('pretest_results', function (Blueprint $table) {
                $table->json('answers')->nullable()->after('total');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pretest_results', 'answers')) {
            Schema::table('pretest_results', function (Blueprint $table) {
                $table->dropColumn('answers');
            });
        }
    }
};
Schema::create('pretest_results', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->integer('score');
    $table->integer('total');
    $table->longText('answers')->nullable();
    $table->timestamps();
});
