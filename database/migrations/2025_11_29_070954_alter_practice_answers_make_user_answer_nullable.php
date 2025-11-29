<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Gunakan raw SQL agar tidak perlu doctrine/dbal
        // Pastikan tipe kolom sesuai (VARCHAR(1))
        DB::statement("ALTER TABLE `practice_answers` MODIFY COLUMN `user_answer` VARCHAR(1) NULL DEFAULT NULL");
    }

    public function down(): void
    {
        // Kembalikan ke NOT NULL tanpa default (asumsi sebelumnya NOT NULL)
        DB::statement("ALTER TABLE `practice_answers` MODIFY COLUMN `user_answer` VARCHAR(1) NOT NULL");
    }
};
