@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')

<div class="d-flex align-items-center justify-content-center py-5" style="min-height:calc(100vh - 66px);background:var(--k-bg);">
    <div class="w-100" style="max-width:460px;padding:0 1rem;">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:52px;height:52px;background:linear-gradient(135deg,#7c3aed,#3b82f6);border-radius:16px;">
                    <i class="bi bi-camera-reels-fill text-white" style="font-size:1.3rem;"></i>
                </div>
                <span class="fw-bold fs-4" style="background:linear-gradient(135deg,#a78bfa,#60a5fa);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">CineMatch</span>
            </a>
        </div>

        <div class="card" style="border-radius:20px;">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1 text-center">Создать аккаунт</h4>
                <p class="text-muted text-center small mb-4">Регистрация займёт меньше минуты</p>

                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        @foreach ($errors->all() as $error)
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-exclamation-circle flex-shrink-0 mt-1"></i>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <!-- Имя -->
                    <div class="mb-3">
                        <label class="form-label" for="name">Имя</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-right:0;border-radius:10px 0 0 10px;color:var(--k-muted);">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                style="border-radius:0 10px 10px 0 !important;"
                                value="{{ old('name') }}" required placeholder="Ваше имя">
                            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-right:0;border-radius:10px 0 0 10px;color:var(--k-muted);">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                style="border-radius:0 10px 10px 0 !important;"
                                value="{{ old('email') }}" required placeholder="example@mail.ru">
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Телефон -->
                    <div class="mb-3">
                        <label class="form-label" for="phone">
                            Телефон
                            <span class="text-muted" style="font-size:.75rem;">(необязательно)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-right:0;border-radius:10px 0 0 10px;color:var(--k-muted);">
                                <i class="bi bi-telephone"></i>
                            </span>
                            <input type="tel" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                style="border-radius:0 10px 10px 0 !important;"
                                value="{{ old('phone') }}"
                                placeholder="+7 (999) 999-99-99"
                                maxlength="18">
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @else
                                <div id="phoneHint" class="form-text" style="font-size:.75rem;"></div>
                            @enderror
                        </div>
                        <div class="mt-1" style="font-size:.72rem;color:var(--k-muted);">
                            <i class="bi bi-info-circle me-1"></i>
                            Формат: +7 (999) 999-99-99 или 8 999 999-99-99
                        </div>
                    </div>

                    <!-- Пароль -->
                    <div class="mb-3">
                        <label class="form-label" for="password">Пароль</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-right:0;border-radius:10px 0 0 10px;color:var(--k-muted);">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                style="border-radius:0 10px 10px 0 !important;border-right:0;"
                                required placeholder="Минимум 8 символов">
                            <button type="button" class="input-group-text toggle-pwd"
                                data-target="password"
                                style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-left:0;border-radius:0 10px 10px 0;color:var(--k-muted);cursor:pointer;">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <!-- Индикатор надёжности -->
                        <div class="mt-2" id="strengthWrap" style="display:none;">
                            <div style="height:4px;background:var(--k-border);border-radius:2px;overflow:hidden;">
                                <div id="strengthBar" style="height:100%;width:0;border-radius:2px;transition:width .3s,background .3s;"></div>
                            </div>
                            <div id="strengthLabel" class="mt-1" style="font-size:.72rem;color:var(--k-muted);"></div>
                        </div>
                    </div>

                    <!-- Подтверждение пароля -->
                    <div class="mb-4">
                        <label class="form-label" for="password_confirmation">Подтвердите пароль</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-right:0;border-radius:10px 0 0 10px;color:var(--k-muted);">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control"
                                style="border-radius:0 10px 10px 0 !important;border-right:0;"
                                required placeholder="Повторите пароль">
                            <button type="button" class="input-group-text toggle-pwd"
                                data-target="password_confirmation"
                                style="background:rgba(255,255,255,.05);border:1px solid var(--k-border);border-left:0;border-radius:0 10px 10px 0;color:var(--k-muted);cursor:pointer;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div id="matchHint" class="mt-1" style="font-size:.72rem;"></div>
                    </div>

                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-semibold">
                        <i class="bi bi-person-plus me-1"></i>Зарегистрироваться
                    </button>
                </form>
            </div>
            <div class="card-footer text-center py-3" style="border-radius:0 0 20px 20px;">
                <span class="text-muted small">Уже есть аккаунт?</span>
                <a href="{{ route('login') }}" class="fw-semibold ms-1" style="color:#a78bfa;">Войти</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ── Показать/скрыть пароль ───────────────────────
document.querySelectorAll('.toggle-pwd').forEach(btn => {
    btn.addEventListener('click', () => {
        const inp = document.getElementById(btn.dataset.target);
        const icon = btn.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            inp.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});

// ── Телефон: авто-маска ──────────────────────────
const phoneInput = document.getElementById('phone');
const phoneHint  = document.getElementById('phoneHint');

phoneInput.addEventListener('input', function () {
    let v = this.value.replace(/\D/g, '');
    if (v.length === 0) { this.value = ''; updatePhoneHint('', false); return; }

    if (v[0] === '7' || v[0] === '8') v = v.substring(1);
    v = v.substring(0, 10);

    let formatted = '';
    if (v.length >= 1) formatted = '+7 (' + v.substring(0, 3);
    if (v.length >= 4) formatted += ') ' + v.substring(3, 6);
    if (v.length >= 7) formatted += '-' + v.substring(6, 8);
    if (v.length >= 9) formatted += '-' + v.substring(8, 10);

    this.value = formatted;
    updatePhoneHint(v, v.length === 10);
});

function updatePhoneHint(digits, valid) {
    if (!phoneHint) return;
    if (digits.length === 0) { phoneHint.textContent = ''; return; }
    if (valid) {
        phoneHint.innerHTML = '<span style="color:#86efac;"><i class="bi bi-check-circle me-1"></i>Номер корректен</span>';
    } else {
        phoneHint.innerHTML = '<span style="color:#fca5a5;">Введите 10 цифр номера</span>';
    }
}

// ── Сила пароля ──────────────────────────────────
const pwdInput    = document.getElementById('password');
const pwdConfirm  = document.getElementById('password_confirmation');
const strengthWrap = document.getElementById('strengthWrap');
const strengthBar  = document.getElementById('strengthBar');
const strengthLabel = document.getElementById('strengthLabel');
const matchHint   = document.getElementById('matchHint');

pwdInput.addEventListener('input', function () {
    const v = this.value;
    strengthWrap.style.display = v.length ? 'block' : 'none';

    let score = 0;
    if (v.length >= 8)  score++;
    if (v.length >= 12) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    const levels = [
        { pct: '20%', color: '#ef4444', label: 'Очень слабый' },
        { pct: '40%', color: '#f97316', label: 'Слабый' },
        { pct: '60%', color: '#eab308', label: 'Средний' },
        { pct: '80%', color: '#22c55e', label: 'Сильный' },
        { pct: '100%', color: '#a78bfa', label: 'Отличный' },
    ];
    const lvl = levels[Math.min(score, 4)];
    strengthBar.style.width = lvl.pct;
    strengthBar.style.background = lvl.color;
    strengthLabel.textContent = lvl.label;
    strengthLabel.style.color = lvl.color;

    checkMatch();
});

pwdConfirm.addEventListener('input', checkMatch);

function checkMatch() {
    if (!pwdConfirm.value) { matchHint.textContent = ''; return; }
    if (pwdInput.value === pwdConfirm.value) {
        matchHint.innerHTML = '<span style="color:#86efac;"><i class="bi bi-check-circle me-1"></i>Пароли совпадают</span>';
    } else {
        matchHint.innerHTML = '<span style="color:#fca5a5;"><i class="bi bi-x-circle me-1"></i>Пароли не совпадают</span>';
    }
}
</script>
@endpush
@endsection
