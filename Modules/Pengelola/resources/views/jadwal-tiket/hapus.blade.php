
@extends('layouts.pengelola')

@section('page-title', 'Hapus Jadwal Tiket')

@section('manager-content')

@php
    $memilikiRiwayat =
        $informasiDampak['memiliki_riwayat'];

    $metodePenghapusan =
        $informasiDampak['metode_penghapusan'];

    $jumlahJadwalLain =
        $informasiDampak['jumlah_jadwal_lain'];

    $totalKuota =
        (int) $detailJadwal->kuota_dewasa
        + (int) $detailJadwal->kuota_anak;

    $parameterJadwal = [
        'idTiketDestinasi' => $tiketDestinasi->id,
        'idJadwal' => $detailJadwal->id_jadwal,
    ];
@endphp

<style>
    .uc04-delete {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --border: #E4EAE5;
        --muted: #78857E;
        --danger: #B94040;
        color: #203D32;
    }

    .uc04-delete .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--green);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .uc04-delete .delete-hero {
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

    .uc04-delete .delete-hero::after {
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

    .uc04-delete .eyebrow {
        color: #E5D1A5;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-delete .hero-title {
        color: white;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-delete .hero-description {
        color: #D4E5DB;
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    .uc04-delete .hero-destination {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-top: 22px;
        margin-top: 24px;
        border-top: 1px solid rgba(255,255,255,.18);
    }

    .uc04-delete .destination-icon {
        width: 50px;
        height: 50px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: rgba(255,255,255,.1);
        color: #E5D1A5;
        font-size: 25px;
    }

    .uc04-delete .destination-name {
        font-size: 18px;
        color: white;
        font-weight: 700;
    }

    .uc04-delete .destination-caption {
        color: #D4E5DB;
        font-size: 12px;
        margin-top: 6px;
    }

    .uc04-delete .detail-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 26px;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
        height: 100%;
    }

    .uc04-delete .section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .uc04-delete .section-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #EAF3ED;
        color: var(--green);
        font-size: 22px;
    }

    .uc04-delete .section-title {
        color: var(--emerald);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .uc04-delete .section-description {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .uc04-delete .information-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        padding: 17px 0;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .uc04-delete .information-label {
        color: var(--muted);
    }

    .uc04-delete .information-value {
        color: var(--emerald);
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .uc04-delete .day-highlight {
        background: #F4F8F5;
        border: 1px solid #E2EBE4;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 10px;
    }

    .uc04-delete .day-label {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 7px;
    }

    .uc04-delete .day-value {
        color: var(--emerald);
        font-size: 28px;
        font-weight: 700;
    }

    .uc04-delete .capacity-total {
        background: #EAF3ED;
        border-radius: 13px;
        padding: 20px;
        margin-top: 24px;
    }

    .uc04-delete .total-label {
        font-size: 12px;
        color: #526D5D;
    }

    .uc04-delete .total-value {
        font-size: 30px;
        font-weight: 700;
        color: var(--emerald);
        margin-top: 7px;
        overflow-wrap: anywhere;
    }

    .uc04-delete .check-result {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 0;
        border-bottom: 1px solid #EDF1ED;
    }

    .uc04-delete .check-icon {
        color: var(--green);
        font-size: 19px;
        flex-shrink: 0;
    }

    .uc04-delete .check-title {
        color: var(--emerald);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .uc04-delete .check-description {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.7;
        margin: 0;
    }

    .uc04-delete .method-label {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        border-radius: 30px;
        padding: 7px 12px;
        white-space: nowrap;
    }

    .uc04-delete .method-hard {
        background: #FCEBEC;
        color: #B94040;
    }

    .uc04-delete .method-soft {
        background: #FAF3E4;
        color: #96763C;
    }

    .uc04-delete .impact-panel {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        border-radius: 12px;
        padding: 20px;
        margin-top: 24px;
    }

    .uc04-delete .impact-hard {
        background: #FFF5F5;
        border: 1px solid #F1D4D4;
        border-left: 3px solid #B94040;
        color: #953C3C;
    }

    .uc04-delete .impact-soft {
        background: #F9F7EF;
        border: 1px solid #EEE5CD;
        border-left: 3px solid var(--gold);
        color: #79663F;
    }

    .uc04-delete .impact-icon {
        flex-shrink: 0;
        font-size: 22px;
    }

    .uc04-delete .impact-title {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .uc04-delete .impact-text {
        font-size: 12px;
        line-height: 1.8;
        margin: 0;
    }

    .uc04-delete .confirmation-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: #F8FAF8;
        border: 1px solid #DDE7DF;
        border-radius: 12px;
        padding: 18px;
        margin-top: 22px;
    }

    .uc04-delete .confirmation-box input {
        flex-shrink: 0;
        width: 18px;
        height: 18px;
        accent-color: var(--green);
        margin-top: 2px;
        cursor: pointer;
    }

    .uc04-delete .confirmation-box label {
        font-size: 13px;
        color: #345B48;
        line-height: 1.7;
        cursor: pointer;
    }

    .uc04-delete .btn-cancel,
    .uc04-delete .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 20px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s;
    }

    .uc04-delete .btn-cancel {
        background: white;
        color: #526D5D;
        border: 1px solid #DCE5DE;
    }

    .uc04-delete .btn-cancel:hover {
        background: #F0F5F1;
        color: var(--emerald);
    }

    .uc04-delete .btn-delete {
        background: var(--danger);
        border: 1px solid var(--danger);
        color: white;
    }

    .uc04-delete .btn-delete:hover {
        background: #983434;
        border-color: #983434;
    }

    .uc04-delete .btn-delete:disabled {
        background: #C8CFCA;
        border-color: #C8CFCA;
        color: white;
        cursor: not-allowed;
    }

    @media (max-width: 576px) {
        .uc04-delete .delete-hero {
            padding: 24px;
            border-radius: 16px;
        }

        .uc04-delete .detail-panel {
            padding: 20px;
        }

        .uc04-delete .information-row {
            font-size: 12px;
        }

        .uc04-delete .total-value {
            font-size: 26px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .uc04-delete .btn-delete,
        .uc04-delete .btn-cancel {
            transition: none;
        }
    }
</style>

<div class="uc04-delete">

    {{-- Navigasi Kembali --}}
    <a
        href="{{ route(
            'pengelola.jadwal-tiket.detail',
            $parameterJadwal
        ) }}"
        class="back-link"
    >
        <i class="bi bi-arrow-left"></i>
        Kembali ke Detail Jadwal
    </a>

    {{-- Hero Section --}}
    <section class="delete-hero">

        <div class="eyebrow">
            PENGELOLAAN JADWAL
        </div>

        <h1 class="hero-title">
            Hapus Jadwal Tiket
        </h1>

        <p class="hero-description">
            Periksa informasi jadwal dan dampak
            penghapusan sebelum melanjutkan tindakan.
        </p>

        <div class="hero-destination">

            <div class="destination-icon">
                <i class="bi bi-calendar-x"></i>
            </div>

            <div>

                <div class="destination-name">
                    {{ $tiketDestinasi->name }}
                </div>

                <div class="destination-caption">
                    Jadwal operasional
                    {{ $detailJadwal->hari_operasional }}
                </div>

            </div>

        </div>

    </section>

    {{-- Pesan Kesalahan --}}
    @if($errors->any())

        <div class="alert alert-danger rounded-3 mb-4">

            <div class="fw-semibold mb-2">

                <i class="bi bi-exclamation-circle me-2"></i>

                Penghapusan tidak dapat diproses

            </div>

            <ul class="mb-0 ps-4">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="row g-4">

        {{-- Informasi Jadwal --}}
        <div class="col-12 col-xl-5">

            <section class="detail-panel">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="bi bi-calendar-week"></i>
                    </div>

                    <div>

                        <h2 class="section-title">
                            Informasi Jadwal
                        </h2>

                        <p class="section-description">
                            Data jadwal yang akan dihapus.
                        </p>

                    </div>

                </div>

                <div class="day-highlight">

                    <div class="day-label">
                        Hari Operasional
                    </div>

                    <div class="day-value">
                        {{ $detailJadwal->hari_operasional }}
                    </div>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Jam Buka
                    </span>

                    <span class="information-value">

                        {{ substr(
                            $detailJadwal->jam_buka,
                            0, 5
                        ) }} WIB

                    </span>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Jam Tutup
                    </span>

                    <span class="information-value">

                        {{ substr(
                            $detailJadwal->jam_tutup,
                            0, 5
                        ) }} WIB

                    </span>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Kuota Dewasa
                    </span>

                    <span class="information-value">

                        {{ number_format(
                            $detailJadwal->kuota_dewasa,
                            0, ',', '.'
                        ) }} tiket

                    </span>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Kuota Anak
                    </span>

                    <span class="information-value">

                        {{ number_format(
                            $detailJadwal->kuota_anak,
                            0, ',', '.'
                        ) }} tiket

                    </span>

                </div>

                <div class="information-row">

                    <span class="information-label">
                        Status Destinasi
                    </span>

                    <span class="information-value">

                        {{ $tiketDestinasi->status_publikasi }}

                    </span>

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

                </div>

            </section>

        </div>

        {{-- Pemeriksaan dan Konfirmasi --}}
        <div class="col-12 col-xl-7">

            <section class="detail-panel">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>

                        <h2 class="section-title">
                            Hasil Pemeriksaan Sistem
                        </h2>

                        <p class="section-description">
                            Pemeriksaan persyaratan penghapusan
                            jadwal tiket.
                        </p>

                    </div>

                </div>

                {{-- Pemeriksaan Pemesanan Aktif --}}
                <div class="check-result">

                    <i class="bi bi-check-circle-fill
                              check-icon"></i>

                    <div>

                        <div class="check-title">
                            Pemeriksaan Pemesanan Aktif
                        </div>

                        <p class="check-description">
                            Tidak ditemukan pemesanan aktif
                            yang menghalangi penghapusan
                            berdasarkan pemeriksaan saat ini.
                        </p>

                    </div>

                </div>

                {{-- Pemeriksaan Riwayat --}}
                <div class="check-result">

                    <i class="bi bi-clock-history
                              check-icon"></i>

                    <div>

                        <div class="check-title">
                            Riwayat Pemesanan Destinasi
                        </div>

                        <p class="check-description">

                            @if($memilikiRiwayat)

                                Destinasi memiliki riwayat
                                pemesanan yang perlu dipertahankan.

                            @else

                                Tidak ditemukan riwayat
                                pemesanan pada destinasi.

                            @endif

                        </p>

                    </div>

                </div>

                {{-- Pemeriksaan Jadwal Lain --}}
                <div class="check-result">

                    <i class="bi bi-calendar-check
                              check-icon"></i>

                    <div>

                        <div class="check-title">
                            Ketersediaan Jadwal Lain
                        </div>

                        <p class="check-description">

                            @if($jumlahJadwalLain > 0)

                                Masih terdapat
                                {{ $jumlahJadwalLain }}
                                hari operasional setelah
                                jadwal ini dihapus.

                            @else

                                Tidak ada jadwal operasional
                                lain setelah penghapusan.
                                Destinasi tidak sedang
                                dipublikasikan.

                            @endif

                        </p>

                    </div>

                </div>

                {{-- Metode Penghapusan --}}
                <div class="information-row">

                    <span class="information-label">
                        Metode Penghapusan
                    </span>

                    <span class="method-label
                        {{ $memilikiRiwayat
                            ? 'method-soft'
                            : 'method-hard' }}">

                        {{ $metodePenghapusan }}

                    </span>

                </div>

                {{-- Dampak Penghapusan --}}
                <div class="impact-panel
                    {{ $memilikiRiwayat
                        ? 'impact-soft'
                        : 'impact-hard' }}">

                    <i class="bi bi-exclamation-triangle
                              impact-icon"></i>

                    <div>

                        <div class="impact-title">
                            Dampak Penghapusan
                        </div>

                        <p class="impact-text">

                            @if($memilikiRiwayat)

                                Jadwal akan dihapus secara
                                logis (Soft Delete).
                                Data tetap tersimpan untuk
                                menjaga riwayat sistem,
                                tetapi tidak lagi ditampilkan
                                sebagai jadwal operasional aktif.

                            @else

                                Jadwal akan dihapus secara
                                permanen (Hard Delete)
                                dari database dan tidak
                                dapat dikembalikan melalui
                                halaman ini.

                            @endif

                        </p>

                        <p class="impact-text mt-2">

                            Hari
                            {{ $detailJadwal->hari_operasional }}
                            akan dianggap tutup pada
                            pengaturan jadwal mingguan.

                        </p>

                    </div>

                </div>

                {{-- Formulir Konfirmasi --}}
                <form
                    id="formHapusJadwal"
                    method="POST"
                    action="{{ route(
                        'pengelola.jadwal-tiket.hapus',
                        $parameterJadwal
                    ) }}"
                >

                    @csrf
                    @method('DELETE')

                    <div class="confirmation-box">

                        <input
                            type="checkbox"
                            name="konfirmasi"
                            id="konfirmasi"
                            value="1"
                            required
                        >

                        <label for="konfirmasi">

                            Saya telah membaca, memahami,
                            dan menyetujui dampak
                            penghapusan jadwal ini.

                        </label>

                    </div>

                    @error('konfirmasi')

                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>

                    @enderror

                    <div class="small text-secondary mt-3">

                        <i class="bi bi-shield-check me-1"></i>

                        Sistem akan memeriksa kembali
                        persyaratan penghapusan sebelum
                        memproses tindakan.

                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-grid gap-2 mt-4">

                        <button
                            type="submit"
                            id="btnHapusJadwal"
                            class="btn-delete"
                        >

                            <i class="bi bi-trash3"></i>

                            Hapus Jadwal

                        </button>

                        <a
                            href="{{ route(
                                'pengelola.jadwal-tiket.detail',
                                $parameterJadwal
                            ) }}"
                            class="btn-cancel"
                        >
                            Batal
                        </a>

                    </div>

                </form>

            </section>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById(
            'formHapusJadwal'
        );

        const konfirmasi = document.getElementById(
            'konfirmasi'
        );

        const btnHapus = document.getElementById(
            'btnHapusJadwal'
        );

        if (!form || !konfirmasi || !btnHapus) {
            return;
        }

        function perbaruiKonfirmasi() {

            btnHapus.disabled = !konfirmasi.checked;
        }

        konfirmasi.addEventListener(
            'change',
            perbaruiKonfirmasi
        );

        form.addEventListener('submit', function (event) {

            if (!konfirmasi.checked) {

                event.preventDefault();

                form.reportValidity();

                return;
            }

            btnHapus.disabled = true;

            btnHapus.innerHTML =
                '<span class="spinner-border spinner-border-sm">'
                + '</span> Menghapus Jadwal...';

        });

        perbaruiKonfirmasi();

    });
</script>

@endsection
