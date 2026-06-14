@extends('layouts.admin')
@section('title', 'Заказ #' . $order->id)
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Заказ #{{ $order->id }}</h2>
    <span class="badge {{ $order->status_badge_class }} fs-6">{{ $order->status_label }}</span>
</div>
<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4"><h5 class="fw-bold mb-0">Билеты</h5></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Номер</th>
                            <th>Ряд</th>
                            <th>Место</th>
                            <th>Тип</th>
                            <th>Цена</th>
                            <th>Использован</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->tickets as $ticket)
                            <tr>
                                <td class="px-4 font-monospace small">{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->seat->row }}</td>
                                <td>{{ $ticket->seat->number }}</td>
                                <td><span class="badge {{ $ticket->seat->type === 'vip' ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                    {{ $ticket->seat->type === 'vip' ? 'VIP' : 'Стандарт' }}</span>
                                </td>
                                <td class="fw-semibold">{{ number_format($ticket->price, 0, ',', ' ') }} ₽</td>
                                <td>
                                    <span class="badge {{ $ticket->is_used ? 'bg-secondary' : 'bg-success' }}">
                                        {{ $ticket->is_used ? 'Да' : 'Нет' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="4" class="px-4 fw-bold">Итого:</td>
                            <td class="fw-bold text-danger">{{ number_format($order->total_price, 0, ',', ' ') }} ₽</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Информация</h6>
                <p class="small mb-2"><span class="text-muted">Пользователь:</span> <strong>{{ $order->user->name }}</strong></p>
                <p class="small mb-2"><span class="text-muted">Email:</span> {{ $order->user->email }}</p>
                <p class="small mb-2"><span class="text-muted">Фильм:</span> <strong>{{ $order->session->movie->title }}</strong></p>
                <p class="small mb-2"><span class="text-muted">Сеанс:</span> {{ $order->session->start_time->format('d.m.Y H:i') }}</p>
                <p class="small mb-2"><span class="text-muted">Кинотеатр:</span> {{ $order->session->hall->cinema->name }}</p>
                <p class="small mb-2"><span class="text-muted">Зал:</span> {{ $order->session->hall->name }}</p>
                <p class="small mb-0"><span class="text-muted">Оплата:</span> {{ $order->payment_method === 'card' ? 'Банковская карта' : 'Наличные' }}</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Изменить статус</h6>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(['pending' => 'Ожидает оплаты','paid' => 'Оплачен','cancelled' => 'Отменён','used' => 'Использован'] as $k => $v)
                            <option value="{{ $k }}" {{ $order->status == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-danger w-100">Обновить статус</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
