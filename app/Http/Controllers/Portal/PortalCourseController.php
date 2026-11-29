<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalCourseController extends Controller
{
    public function index(Request $request): View
    {
        // Get courses belonging only to the authenticated student.
        $student = $request->user()
            ->student()
            ->firstOrFail();

        $courses = $student->courses()
            ->with('department')
            ->orderBy('course_name')
            ->get();

        return view('portal.courses.index', compact('student', 'courses'));
    }
}
