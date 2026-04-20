<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Розрахунок Z — завдання №1</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 { text-align: center; color: #2c3e50; }
        form { background: white; padding: 25px; border-radius: 10px; }
        label { display: block; margin: 15px 0 5px; font-weight: bold; }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #3498db;
            border-radius: 6px;
        }
        button {
            margin-top: 20px;
            padding: 12px 30px;
            font-size: 18px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #2980b9; }
        .result {
            margin-top: 25px;
            padding: 20px;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
        .success { background: #e8f5e9; color: #27ae60; }
        .error { background: #f8d7da; color: #c0392b; }
        .formula {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 18px;
            margin: 20px 0;
            overflow-x: auto;
        }
    </style>
</head>
<body>

    <h1>Завдання №1 — Визначити Z</h1>
    
    <div class="formula">
        Z = 1,93 · 10⁻³ · ln²(x / (w + 1)),<br>
        де w = { x³, якщо x ≤ a<br>
               sin|x|, якщо x > a }
    </div>

    <form method="post">
        <label>Введіть значення x:</label>
        <input type="text" name="x" placeholder="наприклад: 2.5" value="<?php echo isset($_POST['x']) ? htmlspecialchars($_POST['x']) : ''; ?>" required>

        <label>Введіть значення a:</label>
        <input type="text" name="a" placeholder="наприклад: 1" value="<?php echo isset($_POST['a']) ? htmlspecialchars($_POST['a']) : ''; ?>" required>

        <button type="submit">Обчислити Z</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $x_str = str_replace(',', '.', $_POST['x']);
        $a_str = str_replace(',', '.', $_POST['a']);
        
        $x = floatval($x_str);
        $a = floatval($a_str);

        if ($x < 0 || $a < 0) {
            echo '<div class="result error">';
            echo 'Помилка: Значення x та a не можуть бути від’ємними!<br>';
            echo 'Будь ласка, введіть лише невід’ємні числа (x ≥ 0, a ≥ 0).';
            echo '</div>';
        } 
        else {
            // Визначаємо w
            if ($x <= $a) {
                $w = $x ** 3;                    // x³
            } else {
                $w = sin(abs($x));               // sin|x|
            }

            $argument = $x / ($w + 1);

            if ($argument <= 0) {
                echo '<div class="result error">';
                echo 'Помилка: аргумент ln ≤ 0 (x / (w+1) ≤ 0).<br>';
                echo 'Логарифм не визначений.';
                echo '</div>';
            } else {
                $ln = log($argument);
                $ln_squared = $ln * $ln;
                $z = 1.93 * pow(10, -3) * $ln_squared;

                echo '<div class="result success">';
                echo 'x = ' . $x . '<br>';
                echo 'a = ' . $a . '<br>';
                echo 'w = ' . number_format($w, 6) . '<br>';
                echo 'ln(x/(w+1)) = ' . number_format($ln, 6) . '<br>';
                echo '<strong>Z = ' . number_format($z, 8) . '</strong>';
                echo '</div>';
            }
        }
    }
    ?>

</body>
</html>