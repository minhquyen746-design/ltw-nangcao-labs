<?php

return [
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'port' => $_ENV['DB_PORT'] ?? '3306',
    'database' => $_ENV['DB_DATABASE'] ?? 'ltw_training_db',
    'username' => $_ENV['DB_USERNAME'] ?? 'ltw_app_user',
    'password' => $_ENV['DB_PASSWORD'] ?? 'StrongPassword@2026',
    'charset' => 'utf8mb4',
];
