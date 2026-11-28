@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="page-title">Departments</h1>
            <p class="page-description mb-0">Manage academic departments and their assigned students and courses.</p>
        </div>
        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            + Add Department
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
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="panel-heading mb-1">All Departments</h2>
                <p class="panel-subtitle mb-0">{{ $departments->total() }} department(s) found</p>
            </div>

            <form method="GET" action="{{ route('departments.index') }}" class="d-flex gap-2">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control form-control-sm"
                    placeholder="Search name or code"
                    aria-label="Search departments"
                >
                <button class="btn btn-outline-primary btn-sm" type="submit">Search</button>
                @if ($search !== '')
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>Code</th>
                        <th>Students</th>
                        <th>Courses</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($departments as $department)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $department->name }}</div>
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($department->description ?? 'No description provided', 65) }}</div>
                            </td>
                            <td><span class="badge text-bg-light border">{{ $department->code }}</span></td>
                            <td>{{ $department->students_count }}</td>
                            <td>{{ $department->courses_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this department? Departments with students or courses cannot be deleted.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">No departments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $departments->links() }}
        </div>
    </section>
@endsection
