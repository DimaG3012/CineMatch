@extends('layouts.admin')
@section('title', 'Заказы')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Заказы</h2>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Все статусы</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Ожидает</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Оплачен</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Отменён</option>
            <option value="used" {{ request('status') == 'used' ? 'selected' : '' }}>Использован</option>
        </select>
    </form>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">#</th>
                        <th>Пользователь</th>
                        <th>Фильм</th>
                        <th>Сеанс</th>
                        <th>Билетов</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="px-4 text-muted small">{{ $order->id }}</td>
                            <td class="small fw-semibold">{{ $order->user->name }}</td>
                            <td class="small">{{ $order->session->movie->title }}</td>
                            <td class="small text-muted">{{ $order->session->start_time->format('d.m.Y H:i') }}</td>
                            <td class="small">{{ $order->tickets->count() }}</td>
                            <td class="fw-semibold small text-danger">{{ number_format($order->total_price, 0, ',', ' ') }} ₽</td>
                            <td><span class="badge {{ $order->status_badge_class }}">{{ $order->status_label }}</span></td>
                            <td class="small text-muted">{{ $order->created_at->format('d.m.Y') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white px-4 py-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
