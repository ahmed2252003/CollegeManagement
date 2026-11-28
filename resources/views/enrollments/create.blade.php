@extends('layouts.app')

@section('title', 'Create Enrollment')

@section('content')
<div class="mb-4">
    <h1 class="page-title">Create Enrollment</h1>
    <p class="page-description">Register a student in a course.</p>
</div>

@if ($students->isEmpty() || $courses->isEmpty())
    <div class="alert alert-warning">You need at least one student and one course before creating an enrollment.</div>
@endif

<div class="panel-card">
    @include('enrollments.partials.form', [
        'enrollment' => null,
        'students' => $students,
        'courses' => $courses,
        'action' => route('enrollments.store'),
        'method' => 'POST',
        'buttonText' => 'Create Enrollment'
    ])
</div>
@endsection
