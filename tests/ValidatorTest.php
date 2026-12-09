<?php

namespace Tests;

use App\Validators\StudentValidator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    public function testValidStudentPasses(): void
    {
        $validator = new StudentValidator();
        $errors = $validator->validate([
            'student_code' => 'SV001',
            'full_name' => 'Lam Minh Quyen',
            'email' => 'quyen@ltw.edu.vn',
            'phone' => '0912345678',
            'national_id' => '094204001234',
            'gpa' => 3.5,
        ]);
        $this->assertEmpty($errors);
    }

    public function testInvalidEmailFails(): void
    {
        $validator = new StudentValidator();
        $errors = $validator->validate([
            'student_code' => 'SV001',
            'full_name' => 'Lam Minh Quyen',
            'email' => 'bad-email',
            'phone' => '0912345678',
            'national_id' => '094204001234',
            'gpa' => 3.5,
        ]);
        $this->assertArrayHasKey('email', $errors);
    }
}
