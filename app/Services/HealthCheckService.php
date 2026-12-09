<?php

namespace App\Services;

use App\Core\Database;

class HealthCheckService
{
    public function check(): array
    {
        $dbOk = false;
        try {
            Database::getConnection()->query('SELECT 1');
            $dbOk = true;
        } catch (\Throwable) {
            $dbOk = false;
        }

        return [
            'status' => $dbOk ? 'healthy' : 'degraded',
            'php_version' => PHP_VERSION,
            'database' => $dbOk ? 'connected' : 'error',
            'timestamp' => date('c'),
        ];
    }
}
