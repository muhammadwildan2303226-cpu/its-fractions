<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('questions')->delete(); // Kosongkan tabel sebelum isi

        DB::table('questions')->insert([
            // ===================== KC 1 — Penjumlahan Pecahan =====================
            [
                'question' => '1/2 + 1/3 = ?',
                'option_a' => '4/6',
                'option_b' => '5/6',
                'option_c' => '6/6',
                'option_d' => '2/3',
                'correct_answer' => 'B',
                'kc_id' => 1
            ],
            [
                'question' => '3/4 + 1/8 = ?',
                'option_a' => '6/8',
                'option_b' => '7/8',
                'option_c' => '5/8',
                'option_d' => '8/8',
                'correct_answer' => 'B',
                'kc_id' => 1
            ],
            [
                'question' => '2/5 + 3/10 = ?',
                'option_a' => '7/10',
                'option_b' => '4/10',
                'option_c' => '1/2',
                'option_d' => '3/5',
                'correct_answer' => 'A',
                'kc_id' => 1
            ],
            [
                'question' => '1/6 + 1/3 = ?',
                'option_a' => '1/2',
                'option_b' => '2/9',
                'option_c' => '3/6',
                'option_d' => '3/9',
                'correct_answer' => 'A',
                'kc_id' => 1
            ],

            // ===================== KC 2 — Pengurangan Pecahan =====================
            [
                'question' => '3/4 - 1/8 = ?',
                'option_a' => '5/8',
                'option_b' => '6/8',
                'option_c' => '3/8',
                'option_d' => '2/8',
                'correct_answer' => 'A',
                'kc_id' => 2
            ],
            [
                'question' => '5/6 - 1/3 = ?',
                'option_a' => '4/6',
                'option_b' => '3/6',
                'option_c' => '2/6',
                'option_d' => '1/6',
                'correct_answer' => 'A',
                'kc_id' => 2
            ],
            [
                'question' => '7/10 - 1/5 = ?',
                'option_a' => '3/10',
                'option_b' => '5/10',
                'option_c' => '4/10',
                'option_d' => '6/10',
                'correct_answer' => 'C',
                'kc_id' => 2
            ],
            [
                'question' => '4/5 - 1/2 = ?',
                'option_a' => '1/10',
                'option_b' => '2/10',
                'option_c' => '3/10',
                'option_d' => '4/10',
                'correct_answer' => 'C',
                'kc_id' => 2
            ],

            // ===================== KC 3 — Perkalian Pecahan =====================
            [
                'question' => '1/2 × 1/4 = ?',
                'option_a' => '1/8',
                'option_b' => '1/6',
                'option_c' => '1/4',
                'option_d' => '2/6',
                'correct_answer' => 'A',
                'kc_id' => 3
            ],
            [
                'question' => '2/3 × 3/5 = ?',
                'option_a' => '6/8',
                'option_b' => '2/5',
                'option_c' => '6/15',
                'option_d' => '6/5',
                'correct_answer' => 'B',
                'kc_id' => 3
            ],
            [
                'question' => '3/4 × 2/3 = ?',
                'option_a' => '6/12',
                'option_b' => '1/2',
                'option_c' => '3/5',
                'option_d' => '5/6',
                'correct_answer' => 'B',
                'kc_id' => 3
            ],
            [
                'question' => '5/6 × 1/2 = ?',
                'option_a' => '5/12',
                'option_b' => '6/12',
                'option_c' => '4/12',
                'option_d' => '3/12',
                'correct_answer' => 'A',
                'kc_id' => 3
            ],

            // ===================== KC 4 — Pembagian Pecahan =====================
            [
                'question' => '1/2 ÷ 1/4 = ?',
                'option_a' => '4/2',
                'option_b' => '2',
                'option_c' => '1/8',
                'option_d' => '1/2',
                'correct_answer' => 'B',
                'kc_id' => 4
            ],
            [
                'question' => '2/3 ÷ 1/6 = ?',
                'option_a' => '1',
                'option_b' => '2',
                'option_c' => '4',
                'option_d' => '6',
                'correct_answer' => 'C',
                'kc_id' => 4
            ],
            [
                'question' => '3/4 ÷ 3/8 = ?',
                'option_a' => '2',
                'option_b' => '1/2',
                'option_c' => '3/2',
                'option_d' => '3/8',
                'correct_answer' => 'A',
                'kc_id' => 4
            ],
            [
                'question' => '5/6 ÷ 1/3 = ?',
                'option_a' => '5/18',
                'option_b' => '5/6',
                'option_c' => '5/3',
                'option_d' => '1/2',
                'correct_answer' => 'C',
                'kc_id' => 4
            ],

            // ===================== KC 5 — Perbandingan Pecahan =====================
            [
                'question' => 'Manakah yang lebih besar?',
                'option_a' => '1/2',
                'option_b' => '3/4',
                'option_c' => '2/5',
                'option_d' => '4/10',
                'correct_answer' => 'B',
                'kc_id' => 5
            ],
            [
                'question' => 'Manakah yang lebih kecil?',
                'option_a' => '2/3',
                'option_b' => '1/4',
                'option_c' => '3/5',
                'option_d' => '5/6',
                'correct_answer' => 'B',
                'kc_id' => 5
            ],

            // ===================== KC 6 — Pecahan ke Desimal =====================
            [
                'question' => '1/2 dalam bentuk desimal adalah ?',
                'option_a' => '0.2',
                'option_b' => '0.4',
                'option_c' => '0.5',
                'option_d' => '0.8',
                'correct_answer' => 'C',
                'kc_id' => 6
            ],
            [
                'question' => '3/4 dalam bentuk desimal adalah ?',
                'option_a' => '0.25',
                'option_b' => '0.50',
                'option_c' => '0.75',
                'option_d' => '1.25',
                'correct_answer' => 'C',
                'kc_id' => 6
            ],
        ]);
    }
}
