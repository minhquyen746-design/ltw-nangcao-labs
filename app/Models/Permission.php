<?php

namespace App\Models;

class Permission
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description = null
    ) {}
}
