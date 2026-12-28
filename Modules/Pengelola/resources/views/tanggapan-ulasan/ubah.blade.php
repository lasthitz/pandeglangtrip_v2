@extends('layouts.pengelola')

@section('title', 'Kelola Tanggapan Ulasan')
@section('page-title', 'Kelola Tanggapan Ulasan')

@section('manager-content')

@php
    $namaWisatawan =
        $detailUlasan->pemesanan?->user?->name
        ?? 'Wisatawan';

    $jenisPesan = $detailTanggapan->id_pesan_induk
        ? 'Balasan'
        : 'Tanggapan';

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
    .ut-page {
        --ut-green: #174C3C;
        --ut-dark: #103F32;
        --ut-gold: #C5A467;
        --ut-muted: #78857E;
        --ut-border: #E4EBE6;
        --ut-light: #F5F8F5;
        color: #243D32;
    }

    .ut-page a {
        text-decoration: none;
    }

    .ut-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: var(--ut-muted);
        margin-bottom: 24px;
    }

    .ut-breadcrumb a {
        color: var(--ut-muted);
    }

    .ut-breadcrumb .current {
        color: var(--ut-green);
        font-weight: 600;
    }

    .ut-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .ut-eyebrow {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .ut-header h1 {
        color: var(--ut-dark);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .ut-header p {
        color: var(--ut-muted);
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .ut-card {
        background: #FFFFFF;
        border: 1px solid var(--ut-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(23,76,60,.035);
        overflow: hidden;
    }

    .ut-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid var(--ut-border);
    }

    .ut-card-body {
        padding: 24px;
    }

    .ut-card-footer {
        padding: 20px 24px;
        border-top: 1px solid var(--ut-border);
        background: #FCFDFC;
    }

    .ut-section-title {
        color: var(--ut-dark);
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .ut-section-caption {
        color: var(--ut-muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .ut-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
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

    .ut-btn-primary {
        background: var(--ut-green);
        color: #FFFFFF;
    }

    .ut-btn-primary:hover {
        background: var(--ut-dark);
        color: #FFFFFF;
    }

    .ut-btn-primary:disabled {
        background: #A8BBB0;
        cursor: not-allowed;
    }

    .ut-btn-outline {
        background: #FFFFFF;
        color: var(--ut-green);
        border-color: #CCDAD1;
    }

    .ut-btn-outline:hover {
        background: var(--ut-light);
        color: var(--ut-dark);
    }

    .ut-user {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .ut-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #E8F2EC;
        color: var(--ut-green);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 17px;
        font-weight: 700;
    }

    .ut-user-name {
        color: var(--ut-dark);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
    }

    .ut-date {
        color: var(--ut-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .ut-destination {
        padding: 14px;
        margin: 20px 0;
        border: 1px solid var(--ut-border);
        border-radius: 9px;
        background: var(--ut-light);
    }

    .ut-destination-name {
        color: var(--ut-dark);
        font-size: 13px;
        font-weight: 600;
    }

    .ut-stars {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: var(--ut-gold);
        font-size: 16px;
    }

    .ut-label {
        display: block;
        color: #526C5C;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .ut-required {
        color: #B85D5D;
    }

    .ut-review {
        color: #43584B;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .ut-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .ut-badge-success {
        background: #E6F3EB;
        color: #347955;
    }

    .ut-badge-warning {
        background: #F8F1E2;
        color: #A88746;
    }

    .ut-badge-danger {
        background: #FCEEEE;
        color: #AD5555;
    }

    .ut-badge-neutral {
        background: #EEF1EF;
        color: #758078;
    }

    .ut-sender {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--ut-border);
    }

    .ut-sender-avatar {
        width: 42px;
        height: 42px;
        background: var(--ut-green);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        flex-shrink: 0;
        font-size: 18px;
    }

    .ut-original-message {
        background: var(--ut-light);
        border: 1px solid var(--ut-border);
        border-radius: 9px;
        padding: 15px;
        margin-bottom: 24px;
    }

    .ut-textarea {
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

    .ut-textarea:focus {
        border-color: #86AA94;
        box-shadow: 0 0 0 3px rgba(23,76,60,.06);
    }

    .ut-textarea.is-invalid {
        border-color: #C96D6D;
    }

    .ut-character-count {
        color: var(--ut-muted);
        font-size: 11px;
    }

    .ut-helper {
        color: var(--ut-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .ut-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        border-radius: 8px;
        background: var(--ut-light);
        border-left: 3px solid var(--ut-gold);
        color: #68786E;
        font-size: 12px;
        line-height: 1.8;
    }

    .ut-info > i {
        color: var(--ut-green);
        font-size: 17px;
    }

    @media (max-width: 767px) {
        .ut-header h1 {
            font-size: 23px;
        }

        .ut-card-header,
        .ut-card-body,
        .ut-card-footer {
            padding: 18px;
        }

        .ut-header > .ut-btn {
            width: 100%;
        }

        .ut-textarea {
            min-height: 180px;
        }

        .ut-form-actions {
            display: flex;
            flex-direction: column-reverse;
            width: 100%;
        }

        .ut-form-actions .ut-btn {
            width: 100%;
        }
    }
</style>

<div class="ut-page">

    {{-- BREADCRUMB --}}

    <nav class="ut-breadcrumb"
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

            Ubah {{ $jenisPesan }}

        </span>

    </nav>

    {{-- HEADER HALAMAN --}}

    <div class="ut-header">

        <div>

            <div class="ut-eyebrow">

                ULASAN WISATAWAN

            </div>

            <h1>Ubah {{ $jenisPesan }}</h1>

            <p>

                Perbarui isi {{ strtolower($jenisPesan) }}
                yang sebelumnya telah Anda kirimkan.

            </p>

        </div>

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.detail',
            $detailUlasan->id_ulasan
        ) }}"
           class="ut-btn ut-btn-outline">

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

                Perubahan belum berhasil disimpan.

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

            <div class="ut-card">

                <div class="ut-card-header">

                    <h2 class="ut-section-title">

                        Ulasan Wisatawan

                    </h2>

                    <p class="ut-section-caption">

                        Informasi ulasan terkait
                        {{ strtolower($jenisPesan) }} Anda.

                    </p>

                </div>

                <div class="ut-card-body">

                    {{-- IDENTITAS WISATAWAN --}}

                    <div class="ut-user">

                        <div class="ut-avatar">

                            {{ \Illuminate\Support\Str::upper(
                                \Illuminate\Support\Str::substr(
                                    $namaWisatawan,
                                    0, 1
                                )
                            ) }}

                        </div>

                        <div>

                            <div class="ut-user-name">

                                {{ $namaWisatawan }}

                            </div>

                            <div class="ut-date">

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

                    {{-- DESTINASI WISATA --}}

                    <div class="ut-destination">

                        <div class="ut-date mb-1">

                            <i class="bi bi-geo-alt me-1"></i>

                            Destinasi Wisata

                        </div>

                        <div class="ut-destination-name">

                            {{ $tiketDestinasi->name }}

                        </div>

                    </div>

                    {{-- RATING --}}

                    <div class="mb-3">

                        <div class="ut-label">

                            Rating Destinasi

                        </div>

                        <div class="d-flex
                                    align-items-center gap-3">

                            <div class="ut-stars">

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

                        <div class="ut-label">

                            Sentimen Ulasan

                        </div>

                        <span class="ut-badge
                                     ut-badge-{{ $kelasSentimen }}">

                            {{ $statusSentimen }}

                        </span>

                    </div>

                    {{-- ISI ULASAN --}}

                    <div class="ut-label">

                        Isi Ulasan

                    </div>

                    <div class="ut-review">{{ $detailUlasan->teks_ulasan }}</div>

                    <a href="{{ route(
                        'pengelola.tanggapan-ulasan.detail',
                        $detailUlasan->id_ulasan
                    ) }}"
                       class="ut-btn ut-btn-outline mt-4">

                        <i class="bi bi-eye"></i>

                        Lihat Detail Ulasan

                    </a>

                </div>

            </div>

        </div>

        {{-- FORMULIR UBAH TANGGAPAN --}}

        <div class="col-xl-7">

            <div class="ut-card">

                <div class="ut-card-header">

                    <h2 class="ut-section-title">

                        <i class="bi bi-pencil-square me-2"></i>

                        Formulir Ubah {{ $jenisPesan }}

                    </h2>

                    <p class="ut-section-caption">

                        Perbarui isi pesan tanpa mengubah
                        ulasan utama wisatawan.

                    </p>

                </div>

                <form
                    method="POST"
                    action="{{ route(
                        'pengelola.tanggapan-ulasan.update',
                        $detailTanggapan->id_pesan
                    ) }}"
                    id="formUbahTanggapan"
                >

                    @csrf
                    @method('PUT')

                    <div class="ut-card-body">

                        {{-- IDENTITAS PENGELOLA --}}

                        <div class="ut-sender">

                            <div class="ut-sender-avatar">

                                <i class="bi bi-person-badge"></i>

                            </div>

                            <div>

                                <div class="ut-user-name">

                                    {{ $pengelola->nama_lengkap }}

                                </div>

                                <div class="ut-date">

                                    Pengelola Wisata · Anda

                                </div>

                            </div>

                        </div>

                        {{-- TANGGAPAN SEBELUMNYA --}}

                        <div class="ut-original-message">

                            <div class="d-flex
                                        justify-content-between
                                        align-items-center
                                        flex-wrap gap-2 mb-2">

                                <div class="ut-label mb-0">

                                    {{ $jenisPesan }} Saat Ini

                                </div>

                                <span class="ut-badge
                                             ut-badge-neutral">

                                    Pesan Anda

                                </span>

                            </div>

                            <div class="ut-review">{{ $detailTanggapan->teks_pesan }}</div>

                            <div class="ut-date mt-3">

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

                            @if(
                                $detailTanggapan->updated_at
                                    ->gt(
                                        $detailTanggapan->created_at
                                    )
                            )

                                <div class="ut-date mt-1">

                                    <i class="bi bi-pencil me-1"></i>

                                    Terakhir diubah pada

                                    {{ $detailTanggapan->updated_at
                                        ->timezone('Asia/Jakarta')
                                        ->locale('id')
                                        ->translatedFormat(
                                            'd F Y, H:i'
                                        ) }}

                                    WIB

                                </div>

                            @endif

                        </div>

                        {{-- INPUT PERUBAHAN --}}

                        <label for="teks_pesan"
                               class="ut-label">

                            Isi {{ $jenisPesan }}

                            <span class="ut-required">*</span>

                        </label>

                        <textarea
                            name="teks_pesan"
                            id="teks_pesan"
                            class="ut-textarea
                                   @error('teks_pesan')
                                       is-invalid
                                   @enderror"
                            maxlength="1000"
                            placeholder="Perbarui isi pesan Anda..."
                            required
                        >{{ old(
                            'teks_pesan',
                            $detailTanggapan->teks_pesan
                        ) }}</textarea>

                        {{-- PENGHITUNG KARAKTER --}}

                        <div class="d-flex
                                    justify-content-between
                                    align-items-center
                                    flex-wrap gap-2 mt-2">

                            <span class="ut-helper"
                                  id="statusPerubahan">

                                Belum ada perubahan.

                            </span>

                            <span class="ut-character-count">

                                <span id="jumlahKarakter">
                                    0
                                </span>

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

                        {{-- INFORMASI PERUBAHAN --}}

                        <div class="ut-info mt-4">

                            <i class="bi bi-info-circle"></i>

                            <div>

                                <strong>

                                    Informasi Perubahan

                                </strong>

                                <div>

                                    Perubahan hanya berlaku
                                    pada pesan milik Anda.

                                    Pesan yang berhasil diubah
                                    akan memiliki penanda
                                    telah diedit.

                                    Ulasan utama, rating,
                                    sentimen, dan pesan wisatawan
                                    tidak ikut berubah.

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- TOMBOL AKSI --}}

                    <div class="ut-card-footer">

                        <div class="d-flex
                                    justify-content-end
                                    flex-wrap gap-2
                                    ut-form-actions">

                            <a href="{{ route(
                                'pengelola.tanggapan-ulasan.detail',
                                $detailUlasan->id_ulasan
                            ) }}"
                               class="ut-btn ut-btn-outline">

                                Batal

                            </a>

                            <button
                                type="submit"
                                class="ut-btn ut-btn-primary"
                                id="tombolSimpanPerubahan"
                            >

                                <i class="bi bi-check2-circle"></i>

                                Simpan Perubahan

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

        const tombolSimpan =
            document.getElementById('tombolSimpanPerubahan');

        const statusPerubahan =
            document.getElementById('statusPerubahan');

        const form =
            document.getElementById('formUbahTanggapan');

        const teksAwal =
            {{ \Illuminate\Support\Js::from(
                $detailTanggapan->teks_pesan
            ) }}.trim();

        function periksaPerubahan() {

            const teksBaru =
                textarea.value.trim();

            const jumlah =
                Array.from(textarea.value).length;

            const berubah =
                teksBaru !== teksAwal;

            jumlahKarakter.textContent = jumlah;

            tombolSimpan.disabled =
                teksBaru.length === 0
                || jumlah > 1000
                || !berubah;

            statusPerubahan.textContent =
                berubah
                    ? 'Terdapat perubahan yang belum disimpan.'
                    : 'Belum ada perubahan.';

            statusPerubahan.style.color =
                berubah
                    ? '#A88746'
                    : '#78857E';

            jumlahKarakter.style.color =
                jumlah >= 1000
                    ? '#B85D5D'
                    : '#78857E';
        }

        textarea.addEventListener(
            'input',
            periksaPerubahan
        );

        periksaPerubahan();

        form.addEventListener('submit', function (event) {

            const teksBaru =
                textarea.value.trim();

            if (
                teksBaru.length === 0
                || Array.from(teksBaru).length > 1000
                || teksBaru === teksAwal
            ) {

                event.preventDefault();

                textarea.focus();

                return;
            }

            textarea.value = teksBaru;

            tombolSimpan.disabled = true;

            tombolSimpan.textContent =
                'Menyimpan perubahan...';
        });
    });
</script>

@endsection