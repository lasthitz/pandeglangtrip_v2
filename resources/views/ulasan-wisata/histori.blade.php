@extends('layouts.app')

@section('title', 'Histori Ulasan | PandeglangTrip')

@section('content')

<style>
    .ulasan-card {
        border: 1px solid #e5ebe7;
        border-radius: 18px;
        background: #ffffff;
    }

    .ulasan-heading {
        color: #174c3c;
    }

    .ulasan-photo {
        width: 120px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
    }

    .ulasan-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f2ec;
        color: #176b53;
    }

    .pesan-pengelola {
        background: #f0f7f3;
        border: 1px solid #dcebe2;
        border-radius: 12px;
    }

    .pesan-wisatawan {
        background: #f8f9fa;
        border: 1px solid #e5ebe7;
        border-radius: 12px;
    }

    .pesan-terhapus {
        background: #f8f9fa;
        border: 1px dashed #d7ddd9;
        border-radius: 12px;
    }

    .histori-info {
        background: #fff9eb;
        border: 1px solid #efe1bb;
        border-radius: 12px;
        color: #856523;
    }

    @media (max-width: 576px) {

        .ulasan-photo {
            width: 95px;
            height: 95px;
        }

    }
</style>

<div class="mx-auto" style="max-width: 920px;">

    {{-- NAVIGASI --}}

    <a href="{{ route(
        'ulasan-wisata.index',
        $pemesanan->id
    ) }}"
       class="text-success text-decoration-none">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali ke pengelolaan ulasan

    </a>

    {{-- JUDUL HALAMAN --}}

    <div class="my-4">

        <span class="eyebrow">

            PENGALAMAN WISATA

        </span>

        <h1 class="h2 ulasan-heading mt-2">

            Histori ulasan

        </h1>

        <p class="text-secondary mb-0">

            Lihat kembali pengalaman perjalanan dan
            riwayat percakapan yang telah diarsipkan.

        </p>

    </div>

    {{-- INFORMASI HISTORI --}}

    <div class="histori-info p-3 mb-4">

        <div class="d-flex align-items-start gap-3">

            <i class="bi bi-archive fs-4"></i>

            <div>

                <strong>

                    Ulasan telah diarsipkan

                </strong>

                <p class="small mt-1 mb-0">

                    Ulasan ini tidak lagi ditampilkan
                    kepada publik. Informasi dan riwayat
                    percakapan hanya dapat dibaca.

                </p>

            </div>

        </div>

    </div>

    {{-- INFORMASI PEMESANAN --}}

    <section class="card ulasan-card p-3 p-md-4 mb-4">

        <div class="d-flex align-items-center gap-3">

            @if($pemesanan->bookable?->image_url)

                <img
                    src="{{ $pemesanan->bookable->image_url }}"
                    alt="{{ $pemesanan->bookable->name }}"
                    class="ulasan-photo">

            @endif

            <div class="flex-grow-1">

                <small class="text-secondary">

                    Destinasi wisata

                </small>

                <h2 class="h5 ulasan-heading mt-1 mb-2">

                    {{ $pemesanan->bookable?->name
                        ?? 'Destinasi wisata' }}

                </h2>

                <div class="small text-secondary mb-1">

                    <i class="bi bi-ticket-perforated me-1"></i>

                    {{ $pemesanan->booking_code }}

                </div>

                <div class="small text-secondary">

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $pemesanan->schedule?->visit_date
                        ?->format('d M Y') ?? '-' }}

                </div>

            </div>

        </div>

    </section>

    {{-- DETAIL HISTORI ULASAN --}}

    <section class="card ulasan-card p-3 p-md-4 mb-4">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-start gap-3 mb-3">

            <div class="d-flex align-items-center gap-3">

                <div class="ulasan-avatar">

                    <i class="bi bi-person-fill fs-5"></i>

                </div>

                <div>

                    <h2 class="h6 mb-1">

                        {{ auth()->user()->name }}

                    </h2>

                    <small class="text-secondary">

                        Dibuat pada

                        {{ $ulasan->created_at
                            ->format('d M Y, H:i') }}

                    </small>

                </div>

            </div>

            <span class="badge bg-secondary">

                <i class="bi bi-archive me-1"></i>

                Diarsipkan

            </span>

        </div>

        {{-- RATING --}}

        <div class="text-warning fs-5 mb-3">

            @for($i = 1; $i <= 5; $i++)

                <i class="bi {{ $i <= $ulasan->rating
                    ? 'bi-star-fill'
                    : 'bi-star' }}"></i>

            @endfor

            <span class="text-dark small ms-2">

                {{ $ulasan->rating }}/5

            </span>

        </div>

        {{-- TEKS ULASAN --}}

        <p class="text-break"
           style="white-space: pre-wrap;">{{ $ulasan->teks_ulasan }}</p>

        {{-- DOKUMENTASI --}}

        @if($mediaUlasan->isNotEmpty())

            <hr>

            <h3 class="h6 ulasan-heading mb-3">

                Dokumentasi perjalanan

            </h3>

            <div class="d-flex flex-wrap gap-2 mb-3">

                @foreach($mediaUlasan as $media)

                    @if($media->jenis_media === 'foto')

                        <a href="{{ route(
                            'ulasan-wisata.media',
                            $media->id_media
                        ) }}"
                           target="_blank"
                           rel="noopener">

                            <img
                                src="{{ route(
                                    'ulasan-wisata.media',
                                    $media->id_media
                                ) }}"
                                alt="Foto histori ulasan"
                                class="ulasan-photo">

                        </a>

                    @elseif($media->jenis_media === 'video')

                        <video
                            controls
                            preload="metadata"
                            class="rounded"
                            style="width: 280px;
                                   max-width: 100%;">

                            <source
                                src="{{ route(
                                    'ulasan-wisata.media',
                                    $media->id_media
                                ) }}"
                                type="video/mp4">

                        </video>

                    @endif

                @endforeach

            </div>

        @endif

        {{-- INFORMASI WAKTU --}}

        <div class="bg-light rounded-3 p-3 mt-3">

            <div class="small text-secondary">

                <i class="bi bi-pencil me-2"></i>

                Terakhir diperbarui:

                {{ $ulasan->updated_at
                    ->format('d M Y, H:i') }}

            </div>

            <div class="small text-secondary mt-2">

                <i class="bi bi-clock-history me-2"></i>

                Diarsipkan pada:

                {{ $ulasan->deleted_at
                    ?->format('d M Y, H:i') }}

            </div>

        </div>

    </section>

    {{-- HISTORI PERCAKAPAN --}}

    <section class="card ulasan-card p-3 p-md-4">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-start gap-2 mb-4">

            <div>

                <h2 class="h5 ulasan-heading mb-2">

                    <i class="bi bi-chat-dots me-2"></i>

                    Histori percakapan

                </h2>

                <p class="small text-secondary mb-0">

                    Riwayat tanggapan pengelola dan
                    balasan wisatawan.

                </p>

            </div>

            <span class="badge bg-light
                         text-secondary border">

                <i class="bi bi-lock me-1"></i>

                Hanya baca

            </span>

        </div>

        {{-- DAFTAR PERCAKAPAN --}}

        @forelse($percakapan as $pesan)

            @if($pesan->trashed())

                <div class="pesan-terhapus p-3 mb-3">

                    <small class="text-secondary fst-italic">

                        <i class="bi bi-trash me-1"></i>

                        Pesan ini telah dihapus.

                    </small>

                </div>

            @else

                @php

                    $milikPengelola =
                        $pesan->id_pengelola !== null;

                    $milikSendiri =
                        !$milikPengelola &&
                        (int) $pesan->id_wisatawan
                            === (int) auth()->id();

                @endphp

                <div class="{{ $milikPengelola
                    ? 'pesan-pengelola'
                    : 'pesan-wisatawan' }} p-3 mb-3">

                    <div class="d-flex
                                align-items-start gap-3">

                        <div class="ulasan-avatar">

                            <i class="bi {{ $milikPengelola
                                ? 'bi-building'
                                : 'bi-person-fill' }}"></i>

                        </div>

                        <div class="flex-grow-1"
                             style="min-width: 0;">

                            <div class="d-flex flex-wrap
                                        justify-content-between
                                        align-items-center gap-2">

                                <strong class="small ulasan-heading">

                                    {{ $milikPengelola
                                        ? 'Pengelola destinasi'
                                        : ($milikSendiri
                                            ? 'Anda'
                                            : 'Wisatawan') }}

                                </strong>

                                @if($milikPengelola)

                                    <span class="badge bg-success">

                                        Pengelola

                                    </span>

                                @endif

                            </div>

                            <small class="text-secondary">

                                {{ $pesan->created_at
                                    ->format('d M Y, H:i') }}

                                @if($pesan->updated_at
                                    ->gt($pesan->created_at))

                                    · Diubah

                                @endif

                            </small>

                            <p class="mt-3 mb-0 text-break"
                               style="white-space: pre-wrap;">{{ $pesan->teks_pesan }}</p>

                        </div>

                    </div>

                </div>

            @endif

        @empty

            <div class="text-center py-4 text-secondary">

                <i class="bi bi-chat-square-text fs-2"></i>

                <p class="small mt-3 mb-0">

                    Tidak ada riwayat percakapan.

                </p>

            </div>

        @endforelse

        {{-- INFORMASI HANYA BACA --}}

        <div class="bg-light border rounded-3
                    p-3 mt-3">

            <div class="d-flex align-items-center gap-2">

                <i class="bi bi-lock text-secondary"></i>

                <small class="text-secondary">

                    Percakapan yang telah diarsipkan
                    tidak dapat diubah, dihapus,
                    maupun diberikan balasan baru.

                </small>

            </div>

        </div>

    </section>

    {{-- TOMBOL KEMBALI --}}

    <div class="text-end mt-4">

        <a href="{{ route(
            'ulasan-wisata.index',
            $pemesanan->id
        ) }}"
           class="btn btn-outline-success px-4">

            <i class="bi bi-arrow-left me-1"></i>

            Kembali

        </a>

    </div>

</div>

@endsection
