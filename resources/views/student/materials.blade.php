<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Materi Adaptif - KC</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
        background: #eef3ff;
    }

    /* HEADER */
    .header {
        background: #4C6EF5;
        padding: 22px;
        color: white;
        text-align: center;
        font-size: 26px;
        font-weight: 700;
        box-shadow: 0 2px 12px rgba(0,0,0,0.15);
    }

    /* BACK BUTTON */
    .btn-back {
        display: inline-block;
        background: #4C6EF5;
        color: white;
        padding: 10px 18px;
        margin: 20px 30px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: 0.25s;
    }
    .btn-back:hover {
        background: #3B58C8;
    }

    /* CONTAINER GRID */
    .container {
        padding: 0 30px 40px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }

    /* CARD */
    .card {
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        border-left: 8px solid #4C6EF5;
        transition: 0.25s;
        cursor: pointer;
        text-decoration: none;
        color: black;
        display: block;
    }
    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    }

    .title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .icon {
        font-size: 22px;
    }

    p {
        font-size: 14px;
        color: #444;
        margin: 0;
    }
</style>

</head>

<body>

<div class="header">📘 Materi Adaptif Berdasarkan Komponen Kompetensi (KC)</div>

<a href="{{ route('student.home') }}" class="btn-back">← Kembali ke Dashboard</a>

<div class="container">

    @foreach ($materials as $kc => $name)
        <a href="{{ route('student.material.detail', $kc) }}" class="card">

            <div class="title">
                <span class="icon">📘</span> KC {{ $kc }}
            </div>

            <p>{{ $name }}</p>
        </a>
    @endforeach

</div>

</body>
</html>
