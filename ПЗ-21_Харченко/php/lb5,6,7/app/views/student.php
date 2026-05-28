<?php
/**
 * View: Студентська карта
 * @var array $group   Дані групи (id, url, name)
 * @var array $student Дані студента (id, group_id, sur_name, name, last_name)
 */
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Студент | МВС</title>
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
            max-width: 600px;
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

        .data-row {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 14px;
            font-size: 0.95rem;
            border-bottom: 1px dashed var(--border-color);
            padding-bottom: 10px;
        }

        .data-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .data-row strong {
            min-width: 140px;
            color: var(--text-muted);
            font-weight: 600;
            flex-shrink: 0;
        }

        .data-row span {
            color: var(--text-main);
            font-weight: 500;
        }

        .back-link {
            display: inline-block;
            padding: 10px 18px;
            background-color: transparent;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            background-color: var(--primary-color);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <header>
        <h1>Студентська карта</h1>
        <p>Детальна інформація про студента</p>
    </header>

    <div class="card">
        <h2>Інформація</h2>

        <div class="data-row">
            <strong>ПІБ:</strong>
            <span><?= htmlspecialchars($student['sur_name'] . ' ' . $student['name'] . ' ' . $student['last_name']) ?></span>
        </div>
        <div class="data-row">
            <strong>Студентське ID:</strong>
            <span><?= htmlspecialchars((string)$student['id']) ?></span>
        </div>
        <div class="data-row">
            <strong>Група:</strong>
            <span><?= htmlspecialchars($group['name']) ?></span>
        </div>
    </div>

    <a href="<?= BASE_URL ?>/group/<?= htmlspecialchars($group['url']) ?>" class="back-link">&larr; Повернутися до списку групи</a>
</div>

</body>
</html>
