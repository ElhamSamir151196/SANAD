@extends('layouts.counselor')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('counselor.cases.index') }}" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-right"></i></a>
    <h4 class="fw-bold mb-0"> {{ __('app.case_details') }} </h4>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card p-4">
            <h6 class="fw-semibold mb-3 border-bottom pb-2">{{ __('app.case_info') }} </h6>
            <p><strong>{{ __('app.student_name') }}:</strong> {{ $case->student->name }}</p>
            <p><strong>{{ __('app.type') }}:</strong> {{ $case->type_label }}</p>
            <p><strong>{{ __('app.description') }}:</strong> {{ $case->description }}</p>
            <p><strong>{{ __('app.created_at') }}:</strong> {{ $case->created_at->format('Y-m-d') }}</p>
            <hr>
            <form method="POST" action="{{ route('counselor.cases.update', $case) }}">
                @csrf @method('PUT')
                <label class="form-label fw-semibold">{{ __('app.case_update') }} </label>
                <div class="input-group">
                    <select name="status" class="form-select">
                        @foreach(\App\Models\WellbeingCase::statuses() as $key => $label)
                            <option value="{{ $key }}" {{ $case->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">{{ __('app.update') }}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card p-4 mb-3">
            <h6 class="fw-semibold mb-3"> {{ __('app.case_notes') }} </h6>
            @forelse($case->notes as $note)
                <div class="bg-light rounded p-3 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong class="small">{{ $note->counselor->name }}</strong>
                        <span class="text-muted small">{{ $note->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0 mt-1">{{ $note->note }}</p>
                </div>
            @empty
                <p class="text-muted">{{ __('app.no_notes_yet') }}</p>
            @endforelse
        </div>

        <div class="card p-4">
            <h6 class="fw-semibold mb-3"> {{ __('app.add_note') }} </h6>
            <form method="POST" action="{{ route('counselor.cases.notes.store', $case) }}">
                @csrf
                <textarea name="note" rows="3" class="form-control mb-2 @error('note') is-invalid @enderror" placeholder="  {{ __('app.write_notes_here') }}...">{{ old('note') }}</textarea>
                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <button class="btn btn-success btn-sm"><i class="bi bi-plus-circle me-1"></i> {{ __('app.add') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection