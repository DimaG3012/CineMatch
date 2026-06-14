@extends('layouts.app')
@section('title', 'Оформление заказа')
@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('movies.show', $session->movie) }}" style="color:#a78bfa;">{{ $session->movie->title }}</a></li>
                <li class="breadcrumb-item active text-muted">Оформление заказа</li>
            </ol>
        </nav>
        <h1 class="fw-bold mb-0" style="font-size:1.75rem;">Оформление заказа</h1>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">

            <!-- ═══ Левая колонка ═══════════════════════════ -->
            <div class="col-lg-7">

                <!-- Ваши места -->
                <div class="card mb-4">
                    <div class="card-header py-3 px-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-ticket-perforated me-2" style="color:#a78bfa;"></i>Ваши места</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Место</th>
                                    <th style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Тип</th>
                                    <th class="text-end px-4" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Цена</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($seats as $seat)
                                    <tr>
                                        <td class="px-4">Ряд {{ $seat->row }}, место {{ $seat->number }}</td>
                                        <td>
                                            @if($seat->type === 'vip')
                                                <span class="badge" style="background:rgba(234,179,8,.2);border:1px solid rgba(234,179,8,.3);color:#fbbf24;">VIP</span>
                                            @else
                                                <span class="badge" style="background:rgba(255,255,255,.08);border:1px solid var(--k-border);color:var(--k-muted);">Стандарт</span>
                                            @endif
                                        </td>
                                        <td class="text-end px-4 fw-semibold" style="color:#a78bfa;">
                                            {{ number_format($seat->type === 'vip' ? $session->price_vip : $session->price_standard, 0, ',', ' ') }} ₽
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" class="px-4 fw-bold" style="color:var(--k-text);">Итого</td>
                                    <td class="text-end px-4 fw-bold" style="font-size:1.2rem;color:#a78bfa;">
                                        {{ number_format($total, 0, ',', ' ') }} ₽
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Способ оплаты -->
                <div class="card">
                    <div class="card-header py-3 px-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-credit-card me-2" style="color:#a78bfa;"></i>Способ оплаты</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('booking.store') }}" method="POST">
                            @csrf
                            <div class="mb-4 d-flex flex-column gap-3">

                                <!-- Карта -->
                                <label class="payment-option" for="pay_card">
                                    <input class="d-none payment-radio" type="radio" name="payment_method" id="pay_card" value="card" checked>
                                    <div class="payment-option-inner">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="payment-icon" style="background:rgba(59,130,246,.15);border-color:rgba(59,130,246,.3);">
                                                <i class="bi bi-credit-card" style="color:#60a5fa;font-size:1.3rem;"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">Банковская карта</div>
                                                <div class="text-muted small">Visa, Mastercard, МИР — мгновенная оплата</div>
                                            </div>
                                        </div>
                                        <div class="payment-check"><i class="bi bi-check2"></i></div>
                                    </div>
                                </label>

                                <!-- Наличные -->
                                <label class="payment-option" for="pay_cash">
                                    <input class="d-none payment-radio" type="radio" name="payment_method" id="pay_cash" value="cash">
                                    <div class="payment-option-inner">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="payment-icon" style="background:rgba(34,197,94,.15);border-color:rgba(34,197,94,.3);">
                                                <i class="bi bi-cash-coin" style="color:#4ade80;font-size:1.3rem;"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">Наличными в кассе</div>
                                                <div class="text-muted small">Оплата при получении билета</div>
                                            </div>
                                        </div>
                                        <div class="payment-check"><i class="bi bi-check2"></i></div>
                                    </div>
                                </label>

                            </div>

                            <div class="d-flex gap-3">
                                <a href="{{ route('booking.seats', $session) }}" class="btn btn-outline-danger">
                                    <i class="bi bi-arrow-left me-1"></i>Назад
                                </a>
                                <button type="submit" class="btn btn-danger flex-grow-1 fw-semibold btn-lg">
                                    <i class="bi bi-lock-fill me-2"></i>Оплатить {{ number_format($total, 0, ',', ' ') }} ₽
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ═══ Правая колонка: сводка ══════════════════ -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top:80px;">
                    <!-- Постер + название -->
                    @if($session->movie->poster)
                        <div style="height:200px;overflow:hidden;position:relative;border-radius:var(--radius) var(--radius) 0 0;">
                            <img src="{{ asset('storage/'.$session->movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="">
                            <div style="position:absolute;inset:0;background:linear-gradient(to top,var(--k-surface) 0%,transparent 55%);"></div>
                        </div>
                    @endif
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color:var(--k-text);">{{ $session->movie->title }}</h6>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Дата и время</span>
                                <span class="fw-semibold small">{{ $session->start_time->format('d.m.Y H:i') }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Кинотеатр</span>
                                <span class="fw-semibold small text-end" style="max-width:60%;">{{ $session->hall->cinema->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Зал</span>
                                <span class="fw-semibold small">{{ $session->hall->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Формат</span>
                                <span class="fw-semibold small">{{ $session->format }} / {{ $session->language }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Мест</span>
                                <span class="fw-semibold small">{{ count($seats) }}</span>
                            </div>
                        </div>
                        <hr style="border-color:var(--k-border);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fw-semibold">Итого</span>
                            <span class="fw-bold" style="font-size:1.5rem;color:#a78bfa;">{{ number_format($total, 0, ',', ' ') }} ₽</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('styles')
<style>
.payment-option { cursor: pointer; display: block; }
.payment-option-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.25rem;
    border: 1px solid var(--k-border);
    border-radius: 14px;
    background: var(--k-glass);
    transition: border-color .2s, background .2s;
}
.payment-option:hover .payment-option-inner { border-color: var(--k-purple); background: rgba(124,58,237,.08); }
.payment-radio:checked ~ .payment-option-inner { border-color: var(--k-purple); background: rgba(124,58,237,.12); }
.payment-icon {
    width: 48px; height: 48px; border-radius: 12px; border: 1px solid;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.payment-check {
    width: 24px; height: 24px; border-radius: 50%;
    background: var(--k-border); display: flex; align-items: center; justify-content: center;
    color: transparent; font-size: .85rem; transition: background .2s, color .2s;
}
.payment-radio:checked ~ .payment-option-inner .payment-check {
    background: var(--k-purple); color: #fff;
}
</style>
@endpush
@endsection
