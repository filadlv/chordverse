@props(['genre'])

<a href="{{ route('genres.show', $genre) }}" class="text-decoration-none text-dark">
    <div class="card genre-card p-3 h-100">
        <div class="fs-2 mb-2">{{ $genre->is_featured ? '🎵' : '🎶' }}</div>
        <h3 class="h6 fw-bold">{{ $genre->name }}</h3>
        <p class="small muted mb-0">{{ $genre->songs_count ?? $genre->songs()->count() }} chord</p>
    </div>
</a>
