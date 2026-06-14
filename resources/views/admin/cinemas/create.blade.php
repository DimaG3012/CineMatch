@extends('layouts.admin')
@section('title', 'Добавить кинотеатр')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.cinemas.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Добавить кинотеатр</h2>
</div>
<div class="card border-0 shadow-sm rounded-3" style="max-width:700px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.cinemas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Название <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Город <span class="text-danger">*</span></label>
                    <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Адрес <span class="text-danger">*</span></label>
                    <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Телефон</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Описание</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Фото кинотеатра</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-check-lg me-1"></i>Сохранить</button>
                    <a href="{{ route('admin.cinemas.index') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
