@extends('layouts.app')
@section('title', 'Главная')
@section('content')

@php $featured = $nowShowing->first(); @endphp

<!-- ═══ Hero Banner ═══════════════════════════════════════ -->
<div class="hero-banner">
    <!-- Background image -->
    <div class="hero-banner-bg" style="
        @if($featured && $featured->banner)
            background-image: url('{{ asset('storage/'.$featured->banner) }}');
        @elseif($featured && $featured->poster)
            background-image: url('{{ asset('storage/'.$featured->poster) }}');
            filter: blur(4px); transform: scale(1.08);
        @else
            background: linear-gradient(135deg, #1e2736 0%, #0d1117 100%);
        @endif
    "></div>
    <div class="hero-banner-overlay"></div>

    <div class="hero-banner-content">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-7">
                    @if($featured)
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge" style="background:rgba(124,58,237,.3);border:1px solid rgba(124,58,237,.5);color:#c4b5fd;padding:.4rem .8rem;">
                                <i class="bi bi-circle-fill me-1" style="font-size:.4rem;vertical-align:middle;color:#7c3aed;"></i>Сейчас в кино
                            </span>
                            @foreach($featured->genres->take(3) as $g)
                                <span class="genre-pill">{{ $g->name }}</span>
                            @endforeach
                        </div>
                        <h1 class="fw-bold mb-2" style="font-size:2.8rem;line-height:1.1;color:#fff;text-shadow:0 2px 20px rgba(0,0,0,.8);">
                            {{ $featured->title }}
                        </h1>
                        @if($featured->original_title)
                            <p style="color:var(--k-muted);font-size:.9rem;margin-bottom:.75rem;">{{ $featured->original_title }}</p>
                        @endif
                        <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                            @if($featured->rating > 0)
                                <span class="rating-badge"><i class="bi bi-star-fill me-1"></i>{{ number_format($featured->rating, 1) }}</span>
                            @endif
                            <span style="color:var(--k-muted);font-size:.85rem;"><i class="bi bi-clock me-1"></i>{{ $featured->duration_formatted }}</span>
                            <span style="color:var(--k-muted);font-size:.85rem;">{{ $featured->age_rating }}</span>
                            @if($featured->release_year)
                                <span style="color:var(--k-muted);font-size:.85rem;">{{ $featured->release_year }}</span>
                            @endif
                        </div>
                        <p style="color:#cbd5e1;max-width:520px;line-height:1.65;margin-bottom:1.75rem;">
                            {{ Str::limit($featured->description, 220) }}
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('movies.show', $featured) }}" class="btn btn-danger btn-lg px-4">
                                <i class="bi bi-play-fill me-1"></i>Смотреть сеансы
                            </a>
                            <a href="{{ route('movies.index') }}" class="btn btn-outline-light btn-lg px-4">
                                Все фильмы
                            </a>
                        </div>
                    @else
                        <h1 class="fw-bold display-4 mb-3" style="color:#fff;">Лучшее кино — рядом</h1>
                        <p style="color:#cbd5e1;font-size:1.1rem;margin-bottom:1.5rem;">Выбирайте места, бронируйте билеты и получайте персональные рекомендации.</p>
                        <a href="{{ route('movies.index') }}" class="btn btn-danger btn-lg px-4">Смотреть фильмы</a>
                    @endif
                </div>

                <!-- Dots navigator if multiple movies -->
                @if($nowShowing->count() > 1)
                <div class="col-lg-5 d-none d-lg-flex align-items-end justify-content-end pb-2">
                    <div class="d-flex flex-column gap-2">
                        @foreach($nowShowing->take(5) as $i => $m)
                            <a href="{{ route('movies.show', $m) }}"
                               class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none"
                               style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);transition:background .2s;max-width:240px;">
                                <div class="rounded-2 overflow-hidden flex-shrink-0" style="width:40px;height:56px;background:#1e2736;">
                                    @if($m->poster)
                                        <img src="{{ asset('storage/'.$m->poster) }}" class="w-100 h-100 object-fit-cover" alt="">
                                    @endif
                                </div>
                                <div class="overflow-hidden">
                                    <p class="mb-0 text-truncate fw-semibold" style="font-size:.8rem;color:#e2e8f0;">{{ $m->title }}</p>
                                    @if($m->rating > 0)
                                        <span style="font-size:.72rem;color:#fbbf24;"><i class="bi bi-star-fill me-1"></i>{{ number_format($m->rating,1) }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ═══ Genre filter ══════════════════════════════════════ -->
<div style="background:var(--k-surface);border-bottom:1px solid var(--k-border);padding:.875rem 0;">
    <div class="container">
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <span class="text-muted me-1" style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Жанры</span>
            @foreach($genres as $genre)
                <a href="{{ route('movies.index', ['genre' => $genre->slug]) }}" class="genre-pill">{{ $genre->name }}</a>
            @endforeach
        </div>
    </div>
</div>

<!-- ═══ Now Showing ═══════════════════════════════════════ -->
@if($nowShowing->count())
<section class="py-5 section-dark">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0" style="font-size:1.5rem;">
                <span style="display:inline-block;width:4px;height:24px;background:var(--k-purple);border-radius:2px;margin-right:12px;vertical-align:middle;"></span>
                Сейчас в кино
            </h2>
            <a href="{{ route('movies.index', ['status' => 'now_showing']) }}" class="btn btn-outline-danger btn-sm">Все фильмы</a>
        </div>
        <div class="row row-cols-2 row-cols-md-4 g-4">
            @foreach($nowShowing as $movie)
                <div class="col">@include('partials.movie-card', ['movie' => $movie])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ═══ Coming Soon ═══════════════════════════════════════ -->
@if($comingSoon->count())
<section class="py-5 section-darker">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0" style="font-size:1.5rem;">
                <span style="display:inline-block;width:4px;height:24px;background:#f59e0b;border-radius:2px;margin-right:12px;vertical-align:middle;"></span>
                Скоро в кино
            </h2>
            <a href="{{ route('movies.index', ['status' => 'coming_soon']) }}" class="btn btn-outline-danger btn-sm">Все анонсы</a>
        </div>
        <div class="row row-cols-2 row-cols-md-3 g-4">
            @foreach($comingSoon as $movie)
                <div class="col">@include('partials.movie-card', ['movie' => $movie])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ═══ Cinemas ═══════════════════════════════════════════ -->
@if($cinemas->count())
<section class="py-5 section-dark">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0" style="font-size:1.5rem;">
                <span style="display:inline-block;width:4px;height:24px;background:#3b82f6;border-radius:2px;margin-right:12px;vertical-align:middle;"></span>
                Наши кинотеатры
            </h2>
            <a href="{{ route('cinemas.index') }}" class="btn btn-outline-danger btn-sm">Все кинотеатры</a>
        </div>
        <div class="row g-4">
            @foreach($cinemas as $cinema)
                <div class="col-md-4">
                    <div class="card h-100 overflow-hidden" style="transition:border-color .2s;">
                        <div style="height:180px;overflow:hidden;background:var(--k-surface2);">
                            @if($cinema->image)
                                <img src="{{ asset('storage/'.$cinema->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $cinema->name }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-building" style="font-size:3rem;color:var(--k-muted);"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-1">{{ $cinema->name }}</h5>
                            <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1" style="color:#a78bfa;"></i>{{ $cinema->address }}, {{ $cinema->city }}</p>
                            @if($cinema->phone)
                                <p class="text-muted small mb-0"><i class="bi bi-telephone me-1" style="color:#a78bfa;"></i>{{ $cinema->phone }}</p>
                            @endif
                        </div>
                        <div class="card-footer p-4 pt-0">
                            <a href="{{ route('cinemas.show', $cinema) }}" class="btn btn-outline-danger btn-sm w-100">Расписание</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ═══ CTA ════════════════════════════════════════════════ -->
@guest
<section class="py-5 section-darker">
    <div class="container">
        <div class="text-center py-4" style="max-width:600px;margin:0 auto;">
            <div style="width:64px;height:64px;background:linear-gradient(135deg,#7c3aed,#3b82f6);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
                <i class="bi bi-stars text-white fs-3"></i>
            </div>
            <h3 class="fw-bold mb-3">Персональные рекомендации для вас</h3>
            <p class="text-muted mb-4">Система анализирует историю ваших просмотров и подбирает фильмы по вашему вкусу.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-danger btn-lg px-5">Создать аккаунт</a>
                <a href="{{ route('login') }}" class="btn btn-outline-danger btn-lg px-5">Войти</a>
            </div>
        </div>
    </div>
</section>
@endguest

@endsection
