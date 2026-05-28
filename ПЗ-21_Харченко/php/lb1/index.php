<?php
/**
 * Лабораторна робота №1
 * Тема: Створення простої сторінки.
 * Виконавець: Харченко Євген
 * Група: ПЗ-21
 */

$incoming = [
    'get' => $_GET,
    'post' => $_POST,
];

/**
 * Функція для безпечного виводу даних.
 */
function safeText(?string $input): string
{
    return htmlspecialchars((string)$input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ЛБ1 | Харченко</title>
    <style>
        :root {
            --primary-color: #6503a7;
            --primary-dark: #b900ca;
            --background-color: #03b3f8;
            --surface-color: #ffffff;
            --text-main: #1f2937;
            --text-muted: #4b5563;
            --border-color: #e5e7eb;
            --display-bg: #fafafa;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background-color);
            color: var(--text-main);
            margin: 0;
            padding: 30px 20px;
            line-height: 1.6;
        }

        .wrapper {
            max-width: 1100px;
            margin: 0 auto;
        }

        header {
            background: var(--surface-color);
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            border-left: 5px solid var(--primary-color);
        }

        header h1 { margin: 0 0 5px 0; font-size: 1.8rem; color: var(--primary-dark); }
        header p { margin: 0; color: var(--text-muted); font-weight: 500; }

        .main-layout { 
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        @media (min-width: 768px) {
            .main-layout { flex-direction: row; }
            .form-section { flex: 1; }
        }

        .form-section { 
            background: var(--surface-color);
            border-radius: 10px; 
            padding: 30px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
        }

        .form-section h2 { 
            margin-top: 0; 
            margin-bottom: 25px; 
            font-size: 1.4rem;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }

        .form-group { margin-bottom: 20px; }
        
        .form-group > label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 8px; 
            color: var(--text-main);
        }

        input[type="text"], 
        input[type="number"], 
        textarea, 
        select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 0.95rem;
            background-color: #fff;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }

        .options-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-top: 4px;
        }

        .inner-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: normal;
            cursor: pointer;
        }

        .inner-label input {
            cursor: pointer;
            accent-color: var(--primary-color);
        }

        button.btn-submit { 
            width: 100%;
            padding: 12px; 
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer; 
            transition: background 0.2s ease;
            margin-top: 10px;
        }

        button.btn-submit:hover {
            background-color: var(--primary-dark);
        }

        .results-container { 
            border: 1px solid var(--border-color); 
            border-radius: 6px;
            padding: 15px; 
            margin-top: 25px; 
            background-color: var(--display-bg); 
        }

        .results-container h4 { margin: 0 0 12px 0; color: var(--primary-dark); font-size: 1rem; }
        .data-row { margin-bottom: 8px; font-size: 0.9rem; border-bottom: 1px dashed var(--border-color); padding-bottom: 4px; }
        .data-row:last-child { border-bottom: none; margin-bottom: 0; }
    </style>
</head>
<body>

<div class="wrapper">
    <header>
        <h1>Лабораторна робота №1</h1>
        <p>Виконавець: Харченко Євген (Група: ПЗ-21)</p>
    </header>

    <div class="main-layout">
        
        <div class="form-section">
            <h2>Надіслати через POST</h2>
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label>Основна технологія:</label>
                    <input type="text" name="postTech" value="<?= safeText($incoming['post']['postTech'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Короткі нотатки проекту:</label>
                    <textarea name="postNotes" rows="3"><?= safeText($incoming['post']['postNotes'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Досвід роботи (років):</label>
                    <input type="number" name="postExperience" value="<?= safeText($incoming['post']['postExperience'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Головна IDE / Редактор:</label>
                    <select name="postEditor">
                        <option value="VS Code" <?= ($incoming['post']['postEditor'] ?? '') === 'VS Code' ? 'selected' : '' ?>>VS Code</option>
                        <option value="PhpStorm" <?= ($incoming['post']['postEditor'] ?? '') === 'PhpStorm' ? 'selected' : '' ?>>PhpStorm</option>
                        <option value="Neovim" <?= ($incoming['post']['postEditor'] ?? '') === 'Neovim' ? 'selected' : '' ?>>Neovim</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Додаткові параметри:</label>
                    <div class="options-list">
                        <label class="inner-label"><input type="checkbox" name="postGit" value="Yes" <?= isset($incoming['post']['postGit']) ? 'checked' : '' ?>> Використовую Git</label>
                        <label class="inner-label"><input type="checkbox" name="postDocker" value="Yes" <?= isset($incoming['post']['postDocker']) ? 'checked' : '' ?>> Використовую Docker</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Напрямок розробки:</label>
                    <div class="options-list">
                        <label class="inner-label"><input type="radio" name="postTrack" value="Backend" <?= ($incoming['post']['postTrack'] ?? '') === 'Backend' ? 'checked' : '' ?>> Backend</label>
                        <label class="inner-label"><input type="radio" name="postTrack" value="Frontend" <?= ($incoming['post']['postTrack'] ?? '') === 'Frontend' ? 'checked' : '' ?>> Frontend</label>
                        <label class="inner-label"><input type="radio" name="postTrack" value="Fullstack" <?= ($incoming['post']['postTrack'] ?? '') === 'Fullstack' ? 'checked' : '' ?>> Fullstack</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>База даних за замовчуванням:</label>
                    <div class="options-list">
                        <label class="inner-label"><input type="radio" name="postDb" value="PostgreSQL" <?= ($incoming['post']['postDb'] ?? '') === 'PostgreSQL' ? 'checked' : '' ?>> PostgreSQL</label>
                        <label class="inner-label"><input type="radio" name="postDb" value="MySQL" <?= ($incoming['post']['postDb'] ?? '') === 'MySQL' ? 'checked' : '' ?>> MySQL</label>
                        <label class="inner-label"><input type="radio" name="postDb" value="MongoDB" <?= ($incoming['post']['postDb'] ?? '') === 'MongoDB' ? 'checked' : '' ?>> MongoDB</label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Відправити POST дані</button>
            </form>

            <?php if (!empty($incoming['post'])): ?>
                <div class="results-container">
                    <h4>Результат обробки (POST):</h4>
                    <?php foreach ($incoming['post'] as $param => $val): ?>
                        <div class="data-row"><strong><?= safeText($param) ?></strong>: <?= safeText((string) $val) ?> <span style="color: #888;">(<?= safeText(gettype($val)) ?>)</span></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-section">
            <h2>Надіслати через GET</h2>
            <form action="index.php" method="GET">
                <div class="form-group">
                    <label>Основна технологія:</label>
                    <input type="text" name="getTech" value="<?= safeText($incoming['get']['getTech'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Короткі нотатки проекту:</label>
                    <textarea name="getNotes" rows="3"><?= safeText($incoming['get']['getNotes'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Досвід роботи (років):</label>
                    <input type="number" name="getExperience" value="<?= safeText($incoming['get']['getExperience'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label>Головна IDE / Редактор:</label>
                    <select name="getEditor">
                        <option value="VS Code" <?= ($incoming['get']['getEditor'] ?? '') === 'VS Code' ? 'selected' : '' ?>>VS Code</option>
                        <option value="PhpStorm" <?= ($incoming['get']['getEditor'] ?? '') === 'PhpStorm' ? 'selected' : '' ?>>PhpStorm</option>
                        <option value="Neovim" <?= ($incoming['get']['getEditor'] ?? '') === 'Neovim' ? 'selected' : '' ?>>Neovim</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Додаткові параметри:</label>
                    <div class="options-list">
                        <label class="inner-label"><input type="checkbox" name="getGit" value="Yes" <?= isset($incoming['get']['getGit']) ? 'checked' : '' ?>> Використовую Git</label>
                        <label class="inner-label"><input type="checkbox" name="getDocker" value="Yes" <?= isset($incoming['get']['getDocker']) ? 'checked' : '' ?>> Використовую Docker</label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Напрямок розробки:</label>
                    <div class="options-list">
                        <label class="inner-label"><input type="radio" name="getTrack" value="Backend" <?= ($incoming['get']['getTrack'] ?? '') === 'Backend' ? 'checked' : '' ?>> Backend</label>
                        <label class="inner-label"><input type="radio" name="getTrack" value="Frontend" <?= ($incoming['get']['getTrack'] ?? '') === 'Frontend' ? 'checked' : '' ?>> Frontend</label>
                        <label class="inner-label"><input type="radio" name="getTrack" value="Fullstack" <?= ($incoming['get']['getTrack'] ?? '') === 'Fullstack' ? 'checked' : '' ?>> Fullstack</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>База даних за замовчуванням:</label>
                    <div class="options-list">
                        <label class="inner-label"><input type="radio" name="getDb" value="PostgreSQL" <?= ($incoming['get']['getDb'] ?? '') === 'PostgreSQL' ? 'checked' : '' ?>> PostgreSQL</label>
                        <label class="inner-label"><input type="radio" name="getDb" value="MySQL" <?= ($incoming['get']['getDb'] ?? '') === 'MySQL' ? 'checked' : '' ?>> MySQL</label>
                        <label class="inner-label"><input type="radio" name="getDb" value="MongoDB" <?= ($incoming['get']['getDb'] ?? '') === 'MongoDB' ? 'checked' : '' ?>> MongoDB</label>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Відправити GET дані</button>
            </form>

            <?php if (!empty($incoming['get'])): ?>
                <div class="results-container">
                    <h4>Результат обробки (GET):</h4>
                    <?php foreach ($incoming['get'] as $param => $val): ?>
                        <div class="data-row"><strong><?= safeText($param) ?></strong>: <?= safeText((string) $val) ?> <span style="color: #888;">(<?= safeText(gettype($val)) ?>)</span></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>