
@extends('layouts.pengelola')

@section('title', 'Konfirmasi Penghapusan | PandeglangTrip')
@section('page-title', 'Hapus Tiket Destinasi')

@section('manager-content')

@php
    $destinasi = $detailTiketDestinasi;
    $hapusPermanen = $jenisPenghapusan === 'hard';
@endphp

<style>
    .uc03-delete {
        --primary: #176B53;
        --surface: var(--bs-body-bg, #FFFFFF);
        --border: var(--bs-border-color, #E5EBE7);
        --muted: var(--bs-secondary-color, #78877F);
        max-width: 780px;
        margin: 0 auto;
    }

    .uc03-delete .page-heading {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .uc03-delete .page-description {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.8;
    }

    .uc03-delete .delete-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .uc03-delete .warning-header {
        text-align: center;
        padding: 32px 24px;
        border-bottom: 1px solid var(--border);
    }

    .uc03-delete .warning-icon {
        width: 76px;
        height: 76px;
        border-radius: 23px;
        background: #FCE8E8;
        color: #B94040;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin: 0 auto 20px;
    }

    .uc03-delete .warning-title {
        font-size: 21px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .uc03-delete .warning-description {
        max-width: 440px;
        margin: 0 auto;
        font-size: 13px;
        line-height: 1.9;
        color: var(--muted);
    }

    .uc03-delete .panel-content {
        padding: 26px;
    }

    .uc03-delete .destination-identity {
        display: flex;
        align-items: center;
        gap: 18px;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 24px;
    }

    .uc03-delete .destination-photo {
        width: 105px;
        height: 100px;
        flex-shrink: 0;
        border-radius: 11px;
        overflow: hidden;
        background: #E7F2EB;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .uc03-delete .destination-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .uc03-delete .destination-name {
        font-size: 17px;
        font-weight: 700;
        overflow-wrap: anywhere;
        margin-bottom: 7px;
    }

    .uc03-delete .destination-location {
        font-size: 12px;
        color: var(--muted);
        overflow-wrap: anywhere;
        line-height: 1.7;
    }

    .uc03-delete .status-label {
        display: inline-block;
        font-size: 10px;
        font-weight: 600;
        padding: 6px 9px;
        border-radius: 7px;
        background: #EDF3EF;
        color: #42634F;
        margin-top: 10px;
    }

    .uc03-delete .section-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .uc03-delete .impact-box {
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .uc03-delete .impact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 16px;
    }

    .uc03-delete .impact-item:last-child {
        margin-bottom: 0;
    }

    .uc03-delete .impact-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #FCE8E8;
        color: #B94040;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .uc03-delete .safe-icon {
        background: #E7F2EB;
        color: #176B53;
    }

    .uc03-delete .confirmation-box {
        background: rgba(185,64,64,.04);
        border: 1px solid rgba(185,64,64,.20);
        padding: 18px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .uc03-delete .form-check-label {
        font-size: 13px;
        line-height: 1.8;
        cursor: pointer;
    }

    .uc03-delete .form-check-input:checked {
        background-color: #B94040;
        border-color: #B94040;
    }

    .uc03-delete .action-panel {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 20px;
        border-top: 1px solid var(--border);
    }

    .uc03-delete .btn {
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .uc03-delete .btn-delete {
        background: #B94040;
        border-color: #B94040;
        color: #FFFFFF;
    }

    .uc03-delete .btn-delete:hover {
        background: #9C3030;
        border-color: #9C3030;
        color: #FFFFFF;
    }

    .uc03-delete .btn-delete:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    @media (max-width: 767px) {
        .uc03-delete .panel-content {
            padding: 18px;
        }

        .uc03-delete .destination-photo {
            width: 75px;
            height: 80px;
        }

        .uc03-delete .destination-name {
            font-size: 15px;
        }

        .uc03-delete .action-panel .btn {
            flex: 1;
        }
    }
        /* ========================================
       UC-03 — PREMIUM DELETE CONFIRMATION
       EMERALD & GOLD
       ======================================== */

    .pt-manager .pt-main {
        --delete-emerald: #103F32;
        --delete-gold: #C5A467;
        --delete-danger: #B94040;
    }

    /* Panel konfirmasi */

    .pt-manager .pt-main .card {
        border-radius: 18px;
        border-color: #E4E9E4;
        box-shadow: 0 5px 20px rgba(16,63,50,.035);
    }

    .pt-manager .pt-main .card-title {
        font-weight: 700;
        letter-spacing: -.3px;
    }

    .pt-manager .pt-main .card-header {
        background: transparent;
        border-bottom: 1px solid #E4E9E4;
        padding: 20px 24px;
    }

    /* Informasi destinasi */

    .pt-manager .pt-main .card img {
        border-radius: 14px;
        object-fit: cover;
    }

    /* Informasi peringatan */

    .pt-manager .pt-main .alert {
        border-radius: 12px;
        padding: 18px 20px;
        font-size: 13px;
        line-height: 1.8;
    }

    .pt-manager .pt-main .alert-warning {
        background: #FBF6EB;
        border: 1px solid #E8D9BB;
        color: #80632F;
    }

    .pt-manager .pt-main .alert-danger {
        background: #FDF1F1;
        border: 1px solid #F1CECE;
        color: #A63B3B;
    }

    /* Checkbox konfirmasi */

    .pt-manager .pt-main .form-check-input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .pt-manager .pt-main .form-check-input:checked {
        background-color: #B94040;
        border-color: #B94040;
    }

    .pt-manager .pt-main .form-check-input:focus {
        border-color: #B94040;
        box-shadow: 0 0 0 3px rgba(185,64,64,.12);
    }

    .pt-manager .pt-main .form-check-label {
        font-size: 13px;
        line-height: 1.8;
        cursor: pointer;
    }

    /* Tombol batal */

    .pt-manager .pt-main .btn-outline-secondary {
        border-radius: 10px;
        padding: 12px 22px;
        font-weight: 500;
    }

    .pt-manager .pt-main .btn-outline-secondary:hover {
        background: #E7F0E9;
        border-color: #176B53;
        color: #103F32;
    }

    /* Tombol penghapusan */

    .pt-manager .pt-main .btn-danger {
        background: #B94040;
        border-color: #B94040;
        color: #FFFFFF;
        border-radius: 10px;
        padding: 12px 22px;
        font-weight: 600;
        transition: background .2s ease,
                    box-shadow .2s ease;
    }

    .pt-manager .pt-main .btn-danger:not(:disabled):hover {
        background: #9E3030;
        border-color: #9E3030;
        box-shadow: 0 4px 12px rgba(185,64,64,.15);
    }

    .pt-manager .pt-main .btn-danger:disabled {
        opacity: .5;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Validasi sistem */

    .pt-manager .pt-main .invalid-feedback {
        font-size: 11px;
    }

    @media (max-width: 767px) {

        .pt-manager .pt-main .card-header {
            padding: 16px;
        }

        .pt-manager .pt-main .alert {
            padding: 15px;
        }

        .pt-manager .pt-main .btn {
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .pt-manager .pt-main .btn-danger {
            transition: none;
        }
    }
</style>

<div class="uc03-delete">

    {{-- Navigasi kembali --}}
    <a href="{{ route(
        'pengelola.tiket-destinasi.detail',
        $destinasi->id
    ) }}"
       class="text-secondary text-decoration-none small">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Detail Destinasi

    </a>

    <div class="my-4">

        <h2 class="page-heading">
            Konfirmasi Penghapusan
        </h2>

        <p class="page-description mb-0">
            Periksa informasi dan dampak penghapusan
            sebelum melanjutkan tindakan.
        </p>

    </div>

    {{-- Notifikasi kegagalan --}}
    @if(session('error'))

        <div class="alert alert-danger rounded-3"
             role="alert">

            {{ session('error') }}

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger rounded-3"
             role="alert">

            <strong>Penghapusan belum dapat dilakukan.</strong>

            <ul class="small mb-0 mt-2">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <section class="delete-panel">

        {{-- Header konfirmasi --}}
        <div class="warning-header">

            <div class="warning-icon">

                <i class="bi {{ $hapusPermanen
                    ? 'bi-trash3'
                    : 'bi-archive' }}">
                </i>

            </div>

            <h3 class="warning-title">

                Hapus Destinasi Ini?

            </h3>

            <p class="warning-description">

                @if($hapusPermanen)

                    Destinasi ini memenuhi persyaratan
                    untuk dihapus secara permanen.
                    Data yang telah dihapus tidak dapat
                    dikembalikan.

                @else

                    Destinasi ini memiliki riwayat atau
                    keterkaitan data. Sistem akan
                    menyembunyikan destinasi dengan tetap
                    mempertahankan riwayatnya.

                @endif

            </p>

        </div>

        <div class="panel-content">

            {{-- Identitas destinasi --}}
            <div class="destination-identity">

                <div class="destination-photo">

                    @if(filled($destinasi->image_path))

                        <img src="{{ $destinasi->image_url }}"
                             alt="Foto {{ $destinasi->name }}">

                    @else

                        <i class="bi bi-image fs-2"></i>

                    @endif

                </div>

                <div class="flex-grow-1">

                    <div class="small text-secondary mb-2">

                        {{ $destinasi->kategori
                            ?? 'Belum dikategorikan' }}

                    </div>

                    <h4 class="destination-name">
                        {{ $destinasi->name }}
                    </h4>

                    <div class="destination-location">

                        <i class="bi bi-geo-alt me-1"></i>

                        {{ $destinasi->location
                            ?? 'Alamat belum dilengkapi' }}

                    </div>

                    <span class="status-label">

                        {{ $destinasi->status_publikasi }}

                    </span>

                </div>

            </div>

            {{-- Dampak penghapusan --}}
            <h3 class="section-title">

                Dampak Penghapusan

            </h3>

            <div class="impact-box">

                @if($hapusPermanen)

                    {{-- Hard Delete --}}
                    <div class="impact-item">

                        <div class="impact-icon">
                            <i class="bi bi-database-x"></i>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Data dihapus secara permanen
                            </div>

                            <div class="text-secondary small">
                                Informasi destinasi beserta
                                tiketnya akan dihapus
                                dari database.
                            </div>

                        </div>

                    </div>

                    <div class="impact-item">

                        <div class="impact-icon">
                            <i class="bi bi-calendar-x"></i>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Jadwal terkait ikut dihapus
                            </div>

                            <div class="text-secondary small">
                                Jadwal dan kuota yang terkait
                                dengan destinasi ini
                                akan ikut dihapus.
                            </div>

                        </div>

                    </div>

                    <div class="impact-item">

                        <div class="impact-icon">
                            <i class="bi bi-images"></i>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Media destinasi dibersihkan
                            </div>

                            <div class="text-secondary small">
                                Sistem akan membersihkan
                                media unggahan yang dikelola
                                oleh fitur ini.
                            </div>

                        </div>

                    </div>

                @else

                    {{-- Soft Delete --}}
                    <div class="impact-item">

                        <div class="impact-icon">
                            <i class="bi bi-eye-slash"></i>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Destinasi disembunyikan
                            </div>

                            <div class="text-secondary small">
                                Destinasi tidak lagi
                                ditampilkan dalam daftar
                                pengelolaan aktif.
                            </div>

                        </div>

                    </div>

                    <div class="impact-item">

                        <div class="impact-icon safe-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Riwayat tetap dipertahankan
                            </div>

                            <div class="text-secondary small">
                                Data pemesanan dan ulasan
                                tidak dihapus dari database.
                            </div>

                        </div>

                    </div>

                    <div class="impact-item">

                        <div class="impact-icon safe-icon">
                            <i class="bi bi-archive"></i>
                        </div>

                        <div>

                            <div class="fw-semibold">
                                Data destinasi tetap tersimpan
                            </div>

                            <div class="text-secondary small">
                                Informasi, jadwal, dan media
                                tetap dipertahankan untuk
                                menjaga keterkaitan data.
                            </div>

                        </div>

                    </div>

                @endif

            </div>

            {{-- Form konfirmasi penghapusan --}}
            <form method="POST"
                  action="{{ route(
                      'pengelola.tiket-destinasi.hapus',
                      $destinasi->id
                  ) }}"
                  id="formHapus">

                @csrf
                @method('DELETE')

                <div class="confirmation-box">

                    <div class="form-check">

                        <input type="checkbox"
                               name="konfirmasi"
                               id="konfirmasi"
                               value="1"
                               class="form-check-input"
                               @checked(old('konfirmasi'))
                               required>

                        <label for="konfirmasi"
                               class="form-check-label">

                            Saya telah memahami dampak
                            penghapusan dan menyetujui
                            penghapusan destinasi ini.

                        </label>

                    </div>

                    @error('konfirmasi')

                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

                <div class="action-panel">

                    <a href="{{ route(
                        'pengelola.tiket-destinasi.detail',
                        $destinasi->id
                    ) }}"
                       class="btn btn-outline-secondary px-4 py-3">

                        Batal

                    </a>

                    <button type="submit"
                            id="btnHapus"
                            class="btn btn-delete px-4 py-3">

                        <i class="bi bi-trash3 me-2"></i>
                        Hapus Destinasi

                    </button>

                </div>

            </form>

        </div>

    </section>

    <div class="text-center small text-secondary mb-4">

        <i class="bi bi-shield-check me-1"></i>

        Sistem akan memeriksa kembali persyaratan
        sebelum melakukan penghapusan.

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const konfirmasi =
            document.getElementById('konfirmasi');

        const btnHapus =
            document.getElementById('btnHapus');

        const form =
            document.getElementById('formHapus');

        function aturTombol() {

            btnHapus.disabled = !konfirmasi.checked;

        }

        aturTombol();

        konfirmasi.addEventListener(
            'change',
            aturTombol
        );

        // Mencegah pengiriman formulir berulang
        form.addEventListener('submit', function (event) {

            if (!konfirmasi.checked) {

                event.preventDefault();
                return;

            }

            btnHapus.disabled = true;

            btnHapus.textContent =
                'Memproses penghapusan...';

        });

        window.addEventListener('pageshow', function () {

            btnHapus.innerHTML =
                '<i class="bi bi-trash3 me-2"></i>'
                + 'Hapus Destinasi';

            aturTombol();

        });

    });
</script>

@endsection
