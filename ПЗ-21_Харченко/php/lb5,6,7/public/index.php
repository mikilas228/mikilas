<?php

/**
 * Точка входу ЛР 5, 6, 7
 */
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/core/MVCCore.php';

$app = new MVCCore();
$app->run();