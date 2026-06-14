@extends('layouts.app')
@section('title', 'Мой профиль')
@section('content')

<div class="page-header">
    <div class="container"><h1 class="fw-bold mb-0" style="font-size:1.75rem;">Мой профиль</h1></div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">@include('partials.profile-menu')</div>
            <div class="col-md-9">
                <!-- Profile card -->
                <div class="card mb-4">
                    <div class="card-body p-4 d-flex align-items-center gap-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                             style="width:80px;height:80px;background:linear-gradient(135deg,#7c3aed,#3b82f6);font-size:2rem;">
                            {{ mb_substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
                            <p class="text-muted mb-1 small">{{ auth()->user()->email }}</p>
                            @if(auth()->user()->phone)
                                <p class="text-muted mb-0 small"><i class="bi bi-telephone me-1" style="color:#a78bfa;"></i>{{ auth()->user()->phone }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Recent orders -->
                <h5 class="fw-bold mb-3" style="font-size:1rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Последние заказы</h5>
                @if($recentOrders->isEmpty())
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-ticket-perforated" style="font-size:2.5rem;color:var(--k-muted);"></i>
                            <p class="text-muted mt-3 mb-2">У вас ещё нет заказов.</p>
                            <a href="{{ route('movies.index') }}" class="btn btn-danger btn-sm">Выбрать фильм</a>
                        </div>
                    </div>
                @else
                    @foreach($recentOrders as $order)
                        <div class="card mb-3">
                            <div class="card-body p-4 d-flex align-items-center gap-3">
                                <div class="flex-grow-1">
                                    <p class="fw-semibold mb-1">{{ $order->session->movie->title }}</p>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-calendar me-1"></i>{{ $order->session->start_time->format('d.m.Y H:i') }}
                                    </p>
                                </div>
                                <span class="badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                                <span class="fw-bold" style="color:#a78bfa;">{{ number_format($order->total_price, 0, ',', ' ') }} ₽</span>
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('profile.tickets') }}" class="btn btn-outline-danger btn-sm mt-1">Все заказы →</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
