@extends('layouts.app')
@section('title', 'Мои билеты')
@section('content')

<div class="page-header">
    <div class="container"><h1 class="fw-bold mb-0" style="font-size:1.75rem;">Мои билеты</h1></div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">@include('partials.profile-menu')</div>
            <div class="col-md-9">
                @if($tickets->isEmpty())
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-ticket-perforated" style="font-size:2.5rem;color:var(--k-muted);"></i>
                            <p class="text-muted mt-3 mb-2">Билетов пока нет.</p>
                            <a href="{{ route('movies.index') }}" class="btn btn-danger btn-sm">Купить билет</a>
                        </div>
                    </div>
                @else
                    @foreach($tickets as $order)
                        <div class="card mb-3 overflow-hidden">
                            <div class="card-header d-flex justify-content-between align-items-start py-3 px-4">
                                <div>
                                    <h6 class="fw-bold mb-1" style="color:var(--k-text);">{{ $order->session->movie->title }}</h6>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-calendar me-1"></i>{{ $order->session->start_time->format('d.m.Y H:i') }}
                                        &nbsp;·&nbsp; {{ $order->session->hall->cinema->name }}
                                        &nbsp;·&nbsp; {{ $order->session->hall->name }}
                                    </p>
                                </div>
                                <span class="badge {{ $order->status_badge_class }} flex-shrink-0">{{ $order->status_label }}</span>
                            </div>
                            <div class="card-body px-4 py-3">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($order->tickets as $ticket)
                                        <span class="badge px-3 py-2"
                                              style="background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.25);color:#a78bfa;font-size:.75rem;border-radius:8px;">
                                            Ряд {{ $ticket->seat->row }}, место {{ $ticket->seat->number }}
                                            ({{ $ticket->seat->type === 'vip' ? 'VIP' : 'Стандарт' }})
                                            — {{ number_format($ticket->price, 0, ',', ' ') }} ₽
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center px-4 py-3">
                                <span class="text-muted small">Заказ #{{ $order->id }} &nbsp;·&nbsp; {{ $order->created_at->format('d.m.Y') }}</span>
                                <span class="fw-bold" style="color:#a78bfa;font-size:1.05rem;">{{ number_format($order->total_price, 0, ',', ' ') }} ₽</span>
                            </div>
                        </div>
                    @endforeach
                    <div class="mt-3">{{ $tickets->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
