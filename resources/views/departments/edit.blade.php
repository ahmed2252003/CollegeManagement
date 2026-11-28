@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
    <div class="mb-4">
        <a href="{{ route('departments.index') }}" class="text-decoration-none small">&larr; Back to departments</a>
        <h1 class="page-title mt-3">Edit Department</h1>
        <p class="page-description">Update {{ $department->name }}.</p>
    </div>

    <section class="panel-card" style="max-width: 760px;">
        <form action="{{ route('departments.update', $department) }}" method="POST">
            @csrf
            @method('PUT')
            @include('departments._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('departments.show', $department) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection
