<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard statistics
        $stats = [
            'students' => Student::count(),
            'courses' => Course::count(),
            'departments' => Department::count(),
            'enrollments' => Enrollment::count(),
        ];

        // Latest registered students
        $recentStudents = Student::with('department')
            ->latest()
            ->take(6)
            ->get();

        // Departments and their student counts
        $departments = Department::withCount('students')
            ->orderBy('name')
            ->get();

        // Avoid division by zero in the progress bars
        $maxDepartmentStudents = max(
            (int) $departments->max('students_count'),
            1
        );

        return view('dashboard', compact(
            'stats',
            'recentStudents',
            'departments',
            'maxDepartmentStudents'
        ));
    }
}
