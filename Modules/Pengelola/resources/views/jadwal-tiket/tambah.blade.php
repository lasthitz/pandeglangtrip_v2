@extends('layouts.pengelola')

@section('page-title', 'Tambah Jadwal Tiket')

@section('manager-content')

<style>
    .uc04-create {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --border: #E4EAE5;
        --muted: #78857E;
        color: #203D32;
    }

    .uc04-create .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--green);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .uc04-create .create-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(125deg, #103F32, #176B53);
        color: white;
        padding: 36px;
        border-radius: 22px;
        margin-bottom: 28px;
        box-shadow: 0 12px 28px rgba(16,63,50,.12);
    }

    .uc04-create .create-hero::after {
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

    .uc04-create .eyebrow {
        color: #E5D1A5;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-create .hero-title {
        color: white;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-create .hero-description {
        color: #D4E5DB;
        font-size: 14px;
        line-height: 1.8;
    }

    .uc04-create .hero-destination {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 24px;
        padding-top: 22px;
        border-top: 1px solid rgba(255,255,255,.18);
    }

    .uc04-create .destination-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 13px;
        background: rgba(255,255,255,.1);
        color: #E5D1A5;
        font-size: 24px;
    }

    .uc04-create .destination-name {
        font-size: 18px;
        font-weight: 700;
        color: white;
    }

    .uc04-create .destination-location {
        font-size: 12px;
        color: #D4E5DB;
        margin-top: 5px;
    }

    .uc04-create .form-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
    }

    .uc04-create .section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .uc04-create .section-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #EAF3ED;
        color: var(--green);
        font-size: 22px;
    }

    .uc04-create .section-title {
        color: var(--emerald);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .uc04-create .section-description {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.7;
        margin: 0;
    }

    .uc04-create .day-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 10px;
    }

    .uc04-create .day-choice {
        position: relative;
        min-width: 0;
    }

    .uc04-create .day-input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .uc04-create .day-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 18px 6px;
        border: 1px solid #DFE7E1;
        background: #F9FBF9;
        border-radius: 13px;
        cursor: pointer;
        min-height: 106px;
        height: 100%;
        transition: background .2s, border-color .2s;
    }

    .uc04-create .day-card i {
        font-size: 23px;
        color: #759281;
    }

    .uc04-create .day-name {
        font-size: 13px;
        font-weight: 600;
    }

    .uc04-create .day-note {
        font-size: 10px;
        color: var(--muted);
        text-align: center;
    }

    .uc04-create .day-input:checked + .day-card {
        background: var(--green);
        border-color: var(--green);
        color: white;
    }

    .uc04-create .day-input:checked + .day-card i {
        color: #E5D1A5;
    }

    .uc04-create .day-input:checked + .day-card .day-note {
        color: #D4E5DB;
    }

    .uc04-create .day-input:focus-visible + .day-card {
        outline: 3px solid var(--gold);
        outline-offset: 3px;
    }

    .uc04-create .day-input:disabled + .day-card {
        background: #F0F1F0;
        border-color: #E5E8E5;
        color: #9CA59F;
        cursor: not-allowed;
    }

    .uc04-create .day-input:disabled + .day-card i,
    .uc04-create .day-input:disabled + .day-card .day-note {
        color: #9CA59F;
    }

    .uc04-create .field-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #345B48;
        margin-bottom: 9px;
    }

    .uc04-create .required-mark {
        color: #B94040;
    }

    .uc04-create .form-control {
        min-height: 48px;
        border: 1px solid #DCE5DE;
        border-radius: 10px;
        font-size: 14px;
        padding: 12px 15px;
        color: #203D32;
        background: #FCFDFC;
    }

    .uc04-create .form-control:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(23,107,83,.09);
    }

    .uc04-create .form-control.is-invalid {
        border-color: #B94040;
    }

    .uc04-create .field-hint {
        font-size: 11px;
        color: var(--muted);
        margin-top: 8px;
        line-height: 1.6;
    }

    .uc04-create .input-group-text {
        background: #F0F5F1;
        border-color: #DCE5DE;
        color: #67796E;
        border-radius: 0 10px 10px 0;
        font-size: 12px;
    }

    .uc04-create .quota-box {
        background: #F8FAF8;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 18px;
        height: 100%;
    }

    .uc04-create .quota-icon {
        color: #A88746;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .uc04-create .summary-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
    }

    .uc04-create .summary-heading {
        color: var(--emerald);
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 22px;
    }

    .uc04-create .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid #EDF1ED;
        font-size: 13px;
    }

    .uc04-create .summary-label {
        color: var(--muted);
    }

    .uc04-create .summary-value {
        font-weight: 700;
        color: var(--emerald);
        text-align: right;
        overflow-wrap: anywhere;
    }

    .uc04-create .summary-total {
        border-radius: 13px;
        background: #EAF3ED;
        padding: 20px;
        margin-top: 22px;
    }

    .uc04-create .total-label {
        font-size: 12px;
        color: #526D5D;
    }

    .uc04-create .total-value {
        color: var(--emerald);
        font-size: 29px;
        font-weight: 700;
        margin-top: 6px;
    }

    .uc04-create .information {
        background: #F9F7EF;
        border: 1px solid #EEE5CD;
        border-left: 3px solid var(--gold);
        border-radius: 11px;
        padding: 17px;
        margin-top: 20px;
        font-size: 12px;
        color: #79663F;
        line-height: 1.8;
    }

    .uc04-create .btn-submit,
    .uc04-create .btn-cancel {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        border-radius: 11px;
        padding: 13px 20px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .uc04-create .btn-submit {
        background: var(--green);
        border: 1px solid var(--green);
        color: white;
    }

    .uc04-create .btn-submit:hover {
        background: var(--emerald);
        color: white;
    }

    .uc04-create .btn-submit:disabled {
        background: #A5B4AA;
        border-color: #A5B4AA;
        cursor: not-allowed;
    }

    .uc04-create .btn-cancel {
        background: white;
        color: #526D5D;
        border: 1px solid #DCE5DE;
    }

    .uc04-create .btn-cancel:hover {
        background: #F0F5F1;
        color: var(--emerald);
    }

    @media (max-width: 1200px) {
        .uc04-create .day-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .uc04-create .create-hero {
            padding: 24px;
            border-radius: 16px;
        }

        .uc04-create .form-panel {
            padding: 20px;
        }

        .uc04-create .day-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .uc04-create .summary-panel {
            padding: 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .uc04-create .day-card {
            transition: none;
        }
    }
</style>

@php
    $hariIni = now('Asia/Jakarta')->format('Y-m-d');

    $hariDipilih = (array) old('hari_operasional', []);
@endphp

<div class="uc04-create">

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
    <section class="create-hero">

        <div class="eyebrow">
            PENGELOLAAN JADWAL
        </div>

        <h1 class="hero-title">
            Tambah Jadwal Tiket
        </h1>

        <p class="hero-description mb-0">
            Tentukan periode tanggal, hari operasional,
            jam kunjungan, dan kapasitas tiket destinasi
            wisata Anda.
        </p>

        <div class="hero-destination">

            <div class="destination-icon">
                <i class="bi bi-geo-alt"></i>
            </div>

            <div>
                <div class="destination-name">
                    {{ $tiketDestinasi->name }}
                </div>

                <div class="destination-location">
                    {{ $tiketDestinasi->location
                        ?: 'Lokasi belum dilengkapi' }}
                </div>
            </div>

        </div>

    </section>

    {{-- Pesan Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger rounded-3 mb-4">

            <div class="fw-semibold mb-2">
                <i class="bi bi-exclamation-circle me-2"></i>
                Periksa kembali data jadwal
            </div>

            <ul class="mb-0 ps-4">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <form
        id="formTambahJadwal"
        method="POST"
        action="{{ route(
            'pengelola.jadwal-tiket.simpan',
            ['idTiketDestinasi' => $tiketDestinasi->id]
        ) }}"
    >

        @csrf

        <div class="row g-4">

            {{-- Bagian Formulir --}}
            <div class="col-12 col-xl-8">

                {{-- Periode Tanggal Jadwal --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-icon">
                            <i class="bi bi-calendar-range"></i>
                        </div>

                        <div>
                            <h2 class="section-title">
                                Periode Jadwal
                            </h2>

                            <p class="section-description">
                                Tentukan tanggal mulai dan
                                tanggal berakhir jadwal dengan
                                periode maksimal 7 hari kalender.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-12 col-md-6">

                            <label
                                class="field-label"
                                for="tanggal_mulai"
                            >
                                Tanggal Mulai
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="date"
                                name="tanggal_mulai"
                                id="tanggal_mulai"
                                class="form-control
                                    @error('tanggal_mulai')
                                        is-invalid
                                    @enderror"
                                value="{{ old('tanggal_mulai') }}"
                                min="{{ $hariIni }}"
                                required
                            >

                            @error('tanggal_mulai')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-hint">
                                Tidak boleh sebelum hari ini.
                            </div>

                        </div>

                        <div class="col-12 col-md-6">

                            <label
                                class="field-label"
                                for="tanggal_berakhir"
                            >
                                Tanggal Berakhir
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="date"
                                name="tanggal_berakhir"
                                id="tanggal_berakhir"
                                class="form-control
                                    @error('tanggal_berakhir')
                                        is-invalid
                                    @enderror"
                                value="{{ old('tanggal_berakhir') }}"
                                min="{{ $hariIni }}"
                                required
                            >

                            @error('tanggal_berakhir')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-hint">
                                Maksimal 6 hari setelah
                                tanggal mulai.
                            </div>

                        </div>

                    </div>

                    <div
                        id="pesanPeriode"
                        class="field-hint mt-3"
                        aria-live="polite"
                    >
                        Pilih tanggal mulai dan tanggal berakhir.
                    </div>

                    <div class="information">

                        <i class="bi bi-info-circle me-1"></i>

                        Jadwal hanya berlaku pada periode
                        tanggal yang dipilih. Pengelola
                        perlu menambahkan jadwal baru untuk
                        periode berikutnya.

                    </div>

                </section>

                {{-- Pilihan Hari --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-icon">
                            <i class="bi bi-calendar-week"></i>
                        </div>

                        <div>
                            <h2 class="section-title">
                                Hari Operasional
                            </h2>

                            <p class="section-description">
                                Pilih satu atau beberapa hari
                                dalam periode tanggal yang
                                telah ditentukan.
                            </p>
                        </div>

                    </div>

                    <div class="day-grid">

                        @foreach($hariOperasional as $hari)

                            @php
                                $sudahTerpakai = in_array(
                                    $hari,
                                    $hariTerpakai,
                                    true
                                );
                            @endphp

                            <div class="day-choice">

                                <input
                                    type="checkbox"
                                    class="day-input"
                                    name="hari_operasional[]"
                                    id="hari-{{ strtolower($hari) }}"
                                    value="{{ $hari }}"

                                    @checked(
                                        !$sudahTerpakai
                                        && in_array(
                                            $hari,
                                            $hariDipilih,
                                            true
                                        )
                                    )

                                    @disabled($sudahTerpakai)
                                >

                                <label
                                    class="day-card"
                                    for="hari-{{ strtolower($hari) }}"
                                >

                                    <i class="bi bi-calendar3"></i>

                                    <span class="day-name">
                                        {{ $hari }}
                                    </span>

                                    <span class="day-note">
                                        Pilih periode
                                    </span>

                                </label>

                            </div>

                        @endforeach

                    </div>

                    @error('hari_operasional')
                        <div class="text-danger small mt-3">
                            {{ $message }}
                        </div>
                    @enderror

                    @error('hari_operasional.*')
                        <div class="text-danger small mt-3">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="field-hint mt-3">

                        <i class="bi bi-info-circle me-1"></i>

                        Hari di luar periode tanggal
                        tidak dapat dipilih. Hari yang sama
                        dapat digunakan pada periode berbeda,
                        selama tanggal kunjungan tidak duplikat.

                    </div>

                </section>

                {{-- Jam Operasional --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-icon">
                            <i class="bi bi-clock"></i>
                        </div>

                        <div>
                            <h2 class="section-title">
                                Jam Operasional
                            </h2>

                            <p class="section-description">
                                Tentukan jam buka dan tutup
                                untuk seluruh hari yang dipilih.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-12 col-md-6">

                            <label
                                class="field-label"
                                for="jam_buka"
                            >
                                Jam Buka
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="time"
                                name="jam_buka"
                                id="jam_buka"
                                class="form-control
                                    @error('jam_buka')
                                        is-invalid
                                    @enderror"
                                value="{{ old('jam_buka') }}"
                                required
                            >

                            @error('jam_buka')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-hint">
                                Waktu mulai kunjungan (WIB).
                            </div>

                        </div>

                        <div class="col-12 col-md-6">

                            <label
                                class="field-label"
                                for="jam_tutup"
                            >
                                Jam Tutup
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="time"
                                name="jam_tutup"
                                id="jam_tutup"
                                class="form-control
                                    @error('jam_tutup')
                                        is-invalid
                                    @enderror"
                                value="{{ old('jam_tutup') }}"
                                required
                            >

                            @error('jam_tutup')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-hint">
                                Harus lebih besar dari jam buka.
                            </div>

                        </div>

                    </div>

                    <div
                        id="pesanValidasiJam"
                        class="text-danger small mt-3 d-none"
                        role="alert"
                    >
                        Jam tutup harus lebih besar dari jam buka.
                    </div>

                </section>

                {{-- Kuota Tiket --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-icon">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>

                        <div>
                            <h2 class="section-title">
                                Kuota Tiket Harian
                            </h2>

                            <p class="section-description">
                                Tentukan jumlah tiket yang tersedia
                                untuk setiap hari operasional.
                            </p>
                        </div>

                    </div>

                    <div class="quota-box">

                        <div class="quota-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <label
                            class="field-label"
                            for="kuota_tiket"
                        >
                            Kuota Tiket
                            <span class="required-mark">*</span>
                        </label>

                        <div class="input-group">

                            <input
                                type="number"
                                name="kuota_tiket"
                                id="kuota_tiket"
                                class="form-control
                                    @error('kuota_tiket')
                                        is-invalid
                                    @enderror"
                                value="{{ old('kuota_tiket') }}"
                                min="1"
                                max="1000000"
                                step="1"
                                placeholder="Masukkan jumlah tiket"
                                required
                            >

                            <span class="input-group-text">
                                tiket
                            </span>

                        </div>

                        @error('kuota_tiket')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="field-hint">
                            Kapasitas seluruh pengunjung
                            dalam satu hari operasional.
                            Minimal 1 tiket.
                        </div>

                    </div>

                    <div
                        id="pesanValidasiKuota"
                        class="text-danger small mt-3 d-none"
                        role="alert"
                    >
                        Kuota tiket harus berupa bilangan
                        bulat antara 1 sampai 1.000.000.
                    </div>

                </section>

            </div>

            {{-- Ringkasan Jadwal --}}
            <div class="col-12 col-xl-4">

                <section class="summary-panel">

                    <h2 class="summary-heading">
                        Ringkasan Jadwal
                    </h2>

                    <div aria-live="polite">

                        <div class="summary-row">

                            <span class="summary-label">
                                Periode jadwal
                            </span>

                            <span
                                class="summary-value"
                                id="ringkasanPeriode"
                            >
                                Belum dipilih
                            </span>

                        </div>

                        <div class="summary-row">

                            <span class="summary-label">
                                Hari dipilih
                            </span>

                            <span
                                class="summary-value"
                                id="ringkasanJumlahHari"
                            >
                                0 hari
                            </span>

                        </div>

                        <div class="summary-row">

                            <span class="summary-label">
                                Hari operasional
                            </span>

                            <span
                                class="summary-value"
                                id="ringkasanHari"
                            >
                                Belum dipilih
                            </span>

                        </div>

                        <div class="summary-row">

                            <span class="summary-label">
                                Jam operasional
                            </span>

                            <span
                                class="summary-value"
                                id="ringkasanJam"
                            >
                                —
                            </span>

                        </div>

                        <div class="summary-row">

                            <span class="summary-label">
                                Kuota tiket/hari
                            </span>

                            <span
                                class="summary-value"
                                id="ringkasanHarian"
                            >
                                0 tiket
                            </span>

                        </div>

                        <div class="summary-total">

                            <div class="total-label">
                                Total Kapasitas Jadwal Baru
                            </div>

                            <div
                                class="total-value"
                                id="ringkasanTotal"
                            >
                                0 tiket
                            </div>

                            <div class="field-hint">
                                Akumulasi seluruh hari yang dipilih
                                dalam periode jadwal.
                            </div>

                        </div>

                    </div>

                    <div class="information">

                        <i class="bi bi-info-circle me-1"></i>

                        Setiap hari yang dipilih dalam periode tanggal
                        akan disimpan sebagai jadwal tersendiri
                        dengan jam dan kuota yang sama.
                        Jadwal tidak diperpanjang otomatis.

                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-grid gap-2 mt-4">

                        <button
                            type="submit"
                            id="btnSimpanJadwal"
                            class="btn-submit"
                            @disabled(empty($hariTersedia))
                        >
                            <i class="bi bi-check-circle"></i>
                            Simpan Jadwal
                        </button>

                        <a
                            href="{{ route(
                                'pengelola.jadwal-tiket.jadwal',
                                [
                                    'idTiketDestinasi' =>
                                        $tiketDestinasi->id
                                ]
                            ) }}"
                            class="btn-cancel"
                        >
                            Batal
                        </a>

                    </div>

                </section>

            </div>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById(
            'formTambahJadwal'
        );

        if (!form) {
            return;
        }

        const pilihanHari = form.querySelectorAll(
            'input[name="hari_operasional[]"]'
        );

        const mulai = document.getElementById(
            'tanggal_mulai'
        );

        const akhir = document.getElementById(
            'tanggal_berakhir'
        );

        const jamBuka = document.getElementById(
            'jam_buka'
        );

        const jamTutup = document.getElementById(
            'jam_tutup'
        );

        const kuotaTiket = document.getElementById(
            'kuota_tiket'
        );

        const btnSimpan = document.getElementById(
            'btnSimpanJadwal'
        );

        const pesanPeriode = document.getElementById(
            'pesanPeriode'
        );

        const pesanJam = document.getElementById(
            'pesanValidasiJam'
        );

        const pesanKuota = document.getElementById(
            'pesanValidasiKuota'
        );

        const formatAngka = new Intl.NumberFormat('id-ID');

        const namaHari = [
            'Minggu',
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        const formatTanggal = new Intl.DateTimeFormat(
            'id-ID',
            {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC'
            }
        );

        const formatHariTanggal = new Intl.DateTimeFormat(
            'id-ID',
            {
                day: 'numeric',
                month: 'short',
                timeZone: 'UTC'
            }
        );

        const hariTerpakai = new Set(
            Array.from(pilihanHari)
                .filter(hari => hari.disabled)
                .map(hari => hari.value)
        );

        const satuHari = 86400000;

        // Memvalidasi dan menampilkan periode tanggal
        function perbaruiPeriode() {

            const awal = Date.parse(
                mulai.value + 'T00:00:00Z'
            );

            const selesai = Date.parse(
                akhir.value + 'T00:00:00Z'
            );

            const durasi =
                (selesai - awal) / satuHari + 1;

            if (Number.isFinite(awal)) {

                akhir.min = mulai.value;

                akhir.max = new Date(
                    awal + 6 * satuHari
                ).toISOString().slice(0, 10);

            } else {

                akhir.min = mulai.min;

                akhir.removeAttribute('max');
            }

            const valid =
                Number.isFinite(durasi)
                && durasi >= 1
                && durasi <= 7
                && mulai.value >= mulai.min;

            akhir.setCustomValidity(

                mulai.value && akhir.value && !valid

                    ? 'Periode harus 1–7 hari dan tidak boleh dimulai sebelum hari ini.'

                    : ''
            );

            pesanPeriode.textContent = valid

                ? 'Periode ' + durasi + ' hari kalender.'

                : (
                    mulai.value && akhir.value

                        ? 'Periode harus 1–7 hari dan tidak boleh dimulai sebelum hari ini.'

                        : 'Pilih tanggal mulai dan tanggal berakhir.'
                );

            pesanPeriode.classList.toggle(
                'text-danger',
                !!(mulai.value && akhir.value && !valid)
            );

            document.getElementById(
                'ringkasanPeriode'
            ).textContent = valid

                ? formatTanggal.format(new Date(awal))
                    + ' – '
                    + formatTanggal.format(new Date(selesai))

                : 'Belum valid';

            const tanggalPerHari = new Map();

            if (valid) {

                for (
                    let t = awal;
                    t <= selesai;
                    t += satuHari
                ) {

                    const tanggal = new Date(t);

                    tanggalPerHari.set(
                        namaHari[tanggal.getUTCDay()],
                        tanggal
                    );
                }
            }

            pilihanHari.forEach(function (hari) {

                const tanggal = tanggalPerHari.get(
                    hari.value
                );

                const terpakai = hariTerpakai.has(
                    hari.value
                );

                hari.disabled = !tanggal || terpakai;

                const catatan = hari.parentElement
                    .querySelector('.day-note');

                if (catatan) {

                    catatan.textContent = terpakai

                        ? 'Sudah terjadwal'

                        : (
                            tanggal

                                ? formatHariTanggal.format(
                                    tanggal
                                )

                                : 'Di luar periode'
                        );
                }
            });

            return valid;
        }

        // Memperbarui ringkasan dan validasi formulir
        function perbaruiRingkasan() {

            const periodeValid = perbaruiPeriode();

            const hariDipilih = Array.from(pilihanHari)
                .filter(hari =>
                    hari.checked && !hari.disabled
                )
                .map(hari => hari.value);

            const kuota = Number(
                kuotaTiket.value || 0
            );

            const kuotaLengkap =
                kuotaTiket.value !== '';

            const kuotaValid =
                kuotaLengkap
                && Number.isInteger(kuota)
                && kuota >= 1
                && kuota <= 1000000;

            const totalHarian =
                kuotaValid ? kuota : 0;

            const totalJadwal =
                totalHarian * hariDipilih.length;

            document.getElementById(
                'ringkasanJumlahHari'
            ).textContent =
                hariDipilih.length + ' hari';

            document.getElementById(
                'ringkasanHari'
            ).textContent = hariDipilih.length

                ? hariDipilih.join(', ')

                : 'Belum dipilih';

            document.getElementById(
                'ringkasanJam'
            ).textContent =

                jamBuka.value && jamTutup.value

                    ? jamBuka.value
                        + ' – '
                        + jamTutup.value
                        + ' WIB'

                    : '—';

            document.getElementById(
                'ringkasanHarian'
            ).textContent =

                formatAngka.format(totalHarian)
                + ' tiket';

            document.getElementById(
                'ringkasanTotal'
            ).textContent =

                formatAngka.format(totalJadwal)
                + ' tiket';

            const jamLengkap =
                jamBuka.value !== ''
                && jamTutup.value !== '';

            const jamValid =
                jamLengkap
                && jamTutup.value > jamBuka.value;

            pesanJam.classList.toggle(
                'd-none',
                !jamLengkap || jamValid
            );

            pesanKuota.classList.toggle(
                'd-none',
                !kuotaLengkap || kuotaValid
            );

            jamTutup.setCustomValidity(

                jamLengkap && !jamValid

                    ? 'Jam tutup harus lebih besar dari jam buka.'

                    : ''
            );

            kuotaTiket.setCustomValidity(

                kuotaLengkap && !kuotaValid

                    ? 'Kuota tiket harus berupa bilangan bulat antara 1 sampai 1.000.000.'

                    : ''
            );

            btnSimpan.disabled =
                !periodeValid
                || hariDipilih.length === 0
                || !jamValid
                || !kuotaValid
                || !form.checkValidity();

            return !btnSimpan.disabled;
        }

        pilihanHari.forEach(function (hari) {

            hari.addEventListener(
                'change',
                perbaruiRingkasan
            );
        });

        [
            mulai,
            akhir,
            jamBuka,
            jamTutup,
            kuotaTiket

        ].forEach(function (field) {

            field.addEventListener(
                'input',
                perbaruiRingkasan
            );

            field.addEventListener(
                'change',
                perbaruiRingkasan
            );
        });

        form.addEventListener('submit', function (event) {

            if (!perbaruiRingkasan()) {

                event.preventDefault();

                form.reportValidity();

                return;
            }

            btnSimpan.disabled = true;

            btnSimpan.innerHTML =
                '<span class="spinner-border spinner-border-sm">'
                + '</span> Menyimpan Jadwal...';
        });

        perbaruiRingkasan();

    });
</script>

@endsection