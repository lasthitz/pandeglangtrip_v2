@extends('layouts.pengelola')

@section('title', 'Tambah Tanggapan Ulasan')
@section('page-title', 'Tambah Tanggapan Ulasan')

@section('manager-content')

@php
    $namaWisatawan =
        $detailUlasan->pemesanan?->user?->name
        ?? 'Wisatawan';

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
@endphp

<style>
    .tt-page {
        --tt-green: #174C3C;
        --tt-dark: #103F32;
        --tt-gold: #C5A467;
        --tt-muted: #78857E;
        --tt-border: #E4EBE6;
        --tt-light: #F5F8F5;
        color: #243D32;
    }

    .tt-page a {
        text-decoration: none;
    }

    .tt-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: var(--tt-muted);
        margin-bottom: 24px;
    }

    .tt-breadcrumb a {
        color: var(--tt-muted);
    }

    .tt-breadcrumb .current {
        color: var(--tt-green);
        font-weight: 600;
    }

    .tt-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .tt-eyebrow {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .tt-header h1 {
        color: var(--tt-dark);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .tt-header p {
        color: var(--tt-muted);
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .tt-card {
        background: #FFFFFF;
        border: 1px solid var(--tt-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(23,76,60,.035);
        overflow: hidden;
    }

    .tt-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid var(--tt-border);
    }

    .tt-card-body {
        padding: 24px;
    }

    .tt-card-footer {
        padding: 20px 24px;
        border-top: 1px solid var(--tt-border);
        background: #FCFDFC;
    }

    .tt-section-title {
        font-size: 17px;
        font-weight: 700;
        color: var(--tt-dark);
        margin-bottom: 5px;
    }

    .tt-section-caption {
        color: var(--tt-muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .tt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
        cursor: pointer;
    }

    .tt-btn-primary {
        background: var(--tt-green);
        color: #FFFFFF;
    }

    .tt-btn-primary:hover {
        background: var(--tt-dark);
        color: #FFFFFF;
    }

    .tt-btn-primary:disabled {
        background: #A8BBB0;
        cursor: not-allowed;
    }

    .tt-btn-outline {
        background: #FFFFFF;
        color: var(--tt-green);
        border-color: #CCDAD1;
    }

    .tt-btn-outline:hover {
        background: var(--tt-light);
        color: var(--tt-dark);
    }

    .tt-user {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .tt-avatar {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #E8F2EC;
        color: var(--tt-green);
        border-radius: 50%;
        font-size: 17px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .tt-user-name {
        color: var(--tt-dark);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .tt-date {
        font-size: 11px;
        line-height: 1.7;
        color: var(--tt-muted);
    }

    .tt-destination {
        padding: 14px;
        margin: 20px 0;
        border: 1px solid var(--tt-border);
        border-radius: 9px;
        background: var(--tt-light);
    }

    .tt-destination-name {
        color: var(--tt-dark);
        font-size: 13px;
        font-weight: 600;
    }

    .tt-stars {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px;
        color: var(--tt-gold);
        font-size: 16px;
    }

    .tt-label {
        display: block;
        color: #526C5C;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .tt-required {
        color: #B85D5D;
    }

    .tt-review {
        color: #43584B;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .tt-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .tt-badge-success {
        background: #E6F3EB;
        color: #347955;
    }

    .tt-badge-warning {
        background: #F8F1E2;
        color: #A88746;
    }

    .tt-badge-danger {
        background: #FCEEEE;
        color: #AD5555;
    }

    .tt-badge-neutral {
        background: #EEF1EF;
        color: #758078;
    }

    .tt-textarea {
        width: 100%;
        min-height: 220px;
        resize: vertical;
        padding: 15px;
        border: 1px solid #DCE5DE;
        border-radius: 9px;
        background: #FFFFFF;
        color: #304B3D;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.8;
        outline: none;
        transition: .2s ease;
    }

    .tt-textarea:focus {
        border-color: #86AA94;
        box-shadow: 0 0 0 3px rgba(23,76,60,.06);
    }

    .tt-textarea.is-invalid {
        border-color: #C96D6D;
    }

    .tt-textarea::placeholder {
        color: #9AA69E;
    }

    .tt-character-count {
        color: var(--tt-muted);
        font-size: 11px;
    }

    .tt-helper {
        color: var(--tt-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .tt-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        border-radius: 8px;
        background: var(--tt-light);
        border-left: 3px solid var(--tt-gold);
        color: #68786E;
        font-size: 12px;
        line-height: 1.8;
    }

    .tt-info > i {
        color: var(--tt-green);
        font-size: 17px;
    }

    .tt-sender {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 20px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--tt-border);
    }

    .tt-sender-avatar {
        width: 42px;
        height: 42px;
        background: var(--tt-green);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        flex-shrink: 0;
        font-size: 18px;
    }

    @media (max-width: 767px) {
        .tt-header h1 {
            font-size: 23px;
        }

        .tt-card-header,
        .tt-card-body,
        .tt-card-footer {
            padding: 18px;
        }

        .tt-header > .tt-btn {
            width: 100%;
        }

        .tt-textarea {
            min-height: 180px;
        }

        .tt-form-actions {
            display: flex;
            flex-direction: column-reverse;
            width: 100%;
        }

        .tt-form-actions .tt-btn {
            width: 100%;
        }
    }
</style>

<div class="tt-page">

    {{-- BREADCRUMB --}}

    <nav class="tt-breadcrumb"
         aria-label="breadcrumb">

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

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.detail',
            $detailUlasan->id_ulasan
        ) }}">

            Detail Ulasan

        </a>

        <i class="bi bi-chevron-right"
           style="font-size: 10px;"></i>

        <span class="current">

            Tambah Tanggapan

        </span>

    </nav>

    {{-- HEADER HALAMAN --}}

    <div class="tt-header">

        <div>

            <div class="tt-eyebrow">
                ULASAN WISATAWAN
            </div>

            <h1>Tambah Tanggapan</h1>

            <p>
                Berikan tanggapan terhadap ulasan
                wisatawan pada destinasi Anda.
            </p>

        </div>

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.detail',
            $detailUlasan->id_ulasan
        ) }}"
           class="tt-btn tt-btn-outline">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    {{-- PESAN VALIDASI --}}

    @if($errors->any())

        <div class="alert alert-danger mb-4"
             role="alert">

            <strong>

                <i class="bi bi-exclamation-circle me-2"></i>

                Tanggapan belum berhasil dikirim.

            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="row g-4 align-items-start">

        {{-- RINGKASAN ULASAN WISATAWAN --}}

        <div class="col-xl-5">

            <div class="tt-card">

                <div class="tt-card-header">

                    <h2 class="tt-section-title">

                        Ulasan Wisatawan

                    </h2>

                    <p class="tt-section-caption">

                        Ulasan yang akan Anda tanggapi.

                    </p>

                </div>

                <div class="tt-card-body">

                    {{-- IDENTITAS WISATAWAN --}}

                    <div class="tt-user">

                        <div class="tt-avatar">

                            {{ \Illuminate\Support\Str::upper(
                                \Illuminate\Support\Str::substr(
                                    $namaWisatawan,
                                    0, 1
                                )
                            ) }}

                        </div>

                        <div>

                            <div class="tt-user-name">

                                {{ $namaWisatawan }}

                            </div>

                            <div class="tt-date">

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

                    {{-- DESTINASI --}}

                    <div class="tt-destination">

                        <div class="tt-date mb-1">

                            <i class="bi bi-geo-alt me-1"></i>

                            Destinasi Wisata

                        </div>

                        <div class="tt-destination-name">

                            {{ $tiketDestinasi->name }}

                        </div>

                    </div>

                    {{-- RATING --}}

                    <div class="mb-3">

                        <div class="tt-label">

                            Rating Destinasi

                        </div>

                        <div class="d-flex
                                    align-items-center gap-3">

                            <div class="tt-stars">

                                @for($i = 1; $i <= 5; $i++)

                                    <i class="bi {{
                                        $i <= $detailUlasan->rating
                                            ? 'bi-star-fill'
                                            : 'bi-star'
                                    }}"></i>

                                @endfor

                            </div>

                            <strong style="font-size: 14px;">

                                {{ $detailUlasan->rating }}/5

                            </strong>

                        </div>

                    </div>

                    {{-- SENTIMEN --}}

                    <div class="mb-4">

                        <div class="tt-label">

                            Sentimen Ulasan

                        </div>

                        <span class="tt-badge
                                     tt-badge-{{ $kelasSentimen }}">

                            {{ $statusSentimen }}

                        </span>

                    </div>

                    {{-- ISI ULASAN --}}

                    <div class="tt-label">

                        Isi Ulasan

                    </div>

                    <div class="tt-review">{{ $detailUlasan->teks_ulasan }}</div>

                    {{-- INFORMASI MEDIA --}}

                    @if($detailUlasan->media->isNotEmpty())

                        <div class="tt-info mt-4">

                            <i class="bi bi-images"></i>

                            <div>

                                Ulasan ini menyertakan
                                {{ $detailUlasan->media
                                    ->where('jenis_media', 'foto')
                                    ->count() }}
                                foto dan
                                {{ $detailUlasan->media
                                    ->where('jenis_media', 'video')
                                    ->count() }}
                                video.

                                <div class="mt-1">

                                    <a href="{{ route(
                                        'pengelola.tanggapan-ulasan.detail',
                                        $detailUlasan->id_ulasan
                                    ) }}"
                                       style="color: #174C3C;
                                              font-weight: 600;">

                                        Lihat media ulasan

                                        <i class="bi bi-arrow-right"></i>

                                    </a>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- FORMULIR TANGGAPAN --}}

        <div class="col-xl-7">

            <div class="tt-card">

                <div class="tt-card-header">

                    <h2 class="tt-section-title">

                        <i class="bi bi-chat-left-text me-2"></i>

                        Formulir Tanggapan

                    </h2>

                    <p class="tt-section-caption">

                        Tuliskan tanggapan Anda
                        terhadap ulasan wisatawan.

                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route(
                        'pengelola.tanggapan-ulasan.simpan',
                        $detailUlasan->id_ulasan
                    ) }}"
                    id="formTambahTanggapan"
                >

                    @csrf

                    <div class="tt-card-body">

                        {{-- IDENTITAS PENGELOLA --}}

                        <div class="tt-sender">

                            <div class="tt-sender-avatar">

                                <i class="bi bi-person-badge"></i>

                            </div>

                            <div>

                                <div class="tt-user-name">

                                    {{ $pengelola->nama_lengkap }}

                                </div>

                                <div class="tt-date">

                                    Pengelola Wisata · Anda

                                </div>

                            </div>

                        </div>

                        {{-- INPUT TANGGAPAN --}}

                        <label for="teks_pesan"
                               class="tt-label">

                            Isi Tanggapan

                            <span class="tt-required">*</span>

                        </label>

                        <textarea
                            name="teks_pesan"
                            id="teks_pesan"
                            class="tt-textarea
                                   @error('teks_pesan')
                                       is-invalid
                                   @enderror"
                            maxlength="1000"
                            placeholder="Tuliskan tanggapan Anda terhadap ulasan wisatawan..."
                            required
                        >{{ old('teks_pesan') }}</textarea>

                        {{-- JUMLAH KARAKTER --}}

                        <div class="d-flex
                                    justify-content-between
                                    align-items-center
                                    flex-wrap gap-2 mt-2">

                            <span class="tt-helper">

                                Gunakan bahasa yang sopan
                                dan mudah dipahami.

                            </span>

                            <span class="tt-character-count">

                                <span id="jumlahKarakter">0</span>

                                / 1000 karakter

                            </span>

                        </div>

                        {{-- ERROR VALIDASI --}}

                        @error('teks_pesan')

                            <div class="text-danger small mt-2">

                                <i class="bi bi-exclamation-circle me-1"></i>

                                {{ $message }}

                            </div>

                        @enderror

                        {{-- INFORMASI PENGIRIMAN --}}

                        <div class="tt-info mt-4">

                            <i class="bi bi-info-circle"></i>

                            <div>

                                <strong>

                                    Informasi Tanggapan

                                </strong>

                                <div>

                                    Tanggapan yang dikirim
                                    akan ditampilkan pada
                                    percakapan ulasan.

                                    Sistem akan mengirimkan
                                    notifikasi kepada
                                    wisatawan terkait.

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- TOMBOL AKSI --}}

                    <div class="tt-card-footer">

                        <div class="d-flex
                                    justify-content-end
                                    flex-wrap gap-2
                                    tt-form-actions">

                            <a href="{{ route(
                                'pengelola.tanggapan-ulasan.detail',
                                $detailUlasan->id_ulasan
                            ) }}"
                               class="tt-btn tt-btn-outline">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="tt-btn tt-btn-primary"
                                id="tombolKirimTanggapan"
                            >

                                <i class="bi bi-send"></i>

                                Kirim Tanggapan

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const textarea =
            document.getElementById('teks_pesan');

        const jumlahKarakter =
            document.getElementById('jumlahKarakter');

        const tombolKirim =
            document.getElementById('tombolKirimTanggapan');

        const form =
            document.getElementById('formTambahTanggapan');

        function perbaruiKarakter() {

            const jumlah =
                Array.from(textarea.value).length;

            jumlahKarakter.textContent = jumlah;

            tombolKirim.disabled =
                textarea.value.trim().length === 0
                || jumlah > 1000;

            jumlahKarakter.style.color =
                jumlah >= 1000
                    ? '#B85D5D'
                    : '#78857E';
        }

        textarea.addEventListener(
            'input',
            perbaruiKarakter
        );

        perbaruiKarakter();

        form.addEventListener('submit', function (event) {

            const teks =
                textarea.value.trim();

            if (
                teks.length === 0
                || Array.from(teks).length > 1000
            ) {

                event.preventDefault();

                textarea.focus();

                return;
            }

            textarea.value = teks;

            tombolKirim.disabled = true;

            tombolKirim.textContent =
                'Mengirim tanggapan...';
        });
    });
</script>

@endsection