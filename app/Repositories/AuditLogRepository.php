<?php

namespace App\Repositories;

class AuditLogRepository extends BaseRepository
{
    protected string $table = 'audit_logs';

    public function create(array $data): void
    {
        $sql = "INSERT INTO audit_logs (user_id, action, target_table, target_id, ip_address, details)
                VALUES (:user_id, :action, :target_table, :target_id, :ip_address, :details)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $data['user_id'] ?? null,
            'action' => $data['action'],
            'target_table' => $data['target_table'] ?? null,
            'target_id' => $data['target_id'] ?? null,
            'ip_address' => $data['ip_address'] ?? null,
            'details' => $data['details'] ?? null,
        ]);
    }

    public function getRecent(int $limit = 100): array
    {
        $sql = "SELECT a.*, u.email AS user_email
                FROM audit_logs a
                LEFT JOIN users u ON a.user_id = u.id
                ORDER BY a.id DESC LIMIT :lim";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
