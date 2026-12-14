
@extends('layouts.pengelola')

@section('title', 'Tambah Destinasi | PandeglangTrip')
@section('page-title', 'Tambah Tiket Destinasi')

@section('manager-content')

<style>
    .uc03-form {
        --primary: #176B53;
        --surface: var(--bs-body-bg, #FFFFFF);
        --muted: var(--bs-secondary-color, #78877F);
        --border: var(--bs-border-color, #E5EBE7);
    }

    .uc03-form .page-heading {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .uc03-form .page-description {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.8;
    }

    .uc03-form .form-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 26px;
        margin-bottom: 20px;
    }

    .uc03-form .section-number {
        width: 42px;
        height: 42px;
        background: #E7F2EB;
        color: var(--primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .uc03-form .section-title {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .uc03-form .section-description {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 0;
        line-height: 1.7;
    }

    .uc03-form .section-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 20px;
        margin-bottom: 22px;
        border-bottom: 1px solid var(--border);
    }

    .uc03-form .form-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .uc03-form .form-control,
    .uc03-form .form-select {
        min-height: 46px;
        border-radius: 10px;
        font-size: 13px;
        padding: 12px 14px;
    }

    .uc03-form .form-control:focus,
    .uc03-form .form-select:focus {
        border-color: #47977D;
        box-shadow: 0 0 0 3px rgba(23,107,83,.10);
    }

    .uc03-form textarea {
        resize: vertical;
        line-height: 1.8;
    }

    .uc03-form .field-help {
        font-size: 11px;
        color: var(--muted);
        margin-top: 7px;
        line-height: 1.6;
    }

    .uc03-form .upload-area {
        border: 1.5px dashed #9ABBA9;
        border-radius: 14px;
        padding: 24px 16px;
        text-align: center;
        height: 100%;
        transition: border-color .2s ease;
    }

    .uc03-form .upload-area:hover {
        border-color: var(--primary);
    }

    .uc03-form .upload-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #E7F2EB;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 23px;
    }

    .uc03-form .upload-title {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .uc03-form .upload-description {
        font-size: 11px;
        color: var(--muted);
        line-height: 1.8;
    }

    .uc03-form .file-preview {
        width: 100%;
        max-height: 220px;
        object-fit: contain;
        border-radius: 10px;
        margin-top: 15px;
    }

    .uc03-form .preview-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .uc03-form .preview-cover {
        height: 165px;
        background: #E7F2EB;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
    }

    .uc03-form .preview-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .uc03-form .preview-name {
        font-size: 16px;
        font-weight: 700;
        margin-top: 15px;
        overflow-wrap: anywhere;
    }

    .uc03-form .preview-location {
        font-size: 12px;
        color: var(--muted);
        margin-top: 7px;
        overflow-wrap: anywhere;
    }

    .uc03-form .draft-label {
        background: #FFF3DB;
        color: #956A18;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 7px;
    }

    .uc03-form .draft-note {
        background: rgba(23,107,83,.06);
        border: 1px solid rgba(23,107,83,.15);
        border-radius: 13px;
        padding: 16px;
        font-size: 12px;
        line-height: 1.8;
    }

    .uc03-form .action-panel {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
    }

    .uc03-form .btn {
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .uc03-form .btn-save {
        background: #176B53;
        border: 1px solid #176B53;
        color: #FFFFFF;
    }

    .uc03-form .btn-save:hover {
        background: #10513F;
        color: #FFFFFF;
    }

    @media (min-width: 1200px) {
        .uc03-form .sticky-preview {
            position: sticky;
            top: 24px;
        }
    }

    @media (max-width: 767px) {
        .uc03-form .form-panel {
            padding: 18px;
        }

        .uc03-form .page-heading {
            font-size: 22px;
        }
    }
        /* ========================================
       UC-03 — PREMIUM DESTINATION FORM
       EMERALD & GOLD
       ======================================== */

    .pt-manager .pt-main {
        --form-emerald: #103F32;
        --form-green: #176B53;
        --form-gold: #C5A467;
    }

    /* Desain panel formulir */

    .pt-manager .pt-main .card {
        border-radius: 18px;
        border-color: #E4E9E4;
        box-shadow: 0 5px 20px rgba(16,63,50,.025);
    }

    /* Label input */

    .pt-manager .pt-main .form-label {
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    /* Input formulir */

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

    /* Input unggah media */

    .pt-manager .pt-main input[type="file"] {
        border: 1px dashed #C5A467;
        padding: 10px;
        border-radius: 12px;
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

    /* Tombol utama */

    .pt-manager .pt-main .btn-primary {
        background: linear-gradient(
            120deg, #103F32, #176B53
        );
        border-color: #176B53;
        border-radius: 10px;
        padding: 12px 22px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(16,63,50,.10);
    }

    .pt-manager .pt-main .btn-primary:hover {
        background: #0B3026;
        border-color: #C5A467;
        color: #E5D1A5;
    }

    /* Tombol sekunder */

    .pt-manager .pt-main .btn-outline-secondary,
    .pt-manager .pt-main .btn-outline-success {
        border-radius: 10px;
        padding: 12px 22px;
    }

    /* Checkbox dan switch */

    .pt-manager .pt-main .form-check-input:checked {
        background-color: #176B53;
        border-color: #176B53;
    }

    .pt-manager .pt-main .form-check-input:focus {
        border-color: #C5A467;
        box-shadow: 0 0 0 3px rgba(197,164,103,.12);
    }

    /* Mempertahankan penanda kesalahan validasi */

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
    }
</style>

<div class="uc03-form">

    {{-- Navigasi halaman --}}
    <a href="{{ route('pengelola.tiket-destinasi.index') }}"
       class="text-decoration-none text-secondary small">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke Daftar Destinasi

    </a>

    <div class="mt-4 mb-4">

        <div class="d-flex flex-wrap
                    align-items-center gap-3 mb-2">

            <h2 class="page-heading mb-0">
                Tambah Destinasi Baru
            </h2>

            <span class="draft-label">
                <i class="bi bi-file-earmark-text me-1"></i>
                Draft Baru
            </span>

        </div>

        <p class="page-description">
            Lengkapi informasi destinasi dan tiket wisata Anda.
            Simpan sebagai Draft sebelum dipublikasikan.
        </p>

    </div>

    {{-- Notifikasi kegagalan --}}
    @if(session('error'))
        <div class="alert alert-danger rounded-3"
             role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if($errors->any())
        <div class="alert alert-danger rounded-3"
             role="alert">

            <strong>Periksa kembali informasi berikut.</strong>

            <ul class="mb-0 mt-2 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <form method="POST"
          action="{{ route('pengelola.tiket-destinasi.simpan') }}"
          enctype="multipart/form-data"
          id="formDestinasi">

        @csrf

        <div class="row g-4">

            {{-- Bagian formulir utama --}}
            <div class="col-xl-8">

                {{-- 01. Informasi destinasi --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-number">01</div>

                        <div>
                            <h3 class="section-title">
                                Informasi Destinasi
                            </h3>

                            <p class="section-description">
                                Kenalkan destinasi wisata Anda
                                kepada calon pengunjung.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-7">

                            <label for="name" class="form-label">
                                Nama Destinasi
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Pantai Carita"
                                   maxlength="255"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-5">

                            <label for="kategori" class="form-label">
                                Kategori Destinasi
                            </label>

                            <select name="kategori"
                                    id="kategori"
                                    class="form-select">

                                <option value="">Pilih kategori</option>

                                @foreach([
                                    'Pantai',
                                    'Wisata Alam',
                                    'Air Terjun',
                                    'Wisata Budaya',
                                    'Wisata Religi',
                                    'Wisata Edukasi',
                                    'Wisata Rekreasi',
                                    'Lainnya'
                                ] as $kategori)

                                    <option value="{{ $kategori }}"
                                        @selected(old('kategori') === $kategori)>
                                        {{ $kategori }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-12">

                            <label for="description" class="form-label">
                                Deskripsi Destinasi
                            </label>

                            <textarea name="description"
                                      id="description"
                                      class="form-control"
                                      rows="5"
                                      placeholder="Ceritakan daya tarik, suasana, dan keunikan destinasi wisata Anda...">{{ old('description') }}</textarea>

                        </div>

                        <div class="col-12">

                            <label for="location" class="form-label">
                                Alamat Destinasi
                            </label>

                            <textarea name="location"
                                      id="location"
                                      class="form-control"
                                      maxlength="255"
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap destinasi wisata">{{ old('location') }}</textarea>

                        </div>

                    </div>

                </section>

                {{-- 02. Fasilitas dan ketentuan --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-number">02</div>

                        <div>
                            <h3 class="section-title">
                                Fasilitas dan Ketentuan
                            </h3>

                            <p class="section-description">
                                Berikan informasi pendukung
                                untuk kenyamanan pengunjung.
                            </p>
                        </div>

                    </div>

                    <div class="mb-4">

                        <label for="fasilitas" class="form-label">
                            Fasilitas Destinasi
                        </label>

                        <textarea name="fasilitas"
                                  id="fasilitas"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Area parkir, toilet, musala, tempat makan, dan fasilitas lainnya">{{ old('fasilitas') }}</textarea>

                        <div class="field-help">
                            Tuliskan fasilitas yang tersedia
                            di lokasi wisata.
                        </div>

                    </div>

                    <div>

                        <label for="ketentuan_umum" class="form-label">
                            Ketentuan Umum
                        </label>

                        <textarea name="ketentuan_umum"
                                  id="ketentuan_umum"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan peraturan dan ketentuan selama berada di destinasi wisata">{{ old('ketentuan_umum') }}</textarea>

                    </div>

                </section>

                {{-- 03. Media destinasi --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-number">03</div>

                        <div>
                            <h3 class="section-title">
                                Media Destinasi
                            </h3>

                            <p class="section-description">
                                Tampilkan daya tarik destinasi
                                melalui foto atau video.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        {{-- Upload foto --}}
                        <div class="col-md-6">

                            <div class="upload-area">

                                <div class="upload-icon">
                                    <i class="bi bi-image"></i>
                                </div>

                                <div class="upload-title">
                                    Foto Destinasi
                                </div>

                                <p class="upload-description">
                                    JPG, JPEG, PNG, WEBP<br>
                                    Maksimal 5 MB
                                </p>

                                <label for="foto"
                                       class="visually-hidden">
                                    Unggah foto destinasi
                                </label>

                                <input type="file"
                                       name="foto"
                                       id="foto"
                                       class="form-control form-control-sm"
                                       accept=".jpg,.jpeg,.png,.webp">

                                <img id="fotoPreview"
                                     class="file-preview d-none"
                                     alt="Pratinjau foto destinasi">

                                <div id="fotoError"
                                     class="text-danger small mt-2">
                                </div>

                                @error('foto')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        {{-- Upload video --}}
                        <div class="col-md-6">

                            <div class="upload-area">

                                <div class="upload-icon">
                                    <i class="bi bi-camera-video"></i>
                                </div>

                                <div class="upload-title">
                                    Video Destinasi
                                </div>

                                <p class="upload-description">
                                    MP4 atau WEBM<br>
                                    Maksimal 20 MB
                                </p>

                                <label for="video"
                                       class="visually-hidden">
                                    Unggah video destinasi
                                </label>

                                <input type="file"
                                       name="video"
                                       id="video"
                                       class="form-control form-control-sm"
                                       accept=".mp4,.webm">

                                <video id="videoPreview"
                                       class="file-preview d-none"
                                       controls
                                       preload="metadata">
                                </video>

                                <div id="videoError"
                                     class="text-danger small mt-2">
                                </div>

                                @error('video')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                    <div class="field-help mt-3">
                        Minimal satu foto atau video diperlukan
                        ketika destinasi akan dipublikasikan.
                    </div>

                </section>

                {{-- 04. Pengaturan tiket --}}
                <section class="form-panel">

                    <div class="section-header">

                        <div class="section-number">04</div>

                        <div>
                            <h3 class="section-title">
                                Pengaturan Tiket
                            </h3>

                            <p class="section-description">
                                Tentukan harga dan ketentuan
                                tiket masuk destinasi.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-7">

                            <label for="price" class="form-label">
                                Harga Tiket
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    Rp
                                </span>

                                <input type="number"
                                       name="price"
                                       id="price"
                                       class="form-control"
                                       value="{{ old('price') }}"
                                       min="0"
                                       max="9999999999.99"
                                       step="0.01"
                                       placeholder="0">

                            </div>

                            <div class="field-help">
                                Harga untuk satu tiket masuk.
                            </div>

                        </div>

                        <div class="col-md-5">

                            <label for="is_active" class="form-label">
                                Status Tiket
                            </label>

                            <select name="is_active"
                                    id="is_active"
                                    class="form-select">

                                <option value="0"
                                    @selected((string) old('is_active', '0') === '0')>
                                    Nonaktif
                                </option>

                                <option value="1"
                                    @selected((string) old('is_active') === '1')>
                                    Aktif
                                </option>

                            </select>

                        </div>

                        <div class="col-12">

                            <label for="ketentuan_tiket" class="form-label">
                                Ketentuan Tiket
                            </label>

                            <textarea name="ketentuan_tiket"
                                      id="ketentuan_tiket"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Tuliskan ketentuan penggunaan tiket masuk destinasi">{{ old('ketentuan_tiket') }}</textarea>

                        </div>

                    </div>

                </section>

                {{-- Tombol tindakan --}}
                <div class="action-panel">

                    <div class="d-flex flex-wrap
                                justify-content-between
                                align-items-center gap-3">

                        <div class="small text-secondary">
                            <i class="bi bi-lock me-1"></i>
                            Draft belum ditampilkan kepada wisatawan.
                        </div>

                        <div class="d-flex gap-2">

                            <a href="{{ route('pengelola.tiket-destinasi.index') }}"
                               class="btn btn-outline-secondary px-4 py-3">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-save px-4 py-3">

                                <i class="bi bi-floppy me-2"></i>
                                Simpan Draft

                            </button>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Panel pratinjau --}}
            <div class="col-xl-4">

                <aside class="sticky-preview">

                    <div class="preview-panel">

                        <h3 class="section-title">
                            Pratinjau Destinasi
                        </h3>

                        <p class="section-description mb-3">
                            Gambaran informasi yang sedang Anda isi.
                        </p>

                        <div class="preview-cover">

                            <i id="previewPlaceholder"
                               class="bi bi-image fs-1">
                            </i>

                            <img id="cardFotoPreview"
                                 class="d-none"
                                 alt="Pratinjau destinasi">

                        </div>

                        <div class="mt-3">
                            <span class="draft-label">Draft</span>
                        </div>

                        <div id="cardNama"
                             class="preview-name">

                            {{ old('name') ?: 'Nama Destinasi' }}

                        </div>

                        <div class="preview-location">

                            <i class="bi bi-geo-alt me-1"></i>

                            <span id="cardLokasi">
                                {{ old('location') ?: 'Alamat destinasi' }}
                            </span>

                        </div>

                        <hr>

                        <div class="small text-secondary">
                            Harga tiket
                        </div>

                        <div id="cardHarga"
                             class="fs-4 fw-bold mt-1">

                            @if(old('price') !== null && old('price') !== '')
                                Rp {{ number_format((float) old('price'), 2, ',', '.') }}
                            @else
                                Belum diatur
                            @endif

                        </div>

                    </div>

                    <div class="preview-panel">

                        <h3 class="section-title mb-3">
                            Sebelum Dipublikasikan
                        </h3>

                        <div class="d-flex gap-2 mb-3 small">
                            <i class="bi bi-check-circle text-success"></i>
                            Informasi destinasi lengkap
                        </div>

                        <div class="d-flex gap-2 mb-3 small">
                            <i class="bi bi-check-circle text-success"></i>
                            Foto atau video tersedia
                        </div>

                        <div class="d-flex gap-2 mb-3 small">
                            <i class="bi bi-check-circle text-success"></i>
                            Harga dan ketentuan tiket lengkap
                        </div>

                        <div class="d-flex gap-2 mb-3 small">
                            <i class="bi bi-check-circle text-success"></i>
                            Tiket berstatus Aktif
                        </div>

                        <div class="d-flex gap-2 small">
                            <i class="bi bi-check-circle text-success"></i>
                            Jadwal dan kuota telah diatur
                        </div>

                    </div>

                    <div class="draft-note">

                        <div class="fw-bold mb-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Simpan Sekarang, Lengkapi Nanti
                        </div>

                        Anda cukup mengisi nama destinasi
                        untuk menyimpan Draft. Informasi lainnya
                        dapat dilengkapi sebelum publikasi.

                    </div>

                </aside>

            </div>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const nama = document.getElementById('name');
        const lokasi = document.getElementById('location');
        const harga = document.getElementById('price');

        // Pratinjau nama destinasi
        nama.addEventListener('input', function () {
            document.getElementById('cardNama').textContent =
                this.value.trim() || 'Nama Destinasi';
        });

        // Pratinjau alamat destinasi
        lokasi.addEventListener('input', function () {
            document.getElementById('cardLokasi').textContent =
                this.value.trim() || 'Alamat destinasi';
        });

        // Pratinjau harga tiket
        harga.addEventListener('input', function () {

            document.getElementById('cardHarga').textContent =
                this.value === ''
                    ? 'Belum diatur'
                    : new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 2
                    }).format(Number(this.value));

        });

        let fotoUrl = null;
        let videoUrl = null;

        // Validasi dan pratinjau foto
        document.getElementById('foto')
            .addEventListener('change', function () {

                const file = this.files[0];

                const error =
                    document.getElementById('fotoError');

                const preview =
                    document.getElementById('fotoPreview');

                const cardPreview =
                    document.getElementById('cardFotoPreview');

                const placeholder =
                    document.getElementById('previewPlaceholder');

                error.textContent = '';

                if (fotoUrl) {
                    URL.revokeObjectURL(fotoUrl);
                    fotoUrl = null;
                }

                preview.removeAttribute('src');
                cardPreview.removeAttribute('src');

                preview.classList.add('d-none');
                cardPreview.classList.add('d-none');
                placeholder.classList.remove('d-none');

                if (!file) return;

                const format = /\.(jpg|jpeg|png|webp)$/i;

                if (!format.test(file.name)) {

                    error.textContent =
                        'Format foto tidak sesuai.';

                    this.value = '';
                    return;

                }

                if (file.size > 5 * 1024 * 1024) {

                    error.textContent =
                        'Ukuran foto maksimal 5 MB.';

                    this.value = '';
                    return;

                }

                fotoUrl = URL.createObjectURL(file);

                preview.src = fotoUrl;
                cardPreview.src = fotoUrl;

                preview.classList.remove('d-none');
                cardPreview.classList.remove('d-none');
                placeholder.classList.add('d-none');

            });

        // Validasi dan pratinjau video
        document.getElementById('video')
            .addEventListener('change', function () {

                const file = this.files[0];

                const error =
                    document.getElementById('videoError');

                const preview =
                    document.getElementById('videoPreview');

                error.textContent = '';

                preview.pause();

                if (videoUrl) {
                    URL.revokeObjectURL(videoUrl);
                    videoUrl = null;
                }

                preview.removeAttribute('src');
                preview.load();
                preview.classList.add('d-none');

                if (!file) return;

                if (!/\.(mp4|webm)$/i.test(file.name)) {

                    error.textContent =
                        'Format video harus MP4 atau WEBM.';

                    this.value = '';
                    return;

                }

                if (file.size > 20 * 1024 * 1024) {

                    error.textContent =
                        'Ukuran video maksimal 20 MB.';

                    this.value = '';
                    return;

                }

                videoUrl = URL.createObjectURL(file);

                preview.src = videoUrl;
                preview.classList.remove('d-none');

            });

        window.addEventListener('pagehide', function () {
            if (fotoUrl) URL.revokeObjectURL(fotoUrl);
            if (videoUrl) URL.revokeObjectURL(videoUrl);
        });

    });
</script>

@endsection
