@extends('layouts.counselor')

@section('content')
    {{-- ══════════ INLINE STYLES — scoped to this page only ════════════════════════════════════════ --}}

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        :root {
            --ink: #0d1b2a;
            --ink-2: #2d3f53;
            --ink-3: #64748b;
            --surface: #ffffff;
            --surface-2: #f4f7fb;
            --surface-3: #edf2f9;
            --border: #dde5f0;
            --blue: #2563eb;
            --blue-soft: #eff4ff;
            --teal: #0d9488;
            --teal-soft: #f0fdfb;
            --amber: #d97706;
            --amber-soft: #fffbeb;
            --rose: #e11d48;
            --rose-soft: #fff1f4;
            --green: #16a34a;
            --green-soft: #f0fdf4;
            --radius-xl: 20px;
            --radius-lg: 14px;
            --radius-md: 10px;
            --shadow-sm: 0 1px 3px rgba(13, 27, 42, .06), 0 1px 2px rgba(13, 27, 42, .04);
            --shadow-md: 0 4px 16px rgba(13, 27, 42, .08), 0 2px 6px rgba(13, 27, 42, .05);
            --shadow-lg: 0 12px 40px rgba(13, 27, 42, .10), 0 4px 12px rgba(13, 27, 42, .06);
        }

        .sp-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
        }

        /* ── topbar ── */
        .sp-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
        }

        .sp-back {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink-2);
            text-decoration: none;
            transition: all .18s;
            flex-shrink: 0;
            box-shadow: var(--shadow-sm);
        }

        .sp-back:hover {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .sp-topbar h1 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
        }

        .sp-topbar p {
            font-size: .82rem;
            color: var(--ink-3);
            margin: 0;
        }

        /* ── grid ── */
        .sp-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
            align-items: start;
        }

        /* ── cards ── */
        .sp-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .sp-card-header {
            padding: 16px 20px 14px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sp-card-header h3 {
            font-size: .88rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sp-card-header .icon-box {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .sp-card-body {
            padding: 20px;
        }

        /* ── profile card ── */
        .sp-profile-banner {
            height: 90px;
            background: linear-gradient(135deg, #2563eb 0%, #0d9488 100%);
            position: relative;
        }

        .sp-profile-banner::after {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .sp-avatar-wrap {
            padding: 0 20px;
            margin-top: -28px;
            position: relative;
            z-index: 1;
        }

        .sp-avatar {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--surface);
            border: 3px solid var(--surface);
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--blue);
            background: var(--blue-soft);
        }

        .sp-profile-info {
            padding: 12px 20px 20px;
        }

        .sp-profile-info h2 {
            font-size: 1.05rem;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .sp-profile-meta {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }

        .sp-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 600;
        }

        .sp-chip.blue {
            background: var(--blue-soft);
            color: var(--blue);
        }

        .sp-chip.teal {
            background: var(--teal-soft);
            color: var(--teal);
        }

        .sp-chip.green {
            background: var(--green-soft);
            color: var(--green);
        }

        .sp-chip.amber {
            background: var(--amber-soft);
            color: var(--amber);
        }

        .sp-chip.rose {
            background: var(--rose-soft);
            color: var(--rose);
        }

        .sp-chip.gray {
            background: var(--surface-3);
            color: var(--ink-3);
        }

        .sp-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sp-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: var(--radius-md);
            font-size: .82rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all .18s;
        }

        .sp-btn-primary {
            background: linear-gradient(135deg, #2563eb, #0d9488);
            color: #fff;
            box-shadow: 0 3px 12px rgba(37, 99, 235, .25);
        }

        .sp-btn-primary:hover {
            filter: brightness(1.08);
            transform: translateY(-1px);
            color: #fff;
        }

        .sp-btn-outline {
            background: var(--surface);
            border: 1.5px solid var(--border);
            color: var(--ink-2);
        }

        .sp-btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue);
            background: var(--blue-soft);
        }

        .sp-btn-danger-soft {
            background: var(--rose-soft);
            border: 1.5px solid #fecdd3;
            color: var(--rose);
        }

        .sp-btn-danger-soft:hover {
            background: #ffe0e6;
            border-color: #fda4af;
        }

        /* ── stat bar (left sidebar) ── */
        .sp-stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .sp-stat-item:last-child {
            border-bottom: none;
        }

        .sp-stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .sp-stat-label {
            font-size: .72rem;
            color: var(--ink-3);
        }

        .sp-stat-value {
            font-size: .88rem;
            font-weight: 700;
            color: var(--ink);
        }

        /* ── tabs ── */
        .sp-tabs {
            display: flex;
            gap: 4px;
            background: var(--surface-2);
            border-radius: 10px;
            padding: 3px;
            margin-bottom: 16px;
        }

        .sp-tab {
            flex: 1;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: .78rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            border: none;
            background: transparent;
            color: var(--ink-3);
            transition: all .18s;
        }

        .sp-tab.active {
            background: var(--surface);
            color: var(--ink);
            box-shadow: var(--shadow-sm);
        }

        .sp-tab-panel {
            display: none;
        }

        .sp-tab-panel.active {
            display: block;
        }

        /* ── mood timeline ── */
        .mood-entry {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
        }

        .mood-entry:last-child {
            border-bottom: none;
        }

        .mood-dot {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .mood-text h4 {
            font-size: .82rem;
            font-weight: 700;
            margin: 0 0 2px;
        }

        .mood-text p {
            font-size: .78rem;
            color: var(--ink-3);
            margin: 0;
        }

        .mood-time {
            font-size: .7rem;
            color: var(--ink-3);
            margin-top: 2px;
        }

        /* ── cases ── */
        .case-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }

        .case-row:last-child {
            border-bottom: none;
        }

        .case-title {
            font-size: .84rem;
            font-weight: 600;
        }

        .case-date {
            font-size: .72rem;
            color: var(--ink-3);
        }

        /* ── insights ── */
        .insight-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-md);
            margin-bottom: 8px;
        }

        .insight-item:last-child {
            margin-bottom: 0;
        }

        .insight-item.warning {
            background: #fff1f4;
            border-left: 3px solid var(--rose);
        }

        .insight-item.positive {
            background: var(--green-soft);
            border-left: 3px solid var(--green);
        }

        .insight-item.info {
            background: var(--blue-soft);
            border-left: 3px solid var(--blue);
        }

        .insight-item.stress {
            background: var(--amber-soft);
            border-left: 3px solid var(--amber);
        }

        .insight-body {
            font-size: .8rem;
            line-height: 1.5;
            color: var(--ink-2);
        }

        .insight-time {
            font-size: .7rem;
            color: var(--ink-3);
            margin-top: 4px;
        }

        /* ── relations ── */
        .rel-section-title {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: var(--ink-3);
            margin-bottom: 10px;
        }

        .rel-person {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            background: var(--surface);
            margin-bottom: 8px;
            transition: all .18s;
        }

        .rel-person:hover {
            border-color: var(--blue);
            background: var(--blue-soft);
        }

        .rel-avatar-sm {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .rel-name {
            font-size: .82rem;
            font-weight: 700;
            color: var(--ink);
        }

        .rel-email {
            font-size: .72rem;
            color: var(--ink-3);
        }

        .rel-detach {
            margin-right: auto;
            width: 26px;
            height: 26px;
            border-radius: 8px;
            border: 1.5px solid #fecdd3;
            background: var(--rose-soft);
            color: var(--rose);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            flex-shrink: 0;
            transition: all .18s;
        }

        .rel-detach:hover {
            background: #ffe0e6;
            transform: scale(1.1);
        }

        .sp-search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            padding: 8px 12px;
            background: var(--surface-2);
            margin-bottom: 10px;
            transition: border-color .18s;
        }

        .sp-search-box:focus-within {
            border-color: var(--blue);
            background: var(--surface);
        }

        .sp-search-box input {
            border: none;
            background: transparent;
            outline: none;
            font-size: .82rem;
            font-family: inherit;
            flex: 1;
            color: var(--ink);
        }

        .sp-search-box i {
            color: var(--ink-3);
            font-size: 14px;
        }

        .sp-add-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 9px;
            border-radius: var(--radius-md);
            background: var(--blue-soft);
            border: 1.5px dashed #93c5fd;
            color: var(--blue);
            font-size: .82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s;
        }

        .sp-add-btn:hover {
            background: #dbeafe;
            border-color: var(--blue);
        }

        /* ── guard banner ── */
        .sp-guard {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            background: var(--amber-soft);
            border: 1px solid #fde68a;
            font-size: .78rem;
            color: var(--amber);
            margin-bottom: 12px;
        }

        /* ── empty states ── */
        .sp-empty {
            text-align: center;
            padding: 24px 16px;
            color: var(--ink-3);
            font-size: .82rem;
        }

        .sp-empty i {
            font-size: 1.8rem;
            display: block;
            margin-bottom: 8px;
            opacity: .4;
        }

        /* ── flash messages ── */
        .sp-flash {
            padding: 10px 16px;
            border-radius: var(--radius-md);
            font-size: .82rem;
            font-weight: 500;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sp-flash.success {
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid #bbf7d0;
        }

        .sp-flash.error {
            background: var(--rose-soft);
            color: var(--rose);
            border: 1px solid #fecdd3;
        }

        /* ── search results dropdown ── */
        .sp-search-results {
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            background: var(--surface);
            box-shadow: var(--shadow-md);
            max-height: 200px;
            overflow-y: auto;
            display: none;
        }

        .sp-search-results.open {
            display: block;
        }

        .sp-result-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            cursor: pointer;
            transition: background .15s;
            border-bottom: 1px solid var(--border);
        }

        .sp-result-item:last-child {
            border-bottom: none;
        }

        .sp-result-item:hover {
            background: var(--blue-soft);
        }

        .sp-result-name {
            font-size: .82rem;
            font-weight: 600;
        }

        .sp-result-email {
            font-size: .72rem;
            color: var(--ink-3);
        }

        /* ── new parent inline form fields ── */
        .sp-field-label {
            display: block;
            font-size: .72rem;
            font-weight: 700;
            color: var(--ink-3);
            margin-bottom: 4px;
        }

        .sp-field-input {
            width: 100%;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            padding: 8px 11px;
            font-size: .82rem;
            font-family: inherit;
            color: var(--ink);
            background: var(--surface-2);
            outline: none;
            transition: border-color .18s, background .18s;
        }

        .sp-field-input:focus {
            border-color: var(--blue);
            background: var(--surface);
        }

        .sp-field-input.error {
            border-color: var(--rose);
            background: var(--rose-soft);
        }

        .sp-field-error {
            font-size: .7rem;
            color: var(--rose);
            margin-top: 3px;
        }

        .sp-pwd-wrap {
            position: relative;
        }

        .sp-pwd-wrap .sp-field-input {
            padding-left: 36px;
        }

        .sp-pwd-eye {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--ink-3);
            font-size: 13px;
            padding: 2px;
            transition: color .15s;
        }

        .sp-pwd-eye:hover {
            color: var(--blue);
        }

        /* ── responsive ── */
        @media(max-width:900px) {
            .sp-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="sp-wrap">

        {{-- ── topbar ── --}}
        <div class="sp-topbar">
            <a href="{{ route('counselor.students.index') }}" class="sp-back">
                <i class="bi bi-arrow-right"></i>
            </a>
            <div>
                <h1> {{ __('app.student_profile') }}</h1>
                <p> {{ __('app.student_profile_desc') }}</p>
            </div>
        </div>

        {{-- ── flash messages ── --}}
        @if (session('success'))
            <div class="sp-flash success"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
        @endif
        @if (session('error') || $errors->first('error'))
            <div class="sp-flash error"><i
                    class="bi bi-exclamation-circle-fill"></i>{{ session('error') ?? $errors->first('error') }}</div>
        @endif

        <div class="sp-grid">

            {{-- ════════════════════════════════   LEFT — Profile sidebar ════════════════════════════════ --}}
            <div class="sp-sidebar">

                {{-- profile card --}}
                <div class="sp-card mb-4">
                    <div class="sp-profile-banner"></div>
                    <div class="sp-avatar-wrap">
                        <div class="sp-avatar">{{ mb_substr($student->name, 0, 1) }}</div>
                    </div>
                    <div class="sp-profile-info">
                        <h2>{{ $student->name }}</h2>
                        <div class="sp-profile-meta">
                            <span class="sp-chip blue"><i class="bi bi-mortarboard-fill"></i> {{ $student->grade }}</span>
                            <span class="sp-chip teal">{{ $student->class_name }}</span>
                            <span class="sp-chip {{ $student->is_active ? 'green' : 'gray' }}">
                                <i class="bi bi-circle-fill" style="font-size:6px"></i>
                                {{ $student->is_active ? __('app.active') : __('app.inactive') }}
                                
                            </span>
                            <span class="sp-chip amber">
                                @if ($student->gender === 'male')
                                    👦 {{ __('app.male') }}
                                @else
                                    👧 {{ __('app.female') }}
                                @endif
                            </span>
                        </div>

                        {{-- quick stats --}}
                        <div class="mb-4">
                            <div class="sp-stat-item">
                                <div class="sp-stat-icon" style="background:#eff4ff;color:#2563eb"><i
                                        class="bi bi-emoji-smile"></i></div>
                                <div>
                                    <div class="sp-stat-label"> {{ __('app.last_mood') }}</div>
                                    <div class="sp-stat-value">
                                        @if ($moodHistory->first())
                                            {{ $moodHistory->first()->mood_label }}
                                        @else
                                            {{ __('app.no_mood') }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="sp-stat-item">
                                <div class="sp-stat-icon" style="background:#f0fdfb;color:#0d9488"><i
                                        class="bi bi-folder2-open"></i></div>
                                <div>
                                    <div class="sp-stat-label"> {{ __('app.open_cases') }}</div>
                                    <div class="sp-stat-value">{{ $cases->where('status', 'open')->count() }}</div>
                                </div>
                            </div>
                            <div class="sp-stat-item">
                                <div class="sp-stat-icon" style="background:#fffbeb;color:#d97706"><i
                                        class="bi bi-robot"></i></div>
                                <div>
                                    <div class="sp-stat-label"> {{ __('app.smart_alerts') }}</div>
                                    <div class="sp-stat-value">{{ $insights->where('type', 'warning')->count() }}</div>
                                </div>
                            </div>
                            <div class="sp-stat-item">
                                <div class="sp-stat-icon" style="background:#f0fdf4;color:#16a34a"><i
                                        class="bi bi-people-fill"></i></div>
                                <div>
                                    <div class="sp-stat-label"> {{ __('app.related_people') }}</div>
                                    <div class="sp-stat-value">
                                        {{ $student->parents->count() + $student->counselors->count() }}
                                        {{ __('app.people') }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- actions --}}
                        <div class="sp-actions">
                            <a href="{{ route('counselor.cases.create', ['student_id' => $student->id]) }}"
                                class="sp-btn sp-btn-primary">
                                <i class="bi bi-folder-plus"></i> {{ __('app.open_new_case') }}
                            </a>
                            <a href="{{ route('counselor.students.edit', $student) }}" class="sp-btn sp-btn-outline">
                                <i class="bi bi-pencil"></i> {{ __('app.edit_data') }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- email + phone --}}
                <div class="sp-card">
                    <div class="sp-card-body" style="padding:16px 20px">
                        <div class="sp-stat-item" style="padding-top:0">
                            <div class="sp-stat-icon" style="background:var(--surface-2);color:var(--ink-3)"><i
                                    class="bi bi-envelope"></i></div>
                            <div>
                                <div class="sp-stat-label"> {{ __('app.email') }}</div>
                                <div class="sp-stat-value" style="font-size:.8rem;word-break:break-all">
                                    {{ $student->email }}</div>
                            </div>
                        </div>
                        @if ($student->birth_date)
                            <div class="sp-stat-item">
                                <div class="sp-stat-icon" style="background:var(--surface-2);color:var(--ink-3)"><i
                                        class="bi bi-calendar3"></i></div>
                                <div>
                                    <div class="sp-stat-label"> {{ __('app.birth_date') }}</div>
                                    <div class="sp-stat-value" style="font-size:.8rem">
                                        {{ $student->birth_date->format('Y-m-d') }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- ════════════════════════════════
         RIGHT — Tabs content
    ════════════════════════════════ --}}
            <div>

                {{-- tabs --}}
                <div class="sp-tabs" role="tablist">
                    <button class="sp-tab active" onclick="switchTab('mood',this)">
                        <i class="bi bi-emoji-smile me-1"></i> {{ __('app.mood') }}
                    </button>
                    <button class="sp-tab" onclick="switchTab('cases',this)">
                        <i class="bi bi-folder2 me-1"></i> {{ __('app.cases') }}
                    </button>
                    <button class="sp-tab" onclick="switchTab('insights',this)">
                        <i class="bi bi-robot me-1"></i> {{ __('app.insights') }}
                    </button>
                    <button class="sp-tab" onclick="switchTab('relations',this)">
                        <i class="bi bi-people me-1"></i> {{ __('app.relations') }}
                    </button>
                </div>

                {{-- ── TAB: Mood ── --}}
                <div class="sp-tab-panel active" id="tab-mood">
                    <div class="sp-card">
                        <div class="sp-card-header">
                            <h3>
                                <div class="icon-box" style="background:#fffbeb;color:#d97706"><i
                                        class="bi bi-emoji-smile-fill"></i></div>
                                {{ __('app.mood_log') }}
                            </h3>
                            <span class="sp-chip blue">( {{ $moodHistory->count() }} ) {{ __('app.last_records', ['count' => $moodHistory->count()]) }}</span>
                        </div>
                        <div class="sp-card-body">
                            @forelse($moodHistory as $checkin)
                                <div class="mood-entry">
                                    <div class="mood-dot"
                                        style="background:{{ $checkin->mood_color }}22;color:{{ $checkin->mood_color }}">
                                        @php
                                            $icons = [
                                                'happy' => '😊',
                                                'good' => '🙂',
                                                'neutral' => '😐',
                                                'sad' => '😢',
                                                'anxious' => '😰',
                                                'angry' => '😠',
                                            ];
                                        @endphp
                                        {{ $icons[$checkin->mood] ?? '😐' }}
                                    </div>
                                    <div class="mood-text" style="flex:1">
                                        <h4 style="color:{{ $checkin->mood_color }}">{{ $checkin->mood_label }}</h4>
                                        @if ($checkin->note)
                                            <p>{{ $checkin->note }}</p>
                                        @else
                                            <p style="opacity:.5">{{ __('app.no_notes') }}</p>
                                        @endif
                                        <div class="mood-time">{{ $checkin->checked_at->format('Y-m-d') }} —
                                            {{ $checkin->checked_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="sp-empty">
                                    <i class="bi bi-emoji-neutral"></i>
                                    {{ __('app.no_mood_records') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ── TAB: Cases ── --}}
                <div class="sp-tab-panel" id="tab-cases">
                    <div class="sp-card">
                        <div class="sp-card-header">
                            <h3>
                                <div class="icon-box" style="background:var(--blue-soft);color:var(--blue)"><i
                                        class="bi bi-folder2-open"></i></div>
                                {{ __('app.cases') }}
                            </h3>
                            <a href="{{ route('counselor.cases.create', ['student_id' => $student->id]) }}"
                                class="sp-chip blue" style="text-decoration:none;cursor:pointer">
                                <i class="bi bi-plus"></i> {{ __('app.new_case') }}
                            </a>
                        </div>
                        <div class="sp-card-body">
                            @forelse($cases as $case)
                                <div class="case-row">
                                    <div style="flex:1">
                                        <a href="{{ route('counselor.cases.show', $case) }}"
                                            class="case-title text-decoration-none" style="color:var(--ink)">
                                            {{ $case->type_label }}
                                        </a>
                                        <div class="case-date">{{ $case->created_at->format('Y-m-d') }} ·
                                            {{ $case->created_at->diffForHumans() }}</div>
                                    </div>
                                    <span
                                        class="sp-chip {{ match ($case->status) {'open' => 'rose','in_progress' => 'amber','resolved' => 'green',default => 'gray'} }}">
                                        {{ $case->status_label }}
                                    </span>
                                </div>
                            @empty
                                <div class="sp-empty">
                                    <i class="bi bi-folder2"></i>
                                    {{ __('app.no_cases') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ── TAB: Insights ── --}}
                <div class="sp-tab-panel" id="tab-insights">
                    <div class="sp-card">
                        <div class="sp-card-header">
                            <h3>
                                <div class="icon-box" style="background:var(--amber-soft);color:var(--amber)"><i
                                        class="bi bi-lightbulb-fill"></i></div>
                                {{ __('app.insights') }}
                            </h3>
                        </div>
                        <div class="sp-card-body">
                            @forelse($insights as $insight)
                                @php
                                    $cls = match ($insight->type) {
                                        'warning' => 'warning',
                                        'positive' => 'positive',
                                        'stress' => 'stress',
                                        default => 'info',
                                    };
                                @endphp
                                <div class="insight-item {{ $cls }}">
                                    <div style="flex:1">
                                        <div class="insight-body">{{ $insight->insight }}</div>
                                        <div class="insight-time">{{ $insight->created_at->diffForHumans() }}</div>
                                    </div>
                                    <span
                                        class="sp-chip {{ match ($insight->type) {'warning' => 'rose','positive' => 'green','stress' => 'amber',default => 'blue'} }}">
                                        {{ $insight->type_label }}
                                    </span>
                                </div>
                            @empty
                                <div class="sp-empty">
                                    <i class="bi bi-robot"></i>
                                    {{ __('app.no_insights') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ── TAB: Relations ── --}}
                <div class="sp-tab-panel" id="tab-relations">
                    <div class="row g-3">

                        {{-- ── LEFT: current relations ── --}}
                        <div class="col-md-6">
                            <div class="sp-card h-100">
                                <div class="sp-card-header">
                                    <h3>
                                        <div class="icon-box" style="background:var(--teal-soft);color:var(--teal)"><i
                                                class="bi bi-diagram-3-fill"></i></div>
                                        {{ __('app.manage_relations') }}
                                    </h3>
                                </div>
                                <div class="sp-card-body">

                                    {{-- counselors --}}
                                    <div class="rel-section-title"> {{ __('app.counselors') }}</div>

                                    @php $counselorCount = $student->counselors->count() @endphp

                                    @if ($counselorCount <= 1)
                                        <div class="sp-guard">
                                            <i class="bi bi-shield-lock-fill"></i>
                                            {{ __('app.parent_guard_message') }}
                                        </div>
                                    @endif

                                    @forelse($student->counselors as $c)
                                        <div class="rel-person">
                                            <div class="rel-avatar-sm" style="background:#eff4ff;color:#2563eb">
                                                {{ mb_substr($c->name, 0, 1) }}</div>
                                            <div style="flex:1;min-width:0">
                                                <div class="rel-name">{{ $c->name }}</div>
                                                <div class="rel-email">{{ $c->email }}</div>
                                            </div>
                                            <span class="sp-chip blue"
                                                style="font-size:.66rem">{{ __('app.counselor') }}</span>
                                            @if ($counselorCount > 1)
                                                <form method="POST"
                                                    action="{{ route('counselor.students.relations.update', $student) }}"
                                                    style="margin:0">
                                                    @csrf
                                                    <input type="hidden" name="action" value="detach">
                                                    <input type="hidden" name="user_id" value="{{ $c->id }}">
                                                    <input type="hidden" name="role" value="counselor">
                                                    <button type="submit" class="rel-detach"
                                                        title="{{ __('app.detach') }}"
                                                        onclick="return confirm('{{ __('app.confirm_detach_counselor') }}')">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="sp-empty" style="padding:12px"><i class="bi bi-person-x"></i>
                                            {{ __('app.no_counselors') }}</div>
                                    @endforelse

                                    {{-- parents --}}
                                    <div class="rel-section-title" style="margin-top:16px">{{ __('app.parents') }}</div>

                                    @forelse($student->parents as $p)
                                        <div class="rel-person">
                                            <div class="rel-avatar-sm" style="background:#f0fdfb;color:#0d9488">
                                                {{ mb_substr($p->name, 0, 1) }}</div>
                                            <div style="flex:1;min-width:0">
                                                <div class="rel-name">{{ $p->name }}</div>
                                                <div class="rel-email">{{ $p->phone ?? $p->email }}</div>
                                            </div>
                                            <span class="sp-chip teal"
                                                style="font-size:.66rem">{{ __('app.parent') }}</span>
                                            <form method="POST"
                                                action="{{ route('counselor.students.relations.update', $student) }}"
                                                style="margin:0">
                                                @csrf
                                                <input type="hidden" name="action" value="detach">
                                                <input type="hidden" name="user_id" value="{{ $p->id }}">
                                                <input type="hidden" name="role" value="parent">
                                                <button type="submit" class="rel-detach" title="{{ __('app.detach') }}"
                                                    onclick="return confirm('{{ __('app.confirm_detach_parent') }}')">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @empty
                                        <div class="sp-empty" style="padding:12px"><i class="bi bi-person-x"></i>
                                            {{ __('app.no_parents') }}</div>
                                    @endforelse

                                </div>
                            </div>
                        </div>

                        {{-- ── RIGHT: add relations ── --}}
                        <div class="col-md-6">
                            <div class="sp-card h-100">
                                <div class="sp-card-header">
                                    <h3>
                                        <div class="icon-box" style="background:var(--green-soft);color:var(--green)"><i
                                                class="bi bi-person-plus-fill"></i></div>
                                        {{ __('app.add_new_relation') }}
                                    </h3>
                                </div>
                                <div class="sp-card-body">

                                    {{-- search & attach parent --}}
                                    <div class="rel-section-title"> {{ __('app.existing_parent') }}</div>
                                    <div class="sp-search-box">
                                        <i class="bi bi-search"></i>
                                        <input type="text" id="parentSearch"
                                            placeholder="{{ __('app.search_parent') }}" autocomplete="off">
                                    </div>
                                    <div class="sp-search-results" id="parentResults"></div>

                                    <form method="POST"
                                        action="{{ route('counselor.students.relations.update', $student) }}"
                                        id="attachParentForm" style="display:none;margin-top:8px">
                                        @csrf
                                        <input type="hidden" name="action" value="attach">
                                        <input type="hidden" name="role" value="parent">
                                        <input type="hidden" name="user_id" id="attachParentId">
                                        <div class="rel-person" id="selectedParentPreview"
                                            style="margin-bottom:8px;border-color:#bbf7d0;background:var(--green-soft)">
                                            <div class="rel-avatar-sm" style="background:#dcfce7;color:#16a34a"
                                                id="selectedParentInitial">?</div>
                                            <div style="flex:1">
                                                <div class="rel-name" id="selectedParentName">—</div>
                                                <div class="rel-email" id="selectedParentEmail">—</div>
                                            </div>
                                            <button type="button" class="rel-detach"
                                                style="border-color:#bbf7d0;background:transparent;color:var(--ink-3)"
                                                onclick="clearParentSelection()">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                        <button type="submit" class="sp-btn sp-btn-primary" style="width:100%">
                                            <i class="bi bi-link-45deg"></i> {{ __('app.confirm_relation') }}
                                        </button>
                                    </form>

                                    {{-- ── OR create brand-new parent ── --}}
                                    <div style="height:1px;background:var(--border);margin:14px 0 12px"></div>

                                    <div class="rel-section-title"
                                        style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px">
                                        <span>{{ __('app.create_new_parent') }}</span>
                                        <button type="button" class="sp-chip green" style="cursor:pointer;border:none"
                                            onclick="toggleNewParentForm()">
                                            <i class="bi bi-plus" id="newParentToggleIcon"></i>
                                            <span id="newParentToggleLabel">{{ __('app.add') }}</span>
                                        </button>
                                    </div>

                                    {{-- inline new-parent form (collapsed by default) --}}
                                    <div id="newParentFormWrap" style="display:none">
                                        <form method="POST"
                                            action="{{ route('counselor.students.relations.store-new-parent', $student) }}"
                                            id="newParentForm">
                                            @csrf

                                            {{-- validation errors --}}
                                            @if ($errors->has('np_*'))
                                                <div class="sp-flash error mb-2" style="margin-bottom:8px">
                                                    <i class="bi bi-exclamation-circle-fill"></i>
                                                    {{ $errors->first() }}
                                                </div>
                                            @endif

                                            <div
                                                style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px">
                                                <div>
                                                    <label class="sp-field-label"> {{ __('app.full_name') }} *</label>
                                                    <input type="text" name="np_name"
                                                        class="sp-field-input {{ $errors->has('np_name') ? 'error' : '' }}"
                                                        value="{{ old('np_name') }}"
                                                        placeholder=" {{ __('app.parent_name') }} " required>
                                                    @error('np_name')
                                                        <div class="sp-field-error">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="sp-field-label"> {{ __('app.phone') }}</label>
                                                    <input type="text" name="np_phone" class="sp-field-input"
                                                        value="{{ old('np_phone') }}" placeholder="05xxxxxxxx">
                                                </div>
                                            </div>

                                            <div style="margin-bottom:8px">
                                                <label class="sp-field-label"> {{ __('app.email') }} *</label>
                                                <input type="email" name="np_email"
                                                    class="sp-field-input {{ $errors->has('np_email') ? 'error' : '' }}"
                                                    value="{{ old('np_email') }}" placeholder="example@email.com"
                                                    required>
                                                @error('np_email')
                                                    <div class="sp-field-error">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div style="margin-bottom:12px">
                                                <label class="sp-field-label"> {{ __('app.password') }} *</label>
                                                <div class="sp-pwd-wrap">
                                                    <input type="password" name="np_password" id="npPasswordInput"
                                                        class="sp-field-input {{ $errors->has('np_password') ? 'error' : '' }}"
                                                        placeholder="{{ __('app.password_placeholder_condition') }}"
                                                        minlength="8" required>
                                                    <button type="button" class="sp-pwd-eye" onclick="toggleNpPwd()">
                                                        <i class="bi bi-eye" id="npEyeIcon"></i>
                                                    </button>
                                                </div>
                                                @error('np_password')
                                                    <div class="sp-field-error">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div style="display:flex;gap:50px; align-items:center;">
                                                <button type="submit" class="sp-btn sp-btn-primary" style="flex:1">
                                                    <i class="bi bi-person-check-fill"></i>
                                                    {{ __('app.create_and_link') }}
                                                </button>
                                                <button type="button" class="sp-btn sp-btn-outline"
                                                    style="flex:1;padding:9px 12px" onclick="toggleNewParentForm()">
                                                    {{ __('app.cancel') }}
                                                </button>
                                            </div>

                                        </form>
                                    </div>

                                    <div style="height:1px;background:var(--border);margin:16px 0"></div>

                                    {{-- search & attach counselor --}}
                                    <div class="rel-section-title"> {{ __('app.existing_counselor') }}</div>
                                    <div class="sp-search-box">
                                        <i class="bi bi-search"></i>
                                        <input type="text" id="counselorSearch"
                                            placeholder=" {{ __('app.search_counselor') }}" autocomplete="off">
                                    </div>
                                    <div class="sp-search-results" id="counselorResults"></div>

                                    <form method="POST"
                                        action="{{ route('counselor.students.relations.update', $student) }}"
                                        id="attachCounselorForm" style="display:none;margin-top:8px">
                                        @csrf
                                        <input type="hidden" name="action" value="attach">
                                        <input type="hidden" name="role" value="counselor">
                                        <input type="hidden" name="user_id" id="attachCounselorId">
                                        <div class="rel-person" id="selectedCounselorPreview"
                                            style="margin-bottom:8px;border-color:#bfdbfe;background:var(--blue-soft)">
                                            <div class="rel-avatar-sm" style="background:#dbeafe;color:#2563eb"
                                                id="selectedCounselorInitial">?</div>
                                            <div style="flex:1">
                                                <div class="rel-name" id="selectedCounselorName">—</div>
                                                <div class="rel-email" id="selectedCounselorEmail">—</div>
                                            </div>
                                            <button type="button" class="rel-detach"
                                                style="border-color:#bfdbfe;background:transparent;color:var(--ink-3)"
                                                onclick="clearCounselorSelection()">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                        <button type="submit" class="sp-btn sp-btn-outline"
                                            style="width:100%;border-color:#93c5fd;color:var(--blue)">
                                            <i class="bi bi-link-45deg"></i> {{ __('app.confirm_relation') }}
                                        </button>
                                    </form>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                {{-- end tab-relations --}}

            </div>
            {{-- end right --}}

        </div>
        {{-- end grid --}}

    </div>

    {{-- ══════════════════════════════════════════════════════════
     SCRIPTS
══════════════════════════════════════════════════════════ --}}
    <script>
        // ── Tab switching ──────────────────────────────────────────
        function switchTab(name, btn) {
            document.querySelectorAll('.sp-tab-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.sp-tab').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + name).classList.add('active');
            btn.classList.add('active');
        }

        // ── New parent form toggle ─────────────────────────────────
        let newParentOpen = false;

        function toggleNewParentForm() {
            newParentOpen = !newParentOpen;
            const wrap = document.getElementById('newParentFormWrap');
            const icon = document.getElementById('newParentToggleIcon');
            const label = document.getElementById('newParentToggleLabel');
            wrap.style.display = newParentOpen ? 'block' : 'none';
            icon.className = newParentOpen ? 'bi bi-dash' : 'bi bi-plus';
            label.textContent = newParentOpen ? '{{ __('app.hide') }}' : '{{ __('app.add') }}';
        }

        // Auto-open new parent form if there were validation errors for it
        @if (old('np_name') ||
                old('np_email') ||
                $errors->has('np_name') ||
                $errors->has('np_email') ||
                $errors->has('np_password'))
            document.addEventListener('DOMContentLoaded', () => {
                // Switch to relations tab first
                document.querySelectorAll('.sp-tab')[3].click();
                toggleNewParentForm();
            });
        @endif

        // ── Password visibility toggle ────────────────────────────
        function toggleNpPwd() {
            const inp = document.getElementById('npPasswordInput');
            const ico = document.getElementById('npEyeIcon');
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'bi bi-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'bi bi-eye';
            }
        }

        // ── New parent form: basic client-side validation ──────────
        document.getElementById('newParentForm')?.addEventListener('submit', function(e) {
            const name = this.np_name.value.trim();
            const email = this.np_email.value.trim();
            const pass = this.np_password.value;
            let errs = [];
            if (!name) errs.push('{{ __('app.parent_name_required') }}');
            if (!email) errs.push('{{ __('app.parent_email_required') }}');
            if (pass.length < 8) errs.push('{{ __('app.password_rules_length') }}');
            if (errs.length) {
                e.preventDefault();
                alert(errs.join('\n'));
            }
        });

        // ── Parent/counselor live search ───────────────────────────
        const searchUrl = "{{ route('counselor.students.search-parents') }}";
        let searchTimer = null;

        function setupSearch(inputId, resultsId, role, selectFn) {
            const input = document.getElementById(inputId);
            const results = document.getElementById(resultsId);

            input.addEventListener('input', () => {
                clearTimeout(searchTimer);
                const q = input.value.trim();
                if (!q) {
                    results.classList.remove('open');
                    return;
                }
                searchTimer = setTimeout(() => fetchUsers(q, role, results, selectFn), 300);
            });

            document.addEventListener('click', e => {
                if (!input.contains(e.target) && !results.contains(e.target)) {
                    results.classList.remove('open');
                }
            });
        }

        async function fetchUsers(q, role, resultsEl, selectFn) {
            const res = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}&role=${role}`);
            const data = await res.json();
            if (!data.length) {
                resultsEl.innerHTML =
                    '<div class="sp-result-item" style="color:var(--ink-3);cursor:default"> {{ __('app.no_parents_found') }}  </div>';
            } else {
                resultsEl.innerHTML = data.map(u => `
      <div class="sp-result-item" onclick='${selectFn}(${JSON.stringify(u)})'>
        <div class="rel-avatar-sm" style="background:var(--surface-2);color:var(--ink-2);width:28px;height:28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem">
          ${u.name.charAt(0)}
        </div>
        <div>
          <div class="sp-result-name">${u.name}</div>
          <div class="sp-result-email">${u.email}</div>
        </div>
      </div>`).join('');
            }
            resultsEl.classList.add('open');
        }

        // ── Parent selection ───────────────────────────────────────
        function selectParent(u) {
            document.getElementById('attachParentId').value = u.id;
            document.getElementById('selectedParentName').textContent = u.name;
            document.getElementById('selectedParentEmail').textContent = u.email;
            document.getElementById('selectedParentInitial').textContent = u.name.charAt(0);
            document.getElementById('attachParentForm').style.display = 'block';
            document.getElementById('parentResults').classList.remove('open');
            document.getElementById('parentSearch').value = '';
        }

        function clearParentSelection() {
            document.getElementById('attachParentForm').style.display = 'none';
            document.getElementById('attachParentId').value = '';
        }

        // ── Counselor selection ────────────────────────────────────
        function selectCounselor(u) {
            document.getElementById('attachCounselorId').value = u.id;
            document.getElementById('selectedCounselorName').textContent = u.name;
            document.getElementById('selectedCounselorEmail').textContent = u.email;
            document.getElementById('selectedCounselorInitial').textContent = u.name.charAt(0);
            document.getElementById('attachCounselorForm').style.display = 'block';
            document.getElementById('counselorResults').classList.remove('open');
            document.getElementById('counselorSearch').value = '';
        }

        function clearCounselorSelection() {
            document.getElementById('attachCounselorForm').style.display = 'none';
            document.getElementById('attachCounselorId').value = '';
        }

        // Init searches
        setupSearch('parentSearch', 'parentResults', 'parent', 'selectParent');
        setupSearch('counselorSearch', 'counselorResults', 'counselor', 'selectCounselor');

        // Auto-open relations tab if redirected with #relations hash
        if (window.location.hash === '#relations') {
            document.querySelectorAll('.sp-tab')[3].click();
        }
    </script>
@endsection
