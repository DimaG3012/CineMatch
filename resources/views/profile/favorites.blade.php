@extends('layouts.app')
@section('title', 'Избранное')
@section('content')

<div class="page-header">
    <div class="container"><h1 class="fw-bold mb-0" style="font-size:1.75rem;">Избранное</h1></div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">@include('partials.profile-menu')</div>
            <div class="col-md-9">
                @if($favorites->isEmpty())
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-heart" style="font-size:2.5rem;color:var(--k-muted);"></i>
                            <p class="text-muted mt-3 mb-2">В избранном пусто. Добавляйте понравившиеся фильмы!</p>
                            <a href="{{ route('movies.index') }}" class="btn btn-outline-danger btn-sm">Смотреть фильмы</a>
                        </div>
                    </div>
                @else
                    <div class="row row-cols-2 row-cols-md-3 g-4">
                        @foreach($favorites as $fav)
                            <div class="col">@include('partials.movie-card', ['movie' => $fav->movie])</div>
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $favorites->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
