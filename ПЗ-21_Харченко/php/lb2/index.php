<?php
declare(strict_types=1);

// Включаем отображение ошибок для отладки
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

/**
 * Лабораторна робота №2
 * Тема: Робота з даними. Сортування, пошук.
 * Виконавець: Харченко Євген
 * Спеціальність: Інженерія програмного забезпечення (DevOps)
 * Група: ПЗ-21
 */

set_time_limit(300);

/**
 * Генерація масиву випадкових чисел.
 */
function buildRandomArray(int $size): array {
    $array = [];
    for ($i = 0; $i < $size; $i++) {
        $array[] = random_int(1, 100000);
    }
    return $array;
}

/**
 * Сортування обміном (бульбашкою).
 */
function sortBubble(array $data): array {
    $length = count($data);
    for ($i = 0; $i < $length; $i++) {
        $swapped = false;
        for ($j = 0; $j < $length - $i - 1; $j++) {
            if ($data[$j] > $data[$j + 1]) {
                $temp = $data[$j];
                $data[$j] = $data[$j + 1];
                $data[$j + 1] = $temp;
                $swapped = true;
            }
        }
        if (!$swapped) break;
    }
    return $data;
}

/**
 * Швидке сортування (Quick Sort).
 */
function sortQuick(array $data): array {
    $length = count($data);
    if ($length <= 1) return $data;

    $pivot = $data[0];
    $left = [];
    $right = [];

    for ($i = 1; $i < $length; $i++) {
        if ($data[$i] < $pivot) {
            $left[] = $data[$i];
        } else {
            $right[] = $data[$i];
        }
    }

    return array_merge(sortQuick($left), [$pivot], sortQuick($right));
}

/**
 * Лінійний пошук.
 */
function searchLinear(array $data, int $target): int {
    foreach ($data as $index => $value) {
        if ($value === $target) return $index;
    }
    return -1;
}

/**
 * Двійковий пошук (для відсортованих масивів).
 */
function searchBinary(array $data, int $target): int {
    $low = 0;
    $high = count($data) - 1;

    while ($low <= $high) {
        $mid = (int) floor(($low + $high) / 2);
        if ($data[$mid] === $target) return $mid;
        if ($data[$mid] < $target) $low = $mid + 1;
        else $high = $mid - 1;
    }
    return -1;
}

$report = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $arraySize = (int) ($_POST['array_size'] ?? 1000);
    $searchTarget = (int) ($_POST['search_target'] ?? 500);

    $rawArray = buildRandomArray($arraySize);

    // Обмеження для важкого сортування бульбашкою
    if ($arraySize <= 10000) {
        $start = microtime(true);
        sortBubble($rawArray);
        $report['bubble_time'] = microtime(true) - $start;
    } else {
        $report['bubble_time'] = "Пропущено (> 10000 елементів)";
    }

    // Quick Sort
    $start = microtime(true);
    $sortedArray = sortQuick($rawArray);
    $report['quick_time'] = microtime(true) - $start;

    // Лінійний пошук
    $start = microtime(true);
    searchLinear($rawArray, $searchTarget);
    $report['linear_time'] = microtime(true) - $start;

    // Бінарний пошук
    $start = microtime(true);
    searchBinary($sortedArray, $searchTarget);
    $report['binary_time'] = microtime(true) - $start;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛБ2 | Харченко Євген</title>
    <style>
        :root {
            --bg-color: #f1f5f9;
            --card-bg: #ffffff;
            --accent-color: #ad00e2;
            --accent-hover: #5d0279;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border: #00aeff;
            --table-header: #f8fafc;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            margin: 0;
            padding: 30px 20px;
            line-height: 1.5;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            background: var(--card-bg);
            padding: 24px 30px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            border-left: 6px solid var(--accent-color);
        }

        header h1 { margin: 0 0 6px 0; font-size: 1.75rem; color: var(--text-dark); }
        header p { margin: 0; color: var(--text-muted); font-size: 1rem; font-weight: 500; }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            align-items: start;
        }

        .panel {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
        }

        .panel h3 { margin-top: 0; margin-bottom: 20px; font-size: 1.25rem; color: var(--text-dark); border-bottom: 1px solid var(--border); padding-bottom: 10px; }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 18px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: var(--accent-color);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        button:hover { background-color: var(--accent-hover); }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 0.95rem;
        }

        th {
            background-color: var(--table-header);
            font-weight: 600;
            color: var(--text-muted);
        }

        .badge {
            background-color: #e0f2fe;
            color: #0369a1;
            padding: 4px 8px;
            border-radius: 6px;
            font-family: monospace;
            font-weight: 600;
        }

        .badge.warning {
            background-color: #fee2e2;
            color: #991b1b;
            font-family: inherit;
            font-weight: normal;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--accent-color); }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Лабораторна робота №2</h1>
        <p>Виконавець: Харченко Євген | Спеціальність: DevOps (ПЗ-21)</p>
    </header>

    <div class="content-grid">
        <div class="panel">
            <h3>Вхідні параметри</h3>
            <form method="POST">
                <label>Розмір масиву (напр. 1000, 10000):</label>
                <input type="number" name="array_size" value="<?= htmlspecialchars((string)($_POST['array_size'] ?? 1000)) ?>" required min="1">
                
                <label>Число для пошуку в масиві:</label>
                <input type="number" name="search_target" value="<?= htmlspecialchars((string)($_POST['search_target'] ?? 500)) ?>" required>

                <button type="submit">Запустити аналіз</button>
            </form>
        </div>

        <?php if (!empty($report)): ?>
            <div class="panel">
                <h3>Результати бенчмарку</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Алгоритм / Метод</th>
                            <th>Час виконання</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Сортування бульбашкою</td>
                            <td>
                                <?php if (is_numeric($report['bubble_time'])): ?>
                                    <span class="badge"><?= number_format((float)$report['bubble_time'], 6) ?> сек</span>
                                <?php else: ?>
                                    <span class="badge warning"><?= $report['bubble_time'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Швидке сортування (Quick Sort)</td>
                            <td><span class="badge"><?= number_format((float)$report['quick_time'], 6) ?> сек</span></td>
                        </tr>
                        <tr>
                            <td>Лінійний пошук</td>
                            <td><span class="badge"><?= number_format((float)$report['linear_time'], 6) ?> сек</span></td>
                        </tr>
                        <tr>
                            <td>Двійковий (бінарний) пошук</td>
                            <td><span class="badge"><?= number_format((float)$report['binary_time'], 6) ?> сек</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <a href="../index.php" class="back-link">← Повернутися до списку робіт</a>
</div>

</body>
</html>