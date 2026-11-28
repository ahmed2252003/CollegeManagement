@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Edit Student</h1>
        <p class="page-description mb-0">Update {{ $student->first_name }} {{ $student->last_name }}'s information.</p>
    </div>

    <section class="panel-card">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')
            @include('students._form', ['buttonText' => 'Save Changes'])
        </form>
    </section>
@endsection
