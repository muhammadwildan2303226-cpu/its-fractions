<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\PracticeResult;
use App\Models\PracticeAnswer;
use Illuminate\Support\Facades\Auth;

class PracticeController extends Controller
{
    public function start($kc)
    {
        $questions = Question::where('kc_id', $kc)
            ->inRandomOrder()
            ->limit(5)
            ->get();

        return view('student.practice', [
            'kc' => $kc,
            'questions' => $questions
        ]);
    }

    public function submit(Request $request, $kc)
    {
        // Ambil array answers yang dikirim (format: answers[question_id] => 'A'|'B'...)
        $answers = $request->input('answers', []);

        // Hitung berapa soal yang seharusnya dikerjakan (ambil total dari DB untuk KC)
        $expectedQuestions = Question::where('kc_id', $kc)->limit(5)->count();

        // Hitung skor — jika siswa melewatkan soal, treat as incorrect
        $score = 0;

        // Simpan hasil practice result (pastikan kc_id diisi)
        $result = PracticeResult::create([
            'user_id' => Auth::id(),
            'kc_id'   => $kc,
            'score'   => 0, // sementara, update nanti
            'total'   => $expectedQuestions,
        ]);

        // Loop soal yang tampil — agar kita menyimpan jawaban untuk setiap soal yang diberikan
        $questions = Question::where('kc_id', $kc)->inRandomOrder()->limit(5)->get();

        foreach ($questions as $q) {
            $qid = $q->id;

            // Ambil jawaban dari request jika ada, jika tidak -> null
            $userAnswer = array_key_exists($qid, $answers) ? $answers[$qid] : null;

            // Normalisasi jawaban ke uppercase atau null
            $userAnswer = $userAnswer !== null ? strtoupper(trim($userAnswer)) : null;

            $isCorrect = ($userAnswer !== null) && ($userAnswer === strtoupper($q->correct_answer));

            if ($isCorrect) {
                $score++;
            }

            // Simpan per-question answer — pastikan user_answer dikirim (boleh NULL)
            PracticeAnswer::create([
                'practice_result_id' => $result->id,
                'question_id'        => $qid,
                'user_answer'        => $userAnswer,           // bisa NULL
                'correct_answer'     => strtoupper($q->correct_answer),
                'is_correct'         => $isCorrect,
            ]);
        }

        // Update skor final
        $result->score = $score;
        $result->save();

        // Redirect ke halaman hasil
        return redirect()->route('student.practice.result', $kc)
            ->with('success', "Latihan selesai. Skor: $score / $expectedQuestions");
    }

    public function result($kc)
    {
        $result = PracticeResult::where('user_id', Auth::id())
            ->where('kc_id', $kc)
            ->latest()
            ->firstOrFail();

        $answers = PracticeAnswer::where('practice_result_id', $result->id)->get();

        return view('student.practice_result', [
            'kc' => $kc,
            'result' => $result,
            'answers' => $answers
        ]);
    }
}
