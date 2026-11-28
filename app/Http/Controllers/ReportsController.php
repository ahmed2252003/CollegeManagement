<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportsController extends Controller
{
    private const ENROLLMENT_STATUSES = ['enrolled', 'completed', 'dropped', 'pending'];
    private const STUDENT_STATUSES = ['active', 'inactive', 'graduated', 'suspended'];

    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $filteredEnrollments = $this->filteredEnrollments($filters);

        $totals = [
            'students' => Student::count(),
            'courses' => Course::count(),
            'departments' => Department::count(),
            'enrollments' => (clone $filteredEnrollments)->count(),
            'unique_students' => (clone $filteredEnrollments)->distinct()->count('student_id'),
        ];

        $enrollmentStatusCounts = (clone $filteredEnrollments)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $courseCounts = (clone $filteredEnrollments)
            ->select('course_id', DB::raw('COUNT(*) as total'))
            ->groupBy('course_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $courseModels = Course::with('department')
            ->whereIn('id', $courseCounts->pluck('course_id'))
            ->get()
            ->keyBy('id');

        $topCourses = $courseCounts->map(function ($row) use ($courseModels) {
            return [
                'course' => $courseModels->get($row->course_id),
                'total' => (int) $row->total,
            ];
        })->filter(fn (array $row) => $row['course'] !== null)->values();

        $departmentCounts = Department::withCount('students')
            ->orderByDesc('students_count')
            ->orderBy('name')
            ->get();

        $maxDepartmentStudents = max(1, (int) $departmentCounts->max('students_count'));
        $maxCourseEnrollments = max(1, (int) $topCourses->max('total'));

        $studentStatusCounts = Student::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentEnrollments = (clone $filteredEnrollments)
            ->with(['student.department', 'course.department'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get(['id', 'name']);
        $courses = Course::orderBy('course_name')->get(['id', 'course_code', 'course_name']);
        $availableYears = Enrollment::query()
            ->whereNotNull('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');
        $availableSemesters = Enrollment::query()
            ->whereNotNull('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');

        return view('reports.index', compact(
            'filters',
            'totals',
            'enrollmentStatusCounts',
            'studentStatusCounts',
            'topCourses',
            'departmentCounts',
            'maxDepartmentStudents',
            'maxCourseEnrollments',
            'recentEnrollments',
            'departments',
            'courses',
            'availableYears',
            'availableSemesters'
        ));
    }

    public function exportEnrollments(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $query = $this->filteredEnrollments($filters)
            ->with(['student.department', 'course.department'])
            ->orderBy('id');

        $filename = 'college-enrollments-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for spreadsheet compatibility.

            fputcsv($handle, [
                'Student Number', 'Student First Name', 'Student Last Name',
                'Student Email', 'Student Department', 'Course Code',
                'Course Name', 'Course Department', 'Semester',
                'Academic Year', 'Enrollment Status', 'Enrolled At',
            ], ',', '"', '\\');

            $query->chunkById(500, function ($enrollments) use ($handle) {
                foreach ($enrollments as $enrollment) {
                    $student = $enrollment->student;
                    $course = $enrollment->course;

                    fputcsv($handle, [
                        $this->csvValue($student?->student_number),
                        $this->csvValue($student?->first_name),
                        $this->csvValue($student?->last_name),
                        $this->csvValue($student?->email),
                        $this->csvValue($student?->department?->name),
                        $this->csvValue($course?->course_code),
                        $this->csvValue($course?->course_name),
                        $this->csvValue($course?->department?->name),
                        $this->csvValue($enrollment->semester),
                        $this->csvValue($enrollment->academic_year),
                        $this->csvValue($enrollment->status),
                        $this->csvValue($enrollment->enrolled_at?->format('Y-m-d')),
                    ], ',', '"', '\\');
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportStudents(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $query = Student::query()->with('department');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                    ->orWhere('student_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if (!empty($filters['student_status'])) {
            $query->where('status', $filters['student_status']);
        }

        $query->orderBy('id');
        $filename = 'college-students-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Student Number', 'First Name', 'Last Name', 'Email',
                'Phone', 'Department', 'Status', 'Date of Birth', 'Registered At',
            ], ',', '"', '\\');

            $query->chunkById(500, function ($students) use ($handle) {
                foreach ($students as $student) {
                    fputcsv($handle, [
                        $this->csvValue($student->student_number),
                        $this->csvValue($student->first_name),
                        $this->csvValue($student->last_name),
                        $this->csvValue($student->email),
                        $this->csvValue($student->phone),
                        $this->csvValue($student->department?->name),
                        $this->csvValue($student->status),
                        $this->csvValue($student->date_of_birth?->format('Y-m-d')),
                        $this->csvValue($student->created_at?->format('Y-m-d')),
                    ], ',', '"', '\\');
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'semester' => ['nullable', 'string', 'max:30'],
            'academic_year' => ['nullable', 'regex:/^\d{4}-\d{4}$/'],
            'enrollment_status' => ['nullable', Rule::in(self::ENROLLMENT_STATUSES)],
            'student_status' => ['nullable', Rule::in(self::STUDENT_STATUSES)],
            'department_id' => ['nullable', 'integer', Rule::exists('departments', 'id')],
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }

    private function filteredEnrollments(array $filters): Builder
    {
        $query = Enrollment::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search) {
                $builder->whereHas('student', function (Builder $studentQuery) use ($search) {
                    $studentQuery->where(function (Builder $nameQuery) use ($search) {
                        $nameQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                            ->orWhere('student_number', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                })->orWhereHas('course', function (Builder $courseQuery) use ($search) {
                    $courseQuery->where('course_name', 'like', "%{$search}%")
                        ->orWhere('course_code', 'like', "%{$search}%");
                });
            });
        }

        if (!empty($filters['semester'])) {
            $query->where('semester', $filters['semester']);
        }

        if (!empty($filters['academic_year'])) {
            $query->where('academic_year', $filters['academic_year']);
        }

        if (!empty($filters['enrollment_status'])) {
            $query->where('status', $filters['enrollment_status']);
        }

        if (!empty($filters['student_status'])) {
            $query->whereHas('student', fn (Builder $studentQuery) =>
                $studentQuery->where('status', $filters['student_status'])
            );
        }

        if (!empty($filters['department_id'])) {
            $query->whereHas('student', fn (Builder $studentQuery) =>
                $studentQuery->where('department_id', $filters['department_id'])
            );
        }

        if (!empty($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('enrolled_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('enrolled_at', '<=', $filters['date_to']);
        }

        return $query;
    }

    private function csvValue(mixed $value): string
    {
        $text = (string) ($value ?? '');

        // Prevent spreadsheet formula execution for values originating in the database.
        if (preg_match('/^[\t\r ]*[=+\-@]/', $text) === 1) {
            return "'" . $text;
        }

        return $text;
    }
}
