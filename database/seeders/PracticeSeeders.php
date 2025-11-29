<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class PracticeSeeders extends Seeder
{
    public function run(): void
    {
        $data = [

            1 => [
                [
                    'q' => 'Hasil dari 1/4 + 2/4 adalah …',
                    'a' => '3/4',
                    'b' => '2/8',
                    'c' => '1/6',
                    'd' => '4/8',
                    'correct' => 'A'
                ],
                [
                    'q' => 'Hasil dari 1/3 + 1/6 = …',
                    'a' => '1/2',
                    'b' => '2/6',
                    'c' => '4/6',
                    'd' => '3/12',
                    'correct' => 'A'
                ],
                [
                    'q' => '3/5 + 2/5 = …',
                    'a' => '5/5',
                    'b' => '3/10',
                    'c' => '1/5',
                    'd' => '7/5',
                    'correct' => 'A'
                ],
                [
                    'q' => 'Hasil dari 2/3 + 1/9 = …',
                    'a' => '7/9',
                    'b' => '3/12',
                    'c' => '1/3',
                    'd' => '2/9',
                    'correct' => 'A'
                ],
                [
                    'q' => '1/2 + 2/3 = …',
                    'a' => '7/6',
                    'b' => '1/3',
                    'c' => '3/5',
                    'd' => '2/12',
                    'correct' => 'A'
                ],
            ],

            /* ===== KC 2 ===== */
            2 => [
                [
                    'q' => 'Hasil dari 3/4 - 1/4 = …',
                    'a' => '2/4',
                    'b' => '1/8',
                    'c' => '3/8',
                    'd' => '4/8',
                    'correct' => 'A'
                ],
                [
                    'q' => '5/6 - 1/3 = …',
                    'a' => '3/6',
                    'b' => '4/6',
                    'c' => '1/6',
                    'd' => '5/9',
                    'correct' => 'A'
                ],
                [
                    'q' => '7/10 - 2/10 = …',
                    'a' => '5/10',
                    'b' => '2/20',
                    'c' => '3/10',
                    'd' => '4/5',
                    'correct' => 'A'
                ],
                [
                    'q' => '2/3 - 1/9 = …',
                    'a' => '5/9',
                    'b' => '3/9',
                    'c' => '1/3',
                    'd' => '7/9',
                    'correct' => 'A'
                ],
                [
                    'q' => '4/5 - 1/2 = …',
                    'a' => '3/10',
                    'b' => '2/5',
                    'c' => '1/5',
                    'd' => '7/10',
                    'correct' => 'A'
                ],
            ],

            /* ===== KC 3 ===== */
            3 => [
                [
                    'q' => 'Hasil dari 1/2 × 2/3 = …',
                    'a' => '1/3',
                    'b' => '2/6',
                    'c' => '3/6',
                    'd' => '4/3',
                    'correct' => 'A'
                ],
                [
                    'q' => '2/5 × 3/4 = …',
                    'a' => '6/20',
                    'b' => '2/4',
                    'c' => '5/4',
                    'd' => '6/9',
                    'correct' => 'A'
                ],
                [
                    'q' => '3/7 × 2/3 = …',
                    'a' => '2/7',
                    'b' => '3/10',
                    'c' => '6/7',
                    'd' => '1/7',
                    'correct' => 'A'
                ],
                [
                    'q' => '4/5 × 1/2 = …',
                    'a' => '4/10',
                    'b' => '3/10',
                    'c' => '2/5',
                    'd' => '1/5',
                    'correct' => 'A'
                ],
                [
                    'q' => '3/4 × 3/5 = …',
                    'a' => '9/20',
                    'b' => '3/20',
                    'c' => '1/20',
                    'd' => '12/20',
                    'correct' => 'A'
                ],
            ],

            /* ===== KC 4 ===== */
            4 => [
                [
                    'q' => 'Hasil dari 1/2 ÷ 1/4 = …',
                    'a' => '2',
                    'b' => '1/8',
                    'c' => '1/2',
                    'd' => '4',
                    'correct' => 'A'
                ],
                [
                    'q' => '2/3 ÷ 1/6 = …',
                    'a' => '4',
                    'b' => '2',
                    'c' => '1/3',
                    'd' => '6',
                    'correct' => 'A'
                ],
                [
                    'q' => '3/4 ÷ 3/8 = …',
                    'a' => '2',
                    'b' => '1/2',
                    'c' => '3/4',
                    'd' => '3/2',
                    'correct' => 'A'
                ],
                [
                    'q' => '5/6 ÷ 5/12 = …',
                    'a' => '2',
                    'b' => '1',
                    'c' => '5/12',
                    'd' => '10',
                    'correct' => 'A'
                ],
                [
                    'q' => '4/5 ÷ 2/5 = …',
                    'a' => '2',
                    'b' => '4/10',
                    'c' => '1/2',
                    'd' => '5/4',
                    'correct' => 'A'
                ],
            ],

            /* ===== KC 5 ===== */
            5 => [
                [
                    'q' => 'Manakah yang lebih besar? 3/4 atau 2/3?',
                    'a' => '3/4',
                    'b' => '2/3',
                    'c' => 'Sama besar',
                    'd' => 'Tidak diketahui',
                    'correct' => 'A'
                ],
                [
                    'q' => 'Manakah yang lebih besar? 5/8 atau 1/2?',
                    'a' => '5/8',
                    'b' => '1/2',
                    'c' => 'Sama besar',
                    'd' => 'Tidak tahu',
                    'correct' => 'A'
                ],
                [
                    'q' => 'Manakah yang lebih kecil? 3/5 atau 4/7?',
                    'a' => '4/7',
                    'b' => '3/5',
                    'c' => 'Sama besar',
                    'd' => 'Tidak tahu',
                    'correct' => 'A'
                ],
                [
                    'q' => 'Urutkan dari terbesar: 1/2, 2/3, 3/4',
                    'a' => '3/4, 2/3, 1/2',
                    'b' => '1/2, 2/3, 3/4',
                    'c' => '2/3, 3/4, 1/2',
                    'd' => '1/2, 3/4, 2/3',
                    'correct' => 'A'
                ],
                [
                    'q' => 'Manakah yang lebih besar? 7/10 atau 3/4?',
                    'a' => '3/4',
                    'b' => '7/10',
                    'c' => 'Sama besar',
                    'd' => 'Tidak tahu',
                    'correct' => 'A'
                ],
            ],

            /* ===== KC 6 ===== */
            6 => [
                [
                    'q' => '1/4 dalam desimal adalah …',
                    'a' => '0.25',
                    'b' => '0.5',
                    'c' => '0.75',
                    'd' => '0.125',
                    'correct' => 'A'
                ],
                [
                    'q' => '3/5 dalam desimal adalah …',
                    'a' => '0.6',
                    'b' => '0.3',
                    'c' => '0.8',
                    'd' => '0.5',
                    'correct' => 'A'
                ],
                [
                    'q' => '1/2 dalam desimal adalah …',
                    'a' => '0.5',
                    'b' => '0.4',
                    'c' => '0.25',
                    'd' => '0.75',
                    'correct' => 'A'
                ],
                [
                    'q' => '2/8 dalam desimal adalah …',
                    'a' => '0.25',
                    'b' => '0.5',
                    'c' => '0.75',
                    'd' => '0.125',
                    'correct' => 'A'
                ],
                [
                    'q' => '2/3 dalam desimal mendekati …',
                    'a' => '0.67',
                    'b' => '0.33',
                    'c' => '0.5',
                    'd' => '0.44',
                    'correct' => 'A'
                ],
            ],

        ];

        foreach ($data as $kc => $questions) {
            foreach ($questions as $item) {

                Question::create([
                    'kc_id' => $kc,
                    'question' => $item['q'],
                    'option_a' => $item['a'],
                    'option_b' => $item['b'],
                    'option_c' => $item['c'],
                    'option_d' => $item['d'],
                    'correct_answer' => $item['correct'],
                ]);
            }
        }
    }
}
