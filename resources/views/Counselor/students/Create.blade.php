@extends('layouts.counselor')

@section('content')
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('counselor.students.index') }}" class="btn btn-sm btn-outline-secondary me-3">
            <i class="bi bi-arrow-right"></i>
        </a>
        <h4 class="fw-bold mb-0">{{ __('app.add_new_student') }}  </h4>
    </div>

    <form method="POST" action="{{ route('counselor.students.store') }}">
        @csrf

        {{-- ── Section 1: Student ── --}}
        <div class="card p-4 mb-4">
            <h6 class="fw-semibold mb-3 border-bottom pb-2">
                <i class="bi bi-person-fill text-primary me-2"></i>{{ __('app.student_info') }}
            </h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('app.full_name') }} *</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('app.student_name') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('app.email') }} *</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror" placeholder="email@school.com"
                        dir="ltr">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('app.password') }} *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="{{ __('app.password_placeholder_condition') }}">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('app.gender') }} *</label>
                    <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                        <option value="">-- {{ __('app.select') }} --</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>{{ __('app.male') }}</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>{{ __('app.female') }}</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('app.birth_date') }} *</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                        class="form-control @error('birth_date') is-invalid @enderror">
                    @error('birth_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('app.grade') }} *</label>
                    <input type="text" name="grade" value="{{ old('grade') }}"
                        class="form-control @error('grade') is-invalid @enderror" placeholder="{{ __('app.grade') }}">
                    @error('grade')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('app.class_name') }} *</label>
                    <input type="text" name="class_name" value="{{ old('class_name') }}"
                        class="form-control @error('class_name') is-invalid @enderror" placeholder="{{ __('app.class_name_placeholder') }}">
                    @error('class_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- ── Section 2: Parent ── --}}
        <div class="card p-4 mb-4">
            <h6 class="fw-semibold mb-3 border-bottom pb-2">
                <i class="bi bi-people-fill text-success me-2"></i> {{ __('app.parent') }}
            </h6>

            {{-- Radio: اختيار طريقة ربط ولي الأمر --}}
            <div class="d-flex gap-3 mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="parent_action" id="pa_none" value="none"
                        {{ old('parent_action', 'none') === 'none' ? 'checked' : '' }} onchange="switchParent('none')">
                    <label class="form-check-label" for="pa_none"> {{ __('app.no_parent') }}  </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="parent_action" id="pa_existing" value="existing"
                        {{ old('parent_action') === 'existing' ? 'checked' : '' }} onchange="switchParent('existing')">
                    <label class="form-check-label" for="pa_existing">
                        <i class="bi bi-search me-1"></i> {{ __('app.link_existing_parent') }}
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="parent_action" id="pa_new" value="new"
                        {{ old('parent_action') === 'new' ? 'checked' : '' }} onchange="switchParent('new')">
                    <label class="form-check-label">
                        <i class="bi bi-person-plus me-1"></i> {{ __('app.new_parent') }}
                    </label>
                </div>
            </div>

            {{-- Panel: Existing parent search --}}
            <div id="panel_existing" class="{{ old('parent_action') === 'existing' ? '' : 'd-none' }}">
                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('app.parent_search') }}</label>
                    <div class="input-group mb-2">
                        <input type="text" id="parentSearch" class="form-control"
                            placeholder="{{ __('app.parent_search_placeholder') }}">
                        <button type="button" class="btn btn-outline-primary" onclick="searchParent()">
                            <i class="bi bi-search"></i> {{ __('app.search') }} 
                        </button>
                    </div>
                    <div id="searchResults" class="mt-2"></div>

                    {{-- Hidden field to store selected parent id --}}
                    <input type="hidden" name="existing_parent_id" id="existing_parent_id"
                        value="{{ old('existing_parent_id') }}">

                    {{-- Show selected parent if old value exists --}}
                    <div id="selectedParent"
                        class="{{ old('existing_parent_id') ? '' : 'd-none' }} alert alert-success py-2 mt-2">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        تم اختيار: <strong id="selectedParentName"></strong>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="clearParent()">
                            <i class="bi bi-x"></i> {{ __('app.cancel') }}
                        </button>
                    </div>

                    @error('existing_parent_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Panel: New parent form --}}
            <div id="panel_new" class="{{ old('parent_action') === 'new' ? '' : 'd-none' }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('app.parent_name') }}</label>
                        <input type="text" name="parent_name" value="{{ old('parent_name') }}"
                            class="form-control @error('parent_name') is-invalid @enderror" placeholder="{{ __('app.full_name') }}">
                        @error('parent_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"> {{ __('app.parent_email') }}</label>
                        <input type="email" name="parent_email" value="{{ old('parent_email') }}"
                            class="form-control @error('parent_email') is-invalid @enderror"
                            placeholder="email@example.com" dir="ltr">
                        @error('parent_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"> {{ __('app.parent_password') }}</label>
                        <input type="password" name="parent_password"
                            class="form-control @error('parent_password') is-invalid @enderror"
                            placeholder="{{ __('app.password_placeholder_condition') }}">
                        @error('parent_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"> {{ __('app.parent_phone') }}</label>
                        <input type="text" name="parent_phone" value="{{ old('parent_phone') }}"
                            class="form-control" placeholder="05xxxxxxxx" dir="ltr">
                    </div>
                </div>
            </div>

        </div>

        <button type="submit" class="btn btn-primary px-5">
            <i class="bi bi-save me-1"></i> {{ __('app.save_student') }}
        </button>
    </form>

    <script>
        const searchRoute = "{{ route('counselor.students.search-parents') }}";
        const csrfToken = "{{ csrf_token() }}";

        function switchParent(mode) {
            document.getElementById('panel_existing').classList.toggle('d-none', mode !== 'existing');
            document.getElementById('panel_new').classList.toggle('d-none', mode !== 'new');
            if (mode !== 'existing') clearParent();
        }

        async function searchParent() {
            const q = document.getElementById('parentSearch').value.trim();
            const results = document.getElementById('searchResults');
            if (!q) return;

            results.innerHTML =
                '<div class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>{{ __('app.searching') }} ...</div>';

            try {
                const res = await fetch(searchRoute + '?q=' + encodeURIComponent(q), {
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (!data.length) {
                    results.innerHTML =
                        '<div class="alert alert-warning py-2 small">    {{ __('app.no_parents_found') }} .</div>';
                    return;
                }

                results.innerHTML = data.map(p => `
            <div class="d-flex align-items-center justify-content-between border rounded p-2 mb-2 bg-white">
                <div>
                    <div class="fw-semibold small">${p.name}</div>
                    <div class="text-muted" style="font-size:.75rem">${p.email} ${p.phone ? '· ' + p.phone : ''}</div>
                </div>
                <button type="button" class="btn btn-sm btn-success"
                        onclick="selectParent(${p.id}, '${p.name.replace(/'/g, "\\'")}')">
                    <i class="bi bi-link-45deg"></i> {{ __('app.select_parent') }}
                </button>
            </div>
        `).join('');
            } catch (e) {
                results.innerHTML = '<div class="alert alert-danger py-2 small">{{ __('app.search_error') }}</div>';
            }
        }

        function selectParent(id, name) {
            document.getElementById('existing_parent_id').value = id;
            document.getElementById('selectedParentName').textContent = name;
            document.getElementById('selectedParent').classList.remove('d-none');
            document.getElementById('searchResults').innerHTML = '';
            document.getElementById('parentSearch').value = '';
        }

        function clearParent() {
            document.getElementById('existing_parent_id').value = '';
            document.getElementById('selectedParent').classList.add('d-none');
        }

        // Allow search on Enter key
        document.getElementById('parentSearch').addEventListener('keypress', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchParent();
            }
        });

        // Init on page load (restore old radio state)
        const oldAction = "{{ old('parent_action', 'none') }}";
        switchParent(oldAction);
    </script>
@endsection
