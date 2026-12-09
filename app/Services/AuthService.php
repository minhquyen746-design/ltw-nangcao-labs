<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    private UserRepository $users;
    private AuditService $audit;

    public function __construct()
    {
        $this->users = new UserRepository();
        $this->audit = new AuditService();
    }

    public function attemptLogin(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        if (!$user || !$user->isActive || !password_verify($password, $user->passwordHash)) {
            $this->audit->record($user?->id, 'LOGIN_FAILED', 'users', $user?->id, "Email: {$email}");
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user->id,
            'full_name' => $user->fullName,
            'email' => $user->email,
            'role_id' => $user->roleId,
            'role_name' => $user->roleName,
        ];
        $this->audit->record($user->id, 'LOGIN_SUCCESS', 'users', $user->id, 'Role: ' . $user->roleName);
        return true;
    }

    public function register(string $fullName, string $email, string $password): array
    {
        if ($this->users->findByEmail($email)) {
            return ['ok' => false, 'message' => 'Email da ton tai trong he thong.'];
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userId = $this->users->create($fullName, $email, $hash, 4);
        $this->audit->record($userId, 'REGISTER', 'users', $userId, "Email: {$email}");
        return ['ok' => true, 'user_id' => $userId];
    }

    public function logout(): void
    {
        $uid = $_SESSION['user']['id'] ?? null;
        if ($uid) {
            $this->audit->record($uid, 'LOGOUT', 'users', $uid, 'User logged out');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
