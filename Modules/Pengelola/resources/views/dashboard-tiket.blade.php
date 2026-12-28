
@extends('layouts.pengelola')

@section('title', 'Dashboard Pengelola | PandeglangTrip')
@section('page-title', 'Dashboard')

@section('manager-content')

@php
    $namaDepan = explode(' ', trim($pengelola->nama_lengkap))[0];

    $kartuStatistik = [
        [
            'label' => 'Total Pendapatan',
            'nilai' => 'Rp '.number_format($statistik['pendapatan'], 0, ',', '.'),
            'icon' => 'bi-wallet2',
            'deskripsi' => 'Pemesanan tiket dibayar',
            'gold' => true,
        ],
        [
            'label' => 'Tiket Terjual',
            'nilai' => number_format($statistik['tiket_terjual'], 0, ',', '.'),
            'icon' => 'bi-ticket-perforated',
            'deskripsi' => 'Total tiket dibayar',
            'gold' => false,
        ],
        [
            'label' => 'Destinasi Aktif',
            'nilai' => $statistik['destinasi_aktif'],
            'icon' => 'bi-geo-alt',
            'deskripsi' => 'Destinasi tersedia untuk wisatawan',
            'gold' => false,
        ],
        [
            'label' => 'Total Pemesanan',
            'nilai' => $statistik['total_pemesanan'],
            'icon' => 'bi-bag-check',
            'deskripsi' => 'Seluruh transaksi tiket',
            'gold' => false,
        ],
    ];

    $maksimumGrafik = max(
        4,
        ceil(collect($grafikPenjualan)->max('jumlah') / 4) * 4
    );

    $totalMingguan = collect($grafikPenjualan)->sum('jumlah');

    $persenKuota = $ringkasanJadwal['total_kuota'] > 0
        ? round(
            $ringkasanJadwal['sisa_kuota']
            / $ringkasanJadwal['total_kuota'] * 100
        )
        : 0;

    $persenKuota = min(100, max(0, $persenKuota));
@endphp

