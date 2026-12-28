
@extends('layouts.pengelola')

@section('title', 'Detail Destinasi | PandeglangTrip')
@section('page-title', 'Detail Tiket Destinasi')

@section('manager-content')

@php
    $destinasi = $detailTiketDestinasi;

    $statusClass = match($destinasi->status_publikasi) {
        'Dipublikasikan' => 'status-published',
        'Nonaktif' => 'status-inactive',
        default => 'status-draft',
    };

    $informasiLengkap = collect([
        $destinasi->name,
        $destinasi->kategori,
        $destinasi->description,
        $destinasi->location,
        $destinasi->fasilitas,
        $destinasi->ketentuan_umum,
    ])->every(fn ($nilai) => filled($nilai));

    $mediaLengkap = filled($destinasi->image_path)
        || filled($destinasi->video_path);

    $tiketLengkap = $destinasi->price !== null
        && $destinasi->price >= 0
        && filled($destinasi->ketentuan_tiket);

    $persyaratan = [
        [
            'label' => 'Informasi destinasi lengkap',
            'lengkap' => $informasiLengkap,
        ],
        [
            'label' => 'Foto atau video tersedia',
            'lengkap' => $mediaLengkap,
        ],
        [
            'label' => 'Harga dan ketentuan tiket lengkap',
            'lengkap' => $tiketLengkap,
        ],
        [
            'label' => 'Tiket berstatus Aktif',
            'lengkap' => $destinasi->is_active,
        ],
    ];

    $jumlahLengkap = collect($persyaratan)
        ->where('lengkap', true)
        ->count();

    $persentase = ($jumlahLengkap / count($persyaratan)) * 100;
@endphp

