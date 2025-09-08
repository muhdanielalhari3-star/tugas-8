<!DOCTYPE html>  
<html>  
<head>  
    <title>Kalkulator PHP (Function)</title>  
    <style>  
        body {  
            font-family: Arial, sans-serif;  
            height: 100vh;  
            margin: 0;  
            display: flex;  
            justify-content: center;  
            align-items: center;  
            background: linear-gradient(-45deg, #6a0dad, #000, #4b0082, #1c1c1c);  
            background-size: 400% 400%;  
            animation: gradientBG 12s ease infinite;  
        }  

        @keyframes gradientBG {  
            0% {background-position: 0% 50%;}  
            50% {background-position: 100% 50%;}  
            100% {background-position: 0% 50%;}  
        }  

        .calc {  
            background: rgba(0, 0, 0, 0.8);  
            color: #fff;  
            padding: 20px;  
            border-radius: 15px;  
            box-shadow: 0 6px 20px rgba(0,0,0,0.6);  
            width: 320px;  
            text-align: center;  
            backdrop-filter: blur(6px);  
        }  

        input, select, button {  
            padding: 10px;  
            margin: 10px 0;  
            font-size: 16px;  
            width: 90%;  
            border: none;  
            border-radius: 8px;  
        }  

        input, select {  
            color: #333;  
        }  

        button {  
            background: linear-gradient(135deg, #9c27b0, #673ab7);  
            color: white;  
            border: none;  
            cursor: pointer;  
            transition: 0.3s;  
        }  
        button:hover {  
            background: linear-gradient(135deg, #673ab7, #9c27b0);  
            transform: scale(1.05);  
        }  

        h2 {  
            margin-bottom: 15px;  
            color: #ffeb3b;  
        }  
        h3 {  
            margin-top: 15px;  
            color: #4cafef;  
        }  
    </style>  
</head>  
<body>  
    <div class="calc">  
        <h2>Kalkulator PHP (Function)</h2>  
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
        function tambah($a, $b) { return $a + $b; }  
        function kurang($a, $b) { return $a - $b; }  
        function kali($a, $b) { return $a * $b; }  
        function bagi($a, $b) { return $b != 0 ? $a / $b : "Tidak bisa dibagi nol!"; }  

        if (isset($_POST['hitung'])) {  
            $angka1 = (float)$_POST['angka1'];  
            $angka2 = (float)$_POST['angka2'];  
            $operator = $_POST['operator'];  

            switch ($operator) {  
                case "+": $hasil = tambah($angka1, $angka2); break;  
                case "-": $hasil = kurang($angka1, $angka2); break;  
                case "*": $hasil = kali($angka1, $angka2); break;  
                case "/": $hasil = bagi($angka1, $angka2); break;  
                default: $hasil = "Operator tidak dikenali";  
            }  

            echo "<h3>Hasil: $hasil</h3>";  
        }  
        ?>  
    </div>  
</body>  
</html>