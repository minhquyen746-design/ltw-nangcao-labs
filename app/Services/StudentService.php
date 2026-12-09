<?php

namespace App\Services;

use App\Models\Student;
use App\Repositories\StudentRepository;
use App\Validators\StudentValidator;

class StudentService
{
    private StudentRepository $repo;
    private StudentValidator $validator;

    public function __construct()
    {
        $this->repo = new StudentRepository();
        $this->validator = new StudentValidator();
    }

    public function listForRole(string $roleName, int $userId): array
    {
        if ($roleName === 'Student') {
            $own = $this->repo->findByUserId($userId);
            return $own ? [$own] : [];
        }
        $rows = $this->repo->getAllWithClass();
        if ($roleName === 'Lecturer') {
            foreach ($rows as &$r) {
                $r['phone'] = DataMaskingService::maskPhone($r['phone']);
                $r['national_id'] = DataMaskingService::maskNationalId($r['national_id']);
                $r['email'] = DataMaskingService::maskEmail($r['email']);
            }
        }
        return $rows;
    }

    public function create(array $input): array
    {
        $errors = $this->validator->validate($input);
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }
        $student = new Student(
            null,
            null,
            trim($input['student_code']),
            trim($input['full_name']),
            trim($input['email']),
            trim($input['phone']),
            trim($input['national_id']),
            (int)$input['class_id'],
            (float)($input['gpa'] ?? 0)
        );
        $id = $this->repo->create($student);
        return ['ok' => true, 'id' => $id];
    }

    public function update(int $id, array $input): array
    {
        $errors = $this->validator->validate($input);
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }
        $student = new Student(
            $id,
            null,
            trim($input['student_code']),
            trim($input['full_name']),
            trim($input['email']),
            trim($input['phone']),
            trim($input['national_id']),
            (int)$input['class_id'],
            (float)($input['gpa'] ?? 0)
        );
        $this->repo->update($id, $student);
        return ['ok' => true];
    }
}
