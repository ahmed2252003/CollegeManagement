
@extends('portal.layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h2>My Courses</h2>
        <p class="text-muted">
            Welcome, {{ $student->first_name }} {{ $student->last_name }}.
            Here are your enrolled courses.
        </p>
    </div>

    @if ($courses->isEmpty())
        <div class="alert alert-info">
            You are not enrolled in any courses yet.
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Credits</th>
                                <th>Semester</th>
                                <th>Academic Year</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $course)
                                <tr>
                                    <td>{{ $course->course_code }}</td>
                                    <td>{{ $course->course_name }}</td>
                                    <td>{{ $course->credits }}</td>
                                    <td>{{ $course->pivot->semester }}</td>
                                    <td>{{ $course->pivot->academic_year }}</td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ ucfirst($course->pivot->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <a href="{{ route('portal.dashboard') }}"
       class="btn btn-outline-secondary mt-3">
        Back to Dashboard
    </a>
</div>
@endsection
