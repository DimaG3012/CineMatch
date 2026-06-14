@extends('layouts.app')
@section('title', $movie->title)
@section('content')

<!-- ═══ Banner (чистый, без текста) ══════════════════════ -->
<div class="movie-banner-wrap">
    @if($movie->banner)
        <img src="{{ asset('storage/'.$movie->banner) }}" class="movie-banner-img" alt="{{ $movie->title }}">
    @elseif($movie->poster)
        <img src="{{ asset('storage/'.$movie->poster) }}" class="movie-banner-img" alt="{{ $movie->title }}" style="filter:blur(6px);transform:scale(1.08);object-position:center top;">
    @else
        <div class="movie-banner-fallback"></div>
    @endif
    <div class="movie-banner-gradient"></div>
</div>

<!-- ═══ Контент: постер + инфо + рейтинг ════════════════ -->
<div class="section-dark" style="padding-bottom:4rem;">
    <div class="container">
        <!-- Flex-строка: постер | инфо | рейтинг -->
        <div class="d-flex align-items-start gap-4" style="flex-wrap:wrap;position:relative;">

            <!-- Постер (вылезает на баннер) -->
            <div class="movie-poster-overlap flex-shrink-0">
                @if($movie->poster)
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}">
                @else
                    <div class="poster-placeholder d-flex align-items-center justify-content-center" style="background:var(--k-surface2);">
                        <i class="bi bi-film" style="font-size:3rem;color:var(--k-muted);"></i>
                    </div>
                @endif
            </div>

            <!-- Центр: название, жанры, мета, описание, кнопки -->
            <div class="flex-grow-1" style="padding-top:1.5rem;min-width:220px;">
                <!-- Жанры -->
                <div class="d-flex flex-wrap gap-2 mb-2">
                    @foreach($movie->genres as $genre)
                        <a href="{{ route('movies.index', ['genre'=>$genre->slug]) }}" class="genre-pill" style="font-size:.72rem;">{{ $genre->name }}</a>
                    @endforeach
                </div>
                <!-- Название -->
                <h1 class="fw-bold mb-1" style="font-size:2rem;color:#fff;line-height:1.15;">{{ $movie->title }}</h1>
                @if($movie->original_title)
                    <p class="text-muted mb-3" style="font-size:.85rem;">{{ $movie->original_title }}</p>
                @endif

                <!-- Мета-строка -->
                <div class="d-flex gap-4 flex-wrap mb-4">
                    @if($movie->duration)
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Длительность</div>
                        <div class="fw-semibold" style="font-size:.9rem;">{{ $movie->duration_formatted }}</div>
                    </div>
                    @endif
                    @if($movie->release_year)
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Год</div>
                        <div class="fw-semibold" style="font-size:.9rem;">{{ $movie->release_year }}</div>
                    </div>
                    @endif
                    @if($movie->country)
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Страна</div>
                        <div class="fw-semibold" style="font-size:.9rem;">{{ $movie->country }}</div>
                    </div>
                    @endif
                    @if($movie->director)
                    <div>
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">Режиссёр</div>
                        <div class="fw-semibold" style="font-size:.9rem;">{{ $movie->director }}</div>
                    </div>
                    @endif
                    @if($movie->cast)
                    <div style="max-width:300px;">
                        <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px;">В ролях</div>
                        <div class="fw-semibold" style="font-size:.85rem;">{{ $movie->cast }}</div>
                    </div>
                    @endif
                </div>

                <!-- Описание -->
                <p style="color:#cbd5e1;line-height:1.75;font-size:.95rem;max-width:580px;">{{ $movie->description }}</p>

                <!-- Кнопки -->
                <div class="d-flex gap-2 flex-wrap mt-3">
                    @if($movie->trailer_url)
                        <a href="{{ $movie->trailer_url }}" target="_blank" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-play-circle me-1"></i>Трейлер
                        </a>
                    @endif
                    @auth
                        <form action="{{ route('movies.favorite', $movie) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm {{ $isFavorite ? 'btn-danger' : 'btn-outline-danger' }}">
                                <i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                                {{ $isFavorite ? 'В избранном' : 'В избранное' }}
                            </button>
                        </form>
                    @endauth
                </div>
            </div>

            <!-- Правый угол: рейтинг и возраст -->
            <div class="flex-shrink-0 text-end d-flex flex-column align-items-end gap-2" style="padding-top:1.5rem;">
                @if($movie->rating > 0)
                    <div class="text-center" style="background:rgba(234,179,8,.1);border:1px solid rgba(234,179,8,.3);border-radius:12px;padding:.75rem 1.25rem;min-width:90px;">
                        <div style="font-size:2rem;font-weight:800;color:#fbbf24;line-height:1;">{{ number_format($movie->rating, 1) }}</div>
                        <div style="font-size:.68rem;color:var(--k-muted);margin-top:2px;">{{ $movie->ratings_count }} оценок</div>
                        <div class="d-flex justify-content-center gap-1 mt-1">
                            @for($s=1;$s<=5;$s++)
                                <i class="bi bi-star{{ $movie->rating/2 >= $s ? '-fill' : ($movie->rating/2 >= $s-0.5 ? '-half' : '') }}"
                                   style="font-size:.6rem;color:#fbbf24;"></i>
                            @endfor
                        </div>
                    </div>
                @endif
                <span class="badge" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:var(--k-text);font-size:.9rem;padding:.5rem .9rem;border-radius:10px;">
                    {{ $movie->age_rating }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ═══ Сеансы + Оценка ══════════════════════════════════ -->
<div class="section-darker py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-4" style="font-size:1.25rem;">
                    <span style="display:inline-block;width:4px;height:20px;background:var(--k-purple);border-radius:2px;margin-right:10px;vertical-align:middle;"></span>
                    Расписание сеансов
                </h3>
                @if($sessions->isEmpty())
                    <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Сеансов пока нет. Следите за расписанием.</div>
                @else
                    @foreach($sessions as $date => $daySessions)
                        <h6 class="fw-semibold text-muted mb-3 mt-4" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;">
                            {{ \Carbon\Carbon::parse($date)->locale('ru')->isoFormat('D MMMM, dddd') }}
                        </h6>
                        <div class="sessions-grid mb-2">
                            @foreach($daySessions as $session)
                                <div class="session-tile">
                                    <div class="fw-bold" style="font-size:1.15rem;color:#fff;">{{ $session->start_time->format('H:i') }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">{{ $session->hall->cinema->name }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">{{ $session->hall->name }}</div>
                                    <div class="d-flex gap-1 justify-content-center my-1">
                                        <span class="badge" style="background:rgba(124,58,237,.25);color:#a78bfa;font-size:.65rem;">{{ $session->format }}</span>
                                        <span class="badge" style="background:rgba(255,255,255,.08);color:var(--k-muted);font-size:.65rem;">{{ $session->language }}</span>
                                    </div>
                                    <div class="text-muted mb-2" style="font-size:.75rem;">от {{ number_format($session->price_standard, 0, ',', ' ') }} ₽</div>
                                    @auth
                                        <a href="{{ route('booking.seats', $session) }}" class="btn btn-danger btn-sm w-100" style="font-size:.75rem;padding:.35rem;">Выбрать</a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm w-100" style="font-size:.75rem;padding:.35rem;">Войти</a>
                                    @endauth
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="col-lg-4">
                @auth
                    <div class="card mb-4">
                        <div class="card-header py-3 px-4"><h6 class="fw-bold mb-0">Ваша оценка</h6></div>
                        <div class="card-body p-4">
                            <form action="{{ route('movies.rate', $movie) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label mb-0">Оценка (1–10)</label>
                                        <span class="fw-bold" id="scoreDisplay" style="color:#fbbf24;font-size:1.3rem;">{{ $userRating?->score ?? 5 }}</span>
                                    </div>
                                    <input type="range" name="score" class="form-range" min="1" max="10"
                                        value="{{ $userRating?->score ?? 5 }}" id="scoreRange" style="accent-color:var(--k-purple);">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Отзыв (необязательно)</label>
                                    <textarea name="review" class="form-control" rows="3" placeholder="Поделитесь мнением...">{{ $userRating?->review }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">
                                    {{ $userRating ? 'Обновить оценку' : 'Оценить фильм' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
                @if($movie->ratings->whereNotNull('review')->count())
                    <h6 class="fw-bold mb-3" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;color:var(--k-muted);">Отзывы зрителей</h6>
                    @foreach($movie->ratings->whereNotNull('review')->take(5) as $rating)
                        <div class="card mb-2">
                            <div class="card-body py-3 px-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold" style="font-size:.85rem;">{{ $rating->user->name }}</span>
                                    <span class="rating-badge" style="font-size:.75rem;padding:.15rem .5rem;">{{ $rating->score }}/10</span>
                                </div>
                                <p class="text-muted mb-0" style="font-size:.82rem;">{{ $rating->review }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const range = document.getElementById('scoreRange');
    const disp  = document.getElementById('scoreDisplay');
    if (range && disp) range.addEventListener('input', () => disp.textContent = range.value);
</script>
@endpush
@endsection
