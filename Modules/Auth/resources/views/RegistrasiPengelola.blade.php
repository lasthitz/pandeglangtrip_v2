
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Pengelola | PandeglangTrip</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <style>
        :root {
            --primary: #103D2E;
            --secondary: #237653;
            --gold: #C5A66B;
            --background: #F5F7F3;
            --white: #FFFFFF;
            --text: #20382D;
            --muted: #718078;
            --border: #DCE5DE;
            --light-green: #E8F2EB;
            --danger: #B42318;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
            line-height: 1.6;
        }

        button, input, textarea {
            font: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 270px;
            background: var(--primary);
            color: white;
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--gold);
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 24px;
            font-weight: 700;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 700;
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 1px;
            color: #B8D2C2;
        }

        .nav-title {
            color: #A9C6B5;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin-bottom: 14px;
        }

        .nav-item {
            display: block;
            padding: 14px 15px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #E3EEE7;
            border-radius: 8px;
            font-size: 13px;
        }

        .nav-item.active {
            background: var(--secondary);
            color: white;
            font-weight: 600;
        }

        .nav-item.disabled {
            cursor: not-allowed;
            opacity: .65;
        }

        .sidebar-footer {
            margin-top: auto;
            color: #B8D2C2;
            font-size: 12px;
            padding-top: 20px;
            border-top: 1px solid #FFFFFF25;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 0;
            min-height: 100vh;
}

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            font-weight: 600;
        }

        .menu-button {
            background: transparent;
            border: none;
            color: var(--primary);
            cursor: pointer;
            font-size: 24px;
        }

        .account {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 13px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--light-green);
            color: var(--primary);
            display: grid;
            place-items: center;
            font-weight: 600;
        }

        .content {
            max-width: 1000px;
            padding: 40px 24px;
            margin: 0 auto;
        }

        .breadcrumb {
            font-size: 11px;
            color: var(--secondary);
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .page-title {
            font-size: 30px;
            line-height: 1.3;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .page-description {
            color: var(--muted);
            margin-bottom: 26px;
        }

        /* STEPPER */

        .stepper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .step {
            display: flex;
            align-items: center;
            flex: 1;
            gap: 10px;
            color: var(--muted);
            font-size: 13px;
        }

        .step-number {
            min-width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--light-green);
            color: var(--secondary);
            display: grid;
            place-items: center;
            font-weight: 600;
        }

        .step.active {
            color: var(--primary);
            font-weight: 600;
        }

        .step.active .step-number {
            background: var(--primary);
            color: white;
        }

        /* FORM CARD */

        .form-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
        }

        .card-header {
            margin-bottom: 25px;
        }

        .card-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .card-description {
            color: var(--muted);
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .required {
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 14px;
            background: #FAFCFA;
            color: var(--text);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px #23765315;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .helper-text {
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
        }

        /* FILE UPLOAD */

        .upload-area {
            border: 1px dashed #A6C4B0;
            border-radius: 10px;
            background: #F8FBF8;
            padding: 22px;
        }

        .upload-area input[type="file"] {
            width: 100%;
            font-size: 13px;
        }

        .upload-area input::file-selector-button {
            background: var(--light-green);
            color: var(--primary);
            border: none;
            border-radius: 6px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 12px;
        }

        .upload-title {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .preview-image {
            display: none;
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 15px;
        }

        /* BUTTON */

        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        .form-actions.right {
            justify-content: flex-end;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            border: 1px solid var(--primary);
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 1px solid var(--border);
        }

        /* VALIDASI */

        .error-message {
            color: var(--danger);
            font-size: 12px;
            margin-top: 6px;
        }

        .error-alert {
            background: #FEF3F2;
            border: 1px solid #FECDCA;
            color: var(--danger);
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-alert ul {
            padding-left: 18px;
            margin-top: 6px;
        }

        /* PERJANJIAN */

        .agreement-box {
            background: var(--background);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .agreement-box h3 {
            font-size: 15px;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .agreement-box ol {
            padding-left: 20px;
        }

        .agreement-box li {
            margin-bottom: 10px;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .checkbox-group input {
            accent-color: var(--secondary);
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 3px;
        }

        /* RINGKASAN DATA */

        .summary {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .summary h3 {
            color: var(--primary);
            margin-bottom: 12px;
            font-size: 16px;
        }

        .summary-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            overflow-wrap: anywhere;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: var(--muted);
        }

        .file-status {
            color: var(--secondary);
            font-weight: 600;
        }

        /* HALAMAN BERHASIL */

        .success-card {
            text-align: center;
            padding: 55px 25px;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--light-green);
            color: var(--secondary);
            display: grid;
            place-items: center;
            font-size: 42px;
            margin: 0 auto 24px;
        }

        .success-card h2 {
            color: var(--primary);
            font-size: 25px;
            margin-bottom: 12px;
        }

        .success-card p {
            color: var(--muted);
            margin-bottom: 24px;
        }

        /* SIDEBAR COLLAPSED */

        body.sidebar-closed .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-closed .main {
            margin-left: 0;
        }

        .overlay {
            display: none;
        }

        /* RESPONSIVE MOBILE */

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 270px;
            }

            .main {
                margin-left: 0;
            }

            body.mobile-menu-open .sidebar {
                transform: translateX(0);
            }

            body.mobile-menu-open .overlay {
                display: block;
                position: fixed;
                inset: 0;
                background: #00000055;
                z-index: 99;
            }

            .topbar {
                height: 66px;
                padding: 0 18px;
            }

            .account-name {
                display: none;
            }

            .content {
                padding: 20px 16px;
            }

            .page-title {
                font-size: 25px;
            }

            .page-description {
                font-size: 13px;
            }

            .stepper {
                padding: 16px 10px;
                gap: 8px;
            }

            .step {
                flex-direction: column;
                text-align: center;
                font-size: 10px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .card-title {
                font-size: 18px;
            }

            .summary-row {
                grid-template-columns: 1fr;
                gap: 4px;
            }

            .form-actions {
                flex-wrap: wrap;
            }

            .form-actions .btn {
                flex: 1;
            }
        }
        /* UPLOAD MODERN */

.upload-modern {
    padding: 28px;
    border: 1.5px dashed #A6C4B0;
    border-radius: 12px;
    background: #F7FAF7;
    text-align: center;
    transition: .2s ease;
}

.upload-modern:hover {
    border-color: #237653;
    background: #F0F7F2;
}

.upload-symbol {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #E1EFE6;
    color: #237653;
    display: grid;
    place-items: center;
    font-size: 28px;
    margin: 0 auto 14px;
}

.upload-modern h3 {
    color: #103D2E;
    font-size: 16px;
    margin-bottom: 6px;
}

.upload-modern .upload-button {
    display: inline-block;
    padding: 10px 22px;
    background: #103D2E;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    margin: 16px 0 8px;
}

.upload-button:hover {
    background: #237653;
}

.file-input-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
    overflow: hidden;
}

.upload-modern:focus-within {
    outline: 2px solid #237653;
    outline-offset: 3px;
}

.file-saved {
    display: flex;
    align-items: center;
    text-align: left;
    gap: 16px;
    padding: 16px;
    border-radius: 10px;
    background: #FFFFFF;
    border: 1px solid #DCE5DE;
    overflow-wrap: anywhere;
}

.file-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #E1EFE6;
    color: #237653;
    font-size: 24px;
    display: grid;
    place-items: center;
}

.file-success {
    color: #237653;
    font-size: 12px;
    margin-top: 5px;
}

.upload-modern .preview-image {
    margin: 18px auto 0;
    width: 130px;
    height: 160px;
    border-radius: 10px;
    object-fit: cover;
}
    </style>
</head>

<body>

    @php
        $tahap = $tahap ?? 1;

        $dataPribadi = $dataPribadi
            ?? session('registrasi_pengelola.tahap1', []);

        $dataDokumen = $dataDokumen
            ?? session('registrasi_pengelola.tahap2', []);
    @endphp

    <!-- MAIN CONTENT -->

    <main class="main">

       <header class="topbar">

    <div class="brand" style="margin-bottom: 0;">

        <div class="brand-logo">P</div>

        <div>
            <div class="brand-name"
                style="color: #103D2E;">
                PandeglangTrip
            </div>

            <div class="brand-subtitle"
                style="color: #237653;">
                PORTAL PARIWISATA
            </div>
        </div>

    </div>

    <div class="account">
        Registrasi Pengelola
    </div>

</header>

        <div class="content">

            <div class="breadcrumb">
                PENDAFTARAN / PENGELOLA WISATA
            </div>

            <h1 class="page-title">
                Daftar sebagai Pengelola
            </h1>

            <p class="page-description">
                Lengkapi informasi untuk mengakses layanan
                pengelolaan destinasi.
            </p>

            <!-- STEPPER -->

            @if ($tahap < 4)

                <div class="stepper">

                    <div class="step {{ $tahap >= 1 ? 'active' : '' }}">
                        <div class="step-number">1</div>
                        <span>Data Pribadi</span>
                    </div>

                    <div class="step {{ $tahap >= 2 ? 'active' : '' }}">
                        <div class="step-number">2</div>
                        <span>Dokumen Pengelola</span>
                    </div>

                    <div class="step {{ $tahap >= 3 ? 'active' : '' }}">
                        <div class="step-number">3</div>
                        <span>Perjanjian & Konfirmasi</span>
                    </div>

                </div>

            @endif

            <!-- PESAN VALIDASI -->

            @if ($errors->any())

                <div class="error-alert" role="alert">

                    <strong>
                        Mohon periksa kembali data Anda.
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <!-- TAHAP 1: DATA PRIBADI -->

            @if ($tahap == 1)

                <section class="form-card">

                    <div class="card-header">

                        <h2 class="card-title">
                            Data Pribadi Calon Pengelola
                        </h2>

                        <p class="card-description">
                            Isi seluruh informasi sesuai identitas Anda.
                        </p>

                    </div>

                    <form method="POST"
                        action="{{ route('register.pengelola.tahap1') }}"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="form-grid">

                            <div class="form-group">

                                <label for="nama_lengkap">
                                    Nama lengkap
                                    <span class="required">*</span>
                                </label>

                                <input type="text"
                                    id="nama_lengkap"
                                    name="nama_lengkap"
                                    class="form-control"
                                    maxlength="150"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('nama_lengkap', $dataPribadi['nama_lengkap'] ?? '') }}"
                                    required>

                                @error('nama_lengkap')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group">

                                <label for="email">
                                    Alamat email
                                    <span class="required">*</span>
                                </label>

                                <input type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    maxlength="150"
                                    placeholder="nama@email.com"
                                    value="{{ old('email', $dataPribadi['email'] ?? '') }}"
                                    required>

                                @error('email')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group">

                                <label for="no_wa_utama">
                                    Nomor WhatsApp utama
                                    <span class="required">*</span>
                                </label>

                                <input type="tel"
                                    id="no_wa_utama"
                                    name="no_wa_utama"
                                    class="form-control"
                                    placeholder="08xxxxxxxxxx"
                                    pattern="[0-9]{10,15}"
                                    value="{{ old('no_wa_utama', $dataPribadi['no_wa_utama'] ?? '') }}"
                                    required>

                                @error('no_wa_utama')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group">

                                <label for="no_kontak_alternatif">
                                    Nomor kontak alternatif
                                    <span class="required">*</span>
                                </label>

                                <input type="tel"
                                    id="no_kontak_alternatif"
                                    name="no_kontak_alternatif"
                                    class="form-control"
                                    placeholder="08xxxxxxxxxx"
                                    pattern="[0-9]{10,15}"
                                    value="{{ old('no_kontak_alternatif', $dataPribadi['no_kontak_alternatif'] ?? '') }}"
                                    required>

                                <p class="helper-text">
                                    Harus berbeda dengan nomor WhatsApp utama.
                                </p>

                                @error('no_kontak_alternatif')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group full-width">

                                <label for="alamat_domisili">
                                    Alamat domisili lengkap
                                    <span class="required">*</span>
                                </label>

                                <textarea
                                    id="alamat_domisili"
                                    name="alamat_domisili"
                                    class="form-control"
                                    maxlength="1000"
                                    placeholder="Jalan, RT/RW, kelurahan, kecamatan, kabupaten"
                                    required>{{ old('alamat_domisili', $dataPribadi['alamat_domisili'] ?? '') }}</textarea>

                                @error('alamat_domisili')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group full-width">

                                <label for="foto_profil">
                                    Foto profil formal
                                    <span class="required">*</span>
                                </label>

                                @php
    $fotoTersimpan = !empty($dataPribadi['foto_profil'])
        && \Illuminate\Support\Facades\Storage::disk('local')
            ->exists($dataPribadi['foto_profil']);
