@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center items-center 
    bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white rounded-xl px-6 py-16 shadow-xl">

    <h1 class="text-4xl md:text-5xl font-extrabold drop-shadow-lg mb-4 text-center leading-tight">
        INTELLIGENT TUTORING SYSTEM (ITS)<br>
        <span class="text-yellow-300">Berbasis Rule-Based Expert System</span><br>
        untuk Pembelajaran Diagnostik Operasi Pecahan
    </h1>

    <p class="text-lg md:text-xl max-w-3xl text-center mb-10 opacity-90">
        Sistem pembelajaran cerdas yang mampu mendiagnosis pemahaman siswa terhadap 
        <strong>operasi pecahan</strong> menggunakan 
        <strong>Rule-Based Expert System</strong> serta analisis 
        <strong>Knowledge Component (KC)</strong> untuk memberikan materi adaptif sesuai kebutuhan siswa.
    </p>

    <div class="flex flex-col md:flex-row gap-4">
        @guest
            <a href="{{ route('login') }}"
                class="px-8 py-3 bg-white text-indigo-700 font-semibold rounded-lg shadow-lg 
                hover:bg-gray-200 transition-all">
                Mulai Login
            </a>

            <a href="{{ route('register') }}"
                class="px-8 py-3 bg-yellow-300 text-indigo-900 font-semibold rounded-lg shadow-lg 
                hover:bg-yellow-200 transition-all">
                Daftar Akun Baru
            </a>
        @endguest

        @auth
            <a href="{{ route('dashboard') }}"
                class="px-10 py-3 bg-white text-indigo-800 font-bold rounded-lg shadow-lg 
                hover:bg-gray-200 transition-all">
                Masuk Dashboard
            </a>
        @endauth
    </div>

</div>

<div class="grid md:grid-cols-3 gap-6 mt-16 mb-12">

    <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-xl transition border-t-4 border-indigo-600">
        <h3 class="text-xl font-bold text-indigo-700 mb-3">Pretest Diagnostik</h3>
        <p class="text-gray-600">Mengidentifikasi kelemahan siswa berdasarkan KC (Knowledge Component).</p>
    </div>

    <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-xl transition border-t-4 border-purple-600">
        <h3 class="text-xl font-bold text-purple-700 mb-3">Materi Adaptif</h3>
        <p class="text-gray-600">Materi otomatis direkomendasikan menggunakan Rule-Based Expert System.</p>
    </div>

    <div class="p-6 bg-white rounded-xl shadow-md hover:shadow-xl transition border-t-4 border-pink-600">
        <h3 class="text-xl font-bold text-pink-700 mb-3">Posttest Evaluatif</h3>
        <p class="text-gray-600">Mengukur perkembangan penguasaan siswa setelah proses pembelajaran.</p>
    </div>

</div>
@endsection
