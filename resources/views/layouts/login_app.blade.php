<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sanad – AI Wellbeing Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />

     @if (app()->getLocale() === 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @endif

    <style>
        /* Add any custom styles here */
        .lang-switcher {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 12px 0 18px;
        }

        .lang-btn {
            min-width: 50px;
            height: 32px;

            display: flex;
            align-items: center;
            justify-content: center;

            text-decoration: none;
            font-size: .85rem;
            font-weight: 600;

            border-radius: 20px;

            border: 1px solid #d9e5ef;

            color: #6b7280;
            background: #f8fafc;

            transition: .25s ease;
        }

        .lang-btn:hover {
            color: #24c0b5;
            border-color: #24c0b5;
            background: #eefcfb;
        }

        .lang-btn.active {
            color: #fff;
            border-color: #24c0b5;

            background: linear-gradient(135deg,
                    #38c6b8,
                    #1ea6e6);

            box-shadow: 0 4px 12px rgba(36, 192, 181, .25);
        }
    </style>
</head>

<body>
     <div >
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill "></i> {{ session('success') }}
                     <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

    <div class="page-wrapper">

       
        <!-- ══════════════════════════════ LEFT PANEL ══════════════════════════════ -->
        <div class="left-panel">
            <div class="left-bg"></div>
            <div class="kids-illustration"></div>

            <!-- Floating bubbles -->
            <div class="bubble b1"><i class="bi bi-heart-fill"></i></div>
            <div class="bubble b2"><i class="bi bi-cloud-sun-fill"></i></div>
            <div class="bubble b3"><i class="bi bi-emoji-smile-fill"></i></div>

            <!-- Sanad Logo — top-left -->
            <div class="left-logo">
                <div class="sanad-icon-wrap">
                    <img src="{{ asset('images/sanad_logo.png') }}" alt="Sanad" style="object-fit:contain;" />
                </div>

            </div>

            <!-- Hero content -->
            <div class="left-content">
                <h1 class="hero-title">
                    {{ __('app.supporting_students') }}<br>
                    <span class="hl">{{ __('app.with_ai') }}</span> 🌿
                </h1>
                <p class="hero-desc">
                    {{ __('app.hero_description') }}
                </p>
                <div class="feat-pills">
                    <div class="feat-pill"><i class="bi bi-emoji-smile"></i> {{ __('app.emotional_support') }}</div>
                    <div class="feat-pill"><i class="bi bi-cpu-fill"></i> {{ __('app.smart_ai_insights') }}</div>
                    <div class="feat-pill"><i class="bi bi-shield-lock-fill"></i> {{ __('app.safe_private') }}</div>
                </div>
            </div>

            <!-- Wave SVG (right-side mask) -->
            <div class="left-wave">
                <svg viewBox="0 0 900 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"
                    style="display:block;width:100%;height:60px;">
                    <path d="M0,30 C200,70 500,0 900,35 L900,60 L0,60Z" fill="#eef4fb" />
                </svg>
            </div>
        </div>

        <!-- ══════════════════════════════ RIGHT PANEL ══════════════════════════════ -->
        <div class="right-panel">
            <!-- Login card -->
            <div class="login-card">



                <!-- School badge — top of card -->
                <div class="school-badge">
                    <div class="school-logo-wrap">
                        <!-- ↓ Replace src with {{ asset('images/alforsan-logo.png') }} in Laravel -->
                        <img src="{{ asset('images/logo.jpeg') }}" alt="Al Forsan"
                            style="width:100%;height:100%;object-fit:contain;" />

                        <!-- fallback SVG -->

                    </div>
                    <div class="school-text">
                        <div class="school-name-ar">مدارس الفرسان الأهلية</div>
                        <div class="school-name-en">Al Forsan National Schools</div>
                        <div class="school-slogan">Your Dreams ... Come True</div>
                    </div>
                </div>

                <!-- Language Switcher -->
                <div class="lang-switcher">
                    <a href="{{ route('lang.switch', 'en') }}"
                        class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">
                        EN
                    </a>

                    <a href="{{ route('lang.switch', 'ar') }}"
                        class="lang-btn {{ app()->getLocale() == 'ar' ? 'active' : '' }}">
                        AR
                    </a>
                </div>

                <!-- divider under school badge -->
                <div style="height:1px;background:var(--border);margin:0 0 1.1rem;"></div>

                <!-- Lock icon -->
                <div class="lock-ring">
                    <i class="bi bi-lock-fill"></i>
                </div>

                <h2 class="card-title">{{ __('app.welcome') }} <span class="accent">{{ __('app.with_back') }}</span></h2>
                <p class="card-sub">
                    {{ __('app.login_subtitle1') }}<br>
                    {{ __('app.login_subtitle2') }} 🌿
                </p>



                <!----- form ------->
                @yield('content')
                <!----- end form ------->


                <!-- Divider -->
                <div class="divider">
                    <hr /><i class="bi bi-heart-fill heart"></i>
                    <hr />
                </div>

                <!-- Help -->
                <div class="help-row">
                    {{ __('app.need_help') }}
                    <a href="{{ route('contact') }}">{{ __('app.contact_team') }}</a>
                    <i class="bi bi-headset" style="color:var(--teal);"></i>
                </div>

            </div><!-- /login-card -->
        </div><!-- /right-panel -->
    </div><!-- /page-wrapper -->

    <script>
        /* password toggle */
        function togglePwd() {
            const inp = document.getElementById('password');
            const ico = document.getElementById('eyeIco');
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'bi bi-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'bi bi-eye';
            }
        }

        /* login handler */
        function handleLogin() {
            const uid = document.getElementById('userId').value.trim();
            const pwd = document.getElementById('password').value.trim();
            const btn = document.getElementById('loginBtn');
            const txt = document.getElementById('btnText');
            const ico = document.getElementById('btnIcon');

            if (!uid || !pwd) {
                btn.style.background = 'linear-gradient(90deg,#f87171,#dc2626)';
                txt.textContent = __('app.please_fill_fields');
                ico.className = 'bi bi-exclamation-circle-fill';
                setTimeout(() => {
                    btn.style.background = '';
                    txt.textContent = __('app.login_to_sanad');
                    ico.className = 'bi bi-arrow-right-circle-fill';
                }, 2200);
                return;
            }

            btn.disabled = true;
            txt.textContent = __('app.signing_in');
            ico.className = '';
            ico.innerHTML = '';
            // spinner
            const sp = document.createElement('span');
            sp.className = 'spinner-border spinner-border-sm';
            sp.style.cssText = 'width:1rem;height:1rem;border-width:.15em;position:relative;z-index:1';
            ico.appendChild(sp);

            setTimeout(() => {
                btn.style.background = 'linear-gradient(90deg,#22c55e,#16a34a)';
                btn.style.boxShadow = '0 6px 22px rgba(34,197,94,.4)';
                ico.innerHTML = '';
                ico.className = 'bi bi-check-circle-fill';
                txt.textContent = __('app.wlcome_back');
                btn.disabled = false;
            }, 1800);
        }

        /* input focus accent sync */
        document.querySelectorAll('.field-input').forEach(inp => {
            inp.addEventListener('focus', () => {
                const icon = inp.nextElementSibling;
                if (icon && icon.classList.contains('field-icon')) icon.style.color = 'var(--teal)';
            });
            inp.addEventListener('blur', () => {
                const icon = inp.nextElementSibling;
                if (icon && icon.classList.contains('field-icon')) icon.style.color = '';
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
