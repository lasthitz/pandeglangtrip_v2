@extends('layouts.app')

@section('title', 'Ulasan Wisata | PandeglangTrip')

@section('content')

<style>
    .ulasan-card {
        border-radius: 18px;
        border: 1px solid #e5ebe7;
        background: #ffffff;
    }

    .ulasan-heading {
        color: #174c3c;
    }

    .ulasan-image {
        width: 140px;
        height: 110px;
        object-fit: cover;
        border-radius: 12px;
    }

    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 10px;
    }

    .rating-input input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .rating-input label {
        font-size: 36px;
        color: #d9dfdb;
        cursor: pointer;
        transition: color .15s;
    }

    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #d4a437;
    }

    .rating-input input:focus-visible + label {
        outline: 2px solid #176b53;
        outline-offset: 4px;
    }

    .upload-area {
        border: 1px dashed #a9c3b5;
        border-radius: 12px;
        background: #f7faf8;
        padding: 20px;
        height: 100%;
    }

    .media-preview {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 8px;
    }

    @media (max-width: 576px) {
        .ulasan-image {
            width: 95px;
            height: 95px;
        }

        .rating-input label {
            font-size: 30px;
        }
    }
</style>

<div class="mx-auto" style="max-width: 920px;">

    {{-- NAVIGASI --}}

    <a href="{{ route('bookings.show', $pemesanan->id) }}"
       class="text-decoration-none text-success">

        <i class="bi bi-arrow-left me-2"></i>
        Kembali ke pemesanan

    </a>

    {{-- JUDUL HALAMAN --}}

    <div class="my-4">

        <span class="eyebrow">
            PENGALAMAN WISATA
        </span>

        <h1 class="h2 ulasan-heading mt-2 mb-2">
            Ulasan wisata
        </h1>

        <p class="text-secondary mb-0">
            Bagikan pengalaman perjalanan Anda dan bantu
            wisatawan lainnya mengenal destinasi Pandeglang.
        </p>

    </div>

    {{-- PESAN KEBERHASILAN --}}

    @if(session('success'))
        <div class="alert alert-success">

            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

        </div>
    @endif

    {{-- INFORMASI PEMESANAN --}}

    <div class="card ulasan-card p-3 p-md-4 mb-4">

        <div class="d-flex align-items-center gap-3">

            @if($pemesanan->bookable?->image_url)

                <img
                    src="{{ $pemesanan->bookable->image_url }}"
                    alt="{{ $pemesanan->bookable->name }}"
                    class="ulasan-image">

            @endif

            <div class="flex-grow-1">

                <small class="text-secondary">
                    Destinasi wisata
                </small>

                <h2 class="h5 ulasan-heading mt-1 mb-2">
                    {{ $pemesanan->bookable?->name
                        ?? 'Destinasi wisata' }}
                </h2>

                <div class="small text-secondary mb-1">

                    <i class="bi bi-ticket-perforated me-1"></i>

                    {{ $pemesanan->booking_code }}

                </div>

                <div class="small text-secondary mb-2">

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $pemesanan->schedule?->visit_date
                        ?->format('d M Y') ?? '-' }}

                </div>

                @include('components.status', [
                    'status' => $pemesanan->status
                ])

            </div>

        </div>

    </div>

    {{-- ULASAN AKTIF --}}

    @if($ulasanAktif)

        <section class="card ulasan-card p-4 mb-4">

            <div class="d-flex justify-content-between
                        align-items-start gap-3 mb-3">

                <div>

                    <span class="eyebrow">
                        ULASAN ANDA
                    </span>

                    <h2 class="h5 ulasan-heading mt-2">
                        Pengalaman perjalanan Anda
                    </h2>

                </div>

                <span class="badge bg-success">
                    Aktif
                </span>

            </div>

            <div class="text-warning fs-5 mb-2">

                @for($i = 1; $i <= 5; $i++)

                    <i class="bi {{ $i <= $ulasanAktif->rating
                        ? 'bi-star-fill'
                        : 'bi-star' }}"></i>

                @endfor

                <span class="text-dark small ms-2">
                    {{ $ulasanAktif->rating }}/5
                </span>

            </div>

            <p class="text-secondary small">

                {{ $ulasanAktif->created_at
                    ->format('d M Y, H:i') }}

            </p>

            <p class="text-break"
               style="white-space: pre-wrap;">{{ $ulasanAktif->teks_ulasan }}</p>

            @if($mediaUlasan->isNotEmpty())

                <div class="d-flex flex-wrap gap-2 mb-3">

                    @foreach($mediaUlasan as $media)

                        @if($media->jenis_media === 'foto')

                            <a href="{{ route(
                                'ulasan-wisata.media',
                                $media->id_media
                            ) }}"
                               target="_blank"
                               rel="noopener">

                                <img
                                    src="{{ route(
                                        'ulasan-wisata.media',
                                        $media->id_media
                                    ) }}"
                                    alt="Foto ulasan"
                                    class="media-preview">

                            </a>

                        @else

                            <video
                                controls
                                preload="metadata"
                                class="rounded"
                                style="max-width: 100%; width: 240px;">

                                <source
                                    src="{{ route(
                                        'ulasan-wisata.media',
                                        $media->id_media
                                    ) }}"
                                    type="video/mp4">

                            </video>

                        @endif

                    @endforeach

                </div>

            @endif

            @if($adaTanggapanPengelola)

                <div class="alert alert-success small">

                    <i class="bi bi-chat-dots me-2"></i>

                    Pengelola telah memberikan tanggapan
                    terhadap ulasan Anda.

                </div>

            @endif

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route(
                    'ulasan-wisata.detail',
                    $ulasanAktif->id_ulasan
                ) }}"
                   class="btn btn-primary">

                    <i class="bi bi-eye me-1"></i>
                    Lihat detail

                </a>

                <a href="{{ route(
                    'ulasan-wisata.form-ubah',
                    $ulasanAktif->id_ulasan
                ) }}"
                   class="btn btn-outline-success">

                    <i class="bi bi-pencil me-1"></i>
                    Ubah

                </a>

                <a href="{{ route(
                    'ulasan-wisata.konfirmasi-hapus',
                    [
                        'jenis' => 'ulasan',
                        'id' => $ulasanAktif->id_ulasan
                    ]
                ) }}"
                   class="btn btn-outline-danger">

                    <i class="bi bi-trash me-1"></i>
                    Hapus

                </a>

            </div>

        </section>

    {{-- FORMULIR TAMBAH ULASAN --}}

    @elseif(data_get($kelayakan, 'layak', false))

        <div class="alert alert-success mb-4">

            <i class="bi bi-check-circle me-2"></i>

            Anda dapat memberikan ulasan untuk
            pemesanan ini.

        </div>

        <section class="card ulasan-card p-3 p-md-4 mb-4">

            <h2 class="h5 ulasan-heading mb-2">
                Bagaimana pengalaman Anda?
            </h2>

            <p class="small text-secondary mb-4">

                Ceritakan pengalaman Anda selama
                mengunjungi destinasi ini.

            </p>

            <form
                method="POST"
                action="{{ route(
                    'ulasan-wisata.tambah',
                    $pemesanan->id
                ) }}"
                enctype="multipart/form-data"
                id="formUlasan">

                @csrf

                {{-- RATING --}}

                <fieldset class="mb-4">

                    <legend class="form-label text-center
                                   fw-semibold fs-6">

                        Berikan penilaian
                        <span class="text-danger">*</span>

                    </legend>

                    <div class="rating-input">

                        @for($i = 5; $i >= 1; $i--)

                            <input
                                type="radio"
                                name="rating"
                                id="rating{{ $i }}"
                                value="{{ $i }}"
                                @checked(old('rating') == $i)
                                required>

                            <label
                                for="rating{{ $i }}"
                                title="{{ $i }} bintang">

                                <i class="bi bi-star-fill"></i>

                                <span class="visually-hidden">
                                    {{ $i }} bintang
                                </span>

                            </label>

                        @endfor

                    </div>

                    <p class="text-center text-secondary
                              small mt-2 mb-0"
                       id="ratingLabel">

                        Pilih penilaian

                    </p>

                </fieldset>

                {{-- TEKS ULASAN --}}

                <div class="mb-4">

                    <label for="teks_ulasan"
                           class="form-label fw-semibold">

                        Ceritakan pengalaman Anda

                        <span class="text-danger">*</span>

                    </label>

                    <textarea
                        name="teks_ulasan"
                        id="teks_ulasan"
                        class="form-control"
                        rows="5"
                        minlength="10"
                        maxlength="1000"
                        placeholder="Bagaimana suasana, fasilitas, dan pengalaman Anda selama berkunjung?"
                        required>{{ old('teks_ulasan') }}</textarea>

                    <div class="d-flex justify-content-between
                                text-secondary small mt-2">

                        <span>Minimal 10 karakter</span>

                        <span id="jumlahKarakter">
                            0 / 1.000 karakter
                        </span>

                    </div>

                </div>

                {{-- MEDIA ULASAN --}}

                <div class="mb-4">

                    <h3 class="h6 fw-semibold">

                        Dokumentasi perjalanan

                        <span class="small text-secondary
                                     fw-normal">
                            (Opsional)
                        </span>

                    </h3>

                    <div class="row g-3 mt-1">

                        {{-- FOTO --}}

                        <div class="col-md-6">

                            <div class="upload-area">

                                <div class="text-center mb-3">

                                    <i class="bi bi-images
                                              fs-2 text-success"></i>

                                    <label for="foto"
                                           class="d-block fw-semibold mt-2">

                                        Tambahkan foto

                                    </label>

                                    <small class="text-secondary">

                                        JPG, JPEG, PNG<br>
                                        Maks. 5 foto, 2 MB/foto

                                    </small>

                                </div>

                                <input
                                    type="file"
                                    name="foto[]"
                                    id="foto"
                                    class="form-control form-control-sm"
                                    accept=".jpg,.jpeg,.png"
                                    multiple>

                                <div id="previewFoto"
                                     class="d-flex flex-wrap gap-2 mt-3">
                                </div>

                            </div>

                        </div>

                        {{-- VIDEO --}}

                        <div class="col-md-6">

                            <div class="upload-area">

                                <div class="text-center mb-3">

                                    <i class="bi bi-camera-video
                                              fs-2 text-success"></i>

                                    <label for="video"
                                           class="d-block fw-semibold mt-2">

                                        Tambahkan video

                                    </label>

                                    <small class="text-secondary">

                                        MP4<br>
                                        Maks. 1 video, 20 MB

                                    </small>

                                </div>

                                <input
                                    type="file"
                                    name="video"
                                    id="video"
                                    class="form-control form-control-sm"
                                    accept=".mp4">

                                <div id="previewVideo"
                                     class="mt-3">
                                </div>

                            </div>

                        </div>

                    </div>

                    <div id="pesanMedia"
                         class="text-danger small mt-2"
                         role="alert">
                    </div>

                </div>

                {{-- INFORMASI --}}

                <div class="bg-light rounded-3 p-3 mb-4
                            small text-secondary">

                    <i class="bi bi-info-circle me-1"></i>

                    Pastikan ulasan sesuai pengalaman Anda.
                    Ulasan yang dikirim dapat dilihat oleh
                    wisatawan lain.

                </div>

                <div class="d-flex flex-wrap
                            justify-content-end gap-2">

                    <a href="{{ route(
                        'bookings.show',
                        $pemesanan->id
                    ) }}"
                       class="btn btn-outline-secondary">

                        Batal

                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4">

                        <i class="bi bi-send me-2"></i>
                        Kirim ulasan

                    </button>

                </div>

            </form>

        </section>

    {{-- PEMESANAN BELUM MEMENUHI KELAYAKAN --}}

    @else

        <section class="card ulasan-card p-4
                        text-center mb-4">

            <i class="bi bi-chat-square-text
                      text-success display-5 mb-3"></i>

            <h2 class="h5 ulasan-heading">
                Ulasan belum tersedia
            </h2>

            <p class="text-secondary mb-0">

                {{ data_get(
                    $kelayakan,
                    'pesan',
                    'Pemesanan belum memenuhi ketentuan pemberian ulasan.'
                ) }}

            </p>

        </section>

    @endif

    {{-- HISTORI ULASAN --}}

    <section class="card ulasan-card p-4">

        <div class="mb-3">

            <h2 class="h5 ulasan-heading mb-1">

                <i class="bi bi-clock-history me-2"></i>

                Histori ulasan

            </h2>

            <p class="small text-secondary mb-0">

                Riwayat ulasan yang telah diarsipkan.

            </p>

        </div>

        @forelse($historiUlasan as $histori)

            <div class="border rounded-3 p-3 mb-2">

                <div class="d-flex flex-wrap
                            justify-content-between
                            align-items-center gap-2">

                    <div>

                        <div class="text-warning">

                            @for($i = 1; $i <= 5; $i++)

                                <i class="bi {{ $i <= $histori->rating
                                    ? 'bi-star-fill'
                                    : 'bi-star' }}"></i>

                            @endfor

                        </div>

                        <small class="text-secondary">

                            Diarsipkan pada

                            {{ $histori->deleted_at
                                ?->format('d M Y, H:i') }}

                        </small>

                    </div>

                    <a href="{{ route(
                        'ulasan-wisata.histori',
                        $histori->id_ulasan
                    ) }}"
                       class="btn btn-outline-success btn-sm">

                        Lihat histori

                        <i class="bi bi-chevron-right ms-1"></i>

                    </a>

                </div>

            </div>

        @empty

            <div class="text-center py-4 text-secondary">

                <i class="bi bi-inbox fs-2"></i>

                <p class="small mt-2 mb-0">
                    Belum ada histori ulasan.
                </p>

            </div>

        @endforelse

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formUlasan');

    if (!form) return;

    // =================================================
    // LABEL RATING
    // =================================================

    const labelRating = {
        1: 'Sangat kurang',
        2: 'Kurang',
        3: 'Cukup',
        4: 'Baik',
        5: 'Sangat baik'
    };

    const ratingLabel = document.getElementById('ratingLabel');

    const semuaRating = form.querySelectorAll(
        'input[name="rating"]'
    );

    semuaRating.forEach(function (input) {

        input.addEventListener('change', function () {

            ratingLabel.textContent = labelRating[this.value];

        });

        if (input.checked) {

            ratingLabel.textContent = labelRating[input.value];

        }

    });

    // =================================================
    // JUMLAH KARAKTER
    // =================================================

    const teks = document.getElementById('teks_ulasan');

    const jumlahKarakter = document.getElementById(
        'jumlahKarakter'
    );

    function hitungKarakter() {

        jumlahKarakter.textContent =
            teks.value.length + ' / 1.000 karakter';

    }

    teks.addEventListener('input', hitungKarakter);

    hitungKarakter();

    // =================================================
    // VALIDASI DAN PREVIEW MEDIA
    // =================================================

    const foto = document.getElementById('foto');

    const video = document.getElementById('video');

    const previewFoto = document.getElementById('previewFoto');

    const previewVideo = document.getElementById('previewVideo');

    const pesanMedia = document.getElementById('pesanMedia');

    let urlFoto = [];
    let urlVideo = null;

    foto.addEventListener('change', function () {

        urlFoto.forEach(function (url) {

            URL.revokeObjectURL(url);

        });

        urlFoto = [];

        previewFoto.replaceChildren();

        pesanMedia.textContent = '';

        const daftarFoto = Array.from(this.files);

        if (daftarFoto.length > 5) {

            pesanMedia.textContent =
                'Maksimal 5 foto dalam satu ulasan.';

            this.value = '';

            return;

        }

        for (const berkas of daftarFoto) {

            if (!/\.(jpg|jpeg|png)$/i.test(berkas.name)
                || berkas.size > 2 * 1024 * 1024) {

                pesanMedia.textContent =
                    'Foto harus JPG, JPEG, atau PNG dan maksimal 2 MB.';

                this.value = '';

                return;

            }

        }

        daftarFoto.forEach(function (berkas) {

            const url = URL.createObjectURL(berkas);

            urlFoto.push(url);

            const gambar = document.createElement('img');

            gambar.src = url;

            gambar.alt = 'Pratinjau foto';

            gambar.className = 'media-preview';

            previewFoto.appendChild(gambar);

        });

    });

    video.addEventListener('change', function () {

        if (urlVideo) {

            URL.revokeObjectURL(urlVideo);

            urlVideo = null;

        }

        previewVideo.replaceChildren();

        pesanMedia.textContent = '';

        const berkas = this.files[0];

        if (!berkas) return;

        if (!/\.mp4$/i.test(berkas.name)
            || berkas.size > 20 * 1024 * 1024) {

            pesanMedia.textContent =
                'Video harus berformat MP4 dan maksimal 20 MB.';

            this.value = '';

            return;

        }

        urlVideo = URL.createObjectURL(berkas);

        const pemutar = document.createElement('video');

        pemutar.src = urlVideo;

        pemutar.controls = true;

        pemutar.preload = 'metadata';

        pemutar.className = 'w-100 rounded';

        previewVideo.appendChild(pemutar);

    });

});
</script>

@endsection