@endphp

<div class="upload-modern">

    @if ($fotoTersimpan)

        <div class="file-saved">

            <div class="file-icon">&#10003;</div>

            <div>
                <strong>
                    {{ $dataPribadi['nama_file_foto'] ?? 'Foto profil' }}
                </strong>

                <p class="file-success">
                    Foto berhasil diunggah
                </p>

                <p class="helper-text">
                    Foto telah tersimpan sementara.
                </p>
            </div>

        </div>

    @else

        <div class="upload-symbol">
            &#8593;
        </div>

        <h3>Unggah foto profil formal</h3>

        <p class="helper-text">
            Pilih foto formal dari perangkat Anda.
        </p>

    @endif

    <label for="foto_profil" class="upload-button">
        {{ $fotoTersimpan ? 'Ganti Foto' : 'Pilih Foto' }}
    </label>

    <input type="file"
        id="foto_profil"
        name="foto_profil"
        class="file-input-hidden"
        accept=".jpg,.jpeg,.png"
        onchange="previewFoto(this)"
        @if (!$fotoTersimpan) required @endif>

    <p class="helper-text">
        JPG atau PNG &bull; Maksimal 2 MB
    </p>

    <img id="fotoPreview"
        class="preview-image"
        alt="Pratinjau foto profil">

    <p id="namaFotoBaru" class="helper-text"></p>

