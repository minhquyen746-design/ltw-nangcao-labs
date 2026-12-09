<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\HealthCheckService;

class HealthController
{
    public function index(Request $request): void
    {
        $data = (new HealthCheckService())->check();
        Response::json($data, $data['status'] === 'healthy' ? 200 : 503);
    }
}
