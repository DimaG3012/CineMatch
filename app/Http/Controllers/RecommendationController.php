<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\WatchHistory;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Get genres from watch history
        $watchedMovieIds = WatchHistory::where('user_id', $userId)
            ->pluck('movie_id');

        // Get top genres from watched movies
        $topGenreIds = \DB::table('genre_movie')
            ->whereIn('movie_id', $watchedMovieIds)
            ->select('genre_id', \DB::raw('COUNT(*) as cnt'))
            ->groupBy('genre_id')
            ->orderByDesc('cnt')
            ->take(3)
            ->pluck('genre_id');

        // Recommend movies in those genres not yet watched
        $recommended = Movie::whereHas('genres', fn($q) => $q->whereIn('genres.id', $topGenreIds))
            ->whereNotIn('id', $watchedMovieIds)
            ->where('status', '!=', 'archived')
            ->with('genres')
            ->orderByDesc('rating')
            ->take(12)
            ->get();

        // If not enough, pad with top-rated
        if ($recommended->count() < 6) {
            $extra = Movie::whereNotIn('id', $watchedMovieIds)
                ->whereNotIn('id', $recommended->pluck('id'))
                ->where('status', '!=', 'archived')
                ->with('genres')
                ->orderByDesc('rating')
                ->take(12 - $recommended->count())
                ->get();
            $recommended = $recommended->merge($extra);
        }

        $watchedCount = $watchedMovieIds->count();

        return view('recommendations.index', compact('recommended', 'watchedCount'));
    }
}
