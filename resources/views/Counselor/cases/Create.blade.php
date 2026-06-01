@extends('layouts.counselor')

@section('content')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('counselor.cases.index') }}" class="btn btn-sm btn-outline-secondary me-3"><i
                class="bi bi-arrow-right"></i></a>
        <h4 class="fw-bold mb-0"> {{ __('app.create_case') }} </h4>
    </div>

    <div class="card p-4" style="max-width:600px">
        <form method="POST" action="{{ route('counselor.cases.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label"> {{ __('app.student') }} *</label>
                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror">
                    <option value="">-- {{ __('app.select_student') }}--</option>
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}"
                            {{ old('student_id', $selectedStudent) == $s->id ? 'selected' : '' }}>{{ $s->name }}
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label"> {{ __('app.case_type') }} *</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror">
                    <option value="">-- {{ __('app.select_type') }}--</option>
                    @foreach (\App\Models\WellbeingCase::types() as $key => $label)
                        <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label"> {{ __('app.description') }} *</label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-folder-plus me-1"></i> {{ __('app.create_case') }}</button>
        </form>
    </div>
@endsection
