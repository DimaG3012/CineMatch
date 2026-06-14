@extends('layouts.app')
@section('title', 'Бронирование подтверждено')
@section('content')

<div class="section-dark" style="min-height:calc(100vh - 66px);padding:4rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <!-- Иконка успеха -->
                <div class="text-center mb-5">
                    <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                         style="width:88px;height:88px;background:rgba(34,197,94,.12);border:2px solid rgba(34,197,94,.3);border-radius:50%;animation:pulse 2s infinite;">
                        <i class="bi bi-check-lg" style="font-size:2.5rem;color:#4ade80;"></i>
                    </div>
                    <h2 class="fw-bold mb-2" style="font-size:1.75rem;">Бронирование подтверждено!</h2>
                    <p class="text-muted">Ваши билеты готовы. Покажите QR-код на входе.</p>
                </div>

                <!-- Билет -->
                <div class="card overflow-hidden mb-4" style="border-radius:20px;">

                    <!-- Шапка билета -->
                    <div class="card-header px-4 py-4" style="background:linear-gradient(135deg,rgba(124,58,237,.5),rgba(59,130,246,.3));border-bottom:1px solid var(--k-border);">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="d-flex gap-3 align-items-start">
                                @if($order->session->movie->poster)
                                    <div class="rounded-3 overflow-hidden flex-shrink-0" style="width:52px;height:72px;">
                                        <img src="{{ asset('storage/'.$order->session->movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="">
                                    </div>
                                @endif
                                <div>
                                    <h5 class="fw-bold mb-1" style="color:#fff;">{{ $order->session->movie->title }}</h5>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <span class="badge" style="background:rgba(255,255,255,.15);font-size:.75rem;">
                                            <i class="bi bi-calendar me-1"></i>{{ $order->session->start_time->format('d.m.Y') }}
                                        </span>
                                        <span class="badge" style="background:rgba(255,255,255,.15);font-size:.75rem;">
                                            <i class="bi bi-clock me-1"></i>{{ $order->session->start_time->format('H:i') }}
                                        </span>
                                        <span class="badge" style="background:rgba(255,255,255,.15);font-size:.75rem;">{{ $order->session->format }}</span>
                                    </div>
                                </div>
                            </div>
                            <span class="badge flex-shrink-0" style="background:rgba(255,255,255,.15);font-size:.8rem;padding:.5rem .85rem;border-radius:8px;">
                                #{{ $order->id }}
                            </span>
                        </div>
                    </div>

                    <!-- Детали -->
                    <div class="card-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Кинотеатр</div>
                                <div class="fw-semibold">{{ $order->session->hall->cinema->name }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Зал</div>
                                <div class="fw-semibold">{{ $order->session->hall->name }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Адрес</div>
                                <div class="fw-semibold small">{{ $order->session->hall->cinema->address }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Оплата</div>
                                <div class="fw-semibold">
                                    @if($order->payment_method === 'card')
                                        <i class="bi bi-credit-card me-1" style="color:#60a5fa;"></i>Банковская карта
                                    @else
                                        <i class="bi bi-cash-coin me-1" style="color:#4ade80;"></i>Наличные в кассе
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Разделитель с зубчиками -->
                        <div class="position-relative my-4">
                            <hr style="border-color:var(--k-border);">
                            <div class="position-absolute top-50 start-0 translate-middle-y"
                                 style="width:16px;height:16px;background:var(--k-bg);border-radius:50%;border:1px solid var(--k-border);margin-left:-8px;"></div>
                            <div class="position-absolute top-50 end-0 translate-middle-y"
                                 style="width:16px;height:16px;background:var(--k-bg);border-radius:50%;border:1px solid var(--k-border);margin-right:-8px;"></div>
                        </div>

                        <!-- Места -->
                        <h6 class="fw-bold mb-3" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;color:var(--k-muted);">Места</h6>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach($order->tickets as $ticket)
                                <div class="text-center px-3 py-2"
                                     style="background:rgba(124,58,237,.12);border:1px solid var(--k-border);border-radius:12px;min-width:120px;">
                                    <div class="fw-bold" style="font-size:.9rem;color:#c4b5fd;">
                                        Ряд {{ $ticket->seat->row }}, место {{ $ticket->seat->number }}
                                    </div>
                                    <div class="text-muted" style="font-size:.72rem;">
                                        {{ $ticket->seat->type === 'vip' ? 'VIP' : 'Стандарт' }}
                                    </div>
                                    <div style="font-size:.8rem;font-weight:600;color:#a78bfa;">
                                        {{ number_format($ticket->price, 0, ',', ' ') }} ₽
                                    </div>
                                    <div class="font-monospace text-muted" style="font-size:.62rem;margin-top:2px;">
                                        {{ $ticket->ticket_number }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Итого -->
                        <div class="d-flex justify-content-between align-items-center p-3"
                             style="background:rgba(124,58,237,.1);border:1px solid var(--k-border);border-radius:12px;">
                            <span class="fw-semibold">Итого оплачено:</span>
                            <span class="fw-bold" style="font-size:1.4rem;color:#a78bfa;">
                                {{ number_format($order->total_price, 0, ',', ' ') }} ₽
                            </span>
                        </div>
                    </div>

                    <!-- QR секция -->
                    <div class="card-footer p-4 text-center" style="background:var(--k-surface2) !important;">
                        <div class="text-muted small mb-3">
                            <i class="bi bi-qr-code me-1"></i>QR-код для прохода на сеанс
                        </div>
                        <div class="d-inline-flex align-items-center justify-content-center"
                             style="background:#fff;border-radius:16px;padding:1.25rem;">
                            <!-- QR-placeholder: сетка из блоков -->
                            <div style="display:grid;grid-template-columns:repeat(8,10px);gap:2px;">
                                @for($i=0;$i<64;$i++)
                                    <div style="width:10px;height:10px;background:{{ rand(0,1) ? '#0d1117' : '#ffffff' }};border-radius:1px;"></div>
                                @endfor
                            </div>
                        </div>
                        <div class="font-monospace mt-3 text-muted" style="font-size:.8rem;letter-spacing:2px;">
                            {{ $order->qr_code }}
                        </div>
                    </div>
                </div>

                <!-- Кнопки -->
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('profile.tickets') }}" class="btn btn-outline-danger">
                        <i class="bi bi-ticket-perforated me-1"></i>Все мои билеты
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-danger">
                        <i class="bi bi-house me-1"></i>На главную
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
@keyframes pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,.25); }
    50%      { box-shadow: 0 0 0 14px rgba(34,197,94,.0); }
}
</style>
@endpush
@endsection
