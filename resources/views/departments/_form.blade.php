<div class="mb-3">
    <label for="name" class="form-label">Department name <span class="text-danger">*</span></label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', isset($department) ? $department->name : '') }}"
        class="form-control @error('name') is-invalid @enderror"
        maxlength="255"
        required
        autofocus
    >
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="code" class="form-label">Department code <span class="text-danger">*</span></label>
    <input
        type="text"
        id="code"
        name="code"
        value="{{ old('code', isset($department) ? $department->code : '') }}"
        class="form-control @error('code') is-invalid @enderror"
        maxlength="20"
        placeholder="e.g. CS"
        required
    >
    <div class="form-text">Use a short, unique code such as CS, IT, or BUS.</div>
    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        maxlength="2000"
        class="form-control @error('description') is-invalid @enderror"
        placeholder="Briefly describe this department..."
    >{{ old('description', isset($department) ? $department->description : '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
