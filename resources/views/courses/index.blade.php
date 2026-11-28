@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="page-title">Courses</h1>
            <p class="page-description mb-0">Manage academic courses, credits and department assignments.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="panel-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="panel-heading mb-1">All Courses</h2>
                <p class="panel-subtitle mb-0">{{ $courses->total() }} course(s) found</p>
            </div>

            <form method="GET" action="{{ route('courses.index') }}" class="d-flex flex-wrap gap-2">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Search name, code or department"
                    aria-label="Search courses"
                >
                <select name="department_id" class="form-select form-select-sm" aria-label="Filter by department">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary btn-sm" type="submit">Apply</button>
                @if ($search !== '' || filled($departmentId))
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th>Credits</th>
                        <th>Students</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $course->course_name }}</div>
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($course->description ?? 'No description provided', 65) }}</div>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $course->course_code }}</span></td>
                            <td>{{ $course->department?->name ?? 'Unassigned' }}</td>
                            <td>{{ $course->credits }}</td>
                            <td>{{ $course->students_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this course? Courses with existing enrollments cannot be deleted.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $courses->links() }}
        </div>
    </section>
@endsection
