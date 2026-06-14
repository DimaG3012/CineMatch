@extends('layouts.app')
@section('title', 'Рекомендации для вас')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="fw-bold mb-1" style="font-size:1.75rem;">
            <i class="bi bi-stars me-2" style="color:#a78bfa;"></i>Рекомендации для вас
        </h1>
        <p class="text-muted mb-0 small">На основе {{ $watchedCount }} просмотренных вами фильмов</p>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">
        @if($watchedCount === 0)
            <div class="text-center py-5">
                <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                     style="width:80px;height:80px;background:rgba(124,58,237,.15);border:1px solid var(--k-border);border-radius:24px;">
                    <i class="bi bi-film" style="font-size:2rem;color:#a78bfa;"></i>
                </div>
                <h4 class="fw-bold mb-2">Пока нечего рекомендовать</h4>
                <p class="text-muted mb-4" style="max-width:480px;margin:0 auto 1.5rem;">Система анализирует историю ваших просмотров. Купите билет и посмотрите несколько фильмов — и мы подберём идеальные рекомендации.</p>
                <a href="{{ route('movies.index') }}" class="btn btn-danger px-4">Выбрать фильм</a>
            </div>
        @elseif($recommended->isEmpty())
            <div class="text-center py-5">
                <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                     style="width:80px;height:80px;background:rgba(124,58,237,.15);border:1px solid var(--k-border);border-radius:24px;">
                    <i class="bi bi-stars" style="font-size:2rem;color:#a78bfa;"></i>
                </div>
                <h4 class="fw-bold mb-2">Вы посмотрели почти всё!</h4>
                <p class="text-muted">Похоже, вы уже видели большинство фильмов в нашем каталоге. Следите за новинками.</p>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-4 g-4">
                @foreach($recommended as $movie)
                    <div class="col">@include('partials.movie-card', ['movie' => $movie])</div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
