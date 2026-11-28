@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Add Student</h1>
        <p class="page-description mb-0">Register a new student in the college system.</p>
    </div>

    <section class="panel-card">
        @if ($departments->isEmpty())
            <div class="alert alert-warning">There are no departments yet. Create a department before adding a student.</div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            @include('students._form', ['buttonText' => 'Create Student'])
        </form>
    </section>
@endsection
