<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Favorite;
use App\Models\WatchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recentOrders = Order::where('user_id', $user->id)
            ->with('session.movie')
            ->latest()
            ->take(5)
            ->get();
        return view('profile.index', compact('user', 'recentOrders'));
    }

    public function tickets()
    {
        $tickets = Order::where('user_id', Auth::id())
            ->with(['session.movie', 'session.hall.cinema', 'tickets.seat'])
            ->latest()
            ->paginate(10);
        return view('profile.tickets', compact('tickets'));
    }

    public function history()
    {
        $history = WatchHistory::where('user_id', Auth::id())
            ->with('movie.genres')
            ->latest('watched_at')
            ->paginate(12);
        return view('profile.history', compact('history'));
    }

    public function favorites()
    {
        $favorites = Favorite::where('user_id', Auth::id())
            ->with('movie.genres')
            ->latest()
            ->paginate(12);
        return view('profile.favorites', compact('favorites'));
    }

    public function settings()
    {
        return view('profile.settings', ['user' => Auth::user()]);
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Данные обновлены');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with('error', 'Текущий пароль неверен');
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Пароль изменён');
    }
}
