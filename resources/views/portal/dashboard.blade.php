@extends('portal.layouts.app')

@section('title', 'Student Dashboard')

@section('content')

    <div class="mb-4">
        <h1 class="page-title">Welcome, {{ $student->first_name }}!</h1>

        <p class="text-muted">
            Welcome to your student portal. Here you can view your academic information.
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="text-muted small">Student Number</div>

                <div class="stat-value fs-4">
                    {{ $student->student_number }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="text-muted small">My Courses</div>

                <div class="stat-value">
                    {{ $student->courses->count() }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="text-muted small">Department</div>

                <div class="fw-bold fs-5 mt-2">
                    {{ $student->department?->name ?? 'Not assigned' }}
                </div>
            </div>
        </div>

    </div>

    <section class="panel-card">

        <h2 class="h5 fw-bold mb-3">My Academic Information</h2>

        <div class="row g-3">

            <div class="col-md-6">
                <div class="text-muted small">Full Name</div>
                <div class="fw-semibold">
                    {{ $student->first_name }} {{ $student->last_name }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Email Address</div>
                <div class="fw-semibold">
                    {{ $student->email }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Phone</div>
                <div class="fw-semibold">
                    {{ $student->phone ?: 'Not provided' }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-muted small">Student Status</div>
                <span class="badge bg-success">
                    {{ ucfirst($student->status) }}
                </span>
            </div>

        </div>

    </section>

    <section class="panel-card">

        <h2 class="h5 fw-bold mb-3">My Courses</h2>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Course Code</th>
                        <th>Course Name</th>
                        <th>Semester</th>
                        <th>Academic Year</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($student->courses as $course)

                        <tr>
                            <td>{{ $course->course_code }}</td>
                            <td>{{ $course->course_name }}</td>
                            <td>{{ $course->pivot->semester }}</td>
                            <td>{{ $course->pivot->academic_year }}</td>
                            <td>{{ ucfirst($course->pivot->status) }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                You are not enrolled in any courses yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </section>

@endsection