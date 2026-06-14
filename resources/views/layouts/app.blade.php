<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CineMatch') — Кино рядом с вами</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body style="display:flex;flex-direction:column;min-height:100vh;">

<!-- ═══ Navbar ═══════════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg navbar-kinolog fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <div style="width:34px;height:34px;background:linear-gradient(135deg,#7c3aed,#3b82f6);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-camera-reels-fill text-white" style="font-size:.9rem;"></i>
            </div>
            <span class="navbar-brand-text">CineMatch</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" style="color:var(--k-muted);">
            <i class="bi bi-list fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3 gap-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Главная</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('movies.*') ? 'active' : '' }}" href="{{ route('movies.index') }}">Фильмы</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('schedule') ? 'active' : '' }}" href="{{ route('schedule') }}">Расписание</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('cinemas.*') ? 'active' : '' }}" href="{{ route('cinemas.index') }}">Кинотеатры</a></li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('recommendations.*') ? 'active' : '' }}" href="{{ route('recommendations.index') }}">
                        <i class="bi bi-stars me-1" style="color:#a78bfa;"></i>Для вас
                    </a>
                </li>
                @endauth
            </ul>
            <form class="d-flex me-3 nav-search" action="{{ route('search') }}" method="GET">
                <div class="input-group input-group-sm">
                    <input class="form-control" type="search" name="q" placeholder="Поиск фильма..." value="{{ request('q') }}" style="width:180px;">
                    <button class="btn" type="submit"><i class="bi bi-search" style="font-size:.8rem;"></i></button>
                </div>
            </form>
            <ul class="navbar-nav gap-1">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Войти</a></li>
                    <li class="nav-item"><a class="btn btn-danger btn-sm px-3" href="{{ route('register') }}">Регистрация</a></li>
                @else
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}" style="color:#fbbf24 !important;">
                                <i class="bi bi-shield-lock me-1"></i>Админ
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                 style="width:30px;height:30px;background:linear-gradient(135deg,#7c3aed,#3b82f6);font-size:.75rem;flex-shrink:0;">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span style="font-size:.88rem;">{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.index') }}"><i class="bi bi-person me-2" style="color:#a78bfa;"></i>Профиль</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.tickets') }}"><i class="bi bi-ticket-perforated me-2" style="color:#a78bfa;"></i>Мои билеты</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.history') }}"><i class="bi bi-clock-history me-2" style="color:#a78bfa;"></i>История</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.favorites') }}"><i class="bi bi-heart me-2" style="color:#a78bfa;"></i>Избранное</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.settings') }}"><i class="bi bi-gear me-2" style="color:var(--k-muted);"></i>Настройки</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit" style="color:#f87171;">
                                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- ═══ Alerts ════════════════════════════════════════════ -->
<div style="margin-top:66px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible alert-bar fade show m-0 rounded-0 px-4 py-2">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible alert-bar fade show m-0 rounded-0 px-4 py-2">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

<!-- ═══ Content ═══════════════════════════════════════════ -->
<main style="flex:1;">
    @yield('content')
</main>

<!-- ═══ Footer ════════════════════════════════════════════ -->
<footer class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:32px;height:32px;background:linear-gradient(135deg,#7c3aed,#3b82f6);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-camera-reels-fill text-white" style="font-size:.8rem;"></i>
                    </div>
                    <span class="fw-bold" style="color:var(--k-text);">CineMatch</span>
                </div>
                <p class="text-muted small">Информационная система для кинотеатров. Подбор мест и персональные рекомендации фильмов.</p>
            </div>
            <div class="col-md-2">
                <h6 class="fw-semibold mb-3" style="color:var(--k-text);">Меню</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('home') }}" class="text-muted text-decoration-none">Главная</a></li>
                    <li class="mb-1"><a href="{{ route('movies.index') }}" class="text-muted text-decoration-none">Фильмы</a></li>
                    <li class="mb-1"><a href="{{ route('schedule') }}" class="text-muted text-decoration-none">Расписание</a></li>
                    <li class="mb-1"><a href="{{ route('cinemas.index') }}" class="text-muted text-decoration-none">Кинотеатры</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-semibold mb-3" style="color:var(--k-text);">Кабинет</h6>
                <ul class="list-unstyled small">
                    @guest
                        <li class="mb-1"><a href="{{ route('login') }}" class="text-muted text-decoration-none">Войти</a></li>
                        <li class="mb-1"><a href="{{ route('register') }}" class="text-muted text-decoration-none">Регистрация</a></li>
                    @else
                        <li class="mb-1"><a href="{{ route('profile.tickets') }}" class="text-muted text-decoration-none">Мои билеты</a></li>
                        <li class="mb-1"><a href="{{ route('recommendations.index') }}" class="text-muted text-decoration-none">Рекомендации</a></li>
                    @endguest
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-semibold mb-3" style="color:var(--k-text);">Контакты</h6>
                <p class="text-muted small mb-1"><i class="bi bi-telephone me-2" style="color:#a78bfa;"></i>+7 (800) 555-35-35</p>
                <p class="text-muted small mb-1"><i class="bi bi-envelope me-2" style="color:#a78bfa;"></i>info@cinematch.ru</p>
            </div>
        </div>
        <hr style="border-color:var(--k-border);margin-top:2rem;">
        <p class="text-muted small text-center mb-0">&copy; {{ date('Y') }} CineMatch — Дипломный проект</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
