<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Posttest</title>

<style>
body { background:#eef2ff; font-family:Poppins; padding:30px; }
.box {
    max-width:900px; margin:auto; background:white; padding:35px;
    border-radius:18px; box-shadow:0 6px 20px rgba(0,0,0,0.12);
}
.score {
    font-size:40px; text-align:center; font-weight:800;
    color:#3b57f5; margin-bottom:10px;
}
.kc-box {
    background:#f7f8ff; padding:15px; border-radius:12px;
    margin-bottom:12px; border-left:6px solid #4C6EF5;
}
.back-btn {
    display:block; text-align:center; background:#4C6EF5;
    padding:14px; color:white; border-radius:12px; text-decoration:none;
    font-size:18px; margin-top:25px;
}
</style>
</head>

<body>

<div class="box">

<h2 style="text-align:center;">📊 Hasil Posttest</h2>

<div class="score">{{ $result->score }} / {{ $result->total }}</div>

<h3>Analisis Komponen Kompetensi (KC)</h3>

@php
$kc_names = [
    1=>'Penjumlahan Pecahan',
    2=>'Pengurangan Pecahan',
    3=>'Perkalian Pecahan',
    4=>'Pembagian Pecahan',
    5=>'Perbandingan Pecahan',
    6=>'Pecahan ke Desimal'
];
@endphp

@foreach ($result->kc_breakdown as $kc => $mistakes)
<div class="kc-box">
    <b>Kc {{ $kc }} — {{ $kc_names[$kc] }}</b><br>
    Kesalahan: <b>{{ $mistakes }}</b>
</div>
@endforeach

<a href="/student/materials" class="back-btn">← Kembali ke Modul</a>

</div>
</body>
</html>
