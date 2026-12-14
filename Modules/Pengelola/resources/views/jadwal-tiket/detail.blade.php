
@extends('layouts.pengelola')

@section('page-title', 'Detail Jadwal Tiket')

@section('manager-content')

@php
    $kuotaDewasa = (int) $detailJadwal->kuota_dewasa;
    $kuotaAnak = (int) $detailJadwal->kuota_anak;

    $totalKuota = $kuotaDewasa + $kuotaAnak;

    $persentaseDewasa = $totalKuota > 0
        ? ($kuotaDewasa / $totalKuota) * 100
        : 0;

    $persentaseAnak = $totalKuota > 0
        ? ($kuotaAnak / $totalKuota) * 100
        : 0;
@endphp

<style>
    .uc04-detail {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --border: #E4EAE5;
        --muted: #78857E;
        color: #203D32;
    }

    .uc04-detail .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--green);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .uc04-detail .detail-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(
            125deg,
            #103F32,
            #176B53
        );
        color: white;
        padding: 36px;
        border-radius: 22px;
        margin-bottom: 28px;
        box-shadow: 0 12px 28px rgba(16,63,50,.12);
    }

    .uc04-detail .detail-hero::after {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(197,164,103,.25);
        border-radius: 50%;
        right: -70px;
        top: -100px;
        pointer-events: none;
    }

    .uc04-detail .eyebrow {
        color: #E5D1A5;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 12px;
    }

    .uc04-detail .hero-title {
        color: white;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-detail .hero-description {
        color: #D4E5DB;
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    .uc04-detail .hero-destination {
        display: flex;
        align-items: center;
        gap: 18px;
        border-top: 1px solid rgba(255,255,255,.18);
        padding-top: 24px;
        margin-top: 24px;
    }

    .uc04-detail .destination-photo {
        width: 78px;
        height: 78px;
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(197,164,103,.4);
    }

    .uc04-detail .destination-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: relative;
    }

    .uc04-detail .photo-placeholder {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        color: #E5D1A5;
        font-size: 28px;
    }

    .uc04-detail .destination-name {
        font-size: 19px;
        font-weight: 700;
        color: white;
        margin-bottom: 6px;
    }

    .uc04-detail .destination-location {
        font-size: 12px;
        color: #D4E5DB;
    }

    .uc04-detail .destination-status {
        display: inline-block;
        border: 1px solid rgba(229,209,165,.45);
        color: #E5D1A5;
        font-size: 11px;
        padding: 5px 10px;
        border-radius: 30px;
        margin-top: 9px;
    }

    .uc04-detail .detail-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 28px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
    }

    .uc04-detail .section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .uc04-detail .section-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #EAF3ED;
        color: var(--green);
        font-size: 21px;
    }

    .uc04-detail .section-title {
        color: var(--emerald);
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .uc04-detail .section-description {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .uc04-detail .day-highlight {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding: 22px;
        border-radius: 14px;
        background: #F4F8F5;
        border: 1px solid #E2EBE4;
        margin-bottom: 24px;
    }

    .uc04-detail .value-label {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 7px;
    }

    .uc04-detail .day-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--emerald);
    }

    .uc04-detail .operational-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #E6F5EC;
        color: #176B53;
        border-radius: 30px;
        padding: 8px 13px;
        font-size: 11px;
        font-weight: 600;
    }

    .uc04-detail .status-dot {
        width: 7px;
        height: 7px;
        background: currentColor;
        border-radius: 50%;
    }

    .uc04-detail .time-card {
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 20px;
        height: 100%;
        background: #FCFDFC;
    }

    .uc04-detail .time-icon {
        font-size: 23px;
        color: #A88746;
        margin-bottom: 15px;
    }

    .uc04-detail .time-value {
        font-size: 30px;
        color: var(--emerald);
        font-weight: 700;
    }

    .uc04-detail .time-unit {
        font-size: 12px;
        color: var(--muted);
        margin-top: 4px;
    }

    .uc04-detail .quota-card {
        border: 1px solid var(--border);
        border-radius: 14px;
        background: #F8FAF8;
        padding: 22px;
        height: 100%;
    }

    .uc04-detail .quota-icon {
        width: 42px;
        height: 42px;
        background: #EAF3ED;
        color: var(--green);
        border-radius: 11px;
        display: grid;
        place-items: center;
        font-size: 20px;
        margin-bottom: 17px;
    }

    .uc04-detail .quota-icon.gold {
        background: #F8F1E2;
        color: #A88746;
    }

    .uc04-detail .quota-value {
        font-size: 30px;
        font-weight: 700;
        color: var(--emerald);
        overflow-wrap: anywhere;
    }

    .uc04-detail .quota-unit {
        font-size: 11px;
        color: var(--muted);
        margin-top: 6px;
    }

    .uc04-detail .capacity-total {
        background: #EAF3ED;
        padding: 23px;
        border-radius: 15px;
        margin-top: 22px;
    }

    .uc04-detail .total-label {
        font-size: 12px;
        color: #526D5D;
    }

    .uc04-detail .total-value {
        font-size: 32px;
        font-weight: 700;
        color: var(--emerald);
        margin: 7px 0 15px;
        overflow-wrap: anywhere;
    }

    .uc04-detail .capacity-progress {
        height: 9px;
        background: #DDE7DF;
        border-radius: 20px;
        overflow: hidden;
        display: flex;
    }

    .uc04-detail .progress-adult {
        background: var(--green);
        height: 100%;
    }

    .uc04-detail .progress-child {
        background: var(--gold);
        height: 100%;
    }

    .uc04-detail .progress-legend {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 13px;
        font-size: 11px;
        color: #526D5D;
    }

    .uc04-detail .legend-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 5px;
    }

    .uc04-detail .information-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 15px 0;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .uc04-detail .information-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .uc04-detail .information-label {
        color: var(--muted);
    }

    .uc04-detail .information-value {
        font-weight: 600;
        color: var(--emerald);
        text-align: right;
        overflow-wrap: anywhere;
    }

    .uc04-detail .notice {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: #F9F7EF;
        border: 1px solid #EEE5CD;
        border-left: 3px solid var(--gold);
        border-radius: 12px;
        padding: 20px;
        margin-top: 24px;
    }

    .uc04-detail .notice i {
        color: #A88746;
        font-size: 22px;
    }

    .uc04-detail .notice-title {
        color: #79663F;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .uc04-detail .notice-text {
        color: #79663F;
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    .uc04-detail .action-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .uc04-detail .btn-edit,
    .uc04-detail .btn-delete,
    .uc04-detail .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 19px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background .2s;
    }

    .uc04-detail .btn-edit {
        background: var(--green);
        color: white;
        border: 1px solid var(--green);
    }

    .uc04-detail .btn-edit:hover {
        background: var(--emerald);
        color: white;
    }

    .uc04-detail .btn-delete {
        background: #FFF5F5;
        color: #B94040;
        border: 1px solid #F0CECE;
    }

    .uc04-detail .btn-delete:hover {
        background: #B94040;
        border-color: #B94040;
        color: white;
    }

    .uc04-detail .btn-back {
        background: white;
        color: #526D5D;
        border: 1px solid #DCE5DE;
    }

    .uc04-detail .btn-back:hover {
        background: #F0F5F1;
        color: var(--emerald);
    }

    @media (max-width: 576px) {
        .uc04-detail .detail-hero {
            padding: 24px;
            border-radius: 16px;
        }

        .uc04-detail .detail-panel {
            padding: 20px;
        }

        .uc04-detail .time-card,
        .uc04-detail .quota-card {
            padding: 16px;
        }

        .uc04-detail .time-value,
        .uc04-detail .quota-value {
            font-size: 25px;
        }

        .uc04-detail .action-panel {
            padding: 18px;
        }

        .uc04-detail .action-panel a {
            width: 100%;
        }
    }
