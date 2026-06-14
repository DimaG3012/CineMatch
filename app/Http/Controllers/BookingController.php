<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Seat;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\WatchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function selectSeats(Session $session)
    {
        $session->load('movie', 'hall.seats');

        $bookedSeatIds = Ticket::where('session_id', $session->id)
            ->pluck('seat_id')
            ->toArray();

        $seats = $session->hall->seats()
            ->where('is_active', true)
            ->orderBy('row')
            ->orderBy('number')
            ->get()
            ->groupBy('row');

        return view('booking.seats', compact('session', 'seats', 'bookedSeatIds'));
    }

    public function checkout(Request $request, Session $session)
    {
        $request->validate([
            'seat_ids'   => 'required|array|min:1|max:8',
            'seat_ids.*' => 'exists:seats,id',
        ]);

        $seatIds = $request->seat_ids;
        $seats   = Seat::whereIn('id', $seatIds)->get();

        // Check no seat is already booked
        $alreadyBooked = Ticket::where('session_id', $session->id)
            ->whereIn('seat_id', $seatIds)
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'Некоторые места уже заняты. Выберите другие.');
        }

        $total = 0;
        foreach ($seats as $seat) {
            $total += $seat->type === 'vip' ? $session->price_vip : $session->price_standard;
        }

        session(['booking_session_id' => $session->id, 'booking_seat_ids' => $seatIds, 'booking_total' => $total]);

        return view('booking.checkout', compact('session', 'seats', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:card,cash',
        ]);

        $sessionId = session('booking_session_id');
        $seatIds   = session('booking_seat_ids');
        $total     = session('booking_total');

        if (!$sessionId || !$seatIds) {
            return redirect()->route('movies.index')->with('error', 'Сессия бронирования истекла');
        }

        $cinemaSession = Session::findOrFail($sessionId);

        DB::transaction(function () use ($cinemaSession, $seatIds, $total, $request, &$order) {
            $order = Order::create([
                'user_id'        => Auth::id(),
                'session_id'     => $cinemaSession->id,
                'total_price'    => $total,
                'status'         => 'paid',
                'payment_method' => $request->payment_method,
                'qr_code'        => Str::uuid(),
            ]);

            foreach ($seatIds as $seatId) {
                $seat = Seat::find($seatId);
                $price = $seat->type === 'vip' ? $cinemaSession->price_vip : $cinemaSession->price_standard;

                Ticket::create([
                    'order_id'      => $order->id,
                    'seat_id'       => $seatId,
                    'session_id'    => $cinemaSession->id,
                    'price'         => $price,
                    'ticket_number' => strtoupper(Str::random(10)),
                ]);
            }

            // Add to watch history
            WatchHistory::firstOrCreate([
                'user_id'    => Auth::id(),
                'movie_id'   => $cinemaSession->movie_id,
                'session_id' => $cinemaSession->id,
            ], ['watched_at' => $cinemaSession->start_time]);
        });

        session()->forget(['booking_session_id', 'booking_seat_ids', 'booking_total']);

        return redirect()->route('booking.confirmation', $order);
    }

    public function confirmation(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Нет доступа к этому заказу.');
        }
        $order->load('tickets.seat', 'session.movie', 'session.hall.cinema');
        return view('booking.confirmation', compact('order'));
    }
}
