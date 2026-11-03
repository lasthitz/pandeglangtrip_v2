@extends('layouts.app')
@section('title', 'Kredit foto · PandeglangTrip')
@section('content')
<div class="catalog-header mb-5">
    <span class="eyebrow">DI BALIK SETIAP PERJALANAN</span>
    <h1 class="mt-2">Kredit foto</h1>
    <p class="text-secondary">Terima kasih kepada para fotografer yang membagikan keindahan Pandeglang dan Ujung Kulon melalui Wikimedia Commons.</p>
</div>
<div class="row g-4">
    @foreach(config('travel_images.credits') as $photo)
        <div class="col-md-6">
            <article class="card overflow-hidden h-100">
                <img src="{{ asset($photo['path']) }}" alt="{{ $photo['title'] }}" class="card-img-top" loading="lazy" decoding="async">
                <div class="card-body p-4">
                    <h2 class="h5">{{ $photo['title'] }}</h2>
                    <p class="mb-2">Foto oleh <strong>{{ $photo['author'] }}</strong>.</p>
                    <p class="small mb-2">
                        <a href="{{ $photo['source_url'] }}" target="_blank" rel="noopener noreferrer">Sumber foto asli di Wikimedia Commons <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                    </p>
                    <p class="small mb-2">Lisensi: <a href="{{ config('travel_images.license.url') }}" target="_blank" rel="noopener noreferrer">{{ config('travel_images.license.name') }}</a>.</p>
                    <p class="small text-secondary mb-0">{{ $photo['changes'] }}</p>
                </div>
            </article>
        </div>
    @endforeach
</div>
<p class="small text-secondary mt-4">Foto yang telah disesuaikan dibagikan kembali dengan lisensi yang sama. Lisensi foto berlaku untuk aset foto tersebut.</p>
@endsection

