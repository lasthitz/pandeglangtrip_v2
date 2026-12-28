
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Pengelola | PandeglangTrip</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">

    <style>
:root{--primary:#103d2e;--secondary:#237653;--gold:#c5a66b;--text:#20382d;--muted:#64766c;--border:#dce5de;--danger:#b42318;--ivory:#f5f6f0}
*{box-sizing:border-box}body{margin:0;color:var(--text);background:var(--ivory);font:14px/1.6 Inter,system-ui,sans-serif}button,input,textarea{font:inherit}button,a,input,textarea{ -webkit-tap-highlight-color:transparent}a{color:var(--primary)}button:focus-visible,a:focus-visible,input:focus-visible,textarea:focus-visible{outline:3px solid #b99a60;outline-offset:3px}h1,h2,h3,p{margin:0}button{cursor:pointer}.main{min-height:100vh}.topbar{display:flex;align-items:center;justify-content:space-between;padding:17px clamp(20px,5vw,76px);background:#fff;border-bottom:1px solid var(--border);gap:15px}.brand{display:flex;gap:12px;align-items:center}.brand-logo{display:grid;place-items:center;width:43px;height:43px;border-radius:13px;background:var(--primary);color:#e8d2a0;font:italic 29px Georgia,serif}.brand-name{font-size:18px;font-weight:700;letter-spacing:-.5px}.brand-subtitle{font-size:9px;letter-spacing:2px;font-weight:600}.account{font-size:12px;color:var(--muted);text-align:right}.account a{font-weight:700;text-decoration:none;margin-left:8px}.registration-layout{max-width:1440px;margin:auto;display:grid;grid-template-columns:minmax(280px, .8fr) minmax(0,1.65fr);gap:clamp(20px,4vw,64px);padding:32px clamp(18px,4vw,64px) 48px;align-items:start}.visual-panel{position:sticky;top:24px;min-height:690px;border-radius:26px;overflow:hidden;background:linear-gradient(180deg,rgba(8,39,29,.25),rgba(8,39,29,.96)),url('{{ asset('images/photos/pandeglang-hero.webp') }}') center/cover;color:white;display:flex;flex-direction:column;justify-content:space-between;padding:34px;box-shadow:0 20px 48px #123d2720}.visual-tag{font-size:10px;letter-spacing:2px;color:#f3dfb6;border:1px solid #ffffff66;border-radius:30px;padding:8px 14px;align-self:flex-start;background:#102e2666}.visual-panel h2{font:normal clamp(34px,3.6vw,52px)/1.13 Georgia,serif;letter-spacing:-1.3px;margin-bottom:18px}.visual-panel p{color:#e4ebe4;max-width:290px}.visual-line{height:2px;width:52px;background:var(--gold);margin-bottom:22px}.visual-foot{margin-top:26px;border-top:1px solid #ffffff40;padding-top:18px;font-size:11px;letter-spacing:1px;color:#f4dfb3}.content{min-width:0;padding:10px 0}.breadcrumb{color:var(--secondary);font-size:10px;font-weight:700;letter-spacing:2px;margin-bottom:12px}.page-title{font:normal clamp(30px,3vw,43px)/1.18 Georgia,serif;letter-spacing:-.7px;color:var(--primary);margin-bottom:9px}.page-description{color:var(--muted);margin-bottom:24px}.stepper{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:24px}.step{display:flex;align-items:center;gap:9px;color:var(--muted);font-size:11px;line-height:1.35;border-top:3px solid #dce5de;padding-top:13px}.step-number{width:30px;height:30px;flex-shrink:0;display:grid;place-items:center;border-radius:50%;background:#e5ebe4;color:var(--primary);font-weight:700}.step.active{color:var(--primary);font-weight:600;border-color:var(--gold)}.step.active .step-number{background:var(--primary);color:white}.step[aria-current=step] .step-number{box-shadow:0 0 0 3px #d4ba8055}.form-card{padding:clamp(20px,3vw,36px);background:white;border:1px solid #e3e9e0;border-radius:23px;box-shadow:0 12px 40px #153d2910}.card-header{padding-bottom:20px;border-bottom:1px solid var(--border);margin-bottom:25px}.card-title{font-size:22px;color:var(--primary);font-weight:700;letter-spacing:-.5px}.card-description{font-size:13px;color:var(--muted);margin-top:6px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px 18px}.full-width{grid-column:1/-1}.form-group label{display:block;font-weight:600;font-size:13px;margin-bottom:8px}.required,.error-message{color:var(--danger)}.form-control{width:100%;border:1px solid #d7e1d9;background:#fcfdfb;border-radius:11px;padding:13px 14px;color:var(--text);transition:border-color .2s,box-shadow .2s;min-height:48px}.form-control:focus{outline:none;border-color:var(--secondary);box-shadow:0 0 0 3px #23765319}.form-control::placeholder{color:#87958b;font-size:12px}textarea.form-control{min-height:95px;resize:vertical}.helper-text{font-size:11px;color:var(--muted);margin-top:7px}.password-wrap{position:relative}.password-wrap input{padding-right:64px}.password-toggle{position:absolute;right:7px;top:7px;bottom:7px;border:0;border-radius:6px;background:#eaf1e9;color:var(--primary);font-size:11px;padding:0 8px;font-weight:600}.upload-modern{position:relative;border:1.5px dashed #a2bbaa;border-radius:15px;background:#f7faf6;text-align:center;padding:24px;transition:.2s}.upload-modern:hover,.upload-modern:focus-within{border-color:var(--secondary);background:#f0f6ef}.upload-symbol,.file-icon{width:43px;height:43px;border-radius:12px;background:#e3eee4;color:var(--secondary);font-size:23px;display:grid;place-items:center;margin:0 auto 12px}.upload-modern h3{font-size:15px;color:var(--primary)}.upload-modern .upload-button{display:inline-block;background:#e4eee4;color:var(--primary);padding:9px 18px;border-radius:8px;cursor:pointer;margin:13px 0 0}.upload-modern .upload-button:hover{background:#d4e5d7}.file-input-hidden{position:absolute;width:1px;height:1px;opacity:0;overflow:hidden}.file-saved{display:flex;align-items:center;gap:14px;text-align:left;padding:12px;background:white;border:1px solid var(--border);border-radius:12px;overflow-wrap:anywhere}.file-saved .file-icon{margin:0;flex-shrink:0}.file-success,.file-status{color:var(--secondary);font-size:12px;font-weight:600}.preview-image{display:none;width:150px;height:130px;object-fit:contain;margin:14px auto 0;border-radius:10px;background:white}.form-actions{display:flex;gap:12px;justify-content:space-between;align-items:center;margin-top:25px;padding-top:22px;border-top:1px solid var(--border)}.form-actions.right{justify-content:flex-end}.btn{display:inline-flex;align-items:center;justify-content:center;min-height:47px;padding:12px 22px;border-radius:11px;font-weight:600;font-size:13px;text-decoration:none;transition:.2s}.btn-primary{background:linear-gradient(135deg,#18553e,#103d2e);color:white;border:1px solid #103d2e;box-shadow:0 5px 13px #103d2e20}.btn-primary:hover{background:#237653;transform:translateY(-1px)}.btn-primary:disabled{opacity:.65;cursor:wait;transform:none}.btn-secondary{background:white;border:1px solid var(--border);color:var(--primary)}.btn-secondary:hover{background:#f0f5ee}.error-message{font-size:12px;margin-top:6px}.error-alert{border:1px solid #f0c4be;background:#fff3f1;color:var(--danger);padding:16px 18px;border-radius:12px;margin-bottom:20px}.error-alert ul{margin:6px 0 0;padding-left:20px}.summary,.agreement-box{border:1px solid var(--border);border-radius:14px;padding:18px;margin-bottom:18px}.summary h3,.agreement-box h3{color:var(--primary);font-size:15px;margin-bottom:9px}.summary-row{display:grid;grid-template-columns:minmax(115px,.9fr) minmax(0,1.1fr);gap:12px;padding:10px 0;border-bottom:1px solid #edf0eb;overflow-wrap:anywhere}.summary-row:last-child{border:0}.summary-label{color:var(--muted);font-size:12px}.agreement-box{background:#f6f7f0}.agreement-box ol{margin:0;padding-left:20px}.agreement-box li{margin:6px 0}.checkbox-group{display:flex;align-items:flex-start;gap:11px;border:1px solid var(--border);border-radius:11px;padding:13px;margin-bottom:10px;cursor:pointer}.checkbox-group:has(input:checked){border-color:#8aad95;background:#f5faf4}.checkbox-group input{accent-color:var(--secondary);width:18px;height:18px;flex-shrink:0;margin-top:3px}.success-card{text-align:center;padding:60px 25px}.success-icon{display:grid;place-items:center;width:90px;height:90px;border-radius:50%;background:#e5f0e5;color:var(--secondary);font-size:44px;margin:0 auto 24px;box-shadow:0 0 0 10px #f3f7f0}.success-card h2{color:var(--primary);font:normal 32px Georgia,serif;margin-bottom:15px}.success-card p{color:var(--muted);max-width:480px;margin:0 auto 25px}.footer-note{font-size:11px;color:var(--muted);text-align:center;padding:22px 0 0}.summary-edit{float:right;font-size:12px;color:var(--secondary);font-weight:600}.file-feedback-error{color:var(--danger)!important}
@media(max-width:1050px){.registration-layout{grid-template-columns:minmax(220px,.7fr) minmax(0,1.5fr);gap:22px}.visual-panel{padding:23px}.form-grid{gap:18px 12px}}
@media(max-width:800px){.registration-layout{display:block;padding-top:18px}.visual-panel{position:relative;top:0;min-height:210px;padding:22px;margin-bottom:24px}.visual-panel h2{font-size:31px;margin-bottom:7px}.visual-panel p{font-size:12px;max-width:100%}.visual-line,.visual-foot{display:none}.visual-tag{margin-bottom:20px}.content{padding:0}.step{font-size:10px}.stepper{gap:7px}}
@media(max-width:520px){.form-grid{grid-template-columns:1fr}.step{flex-direction:column;align-items:flex-start}.step-number{width:26px;height:26px}.brand-name{font-size:16px}.brand-subtitle{font-size:8px}.account{font-size:10px}.topbar{padding:13px 15px}.form-actions .btn{flex:1;padding:11px 12px}.summary-row{grid-template-columns:1fr;gap:4px}.upload-modern{padding:19px 12px}.form-card{border-radius:17px}.visual-panel{border-radius:17px}.success-card{padding:40px 18px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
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
        Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a>
    </div>

</header>

        <div class="registration-layout">
            <aside class="visual-panel" aria-label="PandeglangTrip">
                <span class="visual-tag">KEMITRAAN PARIWISATA</span>
                <div><div class="visual-line"></div><h2>Pesona Pandeglang, dimulai dari Anda.</h2><p>Bersama pengelola destinasi, hadirkan pengalaman wisata yang berkesan dan terpercaya.</p><div class="visual-foot">PANDEGLANG · BANTEN · INDONESIA</div></div>
            </aside>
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

                    <div class="step {{ $tahap >= 1 ? 'active' : '' }}" @if($tahap == 1) aria-current="step" @endif>
                        <div class="step-number">1</div>
                        <span>Data Pribadi</span>
                    </div>

                    <div class="step {{ $tahap >= 2 ? 'active' : '' }}" @if($tahap == 2) aria-current="step" @endif>
                        <div class="step-number">2</div>
                        <span>Dokumen Pengelola</span>
                    </div>

                    <div class="step {{ $tahap >= 3 ? 'active' : '' }}" @if($tahap == 3) aria-current="step" @endif>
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

                            @php $passwordTersimpan = session()->has('registrasi_pengelola.password_terenkripsi'); @endphp
                            <div class="form-group">
                                <label for="password">Password <span class="required">*</span></label>
                                <div class="password-wrap">
                                    <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" minlength="8" maxlength="72" placeholder="Minimal 8 karakter" @if(!$passwordTersimpan) required @endif>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Tampilkan password" aria-pressed="false">Lihat</button>
                                </div>
                                <p class="helper-text">{{ $passwordTersimpan ? 'Password tersimpan sementara. Kosongkan jika tidak ingin mengubahnya.' : 'Minimal 8 karakter, maksimal 72 byte.' }}</p>
                                @error('password') <div class="error-message">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi password <span class="required">*</span></label>
                                <div class="password-wrap">
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" minlength="8" maxlength="72" placeholder="Ulangi password" @if(!$passwordTersimpan) required @endif>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan konfirmasi password" aria-pressed="false">Lihat</button>
                                </div>
                                @error('password_confirmation') <div class="error-message">{{ $message }}</div> @enderror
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

    <p id="namaFotoBaru" aria-live="polite" class="helper-text"></p>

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

    <p id="namaKtp" aria-live="polite" class="helper-text"></p>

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

    <p id="namaSurat" aria-live="polite" class="helper-text"></p>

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

                        <a class="summary-edit" href="{{ route('register.pengelola', ['tahap' => 1]) }}">Ubah</a><h3>Ringkasan Data Pribadi</h3>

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

                        <a class="summary-edit" href="{{ route('register.pengelola', ['tahap' => 2]) }}">Ubah</a><h3>Ringkasan Dokumen</h3>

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
                        dalam sistem PandeglangTrip. Akun Anda disetujui secara otomatis.
                    </p>
                    <a class="btn btn-primary" href="{{ route('login') }}">Ke Halaman Login &rarr;</a>

                </section>

            @endif

            <footer class="footer-note">&copy; {{ date('Y') }} PandeglangTrip · Portal Pariwisata</footer>
        </div>
        </div>
    </main>

    <script>
function togglePassword(id, button) {
    const input = document.getElementById(id);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.textContent = show ? 'Tutup' : 'Lihat';
    button.setAttribute('aria-pressed', String(show));
    button.setAttribute('aria-label', (show ? 'Sembunyikan ' : 'Tampilkan ') + (id === 'password' ? 'password' : 'konfirmasi password'));
}
function previewFoto(input) { previewDokumen(input, 'fotoPreview', 'namaFotoBaru', 2, false); }
function previewDokumen(input, previewId, namaId, maksimalMB, izinkanPDF) {
    const preview = document.getElementById(previewId), nama = document.getElementById(namaId);
    const file = input.files[0];
    preview.style.display = 'none'; preview.removeAttribute('src');
    nama.textContent = ''; nama.classList.remove('file-feedback-error');
    if (!file) return;
    const allowed = izinkanPDF ? ['image/jpeg','image/png','application/pdf'] : ['image/jpeg','image/png'];
    const error = !allowed.includes(file.type) ? (izinkanPDF ? 'Gunakan PDF, JPG atau PNG.' : 'Gunakan JPG atau PNG.') : file.size > maksimalMB * 1024 * 1024 ? 'Ukuran maksimal ' + maksimalMB + ' MB.' : '';
    if (error) { input.value = ''; nama.textContent = error; nama.classList.add('file-feedback-error'); return; }
    nama.textContent = file.name + ' — ' + Math.ceil(file.size / 1024) + ' KB — Siap diunggah';
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = event => { if (input.files[0] === file) { preview.src = event.target.result; preview.style.display = 'block'; } };
        reader.readAsDataURL(file);
    }
}
const password = document.getElementById('password'), confirmation = document.getElementById('password_confirmation');
if (password && confirmation) {
    const validate = () => {
        password.setCustomValidity(new TextEncoder().encode(password.value).length > 72 ? 'Password maksimal 72 byte.' : '');
        confirmation.setCustomValidity(password.value !== confirmation.value ? 'Konfirmasi password harus sama.' : '');
    };
    password.addEventListener('input', validate); confirmation.addEventListener('input', validate);
}
const wa = document.getElementById('no_wa_utama'), alt = document.getElementById('no_kontak_alternatif');
if (wa && alt) {
    const validate = () => alt.setCustomValidity(wa.value && wa.value === alt.value ? 'Nomor kontak alternatif harus berbeda.' : '');
    wa.addEventListener('input', validate); alt.addEventListener('input', validate);
}
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        if (button) { button.dataset.originalLabel = button.textContent; button.disabled = true; button.textContent = 'Memproses…'; }
    });
});
window.addEventListener('pageshow', () => document.querySelectorAll('button[data-original-label]').forEach(button => {button.disabled = false; button.textContent = button.dataset.originalLabel;}));
    </script>

</body>
</html>
