@props(['song', 'showViews' => true, 'bookmarkedIds' => null, 'bookmarked' => null])

@php
    if ($bookmarked !== null) {
        $isBookmarked = (bool) $bookmarked;
    } elseif (is_array($bookmarkedIds) || $bookmarkedIds instanceof \Traversable) {
        $isBookmarked = in_array($song->id, is_array($bookmarkedIds) ? $bookmarkedIds : iterator_to_array($bookmarkedIds), true);
    } elseif (auth()->check()) {
        $isBookmarked = $song->isBookmarkedBy(auth()->user());
    } else {
        $isBookmarked = false;
    }
@endphp

<div class="card song-card h-100 p-2">
    <img class="cover" src="{{ $song->cover_url }}" alt="Cover {{ $song->title }}" loading="lazy">
    <div class="card-body">
        <span class="badge text-bg-light">{{ $song->genre->name }}</span>
        <h3 class="h6 fw-bold mt-2">{{ $song->title }}</h3>
        <p class="muted small mb-2">{{ $song->artist }}</p>
        @if($showViews)
            <p class="small muted mb-3">👁 {{ number_format($song->views) }} dilihat</p>
        @endif
        <div class="d-flex gap-2">
            <a href="{{ route('songs.show', $song) }}" class="btn btn-primary btn-sm flex-grow-1">Lihat Chord</a>
            @auth
                <form method="POST" action="{{ route('bookmarks.toggle', $song) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm" title="{{ $isBookmarked ? 'Hapus bookmark' : 'Bookmark' }}">{{ $isBookmarked ? '★' : '☆' }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm" title="Bookmark">☆</a>
            @endauth
        </div>
    </div>
</div>
