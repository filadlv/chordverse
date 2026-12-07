@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold">Hasil Pencarian</h1>
    <p class="muted">{{ $keyword !== '' ? 'Pencarian untuk: "'.$keyword.'"' : 'Semua chord' }}</p>
</div>
<form action="{{ route('songs.search') }}" class="row g-2 mb-4">
    <div class="col-md-10"><input class="form-control" name="q" value="{{ $keyword }}" placeholder="Judul atau penyanyi"></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Cari</button></div>
</form>
<div class="row g-4">
    @forelse($songs as $song)
        <div class="col-12 col-md-6 col-lg-3">
            <x-song-card :song="$song" :show-views="false" />
        </div>
    @empty
        <x-empty-state message="Tidak ada chord yang cocok." tone="warning" />
    @endforelse
</div>
<div class="mt-4">{{ $songs->links() }}</div>
@endsection
