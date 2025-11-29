<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        /* ===========================================
           AUTH PAGE PREMIUM STYLE (Embedded CSS)
           Login Page – Final Version
           =========================================== */

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4f46e5, #6d28d9, #7c3aed);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-card {
            width: 420px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(14px);
            border-radius: 18px;
            padding: 35px 40px;
            box-shadow: 0px 10px 35px rgba(0, 0, 0, 0.3);
            color: white;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .auth-subtitle {
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .auth-input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: none;
            outline: none;
            margin-top: 8px;
            margin-bottom: 15px;
            font-size: 15px;
            color: #333;
        }

        .auth-input:focus {
            outline: 2px solid #c084fc;
        }

        .auth-label {
            font-size: 14px;
            font-weight: 600;
        }

        .auth-btn {
            width: 100%;
            padding: 12px;
            background: #ffffff;
            color: #4f46e5;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.2s;
        }

        .auth-btn:hover {
            background: #e0e7ff;
        }

        .auth-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #f1f1f1;
            opacity: 0.9;
        }

        .auth-link:hover {
            opacity: 1;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="auth-title">Login ITS Fraction</div>
    <div class="auth-subtitle">Masukkan akun Anda untuk melanjutkan pembelajaran</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label class="auth-label">Email</label>
        <input id="email" type="email" name="email" class="auth-input" required autofocus>

        <label class="auth-label">Password</label>
        <input id="password" type="password" name="password" class="auth-input" required>

        <button class="auth-btn">Login</button>

        <a class="auth-link" href="{{ route('register') }}">Belum punya akun? Daftar</a>
    </form>

</div>

</body>
</html>