</div>

                                @error('foto_profil')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="form-actions right">

                            <button type="submit"
                                class="btn btn-primary">
                                Lanjut ke Tahap 2 &rarr;
                            </button>

                        </div>

                    </form>

                </section>

            <!-- TAHAP 2: DOKUMEN PENGELOLA -->

            @elseif ($tahap == 2)

                <section class="form-card">

                    <div class="card-header">

                        <h2 class="card-title">
                            Dokumen Pengelola
                        </h2>

                        <p class="card-description">
                            Unggah dokumen identitas dan kewenangan
                            pengelolaan destinasi wisata.
                        </p>

                    </div>

                    <form method="POST"
                        action="{{ route('register.pengelola.tahap2') }}"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="form-grid">

                            <div class="form-group full-width">

                                <label for="foto_ktp">
                                    Foto KTP
                                    <span class="required">*</span>
                                </label>

                                <div class="upload-area">

                                    <div class="upload-title">
                                     @php
    $ktpTersimpan = !empty($dataDokumen['foto_ktp'])
        && \Illuminate\Support\Facades\Storage::disk('local')
            ->exists($dataDokumen['foto_ktp']);
@endphp

<div class="upload-modern">

    @if ($ktpTersimpan)

        <div class="file-saved">

            <div class="file-icon">&#10003;</div>

            <div>
                <strong>
                    {{ $dataDokumen['nama_file_ktp'] ?? 'Foto KTP' }}
                </strong>

                <p class="file-success">
                    Foto KTP berhasil diunggah
                </p>

                <p class="helper-text">
                    Dokumen telah tersimpan sementara.
                </p>
            </div>

        </div>

    @else

        <div class="upload-symbol">
            &#8593;
        </div>

        <h3>Unggah Foto KTP</h3>

        <p class="helper-text">
            Gunakan foto KTP yang jelas dan dapat dibaca.
        </p>

    @endif

    <label for="foto_ktp" class="upload-button">
        {{ $ktpTersimpan ? 'Ganti Foto KTP' : 'Pilih Foto KTP' }}
    </label>

    <input type="file"
        id="foto_ktp"
        name="foto_ktp"
        class="file-input-hidden"
        accept=".jpg,.jpeg,.png"
        onchange="previewDokumen(this, 'previewKtp', 'namaKtp', 3, false)"
        @if (!$ktpTersimpan) required @endif>

    <p class="helper-text">
        JPG atau PNG &bull; Maksimal 3 MB
    </p>

    <img id="previewKtp"
        class="preview-image"
        alt="Pratinjau foto KTP">

    <p id="namaKtp" class="helper-text"></p>

