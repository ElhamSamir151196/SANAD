@extends('layouts.parent')

@section('content')
    <h4 class="fw-bold mb-4"> {{ $student->name }}</h4>

    <div class="card p-3 mb-4">
        <canvas id="moodChart" height="80"></canvas>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card p-3">
                <h6 class="fw-semibold mb-3">{{ __('app.mood_history') }}</h6>
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('app.date') }}</th>
                            <th>{{ __('app.mood') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($moodHistory as $c)
                            <tr>
                                <td>{{ $c->checked_at->format('d/m') }}</td>
                                <td><span class="badge text-white"
                                        style="background:{{ \App\Models\MoodCheckin::moodColors()[$c->mood] ?? '#aaa' }}">{{ \App\Models\MoodCheckin::moodLabels()[$c->mood] ?? $c->mood }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-muted text-center">{{ __('app.no_records') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 mb-3">
                <h6 class="fw-semibold mb-3">{{ __('app.cases') }}</h6>
                @forelse($cases as $case)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $case->type_label }}</span>
                        <span class="badge bg-{{ $case->status_color }}">{{ $case->status_label }}</span>
                    </div>
                @empty
                    <p class="text-muted">{{ __('app.no_cases') }}</p>
                @endforelse
            </div>
            <div class="card p-3">
                <h6 class="fw-semibold mb-3">{{ __('app.insights') }}</h6>
                @forelse($insights as $i)
                    <div class="alert alert-{{ $i->type == 'warning' ? 'danger' : 'info' }} py-2 small">
                        {{ $i->insight }}
                    </div>
                @empty
                    <p class="text-muted">{{ __('app.no_insights') }}</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@php
    $chartData = $moodHistory->map(function ($c) {
        return [
            'date' => $c->checked_at->format('d/m'),
            'mood' => $c->mood,
            'value' => \App\Models\MoodCheckin::moodValues()[$c->mood] ?? 3,
        ];
    });
@endphp


@push('scripts')
    <script>
        const data = @json($chartData);

        const mc = {
            happy: '#28a745',
            good: '#17a2b8',
            neutral: '#6c757d',
            sad: '#0d6efd',
            anxious: '#fd7e14',
            angry: '#dc3545'
        };
        new Chart(document.getElementById('moodChart'), {
            type: 'line',
            data: {
                labels: data.map(d => d.date),
                datasets: [{
                    label: '{{ __('app.mood') }}',
                    data: data.map(d => d.value),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.1)',
                    tension: .4,
                    fill: true,
                    pointBackgroundColor: data.map(d => mc[d.mood] ?? '#aaa')
                }]
            },
            options: {
                scales: {
                    y: {
                        min: 0,
                        max: 5
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endpush
