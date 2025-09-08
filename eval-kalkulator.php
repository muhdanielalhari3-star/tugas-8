<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator PHP (eval)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* ===== Loading Screen ===== */
        #loading {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .spinner {
            border: 8px solid rgba(255,255,255,0.2);
            border-top: 8px solid #00e5ff;
            border-radius: 50%;
            width: 70px;
            height: 70px;
            animation: spin 1s linear infinite;
            box-shadow: 0 0 25px #00e5ff, 0 0 50px #00e5ff;
        }
        @keyframes spin {
            0% { transform: rotate(0deg);}
            100% { transform: rotate(360deg);}
        }

        /* ===== Fade In Animasi ===== */
        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.8);}
            to {opacity: 1; transform: scale(1);}
        }

        /* ===== Kalkulator ===== */
        .calc {
            background: rgba(0, 0, 0, 0.85);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.4);
            width: 280px;
            text-align: center;
            color: #fff;
            opacity: 0;
            transform: scale(0.8);
            animation: fadeIn 1s ease forwards;
            animation-delay: 1.5s; /* muncul setelah loading */
        }
        h2 {
            margin-bottom: 15px;
            color: #00e5ff;
        }
        input {
            width: 100%;
            padding: 15px;
            font-size: 20px;
            margin-bottom: 15px;
            text-align: center;
            border-radius: 8px;
            border: none;
            outline: none;
        }
        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        button {
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover { transform: scale(1.05); }
        .number { background: #4caf50; color: white; }
        .number:hover { background: #43a047; }
        .operator { background: #2196f3; color: white; }
        .operator:hover { background: #1976d2; }
        .clear { background: #f44336; grid-column: span 2; color: white; }
        .clear:hover { background: #d32f2f; }
        .backspace { background: #ff9800; color: white; }
        .backspace:hover { background: #ef6c00; }
        .equal { background: #00bcd4; color: white; grid-column: span 2; }
        .equal:hover { background: #0097a7; }
        h3 { margin-top: 15px; color: #ffeb3b; }
    </style>
    <script>
        function insert(val) {
            document.getElementById("ekspresi").value += val;
        }
        function clearInput() {
            document.getElementById("ekspresi").value = "";
        }
        function backspace() {
            let ekspresi = document.getElementById("ekspresi").value;
            document.getElementById("ekspresi").value = ekspresi.slice(0, -1);
        }
        // Loading fade out
        window.onload = function() {
            setTimeout(() => {
                document.getElementById("loading").style.display = "none";
            }, 1500);
        }
    </script>
</head>
<body>
    <!-- Loading Spinner -->
    <div id="loading">
        <div class="spinner"></div>
    </div>

    <!-- Kalkulator -->
    <div class="calc">
        <h2>Kalkulator</h2>
        <form method="post">
            <input type="text" id="ekspresi" name="ekspresi" readonly>
            <div class="buttons">
                <button type="button" class="number" onclick="insert('7')">7</button>
                <button type="button" class="number" onclick="insert('8')">8</button>
                <button type="button" class="number" onclick="insert('9')">9</button>
                <button type="button" class="operator" onclick="insert('/')">/</button>

                <button type="button" class="number" onclick="insert('4')">4</button>
                <button type="button" class="number" onclick="insert('5')">5</button>
                <button type="button" class="number" onclick="insert('6')">6</button>
                <button type="button" class="operator" onclick="insert('*')">×</button>

                <button type="button" class="number" onclick="insert('1')">1</button>
                <button type="button" class="number" onclick="insert('2')">2</button>
                <button type="button" class="number" onclick="insert('3')">3</button>
                <button type="button" class="operator" onclick="insert('-')">-</button>

                <button type="button" class="number" onclick="insert('0')">0</button>
                <button type="button" class="number" onclick="insert('.')">.</button>
                <button type="button" class="operator" onclick="insert('+')">+</button>
                <button type="button" class="backspace" onclick="backspace()">⌫</button>

                <button type="button" class="clear" onclick="clearInput()">C</button>
                <button type="submit" name="hitung" class="equal">=</button>
            </div>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $ekspresi = $_POST['ekspresi'];
            if (preg_match('#^[0-9+\-*/(). ]+$#', $ekspresi)) {
                try {
                    $hasil = eval("return $ekspresi;");
                    echo "<h3>Hasil = $hasil</h3>";
                } catch (ParseError $e) {
                    echo "<h3>Ekspresi tidak valid!</h3>";
                }
            } else {
                echo "<h3>Ekspresi tidak valid!</h3>";
            }
        }
        ?>
    </div>
</body>
</html>