</div>

                                @error('foto_ktp')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-group full-width">

                                <label for="surat_kewenangan">
                                    Surat Keterangan Kewenangan
                                    Pengelolaan Wisata
                                    <span class="required">*</span>
                                </label>

                                <div class="upload-area">

                                    <div class="upload-title">
                                       @php
    $suratTersimpan = !empty($dataDokumen['surat_kewenangan'])
        && \Illuminate\Support\Facades\Storage::disk('local')
            ->exists($dataDokumen['surat_kewenangan']);
@endphp

<div class="upload-modern">

    @if ($suratTersimpan)

        <div class="file-saved">

            <div class="file-icon">&#10003;</div>

            <div>
                <strong>
                    {{ $dataDokumen['nama_file_surat'] ?? 'Surat kewenangan' }}
                </strong>

                <p class="file-success">
                    Surat kewenangan berhasil diunggah
                </p>

                <p class="helper-text">
                    Dokumen telah tersimpan sementara.
                </p>
            </div>

        </div>

    @else

        <div class="upload-symbol">
            &#8593;
        </div>

        <h3>Unggah Surat Keterangan Kewenangan</h3>

        <p class="helper-text">
            Unggah dokumen yang membuktikan kewenangan
            pengelolaan destinasi wisata.
        </p>

    @endif

    <label for="surat_kewenangan" class="upload-button">
        {{ $suratTersimpan ? 'Ganti Dokumen' : 'Pilih Dokumen' }}
    </label>

    <input type="file"
        id="surat_kewenangan"
        name="surat_kewenangan"
        class="file-input-hidden"
        accept=".pdf,.jpg,.jpeg,.png"
        onchange="previewDokumen(this, 'previewSurat', 'namaSurat', 5, true)"
        @if (!$suratTersimpan) required @endif>

    <p class="helper-text">
        PDF, JPG atau PNG &bull; Maksimal 5 MB
    </p>

    <img id="previewSurat"
        class="preview-image"
        alt="Pratinjau surat kewenangan">

    <p id="namaSurat" class="helper-text"></p>

