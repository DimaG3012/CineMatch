@extends('layouts.admin')
@section('title', 'Добавить зал')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.halls.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Добавить зал</h2>
</div>
<div class="card border-0 shadow-sm rounded-3" style="max-width:600px;">
    <div class="card-body p-4">
        <div class="alert alert-info small mb-4">
            <i class="bi bi-info-circle me-2"></i>
            После создания зала места будут сгенерированы автоматически (первые 2 ряда — VIP, остальные — Стандарт).
        </div>
        <form action="{{ route('admin.halls.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Кинотеатр <span class="text-danger">*</span></label>
                    <select name="cinema_id" class="form-select" required>
                        <option value="">Выберите кинотеатр</option>
                        @foreach($cinemas as $cinema)
                            <option value="{{ $cinema->id }}" {{ old('cinema_id') == $cinema->id ? 'selected' : '' }}>{{ $cinema->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Название зала <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Зал №1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Тип</label>
                    <select name="type" class="form-select">
                        <option value="standard" {{ old('type') == 'standard' ? 'selected' : '' }}>Стандартный</option>
                        <option value="vip" {{ old('type') == 'vip' ? 'selected' : '' }}>VIP</option>
                        <option value="imax" {{ old('type') == 'imax' ? 'selected' : '' }}>IMAX</option>
                        <option value="3d" {{ old('type') == '3d' ? 'selected' : '' }}>3D</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Количество рядов <span class="text-danger">*</span></label>
                    <input type="number" name="rows" class="form-control" value="{{ old('rows', 10) }}" min="1" max="30" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Мест в ряду <span class="text-danger">*</span></label>
                    <input type="number" name="seats_per_row" class="form-control" value="{{ old('seats_per_row', 15) }}" min="1" max="50" required>
                </div>
                <div class="col-12 d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-check-lg me-1"></i>Создать зал и сгенерировать места
                    </button>
                    <a href="{{ route('admin.halls.index') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