<style>
    .uc03-detail {
        --primary: #176B53;
        --surface: var(--bs-body-bg, #FFFFFF);
        --border: var(--bs-border-color, #E5EBE7);
        --muted: var(--bs-secondary-color, #78877F);
    }

    .uc03-detail .detail-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .uc03-detail .hero-media {
        position: relative;
        height: 340px;
        overflow: hidden;
        border-radius: 18px;
        background: #E7F2EB;
        margin-bottom: 22px;
    }

    .uc03-detail .hero-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .uc03-detail .media-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 12px;
        color: var(--primary);
    }

    .uc03-detail .media-placeholder i {
        font-size: 48px;
    }

    .uc03-detail .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            transparent 25%,
            rgba(9,36,25,.8) 100%
        );
        pointer-events: none;
    }

    .uc03-detail .hero-caption {
        position: absolute;
        left: 28px;
        right: 28px;
        bottom: 26px;
        color: #FFFFFF;
    }

    .uc03-detail .hero-caption h2 {
        font-size: clamp(23px, 3vw, 34px);
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
        margin-bottom: 10px;
    }

    .uc03-detail .hero-caption p {
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
        color: #EDF5F0;
    }

    .uc03-detail .status-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    .uc03-detail .status-draft {
        background: #FFF3DB;
        color: #956A18;
    }

    .uc03-detail .status-published {
        background: #E2F5E9;
        color: #19764A;
    }

    .uc03-detail .status-inactive {
        background: #EDF0F2;
        color: #58636D;
    }

    .uc03-detail .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 18px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .uc03-detail .panel-title {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .uc03-detail .panel-description {
        font-size: 12px;
        color: var(--muted);
        margin: 6px 0 0;
        line-height: 1.7;
    }

    .uc03-detail .info-label {
        font-size: 11px;
        color: var(--muted);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .uc03-detail .info-value {
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .uc03-detail .info-empty {
        color: var(--muted);
        font-style: italic;
        font-size: 12px;
    }

    .uc03-detail .info-section {
        margin-bottom: 24px;
    }

    .uc03-detail .info-section:last-child {
        margin-bottom: 0;
    }

    .uc03-detail .info-icon {
        color: var(--primary);
        margin-right: 6px;
    }

    .uc03-detail .video-player {
        width: 100%;
        max-height: 360px;
        border-radius: 12px;
        background: #111111;
    }

    .uc03-detail .ticket-card {
        padding: 22px;
        border-radius: 15px;
        background: linear-gradient(
            125deg, #103F32, #237D61
        );
        color: #FFFFFF;
        margin-bottom: 22px;
    }

    .uc03-detail .ticket-caption {
        font-size: 11px;
        color: #C2E3D3;
        letter-spacing: 1.2px;
        font-weight: 600;
    }

    .uc03-detail .ticket-price {
        font-size: 29px;
        font-weight: 700;
        margin: 12px 0;
        overflow-wrap: anywhere;
    }

    .uc03-detail .ticket-divider {
        border-top: 1px dashed rgba(255,255,255,.4);
        margin: 18px 0;
    }

    .uc03-detail .metric-card {
        height: 100%;
        border: 1px solid var(--border);
        background: var(--surface);
        border-radius: 14px;
        padding: 17px;
    }

    .uc03-detail .metric-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #E7F2EB;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .uc03-detail .metric-number {
        font-size: 25px;
        font-weight: 700;
    }

    .uc03-detail .metric-label {
        font-size: 11px;
        color: var(--muted);
        margin-top: 4px;
    }

    .uc03-detail .progress {
        height: 7px;
        border-radius: 10px;
    }

    .uc03-detail .progress-bar {
        background: var(--primary);
    }

    .uc03-detail .check-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 14px;
    }

    .uc03-detail .check-item:last-child {
        margin-bottom: 0;
    }

    .uc03-detail .btn {
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .uc03-detail .btn-manage {
        background: #176B53;
        color: #FFFFFF;
        border-color: #176B53;
    }

    .uc03-detail .btn-manage:hover {
        background: #10513F;
        color: #FFFFFF;
    }

    .uc03-detail .status-note {
        font-size: 12px;
        line-height: 1.8;
        color: var(--muted);
    }

    .uc03-detail .danger-panel {
        border: 1px solid rgba(220,53,69,.25);
        border-radius: 16px;
        padding: 22px;
        background: var(--surface);
    }

    .uc03-detail .danger-title {
        font-size: 14px;
        color: #DC3545;
        font-weight: 700;
    }

    @media (max-width: 767px) {
        .uc03-detail .hero-media {
            height: 240px;
        }

        .uc03-detail .hero-caption {
            left: 18px;
            right: 18px;
            bottom: 18px;
        }

        .uc03-detail .detail-panel {
            padding: 18px;
        }
    }
        /* ========================================
       UC-03 — PREMIUM DESTINATION DETAIL
       EMERALD & GOLD
       ======================================== */

    .pt-manager .pt-main {
        --detail-emerald: #103F32;
        --detail-green: #176B53;
        --detail-gold: #C5A467;
        --detail-gold-soft: #F4EDDE;
    }

    /* Panel informasi destinasi */

    .pt-manager .pt-main .card {
        border-radius: 18px;
        border-color: #E4E9E4;
        box-shadow: 0 5px 20px rgba(16,63,50,.035);
    }

    .pt-manager .pt-main .card-title {
        font-weight: 700;
        letter-spacing: -.3px;
    }

    .pt-manager .pt-main .card-header {
        background: transparent;
        border-bottom: 1px solid #E4E9E4;
        padding: 20px 24px;
    }

    /* Foto dan video destinasi */

    .pt-manager .pt-main .card img {
        border-radius: 14px;
    }

    .pt-manager .pt-main video {
        width: 100%;
        border-radius: 14px;
        background: #0B3026;
    }

    /* Tombol utama */

    .pt-manager .pt-main .btn-primary,
    .pt-manager .pt-main .btn-success {
        background: linear-gradient(
            120deg, #103F32, #176B53
        );
        border-color: #176B53;
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    .pt-manager .pt-main .btn-primary:hover,
    .pt-manager .pt-main .btn-success:hover {
        background: #0B3026;
        border-color: #C5A467;
        color: #E5D1A5;
    }

    /* Tombol perubahan informasi */

    .pt-manager .pt-main .btn-outline-success {
        color: #176B53;
        border-color: #C5A467;
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    .pt-manager .pt-main .btn-outline-success:hover {
        background: #F4EDDE;
        border-color: #C5A467;
        color: #103F32;
    }

    /* Tombol kembali dan tindakan sekunder */

    .pt-manager .pt-main .btn-outline-secondary {
        border-radius: 10px;
        padding: 11px 20px;
    }

    /* Tindakan penonaktifan */

    .pt-manager .pt-main .btn-warning,
    .pt-manager .pt-main .btn-outline-warning {
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    /* Tindakan penghapusan */

    .pt-manager .pt-main .btn-danger,
    .pt-manager .pt-main .btn-outline-danger {
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    /* Status publikasi */

    .pt-manager .pt-main .badge {
        font-size: 11px;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 7px;
    }

    /* Notifikasi sistem */

    .pt-manager .pt-main .alert {
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.8;
    }

    /* Navigasi tab apabila tersedia */

    .pt-manager .pt-main .nav-tabs {
        border-bottom-color: #E4E9E4;
    }

    .pt-manager .pt-main .nav-tabs .nav-link {
        color: #78877F;
        font-weight: 500;
    }

    .pt-manager .pt-main .nav-tabs .nav-link.active {
        color: #103F32;
        border-bottom: 2px solid #C5A467;
        font-weight: 600;
    }

    /* Tampilan responsif */

    @media (max-width: 767px) {

        .pt-manager .pt-main .card-header {
            padding: 16px;
        }

        .pt-manager .pt-main .btn {
            font-size: 12px;
        }
    }
</style>

<div class="uc03-detail">

    {{-- Navigasi --}}
    <a href="{{ route('pengelola.tiket-destinasi.index') }}"
       class="text-secondary text-decoration-none small">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Daftar Destinasi

    </a>

    {{-- Header halaman --}}
    <div class="d-flex flex-wrap
                justify-content-between
                align-items-center gap-3 my-4">

        <div>
            <h2 class="fw-bold fs-4 mb-2">
                Detail Tiket Destinasi
            </h2>

            <p class="text-secondary small mb-0">
                Kelola informasi dan status destinasi wisata Anda.
            </p>
        </div>

        <span class="status-label {{ $statusClass }}">
            <i class="bi bi-circle-fill"
               style="font-size: 7px;"></i>

            {{ $destinasi->status_publikasi }}
        </span>

    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3"
             role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger rounded-3"
             role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3"
             role="alert">

            <strong>Tindakan belum dapat dilakukan.</strong>

            <ul class="mb-0 mt-2 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- Foto dan identitas destinasi --}}
    <section class="hero-media">

        @if(filled($destinasi->image_path))

            <img src="{{ $destinasi->image_url }}"
                 alt="Foto {{ $destinasi->name }}">

        @else

            <div class="media-placeholder">
                <i class="bi bi-image"></i>
                <span class="small">
                    Foto destinasi belum tersedia
                </span>
            </div>

        @endif

        <div class="hero-overlay"></div>

        <div class="hero-caption">

            <div class="small mb-2">

                {{ $destinasi->kategori ?? 'Belum dikategorikan' }}

            </div>

            <h2>{{ $destinasi->name }}</h2>

            <p>
                <i class="bi bi-geo-alt me-1"></i>

                {{ $destinasi->location ?? 'Alamat belum dilengkapi' }}
            </p>

        </div>

    </section>

    {{-- Ringkasan data aktual --}}
    @php
        $ringkasan = [
            [
                'label' => 'Jadwal Terdaftar',
                'jumlah' => $destinasi->schedules_count,
                'icon' => 'bi-calendar3',
            ],
            [
                'label' => 'Total Pemesanan',
                'jumlah' => $destinasi->bookings_count,
                'icon' => 'bi-ticket-perforated',
            ],
            [
                'label' => 'Total Ulasan',
                'jumlah' => $destinasi->reviews_count,
                'icon' => 'bi-chat-square-text',
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">

        @foreach($ringkasan as $item)

            <div class="col-4">

                <div class="metric-card">

                    <div class="metric-icon">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>

                    <div class="metric-number">
                        {{ number_format($item['jumlah'], 0, ',', '.') }}
                    </div>

                    <div class="metric-label">
                        {{ $item['label'] }}
                    </div>

                </div>

            </div>

        @endforeach

    </div>

    <div class="row g-4">

        {{-- Kolom informasi destinasi --}}
        <div class="col-xl-8">

            <section class="detail-panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">
                            Informasi Destinasi
                        </h3>

                        <p class="panel-description">
                            Identitas dan informasi utama destinasi.
                        </p>
                    </div>

                    <a href="{{ route(
                        'pengelola.tiket-destinasi.ubah',
                        [
                            'idTiket' => $destinasi->id,
                            'bagian' => 'informasi'
                        ]
                    ) }}"
                       class="btn btn-outline-success px-3 py-2">

                        <i class="bi bi-pencil-square me-1"></i>
                        Ubah Informasi

                    </a>

                </div>

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="info-label">
                            Nama Destinasi
                        </div>

                        <div class="info-value">
                            {{ $destinasi->name }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-label">
                            Kategori
                        </div>

                        <div class="info-value">
                            {{ $destinasi->kategori ?? 'Belum dilengkapi' }}
                        </div>

                    </div>

                    <div class="col-12">

                        <div class="info-label">
                            <i class="bi bi-geo-alt info-icon"></i>
                            Alamat Destinasi
                        </div>

                        <div class="info-value">
                            {{ $destinasi->location ?? 'Belum dilengkapi' }}
                        </div>

                    </div>

                    <div class="col-12">

                        <div class="info-label">
                            <i class="bi bi-text-paragraph info-icon"></i>
                            Deskripsi Destinasi
                        </div>

                        @if(filled($destinasi->description))

                            <div class="info-value">{{ $destinasi->description }}</div>

                        @else

                            <div class="info-empty">
                                Deskripsi belum dilengkapi.
                            </div>

                        @endif

                    </div>

                </div>

            </section>

            {{-- Fasilitas dan ketentuan --}}
            <section class="detail-panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">
                            Fasilitas dan Ketentuan
                        </h3>

                        <p class="panel-description">
                            Informasi pendukung kunjungan wisatawan.
                        </p>
                    </div>

                </div>

                <div class="info-section">

                    <div class="info-label">
                        <i class="bi bi-grid info-icon"></i>
                        Fasilitas Destinasi
                    </div>

                    @if(filled($destinasi->fasilitas))

                        <div class="info-value">{{ $destinasi->fasilitas }}</div>

                    @else

                        <div class="info-empty">
                            Fasilitas belum dilengkapi.
                        </div>

                    @endif

                </div>

                <div class="info-section">

                    <div class="info-label">
                        <i class="bi bi-clipboard-check info-icon"></i>
                        Ketentuan Umum
                    </div>

                    @if(filled($destinasi->ketentuan_umum))

                        <div class="info-value">{{ $destinasi->ketentuan_umum }}</div>

                    @else

                        <div class="info-empty">
                            Ketentuan umum belum dilengkapi.
                        </div>

                    @endif

                </div>

            </section>

            {{-- Media video --}}
            <section class="detail-panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">
                            Video Destinasi
                        </h3>

                        <p class="panel-description">
                            Media pendukung informasi destinasi.
                        </p>
                    </div>

                    <i class="bi bi-camera-video fs-5 text-secondary"></i>

                </div>

                @if(filled($destinasi->video_path))

                    <video class="video-player"
                           controls
                           preload="metadata">

                        <source src="{{ $destinasi->video_url }}">

                    </video>

                @else

                    <div class="text-center py-4">

                        <i class="bi bi-camera-video-off
                                  fs-1 text-secondary"></i>

                        <p class="text-secondary small mt-3 mb-0">
                            Belum ada video destinasi.
                        </p>

                    </div>

                @endif

            </section>

            {{-- Informasi waktu --}}
            <section class="detail-panel">

                <h3 class="panel-title mb-4">
                    Informasi Data
                </h3>

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="info-label">
                            Dibuat pada
                        </div>

                        <div class="info-value">
                            {{ $destinasi->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="info-label">
                            Terakhir diperbarui
                        </div>

                        <div class="info-value">
                            {{ $destinasi->updated_at?->format('d/m/Y H:i') ?? '-' }}
                        </div>

                    </div>

                </div>

            </section>

        </div>

        {{-- Kolom pengelolaan tiket dan status --}}
        <div class="col-xl-4">

            {{-- Informasi tiket --}}
            <section class="detail-panel">

                <div class="panel-heading">

                    <h3 class="panel-title">
                        Informasi Tiket
                    </h3>

                    <a href="{{ route(
                        'pengelola.tiket-destinasi.ubah',
                        [
                            'idTiket' => $destinasi->id,
                            'bagian' => 'tiket'
                        ]
                    ) }}"
                       class="btn btn-outline-success px-3 py-2">

                        <i class="bi bi-pencil me-1"></i>
                        Ubah Tiket

                    </a>

                </div>

                <div class="ticket-card">

                    <div class="d-flex
                                align-items-center
                                justify-content-between">

                        <span class="ticket-caption">
                            TIKET MASUK
                        </span>

                        <i class="bi bi-ticket-perforated fs-4"></i>

                    </div>

                    <div class="ticket-price">

                        @if($destinasi->price !== null)

                            Rp {{ number_format(
                                $destinasi->price,
                                2, ',', '.'
                            ) }}

                        @else

                            Belum diatur

                        @endif

                    </div>

                    <div class="small">
                        Harga per tiket
                    </div>

                    <div class="ticket-divider"></div>

                    <div class="d-flex
                                align-items-center
                                justify-content-between">

                        <span class="small">
                            Status Tiket
                        </span>

                        <span class="fw-semibold small">

                            <i class="bi bi-circle-fill me-1"
                               style="font-size: 7px;"></i>

                            {{ $destinasi->is_active
                                ? 'Aktif'
                                : 'Nonaktif' }}

                        </span>

                    </div>

                </div>

                <div class="info-label">
                    Ketentuan Tiket
                </div>

                @if(filled($destinasi->ketentuan_tiket))

                    <div class="info-value">{{ $destinasi->ketentuan_tiket }}</div>

                @else

                    <div class="info-empty">
                        Ketentuan tiket belum dilengkapi.
                    </div>

                @endif

            </section>

            {{-- Kelengkapan informasi --}}
            <section class="detail-panel">

                <div class="panel-heading">

                    <div>
                        <h3 class="panel-title">
                            Kelengkapan Informasi
                        </h3>

                        <p class="panel-description">
                            Persiapan sebelum publikasi.
                        </p>
                    </div>

                </div>

                <div class="d-flex
                            justify-content-between
                            align-items-center mb-2">

                    <span class="small text-secondary">
                        Informasi dan tiket
                    </span>

                    <strong class="small">
                        {{ $jumlahLengkap }}/{{ count($persyaratan) }}
                    </strong>

                </div>

                <div class="progress mb-4"
                     role="progressbar"
                     aria-label="Kelengkapan informasi"
                     aria-valuenow="{{ $persentase }}"
                     aria-valuemin="0"
                     aria-valuemax="100">

                    <div class="progress-bar"
                         style="width: {{ $persentase }}%;">
                    </div>

                </div>

                @foreach($persyaratan as $item)

                    <div class="check-item">

                        <i class="bi
                            {{ $item['lengkap']
                                ? 'bi-check-circle-fill text-success'
                                : 'bi-circle text-secondary' }}">
                        </i>

                        <span>{{ $item['label'] }}</span>

                    </div>

                @endforeach

                <hr>

                <div class="check-item">

                    <i class="bi bi-calendar-check text-secondary"></i>

                    <span>
                        Jadwal operasional dan kuota
                        akan diperiksa ketika publikasi.
                    </span>

                </div>

            </section>

            {{-- Tindakan berdasarkan status --}}
            <section class="detail-panel">

                <div class="panel-heading">

                    <h3 class="panel-title">
                        Status Publikasi
                    </h3>

                </div>

                <div class="mb-3">

                    <span class="status-label {{ $statusClass }}">
                        {{ $destinasi->status_publikasi }}
                    </span>

                </div>

                @if($destinasi->isDraft())

                    <p class="status-note">
                        Destinasi masih dalam tahap persiapan.
                        Lengkapi seluruh persyaratan sebelum
                        mempublikasikannya.
                    </p>

                    <form method="POST"
                          action="{{ route(
                              'pengelola.tiket-destinasi.publikasikan',
                              $destinasi->id
                          ) }}">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-manage w-100 py-3">

                            <i class="bi bi-globe2 me-2"></i>
                            Publikasikan

                        </button>

                    </form>

                @elseif($destinasi->isPublished())

                    <p class="status-note">
                        Destinasi berstatus Dipublikasikan.
                        Anda dapat menghentikan publikasi
                        tanpa menghapus riwayat.
                    </p>

                    <form method="POST"
                          action="{{ route(
                              'pengelola.tiket-destinasi.nonaktifkan',
                              $destinasi->id
                          ) }}"
                          onsubmit="return konfirmasiStatus('nonaktifkan')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-outline-warning w-100 py-3">

                            <i class="bi bi-eye-slash me-2"></i>
                            Nonaktifkan Destinasi

                        </button>

                    </form>

                @elseif($destinasi->isInactive())

                    <p class="status-note">
                        Destinasi berstatus Nonaktif.
                        Sistem akan memeriksa kembali
                        persyaratan publikasi sebelum
                        mengaktifkannya.
                    </p>

                    <form method="POST"
                          action="{{ route(
                              'pengelola.tiket-destinasi.aktifkan-kembali',
                              $destinasi->id
                          ) }}"
                          onsubmit="return konfirmasiStatus('aktifkan')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-manage w-100 py-3">

                            <i class="bi bi-arrow-repeat me-2"></i>
                            Aktifkan Kembali

                        </button>

                    </form>

                @endif

            </section>

            {{-- Penghapusan --}}
            <section class="danger-panel">

                <h3 class="danger-title mb-3">

                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Penghapusan Destinasi

                </h3>

                <p class="status-note">
                    Sistem akan memeriksa riwayat pemesanan
                    dan keterkaitan data sebelum destinasi
                    dapat dihapus.
                </p>

                <a href="{{ route(
                    'pengelola.tiket-destinasi.konfirmasi-hapus',
                    $destinasi->id
                ) }}"
                   class="btn btn-outline-danger w-100 py-3">

                    <i class="bi bi-trash3 me-2"></i>
                    Hapus Destinasi

                </a>

            </section>

        </div>

    </div>

</div>

<script>
    function konfirmasiStatus(tindakan) {

        if (tindakan === 'nonaktifkan') {

            return window.confirm(
                'Apakah Anda yakin ingin menonaktifkan destinasi ini? '
                + 'Data dan riwayat pemesanan tetap tersimpan.'
            );

        }

        return window.confirm(
            'Apakah Anda yakin ingin mengaktifkan kembali destinasi ini? '
            + 'Sistem akan memeriksa seluruh persyaratan publikasi.'
        );

    }
</script>

@endsection
