{{-- resources/views/student/dashboard.blade.php --}}
@extends('layouts.student')

@section('content')
<h4 class="fw-bold mb-4">{{ __('app.welcome') }} {{ $student->name }} 👋</h4>

<div class="row g-3 mb-4">
    {{-- Today's mood --}}
    <div class="col-md-5">
        <div class="card p-4 text-center h-100">
            <h6 class="fw-semibold mb-3">{{ __('app.today_mood') }}</h6>
            @if($todayCheckin)
                <div class="fs-1 mb-2">
                    @php $emojis = ['happy'=>'😊','good'=>'🙂','neutral'=>'😐','sad'=>'😢','anxious'=>'😰','angry'=>'😠']; @endphp
                    {{ $emojis[$todayCheckin->mood] ?? '❓' }}
                </div>
                <span class="badge rounded-pill fs-6" style="background:{{ \App\Models\MoodCheckin::moodColors()[$todayCheckin->mood] }}">
                    {{ \App\Models\MoodCheckin::moodLabels()[$todayCheckin->mood] }}
                </span>
            @else
                <p class="text-muted mb-3">{{ __('app.no_mood_yet') }}</p>
                <a href="{{ route('student.mood.checkin') }}" class="btn btn-primary">
                    <i class="bi bi-emoji-smile me-1"></i> {{ __('app.record_mood') }}
                </a>
            @endif
        </div>
    </div>

    {{-- Quote --}}
    <div class="col-md-7">
        <div class="card p-4 h-100 d-flex align-items-center justify-content-center text-center" style="background:linear-gradient(135deg,#667eea,#764ba2);color:#fff">
            <i class="bi bi-quote fs-2 mb-2 opacity-75"></i>
            <p class="fs-5 mb-0">{{ $quote }}</p>
        </div>
    </div>
</div>

{{-- Weekly mood chart --}}
<div class="card p-3">
    <h6 class="fw-semibold mb-3">{{ __('app.weekly_mood') }}</h6>
    <canvas id="weekChart" height="80"></canvas>
</div>
@endsection

@push('scripts')
<script>
const weekData = @json(json_decode($moodWeek));
const moodColors = { happy:'#28a745',good:'#17a2b8',neutral:'#6c757d',sad:'#0d6efd',anxious:'#fd7e14',angry:'#dc3545' };
new Chart(document.getElementById('weekChart'), {
    type: 'line',
    data: {
        labels: weekData.map(d => d.date),
        datasets: [{
            label: '{{ __('app.mood') }}',
            data: weekData.map(d => d.value),
            borderColor: '#6a11cb',
            backgroundColor: 'rgba(106,17,203,.1)',
            tension: .4, fill: true, pointBackgroundColor: weekData.map(d => moodColors[d.mood] ?? '#aaa')
        }]
    },
    options: { scales: { y: { min:0, max:5, ticks: { stepSize:1 } } }, plugins: { legend: { display:false } } }
});
</script>
@endpush