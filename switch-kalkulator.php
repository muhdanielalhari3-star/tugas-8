<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP (Switch)</title>
    <style>
        /* Background animasi gradasi */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #ff0080, #7928ca, #2afadf, #4facfe);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        /* Box kalkulator */
        .calc {
            background: rgba(0, 0, 0, 0.75);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            text-align: center;
            width: 320px;
            color: #fff;
            backdrop-filter: blur(10px);
            animation: fadeIn 1.2s ease-in-out;
        }
        @keyframes fadeIn {
            from {transform: scale(0.8); opacity: 0;}
            to {transform: scale(1); opacity: 1;}
        }

        h2 {
            margin-bottom: 20px;
            color: #ffeb3b;
            text-shadow: 0 0 8px rgba(255,255,255,0.6);
        }

        input, select, button {
            width: 90%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 10px;
            border: none;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        input, select {
            text-align: center;
        }

        input:focus, select:focus {
            box-shadow: 0 0 10px #00e6e6;
        }

        button {
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.4);
        }

        h3 {
            margin-top: 15px;
            font-size: 20px;
            color: #00ffcc;
            text-shadow: 0 0 8px #00e6e6;
        }
    </style>
</head>
<body>
    <div class="calc">
        <h2>Kalkulator Sederhana</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Angka 1" required>
            <select name="operator">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value=""></option>
                <option value="/">/</option>
            </select>
            <input type="number" name="angka2" placeholder="Angka 2" required>
            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];

            switch ($operator) {
                case "+":
                    $hasil = $angka1 + $angka2;
                    break;
                case "-":
                    $hasil = $angka1 - $angka2;
                    break;
                case "*":
                    $hasil = $angka1 * $angka2;
                    break;
                case "/":
                    if ($angka2 != 0) {
                        $hasil = $angka1 / $angka2;
                    } else {
                        $hasil = "Tidak bisa dibagi 0";
                    }
                    break;
                default:
                    $hasil = "Operator tidak dikenali";
            }

            echo "<h3>Hasil: $hasil</h3>";
        }
        ?>
    </div>
</body>
</html>