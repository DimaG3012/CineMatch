@extends('layouts.admin')
@section('title', 'Жанры')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Жанры</h2>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Добавить жанр</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.genres.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Название жанра</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="Например: Боевик" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-plus-lg me-1"></i>Добавить жанр
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">#</th>
                            <th>Название</th>
                            <th>Slug</th>
                            <th>Фильмов</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($genres as $genre)
                            <tr>
                                <td class="px-4 text-muted small">{{ $genre->id }}</td>
                                <td class="fw-semibold">{{ $genre->name }}</td>
                                <td class="small text-muted font-monospace">{{ $genre->slug }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $genre->movies_count }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.genres.destroy', $genre) }}" method="POST"
                                          onsubmit="return confirm('Удалить жанр «{{ $genre->name }}»?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
