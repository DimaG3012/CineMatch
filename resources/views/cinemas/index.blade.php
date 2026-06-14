@extends('layouts.app')
@section('title', 'Кинотеатры')
@section('content')

<div class="page-header">
    <div class="container">
        <h1 class="fw-bold mb-0" style="font-size:1.75rem;">Наши кинотеатры</h1>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">
        @if($cinemas->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-building" style="font-size:3rem;color:var(--k-muted);"></i>
                <p class="text-muted mt-3">Кинотеатры ещё не добавлены.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($cinemas as $cinema)
                    <div class="col-md-6">
                        <div class="card h-100 overflow-hidden" style="transition:border-color .2s,transform .2s;">
                            <div style="height:240px;overflow:hidden;background:var(--k-surface2);position:relative;">
                                @if($cinema->image)
                                    <img src="{{ asset('storage/'.$cinema->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $cinema->name }}">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-building" style="font-size:4rem;color:var(--k-muted);"></i>
                                    </div>
                                @endif
                                <!-- Gradient overlay -->
                                <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,17,23,.7) 0%,transparent 60%);"></div>
                                <!-- Hall count badge -->
                                <div style="position:absolute;bottom:.75rem;left:.75rem;">
                                    <span class="badge" style="background:rgba(124,58,237,.7);backdrop-filter:blur(6px);">
                                        <i class="bi bi-grid-3x3 me-1"></i>
                                        {{ $cinema->halls->count() }} {{ trans_choice('зал|зала|залов', $cinema->halls->count()) }}
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-2">{{ $cinema->name }}</h4>
                                <p class="text-muted mb-1 small"><i class="bi bi-geo-alt me-2" style="color:#a78bfa;"></i>{{ $cinema->address }}, {{ $cinema->city }}</p>
                                @if($cinema->phone)
                                    <p class="text-muted mb-1 small"><i class="bi bi-telephone me-2" style="color:#a78bfa;"></i>{{ $cinema->phone }}</p>
                                @endif
                                @if($cinema->email)
                                    <p class="text-muted mb-2 small"><i class="bi bi-envelope me-2" style="color:#a78bfa;"></i>{{ $cinema->email }}</p>
                                @endif
                                <p class="text-muted small mb-0"><i class="bi bi-person-fill me-2" style="color:#a78bfa;"></i>Всего мест: {{ $cinema->halls->sum('capacity') }}</p>
                            </div>
                            <div class="card-footer p-4 pt-0">
                                <a href="{{ route('cinemas.show', $cinema) }}" class="btn btn-danger w-100">
                                    <i class="bi bi-calendar-event me-2"></i>Расписание сеансов
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
