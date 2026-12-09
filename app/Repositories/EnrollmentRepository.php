<?php

namespace App\Repositories;

class EnrollmentRepository extends BaseRepository
{
    protected string $table = 'enrollments';

    public function getAllDetailed(): array
    {
        $sql = "SELECT e.*, s.student_code, s.full_name AS student_name, c.course_code, c.title AS course_title
                FROM enrollments e
                JOIN students s ON e.student_id = s.id
                JOIN courses c ON e.course_id = c.id
                ORDER BY e.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getByStudentId(int $studentId): array
    {
        $sql = "SELECT e.*, s.student_code, s.full_name AS student_name, c.course_code, c.title AS course_title
                FROM enrollments e
                JOIN students s ON e.student_id = s.id
                JOIN courses c ON e.course_id = c.id
                WHERE e.student_id = :sid
                ORDER BY e.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['sid' => $studentId]);
        return $stmt->fetchAll();
    }

    public function enrollWithTransaction(int $studentId, int $courseId): bool
    {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("INSERT INTO enrollments (student_id, course_id, status) VALUES (:sid, :cid, 'enrolled')");
            $stmt->execute(['sid' => $studentId, 'cid' => $courseId]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
}
