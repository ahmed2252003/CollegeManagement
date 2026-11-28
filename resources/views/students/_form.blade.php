<div class="row g-3">
    <div class="col-md-6">
        <label for="student_number" class="form-label">Student number <span class="text-danger">*</span></label>
        <input type="text" name="student_number" id="student_number" value="{{ old('student_number', $student->student_number) }}" class="form-control @error('student_number') is-invalid @enderror" maxlength="30" required>
        @error('student_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
        <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
            <option value="">Choose a department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $student->department_id) === (string) $department->id)>
                    {{ $department->name }} ({{ $department->code }})
                </option>
            @endforeach
        </select>
        @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($departments->isEmpty())
            <div class="form-text text-danger">Create a department before registering a student.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="first_name" class="form-label">First name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $student->first_name) }}" class="form-control @error('first_name') is-invalid @enderror" maxlength="255" required>
        @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="last_name" class="form-label">Last name <span class="text-danger">*</span></label>
        <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $student->last_name) }}" class="form-control @error('last_name') is-invalid @enderror" maxlength="255" required>
        @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
        <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" class="form-control @error('email') is-invalid @enderror" maxlength="255" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $student->phone) }}" class="form-control @error('phone') is-invalid @enderror" maxlength="30">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="date_of_birth" class="form-label">Date of birth</label>
        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" class="form-control @error('date_of_birth') is-invalid @enderror" max="{{ now()->subDay()->format('Y-m-d') }}">
        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'graduated' => 'Graduated', 'suspended' => 'Suspended'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $student->status ?: 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" maxlength="2000">{{ old('address', $student->address) }}</textarea>
        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-primary" @disabled($departments->isEmpty())>{{ $buttonText }}</button>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
