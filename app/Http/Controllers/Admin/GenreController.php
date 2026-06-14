<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('movies')->get();
        return view('admin.genres.index', compact('genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100|unique:genres,name']);
        $data['slug'] = Str::slug($data['name']);
        Genre::create($data);
        return back()->with('success', 'Жанр добавлен');
    }

    public function destroy(Genre $genre)
    {
        $genre->delete();
        return back()->with('success', 'Жанр удалён');
    }
}
