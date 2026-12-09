<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'He thong Quan ly Dao tao',
    'env' => $_ENV['APP_ENV'] ?? 'local',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'url' => $_ENV['APP_URL'] ?? 'http://localhost',
    'base_path' => dirname(__DIR__),
];
