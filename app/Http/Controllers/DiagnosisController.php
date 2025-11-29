<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PretestResult;
use Illuminate\Support\Facades\DB;

class DiagnosisController extends Controller
{
    // ================================
    // HALAMAN DIAGNOSIS
    // ================================
    public function index()
    {
        $user = Auth::user();

        // Ambil hasil pretest terbaru siswa
        $latest = PretestResult::where('user_id', $user->id)->latest()->first();

        if (!$latest) {
            return redirect('/student/home')->with('error', 'Anda belum mengerjakan pretest.');
        }

        // Decode answers: { "5":"C", "4":"A", ... }
        $answers = json_decode($latest->answers, true);

        if (!is_array($answers) || count($answers) == 0) {
            return redirect('/student/home')->with('error', 'Jawaban pretest tidak ditemukan.');
        }

        // Ambil semua soal yang ada di answers
        $questions = DB::table('questions')
            ->whereIn('id', array_keys($answers))
            ->get();

        // Siapkan hitung KC
        $kc_info = [
            1 => 'Penjumlahan Pecahan',
            2 => 'Pengurangan Pecahan',
            3 => 'Perkalian Pecahan',
            4 => 'Pembagian Pecahan',
            5 => 'Perbandingan Pecahan',
            6 => 'Pecahan ke Desimal',
        ];

        // Inisialisasi error per KC
        $kc_errors = [1=>0,2=>0,3=>0,4=>0,5=>0,6=>0];

        // Hitung benar/salah
        foreach ($questions as $q) {
            $student_answer = $answers[$q->id];      // A/B/C/D
            $correct_answer = $q->correct_answer;    // A/B/C/D

            // Jika salah → tambah error pada KC
            if ($student_answer !== $correct_answer) {
                $kc_errors[$q->kc_id] += 1;
            }
        }

        // Cari KC dengan kesalahan terbanyak
        $weakest_kc = array_keys($kc_errors, max($kc_errors))[0];

        return view('student.diagnosis', [
            'latest'     => $latest,
            'kc_errors'  => $kc_errors,
            'kc_info'    => $kc_info,
            'recommend'  => $kc_info[$weakest_kc],
            'recommend_kc' => $weakest_kc
        ]);
    }



    // ================================
    // DASHBOARD SISWA
    // ================================
    public function dashboard()
    {
        $user = Auth::user();
        $latest = PretestResult::where('user_id', $user->id)->latest()->first();

        $recommend = null;
        $recommend_kc = null;

        if ($latest) {
            $answers = json_decode($latest->answers, true);

            if (is_array($answers) && count($answers) > 0) {

                $questions = DB::table('questions')
                    ->whereIn('id', array_keys($answers))
                    ->get();

                $kc_info = [
                    1 => 'Penjumlahan Pecahan',
                    2 => 'Pengurangan Pecahan',
                    3 => 'Perkalian Pecahan',
                    4 => 'Pembagian Pecahan',
                    5 => 'Perbandingan Pecahan',
                    6 => 'Pecahan ke Desimal',
                ];

                $kc_errors = [1=>0,2=>0,3=>0,4=>0,5=>0,6=>0];

                foreach ($questions as $q) {
                    $student_answer = $answers[$q->id];
                    if ($student_answer !== $q->correct_answer) {
                        $kc_errors[$q->kc_id] += 1;
                    }
                }

                $weakest_kc = array_keys($kc_errors, max($kc_errors))[0];

                $recommend = $kc_info[$weakest_kc];
                $recommend_kc = $weakest_kc;
            }
        }

        return view('dashboards.student', [
            'user' => $user,
            'recommend' => $recommend,
            'recommend_kc' => $recommend_kc
        ]);
    }
}
