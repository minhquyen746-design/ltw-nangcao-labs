<?php

namespace App\Core;

class Logger
{
    public static function log(string $level, string $message, array $context = []): void
    {
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0750, true);
        }
        $file = $logDir . '/app-' . date('Y-m-d') . '.log';
        $entry = sprintf(
            "[%s] [%s] %s %s
",
            date('Y-m-d H:i:s'),
            strtoupper($level),
            $message,
            $context ? json_encode($context, JSON_UNESCAPED_UNICODE) : ''
        );
        file_put_contents($file, $entry, FILE_APPEND | LOCK_EX);
    }
}
