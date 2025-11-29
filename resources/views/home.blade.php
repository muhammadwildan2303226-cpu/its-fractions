<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ITS Fraction Learning</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #6C63FF, #48CAE4);
        color: #fff;
        overflow-x: hidden;
    }

    /* HEADER */
    header {
        padding: 25px 60px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        backdrop-filter: blur(10px);
        background: rgba(0,0,0,0.15);
    }

    .logo {
        font-size: 28px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    nav a {
        margin-left: 25px;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
        font-size: 16px;
    }

    nav a:hover {
        opacity: 0.7;
    }

    /* HERO SECTION */
    .hero {
        padding: 120px 20px;
        text-align: center;
    }

    .hero h1 {
        font-size: 55px;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 0px 3px 6px rgba(0,0,0,0.2);
    }

    .hero p {
        max-width: 650px;
        margin: 0 auto;
        font-size: 18px;
        opacity: 0.95;
        margin-top: 10px;
        line-height: 1.6;
    }

    .btn-group {
        margin-top: 40px;
    }

    .btn {
        display: inline-block;
        padding: 14px 36px;
        margin: 10px;
        background: #fff;
        color: #333;
        border-radius: 40px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.25);
    }

    .btn:hover {
        transform: translateY(-6px);
        background: #FFE66D;
    }

    /* FEATURES SECTION */
    .features {
        margin-top: 80px;
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
        padding-bottom: 80px;
    }

    .feature-card {
        background: rgba(255,255,255,0.15);
        width: 280px;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        backdrop-filter: blur(8px);
        transition: 0.3s;
        box-shadow: 0px 6px 14px rgba(0,0,0,0.2);
    }

    .feature-card:hover {
        transform: translateY(-8px);
        background: rgba(255,255,255,0.25);
    }

    .feature-icon {
        width: 70px;
        margin-bottom: 15px;
    }

    .feature-card h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    footer {
        text-align: center;
        padding: 30px;
        font-size: 14px;
        opacity: 0.8;
        margin-top: 40px;
    }

</style>
</head>

<body>

<header>
    <div class="logo">
        <!-- SMALL LOGO ICON -->
        <svg width="28" height="28" fill="#FFE66D" viewBox="0 0 24 24">
            <path d="M12 2L2 7l10 5 10-5-10-5zm0 14l10-5v6l-10 5-10-5v-6l10 5z"/>
        </svg>
        ITS Fraction
    </div>

    <nav>
        <a href="/">Home</a>
        <a href="/login">Login</a>
        <a href="/register">Register</a>
    </nav>
</header>

<section class="hero">
    <h1>Intelligent Tutoring System<br>Operasi Pecahan</h1>

    <p>
        Platform pembelajaran cerdas berbasis Rule-Based Expert System  
        untuk membantu siswa memahami konsep operasi pecahan secara interaktif,  
        adaptif, dan mudah dipahami.
    </p>

    <div class="btn-group">
        <a href="/login" class="btn">Mulai Belajar</a>
        <a href="/register" class="btn">Daftar Akun</a>
    </div>
</section>

<!-- FEATURE SECTION -->
<div class="features">

    <div class="feature-card">
        <svg class="feature-icon" fill="#FFE66D" viewBox="0 0 24 24">
            <path d="M12 2a9.99 9.99 0 00-8.485 15.515L2 22l4.485-1.515A10 10 0 1012 2z"/>
        </svg>
        <h3>Diagnostik Cerdas</h3>
        <p>Analisis otomatis berdasarkan Rule-Based Expert System untuk menentukan tingkat pemahaman siswa.</p>
    </div>

    <div class="feature-card">
        <svg class="feature-icon" fill="#FFE66D" viewBox="0 0 24 24">
            <path d="M3 3v18h18V3H3zm16 16H5V5h14v14z"/>
        </svg>
        <h3>Materi Interaktif</h3>
        <p>Pembelajaran step-by-step yang mudah dipahami siswa SD & SMP.</p>
    </div>

    <div class="feature-card">
        <svg class="feature-icon" fill="#FFE66D" viewBox="0 0 24 24">
            <path d="M12 7l4 4h-3v6h-2v-6H8l4-4z"/>
        </svg>
        <h3>Pretest & Posttest</h3>
        <p>Uji kemampuan sebelum dan sesudah belajar untuk mengukur peningkatan.</p>
    </div>

</div>

<footer>
    © {{ date('Y') }} Intelligent Tutoring System for Fraction Learning — All Rights Reserved
</footer>

</body>
</html>
