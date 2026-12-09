<?php

namespace App\Services;

class DataMaskingService
{
    public static function maskPhone(string $phone): string
    {
        if (strlen($phone) < 7) {
            return '******';
        }
        return substr($phone, 0, 3) . '****' . substr($phone, -3);
    }

    public static function maskNationalId(string $cccd): string
    {
        if (strlen($cccd) < 6) {
            return '********';
        }
        return str_repeat('*', strlen($cccd) - 4) . substr($cccd, -4);
    }

    public static function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return '***';
        }
        $name = $parts[0];
        $masked = substr($name, 0, min(2, strlen($name))) . '***';
        return $masked . '@' . $parts[1];
    }
}
