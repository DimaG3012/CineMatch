<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Order;
use App\Models\User;
use App\Models\Session;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'movies'        => Movie::count(),
            'users'         => User::where('role', 'user')->count(),
            'orders_today'  => Order::whereDate('created_at', today())->count(),
            'revenue_today' => Order::whereDate('created_at', today())->where('status', 'paid')->sum('total_price'),
            'sessions_today'=> Session::whereDate('start_time', today())->count(),
        ];

        $recentOrders = Order::with(['user', 'session.movie'])
            ->latest()
            ->take(10)
            ->get();

        $revenueByDay = Order::where('status', 'paid')
            ->where('created_at', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topMovies = Movie::withCount('tickets')
            ->orderByDesc('tickets_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'revenueByDay', 'topMovies'));
    }
}
