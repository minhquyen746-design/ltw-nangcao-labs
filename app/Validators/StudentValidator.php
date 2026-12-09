<?php

namespace App\Validators;

class StudentValidator implements ValidatorInterface
{
    public function validate(array $data): array
    {
        $errors = [];
        if (empty(trim($data['student_code'] ?? ''))) {
            $errors['student_code'] = 'Ma sinh vien khong duoc de trong.';
        }
        if (empty(trim($data['full_name'] ?? ''))) {
            $errors['full_name'] = 'Ho ten khong duoc de trong.';
        }
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email khong hop le.';
        }
        if (!preg_match('/^0[0-9]{9}$/', $data['phone'] ?? '')) {
            $errors['phone'] = 'So dien thoai phai gom 10 chu so bat dau bang 0.';
        }
        if (!preg_match('/^[0-9]{9,12}$/', $data['national_id'] ?? '')) {
            $errors['national_id'] = 'CCCD phai gom 9-12 chu so.';
        }
        $gpa = (float)($data['gpa'] ?? 0);
        if ($gpa < 0 || $gpa > 4.0) {
            $errors['gpa'] = 'GPA phai nam trong khoang 0.0 - 4.0.';
        }
        return $errors;
    }
}
