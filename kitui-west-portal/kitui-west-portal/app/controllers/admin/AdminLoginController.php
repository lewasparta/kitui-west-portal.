<?php
declare(strict_types=1);

final class AdminLoginController extends Controller
{
    public function index(): void
    {
        if (Auth::check()) $this->redirect('admin/dashboard');
        $this->view('admin/login', [], 'layouts/blank');
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/login');
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ($_SESSION['login_attempts'] > 8) { http_response_code(429); exit('Too many attempts. Close your browser and try again later.'); }
        if (Auth::attempt((string)$this->input('username'), (string)$this->input('password'))) {
            unset($_SESSION['login_attempts']);
            $this->redirect('admin/dashboard');
        }
        $this->flash('danger', 'Invalid username or password.');
        $this->redirect('admin/login');
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: ' . BASE_URL . '/index.php?r=admin/login');
        exit;
    }
}
