@extends('layouts.app')
@section('title', 'Поиск: ' . $query)
@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="fw-bold mb-1">Результаты поиска</h1>
        @if($query)
            <p class="text-muted mb-0">По запросу «{{ $query }}» найдено {{ $movies->total() }} {{ trans_choice('фильм|фильма|фильмов', $movies->total()) }}</p>
        @endif
    </div>
</div>
<div class="container py-5">
    <form method="GET" action="{{ route('search') }}" class="mb-5">
        <div class="input-group input-group-lg" style="max-width:600px;">
            <input type="search" name="q" class="form-control" placeholder="Введите название фильма..." value="{{ $query }}">
            <button class="btn btn-danger" type="submit"><i class="bi bi-search me-1"></i>Найти</button>
        </div>
    </form>

    @if($movies->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-search" style="font-size:3rem;"></i>
            <p class="mt-3">По вашему запросу ничего не найдено. Попробуйте другой запрос.</p>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-4 g-4 mb-4">
            @foreach($movies as $movie)
                <div class="col">
                    @include('partials.movie-card', ['movie' => $movie])
                </div>
            @endforeach
        </div>
        {{ $movies->links() }}
    @endif
</div>
@endsection
