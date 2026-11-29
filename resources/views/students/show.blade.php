@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="page-title">Student Details</h1>
            <p class="page-description mb-0">Student profile and enrolled courses.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Back</a>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit Student</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <section class="panel-card mb-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="student-avatar" style="width: 54px; height: 54px; font-size: 17px;">
                {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
            </div>
            <div>
                <h2 class="panel-heading mb-1">{{ $student->first_name }} {{ $student->last_name }}</h2>
                <div class="text-muted small">{{ $student->student_number }}</div>
            </div>
            <span class="status-badge ms-auto {{ $student->status === 'active' ? 'status-active' : 'status-other' }}">
                {{ ucfirst($student->status) }}
            </span>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="text-muted small">Email</div>
                <div class="fw-semibold">{{ $student->email }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Phone</div>
                <div class="fw-semibold">{{ $student->phone ?: 'Not provided' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Department</div>
                <div class="fw-semibold">{{ $student->department?->name ?? 'Unassigned' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Date of birth</div>
                <div class="fw-semibold">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Address</div>
                <div class="fw-semibold">{{ $student->address ?: 'Not provided' }}</div>
            </div>
        </div>
    </section>

    <section class="panel-card">
        <h2 class="panel-heading">Enrolled courses</h2>
        <p class="panel-subtitle">Courses currently linked to this student.</p>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Course code</th>
                        <th>Course name</th>
                        <th>Semester</th>
                        <th>Academic year</th>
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
                            <td colspan="5" class="text-center py-4 text-muted">This student is not enrolled in any courses yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

        {{-- Student Portal Account --}}
    <section class="panel-card mt-4">
        <h2 class="panel-heading">Student Portal Account</h2>
        <p class="panel-subtitle">
            Manage this student's access to the student portal.
        </p>

        @if ($student->user)
            <div class="alert alert-success">
                <strong>Portal account already exists.</strong>
            </div>

            <div class="mb-2">
                <strong>Account name:</strong>
                {{ $student->user->name }}
            </div>

            <div>
                <strong>Login email:</strong>
                {{ $student->user->email }}
            </div>
        @else
            @if ($errors->has('account'))
                <div class="alert alert-danger">
                    {{ $errors->first('account') }}
                </div>
            @endif

            @if ($errors->has('email'))
                <div class="alert alert-danger">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <p class="text-muted small">
                This student does not have a portal account yet.
            </p>

            <form
                action="{{ route('students.account.store', $student) }}"
                method="POST"
            >
                @csrf

                <div class="mb-3">
                    <label class="form-label">Student Email</label>
                    <input
                        type="email"
                        class="form-control"
                        value="{{ $student->email }}"
                        readonly
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >

                    @error('password')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        minlength="8"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Create Student Account
                </button>
            </form>
        @endif
    </section>
@endsection
