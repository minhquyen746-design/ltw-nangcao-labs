<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\StudentRepository;
use App\Services\AuditService;
use App\Services\DataAccessLogger;
use App\Services\DataMaskingService;
use App\Services\StudentService;

class StudentController extends Controller
{
    private StudentService $service;
    private StudentRepository $repo;

    public function __construct()
    {
        $this->service = new StudentService();
        $this->repo = new StudentRepository();
    }

    public function index(Request $request): void
    {
        $user = $_SESSION['user'];
        $students = $this->service->listForRole($user['role_name'], (int)$user['id']);
        $this->render('students/index', ['students' => $students]);
    }

    public function show(Request $request): void
    {
        $id = (int)$request->input('id', 0);
        $student = $this->repo->findById($id);
        if (!$student) {
            http_response_code(404);
            require dirname(__DIR__, 2) . '/views/errors/404.php';
            return;
        }
        $user = $_SESSION['user'];
        if ($user['role_name'] === 'Student' && (int)$student['user_id'] !== (int)$user['id']) {
            http_response_code(403);
            require dirname(__DIR__, 2) . '/views/errors/403.php';
            return;
        }
        if ($user['role_name'] === 'Lecturer') {
            $student['phone'] = DataMaskingService::maskPhone($student['phone']);
            $student['national_id'] = DataMaskingService::maskNationalId($student['national_id']);
            $student['email'] = DataMaskingService::maskEmail($student['email']);
        }
        (new DataAccessLogger())->logView((int)$user['id'], 'students', $id);
        $this->render('students/show', ['student' => $student]);
    }

    public function createForm(Request $request): void
    {
        $this->render('students/form', [
            'student' => null,
            'classes' => $this->repo->getClasses(),
        ]);
    }

    public function store(Request $request): void
    {
        $this->verifyCsrf();
        $res = $this->service->create($request->allPost());
        if (!$res['ok']) {
            $this->flash('error', implode(' ', $res['errors']));
            Response::redirect('/students/create');
        }
        (new AuditService())->record($_SESSION['user']['id'], 'CREATE_STUDENT', 'students', $res['id'], 'Created via UI');
        $this->flash('success', 'Them sinh vien thanh cong.');
        Response::redirect('/students');
    }

    public function editForm(Request $request): void
    {
        $id = (int)$request->input('id', 0);
        $student = $this->repo->findById($id);
        $this->render('students/form', [
            'student' => $student,
            'classes' => $this->repo->getClasses(),
        ]);
    }

    public function update(Request $request): void
    {
        $this->verifyCsrf();
        $id = (int)$request->input('id', 0);
        $res = $this->service->update($id, $request->allPost());
        if (!$res['ok']) {
            $this->flash('error', implode(' ', $res['errors']));
            Response::redirect('/students/edit?id=' . $id);
        }
        (new AuditService())->record($_SESSION['user']['id'], 'UPDATE_STUDENT', 'students', $id, 'Updated via UI');
        $this->flash('success', 'Cap nhat sinh vien thanh cong.');
        Response::redirect('/students');
    }

    public function delete(Request $request): void
    {
        $this->verifyCsrf();
        $id = (int)$request->input('id', 0);
        $this->repo->deleteById($id);
        (new AuditService())->record($_SESSION['user']['id'], 'DELETE_STUDENT', 'students', $id, 'Deleted via UI');
        $this->flash('success', 'Da xoa sinh vien.');
        Response::redirect('/students');
    }
}
