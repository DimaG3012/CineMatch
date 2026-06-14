<div class="card sticky-top" style="top:80px;">
    <div class="card-body p-3">
        <!-- Avatar + name -->
        <div class="d-flex align-items-center gap-3 p-2 mb-1">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                 style="width:44px;height:44px;background:linear-gradient(135deg,#7c3aed,#3b82f6);font-size:1.1rem;">
                {{ mb_substr(auth()->user()->name, 0, 1) }}
            </div>
            <div style="min-width:0;">
                <p class="fw-semibold mb-0 text-truncate" style="font-size:.88rem;color:var(--k-text);">{{ auth()->user()->name }}</p>
                <p class="text-muted mb-0 text-truncate" style="font-size:.7rem;">{{ auth()->user()->email }}</p>
            </div>
        </div>
        <hr style="border-color:var(--k-border);margin:.5rem 0;">
        <nav class="nav flex-column gap-1">
            @php
                $links = [
                    ['route' => 'profile.index',     'icon' => 'bi-person',            'label' => 'Профиль'],
                    ['route' => 'profile.tickets',   'icon' => 'bi-ticket-perforated', 'label' => 'Мои билеты'],
                    ['route' => 'profile.history',   'icon' => 'bi-clock-history',     'label' => 'История просмотров'],
                    ['route' => 'profile.favorites', 'icon' => 'bi-heart',             'label' => 'Избранное'],
                    ['route' => 'recommendations.*', 'icon' => 'bi-stars',             'label' => 'Рекомендации', 'href' => 'recommendations.index'],
                ];
            @endphp
            @foreach($links as $l)
                @php
                    $active = request()->routeIs($l['route']);
                    $href   = route($l['href'] ?? $l['route']);
                @endphp
                <a class="nav-link px-3 py-2 rounded-2 d-flex align-items-center gap-2"
                   href="{{ $href }}"
                   style="{{ $active
                       ? 'background:var(--k-purple);color:#fff;'
                       : 'color:var(--k-muted);' }}font-size:.85rem;transition:background .15s,color .15s;">
                    <i class="bi {{ $l['icon'] }}" style="{{ $active ? 'color:#fff;' : 'color:#a78bfa;' }}font-size:.85rem;"></i>
                    {{ $l['label'] }}
                </a>
            @endforeach
            <hr style="border-color:var(--k-border);margin:.25rem 0;">
            <a class="nav-link px-3 py-2 rounded-2 d-flex align-items-center gap-2"
               href="{{ route('profile.settings') }}"
               style="{{ request()->routeIs('profile.settings') ? 'background:var(--k-purple);color:#fff;' : 'color:var(--k-muted);' }}font-size:.85rem;transition:background .15s,color .15s;">
                <i class="bi bi-gear" style="{{ request()->routeIs('profile.settings') ? 'color:#fff;' : 'color:#a78bfa;' }}font-size:.85rem;"></i>
                Настройки
            </a>
        </nav>
    </div>
</div>
