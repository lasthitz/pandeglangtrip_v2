
@extends('layouts.pengelola')

@section('page-title', 'Kelola Jadwal Tiket')

@section('manager-content')

@php
    $totalDestinasi = $daftarTiketDestinasi->total();
@endphp

<style>
    .uc04-index {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --muted: #78857E;
        --border: #E4EAE5;
        color: #203D32;
    }

    .uc04-index .schedule-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 36px;
        background: linear-gradient(
            125deg,
            #103F32 0%,
            #176B53 100%
        );
        color: #ffffff;
        margin-bottom: 30px;
        box-shadow: 0 12px 28px rgba(16,63,50,.12);
    }

    .uc04-index .schedule-hero::after {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(197,164,103,.25);
        border-radius: 50%;
        right: -70px;
        top: -90px;
        pointer-events: none;
    }

    .uc04-index .hero-eyebrow {
        color: #E5D1A5;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 14px;
    }

    .uc04-index .hero-title {
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 12px;
    }

    .uc04-index .hero-description {
        color: #D4E5DB;
        max-width: 580px;
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    .uc04-index .hero-icon {
        width: 76px;
        height: 76px;
        border: 1px solid rgba(197,164,103,.45);
        background: rgba(255,255,255,.07);
        color: #E5D1A5;
        border-radius: 22px;
        display: grid;
        place-items: center;
        font-size: 32px;
    }

    .uc04-index .hero-stat {
        margin-top: 26px;
        padding-top: 22px;
        border-top: 1px solid rgba(255,255,255,.16);
    }

    .uc04-index .hero-stat-label {
        font-size: 11px;
        color: #E5D1A5;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .uc04-index .hero-stat-value {
        font-size: 32px;
        color: #ffffff;
        font-weight: 700;
        line-height: 1.4;
    }

    .uc04-index .section-heading {
        font-size: 22px;
        font-weight: 700;
        color: var(--emerald);
        margin-bottom: 5px;
    }

    .uc04-index .section-description {
        font-size: 13px;
        color: var(--muted);
    }

    .uc04-index .destination-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
        transition: transform .25s, box-shadow .25s;
    }

    .uc04-index .destination-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(16,63,50,.10);
    }

    .uc04-index .destination-media {
        height: 190px;
        position: relative;
        overflow: hidden;
        background: #E8EEE9;
    }

    .uc04-index .destination-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .uc04-index .media-placeholder {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(
            135deg,
            #E8EEE9,
            #D5E4DA
        );
        color: #7B9A86;
        font-size: 46px;
    }

    .uc04-index .publication-status {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        background: #ffffff;
        box-shadow: 0 3px 12px rgba(0,0,0,.08);
    }

    .uc04-index .status-published {
        color: #176B53;
        background: #E6F5EC;
    }

    .uc04-index .status-draft {
        color: #896A33;
        background: #FFF3D7;
    }

    .uc04-index .status-inactive {
        color: #68746E;
        background: #EDF0EE;
    }

    .uc04-index .destination-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .uc04-index .destination-category {
        color: #9B7C42;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .8px;
        margin-bottom: 8px;
    }

    .uc04-index .destination-name {
        color: var(--emerald);
        font-size: 20px;
        font-weight: 700;
        overflow-wrap: anywhere;
        margin-bottom: 8px;
    }

    .uc04-index .destination-location {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .uc04-index .schedule-summary {
        border: 1px solid #E5ECE6;
        background: #F8FAF8;
        border-radius: 12px;
        padding: 14px;
        margin-top: auto;
        margin-bottom: 18px;
    }

    .uc04-index .schedule-label {
        font-size: 12px;
        color: #67796E;
    }

    .uc04-index .schedule-value {
        font-size: 13px;
        font-weight: 700;
        color: var(--emerald);
    }

    .uc04-index .schedule-progress {
        height: 6px;
        background: #E2EAE4;
        border-radius: 20px;
        overflow: hidden;
        margin-top: 12px;
    }

    .uc04-index .schedule-progress-fill {
        height: 100%;
        background: linear-gradient(
            90deg,
            #176B53,
            #5D9A79
        );
        border-radius: 20px;
    }

    .uc04-index .btn-manage {
        background: var(--green);
        color: #ffffff;
        border: 1px solid var(--green);
        border-radius: 11px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none;
        transition: background .2s;
    }

    .uc04-index .btn-manage:hover {
        color: #ffffff;
        background: var(--emerald);
    }

    .uc04-index .empty-state {
        background: #ffffff;
        border: 1px dashed #D1DFD5;
        border-radius: 20px;
        text-align: center;
        padding: 60px 24px;
    }

    .uc04-index .empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 24px;
        background: #EAF2EC;
        color: var(--green);
        display: grid;
        place-items: center;
        font-size: 34px;
        margin: 0 auto 22px;
    }

    @media (max-width: 576px) {
        .uc04-index .schedule-hero {
            padding: 24px;
            border-radius: 16px;
        }

        .uc04-index .hero-icon {
            display: none;
        }

        .uc04-index .destination-media {
            height: 180px;
        }

        .uc04-index .destination-body {
            padding: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .uc04-index .destination-card {
            transition: none;
        }

        .uc04-index .destination-card:hover {
            transform: none;
        }
    }
</style>

<div class="uc04-index">

    {{-- Hero Section --}}
    <section class="schedule-hero">

        <div class="d-flex justify-content-between
                    align-items-start gap-3">

            <div>
                <div class="hero-eyebrow">
                    PENGELOLAAN DESTINASI
                </div>

                <h1 class="hero-title">
                    Kelola Jadwal Tiket
                </h1>

                <p class="hero-description">
                    Kelola hari operasional, jam kunjungan,
                    serta kapasitas tiket dewasa dan anak
                    untuk setiap destinasi wisata Anda.
                </p>
            </div>

            <div class="hero-icon">
                <i class="bi bi-calendar3"></i>
            </div>

        </div>

        <div class="hero-stat">

            <div class="hero-stat-label">
                Total Destinasi Anda
            </div>

            <div class="hero-stat-value">
                {{ number_format($totalDestinasi, 0, ',', '.') }}
            </div>

            <div class="small text-white-50">
                Destinasi yang dapat dikelola jadwalnya
            </div>

        </div>

    </section>

    {{-- Section Heading --}}
    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="section-heading">
                Pilih Destinasi Wisata
            </h2>

            <p class="section-description mb-0">
                Pilih destinasi untuk mengatur jadwal
                operasional dan kuota tiket.
            </p>
        </div>

        <div class="small text-secondary">
            {{ $totalDestinasi }} destinasi
        </div>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Daftar Destinasi --}}
    <div class="row g-4">

        @forelse($daftarTiketDestinasi as $destinasi)

            @php
                $jumlahHari = (int) $destinasi->jadwal_tiket_count;

                $persentase = min(
                    100,
                    ($jumlahHari / 7) * 100
                );

                $statusClass = match(
                    $destinasi->status_publikasi
                ) {
                    'Dipublikasikan' => 'status-published',
                    'Nonaktif' => 'status-inactive',
                    default => 'status-draft',
                };
            @endphp

            <div class="col-12 col-md-6 col-xl-4">

                <article class="destination-card">

                    <div class="destination-media">

                        <div class="media-placeholder">
                            <i class="bi bi-image"></i>
                        </div>

                        @if(filled($destinasi->image_path))
                            <img
                                src="{{ $destinasi->image_url }}"
                                alt="{{ $destinasi->name }}"
                                loading="lazy"
                                style="position:relative;"
                                onerror="this.hidden=true;"
                            >
                        @endif

                        <div class="publication-status
                                    {{ $statusClass }}">
                            {{ $destinasi->status_publikasi }}
                        </div>

                    </div>

                    <div class="destination-body">

                        <div class="destination-category">
                            {{ $destinasi->kategori
                                ?: 'Destinasi Wisata' }}
                        </div>

                        <h3 class="destination-name">
                            {{ $destinasi->name }}
                        </h3>

                        <div class="destination-location">
                            <i class="bi bi-geo-alt me-1"></i>

                            {{ $destinasi->location
                                ?: 'Lokasi belum dilengkapi' }}
                        </div>

                        <div class="schedule-summary">

                            <div class="d-flex
                                        justify-content-between
                                        align-items-center gap-2">

                                <span class="schedule-label">
                                    <i class="bi bi-calendar-week me-1"></i>
                                    Hari operasional
                                </span>

                                <span class="schedule-value">
                                    {{ $jumlahHari }} / 7 hari
                                </span>

                            </div>

                            <div class="schedule-progress">

                                <div
                                    class="schedule-progress-fill"
                                    style="width: {{ $persentase }}%"
                                ></div>

                            </div>

                            <div class="small text-secondary mt-2">

                                @if($jumlahHari === 0)
                                    Belum memiliki jadwal operasional.
                                @elseif($jumlahHari >= 7)
                                    Beroperasi setiap hari.
                                @else
                                    {{ 7 - $jumlahHari }}
                                    hari tidak beroperasi.
                                @endif

                            </div>

                        </div>

                        <a
                            href="{{ route(
                                'pengelola.jadwal-tiket.jadwal',
                                ['idTiketDestinasi' => $destinasi->id]
                            ) }}"
                            class="btn-manage"
                        >
                            <span>
                                <i class="bi bi-calendar-check me-2"></i>
                                Kelola Jadwal
                            </span>

                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </article>

            </div>

        @empty

            <div class="col-12">

                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="bi bi-calendar2-x"></i>
                    </div>

                    <h3 class="section-heading">
                        Belum Ada Destinasi
                    </h3>

                    <p class="section-description mb-4">
                        Tambahkan tiket destinasi terlebih
                        dahulu untuk mulai mengelola jadwal.
                    </p>

                    <a
                        href="{{ route(
                            'pengelola.tiket-destinasi.tambah'
                        ) }}"
                        class="btn btn-manage d-inline-flex gap-3"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Tambah Destinasi
                    </a>

                </div>

            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if($daftarTiketDestinasi->hasPages())

        <div class="d-flex justify-content-center mt-4">
            {{ $daftarTiketDestinasi->links() }}
        </div>

    @endif

</div>

@endsection
