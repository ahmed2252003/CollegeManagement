@extends('layouts.app')

@section('title', 'Enrollment Details')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="page-title">Enrollment Details</h1>
        <p class="page-description mb-0">View the student registration information.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-primary">Edit Enrollment</a>
        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="panel-card">
    <div class="row g-4">
        <div class="col-12 col-md-6">
            <div class="text-secondary small mb-1">Student</div>
            <div class="fs-5 fw-semibold">{{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</div>
            <div class="text-secondary small">{{ $enrollment->student->student_number }}</div>
            <div class="mt-2">{{ $enrollment->student->email }}</div>
            <div class="text-secondary small">{{ $enrollment->student->department?->name ?? 'No department assigned' }}</div>
        </div>
        <div class="col-12 col-md-6">
            <div class="text-secondary small mb-1">Course</div>
            <div class="fs-5 fw-semibold">{{ $enrollment->course->course_name }}</div>
            <div class="text-secondary small">{{ $enrollment->course->course_code }}</div>
            <div class="mt-2">{{ $enrollment->course->credits }} credits</div>
            <div class="text-secondary small">{{ $enrollment->course->department?->name ?? 'No department assigned' }}</div>
        </div>
        <div class="col-12"><hr></div>
        <div class="col-6 col-lg-3">
            <div class="text-secondary small">Semester</div>
            <div class="fw-semibold">{{ $enrollment->semester }}</div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="text-secondary small">Academic Year</div>
            <div class="fw-semibold">{{ $enrollment->academic_year }}</div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="text-secondary small">Status</div>
            <div><span class="badge text-bg-{{ ['enrolled' => 'success', 'completed' => 'primary', 'dropped' => 'danger', 'pending' => 'warning'][$enrollment->status] ?? 'secondary' }}">{{ ucfirst($enrollment->status) }}</span></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="text-secondary small">Enrollment Date</div>
            <div class="fw-semibold">{{ $enrollment->enrolled_at?->format('d M Y') ?? 'Not specified' }}</div>
        </div>
    </div>
</div>
@endsection
