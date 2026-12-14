@extends('layouts.pengelola')

@section('title', 'Kelola Tiket Destinasi | PandeglangTrip')
@section('page-title', 'Kelola Tiket Destinasi')

@section('manager-content')

<style>
    .uc03 {
        --uc03-primary: #176B53;
        --uc03-muted: var(--bs-secondary-color, #78877F);
        --uc03-surface: var(--bs-body-bg, #FFFFFF);
        --uc03-border: var(--bs-border-color, #E5EBE7);
    }

    .uc03 .intro-panel {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 20px;
        background: linear-gradient(120deg, #103F32, #237D61);
        color: #FFFFFF;
        margin-bottom: 24px;
    }

    .uc03 .intro-panel::after {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border: 35px solid rgba(255,255,255,.05);
        border-radius: 50%;
        right: -70px;
        top: -90px;
        pointer-events: none;
    }

    .uc03 .intro-label {
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: 600;
        color: #C2E3D3;
    }

    .uc03 .intro-panel h2 {
        font-size: clamp(22px, 3vw, 29px);
        font-weight: 700;
        margin: 12px 0;
    }

    .uc03 .intro-panel p {
        max-width: 480px;
        color: #D5E9DF;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .uc03 .intro-action {
        position: relative;
        z-index: 1;
    }

    .uc03 .stat-card {
        background: var(--uc03-surface);
        border: 1px solid var(--uc03-border);
        border-radius: 16px;
        padding: 18px;
        height: 100%;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .uc03 .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(20,65,47,.06);
    }

    .uc03 .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .uc03 .stat-label {
        font-size: 12px;
        color: var(--uc03-muted);
        margin-top: 14px;
        margin-bottom: 4px;
    }

    .uc03 .stat-number {
        font-size: 29px;
        font-weight: 700;
        line-height: 1.2;
    }

    .uc03 .list-panel {
        background: var(--uc03-surface);
        border: 1px solid var(--uc03-border);
        border-radius: 20px;
        padding: 24px;
    }

    .uc03 .section-heading {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .uc03 .section-description {
        font-size: 13px;
        color: var(--uc03-muted);
        margin-bottom: 0;
    }

    .uc03 .filter-panel {
        padding: 18px 0;
        margin: 18px 0;
        border-top: 1px solid var(--uc03-border);
        border-bottom: 1px solid var(--uc03-border);
    }

    .uc03 .search-wrapper {
        position: relative;
    }

    .uc03 .search-wrapper i {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: var(--uc03-muted);
    }

    .uc03 .search-wrapper input {
        padding-left: 42px;
    }

    .uc03 .form-control,
    .uc03 .form-select {
        min-height: 45px;
        border-radius: 10px;
        font-size: 13px;
    }

    .uc03 .destination-card {
        border: 1px solid var(--uc03-border);
        border-radius: 16px;
        overflow: hidden;
        background: var(--uc03-surface);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .uc03 .destination-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(20,65,47,.09);
    }

    .uc03 .destination-cover {
        position: relative;
        height: 175px;
        overflow: hidden;
        background: #EDF3EF;
    }

    .uc03 .destination-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .uc03 .publication-status {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 7px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
    }

    .uc03 .status-draft {
        background: #FFF4D8;
        color: #956A18;
    }

    .uc03 .status-published {
        background: #E2F5E9;
        color: #19764A;
    }

    .uc03 .status-inactive {
        background: #EDF0F2;
        color: #58636D;
    }

    .uc03 .destination-body {
        padding: 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .uc03 .destination-category {
        text-transform: uppercase;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        color: var(--uc03-primary);
        margin-bottom: 8px;
    }

    .uc03 .destination-name {
        font-size: 16px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
        margin-bottom: 7px;
    }

    .uc03 .destination-location {
        color: var(--uc03-muted);
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 16px;
        overflow-wrap: anywhere;
    }

    .uc03 .ticket-information {
        border-top: 1px solid var(--uc03-border);
        border-bottom: 1px solid var(--uc03-border);
        padding: 14px 0;
        margin-top: auto;
    }

    .uc03 .ticket-price {
        font-size: 17px;
        font-weight: 700;
        color: var(--uc03-primary);
    }

    .uc03 .ticket-label {
        font-size: 11px;
        color: var(--uc03-muted);
        margin-bottom: 4px;
    }

    .uc03 .empty-state {
        text-align: center;
        padding: 55px 15px;
    }

    .uc03 .empty-icon {
        width: 88px;
        height: 88px;
        border-radius: 24px;
        background: #E8F3EC;
        color: var(--uc03-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        margin: 0 auto 24px;
    }

    .uc03 .empty-state h3 {
        font-size: 19px;
        font-weight: 700;
    }

    .uc03 .empty-state p {
        color: var(--uc03-muted);
        font-size: 13px;
        line-height: 1.8;
        max-width: 380px;
        margin: 12px auto 24px;
    }

    .uc03 .btn {
        border-radius: 10px;
        font-weight: 600;
        font-size: 12px;
    }

    @media (max-width: 767px) {
        .uc03 .intro-panel {
            padding: 22px;
        }

        .uc03 .list-panel {
            padding: 16px;
        }

        .uc03 .stat-card {
            padding: 14px;
        }

        .uc03 .stat-number {
            font-size: 24px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .uc03 .stat-card,
        .uc03 .destination-card {
            transition: none;
        }

        .uc03 .stat-card:hover,
        .uc03 .destination-card:hover {
            transform: none;
        }
    }
        /* ========================================
       UC-03 — EMERALD & GOLD PREMIUM
       ======================================== */

    .uc03 {
        --uc03-primary: #176B53;
        --uc03-gold: #C5A467;
        --uc03-emerald: #103F32;
    }

    /* Banner utama */

    .uc03 .intro-panel {
        isolation: isolate;
        background: linear-gradient(
            120deg,
            #0B3026 0%,
            #103F32 45%,
            #21674F 100%
        );
        padding: 36px;
        border-radius: 22px;
        box-shadow: 0 12px 30px rgba(16,63,50,.12);
    }

    .uc03 .intro-panel::after {
        width: 280px;
        height: 280px;
        top: -70px;
        right: -55px;
        border: 1px solid rgba(197,164,103,.25);
        box-shadow:
            0 0 0 22px rgba(197,164,103,.035),
            0 0 0 45px rgba(197,164,103,.035),
            0 0 0 68px rgba(197,164,103,.025);
        z-index: -1;
    }

    .uc03 .intro-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: #E5D1A5;
        font-size: 10px;
        letter-spacing: 2px;
    }

    .uc03 .intro-label::before {
        content: '';
        width: 27px;
        height: 2px;
        background: #C5A467;
    }

    .uc03 .intro-panel h2 {
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 700;
        margin: 17px 0;
    }

    .uc03 .intro-action .btn {
        background: linear-gradient(
            120deg, #DBC08B, #C5A467
        );
        color: #103F32;
        border: 0;
        font-weight: 700;
        box-shadow: 0 5px 15px rgba(0,0,0,.08);
    }

    .uc03 .intro-action .btn:hover {
        background: #E5D1A5;
        color: #103F32;
    }

    /* Kartu statistik */

    .uc03 .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 17px;
        padding: 22px;
    }

    .uc03 .row > div:first-child .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(
            90deg, #B28D48, #E7D4AB
        );
    }

    .uc03 .row > div:first-child .stat-icon {
        background: #F4EDDE !important;
        color: #987638 !important;
    }

    .uc03 .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
    }

    .uc03 .stat-number {
        font-variant-numeric: tabular-nums;
    }

    /* Panel daftar destinasi */

    .uc03 .list-panel {
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 6px 24px rgba(16,63,50,.025);
    }

    .uc03 .section-heading {
        font-size: 19px;
        font-weight: 700;
    }

    .uc03 .form-control:focus,
    .uc03 .form-select:focus {
        border-color: #C5A467;
        box-shadow: 0 0 0 3px rgba(197,164,103,.12);
    }

    /* Kartu destinasi */

    .uc03 .destination-card {
        border-radius: 17px;
    }

    .uc03 .destination-cover {
        height: 190px;
    }

    .uc03 .destination-cover img {
        transition: transform .4s ease;
    }

    .uc03 .destination-card:hover .destination-cover img {
        transform: scale(1.04);
    }

    .uc03 .destination-category {
        color: #987638;
        letter-spacing: 1.2px;
    }

    .uc03 .destination-body {
        padding: 20px;
    }

    .uc03 .ticket-price {
        color: var(--uc03-primary);
        font-size: 19px;
        font-weight: 700;
    }

    .uc03 .btn-primary {
        background: #176B53;
        border-color: #176B53;
        color: #FFFFFF;
    }

    .uc03 .btn-primary:hover {
        background: #103F32;
        border-color: #103F32;
    }

    /* Tampilan data kosong */

    .uc03 .empty-state {
        padding: 65px 20px;
    }

    .uc03 .empty-icon {
        width: 90px;
        height: 90px;
        background: #F4EDDE;
        color: #A88746;
        border: 1px solid #E8D9BB;
        border-radius: 25px;
    }

    @media (max-width: 767px) {

        .uc03 .intro-panel {
            padding: 24px;
        }

        .uc03 .stat-card {
            padding: 16px;
        }

        .uc03 .list-panel {
            padding: 17px;
        }

        .uc03 .empty-state {
            padding: 40px 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .uc03 .destination-cover img {
            transition: none;
        }

        .uc03 .destination-card:hover .destination-cover img {
            transform: none;
        }
    }
</style>

<div class="uc03">

    {{-- Notifikasi keberhasilan --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4"
             role="status">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi kegagalan --}}
    @if(session('error'))
        <div class="alert alert-danger rounded-3 mb-4"
             role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Header pengelolaan --}}
    <section class="intro-panel">
        <div class="d-flex flex-wrap align-items-center
                    justify-content-between gap-4">

            <div>
                <span class="intro-label">
                    RUANG BISNIS PARIWISATA
                </span>

                <h2>Kelola destinasi Anda.</h2>

                <p>
                    Atur informasi destinasi, harga tiket,
                    dan status publikasi dalam satu tempat.
                    Hadirkan pengalaman wisata terbaik
                    bagi setiap pengunjung.
                </p>
            </div>

            <div class="intro-action">
                <a href="{{ route('pengelola.tiket-destinasi.tambah') }}"
                   class="btn btn-light px-4 py-3">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tambah Baru
                </a>
            </div>

        </div>
    </section>

    {{-- Statistik berdasarkan database --}}
    @php
        $ringkasan = [
            [
                'label' => 'Total Destinasi',
                'jumlah' => $statistik['total'],
                'icon' => 'bi-geo-alt',
                'background' => '#E7F2EB',
                'color' => '#176B53',
            ],
            [
                'label' => 'Dipublikasikan',
                'jumlah' => $statistik['dipublikasikan'],
                'icon' => 'bi-globe2',
                'background' => '#DEF5E7',
                'color' => '#23834F',
            ],
            [
                'label' => 'Draft',
                'jumlah' => $statistik['draft'],
                'icon' => 'bi-file-earmark-text',
                'background' => '#FFF3DB',
                'color' => '#AA7B20',
            ],
            [
                'label' => 'Nonaktif',
                'jumlah' => $statistik['nonaktif'],
                'icon' => 'bi-eye-slash',
                'background' => '#EDF0F2',
                'color' => '#687680',
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach($ringkasan as $item)
            <div class="col-6 col-xl-3">
                <div class="stat-card">

                    <div class="stat-icon"
                         style="background: {{ $item['background'] }};
                                color: {{ $item['color'] }};">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>

                    <div class="stat-label">
                        {{ $item['label'] }}
                    </div>

                    <div class="stat-number">
                        {{ number_format($item['jumlah'], 0, ',', '.') }}
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    {{-- Daftar destinasi --}}
    <section class="list-panel">

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>
                <h2 class="section-heading">
                    Daftar Destinasi
                </h2>

                <p class="section-description">
                    Kelola seluruh destinasi dan tiket milik Anda.
                </p>
            </div>

            <span class="text-secondary small">
                {{ $daftarTiketDestinasi->total() }} destinasi
            </span>

        </div>

        {{-- Pencarian dan filter --}}
        <form method="GET"
              action="{{ route('pengelola.tiket-destinasi.index') }}"
              class="filter-panel">

            <div class="row g-2 align-items-center">

                <div class="col-lg-6">
                    <div class="search-wrapper">

                        <label for="q"
                               class="visually-hidden">
                            Cari destinasi
                        </label>

                        <i class="bi bi-search"></i>

                        <input type="search"
                               id="q"
                               name="q"
                               class="form-control"
                               placeholder="Cari nama destinasi..."
                               maxlength="100"
                               value="{{ request('q') }}">

                    </div>
                </div>

                <div class="col-7 col-lg-4">

                    <label for="status"
                           class="visually-hidden">
                        Status publikasi
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select">

                        <option value="">
                            Semua status
                        </option>

                        @foreach(['Draft', 'Dipublikasikan', 'Nonaktif'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-5 col-lg-2">
                    <button type="submit"
                            class="btn btn-primary w-100 py-3">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>
                </div>

            </div>

            @if(request()->filled('q') || request()->filled('status'))
                <div class="mt-3">
                    <a href="{{ route('pengelola.tiket-destinasi.index') }}"
                       class="small text-decoration-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset pencarian dan filter
                    </a>
                </div>
            @endif

        </form>

        {{-- Tampilan ketika belum ada data --}}
        @if($daftarTiketDestinasi->isEmpty())

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                @if(request()->filled('q') || request()->filled('status'))

                    <h3>Destinasi tidak ditemukan</h3>

                    <p>
                        Tidak ada destinasi yang sesuai dengan
                        pencarian atau filter yang dipilih.
                    </p>

                    <a href="{{ route('pengelola.tiket-destinasi.index') }}"
                       class="btn btn-outline-success px-4 py-3">
                        Reset Filter
                    </a>

                @else

                    <h3>Belum ada tiket destinasi</h3>

                    <p>
                        Mulai perjalanan bisnis wisata Anda
                        dengan menambahkan destinasi pertama.
                        Informasi yang belum lengkap dapat
                        disimpan sebagai Draft.
                    </p>

                    <a href="{{ route('pengelola.tiket-destinasi.tambah') }}"
                       class="btn btn-primary px-4 py-3">
                        <i class="bi bi-plus-lg me-2"></i>
                        Tambah Destinasi
                    </a>

                @endif

            </div>

        @else

            {{-- Kartu destinasi --}}
            <div class="row g-3">

                @foreach($daftarTiketDestinasi as $destinasi)

                    @php
                        $statusClass = match($destinasi->status_publikasi) {
                            'Dipublikasikan' => 'status-published',
                            'Nonaktif' => 'status-inactive',
                            default => 'status-draft',
                        };
                    @endphp

                    <div class="col-md-6 col-xl-4">

                        <article class="destination-card">

                            <div class="destination-cover">

                                <img src="{{ $destinasi->image_url }}"
                                     alt="Foto {{ $destinasi->name }}"
                                     loading="lazy">

                                <span class="publication-status {{ $statusClass }}">
                                    <i class="bi bi-circle-fill me-1"
                                       style="font-size: 7px;"></i>
                                    {{ $destinasi->status_publikasi }}
                                </span>

                            </div>

                            <div class="destination-body">

                                <div class="destination-category">
                                    {{ $destinasi->kategori ?? 'Belum dikategorikan' }}
                                </div>

                                <h3 class="destination-name">
                                    {{ $destinasi->name }}
                                </h3>

                                <div class="destination-location">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $destinasi->location ?? 'Alamat belum dilengkapi' }}
                                </div>

                                <div class="ticket-information">

                                    <div class="ticket-label">
                                        Harga tiket
                                    </div>

                                    <div class="ticket-price">
                                        @if($destinasi->price !== null)
                                            Rp {{ number_format($destinasi->price, 2, ',', '.') }}
                                        @else
                                            Belum diatur
                                        @endif
                                    </div>

                                    <div class="d-flex flex-wrap
                                                justify-content-between
                                                gap-2 mt-3">

                                        <span class="small text-secondary">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $destinasi->schedules_count }} jadwal
                                        </span>

                                        <span class="small
                                            {{ $destinasi->is_active
                                                ? 'text-success'
                                                : 'text-secondary' }}">

                                            <i class="bi bi-ticket-perforated me-1"></i>

                                            Tiket {{ $destinasi->is_active
                                                ? 'Aktif'
                                                : 'Nonaktif' }}

                                        </span>

                                    </div>

                                </div>

                                <div class="d-flex gap-2 mt-3">

                                    <a href="{{ route(
                                        'pengelola.tiket-destinasi.detail',
                                        $destinasi->id
                                    ) }}"
                                       class="btn btn-primary flex-grow-1 py-2">

                                        Lihat Detail
                                        <i class="bi bi-arrow-right ms-1"></i>

                                    </a>

                                    <a href="{{ route(
                                        'pengelola.tiket-destinasi.ubah',
                                        [
                                            'idTiket' => $destinasi->id,
                                            'bagian' => 'informasi'
                                        ]
                                    ) }}"
                                       class="btn btn-outline-secondary py-2 px-3"
                                       aria-label="Ubah informasi {{ $destinasi->name }}"
                                       title="Ubah informasi">

                                        <i class="bi bi-pencil-square"></i>

                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                @endforeach

            </div>

            {{-- Pagination --}}
            @if($daftarTiketDestinasi->hasPages())
                <div class="mt-4">
                    {{ $daftarTiketDestinasi->links('pagination::bootstrap-5') }}
                </div>
            @endif

        @endif

    </section>

    <div class="text-center text-secondary small mt-4">
        <i class="bi bi-shield-check me-1"></i>
        Kelola destinasi Anda dengan aman bersama PandeglangTrip.
    </div>

</div>

@endsection