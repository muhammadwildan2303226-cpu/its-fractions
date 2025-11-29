<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Latihan Adaptif</title>

<style>
    body { background:#eef2ff; font-family:Poppins; padding:30px; }
    .box {
        background:white; padding:35px; border-radius:18px;
        max-width:900px; margin:auto;
        box-shadow:0 8px 25px rgba(0,0,0,0.1);
    }
    h2 { font-size:28px; margin-bottom:15px; color:#3050f0; }
    .result { font-size:18px; margin-bottom:20px; }
    .correct { color:#22c55e; }
    .wrong { color:#ef4444; }
    .back {
        display:inline-block;
        background:#4c6ef5;
        color:white;
        padding:10px 16px;
        border-radius:10px;
        text-decoration:none;
        margin-top:20px;
        font-weight:600;
    }
</style>
</head>

<body>

<div class="box">

    <h2>Hasil Latihan Adaptif KC {{ $result->kc_id }}</h2>

    <p class="result">
        Skor Kamu: <b>{{ $result->score }}</b> dari <b>{{ $result->total }}</b>
    </p>

    <hr><br>

    <h3>Umpan Balik Per Soal:</h3>

    @foreach($answers as $ans)
        <div style="margin-bottom:20px;">
            <b>{{ $loop->iteration }}. {{ $ans->question->question }}</b><br>

            Jawaban Kamu:
            @if($ans->is_correct)
                <span class="correct">{{ $ans->user_answer }} ✔</span>
            @else
                <span class="wrong">{{ $ans->user_answer }} ✘</span>
            @endif
            <br>

            Jawaban Benar:
            <span style="color:#16a34a; font-weight:600;">{{ $ans->correct_answer }}</span>
        </div>
    @endforeach

    <a class="back" href="{{ route('student.materials') }}">Kembali ke Modul</a>

    <!-- 🔥 PERBAIKAN UTAMA DI SINI -->
    <a class="back" style="margin-left:12px;background:#22c55e"
        href="{{ route('student.practice.start', ['kc' => $result->kc_id]) }}">
        Ulangi Latihan
    </a>

</div>

</body>
</html>
