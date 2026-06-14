<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use App\Models\Favorite;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::with('genres');

        // Поиск по названию
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('original_title', 'like', "%{$q}%");
            });
        }

        // Жанр
        if ($request->filled('genre')) {
            $query->whereHas('genres', fn($q) => $q->where('slug', $request->genre));
        }

        // Статус
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Возрастной рейтинг
        if ($request->filled('age_rating')) {
            $query->where('age_rating', $request->age_rating);
        }

        // Год выпуска (от / до)
        if ($request->filled('year_from')) {
            $query->where('release_year', '>=', (int) $request->year_from);
        }
        if ($request->filled('year_to')) {
            $query->where('release_year', '<=', (int) $request->year_to);
        }

        // Минимальный рейтинг
        if ($request->filled('rating_min')) {
            $query->where('rating', '>=', (float) $request->rating_min);
        }

        // Сортировка
        if ($request->filled('sort')) {
            match ($request->sort) {
                'rating'  => $query->orderByDesc('rating'),
                'new'     => $query->orderByDesc('release_year'),
                'title'   => $query->orderBy('title'),
                'old'     => $query->orderBy('release_year'),
                default   => $query->orderByDesc('created_at'),
            };
        } else {
            $query->orderByDesc('rating');
        }

        $movies    = $query->paginate(12)->withQueryString();
        $genres    = Genre::orderBy('name')->get();
        $ageRatings = Movie::select('age_rating')->distinct()->orderBy('age_rating')->pluck('age_rating');
        $yearMin   = Movie::min('release_year') ?? 2000;
        $yearMax   = Movie::max('release_year') ?? now()->year;

        return view('movies.index', compact('movies', 'genres', 'ageRatings', 'yearMin', 'yearMax'));
    }

    public function show(Movie $movie)
    {
        $movie->load('genres', 'ratings.user');

        $sessions = $movie->sessions()
            ->with('hall.cinema')
            ->where('is_active', true)
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn($s) => $s->start_time->toDateString());

        $userRating = null;
        $isFavorite = false;

        if (Auth::check()) {
            $userRating = Rating::where('user_id', Auth::id())
                ->where('movie_id', $movie->id)
                ->first();
            $isFavorite = Favorite::where('user_id', Auth::id())
                ->where('movie_id', $movie->id)
                ->exists();
        }

        return view('movies.show', compact('movie', 'sessions', 'userRating', 'isFavorite'));
    }

    public function toggleFavorite(Movie $movie)
    {
        $favorite = Favorite::where('user_id', Auth::id())
            ->where('movie_id', $movie->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $added = false;
        } else {
            Favorite::create(['user_id' => Auth::id(), 'movie_id' => $movie->id]);
            $added = true;
        }

        return back()->with('success', $added ? 'Добавлено в избранное' : 'Удалено из избранного');
    }

    public function rate(Request $request, Movie $movie)
    {
        $request->validate([
            'score'  => 'required|integer|min:1|max:10',
            'review' => 'nullable|string|max:1000',
        ]);

        Rating::updateOrCreate(
            ['user_id' => Auth::id(), 'movie_id' => $movie->id],
            ['score' => $request->score, 'review' => $request->review]
        );

        $avg = Rating::where('movie_id', $movie->id)->avg('score');
        $cnt = Rating::where('movie_id', $movie->id)->count();
        $movie->update(['rating' => round($avg, 1), 'ratings_count' => $cnt]);

        return back()->with('success', 'Оценка сохранена');
    }
}
