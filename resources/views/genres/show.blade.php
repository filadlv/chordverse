@extends('layouts.app')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div><p class="muted mb-1">Genre</p><h1 class="h2 fw-bold mb-0">{{ $genre->name }} Chords</h1></div>
    <form class="d-flex gap-2" method="GET">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari di {{ $genre->name }}">
        <select class="form-select" name="sort" onchange="this.form.submit()">
            <option value="terbaru" @selected(request('sort','terbaru')==='terbaru')>Terbaru</option>
            <option value="terpopuler" @selected(request('sort')==='terpopuler')>Terpopuler</option>
        </select>
        <button class="btn btn-primary">Cari</button>
    </form>
</div>
<div class="row g-4">
    @forelse($songs as $song)
        <div class="col-12 col-md-6 col-lg-3">
            <x-song-card :song="$song" :bookmarked-ids="$bookmarkedIds" />
        </div>
    @empty
        <x-empty-state message="Belum ada lagu untuk genre ini." />
    @endforelse
</div>
<div class="mt-4">{{ $songs->links() }}</div>
@endsection
