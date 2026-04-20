<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання №2 — Середнє геометричне</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h1 { 
            text-align: center; 
            color: #2c3e50; 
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
        tr.used td {
            background: #d5f5e3 !important;
            font-weight: bold;
            color: #27ae60;
        }
        .gm {
            font-size: 26px;
            font-weight: bold;
            color: #e67e22;
            text-align: center;
            padding: 20px;
            background: #fff3e0;
            border-radius: 10px;
            margin: 25px 0;
        }
        .selected {
            background: #e8f5e9;
            padding: 15px;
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

    <h1>Завдання №2</h1>
    <div class="description">
        Обчислити середнє геометричне додатних елементів масиву (а₁ … а₂₀),<br>
        що мають <strong>непарні індекси</strong>.
    </div>

    <form method="post">
        <label>Введіть елементи масиву a₁ a₂ … a₂₀ (20 чисел через пробіл або кому):</label>
        <input type="text" 
               name="elements" 
               placeholder="1.5 -2 3.7 0 4.1 5 -1 6.2 7 8.3 9 10 -11 12.4 13 14 15.5 16 -17 18.6" 
               value="<?php echo isset($_POST['elements']) ? htmlspecialchars($_POST['elements']) : '1.5 -2 3.7 0 4.1 5 -1 6.2 7 8.3 9 10 -11 12.4 13 14 15.5 16 -17 18.6'; ?>" 
               required>
        
        <button type="submit">Обчислити середнє геометричне</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = trim($_POST['elements']);
        
        // Нормалізуємо розділювачі
        $input = str_replace([',', ';', '|', "\t"], ' ', $input);
        
        // Розбиваємо на елементи
        $parts = preg_split('/\s+/', $input);
        $parts = array_filter($parts); // видаляємо порожні
        
        if (count($parts) !== 20) {
            echo '<div class="result"><div class="error">Помилка: має бути точно 20 елементів! Ви ввели ' . count($parts) . '.</div></div>';
        } else {
            // Заповнюємо масив (індекс 0 = a₁, індекс 1 = a₂, …, індекс 19 = a₂₀)
            $a = [];
            foreach ($parts as $part) {
                $a[] = floatval($part);
            }
            
            // Збираємо додатні елементи з непарними індексами (1,3,5…19)
            $positives = [];
            $used_indices = []; // 1-based
            for ($i = 0; $i < 20; $i += 2) {          // 0-based: 0,2,4,...,18
                $value = $a[$i];
                if ($value > 0) {
                    $positives[] = $value;
                    $used_indices[] = $i + 1; // 1-based індекс
                }
            }
            
            $n = count($positives);
            
            echo '<div class="result">';
            
            if ($n === 0) {
                echo '<div class="error">Немає жодного додатного елемента з непарними індексами.<br>Середнє геометричне не визначене.</div>';
            } else {
                // Обчислення середнього геометричного
                $sum_log = 0.0;
                foreach ($positives as $val) {
                    $sum_log += log($val); // натуральний логарифм
                }
                $gm = exp($sum_log / $n);
                
                // Таблиця всього масиву
                echo '<table>';
                echo '<tr><th>Індекс</th><th>Елемент</th><th>Статус</th></tr>';
                
                for ($i = 0; $i < 20; $i++) {
                    $idx_1based = $i + 1;
                    $value = $a[$i];
                    $is_odd = ($idx_1based % 2 === 1);
                    $is_positive = ($value > 0);
                    $class = ($is_odd && $is_positive) ? 'used' : '';
                    $status = '';
                    
                    if ($is_odd && $is_positive) {
                        $status = '✅ використовується';
                    } elseif ($is_odd) {
                        $status = 'не додатне';
                    } else {
                        $status = 'парний індекс';
                    }
                    
                    echo "<tr class=\"$class\">";
                    echo "<td><strong>a<sub>$idx_1based</sub></strong></td>";
                    echo "<td>" . number_format($value, 4) . "</td>";
                    echo "<td>$status</td>";
                    echo "</tr>";
                }
                echo '</table>';
                
                // Вибрані елементи
                echo '<div class="selected">';
                echo '<strong>Додатні елементи з непарними індексами (використовуються для обчислення):</strong><br>';
                echo 'Індекси: ' . implode(', ', $used_indices) . '<br>';
                echo 'Значення: ';
                $formatted_pos = array_map(function($v){ return number_format($v, 4); }, $positives);
                echo implode(' × ', $formatted_pos);
                echo '<br><strong>Кількість елементів: ' . $n . '</strong>';
                echo '</div>';
                
                // Результат
                echo '<div class="gm">';
                echo 'Середнє геометричне = <span style="color:#e67e22;">' . number_format($gm, 8) . '</span>';
                echo '</div>';
            }
            
            echo '</div>';
        }
    }
    ?>
</body>
</html>