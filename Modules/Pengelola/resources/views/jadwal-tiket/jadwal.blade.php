@extends('layouts.pengelola')

@section('page-title', 'Jadwal Operasional')

@section('manager-content')

@php
    $hariIni = now('Asia/Jakarta')->startOfDay();

    $parameterDestinasi = [
        'idTiketDestinasi' => $tiketDestinasi->id,
    ];

    $daftarPeriode = $jadwalPerPeriode->sortKeys();

    $jumlahPeriode = $daftarPeriode
        ->reject(fn ($jadwal, $periode) =>
            $periode === 'Jadwal Lama'
        )
        ->count();
@endphp

<style>
    .uc04-weekly {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --border: #E4EAE5;
        --muted: #78857E;
        color: #203D32;
    }

    .uc04-weekly .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--green);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .uc04-weekly .back-link:hover {
        color: var(--emerald);
    }

    .uc04-weekly .weekly-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(
            125deg, #103F32, #176B53
        );
        color: white;
        padding: 36px;
        border-radius: 22px;
        margin-bottom: 28px;
        box-shadow: 0 12px 28px rgba(16,63,50,.12);
    }

    .uc04-weekly .weekly-hero::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(197,164,103,.25);
        border-radius: 50%;
        right: -90px;
        top: -100px;
        pointer-events: none;
    }

    .uc04-weekly .eyebrow {
        color: #E5D1A5;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-weekly .hero-title {
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        color: white;
        margin-bottom: 10px;
    }

    .uc04-weekly .hero-description {
        color: #D4E5DB;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .uc04-weekly .hero-destination {
        display: flex;
        align-items: center;
        gap: 18px;
        border-top: 1px solid rgba(255,255,255,.18);
        padding-top: 24px;
        margin-top: 26px;
    }

    .uc04-weekly .destination-photo {
        width: 86px;
        height: 86px;
        flex-shrink: 0;
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(197,164,103,.5);
        background: rgba(255,255,255,.1);
    }

    .uc04-weekly .destination-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: relative;
    }

    .uc04-weekly .photo-placeholder {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        color: #E5D1A5;
        font-size: 30px;
    }

    .uc04-weekly .destination-name {
        font-size: 20px;
        font-weight: 700;
        color: white;
        margin-bottom: 6px;
    }

    .uc04-weekly .destination-location {
        color: #D4E5DB;
        font-size: 12px;
    }

    .uc04-weekly .destination-status {
        display: inline-block;
        border: 1px solid rgba(229,209,165,.45);
        color: #E5D1A5;
        font-size: 11px;
        padding: 5px 10px;
        border-radius: 30px;
        margin-top: 10px;
    }

    .uc04-weekly .stat-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
    }

    .uc04-weekly .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        color: var(--green);
        background: #EAF3ED;
        font-size: 21px;
        margin-bottom: 18px;
    }

    .uc04-weekly .stat-icon.gold {
        background: #F8F1E2;
        color: #A88746;
    }

    .uc04-weekly .stat-label {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 7px;
    }

    .uc04-weekly .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: var(--emerald);
    }

    .uc04-weekly .stat-description {
        font-size: 11px;
        color: var(--muted);
        margin-top: 5px;
    }

    .uc04-weekly .weekly-panel {
        border: 1px solid var(--border);
        border-radius: 20px;
        background: white;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
    }

    .uc04-weekly .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        padding: 25px;
        border-bottom: 1px solid var(--border);
    }

    .uc04-weekly .section-title {
        color: var(--emerald);
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .uc04-weekly .section-description {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.6;
        margin: 0;
    }

    .uc04-weekly .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 10px;
        background: var(--green);
        color: white;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--green);
    }

    .uc04-weekly .btn-add:hover {
        color: white;
        background: var(--emerald);
    }

    .uc04-weekly .period-header {
        padding: 23px 25px;
        background: #F8FAF8;
        border-bottom: 1px solid var(--border);
    }

    .uc04-weekly .period-label {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .uc04-weekly .period-title {
        color: var(--emerald);
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .uc04-weekly .period-description {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.7;
        margin: 0;
    }

    .uc04-weekly .period-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
        padding: 20px 25px;
        border-bottom: 1px solid var(--border);
    }

    .uc04-weekly .period-summary-item {
        flex: 1;
        min-width: 110px;
    }

    .uc04-weekly .period-summary-label {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 6px;
    }

    .uc04-weekly .period-summary-value {
        font-size: 20px;
        font-weight: 700;
        color: var(--emerald);
    }

    .uc04-weekly .schedule-table {
        width: 100%;
        margin: 0;
        vertical-align: middle;
    }

    .uc04-weekly .schedule-table thead th {
        background: #F3F7F4;
        color: #526D5D;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .7px;
        font-weight: 700;
        padding: 16px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .uc04-weekly .schedule-table td {
        padding: 20px 16px;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .uc04-weekly .schedule-table tbody tr:last-child td {
        border-bottom: none;
    }

    .uc04-weekly .schedule-table tbody tr:hover td {
        background: #FBFCFB;
    }

    .uc04-weekly .day-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .uc04-weekly .day-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: #EAF3ED;
        color: var(--green);
        border-radius: 11px;
        font-size: 18px;
    }

    .uc04-weekly .day-icon.closed {
        background: #EEF0EF;
        color: #87948C;
    }

    .uc04-weekly .day-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--emerald);
    }

    .uc04-weekly .day-subtitle {
        font-size: 11px;
        color: var(--muted);
        margin-top: 3px;
        white-space: nowrap;
    }

    .uc04-weekly .status-open,
    .uc04-weekly .status-closed,
    .uc04-weekly .status-old {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 30px;
        white-space: nowrap;
    }

    .uc04-weekly .status-open {
        background: #E6F5EC;
        color: #176B53;
    }

    .uc04-weekly .status-closed {
        background: #EDF0EE;
        color: #758078;
    }

    .uc04-weekly .status-old {
        background: #FAF3E4;
        color: #96763C;
    }

    .uc04-weekly .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .uc04-weekly .time-value {
        font-weight: 600;
        white-space: nowrap;
        color: #345B48;
    }

    .uc04-weekly .quota-value {
        font-weight: 700;
        color: var(--emerald);
        font-size: 15px;
    }

    .uc04-weekly .quota-unit {
        color: var(--muted);
        font-size: 11px;
    }

    .uc04-weekly .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .uc04-weekly .action-btn {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 9px;
        border: 1px solid transparent;
        font-size: 15px;
        text-decoration: none;
        transition: background .2s;
    }

    .uc04-weekly .action-view {
        background: #EAF3ED;
        color: #176B53;
    }

    .uc04-weekly .action-edit {
        background: #FAF3E4;
        color: #A88746;
    }

    .uc04-weekly .action-delete {
        background: #FCEBEC;
        color: #B94040;
    }

    .uc04-weekly .action-view:hover {
        background: #176B53;
        color: white;
    }

    .uc04-weekly .action-edit:hover {
        background: #A88746;
        color: white;
    }

    .uc04-weekly .action-delete:hover {
        background: #B94040;
        color: white;
    }

    .uc04-weekly .empty-state {
        text-align: center;
        padding: 50px 24px;
    }

    .uc04-weekly .empty-icon {
        display: grid;
        place-items: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background: #EAF3ED;
        color: var(--green);
        border-radius: 20px;
        font-size: 32px;
    }

    .uc04-weekly .empty-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--emerald);
        margin-bottom: 10px;
    }

    .uc04-weekly .empty-description {
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
        max-width: 420px;
        margin: 0 auto 20px;
    }

    .uc04-weekly .info-panel {
        background: #F8FAF8;
        border: 1px solid #DDE7DF;
        border-left: 3px solid var(--gold);
        border-radius: 12px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px;
        margin-top: 24px;
    }

    .uc04-weekly .info-icon {
        color: #A88746;
        font-size: 23px;
    }

    .uc04-weekly .info-title {
        font-size: 13px;
        font-weight: 700;
        color: var(--emerald);
        margin-bottom: 7px;
    }

    .uc04-weekly .info-text {
        font-size: 12px;
        color: #67796E;
        line-height: 1.8;
        margin: 0;
    }

    @media (max-width: 576px) {
        .uc04-weekly .weekly-hero {
            padding: 24px;
            border-radius: 16px;
        }

        .uc04-weekly .destination-photo {
            width: 68px;
            height: 68px;
        }

        .uc04-weekly .destination-name {
            font-size: 17px;
        }

        .uc04-weekly .stat-card {
            padding: 16px;
        }

        .uc04-weekly .stat-number {
            font-size: 23px;
        }

        .uc04-weekly .panel-heading,
        .uc04-weekly .period-header,
        .uc04-weekly .period-summary {
            padding: 20px;
        }

        .uc04-weekly .btn-add {
            width: 100%;
        }

        .uc04-weekly .schedule-table td {
            padding: 16px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .uc04-weekly .action-btn {
            transition: none;
        }
    }
</style>

<div class="uc04-weekly">

    {{-- Navigasi Kembali --}}
    <a
        href="{{ route('pengelola.jadwal-tiket.index') }}"
        class="back-link"
    >
        <i class="bi bi-arrow-left"></i>
        Kembali ke Daftar Destinasi
    </a>

    {{-- Hero Section --}}
    <section class="weekly-hero">

        <div class="eyebrow">
            OPERATIONAL MANAGEMENT
        </div>

        <h1 class="hero-title">
            Jadwal Operasional
        </h1>

        <p class="hero-description">
            Kelola periode tanggal kunjungan,
            hari operasional, jam buka dan tutup,
            serta kapasitas tiket destinasi Anda.
        </p>

        <div class="hero-destination">

            <div class="destination-photo">

                <div class="photo-placeholder">
                    <i class="bi bi-image"></i>
                </div>

                @if(filled($tiketDestinasi->image_path))

                    <img
                        src="{{ $tiketDestinasi->image_url }}"
                        alt="{{ $tiketDestinasi->name }}"
                        onerror="this.hidden=true;"
                    >

                @endif

            </div>

            <div>

                <div class="destination-name">
                    {{ $tiketDestinasi->name }}
                </div>

                <div class="destination-location">

                    <i class="bi bi-geo-alt me-1"></i>

                    {{ $tiketDestinasi->location
                        ?: 'Lokasi belum dilengkapi' }}

                </div>

                <span class="destination-status">
                    {{ $tiketDestinasi->status_publikasi }}
                </span>

            </div>

        </div>

    </section>

    {{-- Notifikasi --}}
    @if(session('success'))

        <div class="alert alert-success rounded-3 mb-4">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger rounded-3 mb-4">

            <div class="fw-semibold mb-1">

                <i class="bi bi-exclamation-circle me-2"></i>

                Tindakan tidak dapat diproses

            </div>

            <ul class="mb-0 ps-4">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Statistik Seluruh Jadwal --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-calendar-range"></i>
                </div>

                <div class="stat-label">
                    Total Periode
                </div>

                <div class="stat-number">

                    {{ $jumlahPeriode }}

                </div>

                <div class="stat-description">
                    Periode tanggal tersimpan
                </div>

            </div>

        </div>

        <div class="col-6 col-xl-4">

            <div class="stat-card">

                <div class="stat-icon gold">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <div class="stat-label">
                    Total Jadwal
                </div>

                <div class="stat-number">

                    {{ $daftarJadwal->count() }}

                </div>

                <div class="stat-description">
                    Data jadwal operasional
                </div>

            </div>

        </div>

        <div class="col-12 col-xl-4">
            <div class="stat-card">

                <div class="stat-icon gold">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                <div class="stat-label">
                    Total Kuota Tiket
                </div>

                <div class="stat-number">
                    {{ number_format(
                        $daftarJadwal->sum('total_kuota'),
                        0, ',', '.'
                    ) }}
                </div>

                <div class="stat-description">
                    Akumulasi kapasitas awal seluruh jadwal
                </div>

            </div>
        </div>

    </div>

    {{-- Judul Daftar Jadwal --}}
    <section class="weekly-panel">

        <div class="panel-heading">

            <div>

                <h2 class="section-title">
                    Daftar Periode Jadwal
                </h2>

                <p class="section-description">
                    Kelola jadwal kunjungan berdasarkan
                    periode tanggal maksimal 7 hari.
                </p>

            </div>

            <a
                href="{{ route(
                    'pengelola.jadwal-tiket.tambah',
                    $parameterDestinasi
                ) }}"
                class="btn-add"
            >

                <i class="bi bi-plus-lg"></i>

                Tambah Jadwal

            </a>

        </div>

        {{-- Kondisi Belum Ada Jadwal --}}
        @if($daftarJadwal->isEmpty())

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="bi bi-calendar-plus"></i>
                </div>

                <h3 class="empty-title">
                    Belum Ada Jadwal Operasional
                </h3>

                <p class="empty-description">

                    Tentukan periode tanggal, hari operasional,
                    jam kunjungan, dan kuota tiket agar
                    wisatawan dapat memilih jadwal kunjungan.

                </p>

                <a
                    href="{{ route(
                        'pengelola.jadwal-tiket.tambah',
                        $parameterDestinasi
                    ) }}"
                    class="btn-add"
                >

                    <i class="bi bi-plus-lg"></i>

                    Tambah Jadwal Pertama

                </a>

            </div>

        @endif

    </section>

    {{-- Daftar Jadwal Berdasarkan Periode --}}
    @foreach($daftarPeriode as $periode => $jadwalPeriode)

        @php
            $jadwalPertama = $jadwalPeriode->first();

            $jadwalLama =
                !$jadwalPertama->tanggal_mulai
                || !$jadwalPertama->tanggal_berakhir;

            $tanggalMulai = $jadwalLama
                ? null
                : \Carbon\CarbonImmutable::parse(
                    $jadwalPertama->tanggal_mulai
                        ->format('Y-m-d'),
                    'Asia/Jakarta'
                )->startOfDay();

            $tanggalBerakhir = $jadwalLama
                ? null
                : \Carbon\CarbonImmutable::parse(
                    $jadwalPertama->tanggal_berakhir
                        ->format('Y-m-d'),
                    'Asia/Jakarta'
                )->startOfDay();

            $durasiPeriode = $jadwalLama
                ? null
                : (int) $tanggalMulai->diffInDays(
                    $tanggalBerakhir
                ) + 1;

            $periodeSelesai =
                !$jadwalLama
                && $tanggalBerakhir->lessThan($hariIni);

            $jadwalBerdasarkanHari = $jadwalPeriode
                ->keyBy('hari_operasional');

            $barisJadwal = collect();

            if ($jadwalLama) {

                foreach ($jadwalPeriode as $jadwal) {

                    $barisJadwal->push([
                        'hari' => $jadwal->hari_operasional,
                        'tanggal' => null,
                        'jadwal' => $jadwal,
                    ]);
                }

            } else {

                for (
                    $tanggal = $tanggalMulai;
                    $tanggal->lessThanOrEqualTo(
                        $tanggalBerakhir
                    );
                    $tanggal = $tanggal->addDay()
                ) {

                    $hari = $hariOperasional[
                        $tanggal->dayOfWeekIso - 1
                    ];

                    $barisJadwal->push([

                        'hari' => $hari,

                        'tanggal' => $tanggal,

                        'jadwal' => $jadwalBerdasarkanHari
                            ->get($hari),
                    ]);
                }
            }

            $hariBuka = $barisJadwal
                ->filter(fn ($baris) =>
                    $baris['jadwal'] !== null
                )
                ->count();

            $hariTutup = $jadwalLama
                ? null
                : $barisJadwal->count() - $hariBuka;

            $totalKuotaPeriode = $barisJadwal
                ->sum(fn ($baris) =>
                    (int) ($baris['jadwal']
                        ?->total_kuota ?? 0)
                );
        @endphp

        <section class="weekly-panel">

            {{-- Informasi Periode --}}
            <div class="period-header">

                <div class="d-flex
                            justify-content-between
                            align-items-center
                            flex-wrap gap-3">

                    <div>

                        <div class="period-label">

                            @if($jadwalLama)

                                JADWAL SEBELUMNYA

                            @else

                                PERIODE JADWAL

                            @endif

                        </div>

                        <h3 class="period-title">

                            @if($jadwalLama)

                                Jadwal Lama

                            @else

                                {{ $tanggalMulai
                                    ->format('d/m/Y') }}

                                –

                                {{ $tanggalBerakhir
                                    ->format('d/m/Y') }}

                            @endif

                        </h3>

                        <p class="period-description">

                            @if($jadwalLama)

                                Jadwal belum memiliki ketentuan
                                periode tanggal. Sesuaikan
                                melalui menu ubah jadwal.

                            @else

                                {{ $durasiPeriode }}
                                hari kalender · Tidak diperpanjang
                                secara otomatis.

                            @endif

                        </p>

                    </div>

                    <div>

                        @if($jadwalLama)

                            <span class="status-old">
                                <span class="status-dot"></span>
                                Perlu Penyesuaian
                            </span>

                        @elseif($periodeSelesai)

                            <span class="status-closed">
                                <span class="status-dot"></span>
                                Periode Selesai
                            </span>

                        @elseif(
                            $tanggalMulai->greaterThan($hariIni)
                        )

                            <span class="status-open">
                                <span class="status-dot"></span>
                                Akan Datang
                            </span>

                        @else

                            <span class="status-open">
                                <span class="status-dot"></span>
                                Periode Berjalan
                            </span>

                        @endif

                    </div>

                </div>

            </div>

            {{-- Ringkasan Kapasitas Periode --}}
            <div class="period-summary">

                <div class="period-summary-item">

                    <div class="period-summary-label">

                        {{ $jadwalLama
                            ? 'Jumlah Jadwal'
                            : 'Hari Operasional' }}

                    </div>

                    <div class="period-summary-value">

                        {{ $hariBuka }}

                    </div>

                </div>

                <div class="period-summary-item">

                    <div class="period-summary-label">
                        Hari Tanpa Jadwal
                    </div>

                    <div class="period-summary-value">

                        {{ $hariTutup ?? '—' }}

                    </div>

                </div>

                <div class="period-summary-item">

                    <div class="period-summary-label">
                        Kuota Tiket
                    </div>

                    <div class="period-summary-value">

                        {{ number_format(
                            $totalKuotaPeriode,
                            0, ',', '.'
                        ) }}

                    </div>

                </div>

            </div>

            {{-- Tabel Jadwal --}}
            <div class="table-responsive">

                <table class="table schedule-table">

                    <thead>

                        <tr>

                            <th>Hari dan Tanggal</th>

                            <th>Status</th>

                            <th>Jam Operasional</th>

                            <th>Kuota Tiket</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($barisJadwal as $baris)

                            @php
                                $hari = $baris['hari'];

                                $tanggal = $baris['tanggal'];

                                $jadwal = $baris['jadwal'];

                                $tanggalSelesai = false;

                                if ($tanggal && $jadwal) {

                                    $waktuTutup = $tanggal
                                        ->setTimeFromTimeString(
                                            $jadwal->jam_tutup
                                        );

                                    $tanggalSelesai =
                                        $waktuTutup
                                            ->lessThanOrEqualTo(
                                                now('Asia/Jakarta')
                                            );
                                }

                                $parameterJadwal = $jadwal
                                    ? [
                                        'idTiketDestinasi' =>
                                            $tiketDestinasi->id,

                                        'idJadwal' =>
                                            $jadwal->id_jadwal,
                                    ]
                                    : [];
                            @endphp

                            <tr>

                                {{-- Hari dan Tanggal --}}
                                <td>

                                    <div class="day-cell">

                                        <div class="day-icon
                                            {{ !$jadwal
                                                || $tanggalSelesai
                                                ? 'closed'
                                                : '' }}">

                                            <i class="bi
                                                {{ $jadwal
                                                    ? 'bi-calendar-check'
                                                    : 'bi-calendar-x' }}">
                                            </i>

                                        </div>

                                        <div>

                                            <div class="day-name">

                                                {{ $hari }}

                                            </div>

                                            <div class="day-subtitle">

                                                {{ $tanggal
                                                    ? $tanggal
                                                        ->format('d/m/Y')
                                                    : 'Belum ditentukan' }}

                                            </div>

                                        </div>

                                    </div>

                                </td>

                                {{-- Status Jadwal --}}
                                <td>

                                    @if(!$jadwal)

                                        <span class="status-closed">

                                            <span class="status-dot">
                                            </span>

                                            Belum Terjadwal

                                        </span>

                                    @elseif($jadwalLama)

                                        <span class="status-old">

                                            <span class="status-dot">
                                            </span>

                                            Jadwal Lama

                                        </span>

                                    @elseif($tanggalSelesai)

                                        <span class="status-closed">

                                            <span class="status-dot">
                                            </span>

                                            Selesai

                                        </span>

                                    @else

                                        <span class="status-open">

                                            <span class="status-dot">
                                            </span>

                                            Terjadwal

                                        </span>

                                    @endif

                                </td>

                                {{-- Jam Operasional --}}
                                <td>

                                    @if($jadwal)

                                        <div class="time-value">

                                            <i class="bi bi-clock me-1">
                                            </i>

                                            {{ substr(
                                                $jadwal->jam_buka,
                                                0, 5
                                            ) }}

                                            –

                                            {{ substr(
                                                $jadwal->jam_tutup,
                                                0, 5
                                            ) }}

                                        </div>

                                        <div class="quota-unit mt-1">
                                            WIB
                                        </div>

                                    @else

                                        <span class="text-secondary">
                                            —
                                        </span>

                                    @endif

                                </td>

                                {{-- Kuota Tiket --}}
                                <td>

                                    @if($jadwal)

                                        <span class="quota-value">

                                            {{ number_format(
                                                $jadwal->total_kuota,
                                                0, ',', '.'
                                            ) }}

                                        </span>

                                        <span class="quota-unit">
                                            tiket
                                        </span>

                                    @else

                                        <span class="text-secondary">
                                            —
                                        </span>

                                    @endif

                                </td>

