@extends('layouts.app')

@section('content')
<section class="hero p-4 p-lg-5 mb-5">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="badge bg-light text-dark mb-3">ChordVerse</span>
            <h1 class="display-5 fw-bold">Cari chord lagu favoritmu.</h1>
            <p class="lead text-white-50">Temukan chord berdasarkan judul atau nama penyanyi, lalu mainkan dengan tampilan yang mudah dibaca.</p>
            <form action="{{ route('songs.search') }}" class="row g-2">
                <div class="col-md-9"><input class="form-control form-control-lg" name="q" placeholder="Cari judul lagu atau penyanyi..."></div>
                <div class="col-md-3"><button class="btn btn-light btn-lg w-100">Cari Chord</button></div>
            </form>
        </div>
        <div class="col-lg-5 text-center mt-4 mt-lg-0">
            <img class="hero-art" src="{{ asset('images/guitar-hero.png') }}" alt="Ilustrasi gitar akustik dengan not balok" width="720" height="736" loading="lazy">
            <p class="mb-0 text-white-50">Baca • Mainkan • Bagikan</p>
        </div>
    </div>
</section>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold">Kategori Genre</h2>
</div>
<div class="row g-3 mb-5">
    @foreach($genres as $genre)
        <div class="col-6 col-md-3">
            <x-genre-card :genre="$genre" />
        </div>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold">Lagu Populer</h2>
    <a href="{{ route('songs.search') }}" class="text-decoration-none">Lihat Semua →</a>
</div>
<div class="row g-4">
    @forelse($popularSongs as $song)
        <div class="col-12 col-md-6 col-lg-3">
            <x-song-card :song="$song" :bookmarked-ids="$bookmarkedIds" />
        </div>
    @empty
        <x-empty-state message="Belum ada lagu." />
    @endforelse
</div>
@endsection
