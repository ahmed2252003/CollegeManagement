@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <div class="mb-4">
        <h1 class="page-title">Add Course</h1>
        <p class="page-description mb-0">Create a new academic course.</p>
    </div>

    <section class="panel-card">
        <form method="POST" action="{{ route('courses.store') }}">
            @csrf
            @include('courses._form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary" @disabled($departments->isEmpty())>Save Course</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection
