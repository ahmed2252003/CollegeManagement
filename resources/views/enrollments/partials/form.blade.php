<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label for="student_id" class="form-label">Student <span class="text-danger">*</span></label>
            <select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                <option value="">Select a student</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected((string) old('student_id', $enrollment->student_id ?? '') === (string) $student->id)>
                        {{ $student->student_number }} — {{ $student->first_name }} {{ $student->last_name }}
                    </option>
                @endforeach
            </select>
            @error('student_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
            <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                <option value="">Select a course</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected((string) old('course_id', $enrollment->course_id ?? '') === (string) $course->id)>
                        {{ $course->course_code }} — {{ $course->course_name }}
                    </option>
                @endforeach
            </select>
            @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
            <select id="semester" name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                <option value="">Select semester</option>
                @foreach (['Spring', 'Summer', 'Fall', 'Winter'] as $semester)
                    <option value="{{ $semester }}" @selected(old('semester', $enrollment->semester ?? 'Fall') === $semester)>{{ $semester }}</option>
                @endforeach
            </select>
            @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="academic_year" class="form-label">Academic Year <span class="text-danger">*</span></label>
            <input id="academic_year" name="academic_year" value="{{ old('academic_year', $enrollment->academic_year ?? '2026-2027') }}" class="form-control @error('academic_year') is-invalid @enderror" placeholder="2026-2027" pattern="[0-9]{4}-[0-9]{4}" maxlength="9" required>
            <div class="form-text">Use the format YYYY-YYYY, for example 2026-2027.</div>
            @error('academic_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                @foreach (['enrolled' => 'Enrolled', 'completed' => 'Completed', 'dropped' => 'Dropped', 'pending' => 'Pending'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $enrollment->status ?? 'enrolled') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="enrolled_at" class="form-label">Enrollment Date</label>
            <input type="date" id="enrolled_at" name="enrolled_at" value="{{ old('enrolled_at', ($enrollment->enrolled_at ?? null)?->format('Y-m-d')) }}" class="form-control @error('enrolled_at') is-invalid @enderror">
            @error('enrolled_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-primary" @disabled($students->isEmpty() || $courses->isEmpty())>{{ $buttonText }}</button>
        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
