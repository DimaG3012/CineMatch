<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('genres')->latest()->paginate(15);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.movies.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:200',
            'original_title' => 'nullable|string|max:200',
            'description'    => 'required|string',
            'poster'         => 'nullable|image|max:4096',
            'banner'         => 'nullable|image|max:8192',
            'trailer_url'    => 'nullable|url',
            'duration'       => 'required|integer|min:1',
            'age_rating'     => 'required|string',
            'country'        => 'nullable|string|max:100',
            'release_year'   => 'nullable|integer',
            'director'       => 'nullable|string|max:200',
            'cast'           => 'nullable|string',
            'status'         => 'required|in:coming_soon,now_showing,archived',
            'genres'         => 'nullable|array',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('banners', 'public');
        }

        $movie = Movie::create($data);

        if ($request->genres) {
            $movie->genres()->sync($request->genres);
        }

        return redirect()->route('admin.movies.index')->with('success', 'Фильм добавлен');
    }

    public function edit(Movie $movie)
    {
        $genres = Genre::all();
        return view('admin.movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:200',
            'original_title' => 'nullable|string|max:200',
            'description'    => 'required|string',
            'poster'         => 'nullable|image|max:4096',
            'banner'         => 'nullable|image|max:8192',
            'trailer_url'    => 'nullable|url',
            'duration'       => 'required|integer|min:1',
            'age_rating'     => 'required|string',
            'country'        => 'nullable|string|max:100',
            'release_year'   => 'nullable|integer',
            'director'       => 'nullable|string|max:200',
            'cast'           => 'nullable|string',
            'status'         => 'required|in:coming_soon,now_showing,archived',
            'genres'         => 'nullable|array',
        ]);

        if ($request->hasFile('poster')) {
            if ($movie->poster) Storage::disk('public')->delete($movie->poster);
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }
        if ($request->hasFile('banner')) {
            if ($movie->banner) Storage::disk('public')->delete($movie->banner);
            $data['banner'] = $request->file('banner')->store('banners', 'public');
        }

        $movie->update($data);
        $movie->genres()->sync($request->genres ?? []);

        return redirect()->route('admin.movies.index')->with('success', 'Фильм обновлён');
    }

    public function destroy(Movie $movie)
    {
        if ($movie->poster) Storage::disk('public')->delete($movie->poster);
        if ($movie->banner) Storage::disk('public')->delete($movie->banner);
        $movie->delete();
        return back()->with('success', 'Фильм удалён');
    }
}
