@extends('layouts.admin')
@section('title', 'Сеансы')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Сеансы</h2>
    <a href="{{ route('admin.sessions.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i>Добавить сеанс
    </a>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">#</th>
                        <th>Фильм</th>
                        <th>Кинотеатр / Зал</th>
                        <th>Дата и время</th>
                        <th>Формат</th>
                        <th>Цена стандарт</th>
                        <th>Цена VIP</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $session)
                        <tr>
                            <td class="px-4 text-muted small">{{ $session->id }}</td>
                            <td class="fw-semibold small">{{ $session->movie->title }}</td>
                            <td class="small text-muted">{{ $session->hall->cinema->name }} / {{ $session->hall->name }}</td>
                            <td class="small">{{ $session->start_time->format('d.m.Y H:i') }}</td>
                            <td><span class="badge bg-secondary">{{ $session->format }}</span></td>
                            <td class="small">{{ number_format($session->price_standard, 0, ',', ' ') }} ₽</td>
                            <td class="small">{{ number_format($session->price_vip, 0, ',', ' ') }} ₽</td>
                            <td>
                                <span class="badge {{ $session->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $session->is_active ? 'Активен' : 'Отключён' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.sessions.edit', $session) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.sessions.destroy', $session) }}" method="POST"
                                          onsubmit="return confirm('Удалить сеанс?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if($sessions->hasPages())
        <div class="card-footer bg-white px-4 py-3">{{ $sessions->links() }}</div>
    @endif
</div>
@endsection
