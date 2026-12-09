<?php

namespace App\Models;

class Student
{
    public function __construct(
        public ?int $id,
        public ?int $userId,
        public string $studentCode,
        public string $fullName,
        public string $email,
        public string $phone,
        public string $nationalId,
        public int $classId,
        public float $gpa = 0.0,
        public ?string $className = null
    ) {}
}
