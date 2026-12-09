<?php

namespace App\Models;

class Course
{
    public function __construct(
        public ?int $id,
        public string $courseCode,
        public string $title,
        public int $credits,
        public ?int $lecturerId,
        public int $maxStudents = 40
    ) {}
}
