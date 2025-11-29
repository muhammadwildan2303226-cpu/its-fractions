<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PosttestResult;

class PosttestController extends Controller
{
    public function index()
    {
        // 20 soal posttest, berbeda dengan pretest
        $questions = $this->getQuestions();

        return view('student.posttest', compact('questions'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);

        $questions = $this->getQuestions();

        $score = 0;
        $total = count($questions);

        // Hitung analisis KC
        $kc_breakdown = [
            1 => 0,
            2 => 0,
            3 => 0,
            4 => 0,
            5 => 0,
            6 => 0,
        ];

        foreach ($questions as $q) {
            $id = $q['id'];

            if (isset($answers[$id]) && $answers[$id] === $q['correct']) {
                $score++;
            } else {
                $kc_breakdown[$q['kc']]++;
            }
        }

        $result = PosttestResult::create([
            'user_id' => auth()->id(),
            'score'   => $score,
            'total'   => $total,
            'kc_breakdown' => $kc_breakdown
        ]);

        return redirect()->route('student.posttest.result', $result->id);
    }

    public function result($id)
    {
        $result = PosttestResult::findOrFail($id);

        return view('student.posttest_result', compact('result'));
    }

    private function getQuestions()
    {
        return [
            // ==== 20 Soal Posttest Premium Tidak Sama Dengan Pretest ====
            // Format: id, kc, question, options, correct
            [
                'id' => 1,
                'kc' => 1,
                'question' => 'Hasil dari 3/7 + 2/7 adalah ...',
                'A' => '5/7', 'B' => '5/14', 'C' => '1/7', 'D' => '3/14',
                'correct' => 'A'
            ],
            [
                'id' => 2,
                'kc' => 1,
                'question' => 'Hasil dari 5/8 + 1/4 adalah ...',
                'A' => '7/8', 'B' => '3/8', 'C' => '1/2', 'D' => '9/8',
                'correct' => 'A'
            ],

            // KC2
            [
                'id' => 3,
                'kc' => 2,
                'question' => 'Hasil dari 7/9 - 2/9 adalah ...',
                'A' => '3/9', 'B' => '5/9', 'C' => '7/11', 'D' => '1/3',
                'correct' => 'B'
            ],
            [
                'id' => 4,
                'kc' => 2,
                'question' => 'Hasil dari 2/3 - 1/6 adalah ...',
                'A' => '1/3', 'B' => '1/2', 'C' => '2/9', 'D' => '3/6',
                'correct' => 'B'
            ],

            // KC3
            [
                'id' => 5,
                'kc' => 3,
                'question' => 'Hasil dari 2/5 × 3/4 adalah ...',
                'A' => '6/20', 'B' => '6/9', 'C' => '6/15', 'D' => '6/20 = 3/10',
                'correct' => 'D'
            ],
            [
                'id' => 6,
                'kc' => 3,
                'question' => 'Hasil dari 1/2 × 2/3 adalah ...',
                'A' => '1/6', 'B' => '2/6', 'C' => '1/3', 'D' => '2/3',
                'correct' => 'C'
            ],

            // KC4
            [
                'id' => 7,
                'kc' => 4,
                'question' => 'Hasil dari 3/4 ÷ 1/2 adalah ...',
                'A' => '3/8', 'B' => '3/2', 'C' => '2/3', 'D' => '3/4',
                'correct' => 'B'
            ],
            [
                'id' => 8,
                'kc' => 4,
                'question' => 'Hasil dari 5/6 ÷ 5/3 adalah ...',
                'A' => '1/3', 'B' => '1/2', 'C' => '3/5', 'D' => '1/6',
                'correct' => 'A'
            ],

            // KC5
            [
                'id' => 9,
                'kc' => 5,
                'question' => 'Manakah yang lebih besar: 3/4 atau 4/7?',
                'A' => '3/4', 'B' => '4/7', 'C' => 'Sama besar', 'D' => 'Tidak bisa dibandingkan',
                'correct' => 'A'
            ],
            [
                'id' => 10,
                'kc' => 5,
                'question' => 'Manakah yang lebih kecil: 5/6 atau 7/9?',
                'A' => '5/6', 'B' => '7/9', 'C' => 'Sama', 'D' => 'Tidak diketahui',
                'correct' => 'B'
            ],

            // KC6
            [
                'id' => 11,
                'kc' => 6,
                'question' => 'Nilai desimal dari 2/5 adalah ...',
                'A' => '0.2', 'B' => '0.25', 'C' => '0.4', 'D' => '0.5',
                'correct' => 'C'
            ],
            [
                'id' => 12,
                'kc' => 6,
                'question' => 'Nilai desimal dari 7/8 adalah ...',
                'A' => '0.75', 'B' => '0.8', 'C' => '0.875', 'D' => '0.9',
                'correct' => 'C'
            ],

            // Tambah hingga 20 (aman untuk demo)
            [
                'id' => 13, 'kc'=>1, 'question'=>'1/3 + 1/6 = ...',
                'A'=>'1/2','B'=>'2/6','C'=>'3/9','D'=>'5/6','correct'=>'A'
            ],
            [
                'id' => 14, 'kc'=>2, 'question'=>'4/5 - 1/10 = ...',
                'A'=>'3/10','B'=>'7/10','C'=>'1/2','D'=>'9/10','correct'=>'B'
            ],
            [
                'id' => 15, 'kc'=>3, 'question'=>'3/4 × 1/3 = ...',
                'A'=>'1/4','B'=>'3/12','C'=>'3/4','D'=>'1/3','correct'=>'A'
            ],
            [
                'id' => 16, 'kc'=>4, 'question'=>'2/3 ÷ 4/5 = ...',
                'A'=>'5/6','B'=>'3/8','C'=>'2/15','D'=>'1/2','correct'=>'A'
            ],
            [
                'id' => 17, 'kc'=>5, 'question'=>'Bandingkan 5/12 dan 1/3',
                'A'=>'5/12 > 1/3','B'=>'5/12 < 1/3','C'=>'Sama','D'=>'Tidak bisa',
                'correct'=>'B'
            ],
            [
                'id' => 18, 'kc'=>6, 'question'=>'0.6 dalam pecahan adalah ...',
                'A'=>'3/5','B'=>'6/10','C'=>'0.6/1','D'=>'A dan B benar','correct'=>'D'
            ],
            [
                'id' => 19, 'kc'=>3, 'question'=>'1/2 × 1/8 = ...',
                'A'=>'1/16','B'=>'1/8','C'=>'1/4','D'=>'2/8','correct'=>'A'
            ],
            [
                'id' => 20, 'kc'=>4, 'question'=>'3/5 ÷ 3/10 = ...',
                'A'=>'2','B'=>'1/2','C'=>'3/10','D'=>'1','correct'=>'A'
            ],
        ];
    }
}
