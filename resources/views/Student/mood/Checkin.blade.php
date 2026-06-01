@extends('layouts.student')

@section('content')
<h4 class="fw-bold mb-4 text-center">كيف حالك اليوم؟ 💭</h4>

<div class="card p-4" style="max-width:600px;margin:auto">
    <form method="POST" action="{{ route('student.mood.store') }}">
        @csrf

        <div class="row g-3 mb-4 text-center">
            @php
            $moods = [
                'happy'   => ['emoji' => '😊', 'label' => 'سعيد',   'color' => '#28a745'],
                'good'    => ['emoji' => '🙂', 'label' => 'جيد',    'color' => '#17a2b8'],
                'neutral' => ['emoji' => '😐', 'label' => 'محايد',  'color' => '#6c757d'],
                'sad'     => ['emoji' => '😢', 'label' => 'حزين',   'color' => '#0d6efd'],
                'anxious' => ['emoji' => '😰', 'label' => 'قلق',    'color' => '#fd7e14'],
                'angry'   => ['emoji' => '😠', 'label' => 'غاضب',   'color' => '#dc3545'],
            ];
            @endphp

            @foreach($moods as $key => $m)
            <div class="col-4">
                <input type="radio" name="mood" id="mood_{{ $key }}" value="{{ $key }}" class="d-none mood-radio" {{ old('mood') == $key ? 'checked' : '' }}>
                <label for="mood_{{ $key }}" class="mood-btn w-100 p-3 rounded-3 border-2 cursor-pointer"
                    style="cursor:pointer;transition:all .2s;border-color:#dee2e6!important">
                    <div style="font-size:2.5rem">{{ $m['emoji'] }}</div>
                    <div class="fw-semibold mt-1" style="color:{{ $m['color'] }}">{{ $m['label'] }}</div>
                </label>
            </div>
            @endforeach
        </div>

        @error('mood')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror

        <div class="mb-3">
            <label class="form-label">هل تريد إضافة شيء؟ (اختياري)</label>
            <textarea name="note" rows="3" class="form-control" placeholder="اكتب ما تشعر به...">{{ old('note') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fs-5">
            <i class="bi bi-check-circle me-1"></i> تسجيل المزاج
        </button>
    </form>
</div>

<style>
.mood-radio:checked + .mood-btn {
    border-color: #6a11cb !important;
    background: rgba(106,17,203,.08);
    transform: scale(1.05);
}
.mood-btn:hover { transform: scale(1.03); background: #f8f9fa; }
</style>
@endsection