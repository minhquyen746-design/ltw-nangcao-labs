<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Controllers\AuditController;
use App\Controllers\AuthController;
use App\Controllers\CourseController;
use App\Controllers\DashboardController;
use App\Controllers\EnrollmentController;
use App\Controllers\HealthController;
use App\Controllers\StudentController;
use App\Core\ConfigManager;
use App\Core\ErrorHandler;
use App\Core\Request;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Middleware\SecurityMiddleware;

ConfigManager::loadEnv(dirname(__DIR__) . '/.env');
ErrorHandler::register(filter_var(ConfigManager::get('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN));

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

SecurityMiddleware::applyHeaders();

$router = new Router();
$auth = new AuthMiddleware();
$adminManager = new RoleMiddleware(['Admin', 'Manager']);
$adminOnly = new RoleMiddleware(['Admin']);
$staff = new RoleMiddleware(['Admin', 'Manager', 'Lecturer']);

$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout'], [$auth]);

$router->get('/dashboard', [DashboardController::class, 'index'], [$auth]);

$router->get('/students', [StudentController::class, 'index'], [$auth]);
$router->get('/students/show', [StudentController::class, 'show'], [$auth]);
$router->get('/students/create', [StudentController::class, 'createForm'], [$auth, $adminManager]);
$router->post('/students/store', [StudentController::class, 'store'], [$auth, $adminManager]);
$router->get('/students/edit', [StudentController::class, 'editForm'], [$auth, $adminManager]);
$router->post('/students/update', [StudentController::class, 'update'], [$auth, $adminManager]);
$router->post('/students/delete', [StudentController::class, 'delete'], [$auth, $adminManager]);

$router->get('/courses', [CourseController::class, 'index'], [$auth]);
$router->get('/courses/create', [CourseController::class, 'createForm'], [$auth, $adminManager]);
$router->post('/courses/store', [CourseController::class, 'store'], [$auth, $adminManager]);

$router->get('/enrollments', [EnrollmentController::class, 'index'], [$auth]);
$router->post('/enrollments/store', [EnrollmentController::class, 'store'], [$auth]);
$router->post('/enrollments/grade', [EnrollmentController::class, 'grade'], [$auth, $staff]);

$router->get('/audit', [AuditController::class, 'index'], [$auth, $adminManager]);
$router->post('/audit/backup', [AuditController::class, 'backup'], [$auth, $adminOnly]);

$router->get('/health', [HealthController::class, 'index']);

$router->dispatch(new Request());
