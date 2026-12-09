<?php

namespace App\Core;

class ErrorHandler
{
    public static function register(bool $debug = false): void
    {
        set_exception_handler(function (\Throwable $e) use ($debug) {
            Logger::log('error', $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            http_response_code(500);
            if ($debug) {
                echo '<h1>Application Error</h1><pre>' . htmlspecialchars($e->getMessage() . "
" . $e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
            } else {
                echo '<h1>500 - Internal Server Error</h1><p>Da xay ra loi he thong. Vui long thu lai sau.</p>';
            }
        });
    }
}
