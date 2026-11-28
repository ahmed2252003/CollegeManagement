@extends('layouts.app')

@section('title', 'Department Details')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="{{ route('departments.index') }}" class="text-decoration-none small">&larr; Back to departments</a>
            <h1 class="page-title mt-2">{{ $department->name }}</h1>
            <p class="page-description mb-0">Department code: {{ $department->code }}</p>
        </div>
        <a href="{{ route('departments.edit', $department) }}" class="btn btn-primary">Edit Department</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="stat-card h-100">
                <div class="stat-label">Assigned students</div>
                <div class="stat-value">{{ $department->students_count }}</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="stat-card h-100">
                <div class="stat-label">Assigned courses</div>
                <div class="stat-value">{{ $department->courses_count }}</div>
            </div>
        </div>
    </div>

    <section class="panel-card mb-4">
        <h2 class="panel-heading">Department information</h2>
        <p class="text-muted mb-0">{{ $department->description ?: 'No description provided.' }}</p>
    </section>

    <div class="row g-3">
        <div class="col-lg-6">
            <section class="panel-card h-100">
                <h2 class="panel-heading">Students</h2>
                <p class="panel-subtitle">Showing up to 8 students in this department.</p>
                @forelse ($department->students as $student)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $student->first_name }} {{ $student->last_name }}</div>
                            <div class="small text-muted">{{ $student->student_number }}</div>
                        </div>
                        <span class="badge text-bg-light">{{ ucfirst($student->status) }}</span>
                    </div>
                @empty
                    <p class="text-muted small">No students assigned yet.</p>
                @endforelse
            </section>
        </div>

        <div class="col-lg-6">
            <section class="panel-card h-100">
                <h2 class="panel-heading">Courses</h2>
                <p class="panel-subtitle">Showing up to 8 courses in this department.</p>
                @forelse ($department->courses as $course)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $course->course_name }}</div>
                            <div class="small text-muted">{{ $course->course_code }}</div>
                        </div>
                        <span class="badge text-bg-light">{{ $course->credits }} credits</span>
                    </div>
                @empty
                    <p class="text-muted small">No courses assigned yet.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
