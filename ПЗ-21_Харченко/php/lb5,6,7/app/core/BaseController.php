<?php
abstract class BaseController {
    protected function render($viewName, $data = []) {
        extract($data); // Перетворює ключі масиву на змінні для View
        require_once __DIR__ . "/../views/{$viewName}.php";
    }
}