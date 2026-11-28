@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Page heading -->
    <div>
        <h1 class="page-title">Dashboard Overview</h1>

        <p class="page-description">
            Welcome to your College Management System.
            Here's what's happening today.
        </p>
    </div>


    <!-- Statistics cards -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-blue">♟</div>
            </div>

            <div class="stat-label">Total Students</div>

            <div class="stat-value">
                {{ number_format($stats['students']) }}
            </div>

            <div class="stat-note">
                Registered student records
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-green">▤</div>
            </div>

            <div class="stat-label">Total Courses</div>

            <div class="stat-value">
                {{ number_format($stats['courses']) }}
            </div>

            <div class="stat-note">
                Available academic courses
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-purple">🏛</div>
            </div>

            <div class="stat-label">Departments</div>

            <div class="stat-value">
                {{ number_format($stats['departments']) }}
            </div>

            <div class="stat-note">
                Academic departments
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-orange">☷</div>
            </div>

            <div class="stat-label">Enrollments</div>

            <div class="stat-value">
                {{ number_format($stats['enrollments']) }}
            </div>

            <div class="stat-note">
                Course enrollment records
            </div>
        </div>

    </div>


    <!-- Dashboard lower section -->
    <div class="content-grid">

        <!-- Recent students -->
        <section class="panel-card">

            <h2 class="panel-heading">Recent Students</h2>

            <p class="panel-subtitle">
                The latest students registered in the system.
            </p>

            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Student ID</th>
                            <th>Department</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($recentStudents as $student)

                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <div class="student-avatar">
                                            {{ strtoupper(
                                                substr($student->first_name, 0, 1) .
                                                substr($student->last_name, 0, 1)
                                            ) }}
                                        </div>

                                        <div>
                                            <div class="student-name">
                                                {{ $student->first_name }}
                                                {{ $student->last_name }}
                                            </div>

                                            <div class="student-email">
                                                {{ $student->email }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    {{ $student->student_number }}
                                </td>

                                <td>
                                    {{ $student->department?->name ?? 'Unassigned' }}
                                </td>

                                <td>
                                    <span class="status-badge
                                        {{ $student->status === 'active'
                                            ? 'status-active'
                                            : 'status-other' }}">

                                        {{ ucfirst($student->status) }}

                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    No students found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>


        <!-- Departments overview -->
        <section class="panel-card">

            <h2 class="panel-heading">Departments</h2>

            <p class="panel-subtitle">
                Students grouped by academic department.
            </p>

            @forelse ($departments as $department)

                <div class="department-item">

                    <div class="department-info">

                        <span>
                            {{ $department->name }}
                        </span>

                        <span class="department-count">
                            {{ $department->students_count }}
                            students
                        </span>

                    </div>

                    <div class="progress">

                        <div
                            class="progress-bar"
                            role="progressbar"
                            style="width: {{ round(
                                ($department->students_count /
                                $maxDepartmentStudents) * 100
                            ) }}%"
                            aria-valuenow="{{ $department->students_count }}"
                            aria-valuemin="0"
                            aria-valuemax="{{ $maxDepartmentStudents }}">
                        </div>

                    </div>

                </div>

            @empty

                <p class="text-muted small">
                    No departments registered yet.
                </p>

            @endforelse


            <div class="notice">
                <strong>System information</strong>

                <br>

                All dashboard statistics are retrieved directly
                from your college_management database.

            </div>

        </section>

    </div>

@endsection
