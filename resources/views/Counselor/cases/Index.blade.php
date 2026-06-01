@extends('layouts.counselor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">{{ __('app.cases') }}</h4>
        <a href="{{ route('counselor.cases.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>
            {{ __('app.new_case') }}</a>
    </div>

    <div class="card p-3">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('app.student') }}</th>
                    <th>{{ __('app.type') }}</th>
                    <th>{{ __('app.status') }}</th>
                    <th>{{ __('app.counselor') }}</th>
                    <th>{{ __('app.date') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($cases as $case)
                    <tr>
                        <td>{{ $case->student->name }}</td>
                        <td>{{ $case->type_label }}</td>
                        <td><span class="badge bg-{{ $case->status_color }}">{{ $case->status_label }}</span></td>
                        <td>{{ auth()->user()->name }}</td>
                        <td class="text-muted small">{{ $case->created_at->format('Y-m-d') }}</td>
                        <td><a href="{{ route('counselor.cases.show', $case) }}" class="btn btn-sm btn-outline-primary"><i
                                    class="bi bi-eye"></i></a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">{{ __('app.no_cases') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $cases->links() }}
    </div>
@endsection
