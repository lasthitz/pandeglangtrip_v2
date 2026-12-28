@extends('layouts.pengelola')

@section('title', 'Hapus Tanggapan Ulasan')
@section('page-title', 'Hapus Tanggapan Ulasan')

@section('manager-content')

@php
    $namaWisatawan =
        $detailUlasan->pemesanan?->user?->name
        ?? 'Wisatawan';

    $jenisPesan = $detailTanggapan->id_pesan_induk
        ? 'Balasan'
        : 'Tanggapan';

    $isSoftDelete =
        $metodePenghapusan === 'soft_delete';

    $memilikiBalasan =
        $keterkaitan['memiliki_balasan'] ?? false;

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
    .ht-page {
        --ht-green: #174C3C;
        --ht-dark: #103F32;
        --ht-gold: #C5A467;
        --ht-muted: #78857E;
        --ht-border: #E4EBE6;
        --ht-light: #F5F8F5;
        --ht-danger: #B85D5D;
        color: #243D32;
    }

    .ht-page a {
        text-decoration: none;
    }

    .ht-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: var(--ht-muted);
        margin-bottom: 24px;
    }

    .ht-breadcrumb a {
        color: var(--ht-muted);
    }

    .ht-breadcrumb .current {
        color: var(--ht-green);
        font-weight: 600;
    }

    .ht-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .ht-eyebrow {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .ht-header h1 {
        color: var(--ht-dark);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .ht-header p {
        color: var(--ht-muted);
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .ht-card {
        background: #FFFFFF;
        border: 1px solid var(--ht-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(23,76,60,.035);
        overflow: hidden;
    }

    .ht-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid var(--ht-border);
    }

    .ht-card-body {
        padding: 24px;
    }

    .ht-card-footer {
        padding: 20px 24px;
        border-top: 1px solid var(--ht-border);
        background: #FCFDFC;
    }

    .ht-section-title {
        color: var(--ht-dark);
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .ht-section-caption {
        color: var(--ht-muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .ht-btn {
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
        cursor: pointer;
        transition: .2s ease;
    }

    .ht-btn-outline {
        color: var(--ht-green);
        background: #FFFFFF;
        border-color: #CCDAD1;
    }

    .ht-btn-outline:hover {
        color: var(--ht-dark);
        background: var(--ht-light);
    }

    .ht-btn-danger {
        color: #FFFFFF;
        background: var(--ht-danger);
    }

    .ht-btn-danger:hover {
        color: #FFFFFF;
        background: #9F4949;
    }

    .ht-btn-danger:disabled {
        background: #D6B4B4;
        cursor: not-allowed;
    }

    .ht-user {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .ht-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #E8F2EC;
        color: var(--ht-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .ht-user-name {
        color: var(--ht-dark);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .ht-date {
        color: var(--ht-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .ht-destination {
        padding: 14px;
        margin: 20px 0;
        background: var(--ht-light);
        border: 1px solid var(--ht-border);
        border-radius: 9px;
    }

    .ht-destination-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--ht-dark);
    }

    .ht-label {
        display: block;
        color: #526C5C;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .ht-stars {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: var(--ht-gold);
        font-size: 16px;
    }

    .ht-review {
        color: #43584B;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .ht-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .ht-badge-success {
        background: #E6F3EB;
        color: #347955;
    }

    .ht-badge-warning {
        background: #F8F1E2;
        color: #A88746;
    }

    .ht-badge-danger {
        background: #FCEEEE;
        color: #AD5555;
    }

    .ht-badge-neutral {
        background: #EEF1EF;
        color: #758078;
    }

    .ht-warning-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #FCEEEE;
        color: var(--ht-danger);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .ht-warning-heading {
        font-size: 17px;
        font-weight: 700;
        color: #A54F4F;
        margin-bottom: 6px;
    }

    .ht-warning-description {
        color: #78857E;
        font-size: 13px;
        line-height: 1.8;
        margin: 0;
    }

    .ht-message {
        padding: 17px;
        background: var(--ht-light);
        border: 1px solid var(--ht-border);
        border-radius: 10px;
        margin: 24px 0;
    }

    .ht-sender {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 15px;
    }

    .ht-sender-avatar {
        width: 39px;
        height: 39px;
        border-radius: 50%;
        background: var(--ht-green);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ht-information {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .ht-information-label {
        color: var(--ht-muted);
    }

    .ht-information-value {
        color: var(--ht-dark);
        font-weight: 600;
        text-align: right;
    }

    .ht-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.8;
        margin-top: 20px;
    }

    .ht-notice.hard {
        background: #FFF3F3;
        border: 1px solid #F1DADA;
        color: #A54F4F;
    }

    .ht-notice.soft {
        background: #FBF6E9;
        border: 1px solid #EDE0C5;
        color: #8B713F;
    }

    .ht-notice > i {
        font-size: 19px;
    }

    .ht-info {
        padding: 14px 16px;
        background: var(--ht-light);
        border-left: 3px solid var(--ht-gold);
        border-radius: 8px;
        color: #68786E;
        font-size: 12px;
        line-height: 1.8;
        margin-top: 20px;
    }

    .ht-confirmation {
        margin-top: 24px;
        padding: 17px;
        border: 1px solid var(--ht-border);
        border-radius: 9px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .ht-confirmation input {
        width: 17px;
        height: 17px;
        margin-top: 3px;
        flex-shrink: 0;
        accent-color: var(--ht-green);
        cursor: pointer;
    }

    .ht-confirmation label {
        color: #43584B;
        font-size: 13px;
        line-height: 1.8;
        cursor: pointer;
    }

    @media (max-width: 767px) {

        .ht-header h1 {
            font-size: 23px;
        }

        .ht-card-header,
        .ht-card-body,
        .ht-card-footer {
            padding: 18px;
        }

        .ht-header > .ht-btn {
            width: 100%;
        }

        .ht-form-actions {
            display: flex;
            flex-direction: column-reverse;
            width: 100%;
        }

        .ht-form-actions .ht-btn {
            width: 100%;
        }

        .ht-warning-icon {
            width: 43px;
            height: 43px;
            font-size: 20px;
        }
    }
</style>

<div class="ht-page">

    {{-- BREADCRUMB --}}

    <nav class="ht-breadcrumb"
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

            Hapus {{ $jenisPesan }}

        </span>

    </nav>

    {{-- HEADER HALAMAN --}}

    <div class="ht-header">

        <div>

            <div class="ht-eyebrow">

                ULASAN WISATAWAN

            </div>

            <h1>Hapus {{ $jenisPesan }}</h1>

            <p>

                Periksa informasi pesan sebelum
                melakukan penghapusan.

            </p>

        </div>

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.detail',
            $detailUlasan->id_ulasan
        ) }}"
           class="ht-btn ht-btn-outline">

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

                Penghapusan belum berhasil dilakukan.

            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="row g-4 align-items-start">

        {{-- INFORMASI ULASAN --}}

        <div class="col-xl-5">

            <div class="ht-card">

                <div class="ht-card-header">

                    <h2 class="ht-section-title">

                        Ulasan Wisatawan

                    </h2>

                    <p class="ht-section-caption">

                        Informasi ulasan terkait
                        pesan yang akan dihapus.

                    </p>

                </div>

                <div class="ht-card-body">

                    {{-- IDENTITAS WISATAWAN --}}

                    <div class="ht-user">

                        <div class="ht-avatar">

                            {{ \Illuminate\Support\Str::upper(
                                \Illuminate\Support\Str::substr(
                                    $namaWisatawan,
                                    0, 1
                                )
                            ) }}

                        </div>

                        <div>

                            <div class="ht-user-name">

                                {{ $namaWisatawan }}

                            </div>

                            <div class="ht-date">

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

                    <div class="ht-destination">

                        <div class="ht-date mb-1">

                            <i class="bi bi-geo-alt me-1"></i>

                            Destinasi Wisata

                        </div>

                        <div class="ht-destination-name">

                            {{ $tiketDestinasi->name }}

                        </div>

                    </div>

                    {{-- RATING --}}

                    <div class="mb-3">

                        <div class="ht-label">

                            Rating Destinasi

                        </div>

                        <div class="d-flex
                                    align-items-center gap-3">

                            <div class="ht-stars">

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

                        <div class="ht-label">

                            Sentimen Ulasan

                        </div>

                        <span class="ht-badge
                                     ht-badge-{{ $kelasSentimen }}">

                            {{ $statusSentimen }}

                        </span>

                    </div>

                    {{-- ISI ULASAN --}}

                    <div class="ht-label">

                        Isi Ulasan

                    </div>

                    <div class="ht-review">{{ $detailUlasan->teks_ulasan }}</div>

                    <a href="{{ route(
                        'pengelola.tanggapan-ulasan.detail',
                        $detailUlasan->id_ulasan
                    ) }}"
                       class="ht-btn ht-btn-outline mt-4">

                        <i class="bi bi-eye"></i>

                        Lihat Detail Ulasan

                    </a>

                </div>

            </div>

        </div>

        {{-- KONFIRMASI PENGHAPUSAN --}}

        <div class="col-xl-7">

            <div class="ht-card">

                <div class="ht-card-header">

                    <h2 class="ht-section-title">

                        Konfirmasi Penghapusan

                    </h2>

                    <p class="ht-section-caption">

                        Pastikan pesan yang dipilih
                        sudah benar.

                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route(
                        'pengelola.tanggapan-ulasan.hapus',
                        $detailTanggapan->id_pesan
                    ) }}"
                    id="formHapusTanggapan"
                >

                    @csrf
                    @method('DELETE')

                    <div class="ht-card-body">

                        {{-- PERINGATAN --}}

                        <div class="d-flex
                                    align-items-start gap-3">

                            <div class="ht-warning-icon">

                                <i class="bi bi-trash3"></i>

                            </div>

                            <div>

                                <div class="ht-warning-heading">

                                    Hapus {{ $jenisPesan }} Ini?

                                </div>

                                <p class="ht-warning-description">

                                    Anda akan menghapus
                                    {{ strtolower($jenisPesan) }}
                                    yang sebelumnya telah
                                    Anda kirimkan.

                                </p>

                            </div>

                        </div>

                        {{-- PESAN YANG AKAN DIHAPUS --}}

                        <div class="ht-message">

                            <div class="ht-label">

                                {{ $jenisPesan }}
                                yang Akan Dihapus

                            </div>

                            <div class="ht-sender">

                                <div class="ht-sender-avatar">

                                    <i class="bi bi-person-badge"></i>

                                </div>

                                <div>

                                    <div class="ht-user-name">

                                        {{ $pengelola->nama_lengkap }}

                                    </div>

                                    <div class="ht-date">

                                        Pengelola Wisata · Anda

                                    </div>

                                </div>

                            </div>

                            <div class="ht-review">{{ $detailTanggapan->teks_pesan }}</div>

                            <div class="ht-date mt-3">

                                <i class="bi bi-clock me-1"></i>

                                Dikirim pada

                                {{ $detailTanggapan->created_at
                                    ->timezone('Asia/Jakarta')
                                    ->locale('id')
                                    ->translatedFormat(
                                        'd F Y, H:i'
                                    ) }}

                                WIB

                            </div>

                        </div>

                        {{-- PERSETUJUAN PENGHAPUSAN --}}

                        <div class="ht-confirmation">

                            <input
                                type="checkbox"
                                name="konfirmasi"
                                id="konfirmasi"
                                value="1"
                                @checked(old('konfirmasi') == '1')
                                required
                            >

                            <label for="konfirmasi">

                                Saya telah memeriksa informasi
                                di atas dan menyetujui penghapusan
                                {{ strtolower($jenisPesan) }}
                                ini.

                            </label>

                        </div>

                        @error('konfirmasi')

                            <div class="text-danger small mt-2">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    {{-- TOMBOL AKSI --}}

                    <div class="ht-card-footer">

                        <div class="d-flex
                                    justify-content-end
                                    flex-wrap gap-2
                                    ht-form-actions">

                            <a href="{{ route(
                                'pengelola.tanggapan-ulasan.detail',
                                $detailUlasan->id_ulasan
                            ) }}"
                               class="ht-btn ht-btn-outline">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="ht-btn ht-btn-danger"
                                id="tombolHapus"
                                disabled
                            >

                                <i class="bi bi-trash3"></i>

                                Hapus {{ $jenisPesan }}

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

        const konfirmasi =
            document.getElementById('konfirmasi');

        const tombolHapus =
            document.getElementById('tombolHapus');

        const form =
            document.getElementById('formHapusTanggapan');

        function periksaKonfirmasi() {

            tombolHapus.disabled =
                !konfirmasi.checked;
        }

        konfirmasi.addEventListener(
            'change',
            periksaKonfirmasi
        );

        periksaKonfirmasi();

        form.addEventListener('submit', function (event) {

            if (!konfirmasi.checked) {

                event.preventDefault();

                konfirmasi.focus();

                return;
            }

            tombolHapus.disabled = true;

            tombolHapus.textContent =
                'Memproses penghapusan...';
        });
    });
</script>

@endsection