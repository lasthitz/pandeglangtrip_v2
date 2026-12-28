@extends('layouts.app')

@section('title', 'Ulasan Destinasi | PandeglangTrip')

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

    .destinasi-image {
        width: 160px;
        height: 120px;
        object-fit: cover;
        border-radius: 12px;
    }

    .rating-angka {
        font-size: 54px;
        font-weight: 700;
        color: #174c3c;
        line-height: 1.1;
    }

    .rating-progress {
        height: 9px;
        background: #e9eeea;
        border-radius: 20px;
    }

    .rating-progress .progress-bar {
        background: #d4a437;
        border-radius: 20px;
    }

    .ulasan-avatar {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #e8f2ec;
        color: #176b53;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ulasan-photo {
        width: 110px;
        height: 100px;
        object-fit: cover;
        border-radius: 10px;
    }

    .percakapan-publik {
        border-left: 3px solid #b6cfc1;
        padding-left: 16px;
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

    @media (max-width: 576px) {

        .destinasi-image {
            width: 95px;
            height: 95px;
        }

        .rating-angka {
            font-size: 44px;
        }

        .ulasan-photo {
            width: 85px;
            height: 85px;
        }

        .percakapan-publik {
            padding-left: 10px;
        }

    }
</style>

@php

    $distribusiRating = [];

    for ($bintang = 1; $bintang <= 5; $bintang++) {

        $distribusiRating[$bintang] = (int) data_get(
            $statistikRating,
            'rating_' . $bintang,
            0
        );

    }

    $jumlahUlasan = array_sum($distribusiRating);

    $totalNilaiRating = 0;

    foreach ($distribusiRating as $bintang => $jumlah) {

        $totalNilaiRating += $bintang * $jumlah;

    }

    $rataRataRating = $jumlahUlasan > 0
        ? $totalNilaiRating / $jumlahUlasan
        : 0;

@endphp

<div class="mx-auto" style="max-width: 1000px;">

    {{-- NAVIGASI --}}

    <a href="{{ route('destinations.index') }}"
       class="text-success text-decoration-none">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali ke destinasi

    </a>

    {{-- JUDUL HALAMAN --}}

    <div class="my-4">

        <span class="eyebrow">

            CERITA PERJALANAN

        </span>

        <h1 class="h2 ulasan-heading mt-2 mb-2">

            Ulasan wisatawan

        </h1>

        <p class="text-secondary mb-0">

            Kenali destinasi melalui pengalaman
            wisatawan yang telah berkunjung.

        </p>

    </div>

    {{-- INFORMASI DESTINASI --}}

    <section class="card ulasan-card p-3 p-md-4 mb-4">

        <div class="d-flex align-items-center gap-3">

            @if($tiketDestinasi->image_url)

                <img
                    src="{{ $tiketDestinasi->image_url }}"
                    alt="{{ $tiketDestinasi->name }}"
                    class="destinasi-image">

            @endif

            <div class="flex-grow-1">

                <small class="text-secondary">

                    Destinasi wisata

                </small>

                <h2 class="h4 ulasan-heading mt-1 mb-2">

                    {{ $tiketDestinasi->name }}

                </h2>

                <div class="small text-secondary">

                    <i class="bi bi-star-fill
                              text-warning me-1"></i>

                    {{ number_format(
                        $rataRataRating,
                        1,
                        ',',
                        '.'
                    ) }}

                    <span class="mx-1">·</span>

                    {{ $jumlahUlasan }} ulasan wisatawan

                </div>

            </div>

        </div>

    </section>

    {{-- STATISTIK RATING --}}

    <section class="card ulasan-card p-3 p-md-4 mb-4">

        <h2 class="h5 ulasan-heading mb-4">

            Penilaian wisatawan

        </h2>

        <div class="row g-4 align-items-center">

            {{-- RATA-RATA RATING --}}

            <div class="col-md-4 text-center">

                <div class="rating-angka">

                    {{ number_format(
                        $rataRataRating,
                        1,
                        ',',
                        '.'
                    ) }}

                    <span class="fs-5 text-secondary
                                 fw-normal">

                        /5

                    </span>

                </div>

                <div class="text-warning fs-4 my-2"
                     aria-label="Rata-rata penilaian">

                    @for($i = 1; $i <= 5; $i++)

                        @if($rataRataRating >= $i)

                            <i class="bi bi-star-fill"></i>

                        @elseif($rataRataRating >= $i - 0.5)

                            <i class="bi bi-star-half"></i>

                        @else

                            <i class="bi bi-star"></i>

                        @endif

                    @endfor

                </div>

                <p class="small text-secondary mb-0">

                    Berdasarkan {{ $jumlahUlasan }}
                    ulasan wisatawan

                </p>

            </div>

            {{-- DISTRIBUSI RATING --}}

            <div class="col-md-8">

                @for($bintang = 5; $bintang >= 1; $bintang--)

                    @php

                        $jumlah = $distribusiRating[$bintang];

                        $persentase = $jumlahUlasan > 0
                            ? ($jumlah / $jumlahUlasan) * 100
                            : 0;

                    @endphp

                    <div class="d-flex align-items-center
                                gap-3 mb-3">

                        <div class="small text-nowrap">

                            {{ $bintang }}

                            <i class="bi bi-star-fill
                                      text-warning ms-1"></i>

                        </div>

                        <div class="progress rating-progress
                                    flex-grow-1"
                             role="progressbar"
                             aria-label="Rating {{ $bintang }} bintang"
                             aria-valuenow="{{ $persentase }}"
                             aria-valuemin="0"
                             aria-valuemax="100">

                            <div class="progress-bar"
                                 style="width: {{ $persentase }}%;">

                            </div>

                        </div>

                        <div class="small text-secondary text-end"
                             style="min-width: 32px;">

                            {{ $jumlah }}

                        </div>

                    </div>

                @endfor

            </div>

        </div>

    </section>

    {{-- DAFTAR ULASAN PUBLIK --}}

    <div class="d-flex flex-wrap
                justify-content-between
                align-items-center gap-2 mb-3">

        <h2 class="h5 ulasan-heading mb-0">

            Semua ulasan

        </h2>

        <small class="text-secondary">

            {{ $jumlahUlasan }} ulasan · Terbaru

        </small>

    </div>

    @forelse($daftarUlasan as $ulasan)

        <article class="card ulasan-card
                        p-3 p-md-4 mb-3">

            {{-- IDENTITAS WISATAWAN --}}

            <div class="d-flex align-items-center
                        gap-3 mb-3">

                <div class="ulasan-avatar">

                    <i class="bi bi-person-fill fs-5"></i>

                </div>

                <div class="flex-grow-1">

                    <h3 class="h6 mb-1">

                        {{ $ulasan->pemesanan?->user?->name
                            ?? 'Wisatawan' }}

                    </h3>

                    <small class="text-secondary">

                        {{ $ulasan->created_at
                            ->format('d M Y, H:i') }}

                        @if($ulasan->updated_at
                            ->gt($ulasan->created_at))

                            · Diubah

                        @endif

                    </small>

                </div>

            </div>

            {{-- RATING ULASAN --}}

            <div class="text-warning fs-5 mb-2">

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

            <p class="text-break mt-3 mb-3"
               style="white-space: pre-wrap;">{{ $ulasan->teks_ulasan }}</p>

            {{-- FOTO DAN VIDEO ULASAN --}}

            @if($ulasan->media->isNotEmpty())

                <div class="d-flex flex-wrap gap-2 mb-3">

                    @foreach($ulasan->media as $media)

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
                                    alt="Dokumentasi wisatawan"
                                    class="ulasan-photo"
                                    loading="lazy">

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

            {{-- PERCAKAPAN PUBLIK --}}

            @php

                $percakapanAktif = $ulasan->percakapan
                    ->filter(fn ($pesan) => !$pesan->trashed());

            @endphp

            @if($percakapanAktif->isNotEmpty())

                <div class="mt-3">

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-success"
                        data-bs-toggle="collapse"
                        data-bs-target="#percakapan{{ $ulasan->id_ulasan }}"
                        aria-expanded="false"
                        aria-controls="percakapan{{ $ulasan->id_ulasan }}">

                        <i class="bi bi-chat-dots me-1"></i>

                        Lihat percakapan

                        ({{ $percakapanAktif->count() }})

                        <i class="bi bi-chevron-down ms-1"></i>

                    </button>

                    <div class="collapse mt-3"
                         id="percakapan{{ $ulasan->id_ulasan }}">

                        <div class="percakapan-publik">

                            @foreach($percakapanAktif as $pesan)

                                @php

                                    $milikPengelola =
                                        $pesan->id_pengelola !== null;

                                @endphp

                                <div class="{{ $milikPengelola
                                    ? 'pesan-pengelola'
                                    : 'pesan-wisatawan' }}
                                    p-3 mb-2">

                                    <div class="d-flex
                                                flex-wrap
                                                align-items-center
                                                gap-2 mb-1">

                                        <i class="bi {{ $milikPengelola
                                            ? 'bi-building'
                                            : 'bi-person-circle' }}
                                            text-success"></i>

                                        <strong class="small
                                                       ulasan-heading">

                                            {{ $milikPengelola
                                                ? 'Pengelola destinasi'
                                                : ($pesan->wisatawan?->name
                                                    ?? 'Wisatawan') }}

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

                                    <p class="small text-break
                                              mt-2 mb-0"
                                       style="white-space: pre-wrap;">{{ $pesan->teks_pesan }}</p>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

            @endif

        </article>

    @empty

        <section class="card ulasan-card p-5 text-center">

            <i class="bi bi-chat-square-heart
                      display-5 text-success mb-3"></i>

            <h3 class="h5 ulasan-heading">

                Belum ada ulasan wisatawan

            </h3>

            <p class="small text-secondary mb-0">

                Ulasan dari wisatawan yang telah
                berhasil melakukan pembayaran tiket destinasi
                akan ditampilkan di halaman ini.

            </p>

        </section>

    @endforelse

    {{-- PAGINATION --}}

    @if($daftarUlasan->hasPages())

        <div class="d-flex justify-content-between
                    align-items-center gap-2 mt-4">

            @if($daftarUlasan->onFirstPage())

                <span class="btn btn-outline-secondary disabled">

                    <i class="bi bi-chevron-left me-1"></i>

                    Sebelumnya

                </span>

            @else

                <a href="{{ $daftarUlasan->previousPageUrl() }}"
                   class="btn btn-outline-success">

                    <i class="bi bi-chevron-left me-1"></i>

                    Sebelumnya

                </a>

            @endif

            <small class="text-secondary text-center">

                Halaman {{ $daftarUlasan->currentPage() }}
                dari {{ $daftarUlasan->lastPage() }}

            </small>

            @if($daftarUlasan->hasMorePages())

                <a href="{{ $daftarUlasan->nextPageUrl() }}"
                   class="btn btn-outline-success">

                    Berikutnya

                    <i class="bi bi-chevron-right ms-1"></i>

                </a>

            @else

                <span class="btn btn-outline-secondary disabled">

                    Berikutnya

                    <i class="bi bi-chevron-right ms-1"></i>

                </span>

            @endif

        </div>

    @endif

</div>

@endsection
