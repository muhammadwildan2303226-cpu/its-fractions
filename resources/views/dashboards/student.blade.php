<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Siswa</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
        background: #eef1f7;
        display: flex;
        height: 100vh;
        overflow: hidden;
    }

    /* SIDEBAR */
    .sidebar {
        width: 260px;
        background: #4C6EF5;
        color: #fff;
        display: flex;
        flex-direction: column;
        padding: 25px;
        box-sizing: border-box;
    }

    .sidebar h2 {
        font-size: 22px;
        margin: 0 0 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
    }

    .menu {
        flex-grow: 1;
        overflow-y: auto;
    }

    .menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        color: white;
        text-decoration: none;
        padding: 12px 12px;
        border-radius: 10px;
        margin-bottom: 12px;
        font-size: 15px;
        transition: background 0.25s, padding-left 0.25s;
    }

    .menu a:hover {
        background: rgba(255,255,255,0.25);
        padding-left: 18px;
    }

    /* LOGOUT BUTTON */
    .logout-btn button {
        width: 100%;
        background: #e63946;
        border: none;
        padding: 12px;
        border-radius: 10px;
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .logout-btn button:hover {
        opacity: 0.85;
    }

    /* MAIN CONTENT */
    .main {
        flex-grow: 1;
        background: #f4f7ff;
        padding: 30px 40px;
        overflow-y: auto;
        height: 100vh;
        box-sizing: border-box;
    }

    .header-title {
        font-size: 28px;
        font-weight: 700;
        color: #1f1f1f;
        margin-bottom: 20px;
    }

    .card {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0px 5px 14px rgba(0,0,0,0.1);
    }

    .card h2 {
        margin: 0 0 10px;
        font-size: 22px;
        font-weight: 700;
    }

    .card p {
        margin: 0;
        font-size: 15px;
        color: #444;
        line-height: 1.6;
    }

    .btn {
        display: inline-block;
        background: #4C6EF5;
        color: white;
        padding: 10px 18px;
        border-radius: 10px;
        text-decoration: none;
        margin-top: 12px;
        font-weight: 600;
    }

    .btn:hover {
        opacity: .85;
    }

</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <h2>
        <svg width="25" height="25" fill="#FFE66D" viewBox="0 0 24 24">
            <path d="M12 3l10 9h-3v9h-6v-6H11v6H5v-9H2z"/>
        </svg>
        Siswa
    </h2>

    <div class="menu">
        <a href="{{ route('student.home') }}">
            <svg width="22" height="22" fill="#FFE66D"><path d="M12 2L2 7l10 5 10-5-10-5z"/></svg>
            Beranda
        </a>

        <a href="{{ route('student.materials') }}">
            <svg width="22" height="22" fill="#FFE66D"><path d="M3 3v18h18V3H3z"/></svg>
            Modul Pembelajaran
        </a>

        <a href="{{ route('student.pretest') }}">
            <svg width="22" height="22" fill="#FFE66D"><path d="M12 7l4 4h-3v6h-2v-6H8l4-4z"/></svg>
            Pre-Test
        </a>

        <a href="/student/posttest">
            <svg width="22" height="22" fill="#FFE66D"><path d="M5 3h14v2H5zM5 7h14v2H5z"/></svg>
            Post-Test
        </a>

        <a href="/student/profile">
            <svg width="22" height="22" fill="#FFE66D">
                <path d="M12 12a4 4 0 110-8a4 4 0 010 8z"/>
            </svg>
            Profil Saya
        </a>

        <a href="/student/pretest/history">
            <svg width="22" height="22" fill="#FFE66D">
                <circle cx="12" cy="12" r="10"/>
            </svg>
            Riwayat Pretest
        </a>
    </div>

    <div class="logout-btn">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

</div>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header-title">Selamat Datang, {{ $user->name }} 👋</div>

    <!-- Informasi Pembelajaran -->
    <div class="card">
        <h2>Informasi Pembelajaran</h2>
        <p>
            Di dashboard ini kamu dapat memulai pembelajaran mengenai operasi pecahan,
            mengerjakan pre-test, membaca modul interaktif, dan menyelesaikan post-test.
        </p>
    </div>

    <!-- Status -->
    <div class="card">
        <h2>Status Pembelajaran</h2>
        <p>Progress kamu akan muncul di sini (coming soon).</p>
    </div>

    <!-- REKOMENDASI ADAPTIF -->
    @if(isset($recommend))
    <div class="card" style="border-left: 6px solid #4C6EF5;">
        <h2>Rekomendasi Materi Adaptif ✨</h2>
        <p>
            Berdasarkan hasil pre-test, kamu direkomendasikan mempelajari:
            <b>{{ $recommend }}</b>
        </p>

        <a class="btn" href="{{ route('student.material.detail', $recommend_kc) }}">
            Buka Materi Rekomendasi →
        </a>
    </div>
    @endif

    <!-- MODUL PEMBELAJARAN -->
    <div class="card">
        <h2>Modul Pembelajaran</h2>
        <p>Akses seluruh materi operasi pecahan:</p>

        <a class="btn" href="{{ route('student.materials') }}">Buka Modul Pembelajaran →</a>
    </div>

</div>

</body>
</html>
