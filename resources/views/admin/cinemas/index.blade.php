@extends('layouts.admin')
@section('title', 'Кинотеатры')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Кинотеатры</h2>
    <a href="{{ route('admin.cinemas.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i>Добавить кинотеатр
    </a>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">#</th>
                    <th>Название</th>
                    <th>Город</th>
                    <th>Адрес</th>
                    <th>Залов</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cinemas as $cinema)
                    <tr>
                        <td class="px-4 text-muted small">{{ $cinema->id }}</td>
                        <td class="fw-semibold">{{ $cinema->name }}</td>
                        <td class="small">{{ $cinema->city }}</td>
                        <td class="small text-muted">{{ $cinema->address }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $cinema->halls_count }}</span></td>
                        <td>
                            <span class="badge {{ $cinema->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $cinema->is_active ? 'Активен' : 'Отключён' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.cinemas.edit', $cinema) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.cinemas.destroy', $cinema) }}" method="POST"
                                      onsubmit="return confirm('Удалить кинотеатр?')">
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
    @if($cinemas->hasPages())
        <div class="card-footer bg-white px-4 py-3">{{ $cinemas->links() }}</div>
    @endif
</div>
@endsection
