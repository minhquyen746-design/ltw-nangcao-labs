<?php

namespace App\Repositories;

class ResultRepository extends BaseRepository
{
    protected string $table = 'enrollments';

    public function updateScoreAndRecalculate(int $enrollmentId, int $studentId, float $score): void
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("UPDATE enrollments SET score = :score, status = 'completed' WHERE id = :id");
            $stmt->execute(['score' => $score, 'id' => $enrollmentId]);

            $proc = $this->db->prepare("CALL sp_recalculate_student_gpa(:sid)");
            $proc->execute(['sid' => $studentId]);
            $proc->closeCursor();

            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
