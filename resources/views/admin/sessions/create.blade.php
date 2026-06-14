@extends('layouts.admin')
@section('title', 'Добавить сеанс')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Добавить сеанс</h2>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.sessions.store') }}" method="POST">
            @csrf
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Фильм <span class="text-danger">*</span></label>
                    <select name="movie_id" class="form-select" required>
                        <option value="">Выберите фильм</option>
                        @foreach($movies as $movie)
                            <option value="{{ $movie->id }}" {{ old('movie_id') == $movie->id ? 'selected' : '' }}>{{ $movie->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Зал <span class="text-danger">*</span></label>
                    <select name="hall_id" class="form-select" required>
                        <option value="">Выберите зал</option>
                        @foreach($halls as $hall)
                            <option value="{{ $hall->id }}" {{ old('hall_id') == $hall->id ? 'selected' : '' }}>
                                {{ $hall->cinema->name }} — {{ $hall->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Дата и время начала <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Формат <span class="text-danger">*</span></label>
                    <select name="format" class="form-select" required>
                        <option value="2D" {{ old('format') == '2D' ? 'selected' : '' }}>2D</option>
                        <option value="3D" {{ old('format') == '3D' ? 'selected' : '' }}>3D</option>
                        <option value="IMAX" {{ old('format') == 'IMAX' ? 'selected' : '' }}>IMAX</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Язык</label>
                    <select name="language" class="form-select">
                        <option value="RU" {{ old('language') == 'RU' ? 'selected' : '' }}>Русский (дублированный)</option>
                        <option value="EN" {{ old('language') == 'EN' ? 'selected' : '' }}>Оригинал (EN)</option>
                        <option value="RU-SUB" {{ old('language') == 'RU-SUB' ? 'selected' : '' }}>Субтитры (RU)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Цена стандарт (₽) <span class="text-danger">*</span></label>
                    <input type="number" name="price_standard" class="form-control" value="{{ old('price_standard', 300) }}" required min="0" step="10">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Цена VIP (₽) <span class="text-danger">*</span></label>
                    <input type="number" name="price_vip" class="form-control" value="{{ old('price_vip', 600) }}" required min="0" step="10">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-check-lg me-1"></i>Сохранить сеанс</button>
                    <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
