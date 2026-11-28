@extends('layouts.app')

@section('title', 'Edit Enrollment')

@section('content')
<div class="mb-4">
    <h1 class="page-title">Edit Enrollment</h1>
    <p class="page-description">Update the student, course, semester or enrollment status.</p>
</div>

<div class="panel-card">
    @include('enrollments.partials.form', [
        'enrollment' => $enrollment,
        'students' => $students,
        'courses' => $courses,
        'action' => route('enrollments.update', $enrollment),
        'method' => 'PUT',
        'buttonText' => 'Save Changes'
    ])
</div>
@endsection
