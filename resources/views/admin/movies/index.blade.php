@extends('layouts.admin')
@section('title', 'Фильмы')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Фильмы</h2>
    <a href="{{ route('admin.movies.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i>Добавить фильм
    </a>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4" style="width:60px;">Постер</th>
                        <th>Название</th>
                        <th>Жанры</th>
                        <th>Рейтинг</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movies as $movie)
                        <tr>
                            <td class="px-4">
                                <div class="rounded-2 overflow-hidden" style="width:40px;height:55px;background:#e2e8f0;">
                                    @if($movie->poster)
                                        <img src="{{ asset('storage/'.$movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-film text-secondary small"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <p class="fw-semibold mb-0">{{ $movie->title }}</p>
                                @if($movie->original_title)
                                    <p class="text-muted small mb-0">{{ $movie->original_title }}</p>
                                @endif
                            </td>
                            <td>
                                @foreach($movie->genres as $genre)
                                    <span class="badge bg-light text-dark border me-1">{{ $genre->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                @if($movie->rating > 0)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill me-1"></i>{{ number_format($movie->rating, 1) }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $movie->status === 'now_showing' ? 'bg-success' : ($movie->status === 'coming_soon' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ $movie->status_label }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST"
                                          onsubmit="return confirm('Удалить фильм?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($movies->hasPages())
        <div class="card-footer bg-white px-4 py-3">{{ $movies->links() }}</div>
    @endif
</div>
@endsection
