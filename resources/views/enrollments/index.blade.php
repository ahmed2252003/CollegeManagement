@extends('layouts.app')

@section('title', 'Enrollments')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="page-title">Enrollment Management</h1>
        <p class="page-description mb-0">Manage student registrations in college courses.</p>
    </div>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ New Enrollment</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-3 mb-4">
    @foreach ([['Total', $stats['total'], 'primary'], ['Enrolled', $stats['enrolled'], 'success'], ['Completed', $stats['completed'], 'info'], ['Dropped', $stats['dropped'], 'warning']] as [$label, $value, $color])
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small">{{ $label }}</div>
                    <div class="fs-3 fw-bold text-{{ $color }}">{{ number_format($value) }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="panel-card">
    <form method="GET" action="{{ route('enrollments.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-12 col-lg-5">
            <label for="search" class="form-label small fw-semibold">Search</label>
            <input id="search" type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Student name, ID, email, course or code">
        </div>
        <div class="col-6 col-lg-2">
            <label for="semester" class="form-label small fw-semibold">Semester</label>
            <select id="semester" name="semester" class="form-select">
                <option value="">All semesters</option>
                @foreach (['Spring', 'Summer', 'Fall', 'Winter'] as $semester)
                    <option value="{{ $semester }}" @selected(request('semester') === $semester)>{{ $semester }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-2">
            <label for="academic_year" class="form-label small fw-semibold">Academic year</label>
            <input id="academic_year" name="academic_year" value="{{ request('academic_year') }}" class="form-control" placeholder="2026-2027">
        </div>
        <div class="col-6 col-lg-2">
            <label for="status" class="form-label small fw-semibold">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['enrolled' => 'Enrolled', 'completed' => 'Completed', 'dropped' => 'Dropped', 'pending' => 'Pending'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-lg-1 d-grid">
            <button class="btn btn-primary" type="submit">Apply</button>
        </div>
        <div class="col-12">
            <a href="{{ route('enrollments.index') }}" class="small text-decoration-none">Clear filters</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>Academic year</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</div>
                            <div class="text-secondary small">{{ $enrollment->student->student_number }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $enrollment->course->course_name }}</div>
                            <div class="text-secondary small">{{ $enrollment->course->course_code }}</div>
                        </td>
                        <td>{{ $enrollment->semester }}</td>
                        <td>{{ $enrollment->academic_year }}</td>
                        <td>
                            @php($statusClass = ['enrolled' => 'success', 'completed' => 'primary', 'dropped' => 'danger', 'pending' => 'warning'][$enrollment->status] ?? 'secondary')
                            <span class="badge text-bg-{{ $statusClass }}">{{ ucfirst($enrollment->status) }}</span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this enrollment? This will not delete the student or course.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">No enrollments found. Create an enrollment or change your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
        <small class="text-secondary">Showing {{ $enrollments->firstItem() ?? 0 }}–{{ $enrollments->lastItem() ?? 0 }} of {{ $enrollments->total() }} enrollments</small>
        {{ $enrollments->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
