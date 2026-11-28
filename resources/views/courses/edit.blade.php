@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Edit Course</h1>
        <p class="page-description mb-0">Update {{ $course->course_name }}.</p>
    </div>

    <section class="panel-card">
        <form method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            @include('courses._form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection
