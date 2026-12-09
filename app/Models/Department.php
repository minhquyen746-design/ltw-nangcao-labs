<?php

namespace App\Models;

class Department
{
    public function __construct(
        public int $id,
        public string $code,
        public string $name
    ) {}
}
