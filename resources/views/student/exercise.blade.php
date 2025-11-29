<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Latihan Adaptif {{ $title }}</title>

<style>
body { background:#eef2ff; font-family:Poppins; padding:30px; }
.box {
    max-width:900px; margin:auto; background:white;
    padding:30px; border-radius:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}
.question { margin-bottom:25px; }
.btn {
    background:#4a6cf7; color:white; padding:12px 22px;
    border-radius:10px; font-weight:600; border:none;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="box">
    <h2>Latihan KC: {{ $title }}</h2>

    <form action="{{ route('student.exercise.submit', $kc) }}" method="POST">
        @csrf

        @foreach ($questions as $i => $q)
            <div class="question">
                <h4>{{ $i+1 }}. {{ $q['q'] }}</h4>

                @foreach ($q['options'] as $opt)
                    <label>
                        <input type="radio" name="q{{ $i }}" value="{{ $opt }}" required>
                        {{ $opt }}
                    </label><br>
                @endforeach

            </div>
        @endforeach

        <button class="btn">Kirim Jawaban</button>
    </form>

</div>

</body>
</html>
