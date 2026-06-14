@extends('layouts.app')
@section('title', $cinema->name)
@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('cinemas.index') }}" style="color:#a78bfa;">Кинотеатры</a></li>
                <li class="breadcrumb-item active text-muted">{{ $cinema->name }}</li>
            </ol>
        </nav>
        <h1 class="fw-bold mb-1" style="font-size:1.75rem;">{{ $cinema->name }}</h1>
        <p class="text-muted mb-0 small"><i class="bi bi-geo-alt me-1" style="color:#a78bfa;"></i>{{ $cinema->address }}, {{ $cinema->city }}</p>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Сеансы -->
            <div class="col-lg-8">
                <h4 class="fw-bold mb-4" style="font-size:1.2rem;">
                    <span style="display:inline-block;width:4px;height:20px;background:var(--k-purple);border-radius:2px;margin-right:10px;vertical-align:middle;"></span>
                    Ближайшие сеансы
                </h4>
                @if($sessions->isEmpty())
                    <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Сеансов пока нет.</div>
                @else
                    @foreach($sessions as $date => $daySessions)
                        <h6 class="fw-semibold text-muted mb-3 mt-4" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;">
                            {{ \Carbon\Carbon::parse($date)->locale('ru')->isoFormat('D MMMM, dddd') }}
                        </h6>
                        @foreach($daySessions->groupBy('movie_id') as $movieSessions)
                            @php $movie = $movieSessions->first()->movie; @endphp
                            <div class="card mb-3">
                                <div class="card-body p-3 d-flex gap-3 align-items-start">
                                    <a href="{{ route('movies.show', $movie) }}" class="flex-shrink-0">
                                        <div class="rounded-2 overflow-hidden" style="width:60px;height:84px;background:var(--k-surface2);">
                                            @if($movie->poster)
                                                <img src="{{ asset('storage/'.$movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="">
                                            @endif
                                        </div>
                                    </a>
                                    <div class="flex-grow-1">
                                        <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none">
                                            <h6 class="fw-bold mb-2" style="color:var(--k-text);">{{ $movie->title }}</h6>
                                        </a>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($movieSessions as $session)
                                                <div class="session-tile" style="min-width:100px;">
                                                    <div class="fw-bold" style="font-size:1rem;color:#fff;">{{ $session->start_time->format('H:i') }}</div>
                                                    <div class="text-muted" style="font-size:.68rem;">{{ $session->hall->name }}</div>
                                                    <div class="badge my-1" style="background:rgba(124,58,237,.25);color:#a78bfa;font-size:.62rem;">{{ $session->format }}</div>
                                                    <div style="color:#a78bfa;font-size:.72rem;font-weight:600;margin-bottom:.35rem;">от {{ number_format($session->price_standard, 0, ',', ' ') }} ₽</div>
                                                    @auth
                                                        <a href="{{ route('booking.seats', $session) }}" class="btn btn-danger btn-sm w-100" style="font-size:.68rem;padding:.25rem;">Выбрать</a>
                                                    @else
                                                        <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm w-100" style="font-size:.68rem;padding:.25rem;">Войти</a>
                                                    @endauth
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                @endif
            </div>

            <!-- Информация + залы -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header py-3 px-4"><h6 class="fw-bold mb-0">Информация</h6></div>
                    <div class="card-body p-4">
                        @if($cinema->phone)
                            <p class="small mb-2"><i class="bi bi-telephone me-2" style="color:#a78bfa;"></i>{{ $cinema->phone }}</p>
                        @endif
                        @if($cinema->email)
                            <p class="small mb-2"><i class="bi bi-envelope me-2" style="color:#a78bfa;"></i>{{ $cinema->email }}</p>
                        @endif
                        @if($cinema->description)
                            <p class="small text-muted mb-0">{{ $cinema->description }}</p>
                        @endif
                    </div>
                </div>
                <div class="card">
                    <div class="card-header py-3 px-4"><h6 class="fw-bold mb-0">Залы</h6></div>
                    <div class="card-body p-4">
                        @foreach($cinema->halls as $hall)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="fw-semibold small">{{ $hall->name }}</span>
                                    <span class="badge ms-1" style="background:rgba(124,58,237,.2);color:#a78bfa;font-size:.65rem;">{{ $hall->type_label }}</span>
                                </div>
                                <span class="text-muted small">{{ $hall->capacity }} мест</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
