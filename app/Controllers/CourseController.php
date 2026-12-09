<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\Course;
use App\Repositories\CourseRepository;
use App\Repositories\UserRepository;
use App\Services\AuditService;

class CourseController extends Controller
{
    private CourseRepository $repo;

    public function __construct()
    {
        $this->repo = new CourseRepository();
    }

    public function index(Request $request): void
    {
        $this->render('courses/index', ['courses' => $this->repo->getAllWithLecturer()]);
    }

    public function createForm(Request $request): void
    {
        $lecturers = (new UserRepository())->getLecturers();
        $this->render('courses/form', ['lecturers' => $lecturers]);
    }

    public function store(Request $request): void
    {
        $this->verifyCsrf();
        $code = trim((string)$request->input('course_code', ''));
        $title = trim((string)$request->input('title', ''));
        $credits = (int)$request->input('credits', 3);
        $lecturerId = $request->input('lecturer_id') ? (int)$request->input('lecturer_id') : null;
        $maxStudents = (int)$request->input('max_students', 40);

        if ($code === '' || $title === '') {
            $this->flash('error', 'Ma khoa hoc va ten khoa hoc khong duoc de trong.');
            Response::redirect('/courses/create');
        }
        $id = $this->repo->create(new Course(null, $code, $title, $credits, $lecturerId, $maxStudents));
        (new AuditService())->record($_SESSION['user']['id'], 'CREATE_COURSE', 'courses', $id, $code);
        $this->flash('success', 'Tao khoa hoc thanh cong.');
        Response::redirect('/courses');
    }
}
