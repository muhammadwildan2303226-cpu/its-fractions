<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan tabel ada sebelum menambahkan kolom
        if (Schema::hasTable('pretest_results')) {
            Schema::table('pretest_results', function (Blueprint $table) {
                // Tambahkan kolom answers jika belum ada
                if (!Schema::hasColumn('pretest_results', 'answers')) {
                    // Gunakan JSON jika database mendukung (MySQL 5.7+, MariaDB modern, PostgreSQL)
                    $table->json('answers')->nullable()->after('total');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pretest_results')) {
            Schema::table('pretest_results', function (Blueprint $table) {
                if (Schema::hasColumn('pretest_results', 'answers')) {
                    $table->dropColumn('answers');
                }
            });
        }
    }
};
