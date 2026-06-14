@extends('layouts.admin')
@section('title', 'Редактировать кинотеатр')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.cinemas.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Редактировать: {{ $cinema->name }}</h2>
</div>
<div class="card border-0 shadow-sm rounded-3" style="max-width:700px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.cinemas.update', $cinema) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Название</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $cinema->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Город</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $cinema->city) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Адрес</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $cinema->address) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Телефон</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone', $cinema->phone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $cinema->email) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Описание</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $cinema->description) }}</textarea>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Фото</label>
                    @if($cinema->image)
                        <div class="mb-2"><img src="{{ asset('storage/'.$cinema->image) }}" style="height:80px;" class="rounded-2" alt=""></div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Статус</label>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                            {{ old('is_active', $cinema->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Активен</label>
                    </div>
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
