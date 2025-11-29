<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Latihan</title>
<style>
body { background:#eef2ff; font-family:Poppins; padding:30px; }
.box {
    max-width:900px; margin:auto; background:white;
    padding:30px; border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}
.correct { color:green; font-weight:bold; }
.wrong { color:red; font-weight:bold; }
.btn {
    padding:12px 18px; background:#4a6cf7; color:white;
    border-radius:10px; text-decoration:none; font-weight:600;
}
</style>
</head>
<body>

<div class="box">
    <h2>Hasil Latihan KC: {{ $title }}</h2>
    <h3>Skor: {{ $score }} / {{ count($questions) }}</h3>

    <hr>

    @foreach ($questions as $i => $q)
        <p><b>{{ $i+1 }}. {{ $q['q'] }}</b></p>

        @if ($feedback[$i]['status'] == 'correct')
            <p class="correct">✔ Benar! {{ $feedback[$i]['text'] }}</p>
        @else
            <p class="wrong">✘ Salah. {{ $feedback[$i]['text'] }}</p>
        @endif

        <hr>
    @endforeach

    <a href="{{ route('student.material.detail', $kc) }}" class="btn">← Kembali ke Materi</a>
</div>

</body>
</html>
