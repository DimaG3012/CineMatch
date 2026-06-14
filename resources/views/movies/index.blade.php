@extends('layouts.app')
@section('title', 'Каталог фильмов')
@section('content')

<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h1 class="fw-bold mb-0" style="font-size:1.75rem;">Каталог фильмов</h1>
                @php
                    $activeFilters = array_filter(request()->only(['q','genre','status','age_rating','year_from','year_to','rating_min','sort']));
                @endphp
                @if(count($activeFilters))
                    <p class="text-muted small mb-0 mt-1">
                        Активно фильтров: {{ count($activeFilters) }} &nbsp;·&nbsp;
                        <!-- <a href="{{ route('movies.index') }}" style="color:#a78bfa;">Сбросить все</a> -->
                    </p>
                @endif
            </div>
            <span class="text-muted small">{{ $movies->total() }} {{ trans_choice('фильм|фильма|фильмов', $movies->total()) }}</span>
        </div>
    </div>
</div>

<div class="section-dark py-5">
    <div class="container">

        <!-- ═══ Панель фильтров ═══════════════════════════ -->
        <form method="GET" id="filterForm">
            <div class="card mb-5">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-funnel" style="color:#a78bfa;"></i>Фильтры
                        </h6>
                        @if(count($activeFilters))
                            <a href="{{ route('movies.index') }}" class="btn btn-sm btn-outline-danger" style="font-size:.75rem;padding:.25rem .75rem;">
                                <i class="bi bi-x-circle me-1"></i>Сбросить
                            </a>
                        @endif
                    </div>

                    <!-- Строка 1: поиск + жанр + статус + возраст -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label"><i class="bi bi-search me-1"></i>Поиск по названию</label>
                            <input type="text" name="q" class="form-control"
                                placeholder="Название фильма…"
                                value="{{ request('q') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-tags me-1"></i>Жанр</label>
                            <select name="genre" class="form-select">
                                <option value="">Все жанры</option>
                                @foreach($genres as $genre)
                                    <option value="{{ $genre->slug }}" {{ request('genre') == $genre->slug ? 'selected' : '' }}>{{ $genre->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><i class="bi bi-display me-1"></i>Статус</label>
                            <select name="status" class="form-select">
                                <option value="">Все</option>
                                <option value="now_showing" {{ request('status') == 'now_showing' ? 'selected' : '' }}>В кино</option>
                                <option value="coming_soon" {{ request('status') == 'coming_soon' ? 'selected' : '' }}>Скоро</option>
                                <option value="archived"    {{ request('status') == 'archived'    ? 'selected' : '' }}>Архив</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-shield-check me-1"></i>Возрастной рейтинг</label>
                            <select name="age_rating" class="form-select">
                                <option value="">Любой</option>
                                @foreach($ageRatings as $age)
                                    <option value="{{ $age }}" {{ request('age_rating') == $age ? 'selected' : '' }}>{{ $age }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Строка 2: год (от/до) + мин рейтинг + сортировка + кнопка -->
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label"><i class="bi bi-calendar me-1"></i>Год, от</label>
                            <input type="number" name="year_from" class="form-control"
                                placeholder="{{ $yearMin }}"
                                min="{{ $yearMin }}" max="{{ $yearMax }}"
                                value="{{ request('year_from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label"><i class="bi bi-calendar-check me-1"></i>Год, до</label>
                            <input type="number" name="year_to" class="form-control"
                                placeholder="{{ $yearMax }}"
                                min="{{ $yearMin }}" max="{{ $yearMax }}"
                                value="{{ request('year_to') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">
                                <i class="bi bi-star me-1"></i>Мин. рейтинг:
                                <span id="ratingVal" style="color:#fbbf24;font-weight:700;">{{ request('rating_min', 0) }}</span>
                            </label>
                            <input type="range" name="rating_min" class="form-range" min="0" max="10" step="0.5"
                                value="{{ request('rating_min', 0) }}" id="ratingRange"
                                style="accent-color:#7c3aed;">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label"><i class="bi bi-sort-down me-1"></i>Сортировка</label>
                            <select name="sort" class="form-select">
                                <option value=""       {{ request('sort') == ''       ? 'selected' : '' }}>По умолчанию</option>
                                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>По рейтингу ↓</option>
                                <option value="new"    {{ request('sort') == 'new'    ? 'selected' : '' }}>Новинки сначала</option>
                                <option value="old"    {{ request('sort') == 'old'    ? 'selected' : '' }}>Старые сначала</option>
                                <option value="title"  {{ request('sort') == 'title'  ? 'selected' : '' }}>По названию А-Я</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-danger w-100 fw-semibold">
                                <i class="bi bi-search me-1"></i>Найти
                            </button>
                        </div>
                    </div>

                    <!-- Активные теги фильтров -->
                    @if(count($activeFilters))
                        <div class="d-flex flex-wrap gap-2 mt-3 pt-3" style="border-top:1px solid var(--k-border);">
                            @if(request('q'))
                                <span class="filter-tag">«{{ request('q') }}» <a href="{{ request()->fullUrlWithoutQuery(['q']) }}" class="ms-1">×</a></span>
                            @endif
                            @if(request('genre'))
                                <span class="filter-tag">{{ $genres->firstWhere('slug', request('genre'))?->name ?? request('genre') }} <a href="{{ request()->fullUrlWithoutQuery(['genre']) }}" class="ms-1">×</a></span>
                            @endif
                            @if(request('status'))
                                <span class="filter-tag">{{ ['now_showing'=>'В кино','coming_soon'=>'Скоро','archived'=>'Архив'][request('status')] ?? request('status') }} <a href="{{ request()->fullUrlWithoutQuery(['status']) }}" class="ms-1">×</a></span>
                            @endif
                            @if(request('age_rating'))
                                <span class="filter-tag">{{ request('age_rating') }} <a href="{{ request()->fullUrlWithoutQuery(['age_rating']) }}" class="ms-1">×</a></span>
                            @endif
                            @if(request('year_from') || request('year_to'))
                                <span class="filter-tag">Год: {{ request('year_from','…') }}–{{ request('year_to','…') }} <a href="{{ request()->fullUrlWithoutQuery(['year_from','year_to']) }}" class="ms-1">×</a></span>
                            @endif
                            @if(request('rating_min') && request('rating_min') > 0)
                                <span class="filter-tag">★ ≥ {{ request('rating_min') }} <a href="{{ request()->fullUrlWithoutQuery(['rating_min']) }}" class="ms-1">×</a></span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </form>

        <!-- ═══ Результаты ════════════════════════════════ -->
        @if($movies->isEmpty())
            <div class="text-center py-5">
                <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                     style="width:72px;height:72px;background:rgba(124,58,237,.1);border:1px solid var(--k-border);border-radius:20px;">
                    <i class="bi bi-film" style="font-size:2rem;color:#a78bfa;"></i>
                </div>
                <h5 class="fw-bold mb-2">Фильмы не найдены</h5>
                <p class="text-muted mb-4">Попробуйте изменить параметры фильтрации.</p>
                <a href="{{ route('movies.index') }}" class="btn btn-outline-danger btn-sm">Сбросить фильтры</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-4 g-4 mb-5">
                @foreach($movies as $movie)
                    <div class="col">@include('partials.movie-card', ['movie' => $movie])</div>
                @endforeach
            </div>
            
            @if($movies->hasPages())
        <div class="card-footer bg-white px-4 py-3 d-flex justify-content-center">{{ $movies->links() }}</div>
    @endif
        @endif
    </div>
</div>

@push('scripts')
<script>
// Ползунок рейтинга
const rr = document.getElementById('ratingRange');
const rv = document.getElementById('ratingVal');
if (rr && rv) {
    rr.addEventListener('input', () => rv.textContent = parseFloat(rr.value).toFixed(1).replace('.0',''));
}
</script>
@endpush
@endsection
