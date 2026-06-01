@extends('layouts.counselor')

@section('content')
    <h4 class="fw-bold mb-4">{{ __('app.bullying_reports') }}</h4>

    <div class="card p-3">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('app.reporter') }}</th>
                    <th>{{ __('app.reported_student') }}</th>
                    <th>{{ __('app.short_description') }}</th>
                    <th>{{ __('app.status') }}</th>
                    <th>{{ __('app.date') }}</th>
                    <th>{{ __('app.update') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>{{ $report->reporter->name }}</td>
                        <td>{{ $report->reportedStudent->name }}</td>
                        <td class="text-truncate" style="max-width:200px">{{ $report->description }}</td>
                        <td><span class="badge bg-{{ $report->status_color }}">{{ $report->status_label }}</span></td>
                        <td class="text-muted small">{{ $report->created_at->format('Y-m-d') }}</td>
                        <td>
                            <form method="POST" action="{{ route('counselor.bullying.status', $report) }}"
                                class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width:auto">
                                    @foreach (\App\Models\BullyingReport::statuses() as $key => $label)
                                        <option value="{{ $key }}" {{ $report->status == $key ? 'selected' : '' }}>
                                            {{ $label }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-primary">{{ __('app.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">{{ __('app.no_reports') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $reports->links() }}
    </div>
@endsection
