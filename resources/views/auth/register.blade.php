<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        /* ===========================================
           AUTH PAGE PREMIUM STYLE – FINAL VERSION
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

        .auth-input,
        .auth-select {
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

        .auth-input:focus,
        .auth-select:focus {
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

        .error {
            color: #ffe1e1;
            background: rgba(255, 0, 0, 0.3);
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <div class="auth-title">Daftar Akun Baru</div>
    <div class="auth-subtitle">Pilih peran Anda untuk mulai belajar</div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- ERROR ALERT --}}
        @if ($errors->any())
            <div class="error">
                <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
        @endif

        <label class="auth-label">Nama Lengkap</label>
        <input id="name" type="text" name="name" class="auth-input"
               value="{{ old('name') }}" required>

        <label class="auth-label">Email</label>
        <input id="email" type="email" name="email" class="auth-input"
               value="{{ old('email') }}" required>

        <label class="auth-label">Daftar Sebagai</label>
        <select name="role" class="auth-select" required>
            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Siswa</option>
            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Guru</option>
        </select>

        <label class="auth-label">Password</label>
        <input id="password" type="password" name="password" class="auth-input" required>

        <label class="auth-label">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="auth-input" required>

        <button class="auth-btn">Daftar Sekarang</button>

        <a class="auth-link" href="{{ route('login') }}">Sudah punya akun? Login</a>
    </form>

</div>

</body>
</html>
