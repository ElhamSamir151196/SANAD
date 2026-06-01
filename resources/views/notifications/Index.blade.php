@extends($layout)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bell-fill me-2"></i>{{ __('app.notifications') }}</h4>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-check-all me-1"></i>{{ __('app.mark_all_read') }}</button>
    </form>
</div>

<div class="card p-3">
    @forelse($notifications as $n)
        @php $data = $n->data; $unread = is_null($n->read_at); @endphp
        <div class="d-flex gap-3 p-3 mb-1 rounded {{ $unread ? 'bg-light border-start border-4 border-primary' : '' }}">
            <div class="pt-1">
                @php $icon = match($data['type'] ?? '') {
                    'new_case' => 'bi-folder-fill text-warning',
                    'bullying_report' => 'bi-shield-exclamation text-danger',
                    'negative_mood' => 'bi-emoji-frown-fill text-info',
                    default => 'bi-bell-fill text-primary'
                }; @endphp
                <i class="bi {{ $icon }} fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold">{{ $data['title'] ?? __('app.notification') }}</div>
                <div class="text-muted small">{{ $data['body'] ?? '' }}</div>
            </div>
            <div class="text-muted small text-nowrap">{{ $n->created_at->diffForHumans() }}</div>
        </div>
    @empty
        <p class="text-center text-muted py-4">{{ __('app.empty') }}</p>
    @endforelse
    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
@endsection