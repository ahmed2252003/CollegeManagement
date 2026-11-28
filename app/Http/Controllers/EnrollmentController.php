<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['student.department', 'course.department']);

        if ($search = trim((string) $request->input('search'))) {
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

        $query->when($request->filled('semester'), fn (Builder $q) => $q->where('semester', $request->input('semester')))
            ->when($request->filled('academic_year'), fn (Builder $q) => $q->where('academic_year', $request->input('academic_year')))
            ->when($request->filled('status'), fn (Builder $q) => $q->where('status', $request->input('status')));

        $enrollments = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Enrollment::count(),
            'enrolled' => Enrollment::where('status', 'enrolled')->count(),
            'completed' => Enrollment::where('status', 'completed')->count(),
            'dropped' => Enrollment::where('status', 'dropped')->count(),
        ];

        return view('enrollments.index', compact('enrollments', 'stats'));
    }

    public function create()
    {
        $students = Student::orderBy('first_name')->orderBy('last_name')->get();
        $courses = Course::orderBy('course_name')->get();

        return view('enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules($request));

        Enrollment::create($validated);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment created successfully.');
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student.department', 'course.department']);

        return view('enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::orderBy('first_name')->orderBy('last_name')->get();
        $courses = Course::orderBy('course_name')->get();

        return view('enrollments.edit', compact('enrollment', 'students', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate($this->rules($request, $enrollment));

        $enrollment->update($validated);

        return redirect()->route('enrollments.show', $enrollment)
            ->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment deleted successfully.');
    }

    private function rules(Request $request, ?Enrollment $enrollment = null): array
    {
        $uniqueEnrollment = Rule::unique('enrollments')->where(
            fn ($query) => $query
                ->where('student_id', $request->input('student_id'))
                ->where('course_id', $request->input('course_id'))
                ->where('semester', $request->input('semester'))
                ->where('academic_year', $request->input('academic_year'))
        );

        if ($enrollment) {
            $uniqueEnrollment->ignore($enrollment);
        }

        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'semester' => ['required', 'string', 'max:30'],
            'status' => ['required', Rule::in(['enrolled', 'completed', 'dropped', 'pending'])],
            'enrolled_at' => ['nullable', 'date'],
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/', $uniqueEnrollment],
        ];
    }
}
