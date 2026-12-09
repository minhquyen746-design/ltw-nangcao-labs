<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Repositories\CourseRepository;
use App\Repositories\StudentRepository;

class DashboardController extends Controller
{
    public function index(Request $request): void
    {
        $studentCount = count((new StudentRepository())->findAll());
        $courseCount = count((new CourseRepository())->findAll());
        $this->render('dashboard/index', [
            'studentCount' => $studentCount,
            'courseCount' => $courseCount,
        ]);
    }
}
