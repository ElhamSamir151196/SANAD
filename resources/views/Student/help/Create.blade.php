@extends('layouts.student')

@section('content')
<h4 class="fw-bold mb-2"><i class="bi bi-chat-heart-fill me-2 text-primary"></i>طلب مساعدة</h4>
<p class="text-muted mb-4">رسالتك ستصل إلى مرشدك مباشرة. لا تتردد في التحدث.</p>

<div class="card p-4" style="max-width:550px">
    <form method="POST" action="{{ route('student.help.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">اكتب ما تريد إخبار مرشدك *</label>
            <textarea name="note" rows="5" class="form-control @error('note') is-invalid @enderror"
                placeholder="شاركني ما يشغل بالك...">{{ old('note') }}</textarea>
            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-send me-1"></i> إرسال للمرشد
        </button>
    </form>
</div>
@endsection