{{-- Aksi CRUD --}}
                                <td>

                                    @if($jadwal)

                                        <div class="action-group">

                                            {{-- Detail --}}
                                            <a
                                                href="{{ route(
                                                    'pengelola.jadwal-tiket.detail',
                                                    $parameterJadwal
                                                ) }}"
                                                class="action-btn action-view"
                                                title="Lihat Jadwal"
                                                aria-label="Lihat jadwal {{ $hari }}"
                                            >

                                                <i class="bi bi-eye">
                                                </i>

                                            </a>

                                            {{-- Ubah --}}
                                            <a
                                                href="{{ route(
                                                    'pengelola.jadwal-tiket.ubah',
                                                    $parameterJadwal
                                                ) }}"
                                                class="action-btn action-edit"
                                                title="Ubah Jadwal"
                                                aria-label="Ubah jadwal {{ $hari }}"
                                            >

                                                <i class="bi bi-pencil-square">
                                                </i>

                                            </a>

                                            {{-- Hapus --}}
                                            <a
                                                href="{{ route(
                                                    'pengelola.jadwal-tiket.konfirmasi-hapus',
                                                    $parameterJadwal
                                                ) }}"
                                                class="action-btn action-delete"
                                                title="Hapus Jadwal"
                                                aria-label="Hapus jadwal {{ $hari }}"
                                            >

                                                <i class="bi bi-trash3">
                                                </i>

                                            </a>

                                        </div>

                                    @elseif(
                                        $tanggal
                                        && !$tanggal->lessThan($hariIni)
                                    )

                                        <a
                                            href="{{ route(
                                                'pengelola.jadwal-tiket.tambah',
                                                $parameterDestinasi
                                            ) }}"
                                            class="action-btn action-view"
                                            title="Tambah Jadwal"
                                            aria-label="Tambah jadwal"
                                        >

                                            <i class="bi bi-plus-lg">
                                            </i>

                                        </a>

                                    @else

                                        <span class="text-secondary">
                                            —
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Total Kapasitas Periode --}}
            <div class="panel-heading">

                <div>

                    <div class="section-description">

                        {{ $jadwalLama
                            ? 'Akumulasi Kuota Jadwal Lama'
                            : 'Total Kapasitas Periode' }}

                    </div>

                    <div class="stat-number mt-1">

                        {{ number_format(
                            $totalKuotaPeriode,
                            0, ',', '.'
                        ) }}

                        <span class="fs-6 fw-normal">
                            tiket
                        </span>

                    </div>

                    <div class="stat-description">
                        Kapasitas awal, bukan sisa kuota aktual.
                    </div>

                </div>

            </div>

        </section>

    @endforeach

    {{-- Informasi Pengelolaan --}}
    <div class="info-panel">

        <i class="bi bi-info-circle info-icon"></i>

        <div>

            <div class="info-title">
                Ketentuan Jadwal Operasional
            </div>

            <p class="info-text">

                Setiap periode jadwal berlaku maksimal
                7 hari kalender berdasarkan tanggal mulai
                dan tanggal berakhir yang ditentukan pengelola.

                Hari yang belum memiliki jadwal pada periode
                tersebut tidak dapat dipilih untuk pemesanan
                berdasarkan pengaturan periode itu.

                Jadwal tidak diperpanjang secara otomatis.

                Pengelola dapat menambahkan periode berikutnya
                tanpa membuat duplikasi tanggal kunjungan.

                Kuota tiket merupakan kapasitas
                awal tiket, bukan sisa kuota pemesanan aktual.

                Perubahan dan penghapusan jadwal akan
                diperiksa berdasarkan keterkaitan dengan
                pemesanan wisatawan.

            </p>

        </div>

    </div>

    {{-- Navigasi Penyelesaian Pengaturan Jadwal --}}
    <section
        class="mt-4 p-4"
        style="
            background: #ffffff;
            border: 1px solid #E4EAE5;
            border-radius: 16px;
        "
    >

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            <div>

                <h3
                    style="
                        color: #103F32;
                        font-size: 17px;
                        font-weight: 700;
                    "
                >

                    Pengaturan Jadwal Operasional

                </h3>

                <p
                    class="mb-0"
                    style="
                        color: #78857E;
                        font-size: 12px;
                        line-height: 1.8;
                    "
                >

                    Setelah selesai mengatur periode jadwal,
                    kembali ke detail tiket destinasi
                    untuk memeriksa kelengkapan data.

                </p>

            </div>

        </div>

        <hr style="border-color: #E4EAE5;">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3">

            {{-- Kembali ke Daftar Destinasi --}}
            <a
                href="{{ route(
                    'pengelola.jadwal-tiket.index'
                ) }}"
                class="btn"
                style="
                    border: 1px solid #DCE5DE;
                    border-radius: 10px;
                    color: #526D5D;
                    font-size: 13px;
                    font-weight: 600;
                    padding: 12px 18px;
                "
            >

                <i class="bi bi-arrow-left me-2"></i>

                Daftar Destinasi

            </a>

            {{-- Kembali ke Detail Tiket UC-03 --}}
            <a
                href="{{ route(
                    'pengelola.tiket-destinasi.detail',
                    $tiketDestinasi->id
                ) }}"
                class="btn-add"
            >

                <i class="bi bi-check-circle"></i>

                Selesai &amp; Kembali ke Detail Tiket

                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </section>

</div>

@endsection