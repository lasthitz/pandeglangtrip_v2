@extends('layouts.pengelola')

@section('title', 'Detail Ulasan Wisata')
@section('page-title', 'Detail Ulasan Wisata')

@section('manager-content')

@php
    $namaWisatawan =
        $detailUlasan->pemesanan?->user?->name
        ?? 'Wisatawan';

    $daftarFoto = $mediaUlasan
        ->where('jenis_media', 'foto');

    $daftarVideo = $mediaUlasan
        ->where('jenis_media', 'video');

    $statusSentimen = match ($detailUlasan->sentimen) {
        'positif' => 'Positif',
        'netral' => 'Netral',
        'negatif' => 'Negatif',
        default => 'Belum Dianalisis',
    };

    $kelasSentimen = match ($detailUlasan->sentimen) {
        'positif' => 'success',
        'netral' => 'warning',
        'negatif' => 'danger',
        default => 'neutral',
    };

    $pesanAktif = $percakapan->filter(
        fn ($pesan) => !$pesan->trashed()
    );
@endphp

<style>
    .td-page {
        --td-green: #174C3C;
        --td-dark: #103F32;
        --td-gold: #C5A467;
        --td-muted: #78857E;
        --td-border: #E4EBE6;
        --td-light: #F5F8F5;
        color: #243D32;
    }

    .td-page a {
        text-decoration: none;
    }

    .td-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        color: var(--td-muted);
        font-size: 13px;
        margin-bottom: 24px;
    }

    .td-breadcrumb a {
        color: var(--td-muted);
    }

    .td-breadcrumb .current {
        color: var(--td-green);
        font-weight: 600;
    }

    .td-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .td-eyebrow {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .td-header h1 {
        color: var(--td-dark);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .td-header p {
        color: var(--td-muted);
        font-size: 14px;
        margin: 0;
        line-height: 1.7;
    }

    .td-card {
        background: #FFFFFF;
        border: 1px solid var(--td-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(23, 76, 60, .035);
        overflow: hidden;
    }

    .td-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid var(--td-border);
    }

    .td-card-body {
        padding: 24px;
    }

    .td-section-title {
        font-size: 17px;
        color: var(--td-dark);
        font-weight: 700;
        margin-bottom: 5px;
    }

    .td-section-caption {
        color: var(--td-muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .td-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid transparent;
        transition: .2s ease;
    }

    .td-btn-primary {
        background: var(--td-green);
        color: #FFFFFF;
    }

    .td-btn-primary:hover {
        background: var(--td-dark);
        color: #FFFFFF;
    }

    .td-btn-outline {
        background: #FFFFFF;
        color: var(--td-green);
        border-color: #CCDAD1;
    }

    .td-btn-outline:hover {
        background: var(--td-light);
        color: var(--td-dark);
    }

    .td-avatar {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #E8F2EC;
        color: var(--td-green);
        border-radius: 50%;
        font-size: 18px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .td-user {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .td-user-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--td-dark);
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .td-date {
        color: var(--td-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .td-stars {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: var(--td-gold);
        font-size: 17px;
    }

    .td-rating-panel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        background: #F6F8F5;
        border: 1px solid var(--td-border);
        border-radius: 10px;
        padding: 17px;
        margin: 22px 0;
    }

    .td-rating-number {
        color: var(--td-green);
        font-size: 23px;
        font-weight: 700;
    }

    .td-label {
        font-size: 12px;
        font-weight: 600;
        color: #526C5C;
        margin-bottom: 9px;
    }

    .td-review-text {
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        color: #43584B;
    }

    .td-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .td-badge-success {
        background: #E6F3EB;
        color: #347955;
    }

    .td-badge-warning {
        background: #F8F1E2;
        color: #A88746;
    }

    .td-badge-danger {
        background: #FCEEEE;
        color: #AD5555;
    }

    .td-badge-neutral {
        background: #EEF1EF;
        color: #758078;
    }

    .td-media-grid {
        display: grid;
        grid-template-columns: repeat(
            auto-fill,
            minmax(130px, 1fr)
        );
        gap: 12px;
    }

    .td-photo {
        display: block;
        border-radius: 10px;
        border: 1px solid var(--td-border);
        overflow: hidden;
        background: var(--td-light);
    }

    .td-photo img {
        width: 100%;
        height: 145px;
        display: block;
        object-fit: cover;
        transition: .2s ease;
    }

    .td-photo:hover img {
        opacity: .85;
    }

    .td-video {
        width: 100%;
        max-height: 360px;
        border-radius: 10px;
        background: #172C23;
        display: block;
    }

    .td-information {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .td-information:first-child {
        padding-top: 0;
    }

    .td-information:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .td-information-label {
        color: var(--td-muted);
    }

    .td-information-value {
        font-weight: 600;
        color: var(--td-dark);
        text-align: right;
        overflow-wrap: anywhere;
    }

    .td-info {
        padding: 13px 15px;
        background: var(--td-light);
        border-left: 3px solid var(--td-gold);
        border-radius: 8px;
        color: #68786E;
        font-size: 12px;
        line-height: 1.8;
    }

    .td-conversation {
        display: flex;
        flex-direction: column;
        gap: 23px;
    }

    .td-message {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .td-message.manager {
        flex-direction: row-reverse;
    }

    .td-message-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #E8F2EC;
        color: var(--td-green);
    }

    .td-message.manager .td-message-avatar {
        color: #FFFFFF;
        background: var(--td-green);
    }

    .td-message-content {
        max-width: 85%;
        min-width: 0;
    }

    .td-message-meta {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
        font-size: 11px;
        margin-bottom: 6px;
        color: var(--td-muted);
    }

    .td-message.manager .td-message-meta {
        justify-content: flex-end;
    }

    .td-message-name {
        color: var(--td-dark);
        font-size: 12px;
        font-weight: 700;
    }

    .td-bubble {
        padding: 15px 17px;
        border-radius: 3px 13px 13px 13px;
        background: #F5F7F5;
        border: 1px solid #E5EBE6;
    }

    .td-message.manager .td-bubble {
        background: #EAF3ED;
        border-color: #DCE9E0;
        border-radius: 13px 3px 13px 13px;
    }

    .td-message-text {
        color: #304B3D;
        font-size: 13px;
        line-height: 1.8;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .td-deleted-message {
        color: #87918A;
        font-style: italic;
        font-size: 12px;
        padding: 5px 0;
    }

    .td-message-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 8px;
    }

    .td-message.manager .td-message-actions {
        justify-content: flex-end;
    }

    .td-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #527763;
        font-size: 11px;
        font-weight: 600;
        border: none;
        background: transparent;
        padding: 2px 0;
        cursor: pointer;
    }

    .td-action:hover {
        color: var(--td-dark);
    }

    .td-action-delete {
        color: #B85D5D;
    }

    .td-reply-context {
        border-left: 3px solid #A5B8AA;
        background: rgba(255,255,255,.65);
        padding: 9px 11px;
        border-radius: 4px;
        margin-bottom: 10px;
        font-size: 11px;
        color: #718075;
        overflow-wrap: anywhere;
    }

    .td-reply-context strong {
        color: var(--td-green);
        display: block;
        margin-bottom: 3px;
    }

    .td-empty {
        text-align: center;
        padding: 34px 12px;
    }

    .td-empty-icon {
        width: 62px;
        height: 62px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: #EFF5F0;
        color: #739382;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    .td-empty h5 {
        color: var(--td-green);
        font-size: 15px;
        font-weight: 600;
    }

    .td-empty p {
        font-size: 13px;
        color: var(--td-muted);
        line-height: 1.8;
    }

    .td-reply-form {
        border-top: 1px solid var(--td-border);
        padding: 22px 24px;
        background: #FCFDFC;
    }

    .td-textarea {
        width: 100%;
        min-height: 115px;
        resize: vertical;
        border: 1px solid #DCE5DE;
        border-radius: 9px;
        padding: 13px;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.8;
        outline: none;
        color: #304B3D;
    }

    .td-textarea:focus {
        border-color: #86AA94;
        box-shadow: 0 0 0 3px rgba(23,76,60,.06);
    }

    .td-character-count {
        color: var(--td-muted);
        font-size: 11px;
    }

    .td-history-notice {
        background: #F8F1E2;
        border: 1px solid #EDE0C5;
        border-radius: 10px;
        padding: 17px;
        color: #8B713F;
        font-size: 13px;
        line-height: 1.8;
    }

    @media (max-width: 767px) {
        .td-header h1 {
            font-size: 23px;
        }

        .td-card-header,
        .td-card-body,
        .td-reply-form {
            padding: 18px;
        }

        .td-message-content {
            max-width: 86%;
        }

        .td-header > .td-btn {
            width: 100%;
        }

        .td-photo img {
            height: 120px;
        }

        .td-message-avatar {
            width: 30px;
            height: 30px;
        }

        .td-bubble {
            padding: 12px;
        }
    }
</style>

<div class="td-page">

    {{-- BREADCRUMB --}}

    <nav class="td-breadcrumb" aria-label="breadcrumb">

        <a href="{{ route('pengelola.dashboard') }}">
            <i class="bi bi-house-door"></i>
            Dashboard
        </a>

        <i class="bi bi-chevron-right"
           style="font-size: 10px;"></i>

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.index'
        ) }}">
            Kelola Tanggapan Ulasan
        </a>

        <i class="bi bi-chevron-right"
           style="font-size: 10px;"></i>

        <span class="current">

            {{ $modeHistori
                ? 'Detail Histori'
                : 'Detail Ulasan' }}

        </span>

    </nav>

    {{-- HEADER HALAMAN --}}

    <div class="td-header">

        <div>

            <div class="td-eyebrow">
                ULASAN WISATAWAN
            </div>

            <h1>

                {{ $modeHistori
                    ? 'Detail Histori Ulasan'
                    : 'Detail Ulasan Wisata' }}

            </h1>

            <p>
                Lihat informasi ulasan dan riwayat
                percakapan dengan wisatawan.
            </p>

        </div>

        <a href="{{ $modeHistori
            ? route('pengelola.tanggapan-ulasan.histori')
            : route('pengelola.tanggapan-ulasan.index') }}"
           class="td-btn td-btn-outline">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    {{-- PESAN BERHASIL --}}

    @if(session('success'))

        <div class="alert alert-success mb-4">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

        </div>

    @endif

    {{-- PESAN KESALAHAN --}}

    @if($errors->any())

        <div class="alert alert-danger mb-4">

            <strong>Terjadi kesalahan.</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- PEMBERITAHUAN MODE HISTORI --}}

    @if($modeHistori)

        <div class="td-history-notice mb-4">

            <div class="d-flex align-items-start gap-3">

                <i class="bi bi-lock fs-5"></i>

                <div>

                    <strong>
                        Histori Ulasan — Hanya Baca
                    </strong>

                    <div>

                        Ulasan ini telah dihapus oleh
                        wisatawan pada

                        {{ $detailUlasan->deleted_at
                            ->timezone('Asia/Jakarta')
                            ->locale('id')
                            ->translatedFormat('d F Y, H:i') }}

                        WIB.

                        Riwayat percakapan tetap
                        dipertahankan, tetapi tidak dapat
                        ditambahkan, diubah, atau dihapus.

                    </div>

                </div>

            </div>

        </div>

    @endif

    <div class="row g-4 mb-4">

        {{-- DETAIL ULASAN --}}

        <div class="col-xl-8">

            <div class="td-card h-100">

                <div class="td-card-header">

                    <h2 class="td-section-title">
                        Ulasan Wisatawan
                    </h2>

                    <p class="td-section-caption">
                        Informasi ulasan yang diberikan
                        oleh wisatawan.
                    </p>

                </div>

                <div class="td-card-body">

                    {{-- IDENTITAS WISATAWAN --}}

                    <div class="d-flex
                                justify-content-between
                                align-items-start
                                flex-wrap gap-3">

                        <div class="td-user">

                            <div class="td-avatar">

                                {{ \Illuminate\Support\Str::upper(
                                    \Illuminate\Support\Str::substr(
                                        $namaWisatawan,
                                        0, 1
                                    )
                                ) }}

                            </div>

                            <div>

                                <div class="td-user-name">
                                    {{ $namaWisatawan }}
                                </div>

                                <div class="td-date">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $detailUlasan->created_at
                                        ->timezone('Asia/Jakarta')
                                        ->locale('id')
                                        ->translatedFormat(
                                            'd F Y, H:i'
                                        ) }}

                                    WIB

                                </div>

                            </div>

                        </div>

                        @if(
                            $detailUlasan->updated_at
                                ->gt($detailUlasan->created_at)
                        )

                            <span class="td-badge td-badge-neutral">

                                <i class="bi bi-pencil"></i>

                                Telah Diedit

                            </span>

                        @endif

                    </div>

                    {{-- RATING DAN SENTIMEN --}}

                    <div class="td-rating-panel">

                        <div>

                            <div class="td-label">
                                Rating Destinasi
                            </div>

                            <div class="d-flex
                                        align-items-center gap-3">

                                <span class="td-rating-number">

                                    {{ $detailUlasan->rating }}

                                    <small style="font-size: 12px;">
                                        / 5
                                    </small>

                                </span>

                                <div class="td-stars">

                                    @for($i = 1; $i <= 5; $i++)

                                        <i class="bi {{
                                            $i <= $detailUlasan->rating
                                                ? 'bi-star-fill'
                                                : 'bi-star'
                                        }}"></i>

                                    @endfor

                                </div>

                            </div>

                        </div>

                        <div>

                            <div class="td-label">
                                Sentimen Ulasan
                            </div>

                            <span class="td-badge
                                         td-badge-{{ $kelasSentimen }}">

                                {{ $statusSentimen }}

                            </span>

                        </div>

                    </div>

                    {{-- TEKS ULASAN --}}

                    <div class="mb-4">

                        <div class="td-label">
                            Isi Ulasan
                        </div>

                        <div class="td-review-text">{{ $detailUlasan->teks_ulasan }}</div>

                    </div>

                    {{-- FOTO ULASAN --}}

                    @if($daftarFoto->isNotEmpty())

                        <div class="mb-4">

                            <div class="td-label">

                                <i class="bi bi-image me-1"></i>

                                Foto Ulasan
                                ({{ $daftarFoto->count() }})

                            </div>

                            <div class="td-media-grid">

                                @foreach($daftarFoto as $foto)

                                    <a
                                        href="{{ route(
                                            'ulasan-wisata.media',
                                            $foto->id_media
                                        ) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="td-photo"
                                    >

                                        <img
                                            src="{{ route(
                                                'ulasan-wisata.media',
                                                $foto->id_media
                                            ) }}"
                                            alt="Foto ulasan wisatawan"
                                            loading="lazy"
                                        >

                                    </a>

                                @endforeach

                            </div>

                        </div>

                    @endif

                    {{-- VIDEO ULASAN --}}

                    @if($daftarVideo->isNotEmpty())

                        <div class="mb-3">

                            <div class="td-label">

                                <i class="bi bi-camera-video me-1"></i>

                                Video Ulasan
                                ({{ $daftarVideo->count() }})

                            </div>

                            @foreach($daftarVideo as $video)

                                <video
                                    class="td-video mb-2"
                                    controls
                                    preload="metadata"
                                >

                                    <source
                                        src="{{ route(
                                            'ulasan-wisata.media',
                                            $video->id_media
                                        ) }}"
                                        type="video/mp4"
                                    >

                                    Browser Anda tidak
                                    mendukung pemutaran video.

                                </video>

                            @endforeach

                        </div>

                    @endif

                    @if($mediaUlasan->isEmpty())

                        <div class="td-info">

                            <i class="bi bi-image me-1"></i>

                            Wisatawan tidak menyertakan
                            foto atau video pada ulasan ini.

                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- INFORMASI DESTINASI --}}

        <div class="col-xl-4">

            <div class="td-card mb-4">

                <div class="td-card-header">

                    <h2 class="td-section-title">
                        Informasi Destinasi
                    </h2>

                    <p class="td-section-caption">
                        Destinasi terkait ulasan wisatawan.
                    </p>

                </div>

                <div class="td-card-body">

                    <div class="d-flex
                                align-items-center gap-3 mb-4">

                        <div class="td-avatar"
                             style="border-radius: 10px;">

                            <i class="bi bi-geo-alt"></i>

                        </div>

                        <div>

                            <div class="td-user-name">

                                {{ $tiketDestinasi->name }}

                            </div>

                            <div class="td-date">

                                {{ $tiketDestinasi->location
                                    ?? 'Pandeglang, Banten' }}

                            </div>

                        </div>

                    </div>

                    <div class="td-information">

                        <span class="td-information-label">
                            ID Ulasan
                        </span>

                        <span class="td-information-value">
                            #{{ $detailUlasan->id_ulasan }}
                        </span>

                    </div>

                    <div class="td-information">

                        <span class="td-information-label">
                            ID Pemesanan
                        </span>

                        <span class="td-information-value">
                            #{{ $detailUlasan->id_pemesanan }}
                        </span>

                    </div>

                    <div class="td-information">

                        <span class="td-information-label">
                            Status Ulasan
                        </span>

                        @if($modeHistori)

                            <span class="td-badge
                                         td-badge-neutral">
                                Histori
                            </span>

                        @else

                            <span class="td-badge
                                         td-badge-success">
                                Aktif
                            </span>

                        @endif

                    </div>

                    <div class="td-information">

                        <span class="td-information-label">
                            Status Tanggapan
                        </span>

                        @if($adaTanggapanPengelola)

                            <span class="td-badge
                                         td-badge-success">

                                Sudah Ditanggapi

                            </span>

                        @else

                            <span class="td-badge
                                         td-badge-warning">

                                Belum Ditanggapi

                            </span>

                        @endif

                    </div>

                </div>

            </div>

            {{-- INFORMASI ANALISIS SENTIMEN --}}

            <div class="td-card">

                <div class="td-card-header">

                    <h2 class="td-section-title">
                        Analisis Sentimen
                    </h2>

                </div>

                <div class="td-card-body">

                    <span class="td-badge
                                 td-badge-{{ $kelasSentimen }} mb-3">

                        {{ $statusSentimen }}

                    </span>

                    <div class="td-info">

                        @if($detailUlasan->sentimen === null)

                            Hasil analisis sentimen
                            belum tersedia untuk ulasan ini.

                        @else

                            Hasil sentimen diperoleh dari
                            analisis teks ulasan utama
                            wisatawan.

                        @endif

                        Tanggapan dan balasan dalam
                        percakapan tidak dianalisis.

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- RIWAYAT PERCAKAPAN --}}

    <div class="td-card">

        <div class="td-card-header">

            <div class="d-flex
                        justify-content-between
                        align-items-center
                        flex-wrap gap-3">

                <div>

                    <h2 class="td-section-title">

                        <i class="bi bi-chat-dots me-2"></i>

                        Tanggapan dan Percakapan

                    </h2>

                    <p class="td-section-caption">

                        Riwayat komunikasi antara
                        pengelola dan wisatawan.

                    </p>

                </div>

                <span class="td-badge td-badge-neutral">

                    {{ $pesanAktif->count() }} pesan aktif

                </span>

            </div>

        </div>

        <div class="td-card-body">

            @if($percakapan->isEmpty())

                <div class="td-empty">

                    <div class="td-empty-icon">

                        <i class="bi bi-chat-square-text"></i>

                    </div>

                    <h5>Belum Ada Tanggapan</h5>

                    <p>

                        @if($modeHistori)

                            Tidak terdapat riwayat
                            percakapan pada ulasan ini.

                        @else

                            Berikan tanggapan terhadap
                            ulasan wisatawan untuk
                            memulai percakapan.

                        @endif

                    </p>

                    @if(!$modeHistori)

                        <a href="{{ route(
                            'pengelola.tanggapan-ulasan.tambah',
                            $detailUlasan->id_ulasan
                        ) }}"
                           class="td-btn td-btn-primary">

                            <i class="bi bi-chat-left-text"></i>

                            Berikan Tanggapan

                        </a>

                    @endif

                </div>

            @else

                <div class="td-conversation">

                    @foreach($percakapan as $pesan)

                        @php
                            $dariPengelola =
                                $pesan->id_pengelola !== null;

                            $milikSendiri =
                                $dariPengelola
                                && (int) $pesan->id_pengelola
                                    === (int) $pengelola->id_pengelola
                                && $pesan->id_wisatawan === null;

                            $namaPengirim = $dariPengelola
                                ? (
                                    $pesan->pengelola?->nama_lengkap
                                    ?? 'Pengelola'
                                )
                                : (
                                    $pesan->wisatawan?->name
                                    ?? 'Wisatawan'
                                );

                            $pesanInduk = $pesan->id_pesan_induk
                                ? $percakapan->firstWhere(
                                    'id_pesan',
                                    $pesan->id_pesan_induk
                                )
                                : null;
                        @endphp

                        <div class="td-message {{
                            $dariPengelola ? 'manager' : ''
                        }}">

                            <div class="td-message-avatar">

                                <i class="bi {{
                                    $dariPengelola
                                        ? 'bi-person-badge'
                                        : 'bi-person'
                                }}"></i>

                            </div>

                            <div class="td-message-content">

                                {{-- IDENTITAS PENGIRIM --}}

                                <div class="td-message-meta">

                                    <span class="td-message-name">

                                        {{ $namaPengirim }}

                                    </span>

                                    <span>·</span>

                                    <span>

                                        {{ $dariPengelola
                                            ? 'Pengelola'
                                            : 'Wisatawan' }}

                                    </span>

                                    @if($milikSendiri)

                                        <span>· Anda</span>

                                    @endif

                                </div>

                                {{-- ISI PESAN --}}

                                <div class="td-bubble">

                                    @if($pesan->trashed())

                                        <div class="td-deleted-message">

                                            <i class="bi bi-trash me-1"></i>

                                            Pesan telah dihapus.

                                        </div>

                                    @else

                                        {{-- KUTIPAN PESAN INDUK --}}

                                        @if($pesanInduk)

                                            <div class="td-reply-context">

                                                <strong>
                                                    Membalas pesan
                                                </strong>

                                                @if($pesanInduk->trashed())

                                                    Pesan telah dihapus.

                                                @else

                                                    {{ \Illuminate\Support\Str::limit(
                                                        $pesanInduk->teks_pesan,
                                                        100
                                                    ) }}

                                                @endif

                                            </div>

                                        @endif

                                        <div class="td-message-text">{{ $pesan->teks_pesan }}</div>

                                    @endif

                                    {{-- WAKTU PENGIRIMAN --}}

                                    <div class="td-date mt-2">

                                        {{ $pesan->created_at
                                            ->timezone('Asia/Jakarta')
                                            ->locale('id')
                                            ->translatedFormat(
                                                'd M Y, H:i'
                                            ) }}

                                        WIB

                                        @if(
                                            !$pesan->trashed()
                                            && $pesan->updated_at
                                                ->gt($pesan->created_at)
                                        )

                                            <span>
                                                · Telah diedit
                                            </span>

                                        @endif

                                    </div>

                                </div>

                                {{-- AKSI PENGELOLAAN PESAN --}}

                                @if(
                                    !$modeHistori
                                    && !$pesan->trashed()
                                )

                                    <div class="td-message-actions">

                                        @if(
                                            $adaTanggapanPengelola
                                            && !$dariPengelola
                                        )

                                            <button
                                                type="button"
                                                class="td-action"
                                                data-pesan-id="{{ $pesan->id_pesan }}"
                                                data-pengirim="{{ $namaPengirim }}"
                                                data-teks="{{ \Illuminate\Support\Str::limit(
                                                    $pesan->teks_pesan,
                                                    120
                                                ) }}"
                                                onclick="pilihPesanBalasan(this)"
                                            >

                                                <i class="bi bi-reply"></i>

                                                Balas

                                            </button>

                                        @endif

                                        @if($milikSendiri)

                                            <a href="{{ route(
                                                'pengelola.tanggapan-ulasan.ubah',
                                                $pesan->id_pesan
                                            ) }}"
                                               class="td-action">

                                                <i class="bi bi-pencil"></i>

                                                Ubah

                                            </a>

                                            <a href="{{ route(
                                                'pengelola.tanggapan-ulasan.konfirmasi-hapus',
                                                $pesan->id_pesan
                                            ) }}"
                                               class="td-action
                                                      td-action-delete">

                                                <i class="bi bi-trash"></i>

                                                Hapus

                                            </a>

                                        @endif

                                    </div>

                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

            {{-- TANGGAPAN PERTAMA SETELAH PENGHAPUSAN --}}

            @if(
                !$modeHistori
                && !$adaTanggapanPengelola
                && $percakapan->isNotEmpty()
            )

                <div class="mt-4">

                    <div class="td-info mb-3">

                        Tidak terdapat tanggapan aktif
                        dari pengelola saat ini.

                    </div>

                    <a href="{{ route(
                        'pengelola.tanggapan-ulasan.tambah',
                        $detailUlasan->id_ulasan
                    ) }}"
                       class="td-btn td-btn-primary">

                        <i class="bi bi-chat-left-text"></i>

                        Berikan Tanggapan

                    </a>

                </div>

            @endif

        </div>

        {{-- FORMULIR BALASAN LANJUTAN --}}

        @if(!$modeHistori && $adaTanggapanPengelola)

            <div class="td-reply-form"
                 id="bagianFormBalasan"
                 hidden>

                <form
                    method="POST"
                    action="{{ route(
                        'pengelola.tanggapan-ulasan.balasan',
                        $detailUlasan->id_ulasan
                    ) }}"
                    id="formBalasan"
                >

                    @csrf

                    <input
                        type="hidden"
                        name="id_pesan_induk"
                        id="idPesanInduk"
                        value="{{ old('id_pesan_induk') }}"
                    >

                    {{-- PRATINJAU PESAN YANG DIBALAS --}}

                    <div class="td-reply-context mb-3">

                        <div class="d-flex
                                    justify-content-between
                                    align-items-start gap-3">

                            <div>

                                <strong id="namaPengirimBalasan">
                                    Membalas pesan wisatawan
                                </strong>

                                <span id="pratinjauPesanBalasan"></span>

                            </div>

                            <button
                                type="button"
                                class="td-action"
                                onclick="batalkanBalasan()"
                                aria-label="Batalkan balasan"
                            >

                                <i class="bi bi-x-lg"></i>

                            </button>

                        </div>

                    </div>

                    <label for="teksBalasan"
                           class="td-label">

                        Tulis Balasan

                    </label>

                    <textarea
                        name="teks_pesan"
                        id="teksBalasan"
                        class="td-textarea"
                        maxlength="1000"
                        placeholder="Tuliskan balasan Anda kepada wisatawan..."
                        required
                    >{{ old('teks_pesan') }}</textarea>

                    @error('teks_pesan')

                        <div class="text-danger small mt-1">

                            {{ $message }}

                        </div>

                    @enderror

                    @error('id_pesan_induk')

                        <div class="text-danger small mt-1">

                            {{ $message }}

                        </div>

                    @enderror

                    <div class="d-flex
                                justify-content-between
                                align-items-center
                                flex-wrap gap-3 mt-3">

                        <span class="td-character-count">

                            <span id="jumlahKarakter">0</span>

                            / 1000 karakter

                        </span>

                        <div class="d-flex
                                    flex-wrap gap-2">

                            <button
                                type="button"
                                class="td-btn td-btn-outline"
                                onclick="batalkanBalasan()"
                            >

                                Batal

                            </button>

                            <button
                                type="submit"
                                class="td-btn td-btn-primary"
                                id="tombolKirimBalasan"
                            >

                                <i class="bi bi-send"></i>

                                Kirim Balasan

                            </button>

                        </div>

                    </div>

                </form>

            </div>

            <div class="td-info m-4"
                 id="petunjukBalasan">

                <i class="bi bi-info-circle me-1"></i>

                Pilih tindakan Balas pada pesan wisatawan
                untuk melanjutkan percakapan.

            </div>

        @endif

    </div>

