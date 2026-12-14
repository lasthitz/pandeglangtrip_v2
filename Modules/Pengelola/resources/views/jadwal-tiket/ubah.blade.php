
@extends('layouts.pengelola')

@section('page-title', 'Ubah Jadwal Tiket')

@section('manager-content')

@php
    $hariAwal = $detailJadwal->hari_operasional;

    $jamBukaAwal = substr(
        $detailJadwal->jam_buka, 0, 5
    );

    $jamTutupAwal = substr(
        $detailJadwal->jam_tutup, 0, 5
    );

    $kuotaDewasaAwal = (int) $detailJadwal->kuota_dewasa;

    $kuotaAnakAwal = (int) $detailJadwal->kuota_anak;

    $totalKuotaAwal = $kuotaDewasaAwal + $kuotaAnakAwal;

    $parameterJadwal = [
        'idTiketDestinasi' => $tiketDestinasi->id,
        'idJadwal' => $detailJadwal->id_jadwal,
    ];
@endphp

<style>
    .uc04-edit {
        --emerald: #103F32;
        --green: #176B53;
        --gold: #C5A467;
        --border: #E4EAE5;
        --muted: #78857E;
        color: #203D32;
    }

    .uc04-edit .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--green);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .uc04-edit .edit-hero {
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

    .uc04-edit .edit-hero::after {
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

    .uc04-edit .eyebrow {
        color: #E5D1A5;
        font-size: 11px;
        letter-spacing: 2px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-edit .hero-title {
        color: white;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc04-edit .hero-description {
        color: #D4E5DB;
        font-size: 14px;
        line-height: 1.8;
        margin: 0;
    }

    .uc04-edit .hero-destination {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-top: 22px;
        margin-top: 24px;
        border-top: 1px solid rgba(255,255,255,.18);
    }

    .uc04-edit .destination-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: rgba(255,255,255,.1);
        color: #E5D1A5;
        font-size: 24px;
    }

    .uc04-edit .destination-name {
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .uc04-edit .destination-caption {
        color: #D4E5DB;
        font-size: 12px;
        margin-top: 5px;
    }

    .uc04-edit .form-panel,
    .uc04-edit .summary-panel {
        background: white;
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 26px;
        margin-bottom: 22px;
        box-shadow: 0 5px 18px rgba(16,63,50,.04);
    }

    .uc04-edit .section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .uc04-edit .section-icon {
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

    .uc04-edit .section-title {
        color: var(--emerald);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .uc04-edit .section-description {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .uc04-edit .field-label {
        display: block;
        color: #345B48;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .uc04-edit .required-mark {
        color: #B94040;
    }

    .uc04-edit .form-control,
    .uc04-edit .form-select {
        min-height: 48px;
        border: 1px solid #DCE5DE;
        border-radius: 10px;
        color: #203D32;
        background-color: #FCFDFC;
        font-size: 14px;
        padding: 12px 15px;
    }

    .uc04-edit .form-select {
        padding-right: 35px;
    }

    .uc04-edit .form-control:focus,
    .uc04-edit .form-select:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(23,107,83,.09);
    }

    .uc04-edit .field-hint {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
        margin-top: 8px;
    }

    .uc04-edit .quota-card {
        height: 100%;
        background: #F8FAF8;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px;
    }

    .uc04-edit .quota-icon {
        font-size: 24px;
        color: #A88746;
        margin-bottom: 12px;
    }

    .uc04-edit .input-group-text {
        background: #F0F5F1;
        border-color: #DCE5DE;
        color: #67796E;
        font-size: 12px;
    }

    .uc04-edit .comparison-table {
        width: 100%;
        font-size: 12px;
        vertical-align: middle;
        margin: 0;
    }

    .uc04-edit .comparison-table th {
        background: #F3F7F4;
        color: #526D5D;
        font-size: 10px;
        font-weight: 700;
        padding: 12px 8px;
        white-space: nowrap;
    }

    .uc04-edit .comparison-table td {
        padding: 14px 8px;
        border-bottom: 1px solid #EDF1ED;
        overflow-wrap: anywhere;
    }

    .uc04-edit .comparison-old {
        color: var(--muted);
    }

    .uc04-edit .comparison-new {
        color: var(--emerald);
        font-weight: 600;
    }

    .uc04-edit .comparison-new.changed {
        color: #176B53;
        background: #EAF3ED;
    }

    .uc04-edit .capacity-total {
        background: #EAF3ED;
        padding: 20px;
        border-radius: 13px;
        margin-top: 22px;
    }

    .uc04-edit .total-label {
        font-size: 12px;
        color: #526D5D;
    }

    .uc04-edit .total-value {
        color: var(--emerald);
        font-size: 30px;
        font-weight: 700;
        margin-top: 7px;
        overflow-wrap: anywhere;
    }

    .uc04-edit .change-description {
        color: #526D5D;
        font-size: 12px;
        margin-top: 7px;
    }

    .uc04-edit .notice {
        background: #F9F7EF;
        border: 1px solid #EEE5CD;
        border-left: 3px solid var(--gold);
        border-radius: 12px;
        padding: 18px;
        margin-top: 20px;
        font-size: 12px;
        color: #79663F;
        line-height: 1.8;
    }

    .uc04-edit .btn-submit,
    .uc04-edit .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border-radius: 11px;
        padding: 13px 20px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .uc04-edit .btn-submit {
        color: white;
        background: var(--green);
        border: 1px solid var(--green);
    }

    .uc04-edit .btn-submit:hover {
        background: var(--emerald);
        color: white;
    }

    .uc04-edit .btn-submit:disabled {
        background: #A5B4AA;
        border-color: #A5B4AA;
        cursor: not-allowed;
    }

    .uc04-edit .btn-cancel {
        color: #526D5D;
        background: white;
        border: 1px solid #DCE5DE;
    }

    .uc04-edit .btn-cancel:hover {
        background: #F0F5F1;
        color: var(--emerald);
    }

    @media (max-width: 576px) {
        .uc04-edit .edit-hero {
            padding: 24px;
            border-radius: 16px;
        }

        .uc04-edit .form-panel,
        .uc04-edit .summary-panel {
            padding: 20px;
        }

        .uc04-edit .quota-card {
            padding: 16px;
        }
    }
</style>

<div class="uc04-edit">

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
    <section class="edit-hero">

        <div class="eyebrow">
            PENGELOLAAN JADWAL
        </div>

        <h1 class="hero-title">
            Ubah Jadwal Tiket
        </h1>

        <p class="hero-description">
            Perbarui hari operasional, jam kunjungan,
            dan kapasitas tiket destinasi wisata Anda.
        </p>

        <div class="hero-destination">

            <div class="destination-icon">
                <i class="bi bi-calendar-week"></i>
            </div>

            <div>

                <div class="destination-name">
                    {{ $tiketDestinasi->name }}
                </div>

                <div class="destination-caption">
                    Jadwal operasional {{ $hariAwal }}
                </div>

            </div>

        </div>

    </section>

    {{-- Pesan Validasi --}}
    @if($errors->any())

        <div class="alert alert-danger rounded-3 mb-4">

            <div class="fw-semibold mb-2">

                <i class="bi bi-exclamation-circle me-2"></i>

                Perubahan tidak dapat diproses

            </div>

            <ul class="mb-0 ps-4">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Formulir Perubahan --}}
    <form
        id="formUbahJadwal"
        method="POST"
        action="{{ route(
            'pengelola.jadwal-tiket.update',
            $parameterJadwal
        ) }}"
    >

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-12 col-xl-7">

                {{-- Hari Operasional --}}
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
                                Tentukan hari operasional
                                untuk jadwal ini.
                            </p>

                        </div>

                    </div>

                    <label
                        class="field-label"
                        for="hari_operasional"
                    >
                        Hari Operasional

                        <span class="required-mark">*</span>
                    </label>

                    <select
                        name="hari_operasional[]"
                        id="hari_operasional"
                        class="form-select"
                        required
                    >

                        @foreach($hariOperasional as $hari)

                            <option
                                value="{{ $hari }}"

                                @selected(
                                    old(
                                        'hari_operasional.0',
                                        $hariAwal
                                    ) === $hari
                                )

                                @disabled(
                                    in_array(
                                        $hari,
                                        $hariTerpakai,
                                        true
                                    )
                                )
                            >

                                {{ $hari }}

                                @if(in_array(
                                    $hari,
                                    $hariTerpakai,
                                    true
                                ))

                                    — Sudah terjadwal

                                @elseif($hari === $hariAwal)

                                    — Hari saat ini

                                @endif

                            </option>

                        @endforeach

                    </select>

                    <div class="field-hint">

                        <i class="bi bi-info-circle me-1"></i>

                        Hari yang sudah digunakan oleh
                        jadwal lain tidak dapat dipilih.

                    </div>

                    @error('hari_operasional')

                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>

                    @enderror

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
                                Perbarui jam buka dan tutup
                                destinasi.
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
                                value="{{ old(
                                    'jam_buka',
                                    $jamBukaAwal
                                ) }}"
                                required
                            >

                            @error('jam_buka')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                            <div class="field-hint">
                                Sebelumnya:
                                {{ $jamBukaAwal }} WIB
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
                                value="{{ old(
                                    'jam_tutup',
                                    $jamTutupAwal
                                ) }}"
                                required
                            >

                            @error('jam_tutup')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                            <div class="field-hint">
                                Sebelumnya:
                                {{ $jamTutupAwal }} WIB
                            </div>

                        </div>

                    </div>

                    <div
                        id="pesanJam"
                        class="text-danger small mt-3 d-none"
                        role="alert"
                    >
                        Jam tutup harus lebih besar
                        dari jam buka.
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
                                Kapasitas Tiket Harian
                            </h2>

                            <p class="section-description">
                                Sesuaikan kapasitas tiket
                                dewasa dan anak.
                            </p>

                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-12 col-md-6">

                            <div class="quota-card">

                                <div class="quota-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <label
                                    class="field-label"
                                    for="kuota_dewasa"
                                >
                                    Kuota Dewasa

                                    <span class="required-mark">*</span>
                                </label>

                                <div class="input-group">

                                    <input
                                        type="number"
                                        name="kuota_dewasa"
                                        id="kuota_dewasa"
                                        class="form-control
                                            @error('kuota_dewasa')
                                                is-invalid
                                            @enderror"
                                        value="{{ old(
                                            'kuota_dewasa',
                                            $kuotaDewasaAwal
                                        ) }}"
                                        min="0"
                                        max="1000000"
                                        step="1"
                                        required
                                    >

                                    <span class="input-group-text">
                                        tiket
                                    </span>

                                </div>

                                @error('kuota_dewasa')

                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>

                                @enderror

                                <div class="field-hint">

                                    Sebelumnya:

                                    {{ number_format(
                                        $kuotaDewasaAwal,
                                        0, ',', '.'
                                    ) }}

                                    tiket

                                </div>

                            </div>

                        </div>

                        <div class="col-12 col-md-6">

                            <div class="quota-card">

                                <div class="quota-icon">
                                    <i class="bi bi-person-heart"></i>
                                </div>

                                <label
                                    class="field-label"
                                    for="kuota_anak"
                                >
                                    Kuota Anak

                                    <span class="required-mark">*</span>
                                </label>

                                <div class="input-group">

                                    <input
                                        type="number"
                                        name="kuota_anak"
                                        id="kuota_anak"
                                        class="form-control
                                            @error('kuota_anak')
                                                is-invalid
                                            @enderror"
                                        value="{{ old(
                                            'kuota_anak',
                                            $kuotaAnakAwal
                                        ) }}"
                                        min="0"
                                        max="1000000"
                                        step="1"
                                        required
                                    >

                                    <span class="input-group-text">
                                        tiket
                                    </span>

                                </div>

                                @error('kuota_anak')

                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>

                                @enderror

                                <div class="field-hint">

                                    Sebelumnya:

                                    {{ number_format(
                                        $kuotaAnakAwal,
                                        0, ',', '.'
                                    ) }}

                                    tiket

                                </div>

                            </div>

                        </div>

                    </div>

                    <div
                        id="pesanKuota"
                        class="text-danger small mt-3 d-none"
                        role="alert"
                    >
                        Minimal salah satu kuota
                        harus lebih dari nol.
                    </div>

                </section>

            </div>

            {{-- Ringkasan Perubahan --}}
            <div class="col-12 col-xl-5">

                <section class="summary-panel">

                    <div class="section-header">

                        <div class="section-icon">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                        <div>

                            <h2 class="section-title">
                                Ringkasan Perubahan
                            </h2>

                            <p class="section-description">
                                Perbandingan data sebelum
                                dan sesudah perubahan.
                            </p>

                        </div>

                    </div>

                    <div
                        class="table-responsive"
                        aria-live="polite"
                    >

                        <table class="table comparison-table">

                            <thead>

                                <tr>
                                    <th>Informasi</th>
                                    <th>Sebelumnya</th>
                                    <th>Perubahan</th>
                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td>Hari</td>

                                    <td class="comparison-old">
                                        {{ $hariAwal }}
                                    </td>

                                    <td
                                        id="ringkasanHari"
                                        class="comparison-new"
                                    >
                                        {{ $hariAwal }}
                                    </td>

                                </tr>

                                <tr>

                                    <td>Jam buka</td>

                                    <td class="comparison-old">
                                        {{ $jamBukaAwal }}
                                    </td>

                                    <td
                                        id="ringkasanBuka"
                                        class="comparison-new"
                                    >
                                        {{ $jamBukaAwal }}
                                    </td>

                                </tr>

                                <tr>

                                    <td>Jam tutup</td>

                                    <td class="comparison-old">
                                        {{ $jamTutupAwal }}
                                    </td>

                                    <td
                                        id="ringkasanTutup"
                                        class="comparison-new"
                                    >
                                        {{ $jamTutupAwal }}
                                    </td>

                                </tr>

                                <tr>

                                    <td>Dewasa</td>

                                    <td class="comparison-old">

                                        {{ number_format(
                                            $kuotaDewasaAwal,
                                            0, ',', '.'
                                        ) }}

                                    </td>

                                    <td
                                        id="ringkasanDewasa"
                                        class="comparison-new"
                                    >
                                        {{ number_format(
                                            $kuotaDewasaAwal,
                                            0, ',', '.'
                                        ) }}
                                    </td>

                                </tr>

                                <tr>

                                    <td>Anak</td>

                                    <td class="comparison-old">

                                        {{ number_format(
                                            $kuotaAnakAwal,
                                            0, ',', '.'
                                        ) }}

                                    </td>

                                    <td
                                        id="ringkasanAnak"
                                        class="comparison-new"
                                    >
                                        {{ number_format(
                                            $kuotaAnakAwal,
                                            0, ',', '.'
                                        ) }}
                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    {{-- Total Kapasitas --}}
                    <div class="capacity-total">

                        <div class="total-label">
                            Total Kapasitas Harian
                        </div>

                        <div
                            id="ringkasanTotal"
                            class="total-value"
                        >

                            {{ number_format(
                                $totalKuotaAwal,
                                0, ',', '.'
                            ) }}

                            tiket

                        </div>

                        <div
                            id="selisihKuota"
                            class="change-description"
                        >
                            Tidak ada perubahan kapasitas.
                        </div>

                    </div>

                    {{-- Informasi Dampak --}}
                    <div class="notice">

                        <div class="fw-semibold mb-2">

                            <i class="bi bi-info-circle me-1"></i>

                            Informasi Perubahan Jadwal

                        </div>

                        Sistem akan memeriksa keterkaitan
                        perubahan hari, jam operasional,
                        dan kuota dengan pemesanan wisatawan
                        sebelum menyimpan perubahan.

                    </div>

                    <div
                        id="statusPerubahan"
                        class="small text-secondary mt-3"
                        aria-live="polite"
                    >
                        Belum ada perubahan data.
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-grid gap-2 mt-4">

                        <button
                            type="submit"
                            id="btnSimpanPerubahan"
                            class="btn-submit"
                        >
                            <i class="bi bi-check-circle"></i>

                            Simpan Perubahan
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

                </section>

            </div>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById(
            'formUbahJadwal'
        );

        if (!form) {
            return;
        }

        const dataAwal = {
            hari: @json($hariAwal),
            buka: @json($jamBukaAwal),
            tutup: @json($jamTutupAwal),
            dewasa: @json($kuotaDewasaAwal),
            anak: @json($kuotaAnakAwal),
            total: @json($totalKuotaAwal)
        };

        const hari = document.getElementById(
            'hari_operasional'
        );

        const jamBuka = document.getElementById(
            'jam_buka'
        );

        const jamTutup = document.getElementById(
            'jam_tutup'
        );

        const kuotaDewasa = document.getElementById(
            'kuota_dewasa'
        );

        const kuotaAnak = document.getElementById(
            'kuota_anak'
        );

        const btnSimpan = document.getElementById(
            'btnSimpanPerubahan'
        );

        const pesanJam = document.getElementById(
            'pesanJam'
        );

        const pesanKuota = document.getElementById(
            'pesanKuota'
        );

        const statusPerubahan = document.getElementById(
            'statusPerubahan'
        );

        const formatAngka = new Intl.NumberFormat('id-ID');

        function tampilkanPerbandingan(
            id, nilai, berubah
        ) {

            const element = document.getElementById(id);

            element.textContent = nilai;

            element.classList.toggle(
                'changed',
                berubah
            );
        }

        function perbaruiRingkasan() {

            const dewasa = Number(
                kuotaDewasa.value || 0
            );

            const anak = Number(
                kuotaAnak.value || 0
            );

            const total =
                Math.max(0, dewasa)
                + Math.max(0, anak);

            const selisih = total - dataAwal.total;

            tampilkanPerbandingan(
                'ringkasanHari',
                hari.value,
                hari.value !== dataAwal.hari
            );

            tampilkanPerbandingan(
                'ringkasanBuka',
                jamBuka.value || '—',
                jamBuka.value !== dataAwal.buka
            );

            tampilkanPerbandingan(
                'ringkasanTutup',
                jamTutup.value || '—',
                jamTutup.value !== dataAwal.tutup
            );

            tampilkanPerbandingan(
                'ringkasanDewasa',
                kuotaDewasa.value === ''
                    ? '—'
                    : formatAngka.format(dewasa),

                kuotaDewasa.value === ''
                    || dewasa !== dataAwal.dewasa
            );

            tampilkanPerbandingan(
                'ringkasanAnak',
                kuotaAnak.value === ''
                    ? '—'
                    : formatAngka.format(anak),

                kuotaAnak.value === ''
                    || anak !== dataAwal.anak
            );

            document.getElementById(
                'ringkasanTotal'
            ).textContent =
                formatAngka.format(total) + ' tiket';

            document.getElementById(
                'selisihKuota'
            ).textContent = selisih === 0

                ? 'Tidak ada perubahan kapasitas.'

                : selisih > 0

                    ? 'Bertambah '
                        + formatAngka.format(selisih)
                        + ' tiket dari kapasitas sebelumnya.'

                    : 'Berkurang '
                        + formatAngka.format(
                            Math.abs(selisih)
                        )
                        + ' tiket dari kapasitas sebelumnya.';

            const jamLengkap =
                jamBuka.value !== ''
                && jamTutup.value !== '';

            const jamValid =
                jamLengkap
                && jamTutup.value > jamBuka.value;

            const kuotaLengkap =
                kuotaDewasa.value !== ''
                && kuotaAnak.value !== '';

            const kuotaValid =
                kuotaLengkap
                && Number.isInteger(dewasa)
                && Number.isInteger(anak)
                && dewasa >= 0
                && anak >= 0
                && dewasa <= 1000000
                && anak <= 1000000
                && dewasa + anak > 0;

            const adaPerubahan =
                hari.value !== dataAwal.hari
                || jamBuka.value !== dataAwal.buka
                || jamTutup.value !== dataAwal.tutup
                || dewasa !== dataAwal.dewasa
                || anak !== dataAwal.anak;

            pesanJam.classList.toggle(
                'd-none',
                !jamLengkap || jamValid
            );

            pesanKuota.classList.toggle(
                'd-none',
                !kuotaLengkap || dewasa + anak > 0
            );

            jamTutup.setCustomValidity(
                jamLengkap && !jamValid

                    ? 'Jam tutup harus lebih besar dari jam buka.'

                    : ''
            );

            kuotaDewasa.setCustomValidity(
                kuotaLengkap && dewasa + anak <= 0

                    ? 'Minimal salah satu kuota harus lebih dari nol.'

                    : ''
            );

            statusPerubahan.textContent =
                adaPerubahan

                    ? 'Terdapat perubahan pada data jadwal.'

                    : 'Belum ada perubahan data.';

            const hariValid =
                hari.selectedIndex >= 0
                && !hari.options[hari.selectedIndex].disabled
                && hari.value !== '';

            btnSimpan.disabled =
                !hariValid
                || !jamValid
                || !kuotaValid
                || !adaPerubahan
                || !form.checkValidity();

            return !btnSimpan.disabled;
        }

        [
            hari,
            jamBuka,
            jamTutup,
            kuotaDewasa,
            kuotaAnak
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
                + '</span> Menyimpan Perubahan...';

        });

        perbaruiRingkasan();

    });
</script>

@endsection
