<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP (Array)</title>
    <style>
        /* ===== Background Gradasi Bergerak ===== */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: linear-gradient(-45deg, #00c6ff, #0072ff, #9b59b6, #ff4b2b);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ===== Animasi Fade In ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        /* ===== Kotak Kalkulator ===== */
        .calc {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            backdrop-filter: blur(12px);
            text-align: center;
            width: 320px;
            color: #fff;
            animation: fadeIn 1.2s ease-in-out;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 26px;
            letter-spacing: 1px;
            color: #00ffcc;
            text-shadow: 0 0 10px #00ffcc, 0 0 20px #00ffcc;
        }

        input, select, button {
            padding: 12px;
            margin: 8px 0;
            font-size: 16px;
            width: 90%;
            border: none;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
        }

        input, select {
            text-align: center;
            background: rgba(255,255,255,0.2);
            color: #fff;
        }

        input::placeholder {
            color: #eee;
        }

        select {
            cursor: pointer;
        }

        button {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: white;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 0 10px rgba(0,114,255,0.6);
        }

        button:hover {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(255,75,43,0.8);
        }

        h3 {
            margin-top: 15px;
            font-size: 20px;
            color: #ffeb3b;
            text-shadow: 0 0 8px #ffeb3b, 0 0 16px #ffeb3b;
        }
    </style>
</head>
<body>
    <div class="calc">
        <h2>Kalkulator PHP (Array)</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka 1" required>
            <select name="operator">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">×</option>
                <option value="/">÷</option>
            </select>
            <input type="number" name="angka2" placeholder="Angka 2" required>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = (float)$_POST['angka1'];
            $angka2 = (float)$_POST['angka2'];
            $operator = $_POST['operator'];

            // Array fungsi operator
            $ops = [
                "+" => fn($a, $b) => $a + $b,
                "-" => fn($a, $b) => $a - $b,
                "*" => fn($a, $b) => $a * $b,
                "/" => fn($a, $b) => $b != 0 ? $a / $b : "Tidak bisa dibagi 0"
            ];

            if (isset($ops[$operator])) {
                $hasil = $ops[$operator]($angka1, $angka2);
                echo "<h3>Hasil: $hasil</h3>";
            } else {
                echo "<h3>Operator tidak dikenali</h3>";
            }
        }
        ?>
    </div>
</body>
</html>