@extends('layouts.admin')
@section('title', 'Редактировать фильм')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h2 class="fw-bold mb-0">Редактировать: {{ $movie->title }}</h2>
</div>
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Название <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $movie->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Оригинальное название</label>
                    <input type="text" name="original_title" class="form-control" value="{{ old('original_title', $movie->original_title) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Описание <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4" required>{{ old('description', $movie->description) }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Длительность (мин)</label>
                    <input type="number" name="duration" class="form-control" value="{{ old('duration', $movie->duration) }}" required min="1">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Возрастной рейтинг</label>
                    <select name="age_rating" class="form-select" required>
                        @foreach(['0+','6+','12+','16+','18+'] as $r)
                            <option value="{{ $r }}" {{ old('age_rating', $movie->age_rating) == $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Год выпуска</label>
                    <input type="number" name="release_year" class="form-control" value="{{ old('release_year', $movie->release_year) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Страна</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', $movie->country) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Режиссёр</label>
                    <input type="text" name="director" class="form-control" value="{{ old('director', $movie->director) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Трейлер (URL)</label>
                    <input type="url" name="trailer_url" class="form-control" value="{{ old('trailer_url', $movie->trailer_url) }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">В ролях</label>
                    <input type="text" name="cast" class="form-control" value="{{ old('cast', $movie->cast) }}" placeholder="Через запятую">
                </div>

                <!-- Images -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Постер</label>
                    @if($movie->poster)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$movie->poster) }}" style="height:100px;border-radius:8px;object-fit:cover;" alt="">
                            <p class="text-muted small mt-1 mb-0">Текущий постер</p>
                        </div>
                    @endif
                    <input type="file" name="poster" class="form-control" accept="image/*" id="posterInput">
                    <div class="mt-2" id="posterPreview" style="display:none;">
                        <img id="posterImg" src="" style="height:100px;border-radius:8px;object-fit:cover;" alt="">
                        <p class="text-muted small mt-1 mb-0">Новый постер</p>
                    </div>
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">
                        Баннер
                        <span class="badge bg-success ms-1" style="font-size:.65rem;">Главная страница</span>
                    </label>
                    @if($movie->banner)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$movie->banner) }}" style="height:80px;width:100%;border-radius:8px;object-fit:cover;" alt="">
                            <p class="text-muted small mt-1 mb-0">Текущий баннер</p>
                        </div>
                    @endif
                    <input type="file" name="banner" class="form-control" accept="image/*" id="bannerInput">
                    <div class="mt-2" id="bannerPreview" style="display:none;">
                        <img id="bannerImg" src="" style="height:80px;width:100%;border-radius:8px;object-fit:cover;" alt="">
                        <p class="text-muted small mt-1 mb-0">Новый баннер</p>
                    </div>
                    <div class="form-text">Рекомендуется 1920×800 px. Отображается как баннер на главной и странице фильма.</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Статус</label>
                    <select name="status" class="form-select" required>
                        <option value="coming_soon" {{ old('status', $movie->status) == 'coming_soon' ? 'selected' : '' }}>Скоро в кино</option>
                        <option value="now_showing" {{ old('status', $movie->status) == 'now_showing' ? 'selected' : '' }}>Сейчас в кино</option>
                        <option value="archived" {{ old('status', $movie->status) == 'archived' ? 'selected' : '' }}>Архив</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Жанры</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($genres as $genre)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="genres[]"
                                    value="{{ $genre->id }}" id="genre_{{ $genre->id }}"
                                    {{ in_array($genre->id, old('genres', $movie->genres->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <label class="form-check-label" for="genre_{{ $genre->id }}">{{ $genre->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-danger px-4"><i class="bi bi-check-lg me-1"></i>Сохранить</button>
                    <a href="{{ route('admin.movies.index') }}" class="btn btn-outline-secondary">Отмена</a>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(inputId, imgId, previewId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('change', function() {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById(imgId).src = e.target.result;
                document.getElementById(previewId).style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
}
previewImage('posterInput', 'posterImg', 'posterPreview');
previewImage('bannerInput', 'bannerImg', 'bannerPreview');
</script>
@endpush
@endsection
