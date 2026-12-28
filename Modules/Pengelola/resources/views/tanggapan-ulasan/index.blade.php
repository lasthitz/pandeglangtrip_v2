@extends('layouts.pengelola')

@section('title', 'Kelola Tanggapan Ulasan')

@section('content')

@php
    $destinasiById = $daftarTiketDestinasi->keyBy('id');

    $totalUlasan = $statistikUlasan['total_ulasan'];

    $totalSentimen =
        $statistikUlasan['positif']
        + $statistikUlasan['netral']
        + $statistikUlasan['negatif'];
@endphp

<style>
    .tu-page {
        --tu-green: #174C3C;
        --tu-green-dark: #103F32;
        --tu-gold: #C5A467;
        --tu-muted: #78857E;
        --tu-border: #E4EBE6;
        --tu-light: #F5F8F5;
        color: #243D32;
    }

    .tu-page a {
        text-decoration: none;
    }

    .tu-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        margin-bottom: 24px;
        color: var(--tu-muted);
    }

    .tu-breadcrumb a {
        color: var(--tu-muted);
    }

    .tu-breadcrumb .current {
        color: var(--tu-green);
        font-weight: 600;
    }

    .tu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 26px;
    }

    .tu-eyebrow {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .tu-header h1 {
        color: var(--tu-green-dark);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .tu-header p {
        color: var(--tu-muted);
        font-size: 14px;
        margin: 0;
        line-height: 1.7;
    }

    .tu-card {
        background: #FFFFFF;
        border: 1px solid var(--tu-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(23, 76, 60, .035);
    }

    .tu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
        border: 1px solid transparent;
    }

    .tu-btn-primary {
        color: #FFFFFF;
        background: var(--tu-green);
    }

    .tu-btn-primary:hover {
        color: #FFFFFF;
        background: var(--tu-green-dark);
    }

    .tu-btn-outline {
        background: #FFFFFF;
        color: var(--tu-green);
        border-color: #CCDAD1;
    }

    .tu-btn-outline:hover {
        background: var(--tu-light);
        color: var(--tu-green-dark);
    }

    .tu-stat {
        padding: 21px;
        height: 100%;
    }

    .tu-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .tu-stat-label {
        font-size: 13px;
        color: #68786E;
        font-weight: 500;
    }

    .tu-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        color: var(--tu-green);
        background: #EAF3ED;
        flex-shrink: 0;
    }

    .tu-stat-icon.gold {
        color: #A88746;
        background: #F8F1E2;
    }

    .tu-stat-value {
        font-size: 30px;
        font-weight: 700;
        color: var(--tu-green-dark);
        line-height: 1.2;
        margin-bottom: 6px;
    }

    .tu-stat-caption {
        font-size: 12px;
        color: var(--tu-muted);
    }

    .tu-section-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--tu-green-dark);
        margin-bottom: 5px;
    }

    .tu-section-caption {
        font-size: 12px;
        color: var(--tu-muted);
        line-height: 1.6;
    }

    .tu-analysis {
        padding: 24px;
        height: 100%;
    }

    .tu-rating-number {
        font-size: 42px;
        line-height: 1;
        font-weight: 700;
        color: var(--tu-green);
    }

    .tu-stars {
        color: #C5A467;
        display: inline-flex;
        gap: 3px;
        font-size: 14px;
    }

    .tu-rating-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 11px;
        font-size: 12px;
    }

    .tu-rating-label {
        width: 40px;
        flex-shrink: 0;
        font-weight: 600;
    }

    .tu-rating-label i {
        color: var(--tu-gold);
    }

    .tu-progress {
        flex: 1;
        height: 8px;
        border-radius: 20px;
        background: #EEF2EE;
        overflow: hidden;
    }

    .tu-progress-fill {
        height: 100%;
        border-radius: 20px;
        background: var(--tu-gold);
    }

    .tu-rating-count {
        width: 28px;
        text-align: right;
        color: var(--tu-muted);
    }

    .tu-sentimen-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 0;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .tu-sentimen-row:last-child {
        border-bottom: none;
    }

    .tu-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 9px;
    }

    .tu-dot.positif {
        background: #4B9673;
    }

    .tu-dot.netral {
        background: #C5A467;
    }

    .tu-dot.negatif {
        background: #C96D6D;
    }

    .tu-dot.pending {
        background: #B3BDB6;
    }

    .tu-info {
        padding: 12px 14px;
        border-radius: 8px;
        background: #F5F8F5;
        border-left: 3px solid var(--tu-gold);
        color: #68786E;
        font-size: 12px;
        line-height: 1.7;
    }

    .tu-filter {
        padding: 22px;
    }

    .tu-label {
        display: block;
        color: #435C4D;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .tu-input,
    .tu-select {
        width: 100%;
        min-height: 42px;
        border: 1px solid #DCE5DE;
        border-radius: 8px;
        background-color: #FFFFFF;
        padding: 9px 12px;
        font-family: inherit;
        font-size: 13px;
        color: #435C4D;
        outline: none;
    }

    .tu-input:focus,
    .tu-select:focus {
        border-color: #86AA94;
        box-shadow: 0 0 0 3px rgba(23, 76, 60, .06);
    }

    .tu-search {
        position: relative;
    }

    .tu-search i {
        position: absolute;
        top: 13px;
        left: 13px;
        color: #87988C;
        font-size: 14px;
    }

    .tu-search .tu-input {
        padding-left: 36px;
    }

    .tu-table-header {
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .tu-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .tu-table thead {
        background: #F4F7F4;
    }

    .tu-table th {
        padding: 14px 18px;
        font-size: 12px;
        font-weight: 600;
        color: #526C5C;
        border-top: 1px solid var(--tu-border);
        border-bottom: 1px solid var(--tu-border);
        white-space: nowrap;
    }

    .tu-table td {
        padding: 19px 18px;
        font-size: 13px;
        vertical-align: middle;
        border-bottom: 1px solid #EDF1ED;
    }

    .tu-table tbody tr:last-child td {
        border-bottom: none;
    }

    .tu-table tbody tr:hover {
        background: #FCFDFC;
    }

    .tu-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 165px;
    }

    .tu-avatar {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #E8F2EC;
        color: var(--tu-green);
        border-radius: 50%;
        font-weight: 700;
        flex-shrink: 0;
    }

    .tu-user-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--tu-green-dark);
    }

    .tu-date {
        color: var(--tu-muted);
        font-size: 11px;
        margin-top: 4px;
    }

    .tu-review {
        min-width: 180px;
        max-width: 270px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .tu-destination {
        color: var(--tu-green);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .tu-media-label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 7px;
        font-size: 11px;
        color: var(--tu-muted);
    }

    .tu-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .tu-badge-success {
        background: #E6F3EB;
        color: #347955;
    }

    .tu-badge-warning {
        background: #F8F1E2;
        color: #A88746;
    }

    .tu-badge-danger {
        background: #FCEEEE;
        color: #AD5555;
    }

    .tu-badge-neutral {
        background: #EEF1EF;
        color: #758078;
    }

    .tu-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .tu-empty-icon {
        width: 65px;
        height: 65px;
        background: #EFF5F0;
        color: #739382;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        margin: 0 auto 17px;
    }

    .tu-empty h5 {
        color: var(--tu-green);
        font-size: 16px;
        font-weight: 600;
    }

    .tu-empty p {
        color: var(--tu-muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    .tu-pagination {
        padding: 18px 24px;
        border-top: 1px solid var(--tu-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: var(--tu-muted);
    }

    .tu-pagination .pagination {
        margin: 0;
    }

    .tu-pagination .page-link {
        color: var(--tu-green);
        font-size: 12px;
    }

    .tu-pagination .active .page-link {
        background: var(--tu-green);
        border-color: var(--tu-green);
        color: #FFFFFF;
    }

    @media (max-width: 767px) {
        .tu-header h1 {
            font-size: 23px;
        }

        .tu-stat {
            padding: 16px;
        }

        .tu-stat-value {
            font-size: 25px;
        }

        .tu-stat-label {
            font-size: 11px;
        }

        .tu-stat-icon {
            width: 33px;
            height: 33px;
            font-size: 16px;
        }

        .tu-analysis,
        .tu-filter {
            padding: 18px;
        }

        .tu-table-header {
            padding: 18px;
        }

        .tu-header > .tu-btn {
            width: 100%;
        }

        .tu-table td,
        .tu-table th {
            padding: 14px;
        }
    }
</style>

<div class="tu-page">

    {{-- BREADCRUMB --}}

    <nav class="tu-breadcrumb" aria-label="breadcrumb">

        <a href="{{ route('pengelola.dashboard') }}">
            <i class="bi bi-house-door"></i>
            Dashboard
        </a>

        <i class="bi bi-chevron-right"
           style="font-size: 10px;"></i>

        <span class="current">
            Kelola Tanggapan Ulasan
        </span>

    </nav>

    {{-- HEADER HALAMAN --}}

    <div class="tu-header">

        <div>

            <div class="tu-eyebrow">
                ULASAN WISATAWAN
            </div>

            <h1>Kelola Tanggapan Ulasan</h1>

            <p>
                Pantau ulasan wisatawan dan kelola
                tanggapan pada destinasi wisata Anda.
            </p>

        </div>

        <a href="{{ route('pengelola.tanggapan-ulasan.histori') }}"
           class="tu-btn tu-btn-outline">

            <i class="bi bi-clock-history"></i>

            Histori Ulasan

            <span class="tu-badge tu-badge-neutral">
                {{ $jumlahHistori }}
            </span>

        </a>

    </div>

    {{-- NOTIFIKASI BERHASIL --}}

    @if(session('success'))

        <div class="alert alert-success mb-4"
             role="alert">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

        </div>

    @endif

    {{-- PESAN KESALAHAN --}}

    @if($errors->any())

        <div class="alert alert-danger mb-4"
             role="alert">

            <strong>
                <i class="bi bi-exclamation-circle me-2"></i>
                Terjadi kesalahan.
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- RINGKASAN STATISTIK --}}

    <div class="row g-3 mb-4">

        {{-- Total ulasan --}}

        <div class="col-6 col-xl-3">

            <div class="tu-card tu-stat">

                <div class="tu-stat-top">

                    <span class="tu-stat-label">
                        Total Ulasan
                    </span>

                    <div class="tu-stat-icon">

                        <i class="bi bi-chat-square-text"></i>

                    </div>

                </div>

                <div class="tu-stat-value">

                    {{ number_format(
                        $totalUlasan,
                        0, ',', '.'
                    ) }}

                </div>

                <div class="tu-stat-caption">
                    Ulasan wisatawan aktif
                </div>

            </div>

        </div>

        {{-- Rata-rata rating --}}

        <div class="col-6 col-xl-3">

            <div class="tu-card tu-stat">

                <div class="tu-stat-top">

                    <span class="tu-stat-label">
                        Rata-rata Rating
                    </span>

                    <div class="tu-stat-icon gold">

                        <i class="bi bi-star"></i>

                    </div>

                </div>

                <div class="tu-stat-value">

                    {{ $totalUlasan > 0
                        ? number_format(
                            $statistikUlasan['rata_rata_rating'],
                            1, ',', '.'
                        )
                        : '—' }}

                    <small style="font-size: 13px;
                                  color: #87988C;">
                        / 5
                    </small>

                </div>

                <div class="tu-stat-caption">
                    Penilaian wisatawan
                </div>

            </div>

        </div>

        {{-- Sudah ditanggapi --}}

        <div class="col-6 col-xl-3">

            <div class="tu-card tu-stat">

                <div class="tu-stat-top">

                    <span class="tu-stat-label">
                        Sudah Ditanggapi
                    </span>

                    <div class="tu-stat-icon">

                        <i class="bi bi-chat-dots"></i>

                    </div>

                </div>

                <div class="tu-stat-value">

                    {{ $statistikUlasan['sudah_ditanggapi'] }}

                </div>

                <div class="tu-stat-caption">
                    Memiliki tanggapan aktif
                </div>

            </div>

        </div>

        {{-- Belum ditanggapi --}}

        <div class="col-6 col-xl-3">

            <div class="tu-card tu-stat">

                <div class="tu-stat-top">

                    <span class="tu-stat-label">
                        Belum Ditanggapi
                    </span>

                    <div class="tu-stat-icon gold">

                        <i class="bi bi-hourglass-split"></i>

                    </div>

                </div>

                <div class="tu-stat-value">

                    {{ $statistikUlasan['belum_ditanggapi'] }}

                </div>

                <div class="tu-stat-caption">
                    Menunggu tanggapan
                </div>

            </div>

        </div>

    </div>

    {{-- STATISTIK RATING DAN SENTIMEN --}}

    <div class="row g-3 mb-4">

        {{-- Distribusi rating --}}

        <div class="col-lg-6">

            <div class="tu-card tu-analysis">

                <h2 class="tu-section-title">
                    Statistik Rating
                </h2>

                <p class="tu-section-caption">
                    Distribusi penilaian wisatawan
                    dari seluruh destinasi Anda.
                </p>

                <div class="d-flex align-items-center
                            flex-wrap gap-3 mb-4">

                    <div class="tu-rating-number">

                        {{ $totalUlasan > 0
                            ? number_format(
                                $statistikUlasan[
                                    'rata_rata_rating'
                                ],
                                1, ',', '.'
                            )
                            : '—' }}

                    </div>

                    <div>

                        <div class="tu-stars">

                            @for($i = 1; $i <= 5; $i++)

                                @if(
                                    $statistikUlasan[
                                        'rata_rata_rating'
                                    ] >= $i
                                )

                                    <i class="bi bi-star-fill"></i>

                                @elseif(
                                    $statistikUlasan[
                                        'rata_rata_rating'
                                    ] >= $i - 0.5
                                )

                                    <i class="bi bi-star-half"></i>

                                @else

                                    <i class="bi bi-star"></i>

                                @endif

                            @endfor

                        </div>

                        <div class="tu-stat-caption mt-1">
                            Berdasarkan {{ $totalUlasan }}
                            ulasan
                        </div>

                    </div>

                </div>

                @for($bintang = 5; $bintang >= 1; $bintang--)

                    @php
                        $jumlahRating =
                            $statistikUlasan[
                                'rating_' . $bintang
                            ];

                        $persentase =
                            $totalUlasan > 0
                                ? ($jumlahRating / $totalUlasan) * 100
                                : 0;
                    @endphp

                    <div class="tu-rating-row">

                        <div class="tu-rating-label">

                            {{ $bintang }}

                            <i class="bi bi-star-fill"></i>

                        </div>

                        <div class="tu-progress"
                             role="progressbar"
                             aria-label="Rating {{ $bintang }}"
                             aria-valuenow="{{ $persentase }}"
                             aria-valuemin="0"
                             aria-valuemax="100">

                            <div class="tu-progress-fill"
                                 style="width: {{ $persentase }}%;">
                            </div>

                        </div>

                        <div class="tu-rating-count">

                            {{ $jumlahRating }}

                        </div>

                    </div>

                @endfor

            </div>

        </div>

        {{-- Distribusi sentimen --}}

        <div class="col-lg-6">

            <div class="tu-card tu-analysis">

                <h2 class="tu-section-title">
                    Statistik Sentimen
                </h2>

                <p class="tu-section-caption">
                    Distribusi hasil analisis
                    sentimen ulasan wisatawan.
                </p>

                <div class="tu-sentimen-row">

                    <span>

                        <span class="tu-dot positif"></span>

                        Positif

                    </span>

                    <strong>

                        {{ $totalSentimen > 0
                            ? $statistikUlasan['positif']
                            : '—' }}

                    </strong>

                </div>

                <div class="tu-sentimen-row">

                    <span>

                        <span class="tu-dot netral"></span>

                        Netral

                    </span>

                    <strong>

                        {{ $totalSentimen > 0
                            ? $statistikUlasan['netral']
                            : '—' }}

                    </strong>

                </div>

                <div class="tu-sentimen-row">

                    <span>

                        <span class="tu-dot negatif"></span>

                        Negatif

                    </span>

                    <strong>

                        {{ $totalSentimen > 0
                            ? $statistikUlasan['negatif']
                            : '—' }}

                    </strong>

                </div>

                <div class="tu-sentimen-row">

                    <span>

                        <span class="tu-dot pending"></span>

                        Belum Dianalisis

                    </span>

                    <strong>
                        {{ $statistikUlasan['belum_dianalisis'] }}
                    </strong>

                </div>

                @if($totalSentimen === 0)

                    <div class="tu-info mt-3">

                        <i class="bi bi-info-circle me-1"></i>

                        Hasil analisis sentimen
                        belum tersedia.

                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}

    <div class="tu-card tu-filter mb-4">

        <h2 class="tu-section-title">
            Pencarian dan Filter
        </h2>

        <p class="tu-section-caption mb-3">
            Temukan ulasan berdasarkan kriteria
            yang Anda pilih.
        </p>

        <form method="GET"
              action="{{ route(
                  'pengelola.tanggapan-ulasan.filter'
              ) }}">

            <div class="row g-3">

                {{-- Kata kunci --}}

                <div class="col-lg-6">

                    <label for="kata_kunci"
                           class="tu-label">
                        Cari Ulasan
                    </label>

                    <div class="tu-search">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            id="kata_kunci"
                            name="kata_kunci"
                            class="tu-input"
                            maxlength="150"
                            placeholder="Nama wisatawan, destinasi, atau ulasan..."
                            value="{{ $filter['kata_kunci'] ?? '' }}"
                        >

                    </div>

                </div>

                {{-- Filter destinasi --}}

                <div class="col-lg-6">

                    <label for="id_tiket_destinasi"
                           class="tu-label">
                        Destinasi Wisata
                    </label>

                    <select
                        name="id_tiket_destinasi"
                        id="id_tiket_destinasi"
                        class="tu-select"
                    >

                        <option value="">
                            Semua Destinasi
                        </option>

                        @foreach($daftarTiketDestinasi as $destinasi)

                            <option
                                value="{{ $destinasi->id }}"
                                @selected(
                                    ($filter[
                                        'id_tiket_destinasi'
                                    ] ?? '') == $destinasi->id
                                )
                            >

                                {{ $destinasi->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Filter rating --}}

                <div class="col-md-4">

                    <label for="rating"
                           class="tu-label">
                        Rating
                    </label>

                    <select
                        name="rating"
                        id="rating"
                        class="tu-select"
                    >

                        <option value="">
                            Semua Rating
                        </option>

                        @for($i = 5; $i >= 1; $i--)

                            <option
                                value="{{ $i }}"
                                @selected(
                                    ($filter['rating'] ?? '')
                                    == $i
                                )
                            >

                                {{ $i }} Bintang

                            </option>

                        @endfor

                    </select>

                </div>

                {{-- Filter sentimen --}}

                <div class="col-md-4">

                    <label for="sentimen"
                           class="tu-label">
                        Sentimen
                    </label>

                    <select
                        name="sentimen"
                        id="sentimen"
                        class="tu-select"
                    >

                        <option value="">
                            Semua Sentimen
                        </option>

                        @foreach([
                            'positif' => 'Positif',
                            'netral' => 'Netral',
                            'negatif' => 'Negatif',
                            'belum_dianalisis' =>
                                'Belum Dianalisis'
                        ] as $nilai => $label)

                            <option
                                value="{{ $nilai }}"
                                @selected(
                                    ($filter['sentimen'] ?? '')
                                    === $nilai
                                )
                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Filter status tanggapan --}}

                <div class="col-md-4">

                    <label for="status_tanggapan"
                           class="tu-label">
                        Status Tanggapan
                    </label>

                    <select
                        name="status_tanggapan"
                        id="status_tanggapan"
                        class="tu-select"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="sudah_ditanggapi"
                            @selected(
                                ($filter[
                                    'status_tanggapan'
                                ] ?? '') === 'sudah_ditanggapi'
                            )
                        >
                            Sudah Ditanggapi
                        </option>

                        <option
                            value="belum_ditanggapi"
                            @selected(
                                ($filter[
                                    'status_tanggapan'
                                ] ?? '') === 'belum_ditanggapi'
                            )
                        >
                            Belum Ditanggapi
                        </option>

                    </select>

                </div>

                {{-- Tombol filter --}}

                <div class="col-12">

                    <div class="d-flex
                                justify-content-end
                                flex-wrap gap-2">

                        <a href="{{ route(
                            'pengelola.tanggapan-ulasan.index'
                        ) }}"
                           class="tu-btn tu-btn-outline">

                            <i class="bi bi-arrow-counterclockwise"></i>

                            Reset

                        </a>

                        <button type="submit"
                                class="tu-btn tu-btn-primary">

                            <i class="bi bi-funnel"></i>

                            Terapkan Filter

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

    {{-- DAFTAR ULASAN --}}

    <div class="tu-card">

        <div class="tu-table-header">

            <div>

                <h2 class="tu-section-title">
                    Daftar Ulasan Wisatawan
                </h2>

                <div class="tu-section-caption">
                    Ulasan dari destinasi yang Anda kelola.
                </div>

            </div>

            <span class="tu-badge tu-badge-neutral">

                {{ $daftarUlasan->total() }} ulasan

            </span>

        </div>

        <div class="table-responsive">

            <table class="tu-table">

                <thead>

                    <tr>

                        <th>Wisatawan</th>

                        <th>Destinasi dan Ulasan</th>

                        <th>Rating</th>

                        <th>Sentimen</th>

                        <th>Status Tanggapan</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($daftarUlasan as $ulasan)

                        @php
                            $namaWisatawan =
                                $ulasan->pemesanan?->user?->name
                                ?? 'Wisatawan';

                            $namaDestinasi =
                                $destinasiById->get(
                                    $ulasan->pemesanan?->bookable_id
                                )?->name
                                ?? 'Destinasi Wisata';

                            $jumlahFoto = $ulasan->media
                                ->where('jenis_media', 'foto')
                                ->count();

                            $jumlahVideo = $ulasan->media
                                ->where('jenis_media', 'video')
                                ->count();

                            $sudahDitanggapi =
                                $ulasan->jumlah_tanggapan > 0;
                        @endphp

                        <tr>

                            {{-- Identitas wisatawan --}}

                            <td>

                                <div class="tu-user">

                                    <div class="tu-avatar">

                                        {{ \Illuminate\Support\Str::upper(
                                            \Illuminate\Support\Str::substr(
                                                $namaWisatawan,
                                                0, 1
                                            )
                                        ) }}

                                    </div>

                                    <div>

                                        <div class="tu-user-name">

                                            {{ $namaWisatawan }}

                                        </div>

                                        <div class="tu-date">

                                            {{ $ulasan->created_at
                                                ->timezone('Asia/Jakarta')
                                                ->locale('id')
                                                ->translatedFormat(
                                                    'd M Y'
                                                ) }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            {{-- Destinasi dan ulasan --}}

                            <td>

                                <div class="tu-review">

                                    <div class="tu-destination">

                                        {{ $namaDestinasi }}

                                    </div>

                                    <div>

                                        {{ \Illuminate\Support\Str::limit(
                                            $ulasan->teks_ulasan,
                                            100
                                        ) }}

                                    </div>

                                    @if(
                                        $jumlahFoto > 0
                                        || $jumlahVideo > 0
                                    )

                                        <div class="d-flex
                                                    flex-wrap gap-3">

                                            @if($jumlahFoto > 0)

                                                <span class="tu-media-label">

                                                    <i class="bi bi-image"></i>

                                                    {{ $jumlahFoto }} foto

                                                </span>

                                            @endif

                                            @if($jumlahVideo > 0)

                                                <span class="tu-media-label">

                                                    <i class="bi bi-camera-video"></i>

                                                    {{ $jumlahVideo }} video

                                                </span>

                                            @endif

                                        </div>

                                    @endif

                                </div>

                            </td>

                            {{-- Rating --}}

                            <td>

                                <div class="tu-stars">

                                    @for($i = 1; $i <= 5; $i++)

                                        <i class="bi {{
                                            $i <= $ulasan->rating
                                                ? 'bi-star-fill'
                                                : 'bi-star'
                                        }}"></i>

                                    @endfor

                                </div>

                                <div class="tu-date">

                                    {{ $ulasan->rating }} dari 5

                                </div>

                            </td>

                            {{-- Sentimen --}}

                            <td>

                                @if($ulasan->sentimen === 'positif')

                                    <span class="tu-badge
                                                 tu-badge-success">
                                        Positif
                                    </span>

                                @elseif($ulasan->sentimen === 'netral')

                                    <span class="tu-badge
                                                 tu-badge-warning">
                                        Netral
                                    </span>

                                @elseif($ulasan->sentimen === 'negatif')

                                    <span class="tu-badge
                                                 tu-badge-danger">
                                        Negatif
                                    </span>

                                @else

                                    <span class="tu-badge
                                                 tu-badge-neutral">
                                        Belum Dianalisis
                                    </span>

                                @endif

                            </td>

                            {{-- Status tanggapan --}}

                            <td>

                                @if($sudahDitanggapi)

                                    <span class="tu-badge
                                                 tu-badge-success">

                                        <i class="bi bi-check-circle"></i>

                                        Sudah Ditanggapi

                                    </span>

                                @else

                                    <span class="tu-badge
                                                 tu-badge-warning">

                                        <i class="bi bi-clock"></i>

                                        Belum Ditanggapi

                                    </span>

                                @endif

                            </td>

                            {{-- Aksi pengelolaan --}}

                            <td>

                                <a href="{{ route(
                                    'pengelola.tanggapan-ulasan.detail',
                                    $ulasan->id_ulasan
                                ) }}"
                                   class="tu-btn tu-btn-outline"
                                   style="white-space: nowrap;">

                                    <i class="bi bi-eye"></i>

                                    Lihat Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="tu-empty">

                                <div class="tu-empty-icon">

                                    <i class="bi bi-chat-square-text"></i>

                                </div>

                                @if(collect($filter)->filter()->isNotEmpty())

                                    <h5>
                                        Ulasan Tidak Ditemukan
                                    </h5>

                                    <p>
                                        Tidak ada ulasan yang sesuai
                                        dengan kriteria pencarian.
                                    </p>

                                    <a href="{{ route(
                                        'pengelola.tanggapan-ulasan.index'
                                    ) }}"
                                       class="tu-btn tu-btn-outline mt-3">

                                        Reset Filter

                                    </a>

                                @else

                                    <h5>
                                        Belum Ada Ulasan Wisatawan
                                    </h5>

                                    <p>
                                        Ulasan wisatawan pada destinasi
                                        Anda akan ditampilkan di sini.
                                    </p>

                                @endif

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}

        @if($daftarUlasan->total() > 0)

            <div class="tu-pagination">

                <span>

                    Menampilkan
                    {{ $daftarUlasan->firstItem() }}
                    –
                    {{ $daftarUlasan->lastItem() }}

                    dari
                    {{ $daftarUlasan->total() }}
                    ulasan

                </span>

                @if($daftarUlasan->hasPages())

                    {{ $daftarUlasan->links(
                        'pagination::bootstrap-5'
                    ) }}

                @endif

            </div>

        @endif

    </div>

</div>

@endsection