@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
    <style>
        .report-stat-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:22px; }
        .report-stat { background:#fff; border:1px solid #edf0f5; border-radius:13px; padding:19px; }
        .report-stat-label { color:#8590a5; font-size:12px; }
        .report-stat-value { color:#26344a; font-size:27px; font-weight:700; margin-top:7px; }
        .report-stat-note { color:#9ba4b5; font-size:10px; margin-top:4px; }
        .report-two-column { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:18px; margin-bottom:20px; }
        .report-bar-row { margin-bottom:17px; }
        .report-bar-heading { display:flex; justify-content:space-between; gap:12px; font-size:12px; margin-bottom:7px; }
        .report-bar-track { height:9px; background:#eef1f7; border-radius:20px; overflow:hidden; }
        .report-bar-fill { height:100%; background:#4361ee; border-radius:20px; }
        .report-status-pill { display:inline-block; padding:5px 9px; border-radius:20px; font-size:10px; font-weight:700; text-transform:capitalize; background:#edf0f5; color:#64748b; white-space:nowrap; }
        .report-status-enrolled { background:#e2f6eb; color:#14804a; }
        .report-status-completed { background:#eaf0ff; color:#3455c7; }
        .report-status-dropped { background:#fff0f0; color:#bd4545; }
        .report-status-pending { background:#fff4df; color:#98620b; }
        .report-filter-label { font-size:11px; font-weight:700; color:#526078; margin-bottom:5px; }
        @media(max-width:1050px) { .report-stat-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:700px) { .report-two-column { grid-template-columns:1fr; } }
        @media(max-width:420px) { .report-stat-grid { grid-template-columns:1fr; } }
        @media print {
            .sidebar, .topbar, .report-actions, .report-filters, .pagination, .no-print { display:none !important; }
            .app-shell { display:block !important; }
            .main-panel { padding:0 !important; }
            body { background:#fff !important; }
            .panel-card, .report-stat { box-shadow:none !important; break-inside:avoid; }
            .report-stat-grid { grid-template-columns:repeat(4,1fr) !important; }
            a { text-decoration:none !important; color:inherit !important; }
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="page-title">Reports &amp; Analytics</h1>
            <p class="page-description mb-0">Review student, department, course and enrollment activity from your college database.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 report-actions">
            <a href="{{ route('reports.students.export', request()->only(['search', 'department_id', 'student_status'])) }}" class="btn btn-outline-success">Export students CSV</a>
            <a href="{{ route('reports.enrollments.export', request()->query()) }}" class="btn btn-outline-success">Export enrollments CSV</a>
            <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save PDF</button>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            Please review the report filters. {{ $errors->first() }}
        </div>
    @endif

    <section class="panel-card report-filters mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h2 class="panel-heading mb-1">Report filters</h2>
                <p class="panel-subtitle mb-0">Filters apply to enrollment reports and the enrollment CSV export.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">Reset filters</a>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label for="search" class="form-label report-filter-label">Search</label>
                <input type="search" id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-sm" placeholder="Student, number, email or course">
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <label for="academic_year" class="form-label report-filter-label">Academic year</label>
                <select id="academic_year" name="academic_year" class="form-select form-select-sm">
                    <option value="">All years</option>
                    @foreach ($availableYears as $year)
                        <option value="{{ $year }}" @selected(($filters['academic_year'] ?? '') === $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <label for="semester" class="form-label report-filter-label">Semester</label>
                <select id="semester" name="semester" class="form-select form-select-sm">
                    <option value="">All semesters</option>
                    @foreach ($availableSemesters as $semester)
                        <option value="{{ $semester }}" @selected(($filters['semester'] ?? '') === $semester)>{{ $semester }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <label for="enrollment_status" class="form-label report-filter-label">Enrollment status</label>
                <select id="enrollment_status" name="enrollment_status" class="form-select form-select-sm">
                    <option value="">All statuses</option>
                    @foreach (['enrolled' => 'Enrolled', 'completed' => 'Completed', 'dropped' => 'Dropped', 'pending' => 'Pending'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['enrollment_status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <label for="student_status" class="form-label report-filter-label">Student status</label>
                <select id="student_status" name="student_status" class="form-select form-select-sm">
                    <option value="">All student statuses</option>
                    @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'graduated' => 'Graduated', 'suspended' => 'Suspended'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['student_status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <label for="department_id" class="form-label report-filter-label">Student department</label>
                <select id="department_id" name="department_id" class="form-select form-select-sm">
                    <option value="">All departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) ($filters['department_id'] ?? '') === (string) $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <label for="course_id" class="form-label report-filter-label">Course</label>
                <select id="course_id" name="course_id" class="form-select form-select-sm">
                    <option value="">All courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) ($filters['course_id'] ?? '') === (string) $course->id)>{{ $course->course_code }} — {{ $course->course_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <label for="date_from" class="form-label report-filter-label">Enrolled from</label>
                <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <label for="date_to" class="form-label report-filter-label">Enrolled to</label>
                <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-sm">
            </div>
            <div class="col-lg-2 col-md-4 d-grid">
                <button type="submit" class="btn btn-primary btn-sm">Apply filters</button>
            </div>
        </form>
    </section>

    <div class="report-stat-grid">
        <div class="report-stat">
            <div class="report-stat-label">Total students</div>
            <div class="report-stat-value">{{ number_format($totals['students']) }}</div>
            <div class="report-stat-note">All student records</div>
        </div>
        <div class="report-stat">
            <div class="report-stat-label">Total courses</div>
            <div class="report-stat-value">{{ number_format($totals['courses']) }}</div>
            <div class="report-stat-note">All academic courses</div>
        </div>
        <div class="report-stat">
            <div class="report-stat-label">Departments</div>
            <div class="report-stat-value">{{ number_format($totals['departments']) }}</div>
            <div class="report-stat-note">Academic departments</div>
        </div>
        <div class="report-stat">
            <div class="report-stat-label">Matching enrollments</div>
            <div class="report-stat-value">{{ number_format($totals['enrollments']) }}</div>
            <div class="report-stat-note">Across {{ number_format($totals['unique_students']) }} matching student(s)</div>
        </div>
    </div>

    <div class="report-two-column">
        <section class="panel-card">
            <h2 class="panel-heading">Enrollments by status</h2>
            <p class="panel-subtitle">Status breakdown using the selected report filters.</p>
            @php
                $statusLabels = ['enrolled' => 'Enrolled', 'completed' => 'Completed', 'pending' => 'Pending', 'dropped' => 'Dropped'];
                $statusColors = ['enrolled' => '#16a36a', 'completed' => '#4361ee', 'pending' => '#e4a128', 'dropped' => '#d65b5b'];
                $maxStatusCount = max(1, (int) $enrollmentStatusCounts->max());
            @endphp
            @forelse ($statusLabels as $status => $label)
                @php $count = (int) ($enrollmentStatusCounts[$status] ?? 0); @endphp
                <div class="report-bar-row">
                    <div class="report-bar-heading">
                        <span>{{ $label }}</span>
                        <strong>{{ number_format($count) }}</strong>
                    </div>
                    <div class="report-bar-track">
                        <div class="report-bar-fill" style="width: {{ round(($count / $maxStatusCount) * 100) }}%; background: {{ $statusColors[$status] }};"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">No enrollment status data is available.</p>
            @endforelse
            <div class="small text-muted mt-2">Total matching enrollments: {{ number_format($totals['enrollments']) }}</div>
        </section>

        <section class="panel-card">
            <h2 class="panel-heading">Students by department</h2>
            <p class="panel-subtitle">All students grouped by their assigned department.</p>
            @forelse ($departmentCounts as $department)
                <div class="report-bar-row">
                    <div class="report-bar-heading">
                        <span>{{ $department->name }}</span>
                        <strong>{{ number_format($department->students_count) }}</strong>
                    </div>
                    <div class="report-bar-track">
                        <div class="report-bar-fill" style="width: {{ round(($department->students_count / $maxDepartmentStudents) * 100) }}%;"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">No departments have been added.</p>
            @endforelse
        </section>
    </div>

    <div class="report-two-column">
        <section class="panel-card">
            <h2 class="panel-heading">Most enrolled courses</h2>
            <p class="panel-subtitle">Courses ranked by matching enrollment records.</p>
            @forelse ($topCourses as $item)
                <div class="report-bar-row">
                    <div class="report-bar-heading">
                        <span>
                            <strong>{{ $item['course']->course_code }}</strong>
                            <span class="text-muted">{{ $item['course']->course_name }}</span>
                        </span>
                        <strong>{{ number_format($item['total']) }}</strong>
                    </div>
                    <div class="report-bar-track">
                        <div class="report-bar-fill" style="width: {{ round(($item['total'] / $maxCourseEnrollments) * 100) }}%;"></div>
                    </div>
                    <div class="text-muted" style="font-size:10px;">{{ $item['course']->department?->name ?? 'No department' }}</div>
                </div>
            @empty
                <p class="text-muted small mb-0">No courses match the selected enrollment filters.</p>
            @endforelse
        </section>

        <section class="panel-card">
            <h2 class="panel-heading">Student status summary</h2>
            <p class="panel-subtitle">Current student record statuses across the college.</p>
            @forelse ($studentStatusCounts as $status => $count)
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <span class="text-capitalize">{{ $status }}</span>
                    <strong>{{ number_format($count) }}</strong>
                </div>
            @empty
                <p class="text-muted small mb-0">No student records are available.</p>
            @endforelse
        </section>
    </div>

    <section class="panel-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="panel-heading mb-1">Enrollment details</h2>
                <p class="panel-subtitle mb-0">{{ $recentEnrollments->total() }} matching enrollment record(s).</p>
            </div>
            <a href="{{ route('reports.enrollments.export', request()->query()) }}" class="btn btn-sm btn-outline-success report-actions">Download CSV</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Department</th>
                        <th>Semester / Year</th>
                        <th>Status</th>
                        <th>Enrolled at</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentEnrollments as $enrollment)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $enrollment->student?->first_name }} {{ $enrollment->student?->last_name }}</div>
                                <div class="text-muted small">{{ $enrollment->student?->student_number }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $enrollment->course?->course_name }}</div>
                                <div class="text-muted small">{{ $enrollment->course?->course_code }}</div>
                            </td>
                            <td>{{ $enrollment->student?->department?->name ?? 'Unassigned' }}</td>
                            <td>
                                <div>{{ $enrollment->semester }}</div>
                                <div class="text-muted small">{{ $enrollment->academic_year }}</div>
                            </td>
                            <td>
                                <span class="report-status-pill report-status-{{ $enrollment->status }}">{{ $enrollment->status }}</span>
                            </td>
                            <td>{{ $enrollment->enrolled_at?->format('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">No enrollments match the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <span class="small text-muted">Showing {{ $recentEnrollments->firstItem() ?? 0 }}–{{ $recentEnrollments->lastItem() ?? 0 }} of {{ $recentEnrollments->total() }}</span>
            {{ $recentEnrollments->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection
