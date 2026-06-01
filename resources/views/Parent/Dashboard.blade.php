@extends('layouts.parent')

@section('content')
    <h4 class="fw-bold mb-4">{{ __('app.dashboard') }}</h4>

    @if (!$child)
        <div class="alert alert-warning">{{ __('app.no_student_linked') }}</div>
    @else
        <div class="row g-3 mb-4">
            {{-- Child card --}}
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width:65px;height:65px;font-size:1.6rem">
                        {{ mb_substr($child->name, 0, 1) }}
                    </div>
                    <h5 class="fw-bold">{{ $child->name }}</h5>
                    <p class="text-muted mb-2">{{ $child->grade }} — {{ $child->class_name }}</p>
                    @if ($latestMood)
                        @php $emojis=['happy'=>'😊','good'=>'🙂','neutral'=>'😐','sad'=>'😢','anxious'=>'😰','angry'=>'😠']; @endphp
                        <p>{{ __('app.latest_mood') }}: <strong>{{ $emojis[$latestMood->mood] ?? '' }}
                                {{ \App\Models\MoodCheckin::moodLabels()[$latestMood->mood] ?? '' }}</strong></p>
                    @else
                        <p class="text-muted small"> {{ __('app.no_mood_yet') }}</p>
                    @endif
                    <a href="{{ route('parent.child.show', $child) }}"
                        class="btn btn-outline-primary btn-sm">{{ __('app.full_details') }}</a>
                </div>
            </div>

            {{-- Weekly chart --}}
            <div class="col-md-8">
                <div class="card p-3 h-100">
                    <h6 class="fw-semibold mb-2">{{ __('app.week_mood') }}</h6>
                    <canvas id="weekChart" height="100"></canvas>
                </div>
            </div>
        </div>

        {{-- Insights --}}
        @if ($insights->count())
            <div class="card p-3 mb-3">
                <h6 class="fw-semibold text-danger mb-3"><i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ __('app.attention_alerts') }}</h6>
                @foreach ($insights as $insight)
                    <div class="alert alert-danger py-2 small">{{ $insight->insight }} <span
                            class="text-muted float-end">{{ $insight->created_at->diffForHumans() }}</span></div>
                @endforeach
            </div>
        @endif

        {{-- Unread notifications --}}
        @if ($unreadNotifications->count())
            <div class="card p-3">
                <h6 class="fw-semibold mb-3">{{ __('app.latest_notifications') }}</h6>
                @foreach ($unreadNotifications as $n)
                    @php $data = $n->data; @endphp
                    <div class="d-flex gap-2 mb-2 pb-2 border-bottom">
                        <i class="bi bi-bell-fill text-primary mt-1"></i>
                        <div>
                            <div class="fw-semibold small">{{ $data['title'] ?? __('app.notification') }}</div>
                            <div class="text-muted small">{{ $data['body'] ?? '' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection

@push('scripts')
    @if ($child)
        <script>
            const weekData = @json(json_decode($moodWeek));
            const moodColors = {
                happy: '#28a745',
                good: '#17a2b8',
                neutral: '#6c757d',
                sad: '#0d6efd',
                anxious: '#fd7e14',
                angry: '#dc3545'
            };
            const moodVals = {
                happy: 5,
                good: 4,
                neutral: 3,
                sad: 2,
                anxious: 1,
                angry: 0
            };
            new Chart(document.getElementById('weekChart'), {
                type: 'line',
                data: {
                    labels: weekData.map(d => d.date),
                    datasets: [{
                        label: '{{ __('app.mood') }}',
                        data: weekData.map(d => moodVals[d.mood] ?? 3),
                        borderColor: '#0d4a8a',
                        backgroundColor: 'rgba(13,74,138,.1)',
                        tension: .4,
                        fill: true,
                        pointBackgroundColor: weekData.map(d => moodColors[d.mood] ?? '#aaa')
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
    @endif
@endpush
