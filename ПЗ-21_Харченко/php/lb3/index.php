<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

/**
 * Лабораторна робота №3
 * Тема: Створення класів та інтерфейсів.
 * Виконавець: Харченко Євген
 * Група: ПЗ-21
 */

// 1. ОНОВЛЕНИЙ ІНТЕРФЕЙС
interface ArrayOperationsInterface
{
    public function findMaximum(): ?float;
    public function findSecondMaximum(): ?float;
    public function replaceGreaterThan(float $limit): array;
    public function getArraySum(): float;
    public function hasValue(float $target): bool;
    public function calculateDifference(array $otherData): array;
    public function sortAscending(): array;
}

// 2. ОНОВЛЕНИЙ АБСТРАКТНИЙ КЛАС
abstract class AbstractArrayManager
{
    protected array $elements = [];

    public function loadData(array $elements): void
    {
        $this->elements = $elements;
    }

    public function retrieveData(): array
    {
        return $this->elements;
    }
}

// 3. РОБОЧИЙ КЛАС З НОВИМИ АЛГОРИТМАМИ
class ArrayProcessor extends AbstractArrayManager implements ArrayOperationsInterface
{
    public function __construct(array $initialElements = [])
    {
        $this->elements = $initialElements;
    }

    // Пошук максимуму
    public function findMaximum(): ?float
    {
        if (count($this->elements) === 0) return null;
        $highest = $this->elements[0];
        foreach ($this->elements as $number) {
            if ($number > $highest) {
                $highest = $number;
            }
        }
        return (float)$highest;
    }

    // Пошук другого максимуму (альтернативна логіка)
    public function findSecondMaximum(): ?float
    {
        $count = count($this->elements);
        if ($count < 2) return null;

        $highest = $this->elements[0];
        $secondHighest = null;

        for ($i = 1; $i < $count; $i++) {
            $current = $this->elements[$i];
            if ($current > $highest) {
                $secondHighest = $highest;
                $highest = $current;
            } elseif ($current < $highest) {
                if ($secondHighest === null || $current > $secondHighest) {
                    $secondHighest = $current;
                }
            }
        }
        return $secondHighest;
    }

    // Заміна елементів
    public function replaceGreaterThan(float $limit): array
    {
        $modifiedArray = [];
        $replacementsCount = 0;
        foreach ($this->elements as $number) {
            if ($number > $limit) {
                $modifiedArray[] = $limit;
                $replacementsCount++;
            } else {
                $modifiedArray[] = $number;
            }
        }
        return [
            'data' => $modifiedArray,
            'count' => $replacementsCount
        ];
    }

    // Підрахунок суми
    public function getArraySum(): float
    {
        $total = 0.0;
        foreach ($this->elements as $number) {
            $total += $number;
        }
        return $total;
    }

    // Перевірка наявності числа
    public function hasValue(float $target): bool
    {
        foreach ($this->elements as $number) {
            if ((float)$number === $target) {
                return true;
            }
        }
        return false;
    }

    // Різниця масивів (без дублікатів)
    public function calculateDifference(array $otherData): array
    {
        $result = [];
        foreach ($this->elements as $item) {
            $isFound = false;
            foreach ($otherData as $otherItem) {
                if ($item == $otherItem) {
                    $isFound = true;
                    break;
                }
            }
            if (!$isFound) {
                $inResult = false;
                foreach ($result as $resItem) {
                    if ($resItem == $item) {
                        $inResult = true;
                        break;
                    }
                }
                if (!$inResult) {
                    $result[] = $item;
                }
            }
        }
        return $result;
    }

    // Сортування вставками (Insertion Sort замість Bubble Sort)
    public function sortAscending(): array
    {
        $sorted = $this->elements;
        $length = count($sorted);
        for ($i = 1; $i < $length; $i++) {
            $key = $sorted[$i];
            $j = $i - 1;
            while ($j >= 0 && $sorted[$j] > $key) {
                $sorted[$j + 1] = $sorted[$j];
                $j = $j - 1;
            }
            $sorted[$j + 1] = $key;
        }
        return $sorted;
    }
}

// 4. ОБРОБКА POST-ЗАПИТІВ ТА ЗМІННИХ
$defaultArray1 = "12, 45, 7, 18, 45, 9, 2";
$defaultArray2 = "7, 9, 100";
$defaultX = 20;
$defaultSearch = 18;

