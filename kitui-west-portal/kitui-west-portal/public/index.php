<?php
declare(strict_types=1);

/* ===== Front Controller — Kitui West Portal ===== */
require __DIR__ . '/../app/config/config.php';

session_name(SESSION_NAME);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

spl_autoload_register(function (string $class): void {
    foreach (['core', 'models'] as $dir) {
        $file = APP_ROOT . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) { require_once $file; return; }
    }
});

require APP_ROOT . '/core/Controller.php';

Lang::init();
Csrf::verify();

try {
    (new Router())->dispatch();
} catch (PDOException $e) {
    http_response_code(500);
    echo '<h1>Database error</h1><p>Please check app/config/config.php and ensure the database is imported.</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Server error</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
}
