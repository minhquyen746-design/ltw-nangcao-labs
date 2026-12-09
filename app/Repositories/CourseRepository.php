<?php

namespace App\Repositories;

use App\Models\Course;

class CourseRepository extends BaseRepository
{
    protected string $table = 'courses';

    public function getAllWithLecturer(): array
    {
        $sql = "SELECT c.*, u.full_name AS lecturer_name
                FROM courses c
                LEFT JOIN users u ON c.lecturer_id = u.id
                ORDER BY c.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function create(Course $course): int
    {
        $sql = "INSERT INTO courses (course_code, title, credits, lecturer_id, max_students)
                VALUES (:course_code, :title, :credits, :lecturer_id, :max_students)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'course_code' => $course->courseCode,
            'title' => $course->title,
            'credits' => $course->credits,
            'lecturer_id' => $course->lecturerId,
            'max_students' => $course->maxStudents,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
