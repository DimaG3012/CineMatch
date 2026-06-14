<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Панель управления') — CineMatch Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        .admin-sidebar {
            width: 240px;
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            z-index: 999;
            background: var(--k-surface);
            border-right: 1px solid var(--k-border);
            display: flex;
            flex-direction: column;
            padding: 1.25rem 0;
        }
        .admin-sidebar .sidebar-brand {
            padding: 0 1.25rem 1rem;
            border-bottom: 1px solid var(--k-border);
            margin-bottom: .75rem;
        }
        .admin-sidebar .nav-link {
            color: var(--k-muted);
            font-size: .85rem;
            padding: .5rem 1.25rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: background .15s, color .15s;
            margin: 1px 0;
        }
        .admin-sidebar .nav-link:hover {
            background: var(--k-glass);
            color: var(--k-text);
        }
        .admin-sidebar .nav-link.active {
            background: rgba(124,58,237,.2);
            color: #a78bfa;
            border-right: 3px solid var(--k-purple);
        }
        .admin-sidebar .nav-link i { font-size: .9rem; width: 16px; text-align: center; }
        .admin-content {
            margin-left: 240px;
            min-height: 100vh;
            background: var(--k-bg);
        }
        .admin-topbar {
            background: var(--k-surface);
            border-bottom: 1px solid var(--k-border);
            padding: .75rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="d-flex">
    <!-- ═══ Sidebar ═════════════════════════════════════ -->
    <aside class="admin-sidebar">
        <!-- Brand -->
        <div class="sidebar-brand">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <div style="width:32px;height:32px;background:linear-gradient(135deg,#7c3aed,#3b82f6);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-camera-reels-fill text-white" style="font-size:.8rem;"></i>
                </div>
                <span class="fw-bold" style="color:var(--k-text);">CineMatch</span>
            </a>
            <p class="text-muted mb-0 mt-1" style="font-size:.7rem;letter-spacing:.5px;text-transform:uppercase;">Панель управления</p>
        </div>

        <!-- Nav -->
        <nav class="flex-grow-1">
            @php
                $navItems = [
                    ['route' => 'admin.dashboard',      'icon' => 'bi-speedometer2',  'label' => 'Дашборд'],
                    ['route' => 'admin.movies.*',        'icon' => 'bi-film',          'label' => 'Фильмы',       'href' => 'admin.movies.index'],
                    ['route' => 'admin.cinemas.*',       'icon' => 'bi-building',      'label' => 'Кинотеатры',   'href' => 'admin.cinemas.index'],
                    ['route' => 'admin.halls.*',         'icon' => 'bi-grid-3x3',      'label' => 'Залы',         'href' => 'admin.halls.index'],
                    ['route' => 'admin.sessions.*',      'icon' => 'bi-calendar-event','label' => 'Сеансы',       'href' => 'admin.sessions.index'],
                    ['route' => 'admin.orders.*',        'icon' => 'bi-receipt',       'label' => 'Заказы',       'href' => 'admin.orders.index'],
                    ['route' => 'admin.users.*',         'icon' => 'bi-people',        'label' => 'Пользователи', 'href' => 'admin.users.index'],
                    ['route' => 'admin.genres.*',        'icon' => 'bi-tags',          'label' => 'Жанры',        'href' => 'admin.genres.index'],
                ];
            @endphp
            @foreach($navItems as $item)
                <a href="{{ route($item['href'] ?? $item['route']) }}"
                   class="nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <i class="bi {{ $item['icon'] }}"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <!-- User footer -->
        <div style="padding:.75rem 1.25rem;border-top:1px solid var(--k-border);">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                     style="width:30px;height:30px;background:linear-gradient(135deg,#7c3aed,#3b82f6);font-size:.75rem;">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </div>
                <span class="text-muted" style="font-size:.8rem;flex:1;min-width:0;" class="text-truncate">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Выйти" style="padding:.2rem .5rem;">
                        <i class="bi bi-box-arrow-right" style="font-size:.8rem;"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- ═══ Main content ════════════════════════════════ -->
    <div class="admin-content flex-grow-1">
        <!-- Topbar -->
        <div class="admin-topbar">
            <h6 class="mb-0 fw-semibold" style="color:var(--k-text);">@yield('title', 'Панель управления')</h6>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">{{ now()->locale('ru')->isoFormat('D MMMM YYYY') }}</span>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-danger" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Сайт
                </a>
            </div>
        </div>

        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