$output = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawArray1 = $_POST['array1'] ?? '';
    $rawArray2 = $_POST['array2'] ?? '';
    $defaultX = isset($_POST['limitX']) ? (float)$_POST['limitX'] : 0;
    $defaultSearch = isset($_POST['searchVal']) ? (float)$_POST['searchVal'] : 0;

    $defaultArray1 = $rawArray1;
    $defaultArray2 = $rawArray2;

    // Функція для ручного парсингу рядка у масив чисел
    $parseArray = function($str) {
        $parts = explode(',', $str);
        $res = [];
        foreach ($parts as $p) {
            $val = trim($p);
            if (is_numeric($val)) {
                $res[] = (float)$val;
            }
        }
        return $res;
    };

    $arr1 = $parseArray($rawArray1);
    $arr2 = $parseArray($rawArray2);

    if (empty($arr1)) {
        $error = "Помилка: Перший масив не може бути порожнім.";
    } else {
        $app = new ArrayProcessor($arr1);
        $repResult = $app->replaceGreaterThan($defaultX);

        $output = [
            'original' => $app->retrieveData(),
            'max'      => $app->findMaximum(),
            'max2'     => $app->findSecondMaximum(),
            'repData'  => $repResult['data'],
            'repCount' => $repResult['count'],
            'sum'      => $app->getArraySum(),
            'found'    => $app->hasValue($defaultSearch) ? "Значення присутнє" : "Значення відсутнє",
            'diff'     => $app->calculateDifference($arr2),
            'sorted'   => $app->sortAscending()
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛБ3 | Харченко Євген</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f0f2f5;
            color: #1a1a1a;
            padding: 2rem 1rem;
            margin: 0;
        }
        .container {
            max-width: 750px;
            margin: 0 auto;
        }
        .panel {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .header-panel {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
        }
        .header-panel h1 { margin: 0 0 0.5rem 0; font-size: 1.5rem; }
        .header-panel p { margin: 0; opacity: 0.9; }
        .form-row { margin-bottom: 1.2rem; }
        .form-row label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: bold;
            font-size: 0.9rem;
            color: #555;
        }
        .form-row input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }
        .form-row input:focus {
            border-color: #ff00ff;
            outline: none;
            box-shadow: 0 0 5px rgba(149, 2, 194, 0.3);
        }
        .btn-submit {
            background-color: #2c3e50;
            color: #fff;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s;
        }
        .btn-submit:hover { background-color: #1a252f; }
        .alert-danger {
            background-color: #ffe0e0;
            color: #d32f2f;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .info-list { list-style: none; padding: 0; margin: 0; }
        .info-list li {
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            flex-direction: column;
        }
        .info-list li:last-child { border-bottom: none; }
        .info-list span.title { font-size: 0.85rem; color: #777; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-list span.val { font-size: 1.1rem; font-weight: 500; margin-top: 0.2rem; }
        .back-link { display: block; text-align: center; margin-top: 1rem; color: #3498db; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="panel header-panel">
        <h1>Лабораторна робота №3</h1>
        <p>Виконавець: Харченко Євген (Група ПЗ-21)</p>
    </div>

    <div class="panel">
        <?php if ($error): ?>
            <div class="alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-row">
                <label>Початковий масив (через кому):</label>
                <input type="text" name="array1" value="<?= htmlspecialchars($defaultArray1) ?>" required>
            </div>
            <div class="form-row">
                <label>Масив для порівняння (через кому):</label>
                <input type="text" name="array2" value="<?= htmlspecialchars($defaultArray2) ?>">
            </div>
            <div class="form-row">
                <label>Значення X (для заміни більших чисел):</label>
                <input type="number" step="any" name="limitX" value="<?= htmlspecialchars((string)$defaultX) ?>">
            </div>
            <div class="form-row">
                <label>Шукане число в масиві:</label>
                <input type="number" step="any" name="searchVal" value="<?= htmlspecialchars((string)$defaultSearch) ?>">
            </div>
            <button type="submit" class="btn-submit">Виконати розрахунки</button>
        </form>
    </div>

    <?php if ($output): ?>
        <div class="panel">
            <h2>Результати обробки масиву</h2>
            <ul class="info-list">
                <li>
                    <span class="title">Початкові дані</span>
                    <span class="val">[ <?= implode(', ', $output['original']) ?> ]</span>
                </li>
                <li>
                    <span class="title">Максимальне значення</span>
                    <span class="val"><?= $output['max'] ?? 'Не знайдено' ?></span>
                </li>
                <li>
                    <span class="title">Друге за величиною число</span>
                    <span class="val"><?= $output['max2'] ?? 'Не знайдено' ?></span>
                </li>
                <li>
                    <span class="title">Сума елементів</span>
                    <span class="val"><?= $output['sum'] ?></span>
                </li>
                <li>
                    <span class="title">Пошук числа <?= htmlspecialchars((string)$defaultSearch) ?></span>
                    <span class="val"><?= $output['found'] ?></span>
                </li>
                <li>
                    <span class="title">Заміна чисел більших за <?= htmlspecialchars((string)$defaultX) ?></span>
                    <span class="val">
                        [ <?= implode(', ', $output['repData']) ?> ] 
                        <br><small style="color: #666; font-size: 0.9rem;">(Кількість замін: <?= $output['repCount'] ?>)</small>
                    </span>
                </li>
                <li>
                    <span class="title">Різниця з масивом для порівняння</span>
                    <span class="val">[ <?= empty($output['diff']) ? 'Збігів немає' : implode(', ', $output['diff']) ?> ]</span>
                </li>
                <li>
                    <span class="title">Відсортований масив (Insertion Sort)</span>
                    <span class="val">[ <?= implode(', ', $output['sorted']) ?> ]</span>
                </li>
            </ul>
        </div>
    <?php endif; ?>

    <a href="../index.php" class="back-link">Повернутися на головну</a>
</div>

</body>
</html>