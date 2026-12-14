
@extends('layouts.pengelola')

@section('title', 'Ubah Destinasi | PandeglangTrip')
@section('page-title', 'Ubah Tiket Destinasi')

@section('manager-content')

@php
    $destinasi = $detailTiketDestinasi;
    $ubahInformasi = $bagian === 'informasi';
    $wajib = $destinasi->isPublished();

    $judul = $ubahInformasi
        ? 'Ubah Informasi Destinasi'
        : 'Ubah Pengaturan Tiket';

    $kategoriList = [
        'Pantai',
        'Wisata Alam',
        'Air Terjun',
        'Wisata Budaya',
        'Wisata Religi',
        'Wisata Edukasi',
        'Wisata Rekreasi',
        'Lainnya',
    ];

    $kategoriSaatIni = old(
        'kategori',
        $destinasi->kategori
    );

    if (
        filled($kategoriSaatIni)
        && !in_array($kategoriSaatIni, $kategoriList, true)
    ) {
        $kategoriList[] = $kategoriSaatIni;
    }
@endphp

<style>
    .uc03-edit {
        --primary: #176B53;
        --surface: var(--bs-body-bg, #FFFFFF);
        --border: var(--bs-border-color, #E5EBE7);
        --muted: var(--bs-secondary-color, #78877F);
    }

    .uc03-edit .page-heading {
        font-size: clamp(22px, 3vw, 27px);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .uc03-edit .page-description {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.8;
    }

    .uc03-edit .identity-panel {
        background: linear-gradient(
            120deg, #103F32, #237D61
        );
        color: #FFFFFF;
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .uc03-edit .identity-photo {
        width: 90px;
        height: 90px;
        flex-shrink: 0;
        border-radius: 14px;
        overflow: hidden;
        background: rgba(255,255,255,.12);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .uc03-edit .identity-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .uc03-edit .identity-name {
        font-size: 22px;
        font-weight: 700;
        overflow-wrap: anywhere;
        margin-bottom: 8px;
    }

    .uc03-edit .identity-location {
        font-size: 12px;
        color: #D5E9DF;
        overflow-wrap: anywhere;
    }

    .uc03-edit .status-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        padding: 6px 11px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .uc03-edit .edit-navigation {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 1px solid var(--border);
        margin-bottom: 24px;
    }

    .uc03-edit .edit-tab {
        padding: 13px 20px;
        color: var(--muted);
        border-bottom: 3px solid transparent;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .uc03-edit .edit-tab.active {
        color: var(--primary);
        border-bottom-color: var(--primary);
    }

    .uc03-edit .form-panel,
    .uc03-edit .side-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .uc03-edit .section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 20px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .uc03-edit .section-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        background: #E7F2EB;
        border-radius: 12px;
        font-size: 19px;
    }

    .uc03-edit .section-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .uc03-edit .section-description {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 0;
    }

    .uc03-edit .form-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .uc03-edit .form-control,
    .uc03-edit .form-select {
        min-height: 46px;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 13px;
    }

    .uc03-edit .form-control:focus,
    .uc03-edit .form-select:focus {
        border-color: #47977D;
        box-shadow: 0 0 0 3px rgba(23,107,83,.10);
    }

    .uc03-edit textarea {
        resize: vertical;
        line-height: 1.8;
    }

    .uc03-edit .field-help {
        color: var(--muted);
        font-size: 11px;
        margin-top: 8px;
        line-height: 1.7;
    }

    .uc03-edit .media-box {
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px;
        height: 100%;
    }

    .uc03-edit .media-preview {
        width: 100%;
        height: 190px;
        border-radius: 10px;
        object-fit: contain;
        background: #EDF3EF;
        margin-bottom: 15px;
    }

    .uc03-edit .media-placeholder {
        height: 190px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 12px;
        background: #EDF3EF;
        color: var(--primary);
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .uc03-edit .ticket-preview {
        background: linear-gradient(
            125deg, #103F32, #237D61
        );
        border-radius: 16px;
        padding: 22px;
        color: #FFFFFF;
    }

    .uc03-edit .ticket-price {
        font-size: 26px;
        font-weight: 700;
        margin: 12px 0;
        overflow-wrap: anywhere;
    }

    .uc03-edit .ticket-divider {
        border-top: 1px dashed rgba(255,255,255,.4);
        margin: 18px 0;
    }

    .uc03-edit .information-note {
        background: rgba(23,107,83,.06);
        border: 1px solid rgba(23,107,83,.15);
        padding: 16px;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .uc03-edit .action-panel {
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--surface);
        padding: 20px;
    }

    .uc03-edit .btn {
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .uc03-edit .btn-save {
        color: #FFFFFF;
        background: #176B53;
        border-color: #176B53;
    }

    .uc03-edit .btn-save:hover {
        color: #FFFFFF;
        background: #10513F;
    }

    @media (min-width: 1200px) {
        .uc03-edit .sticky-panel {
            position: sticky;
            top: 24px;
        }
    }

    @media (max-width: 767px) {
        .uc03-edit .form-panel,
        .uc03-edit .side-panel {
            padding: 18px;
        }

        .uc03-edit .identity-panel {
            padding: 18px;
        }

        .uc03-edit .identity-photo {
            width: 65px;
            height: 65px;
        }

        .uc03-edit .identity-name {
            font-size: 18px;
        }

        .uc03-edit .edit-tab {
            padding: 12px 10px;
        }
    }
        /* ========================================
       UC-03 — PREMIUM DESTINATION EDIT
       EMERALD & GOLD
       ======================================== */

    .pt-manager .pt-main {
        --edit-emerald: #103F32;
        --edit-green: #176B53;
        --edit-gold: #C5A467;
        --edit-gold-soft: #F4EDDE;
    }

    /* Panel utama */

    .pt-manager .pt-main .card {
        border-radius: 18px;
        border-color: #E4E9E4;
        box-shadow: 0 5px 20px rgba(16,63,50,.035);
    }

    .pt-manager .pt-main .card-title {
        font-weight: 700;
        letter-spacing: -.3px;
    }

    /* Navigasi perubahan informasi */

    .pt-manager .pt-main .nav-tabs {
        gap: 8px;
        border-bottom: 1px solid #E4E9E4;
    }

    .pt-manager .pt-main .nav-tabs .nav-link {
        border: 1px solid transparent;
        border-radius: 10px 10px 0 0;
        color: #78877F;
        font-weight: 500;
        padding: 14px 20px;
        transition: background .2s ease;
    }

    .pt-manager .pt-main .nav-tabs .nav-link:hover {
        background: #F4EDDE;
        color: #103F32;
    }

    .pt-manager .pt-main .nav-tabs .nav-link.active {
        background: #E7F0E9;
        color: #103F32;
        border-bottom: 3px solid #C5A467;
        font-weight: 700;
    }

    /* Label formulir */

    .pt-manager .pt-main .form-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    /* Input perubahan */

    .pt-manager .pt-main .form-control,
    .pt-manager .pt-main .form-select {
        border-radius: 10px;
        min-height: 46px;
        border-color: #DCE5DE;
        font-size: 13px;
        transition: border-color .2s ease,
                    box-shadow .2s ease;
    }

    .pt-manager .pt-main .form-control:focus,
    .pt-manager .pt-main .form-select:focus {
        border-color: #C5A467;
        box-shadow: 0 0 0 3px rgba(197,164,103,.12);
    }

    .pt-manager .pt-main textarea.form-control {
        min-height: 115px;
        line-height: 1.8;
    }

    .pt-manager .pt-main .form-text {
        font-size: 11px;
        line-height: 1.7;
    }

    /* Unggah dan preview media */

    .pt-manager .pt-main input[type="file"] {
        border: 1px dashed #C5A467;
        border-radius: 12px;
        padding: 10px;
    }

    .pt-manager .pt-main input[type="file"]::file-selector-button {
        background: #F4EDDE;
        color: #80632F;
        border: none;
        border-radius: 7px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        margin-right: 12px;
    }

    .pt-manager .pt-main .card img,
    .pt-manager .pt-main video {
        border-radius: 14px;
        max-width: 100%;
    }

    /* Tombol simpan perubahan */

    .pt-manager .pt-main .btn-primary,
    .pt-manager .pt-main .btn-success {
        background: linear-gradient(
            120deg, #103F32, #176B53
        );
        border-color: #176B53;
        border-radius: 10px;
        padding: 12px 22px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(16,63,50,.10);
    }

    .pt-manager .pt-main .btn-primary:hover,
    .pt-manager .pt-main .btn-success:hover {
        background: #0B3026;
        border-color: #C5A467;
        color: #E5D1A5;
    }

    /* Tombol batal */

    .pt-manager .pt-main .btn-outline-secondary {
        border-radius: 10px;
        padding: 12px 22px;
    }

    /* Status keaktifan tiket */

    .pt-manager .pt-main .form-check-input:checked {
        background-color: #176B53;
        border-color: #176B53;
    }

    .pt-manager .pt-main .form-check-input:focus {
        border-color: #C5A467;
        box-shadow: 0 0 0 3px rgba(197,164,103,.12);
    }

    /* Notifikasi dan validasi */

    .pt-manager .pt-main .alert {
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.8;
    }

    .pt-manager .pt-main .form-control.is-invalid,
    .pt-manager .pt-main .form-select.is-invalid {
        border-color: var(--bs-danger, #DC3545);
    }

    .pt-manager .pt-main .invalid-feedback {
        font-size: 11px;
    }

    @media (max-width: 767px) {

        .pt-manager .pt-main .form-control,
        .pt-manager .pt-main .form-select {
            font-size: 16px;
        }

        .pt-manager .pt-main .nav-tabs .nav-link {
            padding: 12px;
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .pt-manager .pt-main .form-control,
        .pt-manager .pt-main .form-select,
        .pt-manager .pt-main .nav-link {
            transition: none;
        }
    }
</style>

<div class="uc03-edit">

    {{-- Navigasi kembali --}}
    <a href="{{ route(
        'pengelola.tiket-destinasi.detail',
        $destinasi->id
    ) }}"
       class="text-secondary text-decoration-none small">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Detail Destinasi

    </a>

    {{-- Header --}}
    <div class="my-4">

        <h2 class="page-heading">
            {{ $judul }}
        </h2>

        <p class="page-description mb-0">
            Perbarui informasi yang diperlukan agar data
            destinasi wisata Anda tetap akurat.
        </p>

    </div>

    {{-- Identitas destinasi --}}
    <section class="identity-panel">

        <div class="d-flex align-items-center gap-3">

            <div class="identity-photo">

                @if(filled($destinasi->image_path))

                    <img src="{{ $destinasi->image_url }}"
                         alt="Foto {{ $destinasi->name }}">

                @else

                    <i class="bi bi-image fs-2"></i>

                @endif

            </div>

            <div class="flex-grow-1">

                <div class="small mb-2">
                    {{ $destinasi->kategori
                        ?? 'Belum dikategorikan' }}
                </div>

                <h3 class="identity-name">
                    {{ $destinasi->name }}
                </h3>

                <div class="identity-location mb-3">

                    <i class="bi bi-geo-alt me-1"></i>

                    {{ $destinasi->location
                        ?? 'Alamat belum dilengkapi' }}

                </div>

                <span class="status-label">
                    {{ $destinasi->status_publikasi }}
                </span>

            </div>

        </div>

    </section>

    {{-- Navigasi pilihan perubahan --}}
    <nav class="edit-navigation"
         aria-label="Pilihan perubahan">

        <a href="{{ route(
            'pengelola.tiket-destinasi.ubah',
            [
                'idTiket' => $destinasi->id,
                'bagian' => 'informasi'
            ]
        ) }}"
           class="edit-tab {{ $ubahInformasi ? 'active' : '' }}">

            <i class="bi bi-info-circle me-2"></i>
            Ubah Informasi

        </a>

        <a href="{{ route(
            'pengelola.tiket-destinasi.ubah',
            [
                'idTiket' => $destinasi->id,
                'bagian' => 'tiket'
            ]
        ) }}"
           class="edit-tab {{ !$ubahInformasi ? 'active' : '' }}">

            <i class="bi bi-ticket-perforated me-2"></i>
            Ubah Tiket

        </a>

    </nav>

    {{-- Notifikasi --}}
    @if(session('error'))

        <div class="alert alert-danger rounded-3"
             role="alert">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger rounded-3"
             role="alert">

            <strong>Periksa kembali data perubahan.</strong>

            <ul class="small mb-0 mt-2">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    <form method="POST"
          action="{{ route(
              'pengelola.tiket-destinasi.update',
              [
                  'idTiket' => $destinasi->id,
                  'bagian' => $bagian
              ]
          ) }}"
          enctype="multipart/form-data"
          id="formPerubahan">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-xl-8">

                @if($ubahInformasi)

                    {{-- Informasi destinasi --}}
                    <section class="form-panel">

                        <div class="section-header">

                            <div class="section-icon">
                                <i class="bi bi-info-circle"></i>
                            </div>

                            <div>

                                <h3 class="section-title">
                                    Informasi Destinasi
                                </h3>

                                <p class="section-description">
                                    Perbarui identitas dan informasi
                                    utama destinasi wisata.
                                </p>

                            </div>

                        </div>

                        <div class="row g-3">

                            <div class="col-md-7">

                                <label for="name"
                                       class="form-label">

                                    Nama Destinasi
                                    <span class="text-danger">*</span>

                                </label>

                                <input type="text"
                                       name="name"
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $destinasi->name) }}"
                                       maxlength="255"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="col-md-5">

                                <label for="kategori"
                                       class="form-label">

                                    Kategori Destinasi

                                    @if($wajib)
                                        <span class="text-danger">*</span>
                                    @endif

                                </label>

                                <select name="kategori"
                                        id="kategori"
                                        class="form-select"
                                        @required($wajib)>

                                    <option value="">
                                        Pilih kategori
                                    </option>

                                    @foreach($kategoriList as $kategori)

                                        <option value="{{ $kategori }}"
                                            @selected($kategoriSaatIni === $kategori)>

                                            {{ $kategori }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-12">

                                <label for="description"
                                       class="form-label">

                                    Deskripsi Destinasi

                                    @if($wajib)
                                        <span class="text-danger">*</span>
                                    @endif

                                </label>

                                <textarea name="description"
                                          id="description"
                                          class="form-control"
                                          rows="5"
                                          @required($wajib)>{{ old('description', $destinasi->description) }}</textarea>

                            </div>

                            <div class="col-12">

                                <label for="location"
                                       class="form-label">

                                    Alamat Destinasi

                                    @if($wajib)
                                        <span class="text-danger">*</span>
                                    @endif

                                </label>

                                <textarea name="location"
                                          id="location"
                                          class="form-control"
                                          rows="3"
                                          maxlength="255"
                                          @required($wajib)>{{ old('location', $destinasi->location) }}</textarea>

                            </div>

                        </div>

                    </section>

                    {{-- Fasilitas dan ketentuan --}}
                    <section class="form-panel">

                        <div class="section-header">

                            <div class="section-icon">
                                <i class="bi bi-grid"></i>
                            </div>

                            <div>

                                <h3 class="section-title">
                                    Fasilitas dan Ketentuan
                                </h3>

                                <p class="section-description">
                                    Sesuaikan fasilitas dan
                                    peraturan kunjungan.
                                </p>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label for="fasilitas"
                                   class="form-label">

                                Fasilitas Destinasi

                                @if($wajib)
                                    <span class="text-danger">*</span>
                                @endif

                            </label>

                            <textarea name="fasilitas"
                                      id="fasilitas"
                                      class="form-control"
                                      rows="4"
                                      @required($wajib)>{{ old('fasilitas', $destinasi->fasilitas) }}</textarea>

                        </div>

                        <div>

                            <label for="ketentuan_umum"
                                   class="form-label">

                                Ketentuan Umum

                                @if($wajib)
                                    <span class="text-danger">*</span>
                                @endif

                            </label>

                            <textarea name="ketentuan_umum"
                                      id="ketentuan_umum"
                                      class="form-control"
                                      rows="4"
                                      @required($wajib)>{{ old('ketentuan_umum', $destinasi->ketentuan_umum) }}</textarea>

                        </div>

                    </section>

                    {{-- Perubahan media --}}
                    <section class="form-panel">

                        <div class="section-header">

                            <div class="section-icon">
                                <i class="bi bi-images"></i>
                            </div>

                            <div>

                                <h3 class="section-title">
                                    Media Destinasi
                                </h3>

                                <p class="section-description">
                                    Unggah media baru apabila
                                    ingin mengganti media sebelumnya.
                                </p>

                            </div>

                        </div>

                        <div class="row g-3">

                            {{-- Foto destinasi --}}
                            <div class="col-md-6">

                                <div class="media-box">

                                    <label for="foto"
                                           class="form-label">

                                        Foto Destinasi

                                    </label>

                                    <img id="fotoPreview"
                                         class="media-preview {{ blank($destinasi->image_path) ? 'd-none' : '' }}"
                                         @if(filled($destinasi->image_path))
                                             src="{{ $destinasi->image_url }}"
                                         @endif
                                         alt="Foto destinasi">

                                    <div id="fotoPlaceholder"
                                         class="media-placeholder {{ filled($destinasi->image_path) ? 'd-none' : '' }}">

                                        <i class="bi bi-image fs-1"></i>

                                        <span class="small">
                                            Belum ada foto
                                        </span>

                                    </div>

                                    <input type="file"
                                           name="foto"
                                           id="foto"
                                           class="form-control"
                                           accept=".jpg,.jpeg,.png,.webp">

                                    <div class="field-help">
                                        JPG, JPEG, PNG, WEBP.
                                        Maksimal 5 MB.
                                    </div>

                                    <div id="fotoError"
                                         class="text-danger small mt-2">
                                    </div>

                                </div>

                            </div>

                            {{-- Video destinasi --}}
                            <div class="col-md-6">

                                <div class="media-box">

                                    <label for="video"
                                           class="form-label">

                                        Video Destinasi

                                    </label>

                                    <video id="videoPreview"
                                           class="media-preview {{ blank($destinasi->video_path) ? 'd-none' : '' }}"
                                           @if(filled($destinasi->video_path))
                                              src="{{ $destinasi->video_url }}"
                                           @endif
                                           controls
                                           preload="metadata">
                                    </video>

                                    <div id="videoPlaceholder"
                                         class="media-placeholder {{ filled($destinasi->video_path) ? 'd-none' : '' }}">

                                        <i class="bi bi-camera-video fs-1"></i>

                                        <span class="small">
                                            Belum ada video
                                        </span>

                                    </div>

                                    <input type="file"
                                           name="video"
                                           id="video"
                                           class="form-control"
                                           accept=".mp4,.webm">

                                    <div class="field-help">
                                        MP4 atau WEBM.
                                        Maksimal 20 MB.
                                    </div>

                                    <div id="videoError"
                                         class="text-danger small mt-2">
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="field-help mt-3">

                            <i class="bi bi-info-circle me-1"></i>

                            Media sebelumnya tetap digunakan
                            apabila tidak ada unggahan baru.

                        </div>

                    </section>

                @else

                    {{-- Formulir khusus tiket --}}
                    <section class="form-panel">

                        <div class="section-header">

                            <div class="section-icon">
                                <i class="bi bi-ticket-perforated"></i>
                            </div>

                            <div>

                                <h3 class="section-title">
                                    Pengaturan Tiket Masuk
                                </h3>

                                <p class="section-description">
                                    Perbarui harga, ketentuan,
                                    dan status ketersediaan tiket.
                                </p>

                            </div>

                        </div>

                        <div class="row g-3">

                            <div class="col-md-7">

                                <label for="price"
                                       class="form-label">

                                    Harga Tiket

                                    @if($wajib)
                                        <span class="text-danger">*</span>
                                    @endif

                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        Rp
                                    </span>

                                    <input type="number"
                                           name="price"
                                           id="price"
                                           class="form-control @error('price') is-invalid @enderror"
                                           value="{{ old('price', $destinasi->price) }}"
                                           min="0"
                                           max="9999999999.99"
                                           step="0.01"
                                           @required($wajib)>

                                    @error('price')

                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>

                                <div class="field-help">
                                    Harga untuk satu tiket masuk.
                                </div>

                            </div>

                            <div class="col-md-5">

                                <label for="is_active"
                                       class="form-label">

                                    Status Tiket
                                    <span class="text-danger">*</span>

                                </label>

                                <select name="is_active"
                                        id="is_active"
                                        class="form-select"
                                        required>

                                    <option value="1"
                                        @selected((string) old(
                                            'is_active',
                                            (int) $destinasi->is_active
                                        ) === '1')>

                                        Aktif

                                    </option>

                                    <option value="0"
                                        @selected((string) old(
                                            'is_active',
                                            (int) $destinasi->is_active
                                        ) === '0')>

                                        Nonaktif

                                    </option>

                                </select>

                            </div>

                            <div class="col-12">

                                <label for="ketentuan_tiket"
                                       class="form-label">

                                    Ketentuan Tiket

                                    @if($wajib)
                                        <span class="text-danger">*</span>
                                    @endif

                                </label>

                                <textarea name="ketentuan_tiket"
                                          id="ketentuan_tiket"
                                          class="form-control"
                                          rows="6"
                                          @required($wajib)>{{ old('ketentuan_tiket', $destinasi->ketentuan_tiket) }}</textarea>

                            </div>

                        </div>

                    </section>

                    <div class="information-note">

                        <div class="d-flex gap-3">

                            <i class="bi bi-shield-check fs-4"></i>

                            <div>

                                <strong>
                                    Riwayat Transaksi Tetap Terjaga
                                </strong>

                                <div class="mt-2">
                                    Perubahan harga tiket hanya
                                    berlaku untuk pemesanan berikutnya.
                                    Harga pada transaksi yang sudah
                                    tercatat tidak akan berubah.
                                </div>

                            </div>

                        </div>

                    </div>

                @endif

                {{-- Tombol tindakan --}}
                <div class="action-panel">

                    <div class="d-flex flex-wrap
                                justify-content-between
                                align-items-center gap-3">

                        <span class="small text-secondary">

                            <i class="bi bi-shield-check me-1"></i>
                            Perubahan disimpan setelah validasi.

                        </span>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route(
                                'pengelola.tiket-destinasi.detail',
                                $destinasi->id
                            ) }}"
                               class="btn btn-outline-secondary px-4 py-3">

                                Batal

                            </a>

                            <button type="submit"
                                    class="btn btn-save px-4 py-3">

                                <i class="bi bi-floppy me-2"></i>
                                Simpan Perubahan

                            </button>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Panel informasi pendukung --}}
            <div class="col-xl-4">

                <aside class="sticky-panel">

                    @if(!$ubahInformasi)

                        <section class="side-panel">

                            <h3 class="section-title mb-3">
                                Pratinjau Tiket
                            </h3>

                            <div class="ticket-preview">

                                <div class="d-flex
                                            align-items-center
                                            justify-content-between">

                                    <span class="small">
                                        TIKET MASUK
                                    </span>

                                    <i class="bi bi-ticket-perforated fs-4"></i>

                                </div>

                                <div class="small mt-3">
                                    {{ $destinasi->name }}
                                </div>

                                <div id="previewHarga"
                                     class="ticket-price">

                                    @if(old('price', $destinasi->price) !== null
                                        && old('price', $destinasi->price) !== '')

                                        Rp {{ number_format(
                                            (float) old('price', $destinasi->price),
                                            2, ',', '.'
                                        ) }}

                                    @else

                                        Belum diatur

                                    @endif

                                </div>

                                <div class="small">
                                    Harga per tiket
                                </div>

                                <div class="ticket-divider"></div>

                                <div class="d-flex justify-content-between">

                                    <span class="small">
                                        Status Tiket
                                    </span>

                                    <strong id="previewStatus"
                                            class="small">

                                        {{ (string) old(
                                            'is_active',
                                            (int) $destinasi->is_active
                                        ) === '1'
                                            ? 'Aktif'
                                            : 'Nonaktif' }}

                                    </strong>

                                </div>

                            </div>

                        </section>

                    @endif

                    <section class="side-panel">

                        <h3 class="section-title mb-3">
                            Panduan Perubahan
                        </h3>

                        @if($ubahInformasi)

                            <div class="d-flex gap-2 mb-3 small">

                                <i class="bi bi-check-circle text-success"></i>

                                Pastikan informasi destinasi
                                sesuai kondisi sebenarnya.

                            </div>

                            <div class="d-flex gap-2 mb-3 small">

                                <i class="bi bi-check-circle text-success"></i>

                                Gunakan foto atau video yang relevan
                                dengan destinasi wisata.

                            </div>

                            <div class="d-flex gap-2 small">

                                <i class="bi bi-check-circle text-success"></i>

                                Media lama dipertahankan
                                jika tidak diganti.

                            </div>

                        @else

                            <div class="d-flex gap-2 mb-3 small">

                                <i class="bi bi-check-circle text-success"></i>

                                Harga tiket tidak boleh negatif.

                            </div>

                            <div class="d-flex gap-2 mb-3 small">

                                <i class="bi bi-check-circle text-success"></i>

                                Ketentuan tiket harus jelas
                                dan mudah dipahami wisatawan.

                            </div>

                            <div class="d-flex gap-2 small">

                                <i class="bi bi-check-circle text-success"></i>

                                Harga transaksi sebelumnya
                                tetap dipertahankan.

                            </div>

                        @endif

                    </section>

                    <div class="information-note">

                        <strong>

                            <i class="bi bi-info-circle me-1"></i>

                            Status Publikasi

                        </strong>

                        <div class="mt-2">

                            @if($destinasi->isDraft())

                                Destinasi masih berstatus Draft.
                                Informasi yang belum lengkap
                                dapat dilengkapi kemudian.

                            @elseif($destinasi->isPublished())

                                Destinasi sedang dipublikasikan.
                                Informasi wajib dan tiket aktif
                                harus tetap dipertahankan.

                            @else

                                Destinasi berstatus Nonaktif.
                                Lengkapi kembali persyaratan
                                sebelum mengaktifkannya.

                            @endif

                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Pratinjau media baru
        function aturPreviewMedia(
            inputId,
            previewId,
            placeholderId,
            errorId,
            format,
            maksimalMB
        ) {
            const input = document.getElementById(inputId);

            if (!input) return;

            const preview =
                document.getElementById(previewId);

            const placeholder =
                document.getElementById(placeholderId);

            const error =
                document.getElementById(errorId);

            const mediaLama =
                preview.getAttribute('src');

            let objectUrl = null;

            function kembalikanMediaLama() {

                if (preview.tagName === 'VIDEO') {
                    preview.pause();
                }

                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }

                if (mediaLama) {

                    preview.src = mediaLama;
                    preview.classList.remove('d-none');
                    placeholder.classList.add('d-none');

                } else {

                    preview.removeAttribute('src');
                    preview.classList.add('d-none');
                    placeholder.classList.remove('d-none');

                }

                if (preview.tagName === 'VIDEO') {
                    preview.load();
                }
            }

            input.addEventListener('change', function () {

                const file = this.files[0];

                error.textContent = '';

                kembalikanMediaLama();

                if (!file) return;

                if (!format.test(file.name)) {

                    error.textContent =
                        'Format berkas tidak sesuai ketentuan.';

                    this.value = '';
                    return;

                }

                if (file.size > maksimalMB * 1024 * 1024) {

                    error.textContent =
                        'Ukuran berkas maksimal '
                        + maksimalMB + ' MB.';

                    this.value = '';
                    return;

                }

                objectUrl = URL.createObjectURL(file);

                preview.src = objectUrl;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');

                if (preview.tagName === 'VIDEO') {
                    preview.load();
                }

            });

            window.addEventListener('pagehide', function () {

                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                }

            });
        }

        aturPreviewMedia(
            'foto',
            'fotoPreview',
            'fotoPlaceholder',
            'fotoError',
            /\.(jpg|jpeg|png|webp)$/i,
            5
        );

        aturPreviewMedia(
            'video',
            'videoPreview',
            'videoPlaceholder',
            'videoError',
            /\.(mp4|webm)$/i,
            20
        );

        // Pratinjau perubahan harga tiket
        const harga = document.getElementById('price');

        if (harga) {

            harga.addEventListener('input', function () {

                document.getElementById(
                    'previewHarga'
                ).textContent = this.value === ''
                    ? 'Belum diatur'
                    : new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 2
                    }).format(Number(this.value));

            });

        }

        // Pratinjau perubahan status tiket
        const status = document.getElementById('is_active');

        if (status) {

            status.addEventListener('change', function () {

                document.getElementById(
                    'previewStatus'
                ).textContent = this.value === '1'
                    ? 'Aktif'
                    : 'Nonaktif';

            });

        }

    });
</script>

@endsection
