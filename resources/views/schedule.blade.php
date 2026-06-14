@extends('layouts.app')
@section('title', 'Расписание сеансов')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="fw-bold mb-0" style="font-size:1.75rem;">Расписание сеансов</h1>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">

        <!-- Фильтры -->
        <form method="GET" class="card p-4 mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Дата</label>
                    <input type="date" name="date" class="form-control" value="{{ $date }}"
                           min="{{ now()->toDateString() }}" max="{{ now()->addDays(14)->toDateString() }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Кинотеатр</label>
                    <select name="cinema_id" class="form-select">
                        <option value="">Все кинотеатры</option>
                        @foreach($cinemas as $cinema)
                            <option value="{{ $cinema->id }}" {{ $cinemaId == $cinema->id ? 'selected' : '' }}>{{ $cinema->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100"><i class="bi bi-search me-1"></i>Найти сеансы</button>
                </div>
            </div>
        </form>

        <!-- Быстрый выбор дня -->
        <div class="d-flex gap-2 mb-5 flex-wrap">
            @for($i = 0; $i < 7; $i++)
                @php $d = now()->addDays($i)->toDateString(); @endphp
                <a href="{{ route('schedule', array_merge(request()->query(), ['date' => $d])) }}"
                   class="btn btn-sm {{ $date === $d ? 'btn-danger' : 'btn-outline-danger' }}"
                   style="border-radius:20px;font-size:.8rem;padding:.35rem .9rem;">
                    {{ $i === 0 ? 'Сегодня' : ($i === 1 ? 'Завтра' : \Carbon\Carbon::parse($d)->locale('ru')->isoFormat('dd, D MMM')) }}
                </a>
            @endfor
        </div>

        @if($sessions->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar-x" style="font-size:3rem;color:var(--k-muted);"></i>
                <p class="text-muted mt-3">На выбранную дату сеансов нет.</p>
            </div>
        @else
            @foreach($sessions as $movieId => $movieSessions)
                @php $movie = $movieSessions->first()->movie; @endphp
                <div class="card mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-4" style="flex-wrap:wrap;">
                            <!-- Постер (увеличен) -->
                            <a href="{{ route('movies.show', $movie) }}" class="flex-shrink-0 text-decoration-none">
                                <div class="rounded-3 overflow-hidden" style="width:110px;height:155px;background:var(--k-surface2);">
                                    @if($movie->poster)
                                        <img src="{{ asset('storage/'.$movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="{{ $movie->title }}">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-film" style="font-size:2rem;color:var(--k-muted);"></i>
                                        </div>
                                    @endif
                                </div>
                            </a>

                            <!-- Инфо + сеансы -->
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-2">
                                    <div>
                                        <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none">
                                            <h5 class="fw-bold mb-1" style="color:var(--k-text);">{{ $movie->title }}</h5>
                                        </a>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="text-muted small"><i class="bi bi-clock me-1"></i>{{ $movie->duration_formatted }}</span>
                                            <span class="badge" style="background:rgba(255,255,255,.08);color:var(--k-muted);font-size:.7rem;">{{ $movie->age_rating }}</span>
                                            @foreach($movie->genres->take(3) as $g)
                                                <span class="genre-pill" style="font-size:.68rem;padding:.15rem .55rem;">{{ $g->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    @if($movie->rating > 0)
                                        <span class="rating-badge"><i class="bi bi-star-fill me-1"></i>{{ number_format($movie->rating,1) }}</span>
                                    @endif
                                </div>

                                <!-- Тайлы сеансов -->
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    @foreach($movieSessions as $session)
                                        <div class="session-tile" style="min-width:120px;">
                                            <div class="fw-bold" style="font-size:1.1rem;color:#fff;">{{ $session->start_time->format('H:i') }}</div>
                                            <div class="text-muted" style="font-size:.7rem;">{{ $session->hall->cinema->name }}</div>
                                            <div class="d-flex gap-1 justify-content-center my-1">
                                                <span class="badge" style="background:rgba(124,58,237,.25);color:#a78bfa;font-size:.62rem;">{{ $session->format }}</span>
                                                <span class="badge" style="background:rgba(255,255,255,.08);color:var(--k-muted);font-size:.62rem;">{{ $session->language }}</span>
                                            </div>
                                            <div style="color:#a78bfa;font-size:.75rem;font-weight:600;margin-bottom:.4rem;">от {{ number_format($session->price_standard, 0, ',', ' ') }} ₽</div>
                                            @auth
                                                <a href="{{ route('booking.seats', $session) }}" class="btn btn-danger btn-sm w-100" style="font-size:.72rem;padding:.3rem;">Купить</a>
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm w-100" style="font-size:.72rem;padding:.3rem;">Войти</a>
                                            @endauth
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
