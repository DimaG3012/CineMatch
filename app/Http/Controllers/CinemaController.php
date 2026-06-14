<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    public function index()
    {
        $cinemas = Cinema::where('is_active', true)->with('halls')->get();
        return view('cinemas.index', compact('cinemas'));
    }

    public function show(Cinema $cinema)
    {
        $cinema->load('halls');

        $sessions = \App\Models\Session::with(['movie', 'hall'])
            ->whereHas('hall', fn($q) => $q->where('cinema_id', $cinema->id))
            ->where('is_active', true)
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn($s) => $s->start_time->toDateString());

        return view('cinemas.show', compact('cinema', 'sessions'));
    }
}
