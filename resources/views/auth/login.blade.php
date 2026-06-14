@extends('layouts.app')
@section('title', 'Вход в систему')
@section('content')

<div class="d-flex align-items-center justify-content-center py-5" style="min-height:calc(100vh - 66px);background:var(--k-bg);">
    <div class="w-100" style="max-width:440px;padding:0 1rem;">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:52px;height:52px;background:linear-gradient(135deg,#7c3aed,#3b82f6);border-radius:16px;">
                    <i class="bi bi-camera-reels-fill text-white" style="font-size:1.3rem;"></i>
                </div>
                <span class="fw-bold fs-4" style="background:linear-gradient(135deg,#a78bfa,#60a5fa);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">CineMatch</span>
            </a>
        </div>

        <div class="card" style="border-radius:18px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1 text-center">Добро пожаловать</h4>
                <p class="text-muted text-center small mb-4">Войдите в свой аккаунт</p>

                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        @foreach ($errors->all() as $error)
                            <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email') }}" required autofocus placeholder="example@mail.ru">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control"
                            required placeholder="Введите пароль">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Запомнить меня</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Войти
                    </button>
                </form>
            </div>
            <div class="card-footer text-center py-3" style="border-radius:0 0 18px 18px;">
                <span class="text-muted small">Нет аккаунта?</span>
                <a href="{{ route('register') }}" class="fw-semibold ms-1" style="color:#a78bfa;">Зарегистрироваться</a>
            </div>
        </div>
    </div>
</div>
@endsection
