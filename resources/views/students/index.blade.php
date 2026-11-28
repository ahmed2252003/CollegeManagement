@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="page-title">Students</h1>
            <p class="page-description mb-0">Manage student records and academic information.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Add Student
        </a>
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
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-end mb-4">
            <div class="col-md-6">
                <label for="search" class="form-label small fw-semibold">Search students</label>
                <input
                    type="search"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Name, student number, email, department..."
                >
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label small fw-semibold">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'graduated' => 'Graduated', 'suspended' => 'Suspended'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Search</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="panel-heading mb-0">Student directory</h2>
            <span class="text-muted small">{{ $students->total() }} student(s)</span>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="student-avatar">
                                        {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="student-name">{{ $student->first_name }} {{ $student->last_name }}</div>
                                        <div class="student-email">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $student->student_number }}</td>
                            <td>{{ $student->department?->name ?? 'Unassigned' }}</td>
                            <td>
                                <span class="status-badge {{ $student->status === 'active' ? 'status-active' : 'status-other' }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this student? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No students found. Try another search or add a student.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <span class="small text-muted">
                Showing {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} of {{ $students->total() }}
            </span>
            {{ $students->links('pagination::bootstrap-5') }}
        </div>
    </section>
@endsection
