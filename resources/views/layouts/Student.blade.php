<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.student_title') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @if(app()->getLocale() === 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @endif

    <style>
        body {
            background: #f0f7ff;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        /* ── Sidebar ── */
        .sidebar {
            min-height: 100vh;
            width: 240px;
            background: linear-gradient(180deg, #6a11cb 0%, #2575fc 100%);
            position: fixed;
            top: 0;
            inset-inline-start: 0;       /* right في AR ← left في EN */
            padding-top: 20px;
            z-index: 100;
        }

        .sidebar .brand {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            text-align: center;
            padding: 10px 20px 25px;
            border-bottom: 1px solid rgba(255,255,255,.2);
            margin-bottom: 10px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,.85);
            padding: 11px 18px;
            border-radius: 10px;
            margin: 3px 8px;
            transition: all .2s;
            font-size: .93rem;
            display: flex;
            align-items: center;
            gap: 10px;                 /* مسافة بين الأيقونة والنص */
            text-decoration: none;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,.18);
            color: #fff;
        }

        /* ── Main content ── */
        .main-content {
            margin-inline-start: 240px; /* margin-right في AR ← margin-left في EN */
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        /* ── Cards ── */
        .card {
            border: 1px solid #dde8f8;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(37,117,252,.07);
        }

         /************ footer_sidebar  ************/
        .footer_sidebar {
            position: absolute;
            bottom: 20px;
            width: 100%;
        }

        .btn-item {
            width: calc(100% - 20px);
            margin: 0 10px;
            padding: 10px 15px;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.85);
            transition: all 0.2s;
        }
      
    </style>
</head>

<body>

    {{-- ── Sidebar ── --}}
    <nav class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/sanad_logo.png') }}"
                 alt="Sanad"
                 style="object-fit:contain; width:100%; max-height:70px; padding: 0 16px;" />
        </div>

        <ul class="nav flex-column px-1">

            {{-- الرئيسية --}}
            <li class="nav-item">
                <a href="{{ route('student.dashboard') }}"
                   class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-heart-fill"></i>
                    <span>{{ __('app.home') }}</span>
                </a>
            </li>

            {{-- محادثة سند (AI Chat) --}}
            <li class="nav-item">
                <a href="{{ route('student.chat.index') }}"
                   class="nav-link {{ request()->routeIs('student.chat.*') ? 'active' : '' }}">
                    <i class="bi bi-robot"></i>
                    <span>{{ __('app.ai_chat') }}</span>
                </a>
            </li>

            {{-- تسجيل مزاجي --}}
            <li class="nav-item">
                <a href="{{ route('student.mood.checkin') }}"
                   class="nav-link {{ request()->routeIs('student.mood.checkin') ? 'active' : '' }}">
                    <i class="bi bi-emoji-smile-fill"></i>
                    <span>{{ __('app.mood_checkin') }}</span>
                </a>
            </li>

            {{-- سجل مزاجي --}}
            <li class="nav-item">
                <a href="{{ route('student.mood.history') }}"
                   class="nav-link {{ request()->routeIs('student.mood.history') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i>
                    <span>{{ __('app.mood_history') }}</span>
                </a>
            </li>

            {{-- الإبلاغ عن تنمر --}}
            <li class="nav-item">
                <a href="{{ route('student.bullying.create') }}"
                   class="nav-link {{ request()->routeIs('student.bullying.create') ? 'active' : '' }}">
                    <i class="bi bi-shield-fill-exclamation"></i>
                    <span>{{ __('app.bullying_reports') }}</span>
                </a>
            </li>

            {{-- طلب مساعدة --}}
            <li class="nav-item">
                <a href="{{ route('student.help.create') }}"
                   class="nav-link {{ request()->routeIs('student.help.create') ? 'active' : '' }}">
                    <i class="bi bi-chat-heart-fill"></i>
                    <span>{{ __('app.request_help') }}</span>
                </a>
            </li>

            {{-- keep calm--}}
            <li class="nav-item">
                <a href="{{ route('student.games.index') }}"
                   class="nav-link {{ request()->routeIs('student.games.index') ? 'active' : '' }}">
                   <i class="bi bi-controller"></i>
                    <span>{{ __('app.keep_calm') }}</span>
                </a>
            </li>

            {{-- keep calm--}}
            <li class="nav-item">
                <a href="{{ route('student.games.index_kid') }}"
                   class="nav-link {{ request()->routeIs('student.games.games.index_kid') ? 'active' : '' }}">
                   <i class="bi bi-controller"></i>
                    <span>{{ __('app.kid_games') }}</span>
                </a>
            </li>

        </ul>
         <ul class="nav flex-column footer_sidebar">
            <li class="nav-item ">
                <a href="{{ route('password.edit') }}"
                    class="nav-link {{ request()->routeIs('password.edit') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock fs-5"></i>
                    <span>  {{ __('app.change_password') }}</span>
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}" class="w-100">
                    @csrf
                    <button type="submit"
                        class="nav-link btn-link d-flex align-items-center gap-2  btn-item text-decoration-none">
                        <i class="bi bi-box-arrow-left fs-5"></i>
                        <span>{{ __('app.logout') }}</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- ── Main content ── --}}
    <div class="main-content">

        {{-- Topbar --}}
        <div class="topbar">
            <span class="fw-semibold">{{ __('app.welcome') }} , {{ auth()->user()->name }} 👋</span>

            <div class="d-flex align-items-center gap-3">

                {{-- Language Switcher --}}
                <x-language />

            </div>
        </div>

        {{-- Flash messages --}}
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    <i class="bi bi-info-circle-fill me-1"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('scripts')

</body>
</html>