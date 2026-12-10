<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    public function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $user = $_SESSION['user'] ?? null;
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        ob_start();
        require APP_PATH . '/Views/' . $view . '.php';
        $content = ob_get_clean();
        require APP_PATH . '/Views/layout.php';
        unset($_SESSION['old']);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    protected function requireAuth(): array
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('/login');
        }
        return $_SESSION['user'];
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            $this->render('errors/419', ['title' => 'Session expired']);
            exit;
        }
    }

    protected function notFound(): never
    {
        http_response_code(404);
        $this->render('errors/404', ['title' => 'Not found']);
        exit;
    }
}
