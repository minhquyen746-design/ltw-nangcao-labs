<?php

namespace App\Repositories;

use App\Models\Student;

class StudentRepository extends BaseRepository
{
    protected string $table = 'students';

    public function getAllWithClass(): array
    {
        $sql = "SELECT s.*, c.name AS class_name, d.name AS department_name
                FROM students s
                JOIN classes c ON s.class_id = c.id
                JOIN departments d ON c.department_id = d.id
                ORDER BY s.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findByUserId(int $userId): ?array
    {
        $sql = "SELECT s.*, c.name AS class_name FROM students s JOIN classes c ON s.class_id = c.id WHERE s.user_id = :uid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getClasses(): array
    {
        return $this->db->query("SELECT id, code, name FROM classes ORDER BY code")->fetchAll();
    }

    public function create(Student $student): int
    {
        $sql = "INSERT INTO students (user_id, student_code, full_name, email, phone, national_id, class_id, gpa)
                VALUES (:user_id, :student_code, :full_name, :email, :phone, :national_id, :class_id, :gpa)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $student->userId,
            'student_code' => $student->studentCode,
            'full_name' => $student->fullName,
            'email' => $student->email,
            'phone' => $student->phone,
            'national_id' => $student->nationalId,
            'class_id' => $student->classId,
            'gpa' => $student->gpa,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, Student $student): bool
    {
        $sql = "UPDATE students
                SET student_code = :student_code, full_name = :full_name, email = :email,
                    phone = :phone, national_id = :national_id, class_id = :class_id, gpa = :gpa
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'student_code' => $student->studentCode,
            'full_name' => $student->fullName,
            'email' => $student->email,
            'phone' => $student->phone,
            'national_id' => $student->nationalId,
            'class_id' => $student->classId,
            'gpa' => $student->gpa,
        ]);
    }
}
