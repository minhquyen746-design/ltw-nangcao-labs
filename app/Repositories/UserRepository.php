<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?User
    {
        $sql = "SELECT u.*, r.name AS role_name
                FROM users u
                JOIN roles r ON u.role_id = r.id
                WHERE u.email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new User(
            (int)$row['id'],
            $row['full_name'],
            $row['email'],
            $row['password_hash'],
            (int)$row['role_id'],
            $row['role_name'],
            (bool)$row['is_active']
        );
    }

    public function create(string $fullName, string $email, string $passwordHash, int $roleId = 4): int
    {
        $sql = "INSERT INTO users (full_name, email, password_hash, role_id) VALUES (:full_name, :email, :password_hash, :role_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role_id' => $roleId,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function getLecturers(): array
    {
        $stmt = $this->db->query("SELECT u.id, u.full_name FROM users u JOIN roles r ON u.role_id = r.id WHERE r.name = 'Lecturer'");
        return $stmt->fetchAll();
    }
}
