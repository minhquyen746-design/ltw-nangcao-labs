<?php

namespace App\Services;

class BackupService
{
    public function createSqlBackup(): array
    {
        $cfg = require dirname(__DIR__, 2) . '/config/database.php';
        $backupDir = dirname(__DIR__, 2) . '/storage/backups';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0750, true);
        }
        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $dest = $backupDir . '/' . $filename;

        $cmd = sprintf(
            'mysqldump --single-transaction -h%s -P%s -u%s %s %s > %s 2>&1',
            escapeshellarg($cfg['host']),
            escapeshellarg($cfg['port']),
            escapeshellarg($cfg['username']),
            $cfg['password'] !== '' ? '-p' . escapeshellarg($cfg['password']) : '',
            escapeshellarg($cfg['database']),
            escapeshellarg($dest)
        );
        exec($cmd, $output, $code);
        return ['ok' => $code === 0, 'file' => $filename, 'output' => implode("
", $output)];
    }
}