</div>
                                @error('surat_kewenangan')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <div class="form-actions">

                            <a href="{{ route('register.pengelola', ['tahap' => 1]) }}"
                                class="btn btn-secondary">
                                &larr; Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary">
                                Lanjut ke Tahap 3 &rarr;
                            </button>

                        </div>

                    </form>

                </section>

            <!-- TAHAP 3: PERJANJIAN DAN KONFIRMASI -->

            @elseif ($tahap == 3)

                <section class="form-card">

                    <div class="card-header">

                        <h2 class="card-title">
                            Perjanjian dan Konfirmasi
                        </h2>

                        <p class="card-description">
                            Periksa kembali informasi pendaftaran
                            sebelum mengirimkan data.
                        </p>

                    </div>

                    <div class="summary">

                        <h3>Ringkasan Data Pribadi</h3>

                        @foreach ([
                            'nama_lengkap' => 'Nama lengkap',
                            'email' => 'Alamat email',
                            'no_wa_utama' => 'Nomor WhatsApp utama',
                            'no_kontak_alternatif' => 'Nomor kontak alternatif',
                            'alamat_domisili' => 'Alamat domisili'
                        ] as $atribut => $label)

                            <div class="summary-row">

                                <div class="summary-label">
                                    {{ $label }}
                                </div>

                                <div>
                                    {{ $dataPribadi[$atribut] ?? '-' }}
                                </div>

                            </div>

                        @endforeach

                        <div class="summary-row">

                            <div class="summary-label">
                                Foto profil
                            </div>

                            <div class="file-status">
                                {{ !empty($dataPribadi['foto_profil'])
                                    ? 'Sudah diunggah'
                                    : 'Belum diunggah' }}
                            </div>

                        </div>

                    </div>

                    <div class="summary">

                        <h3>Ringkasan Dokumen</h3>

                        <div class="summary-row">

                            <div class="summary-label">Foto KTP</div>

                            <div class="file-status">
                                {{ !empty($dataDokumen['foto_ktp'])
                                    ? 'Sudah diunggah'
                                    : 'Belum diunggah' }}
                            </div>

                        </div>

                        <div class="summary-row">

                            <div class="summary-label">
                                Surat kewenangan
                            </div>

                            <div class="file-status">
                                {{ !empty($dataDokumen['surat_kewenangan'])
                                    ? 'Sudah diunggah'
                                    : 'Belum diunggah' }}
                            </div>

                        </div>

                    </div>

                    <div class="agreement-box">

                        <h3>Ketentuan Pengelola</h3>

                        <ol>
                            <li>
                                Pengelola bertanggung jawab atas
                                kebenaran data yang diberikan.
                            </li>

                            <li>
                                Pengelola memiliki kewenangan yang sah
                                untuk mengelola destinasi wisata.
                            </li>

                            <li>
                                Pengelola wajib mematuhi ketentuan
                                dan kebijakan PandeglangTrip.
                            </li>
                        </ol>

                    </div>

                    <form method="POST"
                        action="{{ route('register.pengelola.daftar') }}">

                        @csrf

                        <label class="checkbox-group">

                            <input type="checkbox"
                                name="persetujuan_1"
                                value="1"
                                @checked(old('persetujuan_1'))
                                required>

                            <span>
                                Saya menyatakan bahwa seluruh data
                                yang diberikan benar dan dapat
                                dipertanggungjawabkan.
                            </span>

                        </label>

                        <label class="checkbox-group">

                            <input type="checkbox"
                                name="persetujuan_2"
                                value="1"
                                @checked(old('persetujuan_2'))
                                required>

                            <span>
                                Saya memiliki kewenangan yang sah
                                dalam pengelolaan destinasi wisata.
                            </span>

                        </label>

                        <label class="checkbox-group">

                            <input type="checkbox"
                                name="persetujuan_3"
                                value="1"
                                @checked(old('persetujuan_3'))
                                required>

                            <span>
                                Saya telah membaca dan menyetujui
                                ketentuan pengelola PandeglangTrip.
                            </span>

                        </label>

                        <div class="form-actions">

                            <a href="{{ route('register.pengelola', ['tahap' => 2]) }}"
                                class="btn btn-secondary">
                                &larr; Kembali
                            </a>

                            <button type="submit"
                                class="btn btn-primary">
                                Kirim Pendaftaran
                            </button>

                        </div>

                    </form>

                </section>

            <!-- REGISTRASI BERHASIL -->

            @elseif ($tahap == 4)

                <section class="form-card success-card">

                    <div class="success-icon">
                        &#10003;
                    </div>

                    <h2>Registrasi Berhasil!</h2>

                    <p>
                        Terima kasih,
                        <strong>
                            {{ $pengelola->nama_lengkap ?? 'Pengelola' }}
                        </strong>.

                        Data pendaftaran Anda telah berhasil disimpan
                        dalam sistem PandeglangTrip.
                    </p>

                </section>

            @endif

        </div>

    </main>

    <script>

        function toggleSidebar() {

            if (window.innerWidth <= 768) {

                document.body.classList.toggle(
                    'mobile-menu-open'
                );

            } else {

                document.body.classList.toggle(
                    'sidebar-closed'
                );

            }

        }

       function previewFoto(input) {

    const preview = document.getElementById('fotoPreview');
    const namaFoto = document.getElementById('namaFotoBaru');
    const file = input.files[0];

    preview.style.display = 'none';
    namaFoto.textContent = '';

    if (!file) {
        return;
    }

    const formatValid = [
        'image/jpeg',
        'image/png'
    ];

    if (!formatValid.includes(file.type)) {

        alert('Foto harus berformat JPG atau PNG.');

        input.value = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {

        alert('Ukuran foto maksimal 2 MB.');

        input.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {

        preview.src = event.target.result;
        preview.style.display = 'block';

        namaFoto.textContent =
            file.name + ' — Siap diunggah';

    };

    reader.readAsDataURL(file);
}
function previewDokumen(
    input,
    previewId,
    namaId,
    maksimalMB,
    izinkanPDF
) {
    const preview = document.getElementById(previewId);
    const nama = document.getElementById(namaId);
    const file = input.files[0];

    preview.style.display = 'none';
    nama.textContent = '';
    preview.removeAttribute('src');

    if (!file) {
        return;
    }

    const formatValid = [
        'image/jpeg',
        'image/png'
    ];

    if (izinkanPDF) {
        formatValid.push('application/pdf');
    }

    if (!formatValid.includes(file.type)) {

        alert(
            izinkanPDF
                ? 'Dokumen harus berformat PDF, JPG, atau PNG.'
                : 'Foto harus berformat JPG atau PNG.'
        );

        input.value = '';
        return;
    }

    if (file.size > maksimalMB * 1024 * 1024) {

        alert(
            'Ukuran berkas maksimal ' + maksimalMB + ' MB.'
        );

        input.value = '';
        return;
    }

    const ukuranKB = (file.size / 1024).toFixed(0);

    nama.textContent =
        file.name + ' — ' + ukuranKB + ' KB — Siap diunggah';

    if (file.type.startsWith('image/')) {

        const reader = new FileReader();

        reader.onload = function (event) {

            preview.src = event.target.result;
            preview.style.display = 'block';

        };

        reader.readAsDataURL(file);
    }
}
    </script>

</body>
</html>
