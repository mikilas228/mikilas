<?php
declare(strict_types=1);

/**
 * Лабораторна робота №4
 * Тема: Використання магічних методів та патерну Singleton.
 * Виконавець: Харченко Євген
 * Група: ПЗ-21
 */

// =========================================================================
// 1. ІНТЕРФЕЙС
// =========================================================================
interface ArrayDataInterface {
    public function findHighest(): ?float;
    public function findSecondHighest(): ?float;
    public function capValues(float $limit): array;
    public function getTotalSum(): float;
    public function checkValueExists(float $target): bool;
    public function findMissingIn(array $externalData): array;
    public function sortElements(): array;
}

// =========================================================================
// 2. АБСТРАКТНИЙ КЛАС
// =========================================================================
abstract class AbstractArrayContainer {
    protected array $collection = [];

    public function loadCollection(array $data): void {
        $this->collection = $data;
    }

    public function getCollection(): array {
        return $this->collection;
    }
}

// =========================================================================
// 3. РОБОЧИЙ КЛАС (Singleton)
// =========================================================================
class AdvancedArraySingleton extends AbstractArrayContainer implements ArrayDataInterface {
    private static ?AdvancedArraySingleton $instance = null;

    private function __construct(array $initialData = []) {
        $this->collection = $initialData;
    }

    private function __clone() {}

    public function __wakeup() {
        throw new \Exception("Десеріалізація об'єкта-одинака заборонена.");
    }

    public static function getInstance(array $initialData = []): self {
        if (self::$instance === null) {
            self::$instance = new self($initialData);
        } elseif (!empty($initialData)) {
            self::$instance->loadCollection($initialData);
        }
        return self::$instance;
    }

    // Магічні методи
    public function __call(string $name, array $args) {
        throw new \BadMethodCallException("Метод '$name' не існує.");
    }

    public function __get(string $name) {
        throw new \Exception("Властивість '$name' недоступна.");
    }

    public function __set(string $name, $value) {
        throw new \Exception("Запис у '$name' заборонено.");
    }

    // Методи обробки
    public function findHighest(): ?float {
        return !empty($this->collection) ? max($this->collection) : null;
    }

    public function findSecondHighest(): ?float {
        $arr = array_unique($this->collection);
        if (count($arr) < 2) return null;
        rsort($arr);
        return (float)$arr[1];
    }

    public function capValues(float $limit): array {
        $count = 0;
        $data = array_map(function($v) use ($limit, &$count) {
            if ($v > $limit) { $count++; return $limit; }
            return $v;
        }, $this->collection);
        return ['data' => $data, 'count' => $count];
    }

    public function getTotalSum(): float {
        return (float)array_sum($this->collection);
    }

    public function checkValueExists(float $target): bool {
        return in_array($target, $this->collection);
    }

    public function findMissingIn(array $externalData): array {
        return array_values(array_unique(array_diff($this->collection, $externalData)));
    }

    public function sortElements(): array {
        $arr = $this->collection;
        sort($arr);
        return $arr;
    }
}

// =========================================================================
// 4. ОБРОБКА ТА ВІДОБРАЖЕННЯ
// =========================================================================
$defInit = "7, 15, 2, 9, 15, 4, 1";
$defComp = "2, 4, 100";
$defX = 8.0;
$defSearch = 9.0;

$results = null;
$errorMsg = null;
$magicLogs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawInit = $_POST['initialArray'] ?? '';
    $rawComp = $_POST['compareArray'] ?? '';
    $defX = (float)($_POST['xValue'] ?? 0);
    $defSearch = (float)($_POST['searchValue'] ?? 0);

    $arrInit = array_filter(array_map('trim', explode(',', $rawInit)), 'is_numeric');
    $arrComp = array_filter(array_map('trim', explode(',', $rawComp)), 'is_numeric');

    if (empty($arrInit)) {
        $errorMsg = "Помилка: введіть коректний початковий масив.";
    } else {
        $app = AdvancedArraySingleton::getInstance(array_map('floatval', $arrInit));
        if (isset($_POST['testMagic'])) {
            try { $app->testCall(); } catch (\Exception $e) { $magicLogs[] = $e->getMessage(); }
        } else {
            $cap = $app->capValues($defX);
            $results = [
                'highest' => $app->findHighest(),
                'second'  => $app->findSecondHighest(),
                'sum'     => $app->getTotalSum(),
                'capped'  => $cap['data'],
                'count'   => $cap['count'],
                'found'   => $app->checkValueExists($defSearch),
                'missing' => $app->findMissingIn(array_map('floatval', $arrComp)),
                'sorted'  => $app->sortElements()
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>ЛБ4 | Харченко Євген</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7f6; padding: 40px; color: #333; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
        h1 { color: #2c3e50; font-size: 22px; border-bottom: 2px solid #2ecc71; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btns { display: flex; gap: 10px; margin-top: 20px; }
        button { flex: 1; padding: 12px; border: none; border-radius: 6px; cursor: pointer; color: white; font-weight: bold; }
        .btn-analyze { background: #27ae60; }
        .btn-magic { background: #8e44ad; }
        .result { margin-top: 20px; padding: 15px; background: #e8f8f5; border-radius: 8px; }
    </style>
</head>
<body>
<div class="card">
    <h1>Лабораторна №4</h1>
    <p>Виконавець: <b>Харченко Євген</b> (ПЗ-21)</p>
    
    <form method="POST">
        <div class="form-group"><label>Масив:</label><input type="text" name="initialArray" value="<?= htmlspecialchars($defInit) ?>"></div>
        <div class="form-group"><label>Порівняння:</label><input type="text" name="compareArray" value="<?= htmlspecialchars($defComp) ?>"></div>
        <div class="form-group"><label>Межа (X):</label><input type="number" name="xValue" value="<?= $defX ?>"></div>
        <div class="form-group"><label>Пошук:</label><input type="number" name="searchValue" value="<?= $defSearch ?>"></div>
        <div class="btns">
            <button type="submit" class="btn-analyze">Аналіз</button>
            <button type="submit" name="testMagic" class="btn-magic">Тест методів</button>
        </div>
    </form>

    <?php if ($magicLogs): ?>
        <div class="result" style="background: #fdebd0;">
            <?php foreach ($magicLogs as $log): ?><p>⚠️ <?= $log ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($results): ?>
        <div class="result">
            <p> Максимум: <b><?= $results['highest'] ?></b></p>
            <p> Другий макс: <b><?= $results['second'] ?></b></p>
            <p> Сума: <b><?= $results['sum'] ?></b></p>
            <p> Пошук (<?= $defSearch ?>): <b><?= $results['found'] ? 'Знайдено' : 'Відсутнє' ?></b></p>
            <p> Замінено (>X): <b><?= implode(', ', $results['capped']) ?></b> (<?= $results['count'] ?>)</p>
            <p> Сортування: <b><?= implode(', ', $results['sorted']) ?></b></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>