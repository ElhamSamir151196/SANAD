@extends('layouts.counselor')

@section('content')

<div class="d-flex align-items-center mb-4">
    <a href="{{ route('counselor.students.show', $student) }}"
       class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-right"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">{{ __('app.manage_relations') }}</h4>
        <small class="text-muted"> {{ __('app.student') }}: <strong>{{ $student->name }}</strong>
            — {{ $student->grade }} / {{ $student->class_name }}
        </small>
    </div>
</div>

@if($errors->has('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first('error') }}
    </div>
@endif

<div class="row g-4">

    {{-- ══ LEFT: Currently linked ══ --}}
    <div class="col-lg-5">

        {{-- Counselors --}}
        <div class="card p-4 mb-3">
            <h6 class="fw-semibold mb-3 border-bottom pb-2">
                <i class="bi bi-award-fill text-primary me-2"></i> {{ __('app.counselors') }}
            </h6>

            @if($linkedCounselors->count() <= 1)
                <div class="alert alert-warning py-2 small mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ __('app.cannot_detach') }}
                </div>
            @endif

            @forelse($linkedCounselors as $c)
                <div class="d-flex align-items-center gap-3 mb-2 p-2 bg-light rounded">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center
                                justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;font-size:.95rem;font-weight:600">
                        {{ mb_substr($c->name, 0, 1) }}
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-semibold small text-truncate">{{ $c->name }}</div>
                        <div class="text-muted" style="font-size:.73rem">{{ $c->email }}</div>
                    </div>
                    <span class="badge bg-primary">{{ __('app.counselor') }}</span>
                    @if($linkedCounselors->count() > 1)
                        <form method="POST"
                              action="{{ route('counselor.students.relations.update', $student) }}">
                            @csrf
                            <input type="hidden" name="action"  value="detach">
                            <input type="hidden" name="user_id" value="{{ $c->id }}">
                            <input type="hidden" name="role"    value="counselor">
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('{{ __('app.confirm_detach') }}')"
                                    title="{{ __('app.detach') }}">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted small">{{ __('app.no_counselors') }}</p>
            @endforelse
        </div>

        {{-- Parents --}}
        <div class="card p-4">
            <h6 class="fw-semibold mb-3 border-bottom pb-2">
                <i class="bi bi-people-fill text-success me-2"></i> {{ __('app.parents') }}
            </h6>

            @forelse($linkedParents as $p)
                <div class="d-flex align-items-center gap-3 mb-2 p-2 bg-light rounded">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center
                                justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;font-size:.95rem;font-weight:600">
                        {{ mb_substr($p->name, 0, 1) }}
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-semibold small text-truncate">{{ $p->name }}</div>
                        <div class="text-muted" style="font-size:.73rem">
                            {{ $p->email }}
                            @if($p->phone)
                                · {{ $p->phone }}
                            @endif
                        </div>
                    </div>
                    <span class="badge bg-success"> {{ __('app.parent') }}</span>
                    <form method="POST"
                          action="{{ route('counselor.students.relations.update', $student) }}">
                        @csrf
                        <input type="hidden" name="action"  value="detach">
                        <input type="hidden" name="user_id" value="{{ $p->id }}">
                        <input type="hidden" name="role"    value="parent">
                        <button class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('{{ __('app.confirm_parent_detach') }}')"
                                title="{{ __('app.detach') }}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-muted small">{{ __('app.no_parents') }}</p>
            @endforelse
        </div>

    </div>

    {{-- ══ RIGHT: Add new relations ══ --}}
    <div class="col-lg-7">

        {{-- Tabs --}}
        <div class="card p-4">
            <ul class="nav nav-pills mb-4" id="relationTabs">
                <li class="nav-item">
                    <button class="nav-link active" onclick="showTab('parent')">
                        <i class="bi bi-person-plus-fill me-1"></i> {{ __('app.link_parent') }}
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" onclick="showTab('counselor')">
                        <i class="bi bi-award-fill me-1"></i> {{ __('app.link_counselor') }}
                    </button>
                </li>
            </ul>

            {{-- ── Tab: Parent search ── --}}
            <div id="tab_parent">
                <p class="text-muted small mb-3">
                    {{ __('app.search_parent_desc') }}
                </p>
                <div class="input-group mb-2">
                    <input type="text" id="parentSearchInput" class="form-control"
                           placeholder="{{ __('app.search_by_name_email_phone') }}">
                    <button class="btn btn-outline-primary"
                            onclick="searchUser('parent')">
                        <i class="bi bi-search"></i> {{ __('app.search') }}
                    </button>
                </div>
                <div id="parentResults"></div>
            </div>

            {{-- ── Tab: Counselor search ── --}}
            <div id="tab_counselor" class="d-none">
                <p class="text-muted small mb-3">
                    {{ __('app.search_counselor_desc') }}
                </p>
                <div class="input-group mb-2">
                    <input type="text" id="counselorSearchInput" class="form-control"
                           placeholder="{{ __('app.search_by_name_email_phone') }}">
                    <button class="btn btn-outline-primary"
                            onclick="searchUser('counselor')">
                        <i class="bi bi-search"></i> {{ __('app.search') }}
                    </button>
                </div>
                <div id="counselorResults"></div>
            </div>

            {{-- Hidden attach form --}}
            <form method="POST" id="attachForm"
                  action="{{ route('counselor.students.relations.update', $student) }}"
                  class="d-none">
                @csrf
                <input type="hidden" name="action"  value="attach">
                <input type="hidden" name="user_id" id="attachUserId">
                <input type="hidden" name="role"    id="attachRole">
            </form>

        </div>

        {{-- Already linked IDs (to exclude from search results) --}}
        <div id="linkedParentIds"
             data-ids="{{ $linkedParents->pluck('id')->join(',') }}"
             class="d-none"></div>
        <div id="linkedCounselorIds"
             data-ids="{{ $linkedCounselors->pluck('id')->join(',') }}"
             class="d-none"></div>

    </div>
</div>

<script>
const searchRoute = "{{ route('counselor.students.search-parents') }}";
const csrfToken   = "{{ csrf_token() }}";

// ── Tabs ─────────────────────────────────────────────────────────────────────
function showTab(tab) {
    document.getElementById('tab_parent').classList.toggle('d-none',    tab !== 'parent');
    document.getElementById('tab_counselor').classList.toggle('d-none', tab !== 'counselor');
    document.querySelectorAll('#relationTabs .nav-link').forEach((btn, i) => {
        btn.classList.toggle('active', (i === 0 && tab === 'parent') || (i === 1 && tab === 'counselor'));
    });
}

// ── Search ───────────────────────────────────────────────────────────────────
async function searchUser(role) {
    const inputId  = role === 'parent' ? 'parentSearchInput' : 'counselorSearchInput';
    const resultId = role === 'parent' ? 'parentResults'     : 'counselorResults';
    const linkedEl = role === 'parent' ? 'linkedParentIds'   : 'linkedCounselorIds';

    const q        = document.getElementById(inputId).value.trim();
    const resultsEl= document.getElementById(resultId);
    const linkedIds= document.getElementById(linkedEl).dataset.ids
                        .split(',').filter(Boolean).map(Number);

    if (!q) return;

    resultsEl.innerHTML = `
        <div class="text-muted small py-2">
            <i class="bi bi-hourglass-split me-1"></i> {{ __('app.searching') }}
        </div>`;

    try {
        // Use the same search endpoint — pass role as extra param
        const url = searchRoute + '?q=' + encodeURIComponent(q) + '&role=' + role;
        const res  = await fetch(url, {
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
        });
        const data = await res.json();

        // Filter out already linked
        const filtered = data.filter(u => !linkedIds.includes(u.id));

        if (!filtered.length) {
            resultsEl.innerHTML = `
                <div class="alert alert-warning py-2 small mt-2">
                    {{ __('app.no_results') }}
                </div>`;
            return;
        }

        const badgeColor = role === 'parent' ? 'success' : 'primary';
        const badgeLabel = role === 'parent' ? ' {{ __('app.parent') }}' : ' {{ __('app.counselor') }}';

        resultsEl.innerHTML = filtered.map(u => `
            <div class="d-flex align-items-center gap-3 border rounded p-2 mb-2 bg-white">
                <div class="rounded-circle bg-${badgeColor} text-white d-flex align-items-center
                            justify-content-center flex-shrink-0"
                     style="width:36px;height:36px;font-size:.9rem;font-weight:600">
                    ${u.name.charAt(0)}
                </div>
                <div class="flex-grow-1 min-width-0">
                    <div class="fw-semibold small text-truncate">${u.name}</div>
                    <div class="text-muted" style="font-size:.73rem">
                        ${u.email}${u.phone ? ' · ' + u.phone : ''}
                    </div>
                </div>
                <span class="badge bg-${badgeColor}">${badgeLabel}</span>
                <button type="button" class="btn btn-sm btn-${badgeColor}"
                        onclick="attachUser(${u.id}, '${role}', '${u.name.replace(/'/g,"\\'")}')">
                    <i class="bi bi-link-45deg me-1"></i> {{ __('app.link') }}
                </button>
            </div>
        `).join('');

    } catch(e) {
        resultsEl.innerHTML = `
            <div class="alert alert-danger py-2 small mt-2">
                {{ __('app.search_error') }}
            </div>`;
    }
}

// ── Attach ───────────────────────────────────────────────────────────────────
function attachUser(userId, role, name) {
    if (!confirm(` {{  }} __('app.link') }} "${name}" {{ __('app.student_as') }} ${role === 'parent' ? __('app.parent') : __('app.counselor')}؟`)) return;
    document.getElementById('attachUserId').value = userId;
    document.getElementById('attachRole').value   = role;
    document.getElementById('attachForm').submit();
}

// ── Enter key support ─────────────────────────────────────────────────────────
document.getElementById('parentSearchInput').addEventListener('keypress', e => {
    if (e.key === 'Enter') searchUser('parent');
});
document.getElementById('counselorSearchInput').addEventListener('keypress', e => {
    if (e.key === 'Enter') searchUser('counselor');
});
</script>
@endsection