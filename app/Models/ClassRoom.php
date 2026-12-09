<?php

namespace App\Models;

class ClassRoom
{
    public function __construct(
        public int $id,
        public string $code,
        public string $name,
        public int $departmentId
    ) {}
}
