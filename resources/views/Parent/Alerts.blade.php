@extends('layouts.parent')

@section('content')
    


    {{-- Recent Alerts & Cases --}}
<div class="row g-3">
    <div class="w-100">
        <div class="card p-3">
            <h6 class="fw-semibold mb-3 text-danger">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ __('app.recent_alerts') }}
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
                            <td colspan="3" class="text-center text-muted">{{ __('app.no_insights') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
   
</div>
@endsection
