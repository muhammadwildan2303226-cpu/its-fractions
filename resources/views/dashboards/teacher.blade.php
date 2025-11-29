<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Guru</title>

<style>
body {
    margin: 0; padding: 0;
    background: #eef2ff;
    font-family: Poppins, sans-serif;
    display: flex; height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    background: #3B5BDB;
    padding: 25px;
    color: white;
}
.sidebar h2 {
    font-size: 22px;
    margin-bottom: 25px;
}
.menu a {
    display: block;
    padding: 12px;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    margin-bottom: 10px;
    transition: .2s;
}
.menu a:hover { background: rgba(255,255,255, .2); }

/* MAIN */
.main {
    flex-grow: 1;
    padding: 35px;
    overflow-y: auto;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,.12);
    margin-bottom: 25px;
}
.card-title {
    font-size: 22px;
    margin-bottom: 15px;
}
.table {
    width: 100%;
    border-collapse: collapse;
}
.table th, .table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.num-box {
    padding: 20px;
    background: #f7f8ff;
    border-radius: 12px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 10px;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Guru</h2>

    <div class="menu">
        <a href="/teacher/home">📊 Dashboard</a>
        <a href="#">👨‍🎓 Data Siswa</a>
        <a href="#">📘 Kelola Materi</a>
        <a href="#">📄 Laporan Pembelajaran</a>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="
            width:100%; padding:12px; border:none;
            background:#e63946; color:white;
            border-radius:10px; margin-top:20px;
        ">
            Logout
        </button>
    </form>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <h1>Selamat Datang, {{ $user->name }} 👋</h1>

    <!-- STATISTIK -->
    <div class="card">
        <div class="card-title">Statistik Kelas</div>

        <div style="display:flex; gap:20px;">
            <div style="flex:1;">
                <div class="num-box">{{ count($students) }}</div>
                <p>Total Siswa</p>
            </div>

            <div style="flex:1;">
                <div class="num-box">{{ $avgPre }}</div>
                <p>Rata-rata Pre-Test</p>
            </div>

            <div style="flex:1;">
                <div class="num-box">{{ $avgPost }}</div>
                <p>Rata-rata Post-Test</p>
            </div>
        </div>
    </div>

    <!-- DAFTAR SISWA -->
    <div class="card">
        <div class="card-title">Daftar Siswa</div>

        <table class="table">
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>

            @foreach($students as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td>
                    <a href="#" style="color:#3B5BDB;">Lihat Detail</a>
                </td>
            </tr>
            @endforeach
        </table>
    </div>

</div>

</body>
</html>
