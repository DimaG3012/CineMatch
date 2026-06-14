@extends('layouts.admin')
@section('title', 'Залы')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Залы</h2>
    <a href="{{ route('admin.halls.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i>Добавить зал
    </a>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">#</th>
                    <th>Кинотеатр</th>
                    <th>Название зала</th>
                    <th>Тип</th>
                    <th>Ряды</th>
                    <th>Мест в ряду</th>
                    <th>Всего мест</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($halls as $hall)
                    <tr>
                        <td class="px-4 text-muted small">{{ $hall->id }}</td>
                        <td class="fw-semibold small">{{ $hall->cinema->name }}</td>
                        <td class="small">{{ $hall->name }}</td>
                        <td><span class="badge bg-secondary">{{ $hall->type_label }}</span></td>
                        <td class="small">{{ $hall->rows }}</td>
                        <td class="small">{{ $hall->seats_per_row }}</td>
                        <td class="small fw-semibold">{{ $hall->capacity }}</td>
                        <td>
                            <form action="{{ route('admin.halls.destroy', $hall) }}" method="POST"
                                  onsubmit="return confirm('Удалить зал и все его места?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($halls->hasPages())
        <div class="card-footer bg-white px-4 py-3">{{ $halls->links() }}</div>
    @endif
</div>
@endsection
