@extends('layouts.counselor')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('counselor.students.show', $student) }}" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-right"></i></a>
    <h4 class="fw-bold mb-0">{{ __('app.edit_student') }}</h4>
</div>

<div class="card p-4" >
    <form method="POST" action="{{ route('counselor.students.update', $student) }}" class="w-full">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">{{ __('app.name') }}</label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col">
                <label class="form-label">{{ __('app.grade') }}</label>
                <input type="text" name="grade" value="{{ old('grade', $student->grade) }}" class="form-control">
            </div>
            <div class="col">
                <label class="form-label">{{ __('app.class_name') }}</label>
                <input type="text" name="class_name" value="{{ old('class_name', $student->class_name) }}" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('app.gender') }}</label>
            <select name="gender" class="form-select">
                <option value="male" {{ $student->gender=='male' ? 'selected' : '' }}>{{ __('app.male') }}</option>
                <option value="female" {{ $student->gender=='female' ? 'selected' : '' }}>{{ __('app.female') }}</option>
            </select>
        </div>
        <div class="mb-3">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ $student->is_active ? 'checked' : '' }}>
                <label class="form-check-label" for="isActive">{{ __('app.is_active') }}</label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> {{ __('app.save_changes') }}</button>
    </form>
</div>
@endsection