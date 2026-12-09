<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

class AuthController extends Controller
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function showLogin(Request $request): void
    {
        if (!empty($_SESSION['user'])) {
            Response::redirect('/dashboard');
        }
        $this->render('auth/login');
    }

    public function login(Request $request): void
    {
        $this->verifyCsrf();
        $email = trim((string)$request->input('email', ''));
        $password = (string)$request->input('password', '');

        if ($this->auth->attemptLogin($email, $password)) {
            Response::redirect('/dashboard');
        }
        $this->flash('error', 'Email hoac mat khau khong dung.');
        Response::redirect('/login');
    }

    public function showRegister(Request $request): void
    {
        $this->render('auth/register');
    }

    public function register(Request $request): void
    {
        $this->verifyCsrf();
        $fullName = trim((string)$request->input('full_name', ''));
        $email = trim((string)$request->input('email', ''));
        $password = (string)$request->input('password', '');

        if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $this->flash('error', 'Vui long nhap ho ten, email hop le va mat khau >= 6 ky tu.');
            Response::redirect('/register');
        }
        $res = $this->auth->register($fullName, $email, $password);
        if (!$res['ok']) {
            $this->flash('error', $res['message']);
            Response::redirect('/register');
        }
        $this->flash('success', 'Dang ky thanh cong! Vui long dang nhap.');
        Response::redirect('/login');
    }

    public function logout(Request $request): void
    {
        $this->verifyCsrf();
        $this->auth->logout();
        Response::redirect('/login');
    }
}
