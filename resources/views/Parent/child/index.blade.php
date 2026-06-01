@extends('layouts.parent')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-person-lines-fill me-2"></i>{{ __('app.children_overview') }}
    </h4>
    <a href="{{ route('parent.dashboard') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back_to_dashboard') }}
    </a>
</div>

@if($childrenDetails->isEmpty())
    <div class="text-center text-muted py-5">
        <i class="bi bi-people fs-1 d-block mb-3"></i>
        {{ __('app.no_children') }}
    </div>
@else
<div class="row g-4">
    @foreach($childrenDetails as $child)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100 shadow-sm">

            {{-- Card Header --}}
            <div class="card-header bg-transparent d-flex align-items-center gap-3 py-3">
                @if($child['avatar'])
                    <img src="{{ asset('storage/' . $child['avatar']) }}"
                         class="rounded-circle" width="50" height="50"
                         style="object-fit:cover">
                @else
                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center
                                justify-content-center flex-shrink-0"
                         style="width:50px;height:50px">
                        <i class="bi bi-person-fill text-primary fs-4"></i>
                    </div>
                @endif
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $child['name'] }}</div>
                    <div class="text-muted small">{{ $child['grade'] }} — {{ $child['class_name'] }}</div>
                </div>
                <span class="badge bg-{{ $child['is_active'] ? 'success' : 'secondary' }}">
                    {{ $child['is_active'] ? __('app.active') : __('app.inactive') }}
                </span>
            </div>

            {{-- Stats --}}
            <div class="card-body">
                <div class="row text-center g-2 mb-3">
                    <div class="col-4">
                        <div class="small text-muted mb-1">{{ __('app.last_mood') }}</div>
                        <div class="fs-4">
                            @php
                                $moodIcons = [
                                    'happy'   => '😄',
                                    'good'    => '🙂',
                                    'neutral' => '😐',
                                    'sad'     => '😢',
                                    'anxious' => '😰',
                                    'angry'   => '😠',
                                ];
                            @endphp
                            {{ $moodIcons[$child['last_mood']] ?? '—' }}
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted mb-1">{{ __('app.open_cases') }}</div>
                        <div class="fw-bold fs-5 text-danger">{{ $child['open_cases'] }}</div>
                    </div>
                    <div class="col-4">
                        <div class="small text-muted mb-1">{{ __('app.alerts') }}</div>
                        <div class="fw-bold fs-5 text-warning">{{ $child['insights'] }}</div>
                    </div>
                </div>

                {{-- Mini Mood Chart --}}
                <div>
                    <div class="small text-muted mb-1">{{ __('app.mood_trend') }} ({{ __('app.last_7_days') }})</div>
                    <canvas id="moodChart_{{ $child['id'] }}" height="80"></canvas>
                </div>
            </div>

            {{-- Footer --}}
            <div class="card-footer bg-transparent">
                <a href="{{ route('parent.child.show', $child['id']) }}"
                   class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-eye me-1"></i>{{ __('app.view_details') }}
                </a>
            </div>

        </div>
    </div>
    @endforeach
</div>
@endif
@endsection

@push('scripts')
<script>
    const childrenData = @json($childrenDetails);

    childrenData.forEach(child => {
        const ctx = document.getElementById('moodChart_' + child.id);
        if (!ctx || !child.mood_trend.length) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: child.mood_trend.map(d => d.date),
                datasets: [{
                    data: child.mood_trend.map(d => d.count),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.1)',
                    tension: .4,
                    fill: true,
                    pointRadius: 3,
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });
    });
</script>
@endpush