@extends('layouts.counselor')

@section('content')
    <h4 class="mb-4 fw-bold"> {{ __('app.dashboard') }}</h4>

    {{-- Stat cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <div class="text-muted small mb-1"> {{ __('app.total_students') }}</div>
                <div class="fs-2 fw-bold text-primary">{{ $totalStudents }}</div>
                <i class="bi bi-people-fill text-primary fs-4"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <div class="text-muted small mb-1" >  {{ __('app.open_cases') }}</div>
                <div class="fs-2 fw-bold text-danger">{{ $openCases }}</div>
                <i class="bi bi-folder2-open text-danger fs-4"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <div class="text-muted small mb-1"> {{ __('app.bullying_reports') }}</div>
                <div class="fs-2 fw-bold text-warning">{{ $pendingReports }}</div>
                <i class="bi bi-shield-exclamation text-warning fs-4"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center">
                <div class="text-muted small mb-1"> {{ __('app.active_students') }}</div>
                <div class="fs-2 fw-bold text-success">{{ $activeStudents }}</div>
                <i class="bi bi-person-check-fill text-success fs-4"></i>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-3 mb-4">
        <div class="col-md-7">
            <div class="card p-3">
                <h6 class="fw-semibold mb-3"> {{ __('app.mood_trend') }} </h6>
                <canvas id="moodTrendChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card p-3">
                <h6 class="fw-semibold mb-3"> {{ __('app.mood_distribution') }} </h6>
                <canvas id="moodDistChart" height="160"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent alerts --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card p-3">
                <h6 class="fw-semibold mb-3 text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> {{ __('app.recent_alerts') }}
                </h6>
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('app.student_name') }}</th>
                            <th>{{ __('app.insight') }}</th>
                            <th>{{ __('app.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentInsights as $insight)
                            <tr>
                                <td>{{ $insight->student->name }}</td>
                                <td class="text-truncate" style="max-width:200px">{{ $insight->insight }}</td>
                                <td class="text-muted small">{{ $insight->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted"> {{ __('app.no_insights') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h6 class="fw-semibold mb-3"><i class="bi bi-folder2-open me-1"></i> {{ __('app.recent_open_cases') }}</h6>
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('app.student_name') }}</th>
                            <th>{{ __('app.case_type') }}</th>
                            <th>{{ __('app.case_status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCases as $case)
                            <tr>
                                <td><a href="{{ route('counselor.cases.show', $case) }}">{{ $case->student->name }}</a></td>
                                <td>{{ $case->type_label }}</td>
                                <td><span class="badge bg-{{ $case->status_color }}">{{ $case->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted"> {{ __('app.no_cases') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const moodTrendData = @json(json_decode($moodTrend));
        const moodDistData = @json(json_decode($moodDistribution));

        new Chart(document.getElementById('moodTrendChart'), {
            type: 'line',
            data: {
                labels: moodTrendData.map(d => d.date),
                datasets: [{
                    label: '{{ __('app.number_mood_trend') }}',
                    data: moodTrendData.map(d => d.count),
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13,110,253,.1)',
                    tension: .4,
                    fill: true
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const moodColors = {
            happy: '#28a745',
            good: '#17a2b8',
            neutral: '#6c757d',
            sad: '#0d6efd',
            anxious: '#fd7e14',
            angry: '#dc3545'
        };
        const moodLabels = {
            happy: '{{ __('app.mood_happy') }}',
            good: '{{ __('app.mood_good') }}',
            neutral: '{{ __('app.mood_neutral') }}',
            sad: '{{ __('app.mood_sad') }}',
            anxious: '{{ __('app.mood_anxious') }}',
            angry: '{{ __('app.mood_angry') }}'
        };
        new Chart(document.getElementById('moodDistChart'), {
            type: 'doughnut',
            data: {
                labels: moodDistData.map(d => moodLabels[d.mood] ?? d.mood),
                datasets: [{
                    data: moodDistData.map(d => d.count),
                    backgroundColor: moodDistData.map(d => moodColors[d.mood] ?? '#aaa')
                }]
            }
        });
    </script>
@endpush
