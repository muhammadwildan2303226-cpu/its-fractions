<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Materi KC</title>

<style>
    body { background:#eef2ff; font-family:Poppins; padding:40px; }
    .box {
        background:white; padding:35px; border-radius:18px;
        max-width:900px; margin:auto;
        box-shadow:0 8px 25px rgba(0,0,0,0.1);
    }
    h2 { font-size:28px; color:#3050f0; margin-bottom:10px; }
    p { font-size:16px; line-height:1.8; }
    .btn-back {
        display:inline-block;
        padding:10px 16px;
        background:#4c6ef5;
        color:white; text-decoration:none;
        border-radius:10px;
        margin-bottom:20px;
    }
</style>
</head>

<body>

<div class="box">

    <a class="btn-back" href="{{ route('student.materials') }}">
        ← Kembali ke Modul
    </a>

    <h2>{{ $material['title'] }}</h2>

    <div style="margin-top:20px;">
        {!! $material['content'] !!}
    </div>

    <!-- 🔥 TOMBOL LATIHAN ADAPTIF (VERSI FINAL) -->
    <a href="{{ route('student.practice.start', ['kc' => $kc]) }}"
       style="
            display:block;
            margin-top:40px;
            text-align:center;
            background:#3b6ff5;
            color:white;
            padding:18px;
            border-radius:12px;
            text-decoration:none;
            font-size:18px;
            font-weight:600;
       ">
        ➤ Mulai Latihan Adaptif KC {{ $kc }}
    </a>

</div>

</body>
</html>
