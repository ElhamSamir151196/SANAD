@extends('layouts.counselor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">{{ __('app.students') }}</h4>
        <a href="{{ route('counselor.students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> {{ __('app.add_student') }}
        </a>
    </div>

    <div class="card p-3">
        <form method="GET" class="mb-3">
            <div class="input-group" style="max-width:350px">
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                    placeholder="{{ __('app.search_by_name') }}">
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </div>
        </form>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('app.name') }}</th>
                    <th>{{ __('app.grade') }}</th>
                    <th>{{ __('app.class') }}</th>
                    <th>{{ __('app.latest_mood') }}</th>
                    <th>{{ __('app.status') }}</th>
                    <th>{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    @php $latestMood = $student->moodCheckins->first(); @endphp
                    <tr>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->grade }}</td>
                        <td>{{ $student->class_name }}</td>
                        <td>
                            @if ($latestMood)
                                <span class="badge rounded-pill text-white"
                                    style="background:{{ \App\Models\MoodCheckin::moodColors()[$latestMood->mood] ?? '#aaa' }}">
                                    {{ \App\Models\MoodCheckin::moodLabels()[$latestMood->mood] ?? $latestMood->mood }}
                                </span>
                            @else
                                <span class="text-muted small">{{ __('app.no_mood_checkins') }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $student->is_active ? 'success' : 'secondary' }}">
                                {{ $student->is_active ? __('app.active') : __('app.inactive') }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('counselor.students.show', $student) }}"
                                class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('counselor.students.edit', $student) }}"
                                class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('counselor.students.destroy', $student) }}"
                                class="d-inline" onsubmit="return confirm('{{ __('app.confirm_delete_student') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">{{ __('app.no_students') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $students->withQueryString()->links() }}
    </div>
@endsection
