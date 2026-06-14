@extends('layouts.admin')
@section('title', 'Редактировать сеанс')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Редактировать сеанс #{{ $session->id }}</h2>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.sessions.update', $session) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Фильм</label>
                    <select name="movie_id" class="form-select" required>
                        @foreach($movies as $movie)
                            <option value="{{ $movie->id }}" {{ old('movie_id', $session->movie_id) == $movie->id ? 'selected' : '' }}>{{ $movie->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Зал</label>
                    <select name="hall_id" class="form-select" required>
                        @foreach($halls as $hall)
                            <option value="{{ $hall->id }}" {{ old('hall_id', $session->hall_id) == $hall->id ? 'selected' : '' }}>
                                {{ $hall->cinema->name }} — {{ $hall->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Дата и время начала</label>
                    <input type="datetime-local" name="start_time" class="form-control"
                        value="{{ old('start_time', $session->start_time->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Формат</label>
                    <select name="format" class="form-select" required>
                        @foreach(['2D','3D','IMAX'] as $f)
                            <option value="{{ $f }}" {{ old('format', $session->format) == $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Язык</label>
                    <select name="language" class="form-select">
                        @foreach(['RU' => 'Русский','EN' => 'Оригинал (EN)','RU-SUB' => 'Субтитры'] as $k => $v)
                            <option value="{{ $k }}" {{ old('language', $session->language) == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Цена стандарт (₽)</label>
                    <input type="number" name="price_standard" class="form-control" value="{{ old('price_standard', $session->price_standard) }}" required min="0" step="10">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Цена VIP (₽)</label>
                    <input type="number" name="price_vip" class="form-control" value="{{ old('price_vip', $session->price_vip) }}" required min="0" step="10">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-check-lg me-1"></i>Сохранить</button>
                    <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
