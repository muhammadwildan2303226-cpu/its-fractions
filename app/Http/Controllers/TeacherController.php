<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PretestResult;
use App\Models\PosttestResult;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $students = User::where('role', 'student')->get();

        $avgPre = PretestResult::avg('score');
        $avgPost = PosttestResult::avg('score');

        return view('dashboards.teacher', [
            'students' => $students,
            'avgPre' => round($avgPre, 2),
            'avgPost' => round($avgPost, 2),
            'user' => auth()->user()
        ]);
    }
}
