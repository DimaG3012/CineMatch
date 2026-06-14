<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\Movie;
use App\Models\Hall;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index()
    {
        $sessions = Session::with(['movie', 'hall.cinema'])
            ->orderByDesc('start_time')
            ->paginate(20);
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $movies = Movie::where('status', '!=', 'archived')->orderBy('title')->get();
        $halls  = Hall::with('cinema')->where('is_active', true)->get();
        return view('admin.sessions.create', compact('movies', 'halls'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'movie_id'       => 'required|exists:movies,id',
            'hall_id'        => 'required|exists:halls,id',
            'start_time'     => 'required|date',
            'price_standard' => 'required|numeric|min:0',
            'price_vip'      => 'required|numeric|min:0',
            'format'         => 'required|in:2D,3D,IMAX',
            'language'       => 'required|string',
        ]);

        $movie      = Movie::find($data['movie_id']);
        $data['end_time'] = date('Y-m-d H:i:s', strtotime($data['start_time']) + $movie->duration * 60);

        Session::create($data);

        return redirect()->route('admin.sessions.index')->with('success', 'Сеанс добавлен');
    }

    public function edit(Session $session)
    {
        $movies = Movie::where('status', '!=', 'archived')->orderBy('title')->get();
        $halls  = Hall::with('cinema')->where('is_active', true)->get();
        return view('admin.sessions.edit', compact('session', 'movies', 'halls'));
    }

    public function update(Request $request, Session $session)
    {
        $data = $request->validate([
            'movie_id'       => 'required|exists:movies,id',
            'hall_id'        => 'required|exists:halls,id',
            'start_time'     => 'required|date',
            'price_standard' => 'required|numeric|min:0',
            'price_vip'      => 'required|numeric|min:0',
            'format'         => 'required|in:2D,3D,IMAX',
            'language'       => 'required|string',
        ]);

        $movie = Movie::find($data['movie_id']);
        $data['end_time'] = date('Y-m-d H:i:s', strtotime($data['start_time']) + $movie->duration * 60);

        $session->update($data);

        return redirect()->route('admin.sessions.index')->with('success', 'Сеанс обновлён');
    }

    public function destroy(Session $session)
    {
        $session->delete();
        return back()->with('success', 'Сеанс удалён');
    }
}
