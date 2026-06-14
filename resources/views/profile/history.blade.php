@extends('layouts.app')
@section('title', 'История просмотров')
@section('content')

<div class="page-header">
    <div class="container"><h1 class="fw-bold mb-0" style="font-size:1.75rem;">История просмотров</h1></div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">@include('partials.profile-menu')</div>
            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="text-muted mb-0 small">Фильмы, которые вы смотрели</p>
                    <a href="{{ route('recommendations.index') }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-stars me-1"></i>Рекомендации
                    </a>
                </div>
                @if($history->isEmpty())
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-clock-history" style="font-size:2.5rem;color:var(--k-muted);"></i>
                            <p class="text-muted mt-3 mb-0">История просмотров пуста. Начните смотреть фильмы!</p>
                        </div>
                    </div>
                @else
                    <div class="row row-cols-2 row-cols-md-4 g-3">
                        @foreach($history as $item)
                            <div class="col">
                                <div class="card h-100 movie-card overflow-hidden">
                                    <a href="{{ route('movies.show', $item->movie) }}" class="text-decoration-none d-block" style="height:220px;">
                                        @if($item->movie->poster)
                                            <img src="{{ asset('storage/'.$item->movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->movie->title }}">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:var(--k-surface2);">
                                                <i class="bi bi-film" style="font-size:2.5rem;color:var(--k-muted);"></i>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="card-body p-3">
                                        <a href="{{ route('movies.show', $item->movie) }}" class="text-decoration-none">
                                            <p class="fw-semibold small mb-1 text-truncate" style="color:var(--k-text);">{{ $item->movie->title }}</p>
                                        </a>
                                        <p class="text-muted mb-0" style="font-size:.72rem;">
                                            <i class="bi bi-calendar me-1"></i>{{ $item->watched_at->format('d.m.Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $history->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
