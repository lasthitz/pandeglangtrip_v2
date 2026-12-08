@extends('layouts.app')
@section('title',$kind==='tours' ? 'Paket wisata · PandeglangTrip' : 'Destinasi · PandeglangTrip')
@section('content')
<div class="catalog-header mb-4">
    <span class="eyebrow">JELAJAHI PANDEGLANG</span>
    <h1>{{ $kind==='tours' ? 'Perjalanan yang lebih bermakna' : 'Temukan tempat favorit Anda' }}</h1>
    <p class="text-secondary">{{ $kind==='tours' ? 'Paket wisata bersama pemandu lokal, dari sehari hingga petualangan panjang.' : 'Cari destinasi atau pilih minat untuk mendapatkan rekomendasi yang lebih relevan.' }}</p>
</div>
<form method="GET" class="card p-3 p-md-4 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-9">
            <label class="visually-hidden" for="search">Cari perjalanan</label>
            <input class="form-control" id="search" name="q" placeholder="Cari nama, lokasi, aktivitas, atau suasana…" value="{{ request('q') }}" maxlength="100">
        </div>
        <div class="col-md-3"><button id="btn-search-cbf" type="submit" class="btn btn-primary w-100 py-3"><i class="bi bi-search me-2"></i>{{ $kind==='destinations' ? 'Cari & rekomendasikan' : 'Cari perjalanan' }}</button></div>
    </div>
    @if($kind==='destinations')
        @php($interestOptions = ['Pantai','Alam','Petualangan','Budaya','Sejarah','Snorkeling','Keluarga','Trekking','Kuliner'])
        <div class="border-top mt-3 pt-3">
            <div class="fw-semibold mb-2">Minat perjalanan <span class="text-secondary fw-normal small">(pilih satu atau lebih)</span></div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($interestOptions as $interest)
                    <label class="btn btn-sm {{ in_array($interest,$selectedInterests ?? [],true) ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
                        <input id="interest-{{ \Illuminate\Support\Str::slug($interest) }}" type="checkbox" class="form-check-input me-1" name="interests[]" value="{{ $interest }}" @checked(in_array($interest,$selectedInterests ?? [],true))>
                        {{ $interest }}
                    </label>
                @endforeach
            </div>
        </div>
    @endif
</form>
@if($kind==='destinations')
    <div class="alert alert-light border d-flex gap-3 align-items-start mb-4">
        <i class="bi bi-stars text-success fs-5"></i>
        <div><strong>Rekomendasi Content-Based Filtering</strong><div class="small text-secondary">{{ ($hasPreferences ?? false) ? 'Kata kunci diproses dengan stemming, lalu destinasi diurutkan memakai TF-IDF dan Cosine Similarity berdasarkan nama, kategori, lokasi, harga relatif, deskripsi, serta aktivitas/fasilitas.' : 'Masukkan kata kunci atau pilih minat. Sistem membandingkannya dengan nama, kategori, lokasi, harga relatif, deskripsi, dan aktivitas/fasilitas destinasi.' }}</div></div>
    </div>
@endif
<p id="{{ ($hasPreferences ?? false) ? 'cbf-ranked-summary' : 'catalog-summary' }}" class="small text-secondary mb-4">{{ $products->total() }} pilihan untuk perjalanan Anda{{ ($hasPreferences ?? false) ? ' · diurutkan berdasarkan kecocokan' : '' }}</p>
<div class="row g-4">
    @forelse($products as $product)
        <div class="col-md-6 col-lg-4">@include('public::partials.card')</div>
    @empty
        <div class="col-12 card text-center p-5"><i class="bi bi-search display-5 text-success mb-3"></i><h2 class="h4">Belum ada perjalanan yang cocok</h2><p>Coba kata kunci atau minat lain, atau lihat semua pilihan.</p><a href="{{ route($kind.'.index') }}">Lihat semua</a></div>
    @endforelse
</div>
<div class="mt-5">{{ $products->links() }}</div>
@endsection

