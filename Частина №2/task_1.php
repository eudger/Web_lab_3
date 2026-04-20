<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання №1 — Масив без нулів</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 { 
            text-align: center; 
            color: #2c3e50; 
            margin-bottom: 10px;
        }
        .description {
            text-align: center;
            font-size: 18px;
            color: #34495e;
            margin-bottom: 25px;
        }
        form { 
            background: white; 
            padding: 25px; 
            border-radius: 10px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        label { 
            display: block; 
            margin: 15px 0 8px; 
            font-weight: bold;
            color: #2c3e50;
        }
        input[type="text"] {
            width: 100%;
            padding: 14px;
            font-size: 17px;
            border: 2px solid #3498db;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 14px 40px;
            font-size: 18px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
        }
        button:hover { background: #2980b9; }
        
        .result {
            margin-top: 30px;
            padding: 25px;
            background: #ecf0f1;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 14px 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
            font-weight: normal;
        }
        tr.highlight td {
            background: #d5f5e3 !important;
            font-weight: bold;
            color: #27ae60;
        }
        .gm {
            font-size: 22px;
            font-weight: bold;
            color: #e67e22;
            text-align: center;
            padding: 15px;
            background: #fff3e0;
            border-radius: 8px;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            color: #c0392b;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }
        .info {
            text-align: center;
            color: #7f8c8d;
            font-size: 15px;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <h1>Завдання №1</h1>
    <div class="description">
        Створити масив, який не містить нульових елементів.<br>
        Знайти <strong>номер першого елемента</strong>, що перевищує середнє геометричне цього масиву.
    </div>

    <form method="post">
        <label>Введіть елементи масиву (через кому або пробіл, тільки додатні числа):</label>
        <input type="text" 
               name="elements" 
               placeholder="2.5 3 4 1.2 5 6.7" 
               value="<?php echo isset($_POST['elements']) ? htmlspecialchars($_POST['elements']) : '2.5 3 4 1.2 5 6.7'; ?>" 
               required>
        
        <button type="submit">Обчислити</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = trim($_POST['elements']);
        
        // Нормалізуємо розділювачі (коми → пробіли)
        $input = str_replace([',', ';', '|'], ' ', $input);
        
        // Розбиваємо на елементи
        $parts = preg_split('/\s+/', $input);
        
        $array = [];
        $has_error = false;
        $error_msg = '';
        
        foreach ($parts as $part) {
            if ($part === '') continue;
            $val = floatval($part);
            
            if ($val <= 0) {
                $has_error = true;
                $error_msg = 'Помилка: всі елементи мають бути <strong>додатними</strong> і не дорівнювати нулю!';
                break;
            }
            $array[] = $val;
        }
        
        if (count($array) === 0) {
            $has_error = true;
            $error_msg = 'Помилка: масив порожній!';
        }
        
        if ($has_error) {
            echo '<div class="result"><div class="error">' . $error_msg . '</div></div>';
        } else {
            $n = count($array);
            
            // Обчислення середнього геометричного через логарифми (стабільніше)
            $sum_log = 0.0;
            foreach ($array as $val) {
                $sum_log += log($val);          // натуральний логарифм
            }
            $gm = exp($sum_log / $n);
            
            // Пошук першого елемента, що перевищує GM
            $found_index = -1;   // 0-based
            for ($i = 0; $i < $n; $i++) {
                if ($array[$i] > $gm) {
                    $found_index = $i;
                    break;
                }
            }
            
            // Вивід результату
            echo '<div class="result">';
            
            // Середнє геометричне
            echo '<div class="gm">';
            echo 'Середнє геометричне GM = <span style="color:#e67e22;">' . number_format($gm, 8) . '</span>';
            echo '</div>';
            
            // Таблиця масиву
            echo '<table>';
            echo '<tr><th>Номер</th><th>Елемент</th><th>Порівняння з GM</th></tr>';
            
            for ($i = 0; $i < $n; $i++) {
                $number = $i + 1;
                $value = $array[$i];
                $class = ($found_index === $i) ? 'highlight' : '';
                $comparison = ($value > $gm) ? '>' : ($value < $gm ? '<' : '=');
                
                echo "<tr class=\"$class\">";
                echo "<td><strong>$number</strong></td>";
                echo "<td>" . number_format($value, 4) . "</td>";
                echo "<td>$comparison " . number_format($gm, 4) . "</td>";
                echo "</tr>";
            }
            echo '</table>';
            
            // Результат пошуку
            if ($found_index !== -1) {
                echo '<div style="text-align:center; font-size:24px; margin-top:20px; color:#27ae60;">';
                echo '✅ Номер першого елемента, що перевищує GM: <strong>' . ($found_index + 1) . '</strong>';
                echo '<br><span style="font-size:18px;">(значення = ' . number_format($array[$found_index], 4) . ')</span>';
                echo '</div>';
            } else {
                echo '<div style="text-align:center; font-size:22px; margin-top:20px; color:#c0392b;">';
                echo '❌ Жоден елемент не перевищує середнє геометричне.';
                echo '</div>';
            }
            
            echo '</div>';
        }
    }
    ?>

</body>
</html>