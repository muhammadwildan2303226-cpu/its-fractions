<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Latihan Adaptif - KC {{ $kc }}</title>

<style>
    body {
        background: #eef2ff;
        font-family: "Poppins", sans-serif;
        padding: 30px;
        margin: 0;
    }

    .container {
        max-width: 900px;
        margin: auto;
        background: white;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    }

    h2 {
        margin-top: 0;
        font-size: 28px;
        font-weight: 700;
        color: #3949ab;
        text-align: center;
        margin-bottom: 25px;
    }

    .question-box {
        background: #f7f8ff;
        border-left: 8px solid #4a6cf7;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        transition: 0.3s;
    }

    .question-box:hover {
        background: #eef1ff;
        transform: translateY(-3px);
    }

    .question-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    label {
        display: block;
        margin: 6px 0;
        font-size: 16px;
        cursor: pointer;
    }

    input[type="radio"] {
        transform: scale(1.2);
        margin-right: 8px;
        cursor: pointer;
    }

    button {
        background: #4a6cf7;
        color: white;
        padding: 14px 22px;
        border: none;
        font-size: 18px;
        border-radius: 12px;
        cursor: pointer;
        width: 100%;
        margin-top: 15px;
        font-weight: 600;
        transition: 0.3s;
    }

    button:hover {
        background: #3a56d4;
    }
</style>

</head>

<body>

<div class="container">

    <h2>🧠 Latihan Adaptif — KC {{ $kc }}</h2>

    <form method="POST" action="{{ route('student.practice.submit', $kc) }}">
        @csrf

        @foreach ($questions as $q)
            <div class="question-box">
                <div class="question-title">
                    {{ $loop->iteration }}. {{ $q->question }}
                </div>

                <label>
                    <input type="radio" name="answers[{{ $q->id }}]" value="A" required>
                    A. {{ $q->option_a }}
                </label>

                <label>
                    <input type="radio" name="answers[{{ $q->id }}]" value="B">
                    B. {{ $q->option_b }}
                </label>

                <label>
                    <input type="radio" name="answers[{{ $q->id }}]" value="C">
                    C. {{ $q->option_c }}
                </label>

                <label>
                    <input type="radio" name="answers[{{ $q->id }}]" value="D">
                    D. {{ $q->option_d }}
                </label>
            </div>
        @endforeach

        <button type="submit">Selesai & Lihat Hasil ➜</button>
    </form>

</div>

</body>
</html>
