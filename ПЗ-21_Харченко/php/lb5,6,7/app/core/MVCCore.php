<?php
class MVCCore {
    public function run() {
        global $routes;

        $appDir = realpath(__DIR__ . '/..');

        // Підключаємо всі базові та модельні класи через realpath
        // realpath() гарантує один і той самий рядок шляху — require_once не дублює
        require_once $appDir . '/core/BaseController.php';
        require_once $appDir . '/core/BaseModel.php';
        require_once $appDir . '/models/GroupsModel.php';
        require_once $appDir . '/models/StudentsModel.php';

        // Отримуємо чистий шлях запиту
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Отримуємо точний шлях до підпапки
        $basePath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);

        // Вирізаємо назву підпапки з урла
        if (!empty($basePath) && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Видаляємо index.php з рядка, якщо сервер його туди підставив
        $uri = str_replace('/index.php', '', $uri);

        // Приводимо результат до стандартного вигляду (наприклад, /groups)
        $uri = '/' . trim($uri, '/');

        $uriArray = explode('/', trim($uri, '/'));
        if ($uri === '/') {
            $uriArray = [''];
        }

        foreach ($routes as $route => $handler) {
            $route = '/' . trim($route, '/');
            if ($route === '/') {
                $routeArray = [''];
            } else {
                $routeArray = explode('/', trim($route, '/'));
            }

            if (count($uriArray) === count($routeArray)) {
                $isMatch = true;
                $params = [];

                for ($i = 0; $i < count($routeArray); $i++) {
                    if ($routeArray[$i] === '(:any)') {
                        $params[] = $uriArray[$i];
                    } elseif ($routeArray[$i] !== $uriArray[$i]) {
                        $isMatch = false;
                        break;
                    }
                }

                if ($isMatch) {
                    list($controllerName, $methodName) = explode('::', $handler);
                    $methodName = explode('/', $methodName)[0];

                    require_once $appDir . "/controllers/{$controllerName}.php";
                    $controller = new $controllerName();

                    call_user_func_array([$controller, $methodName], $params);
                    return;
                }
            }
        }

        echo "<h1>404 - Сторінку не знайдено</h1>";
        echo "<p>Маршрут <b>" . htmlspecialchars($uri) . "</b> не описаний у config.php</p>";
    }
}
