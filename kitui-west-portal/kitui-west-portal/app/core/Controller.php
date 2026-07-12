<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $template, array $data = [], string $layout = 'layouts/main'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = APP_ROOT . '/views/' . $template . '.php';
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require APP_ROOT . '/views/' . $layout . '.php';
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $route): void
    {
        header('Location: ' . BASE_URL . '/index.php?r=' . $route);
        exit;
    }

    protected function input(string $key, ?string $default = null): ?string
    {
        $v = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}
