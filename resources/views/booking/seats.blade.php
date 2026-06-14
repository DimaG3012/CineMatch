@extends('layouts.app')
@section('title', 'Выбор мест')

@push('styles')
<style>
.seat {
    width: 36px; height: 36px;
    border-radius: 6px 6px 0 0;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: .68rem; font-weight: 600;
    transition: transform .15s, opacity .15s, box-shadow .15s;
    border: 2px solid transparent;
    user-select: none;
}
.seat.standard { background: #334155; color: #94a3b8; border-color: #475569; }
.seat.vip      { background: rgba(234,179,8,.15); color: #fbbf24; border-color: rgba(234,179,8,.4); }
.seat.booked   { background: rgba(239,68,68,.15) !important; color: #f87171 !important; border-color: rgba(239,68,68,.3) !important; cursor: not-allowed; opacity: .5; }
.seat.selected { background: var(--k-purple) !important; color: #fff !important; border-color: #a78bfa !important; transform: scale(1.12); box-shadow: 0 0 14px rgba(124,58,237,.5); }
.seat.standard:not(.booked):hover { background: #4f6280; transform: scale(1.08); }
.seat.vip:not(.booked):hover      { background: rgba(234,179,8,.3); transform: scale(1.08); }

.screen-bar {
    background: linear-gradient(90deg, transparent, rgba(124,58,237,.5), rgba(59,130,246,.5), transparent);
    height: 3px; border-radius: 2px; margin: 0 auto 6px;
    max-width: 70%;
}
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="font-size:.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('movies.show', $session->movie) }}" style="color:#a78bfa;">{{ $session->movie->title }}</a></li>
                <li class="breadcrumb-item active text-muted">Выбор мест</li>
            </ol>
        </nav>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Hall scheme -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-1">{{ $session->hall->cinema->name }} — {{ $session->hall->name }}</h5>
                        <p class="text-muted small mb-4">
                            {{ $session->start_time->format('d.m.Y H:i') }} &nbsp;·&nbsp;
                            {{ $session->format }} &nbsp;·&nbsp; {{ $session->language }}
                        </p>

                        <!-- Screen -->
                        <div class="mb-5 text-center">
                            <div class="screen-bar"></div>
                            <span class="text-muted" style="font-size:.7rem;letter-spacing:2px;">ЭКРАН</span>
                        </div>

                        <!-- Seats grid -->
                        <form id="seatsForm" action="{{ route('booking.checkout', $session) }}" method="POST">
                            @csrf
                            <div id="seatsContainer">
                                @foreach($seats as $row => $rowSeats)
                                    <div class="d-flex align-items-center justify-content-center gap-1 mb-1">
                                        <span class="text-muted me-2" style="width:20px;text-align:right;font-size:.7rem;">{{ $row }}</span>
                                        @foreach($rowSeats as $seat)
                                            @php $booked = in_array($seat->id, $bookedSeatIds); @endphp
                                            <div class="seat {{ $seat->type }} {{ $booked ? 'booked' : '' }}"
                                                 data-seat-id="{{ $seat->id }}"
                                                 data-seat-type="{{ $seat->type }}"
                                                 data-price="{{ $seat->type === 'vip' ? $session->price_vip : $session->price_standard }}"
                                                 title="Ряд {{ $seat->row }}, место {{ $seat->number }}{{ $booked ? ' (занято)' : '' }}"
                                                 onclick="{{ $booked ? '' : 'toggleSeat(this)' }}">
                                                {{ $seat->number }}
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                            <div id="selectedInputs"></div>
                        </form>

                        <!-- Legend -->
                        <div class="d-flex gap-4 justify-content-center mt-5 flex-wrap">
                            <div class="d-flex align-items-center gap-2">
                                <div class="seat standard" style="width:20px;height:20px;cursor:default;border-radius:4px;"></div>
                                <small class="text-muted">Стандарт ({{ number_format($session->price_standard, 0, ',', ' ') }} ₽)</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="seat vip" style="width:20px;height:20px;cursor:default;border-radius:4px;"></div>
                                <small class="text-muted">VIP ({{ number_format($session->price_vip, 0, ',', ' ') }} ₽)</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="seat booked" style="width:20px;height:20px;cursor:default;border-radius:4px;"></div>
                                <small class="text-muted">Занято</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="seat selected" style="width:20px;height:20px;cursor:default;border-radius:4px;"></div>
                                <small class="text-muted">Выбрано</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top:80px;border-radius:18px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Ваш заказ</h5>

                        <div class="mb-3 p-3 rounded-3" style="background:var(--k-surface2);">
                            <p class="text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Фильм</p>
                            <p class="fw-semibold mb-0" style="font-size:.9rem;">{{ $session->movie->title }}</p>
                        </div>
                        <div class="mb-3 p-3 rounded-3" style="background:var(--k-surface2);">
                            <p class="text-muted mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Сеанс</p>
                            <p class="fw-semibold mb-0" style="font-size:.9rem;">{{ $session->start_time->format('d.m.Y H:i') }}</p>
                        </div>

                        <hr style="border-color:var(--k-border);">

                        <div id="selectedSeatsInfo">
                            <p class="text-muted text-center py-3" style="font-size:.85rem;">
                                <i class="bi bi-cursor-fill d-block mb-2 fs-4" style="color:#a78bfa;"></i>
                                Выберите места на схеме
                            </p>
                        </div>

                        <hr style="border-color:var(--k-border);">

                        <div class="d-flex justify-content-between align-items-center fw-bold mb-4">
                            <span class="text-muted">Итого:</span>
                            <span id="totalPrice" style="font-size:1.4rem;color:#a78bfa;">0 ₽</span>
                        </div>

                        <button type="button" id="submitBtn" class="btn btn-danger btn-lg w-100 fw-semibold" disabled onclick="submitForm()">
                            <i class="bi bi-ticket-perforated me-2"></i>Продолжить
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let selected = {};

function toggleSeat(el) {
    const id    = el.dataset.seatId;
    const type  = el.dataset.seatType;
    const price = parseFloat(el.dataset.price);
    if (selected[id]) {
        delete selected[id];
        el.classList.remove('selected');
        el.classList.add(type);
    } else {
        if (Object.keys(selected).length >= 8) {
            alert('Можно выбрать не более 8 мест за раз');
            return;
        }
        selected[id] = { type, price };
        el.classList.remove(type);
        el.classList.add('selected');
    }
    updateSummary();
}

function updateSummary() {
    const ids   = Object.keys(selected);
    const total = ids.reduce((s, id) => s + selected[id].price, 0);
    document.getElementById('totalPrice').textContent = total.toLocaleString('ru-RU') + ' ₽';
    document.getElementById('submitBtn').disabled = ids.length === 0;

    if (ids.length === 0) {
        document.getElementById('selectedSeatsInfo').innerHTML =
            '<p class="text-muted text-center py-3" style="font-size:.85rem;"><i class="bi bi-cursor-fill d-block mb-2 fs-4" style="color:#a78bfa;"></i>Выберите места на схеме</p>';
        return;
    }

    let html = '<ul class="list-unstyled mb-0">';
    document.querySelectorAll('.seat.selected').forEach(seat => {
        const row = seat.closest('.d-flex').querySelector('span').textContent.trim();
        const num = seat.textContent.trim();
        const pr  = parseFloat(seat.dataset.price).toLocaleString('ru-RU');
        html += `<li class="d-flex justify-content-between small mb-2">
            <span class="text-muted">Ряд ${row}, место ${num}</span>
            <span style="color:#a78bfa;font-weight:600;">${pr} ₽</span>
        </li>`;
    });
    html += '</ul>';
    document.getElementById('selectedSeatsInfo').innerHTML = html;
}

function submitForm() {
    const inputs = document.getElementById('selectedInputs');
    inputs.innerHTML = '';
    Object.keys(selected).forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'seat_ids[]'; inp.value = id;
        inputs.appendChild(inp);
    });
    document.getElementById('seatsForm').submit();
}
</script>
@endpush
@endsection
