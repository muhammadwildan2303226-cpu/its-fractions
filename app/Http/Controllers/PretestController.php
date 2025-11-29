<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\PretestResult;
use Illuminate\Support\Facades\Auth;

class PretestController extends Controller
{
    public function index()
    {
        $questions = Question::inRandomOrder()->limit(20)->get();
        return view('student.pretest', compact('questions'));
    }

    public function submit(Request $request)
    {
        $answers = $request->input('answers', []);
        $score = 0;

        foreach ($answers as $id => $studentAnswer) {
            $q = Question::find($id);

            if ($q && strtoupper($studentAnswer) === strtoupper($q->correct_answer)) {
                $score++;
            }
        }

        PretestResult::create([
            'user_id' => Auth::id(),
            'score'   => $score,
            'total'   => 20,
            'answers' => json_encode($answers)
        ]);

        return redirect()->route('student.diagnosis')
            ->with('success', 'Pretest selesai!');
    }
}
