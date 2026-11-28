@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="page-title">Course Details</h1>
            <p class="page-description mb-0">View course information and enrolled students.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Back to Courses</a>
        </div>
    </div>

    <section class="panel-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <span class="badge text-bg-light border mb-2">{{ $course->course_code }}</span>
                <h2 class="panel-heading mb-2">{{ $course->course_name }}</h2>
                <p class="text-muted mb-0">{{ $course->description ?: 'No description provided.' }}</p>
            </div>
            <div class="text-md-end">
                <div class="text-muted small">Credit hours</div>
                <div class="fs-3 fw-bold">{{ $course->credits }}</div>
            </div>
        </div>

        <hr>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="text-muted small">Department</div>
                <div class="fw-semibold">{{ $course->department?->name ?? 'Unassigned' }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Enrolled students</div>
                <div class="fw-semibold">{{ $course->students_count }}</div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Created</div>
                <div class="fw-semibold">{{ $course->created_at?->format('d M Y') }}</div>
            </div>
        </div>
    </section>

    <section class="panel-card">
        <h2 class="panel-heading mb-1">Recent Enrollments</h2>
        <p class="panel-subtitle">Up to 15 enrollment records for this course.</p>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student number</th>
                        <th>Semester</th>
                        <th>Academic year</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($course->enrollments as $enrollment)
                        <tr>
                            <td>
                                {{ $enrollment->student
                                    ? $enrollment->student->first_name . ' ' . $enrollment->student->last_name
                                    : 'Student record unavailable' }}
                            </td>
                            <td>{{ $enrollment->student?->student_number ?? '—' }}</td>
                            <td>{{ $enrollment->semester }}</td>
                            <td>{{ $enrollment->academic_year }}</td>
                            <td><span class="badge text-bg-light border">{{ ucfirst($enrollment->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No students are enrolled in this course yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
