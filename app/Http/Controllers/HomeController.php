<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $nowShowing = Movie::where('status', 'now_showing')
            ->with('genres')
            ->orderByDesc('rating')
            ->take(8)
            ->get();

        $comingSoon = Movie::where('status', 'coming_soon')
            ->with('genres')
            ->orderBy('release_year')
            ->take(6)
            ->get();

        $cinemas = Cinema::where('is_active', true)->take(3)->get();
        $genres  = Genre::all();

        return view('home', compact('nowShowing', 'comingSoon', 'cinemas', 'genres'));
    }

    public function search(Request $request)
    {
        $query  = $request->get('q', '');
        $movies = Movie::where('title', 'like', "%{$query}%")
            ->orWhere('original_title', 'like', "%{$query}%")
            ->orWhere('director', 'like', "%{$query}%")
            ->with('genres')
            ->paginate(12);

        return view('search', compact('movies', 'query'));
    }

    public function schedule(Request $request)
    {
        $date    = $request->get('date', now()->toDateString());
        $cinemaId = $request->get('cinema_id');

        $sessions = \App\Models\Session::with(['movie', 'hall.cinema'])
            ->whereDate('start_time', $date)
            ->where('is_active', true)
            ->when($cinemaId, fn($q) => $q->whereHas('hall', fn($q2) => $q2->where('cinema_id', $cinemaId)))
            ->orderBy('start_time')
            ->get()
            ->groupBy('movie_id');

        $cinemas = Cinema::where('is_active', true)->get();

        return view('schedule', compact('sessions', 'date', 'cinemas', 'cinemaId'));
    }
}
