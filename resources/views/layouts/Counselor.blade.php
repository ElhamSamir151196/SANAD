<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.counselor_title') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @if (app()->getLocale() === 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    @endif

    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #1a6b4a 0%, #0d4a8a 100%);
            position: fixed;
            top: 0;
            inset-inline-start: 0;
            /* right في AR ← left في EN */
            padding-top: 20px;
            z-index: 100;
        }

        .sidebar .brand {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            padding: 10px 20px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 10px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 12px 20px;
            border-radius: 10px;
            margin: 3px 10px;
            transition: all 0.2s;
            font-size: .95rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .sidebar .nav-link i {
            margin-left: 8px;
        }

        .main-content {
            margin-inline-start: 240px;
            /* margin-right في AR ← margin-left في EN */
        }

        .topbar {
            background: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .card {
            border: 1px solid #e3eaf3;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .05);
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

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/sanad_logo.png') }}" alt="Sanad"
                style="object-fit:contain; width:100%; max-height:70px; padding: 0 16px;" />
        </div>
        <ul class="nav flex-column px-1">
            {{-- Dashboard --}}
            <li class="nav-item">
                <a href="{{ route('counselor.dashboard') }}"
                    class="nav-link {{ request()->routeIs('counselor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> {{ __('app.dashboard') }}
                </a>
            </li>

            {{--  students  --}}
            <li class="nav-item">
                <a href="{{ route('counselor.students.index') }}"
                    class="nav-link {{ request()->routeIs('counselor.students.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> {{ __('app.students') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('counselor.cases.index') }}"
                    class="nav-link {{ request()->routeIs('counselor.cases.*') ? 'active' : '' }}">
                    <i class="bi bi-folder2-open"></i> {{ __('app.cases') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('counselor.bullying.index') }}"
                    class="nav-link {{ request()->routeIs('counselor.bullying.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-exclamation"></i> {{ __('app.bullying') }}
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('notifications.index') }}"
                    class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                    <i class="bi bi-bell-fill"></i> {{ __('app.notifications') }}
                    @if (auth()->user()->unreadNotifications->count())
                        <span
                            class="badge bg-danger rounded-pill ms-1">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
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

    <!-- Main -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <span class="fw-semibold ">{{ __('app.welcome') }} , {{ auth()->user()->name }} 🌿</span>
            <div class="d-flex align-items-center gap-2">

                {{-- Language Switcher --}}
                <x-language />

            </div>
        </div>

        <div class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i
                        class="bi bi-check-circle-fill me-1"></i> {{ session('success') }} <button type="button"
                        class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show"><i
                        class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }} <button type="button"
                        class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show">{{ session('info') }} <button type="button"
                        class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>

</html>
