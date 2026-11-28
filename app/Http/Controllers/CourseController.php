<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $departmentId = $request->query('department_id');

        $courses = Course::query()
            ->with('department')
            ->withCount('students')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $subQuery) use ($search) {
                    $subQuery->where('course_name', 'like', "%{$search}%")
                        ->orWhere('course_code', 'like', "%{$search}%")
                        ->orWhereHas('department', function (Builder $departmentQuery) use ($search) {
                            $departmentQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->when(is_numeric($departmentId) && (int) $departmentId > 0, function (Builder $query) use ($departmentId) {
                $query->where('department_id', (int) $departmentId);
            })
            ->orderBy('course_name')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::query()->orderBy('name')->get(['id', 'name']);

        return view('courses.index', compact('courses', 'departments', 'search', 'departmentId'));
    }

    public function create(): View
    {
        $departments = Department::query()->orderBy('name')->get(['id', 'name']);

        return view('courses.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'course_code' => ['required', 'string', 'max:30', 'unique:courses,course_code'],
            'course_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'credits' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        Course::create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        $course->load('department');
        $course->loadCount('students');
        $course->load([
            'enrollments' => fn ($query) => $query
                ->with('student')
                ->latest()
                ->limit(15),
        ]);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        $departments = Department::query()->orderBy('name')->get(['id', 'name']);

        return view('courses.edit', compact('course', 'departments'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'course_code' => [
                'required', 'string', 'max:30',
                Rule::unique('courses', 'course_code')->ignore($course->id),
            ],
            'course_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'credits' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->enrollments()->exists()) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'This course cannot be deleted while students are enrolled. Remove or reassign its enrollments first.');
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
