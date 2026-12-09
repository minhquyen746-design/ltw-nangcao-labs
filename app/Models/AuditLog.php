<?php

namespace App\Models;

class AuditLog
{
    public function __construct(
        public ?int $id,
        public ?int $userId,
        public string $action,
        public ?string $targetTable,
        public ?int $targetId,
        public ?string $ipAddress,
        public ?string $details,
        public ?string $createdAt = null
    ) {}
}
