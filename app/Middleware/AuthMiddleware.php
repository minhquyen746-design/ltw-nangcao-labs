<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

class AuthMiddleware
{
    public function handle(Request $request): void
    {
        if (empty($_SESSION['user'])) {
            Response::redirect('/login');
        }
    }
}