<style>
    .lux-dashboard {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --gold-soft: #F4EDDE;
        --surface: var(--bs-body-bg, #FFFFFF);
        --border: var(--bs-border-color, #E3E9E3);
        --muted: var(--bs-secondary-color, #78877F);
    }

    /* Welcome banner */

    .lux-dashboard .lux-hero {
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background: linear-gradient(
            120deg,
            #0B3026 0%,
            #103F32 45%,
            #21674F 100%
        );
        padding: 36px;
        border-radius: 22px;
        color: #FFFFFF;
        box-shadow: 0 12px 30px rgba(16,63,50,.13);
        margin-bottom: 26px;
    }

    .lux-dashboard .lux-decoration {
        position: absolute;
        width: 310px;
        height: 310px;
        top: -60px;
        right: -65px;
        border: 1px solid rgba(197,164,103,.22);
        border-radius: 50%;
        z-index: -1;
        box-shadow:
            0 0 0 22px rgba(197,164,103,.035),
            0 0 0 45px rgba(197,164,103,.035),
            0 0 0 68px rgba(197,164,103,.025);
        pointer-events: none;
    }

    .lux-dashboard .lux-eyebrow {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 10px;
        letter-spacing: 2.4px;
        color: #E5D1A5;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .lux-dashboard .lux-eyebrow::before {
        content: '';
        width: 27px;
        height: 2px;
        background: var(--gold);
    }

    .lux-dashboard .lux-greeting {
        font-size: clamp(26px, 3vw, 36px);
        line-height: 1.35;
        font-weight: 700;
        margin-bottom: 12px;
        overflow-wrap: anywhere;
    }

    .lux-dashboard .lux-name {
        color: #E5D1A5;
    }

    .lux-dashboard .lux-hero-description {
        font-size: 13px;
        color: #C8DBD1;
        max-width: 460px;
        line-height: 1.9;
        margin-bottom: 24px;
    }

    .lux-dashboard .lux-btn-gold {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(
            120deg, #DBC08B, #C5A467
        );
        color: #103F32;
        border: 0;
        border-radius: 10px;
        font-weight: 700;
        font-size: 12px;
        padding: 13px 20px;
        text-decoration: none;
        transition: box-shadow .2s ease;
    }

    .lux-dashboard .lux-btn-gold:hover {
        color: #103F32;
        box-shadow: 0 5px 20px rgba(197,164,103,.3);
    }

    /* Statistik utama */

    .lux-dashboard .lux-stat {
        position: relative;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 17px;
        padding: 20px;
        height: 100%;
        overflow: hidden;
        transition: transform .2s ease,
                    box-shadow .2s ease;
    }

    .lux-dashboard .lux-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(16,63,50,.07);
    }

    .lux-dashboard .lux-stat.gold-stat::before {
        content: '';
        position: absolute;
        height: 3px;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(
            90deg, #B28D48, #E7D4AB
        );
    }

    .lux-dashboard .lux-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: #E7F0E9;
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 20px;
    }

    .lux-dashboard .gold-stat .lux-stat-icon {
        background: var(--gold-soft);
        color: #987638;
    }

    .lux-dashboard .lux-stat-label {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 9px;
    }

    .lux-dashboard .lux-stat-value {
        font-size: clamp(23px, 2vw, 30px);
        font-weight: 700;
        line-height: 1.3;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .lux-dashboard .lux-stat-description {
        color: var(--muted);
        font-size: 10px;
        line-height: 1.7;
        margin-top: 10px;
    }

    /* Panel dashboard */

    .lux-dashboard .lux-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 24px;
        height: 100%;
    }

    .lux-dashboard .lux-panel-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .lux-dashboard .lux-panel-caption {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .lux-dashboard .lux-panel-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 26px;
    }

    .lux-dashboard .lux-period {
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 8px 11px;
        font-size: 11px;
        color: var(--muted);
    }

    /* Grafik penjualan */

    .lux-dashboard .lux-chart-total {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .lux-dashboard .lux-chart {
        display: flex;
        height: 210px;
        margin-top: 26px;
        gap: 12px;
    }

    .lux-dashboard .lux-chart-axis {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        width: 30px;
        font-size: 10px;
        color: var(--muted);
        text-align: right;
        flex-shrink: 0;
    }

    .lux-dashboard .lux-chart-body {
        flex: 1;
        min-width: 0;
        height: 100%;
        position: relative;
        border-bottom: 1px solid var(--border);
    }

    .lux-dashboard .lux-chart-grid {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        pointer-events: none;
    }

    .lux-dashboard .lux-chart-line {
        border-top: 1px dashed var(--border);
        width: 100%;
    }

    .lux-dashboard .lux-bars {
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        position: relative;
        height: 100%;
        gap: 8px;
        padding: 0 8px;
    }

    .lux-dashboard .lux-bar-column {
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        height: 100%;
        flex: 1;
        min-width: 0;
    }

    .lux-dashboard .lux-bar {
        width: 70%;
        max-width: 36px;
        border-radius: 6px 6px 0 0;
        background: linear-gradient(
            0deg, #176B53, #69A58B
        );
        position: relative;
        transition: opacity .2s ease;
    }

    .lux-dashboard .lux-bar-column:last-child .lux-bar {
        background: linear-gradient(
            0deg, #B28D48, #E0C895
        );
    }

    .lux-dashboard .lux-bar:hover {
        opacity: .75;
    }

    .lux-dashboard .lux-zero {
        height: 2px !important;
        background: var(--border);
    }

    .lux-dashboard .lux-bar-label {
        position: absolute;
        top: calc(100% + 12px);
        font-size: 10px;
        color: var(--muted);
        white-space: nowrap;
    }

    .lux-dashboard .lux-chart-footer {
        border-top: 1px solid var(--border);
        padding-top: 16px;
        margin-top: 44px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        justify-content: space-between;
        font-size: 11px;
        color: var(--muted);
    }

    .lux-dashboard .lux-dot {
        width: 8px;
        height: 8px;
        display: inline-block;
        border-radius: 50%;
        margin-right: 6px;
        background: var(--gold);
    }

    /* Ringkasan destinasi */

    .lux-dashboard .lux-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 0;
        border-bottom: 1px solid var(--border);
    }

    .lux-dashboard .lux-summary-row:last-of-type {
        border-bottom: 0;
    }

    .lux-dashboard .lux-summary-icon {
        width: 37px;
        height: 37px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #E7F0E9;
        color: var(--green);
        flex-shrink: 0;
    }

    .lux-dashboard .lux-summary-label {
        font-size: 12px;
        color: var(--muted);
    }

    .lux-dashboard .lux-summary-value {
        font-size: 18px;
        font-weight: 700;
    }

    .lux-dashboard .lux-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--green);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    /* Jadwal dan ulasan */

    .lux-dashboard .lux-feature-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: #E7F0E9;
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .lux-dashboard .lux-feature-gold {
        background: var(--gold-soft);
        color: #987638;
    }

    .lux-dashboard .lux-feature-number {
        font-size: 30px;
        font-weight: 700;
        line-height: 1.3;
    }

    .lux-dashboard .lux-progress {
        height: 7px;
        background: #E7F0E9;
        overflow: hidden;
        border-radius: 8px;
    }

    .lux-dashboard .lux-progress-bar {
        height: 100%;
        border-radius: 8px;
        background: linear-gradient(
            90deg, #176B53, #72AB91
        );
    }

    .lux-dashboard .lux-stars {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        color: #B89550;
        font-size: 18px;
    }

    /* Tabel pemesanan */

    .lux-dashboard .lux-table {
        font-size: 12px;
        margin-bottom: 0;
        vertical-align: middle;
    }

    .lux-dashboard .lux-table th {
        white-space: nowrap;
        font-size: 10px;
        color: var(--muted);
        letter-spacing: .6px;
        text-transform: uppercase;
        font-weight: 700;
        padding: 14px 12px;
        background: var(--bs-tertiary-bg, #F5F7F4);
    }

    .lux-dashboard .lux-table td {
        padding: 18px 12px;
    }

    .lux-dashboard .lux-booking-status {
        display: inline-block;
        font-size: 10px;
        font-weight: 600;
        border-radius: 6px;
        padding: 6px 10px;
        white-space: nowrap;
    }

    .lux-dashboard .lux-paid {
        color: #19764A;
        background: #E2F5E9;
    }

    .lux-dashboard .lux-pending {
        color: #956A18;
        background: #FFF3DB;
    }

    .lux-dashboard .lux-cancelled {
        color: #B94040;
        background: #FCE8E8;
    }

    .lux-dashboard .lux-empty {
        text-align: center;
        padding: 40px 12px;
    }

    .lux-dashboard .lux-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--gold-soft);
        color: #A88746;
        font-size: 27px;
        width: 65px;
        height: 65px;
        border-radius: 20px;
        margin: 0 auto 16px;
    }

    .lux-dashboard .lux-empty-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .lux-dashboard .lux-footer {
        text-align: center;
        font-size: 11px;
        color: var(--muted);
        margin-top: 30px;
    }

    @media (max-width: 767px) {
        .lux-dashboard .lux-hero {
            padding: 25px;
        }

        .lux-dashboard .lux-panel {
            padding: 18px;
        }

        .lux-dashboard .lux-stat {
            padding: 15px;
        }

        .lux-dashboard .lux-chart {
            height: 170px;
            gap: 6px;
        }

        .lux-dashboard .lux-bars {
            gap: 4px;
            padding: 0 2px;
        }

        .lux-dashboard .lux-bar-label {
            font-size: 9px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lux-dashboard .lux-stat,
        .lux-dashboard .lux-bar,
        .lux-dashboard .lux-btn-gold {
            transition: none;
        }

        .lux-dashboard .lux-stat:hover {
            transform: none;
        }
    }
</style>

<div class="lux-dashboard">

    {{-- Sambutan pengelola --}}
    <section class="lux-hero">

        <div class="lux-decoration"></div>

        <div class="lux-eyebrow">
            BUSINESS OVERVIEW
        </div>

        <h2 class="lux-greeting">
            Selamat datang,<br>

            <span class="lux-name">
                {{ $namaDepan }}.
            </span>
        </h2>

        <p class="lux-hero-description">
            Pantau performa destinasi, penjualan tiket,
            dan perkembangan bisnis wisata Anda
            dalam satu ruang pengelolaan.
        </p>

        <a href="{{ route('pengelola.tiket-destinasi.tambah') }}"
           class="lux-btn-gold">

            <i class="bi bi-plus-lg"></i>
            Tambah Destinasi

        </a>

    </section>

    {{-- Statistik utama --}}
    <div class="row g-3 mb-4">

        @foreach($kartuStatistik as $kartu)

            <div class="col-6 col-xl-3">

                <article class="lux-stat {{ $kartu['gold'] ? 'gold-stat' : '' }}">

                    <div class="lux-stat-icon">
                        <i class="bi {{ $kartu['icon'] }}"></i>
                    </div>

                    <div class="lux-stat-label">
                        {{ $kartu['label'] }}
                    </div>

                    <div class="lux-stat-value">
                        {{ $kartu['nilai'] }}
                    </div>

                    <div class="lux-stat-description">
                        {{ $kartu['deskripsi'] }}
                    </div>

                </article>

            </div>

        @endforeach

    </div>

    {{-- Grafik dan ringkasan destinasi --}}
    <div class="row g-4 mb-4">

        {{-- Statistik penjualan --}}
        <div class="col-xl-8">

            <section class="lux-panel">

                <div class="lux-panel-header">

                    <div>

                        <h3 class="lux-panel-title">
                            Statistik Penjualan Tiket
                        </h3>

                        <p class="lux-panel-caption">
                            Perkembangan pemesanan yang sudah dibayar.
                        </p>

                    </div>

                    <span class="lux-period">

                        <i class="bi bi-calendar3 me-1"></i>
                        7 hari terakhir

                    </span>

                </div>

                <div class="lux-chart-total">
                    {{ number_format($totalMingguan, 0, ',', '.') }}
                    tiket
                </div>

                <p class="lux-panel-caption">
                    Total tiket dibayar berdasarkan tanggal pemesanan
                </p>

                <div class="lux-chart"
                     role="img"
                     aria-label="Grafik penjualan tiket tujuh hari terakhir">

                    <div class="lux-chart-axis">

                        @for($i = 4; $i >= 0; $i--)

                            <span>
                                {{ number_format(
                                    $maksimumGrafik * $i / 4,
                                    0, ',', '.'
                                ) }}
                            </span>

                        @endfor

                    </div>

                    <div class="lux-chart-body">

                        <div class="lux-chart-grid">

                            @for($i = 0; $i < 5; $i++)
                                <div class="lux-chart-line"></div>
                            @endfor

                        </div>

                        <div class="lux-bars">

                            @foreach($grafikPenjualan as $data)

                                <div class="lux-bar-column">

                                    <div class="lux-bar {{ $data['jumlah'] == 0 ? 'lux-zero' : '' }}"
                                         style="height: {{ ($data['jumlah'] / $maksimumGrafik) * 100 }}%;"
                                         title="{{ $data['label'] }}: {{ $data['jumlah'] }} tiket">

                                    </div>

                                    <span class="lux-bar-label">
                                        {{ $data['label'] }}
                                    </span>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </div>

                <div class="lux-chart-footer">

                    <span>
                        <span class="lux-dot"
                              style="background: #176B53;"></span>
                        Tiket terjual
                    </span>

                    <span>
                        <span class="lux-dot"></span>
                        Hari ini
                    </span>

                </div>

            </section>

        </div>

        {{-- Ringkasan destinasi --}}
        <div class="col-xl-4">

            <section class="lux-panel">

                <h3 class="lux-panel-title">
                    Ringkasan Destinasi
                </h3>

                <p class="lux-panel-caption mb-3">
                    Status destinasi milik Anda.
                </p>

                @php
                    $ringkasanDestinasi = [
                        [
                            'label' => 'Total Destinasi',
                            'nilai' => $statistik['total_destinasi'],
                            'icon' => 'bi-geo-alt',
                        ],
                        [
                            'label' => 'Aktif',
                            'nilai' => $statistik['destinasi_aktif'],
                            'icon' => 'bi-globe2',
                        ],
                        [
                            'label' => 'Draft',
                            'nilai' => $statistik['draft'],
                            'icon' => 'bi-file-earmark-text',
                        ],
                        [
                            'label' => 'Nonaktif',
                            'nilai' => $statistik['nonaktif'],
                            'icon' => 'bi-eye-slash',
                        ],
                    ];
                @endphp

                @foreach($ringkasanDestinasi as $item)

                    <div class="lux-summary-row">

                        <div class="d-flex align-items-center gap-3">

                            <div class="lux-summary-icon">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </div>

                            <span class="lux-summary-label">
                                {{ $item['label'] }}
                            </span>

                        </div>

                        <strong class="lux-summary-value">
                            {{ $item['nilai'] }}
                        </strong>

                    </div>

                @endforeach

                <div class="mt-4">

                    <a href="{{ route('pengelola.tiket-destinasi.index') }}"
                       class="lux-link">

                        Kelola Destinasi
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </section>

        </div>

    </div>

    {{-- Jadwal, kuota dan ulasan --}}
    <div class="row g-4 mb-4">

        {{-- Jadwal dan kuota --}}
        <div class="col-lg-6">

            <section class="lux-panel">

                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="lux-feature-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div>

                        <h3 class="lux-panel-title">
                            Jadwal & Kuota
                        </h3>

                        <p class="lux-panel-caption">
                            Ringkasan jadwal mendatang
                        </p>

                    </div>

                </div>

                <div class="lux-feature-number">

                    {{ $ringkasanJadwal['total_jadwal'] }}

                    <span class="fs-6 fw-normal text-secondary">
                        jadwal
                    </span>

                </div>

                <div class="d-flex justify-content-between
                            align-items-center mt-4 mb-2">

                    <span class="small text-secondary">
                        Sisa kuota
                    </span>

                    <strong class="small">

                        {{ number_format(
                            $ringkasanJadwal['sisa_kuota'],
                            0, ',', '.'
                        ) }}

                        /

                        {{ number_format(
                            $ringkasanJadwal['total_kuota'],
                            0, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="lux-progress"
                     role="progressbar"
                     aria-label="Sisa kuota"
                     aria-valuenow="{{ $persenKuota }}"
                     aria-valuemin="0"
                     aria-valuemax="100">

                    <div class="lux-progress-bar"
                         style="width: {{ $persenKuota }}%;">
                    </div>

                </div>

                <div class="mt-3 lux-panel-caption">

                    @if($ringkasanJadwal['total_jadwal'] > 0)

                        {{ $persenKuota }}% dari total kuota masih tersedia.

                    @else

                        Belum ada jadwal tiket mendatang.

                    @endif

                </div>

                @if(\Illuminate\Support\Facades\Route::has('pengelola.jadwal-tiket.index'))

                    <a href="{{ route('pengelola.jadwal-tiket.index') }}"
                       class="lux-link mt-4">

                        Kelola Jadwal
                        <i class="bi bi-arrow-right"></i>

                    </a>

                @endif

            </section>

        </div>

        {{-- Rating dan ulasan --}}
        <div class="col-lg-6">

            <section class="lux-panel">

                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="lux-feature-icon lux-feature-gold">
                        <i class="bi bi-star"></i>
                    </div>

                    <div>

                        <h3 class="lux-panel-title">
                            Ulasan Wisata
                        </h3>

                        <p class="lux-panel-caption">
                            Penilaian dari wisatawan
                        </p>

                    </div>

                </div>

                @if($ringkasanUlasan['total_ulasan'] > 0)

                    <div class="lux-feature-number">

                        {{ number_format(
                            $ringkasanUlasan['rata_rata_rating'],
                            1, ',', '.'
                        ) }}

                        <span class="fs-6 fw-normal text-secondary">
                            / 5
                        </span>

                    </div>

                @else

                    <div class="lux-feature-number">
                        —
                    </div>

                @endif

                <div class="lux-stars mt-3">

                    @for($bintang = 1; $bintang <= 5; $bintang++)

                        @if($ringkasanUlasan['rata_rata_rating'] >= $bintang)

                            <i class="bi bi-star-fill"></i>

                        @elseif($ringkasanUlasan['rata_rata_rating'] >= $bintang - 0.5)

                            <i class="bi bi-star-half"></i>

                        @else

                            <i class="bi bi-star"></i>

                        @endif

                    @endfor

                </div>

                <p class="lux-panel-caption mt-3">

                    @if($ringkasanUlasan['total_ulasan'] > 0)

                        Berdasarkan {{ $ringkasanUlasan['total_ulasan'] }}
                        ulasan wisatawan.

                    @else

                        Belum ada ulasan wisatawan.

                    @endif

                </p>

                @if(\Illuminate\Support\Facades\Route::has('pengelola.tanggapan-ulasan.index'))

                    <a href="{{ route('pengelola.tanggapan-ulasan.index') }}"
                       class="lux-link mt-4">

                        Lihat Ulasan
                        <i class="bi bi-arrow-right"></i>

                    </a>

                @endif

            </section>

        </div>

    </div>

    {{-- Pemesanan terbaru --}}
    <section class="lux-panel">

        <div class="lux-panel-header">

            <div>

                <h3 class="lux-panel-title">
                    Pemesanan Terbaru
                </h3>

                <p class="lux-panel-caption">
                    Pantau aktivitas pemesanan tiket destinasi Anda.
                </p>

            </div>

            <span class="lux-period">
                5 transaksi terbaru
            </span>

        </div>

        @if($pemesananTerbaru->isEmpty())

            <div class="lux-empty">

                <div class="lux-empty-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <h4 class="lux-empty-title">
                    Belum ada pemesanan tiket
                </h4>

                <p class="lux-panel-caption">
                    Riwayat pemesanan akan tampil ketika
                    wisatawan melakukan pemesanan.
                </p>

            </div>

        @else

            <div class="table-responsive">

                <table class="table lux-table">

                    <thead>

                        <tr>

                            <th>Kode Pemesanan</th>
                            <th>Wisatawan</th>
                            <th>Destinasi</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($pemesananTerbaru as $pesanan)

                            @php
                                $status = match($pesanan->status) {
                                    'PAID' => [
                                        'label' => 'Dibayar',
                                        'class' => 'lux-paid'
                                    ],
                                    'PENDING' => [
                                        'label' => 'Menunggu',
                                        'class' => 'lux-pending'
                                    ],
                                    'CANCELLED' => [
                                        'label' => 'Dibatalkan',
                                        'class' => 'lux-cancelled'
                                    ],
                                    default => [
                                        'label' => $pesanan->status,
                                        'class' => ''
                                    ],
                                };
                            @endphp

                            <tr>

                                <td>

                                    <div class="fw-semibold">

                                        {{ $pesanan->booking_code }}

                                    </div>

                                    <div class="small text-secondary mt-1">

                                        {{ $pesanan->created_at?->format('d/m/Y') }}

                                    </div>

                                </td>

                                <td>
                                    {{ $pesanan->user?->name ?? 'Wisatawan' }}
                                </td>

                                <td>
                                    {{ $pesanan->bookable?->name
                                        ?? 'Destinasi diarsipkan' }}
                                </td>

                                <td>
                                    {{ $pesanan->quantity }}
                                </td>

                                <td class="fw-semibold">

                                    Rp {{ number_format(
                                        $pesanan->total_price,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                <td>

                                    <span class="lux-booking-status {{ $status['class'] }}">

                                        {{ $status['label'] }}

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>

    <div class="lux-footer">

        <i class="bi bi-shield-check me-1"
           style="color: #A88746;"></i>

        PandeglangTrip — Tumbuh bersama pariwisata lokal.

    </div>

</div>

@endsection
