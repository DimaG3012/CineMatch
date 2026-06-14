@extends('layouts.app')
@section('title', 'Настройки')
@section('content')

<div class="page-header">
    <div class="container"><h1 class="fw-bold mb-0" style="font-size:1.75rem;">Настройки аккаунта</h1></div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">@include('partials.profile-menu')</div>
            <div class="col-md-9">

                <!-- Личные данные -->
                <div class="card mb-4">
                    <div class="card-header py-3 px-4">
                        <h5 class="fw-bold mb-0">Личные данные</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('profile.settings.update') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Имя</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Телефон</label>
                                    <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger mt-4">Сохранить изменения</button>
                        </form>
                    </div>
                </div>

                <!-- Смена пароля -->
                <div class="card">
                    <div class="card-header py-3 px-4">
                        <h5 class="fw-bold mb-0">Изменить пароль</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('profile.settings.password') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Текущий пароль</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Новый пароль</label>
                                    <input type="password" name="password" class="form-control" required minlength="8">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Подтвердите пароль</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-outline-danger mt-4">Изменить пароль</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
