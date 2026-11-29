<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    /** Display students with optional search and status filters. */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $query = Student::with('department');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('student_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($departmentQuery) use ($search) {
                        $departmentQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($status, ['active', 'inactive', 'graduated', 'suspended'], true)) {
            $query->where('status', $status);
        }

        $students = $query->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students', 'search', 'status'));
    }

    /** Show the student creation form. */
    public function create(): View
    {
        $student = new Student;
        $departments = Department::orderBy('name')->get();

        return view('students.create', compact('student', 'departments'));
    }

    /** Store a newly created student. */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $student = Student::create($validated);

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student created successfully.');
    }

    /** Display one student and their enrolled courses. */
    public function show(Student $student): View
    {
        $student->load(['department', 'courses', 'user']);

        return view('students.show', compact('student'));
    }

    /** Show the student editing form. */
    public function edit(Student $student): View
    {
        $departments = Department::orderBy('name')->get();

        return view('students.edit', compact('student', 'departments'));
    }

    /** Update an existing student. */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate($this->rules($student));

        DB::transaction(function () use ($student, $validated): void {
            $student->update($validated);

            if ($user = $student->user) {
                $user->update([
                    'name' => $validated['first_name'].' '.$validated['last_name'],
                    'email' => $validated['email'],
                ]);
            }
        });

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    /** Delete a student only when they have no enrollment records. */
    public function destroy(Student $student): RedirectResponse
    {
        if ($student->enrollments()->exists()) {
            return redirect()
                ->route('students.index')
                ->with('error', 'This student has course enrollments and cannot be deleted. Remove or reassign the enrollments first.');
        }

        DB::transaction(function () use ($student): void {
            $student->user()->delete();
            $student->delete();
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Student and any linked portal account deleted successfully.');
    }

    /** Validation rules shared by create and update. */
    private function rules(?Student $student = null): array
    {
        return [
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'student_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('students', 'student_number')->ignore($student?->id),
            ],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
                Rule::unique('users', 'email')->ignore($student?->user?->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive,graduated,suspended'],
        ];
    }
}
