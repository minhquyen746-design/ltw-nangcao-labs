<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;

class AuditService
{
    private AuditLogRepository $repo;

    public function __construct()
    {
        $this->repo = new AuditLogRepository();
    }

    public function record(?int $userId, string $action, ?string $table = null, ?int $targetId = null, ?string $details = null): void
    {
        $this->repo->create([
            'user_id' => $userId,
            'action' => $action,
            'target_table' => $table,
            'target_id' => $targetId,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'details' => $details,
        ]);
    }
}