</style>

<div class="uc04-detail">

    {{-- Navigasi Kembali --}}
    <a
        href="{{ route(
            'pengelola.jadwal-tiket.jadwal',
            ['idTiketDestinasi' => $tiketDestinasi->id]
        ) }}"
        class="back-link"
    >
        <i class="bi bi-arrow-left"></i>
        Kembali ke Jadwal Operasional
    </a>

    {{-- Hero Section --}}
    <section class="detail-hero">

        <div class="eyebrow">
            INFORMASI JADWAL
        </div>

        <h1 class="hero-title">
            Detail Jadwal Tiket
        </h1>

        <p class="hero-description">
            Lihat informasi hari operasional,
            jam kunjungan, dan kapasitas tiket
            destinasi wisata Anda.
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

            <ul class="mb-0 ps-4">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <div class="row g-4">

        {{-- Informasi Operasional --}}
        <div class="col-12 col-xl-6">

            <section class="detail-panel">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="bi bi-calendar-week"></i>
                    </div>

                    <div>

                        <h2 class="section-title">
                            Informasi Operasional
                        </h2>

                        <p class="section-description">
                            Hari dan jam kunjungan destinasi.
                        </p>

                    </div>

                </div>

                <div class="day-highlight">

                    <div>

                        <div class="value-label">
                            Hari Operasional
                        </div>

                        <div class="day-value">
                            {{ $detailJadwal->hari_operasional }}
                        </div>

                    </div>

                    <span class="operational-status">

                        <span class="status-dot"></span>

                        Terjadwal

                    </span>

                </div>

                <div class="row g-3">

                    <div class="col-6">

                        <div class="time-card">

                            <div class="time-icon">
                                <i class="bi bi-sunrise"></i>
                            </div>

                            <div class="value-label">
                                Jam Buka
                            </div>

                            <div class="time-value">

                                {{ substr(
                                    $detailJadwal->jam_buka,
                                    0, 5
                                ) }}

                            </div>

                            <div class="time-unit">
                                WIB
                            </div>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="time-card">

                            <div class="time-icon">
                                <i class="bi bi-sunset"></i>
                            </div>

                            <div class="value-label">
                                Jam Tutup
                            </div>

                            <div class="time-value">

                                {{ substr(
                                    $detailJadwal->jam_tutup,
                                    0, 5
                                ) }}

                            </div>

                            <div class="time-unit">
                                WIB
                            </div>

                        </div>

                    </div>

                </div>

            </section>

        </div>

        {{-- Informasi Kapasitas --}}
        <div class="col-12 col-xl-6">

            <section class="detail-panel">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>

                    <div>

                        <h2 class="section-title">
                            Kapasitas Tiket Harian
                        </h2>

                        <p class="section-description">
                            Pembagian kapasitas pengunjung.
                        </p>

                    </div>

                </div>

                <div class="row g-3">

                    <div class="col-6">

                        <div class="quota-card">

                            <div class="quota-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="value-label">
                                Kuota Dewasa
                            </div>

                            <div class="quota-value">

                                {{ number_format(
                                    $kuotaDewasa,
                                    0, ',', '.'
                                ) }}

                            </div>

                            <div class="quota-unit">
                                Tiket per hari
                            </div>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="quota-card">

                            <div class="quota-icon gold">
                                <i class="bi bi-person-heart"></i>
                            </div>

                            <div class="value-label">
                                Kuota Anak
                            </div>

                            <div class="quota-value">

                                {{ number_format(
                                    $kuotaAnak,
                                    0, ',', '.'
                                ) }}

                            </div>

                            <div class="quota-unit">
                                Tiket per hari
                            </div>

                        </div>

                    </div>

                </div>

                <div class="capacity-total">

                    <div class="total-label">
                        Total Kapasitas Harian
                    </div>

                    <div class="total-value">

                        {{ number_format(
                            $totalKuota,
                            0, ',', '.'
                        ) }}

                        <span class="fs-6 fw-normal">
                            tiket
                        </span>

                    </div>

                    <div
                        class="capacity-progress"
                        role="img"
                        aria-label="Komposisi kapasitas tiket dewasa dan anak"
                    >

                        <div
                            class="progress-adult"
                            style="width: {{ $persentaseDewasa }}%"
                        ></div>

                        <div
                            class="progress-child"
                            style="width: {{ $persentaseAnak }}%"
                        ></div>

                    </div>

                    <div class="progress-legend">

                        <span>

                            <span
                                class="legend-dot"
                                style="background:#176B53;"
                            ></span>

                            Dewasa

                            ({{ number_format(
                                $persentaseDewasa,
                                0, ',', '.'
                            ) }}%)

                        </span>

                        <span>

                            <span
                                class="legend-dot"
                                style="background:#C5A467;"
                            ></span>

                            Anak

                            ({{ number_format(
                                $persentaseAnak,
                                0, ',', '.'
                            ) }}%)

                        </span>

                    </div>

                </div>

            </section>

        </div>

        {{-- Informasi Pencatatan --}}
        <div class="col-12">

            <section class="detail-panel">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div>

                        <h2 class="section-title">
                            Informasi Pencatatan
                        </h2>

                        <p class="section-description">
                            Informasi waktu penyimpanan jadwal.
                        </p>

                    </div>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Jadwal Dibuat
                    </span>

                    <span class="information-value">

                        {{ $detailJadwal->created_at
                            ? $detailJadwal->created_at
                                ->copy()
                                ->timezone('Asia/Jakarta')
                                ->translatedFormat('d F Y, H:i')
                                . ' WIB'
                            : '—' }}

                    </span>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Terakhir Diperbarui
                    </span>

                    <span class="information-value">

                        {{ $detailJadwal->updated_at
                            ? $detailJadwal->updated_at
                                ->copy()
                                ->timezone('Asia/Jakarta')
                                ->translatedFormat('d F Y, H:i')
                                . ' WIB'
                            : '—' }}

                    </span>

                </div>

            </section>

        </div>

    </div>

    {{-- Informasi Jadwal --}}
    <div class="notice">

        <i class="bi bi-info-circle"></i>

        <div>

            <div class="notice-title">
                Informasi Kapasitas Tiket
            </div>

            <p class="notice-text">

                Kuota yang ditampilkan merupakan kapasitas
                pada pengaturan jadwal operasional mingguan,
                bukan sisa tiket yang tersedia untuk pemesanan.

                Perubahan dan penghapusan jadwal akan melalui
                pemeriksaan keterkaitan pemesanan wisatawan.

            </p>

        </div>

    </div>

    {{-- Tombol Aksi --}}
    <div class="action-panel">

        <a
            href="{{ route(
                'pengelola.jadwal-tiket.jadwal',
                [
                    'idTiketDestinasi' =>
                        $tiketDestinasi->id
                ]
            ) }}"
            class="btn-back"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <div class="d-flex flex-wrap gap-2">

            {{-- Hapus Jadwal --}}
            <a
                href="{{ route(
                    'pengelola.jadwal-tiket.konfirmasi-hapus',
                    [
                        'idTiketDestinasi' =>
                            $tiketDestinasi->id,

                        'idJadwal' =>
                            $detailJadwal->id_jadwal
                    ]
                ) }}"
                class="btn-delete"
            >
                <i class="bi bi-trash3"></i>
                Hapus Jadwal
            </a>

            {{-- Ubah Jadwal --}}
            <a
                href="{{ route(
                    'pengelola.jadwal-tiket.ubah',
                    [
                        'idTiketDestinasi' =>
                            $tiketDestinasi->id,

                        'idJadwal' =>
                            $detailJadwal->id_jadwal
                    ]
                ) }}"
                class="btn-edit"
            >
                <i class="bi bi-pencil-square"></i>
                Ubah Jadwal
            </a>

        </div>

    </div>

</div>

@endsection
