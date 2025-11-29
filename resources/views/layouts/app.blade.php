<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITS Operasi Pecahan</title>

    {{-- FONTS --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow-md fixed top-0 left-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600">
                ITS Pecahan
            </a>

            <div class="flex items-center gap-6 text-lg">
                <a href="/" class="hover:text-indigo-600 transition">Home</a>

                @guest
                    <a href="{{ route('login') }}" class="hover:text-indigo-600 transition">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-indigo-600 transition">Register</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Dashboard</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="hover:text-red-600 transition">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    {{-- SPACE AFTER NAV --}}
    <div class="pt-24"></div>

    {{-- MAIN CONTENT --}}
    <main class="max-w-7xl mx-auto px-6">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="text-center py-6 text-gray-600 mt-16">
        © {{ date('Y') }} Intelligent Tutoring System – Operasi Pecahan
    </footer>

</body>
</html>
