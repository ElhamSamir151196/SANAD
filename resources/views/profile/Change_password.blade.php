{{-- resources/views/profile/change-password.blade.php --}}
{{-- Extend the correct layout based on role --}}
@php
    $layout = match (auth()->user()->role) {
        'counselor' => 'layouts.counselor',
        'parent' => 'layouts.parent',
        'student' => 'layouts.student',
        default => 'layouts.app',
    };
@endphp

@extends($layout)

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

        .pwd-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 20px;
        }

        /* topbar */
        .pwd-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
        }

        .pwd-back {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid #dde5f0;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2d3f53;
            text-decoration: none;
            transition: all .18s;
            flex-shrink: 0;
            box-shadow: 0 1px 3px rgba(13, 27, 42, .06);
        }

        .pwd-back:hover {
            background: #0d1b2a;
            color: #fff;
            border-color: #0d1b2a;
        }

        .pwd-topbar h1 {
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0;
            color: #0d1b2a;
        }

        .pwd-topbar p {
            font-size: .82rem;
            color: #64748b;
            margin: 0;
        }

        /* card */
        .pwd-card {
            background: #fff;
            border: 1px solid #dde5f0;
            border-radius: 20px;
            box-shadow: 0 4px 16px rgba(13, 27, 42, .06);
            overflow: hidden;
        }

        .pwd-card-banner {
            height: 6px;
            background: linear-gradient(90deg, #2563eb 0%, #0d9488 100%);
        }

        .pwd-card-body {
            padding: 32px;
        }

        /* user info row */
        .pwd-user-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #f4f7fb;
            border: 1px solid #dde5f0;
            margin-bottom: 28px;
        }

        .pwd-user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #eff4ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .pwd-user-name {
            font-size: .9rem;
            font-weight: 700;
            color: #0d1b2a;
        }

        .pwd-user-email {
            font-size: .78rem;
            color: #64748b;
        }

        .pwd-user-role {
            margin-right: auto;
            font-size: .7rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            background: #eff4ff;
            color: #2563eb;
        }

        /* divider label */
        .pwd-section-label {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 16px;
        }

        /* field */
        .pwd-field {
            margin-bottom: 18px;
        }

        .pwd-label {
            display: block;
            font-size: .78rem;
            font-weight: 700;
            color: #2d3f53;
            margin-bottom: 6px;
        }

        .pwd-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .pwd-input-wrap .pwd-icon {
            position: absolute;
            right: 13px;
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
        }

        .pwd-input {
            width: 100%;
            padding: 11px 40px 11px 42px;
            border: 1.5px solid #dde5f0;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .88rem;
            color: #0d1b2a;
            background: #f4f7fb;
            outline: none;
            transition: border-color .18s, background .18s, box-shadow .18s;
            direction: ltr;
            text-align: left;
        }

        .pwd-input:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .pwd-input.is-error {
            border-color: #e11d48;
            background: #fff1f4;
        }

        .pwd-input.is-success {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        .pwd-eye {
            position: absolute;
            left: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: #94a3b8;
            font-size: 15px;
            padding: 4px;
            transition: color .15s;
        }

        .pwd-eye:hover {
            color: #2563eb;
        }

        /* strength meter */
        .pwd-strength-bar {
            height: 4px;
            border-radius: 4px;
            background: #f0f4f8;
            margin-top: 8px;
            overflow: hidden;
        }

        .pwd-strength-fill {
            height: 100%;
            border-radius: 4px;
            width: 0%;
            transition: width .3s, background .3s;
        }

        .pwd-strength-label {
            font-size: .7rem;
            color: #94a3b8;
            margin-top: 4px;
            min-height: 14px;
        }

        /* rules checklist */
        .pwd-rules {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            margin-top: 10px;
        }

        .pwd-rule {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .75rem;
            color: #94a3b8;
            transition: color .2s;
        }

        .pwd-rule i {
            font-size: 12px;
            transition: color .2s;
        }

        .pwd-rule.met {
            color: #16a34a;
        }

        .pwd-rule.met i {
            color: #16a34a;
        }

        /* field error */
        .pwd-error {
            font-size: .74rem;
            color: #e11d48;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* flash */
        .pwd-flash {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: .84rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .pwd-flash.success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .pwd-flash.error {
            background: #fff1f4;
            color: #e11d48;
            border: 1px solid #fecdd3;
        }

        /* submit btn */
        .pwd-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2563eb, #0d9488);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .92rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: filter .18s, transform .15s, box-shadow .18s;
            box-shadow: 0 3px 14px rgba(37, 99, 235, .22);
            margin-top: 4px;
        }

        .pwd-submit:hover {
            filter: brightness(1.07);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, .28);
        }

        .pwd-submit:active {
            transform: translateY(0);
        }

        .pwd-submit:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
            filter: none;
        }

        /* tip box */
        .pwd-tip {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            margin-top: 20px;
            font-size: .78rem;
            color: #92400e;
            line-height: 1.5;
        }

        .pwd-tip i {
            font-size: 15px;
            color: #d97706;
            flex-shrink: 0;
            margin-top: 1px;
        }
    </style>

    <div class="pwd-wrap">

        {{-- topbar --}}
        <div class="pwd-topbar">
            <a href="javascript:history.back()" class="pwd-back">
                <i class="bi bi-arrow-right"></i>
            </a>
            <div>
                <h1>{{ __('app.active_students') }}  </h1>
                <p>{{ __('app.choose_strong_password') }}  </p>
            </div>
        </div>

        {{-- flash --}}
        @if (session('success'))
            <div class="pwd-flash success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="pwd-flash error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="pwd-card">
            <div class="pwd-card-banner"></div>
            <div class="pwd-card-body">

                {{-- user info --}}
                <div class="pwd-user-row">
                    <div class="pwd-user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
                    <div>
                        <div class="pwd-user-name">{{ auth()->user()->name }}</div>
                        <div class="pwd-user-email">{{ auth()->user()->email }}</div>
                    </div>
                    <span class="pwd-user-role">
                        @php
                            $roleLabel = match (auth()->user()->role) {
                                'counselor' => __('app.counselor'),
                                'parent' => __('app.parent'),
                                'student' => __('app.student'),
                                default => auth()->user()->role,
                            };
                        @endphp
                        {{ $roleLabel }}
                    </span>
                </div>

                <div class="pwd-section-label"> {{ __('app.update_password') }} </div>

                <form method="POST" action="{{ route('password.update') }}" id="pwdForm">
                    @csrf
                    @method('PUT')

                    {{-- current password --}}
                    <div class="pwd-field">
                        <label class="pwd-label" for="current_password">
                            {{ __('app.current_password') }}
                        </label>
                        <div class="pwd-input-wrap">
                            <i class="bi bi-lock pwd-icon"></i>
                            <input type="password" id="current_password" name="current_password"
                                class="pwd-input {{ $errors->has('current_password') ? 'is-error' : '' }}"
                                placeholder=" {{ __('app.current_password_placeholder') }}" autocomplete="current-password" required>
                            <button type="button" class="pwd-eye" onclick="togglePwd('current_password','eyeCurrent')">
                                <i class="bi bi-eye" id="eyeCurrent"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="pwd-error"><i class="bi bi-x-circle-fill"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- new password --}}
                    <div class="pwd-field">
                        <label class="pwd-label" for="password">
                            {{ __('app.new_password') }}
                        </label>
                        <div class="pwd-input-wrap">
                            <i class="bi bi-shield-lock pwd-icon"></i>
                            <input type="password" id="password" name="password"
                                class="pwd-input {{ $errors->has('password') ? 'is-error' : '' }}"
                                placeholder=" {{ __('app.new_password_placeholder') }}" autocomplete="new-password"
                                oninput="checkStrength(this.value)" required>
                            <button type="button" class="pwd-eye" onclick="togglePwd('password','eyeNew')">
                                <i class="bi bi-eye" id="eyeNew"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="pwd-error"><i class="bi bi-x-circle-fill"></i>{{ $message }}</div>
                        @enderror

                        {{-- strength meter --}}
                        <div class="pwd-strength-bar">
                            <div class="pwd-strength-fill" id="strengthFill"></div>
                        </div>
                        <div class="pwd-strength-label" id="strengthLabel"></div>

                        {{-- rules --}}
                        <div class="pwd-rules">
                            <div class="pwd-rule" id="rule-length">
                                <i class="bi bi-circle"></i> {{ __('app.password_rules_length') }}
                            </div>
                            <div class="pwd-rule" id="rule-upper">
                                <i class="bi bi-circle"></i> {{ __('app.password_rules_upper') }}
                            </div>
                            <div class="pwd-rule" id="rule-number">
                                <i class="bi bi-circle"></i> {{ __('app.password_rules_number') }}
                            </div>
                            <div class="pwd-rule" id="rule-special">
                                <i class="bi bi-circle"></i> {{ __('app.password_rules_special') }}
                            </div>
                        </div>
                    </div>

                    {{-- confirm password --}}
                    <div class="pwd-field">
                        <label class="pwd-label" for="password_confirmation">
                            {{ __('app.confirm_password') }}
                        </label>
                        <div class="pwd-input-wrap">
                            <i class="bi bi-shield-check pwd-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="pwd-input {{ $errors->has('password_confirmation') ? 'is-error' : '' }}"
                                placeholder=" {{ __('app.confirm_password_placeholder') }}" autocomplete="new-password"
                                oninput="checkMatch()" required>
                            <button type="button" class="pwd-eye"
                                onclick="togglePwd('password_confirmation','eyeConfirm')">
                                <i class="bi bi-eye" id="eyeConfirm"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="pwd-error"><i class="bi bi-x-circle-fill"></i>{{ $message }}</div>
                        @enderror
                        <div class="pwd-error" id="matchError" style="display:none">
                            <i class="bi bi-x-circle-fill"></i> {{ __('app.passwords_not_match') }}
                        </div>
                    </div>

                    <button type="submit" class="pwd-submit" id="submitBtn">
                        <i class="bi bi-shield-lock-fill"></i>
                        {{ __('app.save_password') }}
                    </button>
                </form>

                {{-- tip --}}
                <div class="pwd-tip">
                    <i class="bi bi-lightbulb-fill"></i>
                    <span>
                        {{ __('app.password_tip') }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    <script>
        // ── toggle password visibility ────────────────────────────
        function togglePwd(inputId, iconId) {
            const inp = document.getElementById(inputId);
            const ico = document.getElementById(iconId);
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'bi bi-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'bi bi-eye';
            }
        }

        // ── strength meter ─────────────────────────────────────────
        function checkStrength(val) {
            const rules = {
                length: val.length >= 8,
                upper: /[A-Z]/.test(val),
                number: /[0-9]/.test(val),
                special: /[!@#$%^&*(),.?":{}|<>_\-]/.test(val),
            };

            // update rule UI
            const labels = {
                length: 'rule-length',
                upper: 'rule-upper',
                number: 'rule-number',
                special: 'rule-special'
            };
            Object.entries(rules).forEach(([key, met]) => {
                const el = document.getElementById(labels[key]);
                el.classList.toggle('met', met);
                el.querySelector('i').className = met ? 'bi bi-check-circle-fill' : 'bi bi-circle';
            });

            const score = Object.values(rules).filter(Boolean).length;
            const fill = document.getElementById('strengthFill');
            const label = document.getElementById('strengthLabel');

            const levels = [{
                    pct: '0%',
                    color: '#e11d48',
                    text: ''
                },
                {
                    pct: '25%',
                    color: '#e11d48',
                    text: '{{ __('app.weak') }}'
                },
                {
                    pct: '50%',
                    color: '#f59e0b',
                    text: '{{ __('app.medium') }}'
                },
                {
                    pct: '75%',
                    color: '#3b82f6',
                    text: '{{ __('app.good') }}'
                },
                {
                    pct: '100%',
                    color: '#16a34a',
                    text: '{{ __('app.strong') }}'
                },
            ];
            fill.style.width = levels[score].pct;
            fill.style.background = levels[score].color;
            label.textContent = levels[score].text;
            label.style.color = levels[score].color;

            checkMatch();
        }

        // ── match check ────────────────────────────────────────────
        function checkMatch() {
            const pwd = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const err = document.getElementById('matchError');
            const inp = document.getElementById('password_confirmation');
            if (!confirm) {
                err.style.display = 'none';
                inp.classList.remove('is-error', 'is-success');
                return;
            }
            const match = pwd === confirm;
            err.style.display = match ? 'none' : 'flex';
            inp.classList.toggle('is-error', !match);
            inp.classList.toggle('is-success', match);
        }

        // ── block submit if mismatch ───────────────────────────────
        document.getElementById('pwdForm').addEventListener('submit', function(e) {
            const pwd = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            if (pwd !== confirm) {
                e.preventDefault();
            }
        });
    </script>
@endsection
