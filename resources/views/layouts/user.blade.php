<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.dashboard')) — {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #1e1b4b;
            --sidebar-hover: #312e81;
            --body-bg: #f8fafc;
        }
        * { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        body { min-height: 100vh; background: var(--body-bg); }

        .sidebar {
            width: 260px; min-height: 100vh; position: fixed;
            top: 0; left: 0; background: var(--sidebar-bg);
            color: #c7d2fe; padding: 0; overflow-y: auto; z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar .brand {
            color: #fff; font-size: 1.3rem; font-weight: 700;
            padding: 1.25rem 1.5rem; display: flex; align-items: center;
            gap: 0.6rem; text-decoration: none;
            background: rgba(0,0,0,0.15);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar .brand i { font-size: 1.5rem; color: #a5b4fc; }
        .sidebar .nav-section {
            padding: 1rem 1.5rem 0.4rem; font-size: 0.72rem;
            text-transform: uppercase; letter-spacing: 1px;
            color: #818cf8; font-weight: 600;
        }
        .sidebar .nav-link {
            color: #c7d2fe; padding: 0.7rem 1.5rem;
            display: flex; align-items: center; gap: 0.75rem;
            font-size: 0.95rem; border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
        .sidebar .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar .nav-link.active {
            background: var(--sidebar-hover); color: #fff;
            border-left-color: #a5b4fc;
        }

        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar {
            background: #fff; border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.75rem; display: flex;
            justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 900;
        }
        .topbar .page-title {
            font-size: 1.15rem; font-weight: 600;
            color: #1e293b; margin: 0;
        }
        .lang-btn { font-size: 0.8rem; padding: 0.3rem 0.7rem; }
        .lang-btn.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
        .user-badge {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.4rem 0.8rem; background: #f1f5f9;
            border-radius: 999px; text-decoration: none;
            color: #1e293b; font-size: 0.9rem; transition: background 0.2s;
        }
        .user-badge:hover { background: #e2e8f0; color: #1e293b; }
        .content-area { padding: 1.75rem; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('user.dashboard') }}" class="brand">
            <i class="bi bi-mortarboard-fill"></i> {{ __('messages.app_name') }}
        </a>

        <div class="nav-section">{{ __('messages.main') }}</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                   href="{{ route('user.dashboard') }}">
                    <i class="bi bi-house"></i> {{ __('messages.dashboard') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.categories.*') ? 'active' : '' }}"
                   href="{{ route('user.categories.index') }}">
                    <i class="bi bi-grid"></i> {{ __('messages.categories') }}
                </a>
            </li>
        </ul>

        <div class="nav-section">{{ __('messages.my_activity') }}</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.progress') ? 'active' : '' }}"
                   href="{{ route('user.progress') }}">
                    <i class="bi bi-graph-up"></i> {{ __('messages.my_progress') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('user.attempts.*') ? 'active' : '' }}"
                   href="{{ route('user.attempts.index') }}">
                    <i class="bi bi-clock-history"></i> {{ __('messages.my_attempts') }}
                </a>
            </li>
        </ul>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">@yield('page_title', __('messages.dashboard'))</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('lang.switch', 'bn') }}" class="btn btn-outline-secondary lang-btn {{ app()->getLocale() === 'bn' ? 'active' : '' }}">{{ __('messages.bangla') }}</a>
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-outline-secondary lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                <div class="dropdown">
                    <a href="#" class="user-badge dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i> {{ __('messages.profile') }}
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i> {{ __('messages.logout') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('scripts')
</body>
</html>