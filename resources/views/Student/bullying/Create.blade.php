@extends('layouts.student')

@section('content')
<h4 class="fw-bold mb-2 text-danger"><i class="bi bi-shield-fill-exclamation me-2"></i>الإبلاغ عن تنمر</h4>
<div class="alert alert-info mb-4">
    <i class="bi bi-lock-fill me-1"></i> <strong>بلاغك سيكون سرياً ولن يُكشف اسمك</strong>. سيتابع المرشد الموضوع بشكل سري تام.
</div>

<div class="card p-4" style="max-width:550px">
    <form method="POST" action="{{ route('student.bullying.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">صف ما حدث بالتفصيل *</label>
            <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror"
                placeholder="اكتب ما تعرضت له أو شاهدته...">{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-danger w-100">
            <i class="bi bi-send me-1"></i> إرسال البلاغ بسرية
        </button>
    </form>
</div>
@endsection