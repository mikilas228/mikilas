<?php
/**
 * View: Головна сторінка
 * Лабораторні роботи №5, 6, 7
 */
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Головна | МВС</title>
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
            max-width: 800px;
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

        .card {
            background: var(--surface-color);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid var(--border-color);
            margin-bottom: 20px;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.4rem;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
            color: var(--text-main);
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .nav-links a {
            display: inline-block;
            padding: 10px 18px;
            background-color: var(--primary-color);
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background 0.2s ease;
            width: fit-content;
        }

        .nav-links a:hover {
            background-color: var(--primary-dark);
        }

        .nav-links a.secondary {
            background-color: transparent;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }

        .nav-links a.secondary:hover {
            background-color: var(--primary-color);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <header>
        <h1>Лабораторні роботи №5, 6, 7</h1>
        <p>Виконавець: Харченко Євген &nbsp;|&nbsp; Група: ПЗ-21</p>
    </header>

    <div class="card">
        <h2>Навігація</h2>
        <div class="nav-links">
            <a href="<?= BASE_URL ?>/groups">Переглянути список груп</a>
            <a href="../../../index.php" class="secondary">&larr; Список всіх лабораторних робіт</a>
        </div>
    </div>
</div>

</body>
</html>
