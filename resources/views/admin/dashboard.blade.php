@extends('layouts.admin')
@section('title', 'Дашборд')
@section('content')

<!-- Stat cards -->
<div class="row g-4 mb-4">
    @php
        $statCards = [
            ['value' => $stats['movies'],        'label' => 'Фильмов',          'icon' => 'bi-film',            'color' => '#7c3aed', 'bg' => 'rgba(124,58,237,.12)'],
            ['value' => $stats['users'],          'label' => 'Пользователей',    'icon' => 'bi-people',          'color' => '#3b82f6', 'bg' => 'rgba(59,130,246,.12)'],
            ['value' => $stats['orders_today'],   'label' => 'Заказов сегодня',  'icon' => 'bi-receipt',         'color' => '#22c55e', 'bg' => 'rgba(34,197,94,.12)'],
            ['value' => number_format($stats['revenue_today'], 0, ',', ' ').' ₽', 'label' => 'Выручка сегодня', 'icon' => 'bi bi-credit-card', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,.12)'],
        ];
    @endphp
    @foreach($statCards as $card)
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:52px;height:52px;background:{{ $card['bg'] }};">
                        <i class="bi {{ $card['icon'] }} fs-4" style="color:{{ $card['color'] }};"></i>
                    </div>
                    <div>
                        <div class="fs-2 fw-bold" style="color:var(--k-text);">{{ $card['value'] }}</div>
                        <div class="text-muted small">{{ $card['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <!-- Последние заказы -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <h6 class="fw-bold mb-0">Последние заказы</h6>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-danger">Все заказы</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-3" style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">#</th>
                                <th style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Пользователь</th>
                                <th style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Фильм</th>
                                <th style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Сумма</th>
                                <th style="font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;color:var(--k-muted);">Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td class="px-4 text-muted small">{{ $order->id }}</td>
                                    <td class="small">{{ $order->user->name }}</td>
                                    <td class="small">{{ $order->session->movie->title }}</td>
                                    <td class="fw-semibold small" style="color:#a78bfa;">{{ number_format($order->total_price, 0, ',', ' ') }} ₽</td>
                                    <td><span class="badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Топ фильмов -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header py-3 px-4"><h6 class="fw-bold mb-0">Топ фильмов по билетам</h6></div>
            <div class="card-body p-4">
                @forelse($topMovies as $i => $movie)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="fw-bold text-muted" style="width:22px;font-size:.9rem;">{{ $i+1 }}</span>
                        <div class="flex-grow-1" style="min-width:0;">
                            <p class="mb-0 fw-semibold small text-truncate" style="color:var(--k-text);">{{ $movie->title }}</p>
                            <p class="mb-0 text-muted" style="font-size:.72rem;">{{ $movie->tickets_count }} билетов</p>
                        </div>
                        @if($movie->rating > 0)
                            <span class="rating-badge" style="font-size:.72rem;padding:.15rem .5rem;">
                                <i class="bi bi-star-fill me-1"></i>{{ number_format($movie->rating, 1) }}
                            </span>
                        @endif
                    </div>
                @empty
                    <p class="text-muted small text-center py-3">Данных пока нет</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
