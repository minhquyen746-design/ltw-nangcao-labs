<?php

namespace App\Core;

use App\Services\CsrfTokenService;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        $data['csrfToken'] = CsrfTokenService::getToken();
        $data['currentUser'] = $_SESSION['user'] ?? null;
        $data['flashSuccess'] = $_SESSION['flash_success'] ?? null;
        $data['flashError'] = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__, 2) . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/errors/404.php';
            return;
        }
        require dirname(__DIR__, 2) . '/views/layouts/header.php';
        require $viewPath;
        require dirname(__DIR__, 2) . '/views/layouts/footer.php';
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash_' . $type] = $message;
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? '';
        if (!CsrfTokenService::verify($token)) {
            http_response_code(403);
            die('CSRF token khong hop le.');
        }
    }
}
