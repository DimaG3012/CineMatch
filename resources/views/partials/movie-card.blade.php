<div class="card h-100 movie-card">
    <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none d-block position-relative overflow-hidden" style="height:360px;">
        @if($movie->poster)
            <img src="{{ asset('storage/'.$movie->poster) }}" class="w-100 h-100 object-fit-cover" alt="{{ $movie->title }}">
        @else
            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background:var(--k-surface2);">
                <i class="bi bi-film" style="font-size:3rem;color:var(--k-muted);"></i>
            </div>
        @endif
        <!-- Gradient overlay at bottom -->
        <div class="position-absolute bottom-0 start-0 end-0" style="height:50%;background:linear-gradient(to top,rgba(13,17,23,.95) 0%,transparent 100%);"></div>
        <!-- Status badge -->
        <div class="position-absolute top-0 start-0 m-2">
            @if($movie->status === 'now_showing')
                <span class="badge" style="background:rgba(124,58,237,.75);backdrop-filter:blur(6px);font-size:.68rem;">В кино</span>
            @elseif($movie->status === 'coming_soon')
                <span class="badge" style="background:rgba(245,158,11,.75);backdrop-filter:blur(6px);font-size:.68rem;color:#fff;">Скоро</span>
            @endif
        </div>
        <!-- Age rating -->
        <div class="position-absolute top-0 end-0 m-2">
            <span class="badge" style="background:rgba(0,0,0,.65);backdrop-filter:blur(6px);font-size:.68rem;border:1px solid rgba(255,255,255,.15);">{{ $movie->age_rating }}</span>
        </div>
        <!-- Rating -->
        @if($movie->rating > 0)
            <div class="position-absolute bottom-0 start-0 m-2">
                <span class="rating-badge" style="font-size:.75rem;padding:.2rem .5rem;">
                    <i class="bi bi-star-fill me-1" style="font-size:.65rem;"></i>{{ number_format($movie->rating, 1) }}
                </span>
            </div>
        @endif
    </a>
    <div class="card-body p-3">
        <a href="{{ route('movies.show', $movie) }}" class="text-decoration-none">
            <h6 class="fw-bold mb-1 text-truncate" style="color:var(--k-text);">{{ $movie->title }}</h6>
        </a>
        <div class="d-flex flex-wrap gap-1 mb-2">
            @foreach($movie->genres->take(2) as $genre)
                <span style="font-size:.68rem;background:rgba(124,58,237,.15);border:1px solid rgba(124,58,237,.25);color:#a78bfa;border-radius:20px;padding:.15rem .5rem;">{{ $genre->name }}</span>
            @endforeach
        </div>
        <p class="text-muted mb-0" style="font-size:.75rem;">
            <i class="bi bi-clock me-1"></i>{{ $movie->duration_formatted }}
            @if($movie->release_year) &nbsp;·&nbsp; {{ $movie->release_year }} @endif
        </p>
    </div>
    <div class="card-footer p-3 pt-0">
        <a href="{{ route('movies.show', $movie) }}" class="btn btn-danger btn-sm w-100" style="font-size:.8rem;">
            <i class="bi bi-ticket-perforated me-1"></i>Купить билет
        </a>
    </div>
</div>
