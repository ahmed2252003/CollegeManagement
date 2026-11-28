@if ($departments->isEmpty())
    <div class="alert alert-warning">
        You need to create a department before adding a course.
        <a href="{{ route('departments.create') }}" class="alert-link">Create a department</a> first.
    </div>
@endif

<div class="mb-3">
    <label for="course_name" class="form-label">Course name <span class="text-danger">*</span></label>
    <input
        id="course_name"
        type="text"
        name="course_name"
        value="{{ old('course_name', $course->course_name ?? '') }}"
        class="form-control @error('course_name') is-invalid @enderror"
        maxlength="255"
        required
    >
    @error('course_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="course_code" class="form-label">Course code <span class="text-danger">*</span></label>
        <input
            id="course_code"
            type="text"
            name="course_code"
            value="{{ old('course_code', $course->course_code ?? '') }}"
            class="form-control @error('course_code') is-invalid @enderror"
            maxlength="30"
            required
        >
        @error('course_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="credits" class="form-label">Credits <span class="text-danger">*</span></label>
        <input
            id="credits"
            type="number"
            name="credits"
            value="{{ old('credits', $course->credits ?? 3) }}"
            class="form-control @error('credits') is-invalid @enderror"
            min="1"
            max="12"
            required
        >
        @error('credits') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
    <select
        id="department_id"
        name="department_id"
        class="form-select @error('department_id') is-invalid @enderror"
        required
        @disabled($departments->isEmpty())
    >
        <option value="">Choose a department</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected((string) old('department_id', $course->department_id ?? '') === (string) $department->id)>
                {{ $department->name }}
            </option>
        @endforeach
    </select>
    @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        maxlength="3000"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Briefly describe this course"
    >{{ old('description', $course->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