</div>

<script>
    function perbaruiJumlahKarakter() {

        const textarea =
            document.getElementById('teksBalasan');

        const jumlahKarakter =
            document.getElementById('jumlahKarakter');

        const tombolKirim =
            document.getElementById('tombolKirimBalasan');

        if (!textarea || !jumlahKarakter || !tombolKirim) {
            return;
        }

        jumlahKarakter.textContent =
            Array.from(textarea.value).length;

        tombolKirim.disabled =
            textarea.value.trim().length === 0;
    }

    function pilihPesanBalasan(tombol) {

        const bagian =
            document.getElementById('bagianFormBalasan');

        const petunjuk =
            document.getElementById('petunjukBalasan');

        const idPesan =
            document.getElementById('idPesanInduk');

        const namaPengirim =
            document.getElementById('namaPengirimBalasan');

        const pratinjau =
            document.getElementById('pratinjauPesanBalasan');

        const textarea =
            document.getElementById('teksBalasan');

        if (!bagian || !idPesan || !textarea) {
            return;
        }

        idPesan.value =
            tombol.dataset.pesanId;

        namaPengirim.textContent =
            'Membalas ' + tombol.dataset.pengirim;

        pratinjau.textContent =
            tombol.dataset.teks;

        bagian.hidden = false;

        if (petunjuk) {
            petunjuk.hidden = true;
        }

        perbaruiJumlahKarakter();

        bagian.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });

        textarea.focus();
    }

    function batalkanBalasan() {

        const bagian =
            document.getElementById('bagianFormBalasan');

        const petunjuk =
            document.getElementById('petunjukBalasan');

        const form =
            document.getElementById('formBalasan');

        const idPesan =
            document.getElementById('idPesanInduk');

        const textarea =
            document.getElementById('teksBalasan');

        if (form) {
            form.reset();
        }

        if (idPesan) {
            idPesan.value = '';
        }

        if (textarea) {
            textarea.value = '';
        }

        if (bagian) {
            bagian.hidden = true;
        }

        if (petunjuk) {
            petunjuk.hidden = false;
        }

        perbaruiJumlahKarakter();
    }

    document.addEventListener('DOMContentLoaded', function () {

        const textarea =
            document.getElementById('teksBalasan');

        const form =
            document.getElementById('formBalasan');

        const idPesan =
            document.getElementById('idPesanInduk');

        if (textarea) {

            textarea.addEventListener(
                'input',
                perbaruiJumlahKarakter
            );
        }

        perbaruiJumlahKarakter();

        if (idPesan && idPesan.value) {

            const tombolBalas = Array.from(
                document.querySelectorAll('[data-pesan-id]')
            ).find(function (tombol) {

                return tombol.dataset.pesanId === idPesan.value;
            });

            if (tombolBalas) {

                pilihPesanBalasan(tombolBalas);

            } else {

                batalkanBalasan();
            }
        }

        if (form) {

            form.addEventListener('submit', function (event) {

                if (
                    !idPesan.value
                    || !textarea.value.trim()
                    || Array.from(
                        textarea.value.trim()
                    ).length > 1000
                ) {

                    event.preventDefault();

                    textarea.focus();

                    return;
                }

                document.getElementById(
                    'tombolKirimBalasan'
                ).disabled = true;
            });
        }
    });
</script>

@endsection