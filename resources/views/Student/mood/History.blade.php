@extends('layouts.student')

@section('content')
<h4 class="fw-bold mb-4">سجل مزاجي 📊</h4>

<div class="card p-3 mb-4">
    <canvas id="historyChart" height="80"></canvas>
</div>

<div class="card p-3">
    <table class="table table-hover align-middle">
        <thead class="table-light"><tr><th>التاريخ</th><th>المزاج</th><th>ملاحظة</th></tr></thead>
        <tbody>
        @forelse($checkins as $c)
            <tr>
                <td>{{ $c->checked_at->format('Y-m-d') }}</td>
                <td>
                    <span class="badge rounded-pill text-white" style="background:{{ \App\Models\MoodCheckin::moodColors()[$c->mood] ?? '#aaa' }}">
                        {{ \App\Models\MoodCheckin::moodLabels()[$c->mood] ?? $c->mood }}
                    </span>
                </td>
                <td class="text-muted small">{{ $c->note ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted py-4">لا توجد سجلات بعد</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
const data = @json(json_decode($chartData));
const moodColors = { happy:'#28a745',good:'#17a2b8',neutral:'#6c757d',sad:'#0d6efd',anxious:'#fd7e14',angry:'#dc3545' };
new Chart(document.getElementById('historyChart'), {
    type: 'line',
    data: {
        labels: data.map(d => d.date),
        datasets: [{
            label: 'المزاج',
            data: data.map(d => d.value),
            borderColor: '#2575fc',
            backgroundColor: 'rgba(37,117,252,.1)',
            tension: .4, fill: true,
            pointBackgroundColor: data.map(d => moodColors[d.mood] ?? '#aaa'),
            pointRadius: 5
        }]
    },
    options: {
        scales: { y: { min:0, max:5, ticks: { callback: v => ['غاضب','قلق','حزين','محايد','جيد','سعيد'][v] ?? v } } },
        plugins: { legend: { display:false } }
    }
});
</script>
@endpush