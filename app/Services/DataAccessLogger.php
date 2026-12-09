<?php

namespace App\Services;

class DataAccessLogger
{
    private AuditService $audit;

    public function __construct()
    {
        $this->audit = new AuditService();
    }

    public function logView(int $viewerId, string $entity, int $entityId): void
    {
        $this->audit->record($viewerId, 'VIEW_SENSITIVE_DATA', $entity, $entityId, 'Accessed personal record');
    }
}
