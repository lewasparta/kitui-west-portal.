<?php
declare(strict_types=1);

/**
 * Simple query-string router: index.php?r=controller/action
 * Public routes map to app/controllers, admin/* to app/controllers/admin.
 */
final class Router
{
    public function dispatch(): void
    {
        $route = $_GET['r'] ?? 'home/index';
        $route = preg_replace('/[^a-z0-9\/_-]/i', '', $route);
        $parts = explode('/', trim($route, '/'));

        $isAdmin = ($parts[0] === 'admin');
        if ($isAdmin) array_shift($parts);

        $controllerSlug = $parts[0] ?? 'home';
        $action = $parts[1] ?? 'index';

        $class = str_replace(' ', '', ucwords(str_replace('-', ' ', $controllerSlug))) . 'Controller';
        if ($isAdmin) $class = 'Admin' . $class;

        $dir = APP_ROOT . '/controllers' . ($isAdmin ? '/admin' : '');
        $file = $dir . '/' . $class . '.php';

        if (!is_file($file)) { http_response_code(404); require APP_ROOT . '/views/public/404.php'; return; }
        require_once $file;

        $controller = new $class();
        $method = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $action))));
        if (!method_exists($controller, $method)) { http_response_code(404); require APP_ROOT . '/views/public/404.php'; return; }

        $controller->$method();
    }
}
