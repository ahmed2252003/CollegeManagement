@extends('layouts.app')

@section('title', 'Add Department')

@section('content')
    <div class="mb-4">
        <a href="{{ route('departments.index') }}" class="text-decoration-none small">&larr; Back to departments</a>
        <h1 class="page-title mt-3">Add Department</h1>
        <p class="page-description">Create a new academic department.</p>
    </div>

    <section class="panel-card" style="max-width: 760px;">
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            @include('departments._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save Department</button>
                <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection
