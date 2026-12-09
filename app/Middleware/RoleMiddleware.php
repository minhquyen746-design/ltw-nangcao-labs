<?php

namespace App\Middleware;

use App\Core\Request;

class RoleMiddleware
{
    public function __construct(private array $allowedRoles) {}

    public function handle(Request $request): void
    {
        $role = $_SESSION['user']['role_name'] ?? '';
        if (!in_array($role, $this->allowedRoles, true)) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/errors/403.php';
            exit;
        }
    }
}
