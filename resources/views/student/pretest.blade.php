<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pretest — ITS Pecahan</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: #f8fafc;
        }

        /* NAVBAR */
        .navbar {
            background: #1d4ed8;
            padding: 18px 30px;
            color: white;
            font-size: 22px;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
        }

        .back-btn {
            color: #ffe4e6;
            text-decoration: none;
            font-size: 14px;
        }

        /* CONTAINER */
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }

        .heading {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1e293b;
        }

        /* CARD SOAL */
        .question-card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            border-left: 6px solid #2563eb;
        }

        .q-number {
            font-weight: 700;
            font-size: 18px;
            color: #2563eb;
        }

        .q-text {
            font-size: 18px;
            margin-top: 10px;
            color: #0f172a;
        }

        /* PILIHAN */
        .option {
            padding: 12px 15px;
            background: #f1f5f9;
            border-radius: 10px;
            margin-top: 10px;
            cursor: pointer;
            transition: 0.25s;
            border: 2px solid transparent;
        }

        .option:hover {
            background: #e2e8f0;
        }

        input[type="radio"] {
            display: none;
        }

        /* HIGHLIGHT SAAT DIPILIH */
        .option.selected {
            background: #dbeafe;
            border-color: #2563eb;
        }

        /* SUBMIT BUTTON */
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #2563eb;
            color: white;
            font-size: 18px;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 25px;
        }

        .submit-btn:hover {
            background: #1d4ed8;
        }
    </style>

    <!-- SCRIPT: HIGHLIGHT PILIHAN -->
    <script>
        function selectOption(questionId, optionElem) {
            // Hilangkan selected di pilihan lain
            const group = document.querySelectorAll(".q" + questionId);
            group.forEach(opt => opt.classList.remove("selected"));

            // Beri highlight
            optionElem.classList.add("selected");
        }
    </script>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        Pretest Kemampuan Pecahan
        <a href="/student/home" class="back-btn">Kembali ke Dashboard</a>
    </div>

    <div class="container">

        <div class="heading">Jawab 20 soal berikut dengan benar</div>

        <form method="POST" action="{{ route('student.pretest.submit') }}">
            @csrf

            @foreach ($questions as $index => $q)
                <div class="question-card">

                    <div class="q-number">
                        Soal {{ $index + 1 }} / 20
                    </div>

                    <div class="q-text">
                        {{ $q->question }}
                    </div>

                    <!-- Opsi pilihan ganda -->
                    <label>
                        <div class="option q{{ $q->id }}" onclick="selectOption({{ $q->id }}, this)">
                            <input type="radio" name="answers[{{ $q->id }}]" value="A">
                            A. {{ $q->option_a }}
                        </div>
                    </label>

                    <label>
                        <div class="option q{{ $q->id }}" onclick="selectOption({{ $q->id }}, this)">
                            <input type="radio" name="answers[{{ $q->id }}]" value="B">
                            B. {{ $q->option_b }}
                        </div>
                    </label>

                    <label>
                        <div class="option q{{ $q->id }}" onclick="selectOption({{ $q->id }}, this)">
                            <input type="radio" name="answers[{{ $q->id }}]}" value="C">
                            C. {{ $q->option_c }}
                        </div>
                    </label>

                    <label>
                        <div class="option q{{ $q->id }}" onclick="selectOption({{ $q->id }}, this)">
                            <input type="radio" name="answers[{{ $q->id }}]}" value="D">
                            D. {{ $q->option_d }}
                        </div>
                    </label>

                </div>
            @endforeach

            <button type="submit" class="submit-btn">Selesaikan Pretest</button>
        </form>

    </div>

</body>
</html>
