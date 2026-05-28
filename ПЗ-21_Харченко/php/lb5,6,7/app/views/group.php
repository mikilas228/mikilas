<?php
/**
 * View: Сторінка групи зі списком студентів
 * @var array $group    Дані групи (id, url, name)
 * @var array $students Масив студентів групи
 */
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Група <?= htmlspecialchars($group['name']) ?> | МВС</title>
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

        .student-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .student-list li {
            counter-increment: student-counter;
        }

        .student-list li a {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            background-color: var(--display-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .student-list li a:hover {
            background-color: var(--primary-color);
            color: #fff;
            border-color: var(--primary-color);
        }

        .student-list li a::before {
            content: '🎓';
            margin-right: 10px;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .empty-msg {
            color: var(--text-muted);
            font-style: italic;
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
        <h1>Група: <?= htmlspecialchars($group['name']) ?></h1>
        <p>Список студентів групи</p>
    </header>

    <div class="card">
        <h2>Студенти</h2>

        <?php if (empty($students)): ?>
            <p class="empty-msg">Студентів у цій групі не знайдено.</p>
        <?php else: ?>
            <ul class="student-list">
                <?php foreach ($students as $student): ?>
                    <li>
                        <a href="<?= BASE_URL ?>/student/<?= htmlspecialchars($group['url']) ?>/<?= $student['id'] ?>">
                            <?= htmlspecialchars($student['sur_name'] . ' ' . $student['name'] . ' ' . $student['last_name']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <a href="<?= BASE_URL ?>/groups" class="back-link">&larr; Назад до списку груп</a>
</div>

</body>
</html>
