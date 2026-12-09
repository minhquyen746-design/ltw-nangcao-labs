<?php

namespace App\Models;

class User
{
    public function __construct(
        public int $id,
        public string $fullName,
        public string $email,
        public string $passwordHash,
        public int $roleId,
        public string $roleName = 'Student',
        public bool $isActive = true
    ) {}
}
