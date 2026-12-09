<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ResultRepository;
use App\Repositories\StudentRepository;
use App\Services\AuditService;

class EnrollmentController extends Controller
{
    private EnrollmentRepository $repo;

    public function __construct()
    {
        $this->repo = new EnrollmentRepository();
    }

    public function index(Request $request): void
    {
        $user = $_SESSION['user'];
        if ($user['role_name'] === 'Student') {
            $student = (new StudentRepository())->findByUserId((int)$user['id']);
            $enrollments = $student ? $this->repo->getByStudentId((int)$student['id']) : [];
        } else {
            $enrollments = $this->repo->getAllDetailed();
        }
        $courses = (new CourseRepository())->findAll();
        $students = (new StudentRepository())->findAll();

        $this->render('enrollments/index', [
            'enrollments' => $enrollments,
            'courses' => $courses,
            'students' => $students,
        ]);
    }

    public function store(Request $request): void
    {
        $this->verifyCsrf();
        $user = $_SESSION['user'];
        $courseId = (int)$request->input('course_id', 0);

        if ($user['role_name'] === 'Student') {
            $student = (new StudentRepository())->findByUserId((int)$user['id']);
            if (!$student) {
                $this->flash('error', 'Tai khoan chua lien ket ho so sinh vien.');
                Response::redirect('/enrollments');
            }
            $studentId = (int)$student['id'];
        } else {
            $studentId = (int)$request->input('student_id', 0);
        }

        if ($this->repo->enrollWithTransaction($studentId, $courseId)) {
            (new AuditService())->record((int)$user['id'], 'ENROLL_COURSE', 'enrollments', null, "student={$studentId}, course={$courseId}");
            $this->flash('success', 'Dang ky khoa hoc thanh cong.');
        } else {
            $this->flash('error', 'Sinh vien da dang ky khoa hoc nay hoac du lieu khong hop le.');
        }
        Response::redirect('/enrollments');
    }

    public function grade(Request $request): void
    {
        $this->verifyCsrf();
        $enrollmentId = (int)$request->input('enrollment_id', 0);
        $studentId = (int)$request->input('student_id', 0);
        $score = (float)$request->input('score', 0);
        if ($score < 0 || $score > 10) {
            $this->flash('error', 'Diem phai nam trong khoang 0 - 10.');
            Response::redirect('/enrollments');
        }
        (new ResultRepository())->updateScoreAndRecalculate($enrollmentId, $studentId, $score);
        (new AuditService())->record($_SESSION['user']['id'], 'GRADE_STUDENT', 'enrollments', $enrollmentId, "score={$score}");
        $this->flash('success', 'Da cap nhat diem va tinh lai GPA bang Stored Procedure.');
        Response::redirect('/enrollments');
    }
}
