<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Posttest</title>
<style>
body { background:#eef2ff; font-family:Poppins; padding:30px; margin:0; }
.container {
    max-width:900px; margin:auto; background:white; padding:35px;
    border-radius:18px; box-shadow:0 6px 20px rgba(0,0,0,0.12);
}
h2 { text-align:center; color:#3b57f5; font-size:30px; font-weight:700; }
.question-box {
    background:#f6f7ff; padding:20px; margin-top:20px;
    border-left:8px solid #4C6EF5; border-radius:12px;
}
button {
    background:#4C6EF5; color:white; width:100%; padding:16px;
    border:none; border-radius:14px; font-size:18px; cursor:pointer;
    margin-top:25px; font-weight:600;
}
button:hover { background:#3a56d4; }
</style>
</head>
<body>

<div class="container">
<h2>🧠 Posttest — Evaluasi Akhir</h2>
<p style="text-align:center;color:#555;">Jawablah 20 soal berikut untuk melihat perkembanganmu.</p>

<form method="POST" action="{{ route('student.posttest.submit') }}">
@csrf

@foreach ($questions as $q)
<div class="question-box">
    <p><b>{{ $loop->iteration }}. {{ $q['question'] }}</b></p>

    @foreach (['A','B','C','D'] as $opt)
    <label style="display:block;margin:6px 0;">
        <input type="radio" name="answers[{{ $q['id'] }}]" value="{{ $opt }}" required>
        {{ $opt }}. {{ $q[$opt] }}
    </label>
    @endforeach
</div>
@endforeach

<button type="submit">Selesai & Lihat Hasil →</button>
</form>

</div>

</body>
</html>
