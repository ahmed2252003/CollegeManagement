@extends('portal.layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container py-4">

    <h2 class="mb-4">My Profile</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel-card">
        <h5 class="mb-3">Personal Information</h5>

        <form method="POST" action="{{ route('portal.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">First Name</label>
                    <input
                        type="text"
                        name="first_name"
                        class="form-control"
                        value="{{ old('first_name', $student->first_name) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Name</label>
                    <input
                        type="text"
                        name="last_name"
                        class="form-control"
                        value="{{ old('last_name', $student->last_name) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        value="{{ $student->email }}"
                        disabled
                    >
                    <small class="text-muted">Contact the administrator to change your email.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $student->phone) }}"
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control"
                        value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea
                        name="address"
                        class="form-control"
                        rows="3"
                    >{{ old('address', $student->address) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>
        </form>
    </div>

    <div class="panel-card">
        <h5 class="mb-3">Change Password</h5>

        <form method="POST" action="{{ route('portal.profile.password') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn btn-warning">
                Change Password
            </button>
        </form>
    </div>

    <a href="{{ route('portal.dashboard') }}"
       class="btn btn-outline-secondary">
        Back to Dashboard
    </a>

</div>
@endsection
