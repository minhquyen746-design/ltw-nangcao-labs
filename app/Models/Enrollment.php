<?php

namespace App\Models;

class Enrollment
{
    public function __construct(
        public ?int $id,
        public int $studentId,
        public int $courseId,
        public ?float $score = null,
        public string $status = 'enrolled'
    ) {}
}
