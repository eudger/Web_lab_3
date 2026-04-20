<?php

$result = null;
$error = null;
$x = null;
$ceil_x = null;
$P = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['number'] ?? '');

    if ($input === '' || !is_numeric($input)) {
        $error = 'Будь ласка, введіть коректне числове значення.';
    } elseif ((float)$input <= 0) {
        $error = 'Число повинно бути додатним (більше нуля).';
    } else {
        $x = (float)$input;
        $ceil_x = (int)ceil($x);

        // Обчислення P за кусково-заданою функцією
        if ($x < 6.5) {
            $P = 4;
            $condition = 'x < 6.5';
        } elseif ($x >= 6.5 && $x < 7.5) {
            $P = 5;
            $condition = '6.5 ≤ x < 7.5';
        } elseif ($x >= 7.5 && $x < 8.5) {
            $P = 6;
            $condition = '7.5 ≤ x < 8.5';
        } else {
            $P = 7;
            $condition = 'x ≥ 8.5';
        }

        $result = [
            'x'         => $x,
            'ceil_x'    => $ceil_x,
            'P'         => $P,
            'condition' => $condition,
        ];
    }
}

$grade_labels = [
    4 => ['label' => 'Незадовільно', 'color' => '#e53935'],
    5 => ['label' => 'Задовільно',   'color' => '#fb8c00'],
    6 => ['label' => 'Добре',        'color' => '#43a047'],
    7 => ['label' => 'Відмінно',     'color' => '#1e88e5'],
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Завдання №2 — Округлення та функція P</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6f8;
            color: #222;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .container {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 2.2rem 2.5rem;
            max-width: 520px;
            width: 100%;
        }

        h1 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1a237e;
            margin-bottom: 0.3rem;
        }

        .subtitle {
            font-size: 0.92rem;
            color: #666;
            margin-bottom: 1.6rem;
        }

        label {
            display: block;
            font-size: 0.92rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 0.4rem;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 1.5px solid #c5cae9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
            outline: none;
        }

        input[type="text"]:focus {
            border-color: #3949ab;
        }

        button {
            margin-top: 1rem;
            width: 100%;
            padding: 0.75rem;
            background: #3949ab;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover { background: #283593; }

        .error {
            margin-top: 1rem;
            background: #fdecea;
            color: #c62828;
            border-radius: 8px;
            padding: 0.7rem 1rem;
            font-size: 0.93rem;
        }

        .result-box {
            margin-top: 1.5rem;
            border-radius: 10px;
            border: 1.5px solid #e8eaf6;
            overflow: hidden;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.7rem 1.2rem;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.97rem;
        }

        .result-row:last-child { border-bottom: none; }

        .result-row .label { color: #555; }

        .result-row .value {
            font-weight: 600;
            font-size: 1.05rem;
            color: #1a237e;
        }

        .grade-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            color: #fff;
            font-weight: 600;
            font-size: 1rem;
        }

        .formula-box {
            margin-top: 1.5rem;
            background: #f8f9ff;
            border-radius: 10px;
            padding: 1rem 1.2rem;
            border: 1px solid #e8eaf6;
        }

        .formula-title {
            font-size: 0.82rem;
            font-weight: 600;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.6rem;
        }

        .formula-line {
            font-size: 0.93rem;
            color: #444;
            padding: 0.18rem 0;
            padding-left: 0.5rem;
            border-left: 3px solid transparent;
        }

        .formula-line.active {
            border-left-color: #3949ab;
            color: #1a237e;
            font-weight: 600;
            background: #eef0fb;
            border-radius: 0 6px 6px 0;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Завдання №2</h1>
    <p class="subtitle">Округлення дійсного додатного числа до найбільшого цілого та обчислення P</p>

    <form method="POST" action="">
        <label for="number">Введіть дійсне додатне число x:</label>
        <input
            type="text"
            id="number"
            name="number"
            placeholder="Наприклад: 7.3"
            value="<?= htmlspecialchars($_POST['number'] ?? '') ?>"
            autocomplete="off"
        >
        <button type="submit">Обчислити</button>
    </form>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($result): ?>
        <div class="result-box">
            <div class="result-row">
                <span class="label">Введене число x</span>
                <span class="value"><?= $result['x'] ?></span>
            </div>
            <div class="result-row">
                <span class="label">ceil(x) — округлення вгору</span>
                <span class="value"><?= $result['ceil_x'] ?></span>
            </div>
            <div class="result-row">
                <span class="label">Умова</span>
                <span class="value"><?= htmlspecialchars($result['condition']) ?></span>
            </div>
            <div class="result-row">
                <span class="label">Значення P</span>
                <span
                    class="grade-badge"
                    style="background: <?= $grade_labels[$result['P']]['color'] ?>"
                >
                    P = <?= $result['P'] ?> — <?= $grade_labels[$result['P']]['label'] ?>
                </span>
            </div>
        </div>

        <div class="formula-box">
            <div class="formula-title">Кусково-задана функція P</div>
            <div class="formula-line <?= $result['P'] === 4 ? 'active' : '' ?>">P = 4,  якщо x &lt; 6.5</div>
            <div class="formula-line <?= $result['P'] === 5 ? 'active' : '' ?>">P = 5,  якщо 6.5 ≤ x &lt; 7.5</div>
            <div class="formula-line <?= $result['P'] === 6 ? 'active' : '' ?>">P = 6,  якщо 7.5 ≤ x &lt; 8.5</div>
            <div class="formula-line <?= $result['P'] === 7 ? 'active' : '' ?>">P = 7,  якщо x ≥ 8.5</div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>