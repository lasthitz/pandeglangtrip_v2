@extends('layouts.app')

@section('title', 'Ubah Ulasan | PandeglangTrip')

@section('content')

<style>
    .ulasan-card {
        border: 1px solid #e5ebe7;
        border-radius: 18px;
        background: #ffffff;
    }

    .ulasan-heading {
        color: #174c3c;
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

    .media-item {
        border: 1px solid #e5ebe7;
        border-radius: 12px;
        padding: 10px;
        height: 100%;
        transition: opacity .2s;
    }

    .media-item.ditandai-hapus {
        opacity: .55;
        border-color: #dc3545;
        background: #fff5f5;
    }

    .media-foto {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
    }

    .media-preview {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 8px;
    }

    .upload-area {
        border: 1px dashed #a9c3b5;
        border-radius: 12px;
        background: #f7faf8;
        padding: 20px;
        height: 100%;
    }

    @media (max-width: 576px) {

        .rating-input label {
            font-size: 30px;
        }

        .media-foto {
            height: 110px;
        }

    }
</style>

<div class="mx-auto" style="max-width: 920px;">

    {{-- NAVIGASI --}}

    <a href="{{ route(
        'ulasan-wisata.detail',
        $ulasan->id_ulasan
    ) }}"
       class="text-success text-decoration-none">

        <i class="bi bi-arrow-left me-2"></i>

        Kembali ke detail ulasan

    </a>

    {{-- JUDUL HALAMAN --}}

    <div class="my-4">

        <span class="eyebrow">
            PENGALAMAN WISATA
        </span>

        <h1 class="h2 ulasan-heading mt-2">
            Ubah ulasan
        </h1>

        <p class="text-secondary mb-0">

            Perbarui penilaian dan pengalaman perjalanan
            Anda pada destinasi ini.

        </p>

    </div>

    {{-- INFORMASI PEMESANAN --}}

    <section class="card ulasan-card p-3 p-md-4 mb-4">

        <div class="d-flex align-items-center gap-3">

            @if($pemesanan->bookable?->image_url)

                <img
                    src="{{ $pemesanan->bookable->image_url }}"
                    alt="{{ $pemesanan->bookable->name }}"
                    style="width: 100px;
                           height: 90px;
                           object-fit: cover;
                           border-radius: 12px;">

            @endif

            <div>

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

                <div class="small text-secondary">

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $pemesanan->schedule?->visit_date
                        ?->format('d M Y') ?? '-' }}

                </div>

            </div>

        </div>

    </section>

    {{-- FORMULIR UBAH ULASAN --}}

    <section class="card ulasan-card p-3 p-md-4">

        <form method="POST"
              action="{{ route(
                  'ulasan-wisata.ubah',
                  $ulasan->id_ulasan
              ) }}"
              enctype="multipart/form-data"
              id="formUbahUlasan">

            @csrf
            @method('PUT')

            {{-- RATING --}}

            <fieldset class="mb-4">

                <legend class="form-label text-center
                               fw-semibold fs-6">

                    Perbarui penilaian

                    <span class="text-danger">*</span>

                </legend>

                <div class="rating-input">

                    @for($i = 5; $i >= 1; $i--)

                        <input
                            type="radio"
                            name="rating"
                            id="rating{{ $i }}"
                            value="{{ $i }}"
                            @checked(
                                old('rating', $ulasan->rating) == $i
                            )
                            required>

                        <label for="rating{{ $i }}"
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

                    Pengalaman perjalanan Anda

                    <span class="text-danger">*</span>

                </label>

                <textarea
                    name="teks_ulasan"
                    id="teks_ulasan"
                    class="form-control"
                    rows="5"
                    minlength="10"
                    maxlength="1000"
                    required>{{ old('teks_ulasan', $ulasan->teks_ulasan) }}</textarea>

                <div class="d-flex justify-content-between
                            small text-secondary mt-2">

                    <span>Minimal 10 karakter</span>

                    <span id="jumlahKarakter">

                        0 / 1.000 karakter

                    </span>

                </div>

            </div>

            <hr class="my-4">

            {{-- MEDIA YANG SUDAH TERSIMPAN --}}

            <div class="mb-4">

                <h3 class="h6 ulasan-heading">

                    Dokumentasi tersimpan

                </h3>

                <p class="small text-secondary">

                    Centang media yang ingin dihapus.
                    Media yang tidak dicentang akan
                    tetap dipertahankan.

                </p>

                <div class="row g-3">

                    @forelse($mediaUlasan as $media)

                        <div class="{{ $media->jenis_media === 'foto'
                            ? 'col-6 col-md-4'
                            : 'col-12 col-md-6' }}">

                            <div class="media-item"
                                 data-jenis="{{ $media->jenis_media }}">

                                @if($media->jenis_media === 'foto')

                                    <img
                                        src="{{ route(
                                            'ulasan-wisata.media',
                                            $media->id_media
                                        ) }}"
                                        alt="Foto ulasan"
                                        class="media-foto">

                                @elseif($media->jenis_media === 'video')

                                    <video controls
                                           preload="metadata"
                                           class="w-100 rounded">

                                        <source
                                            src="{{ route(
                                                'ulasan-wisata.media',
                                                $media->id_media
                                            ) }}"
                                            type="video/mp4">

                                    </video>

                                @endif

                                <div class="form-check mt-3">

                                    <input
                                        type="checkbox"
                                        class="form-check-input
                                               hapus-media"
                                        name="hapus_media[]"
                                        id="hapusMedia{{ $media->id_media }}"
                                        value="{{ $media->id_media }}"
                                        @checked(in_array(
                                            (string) $media->id_media,
                                            array_map(
                                                'strval',
                                                (array) old('hapus_media', [])
                                            ),
                                            true
                                        ))>

                                    <label
                                        class="form-check-label
                                               small text-danger"
                                        for="hapusMedia{{ $media->id_media }}">

                                        <i class="bi bi-trash me-1"></i>

                                        Hapus media ini

                                    </label>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="bg-light rounded-3
                                        p-3 text-secondary small">

                                <i class="bi bi-image me-2"></i>

                                Belum ada dokumentasi tersimpan.

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

            {{-- TAMBAH MEDIA BARU --}}

            <div class="mb-4">

                <h3 class="h6 ulasan-heading">

                    Tambahkan dokumentasi baru

                </h3>

                <p class="small text-secondary">

                    Jumlah media dihitung dari media lama
                    yang dipertahankan dan media baru.

                </p>

                <div class="row g-3">

                    {{-- FOTO BARU --}}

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
                                    Maks. 2 MB/foto

                                </small>

                            </div>

                            <input
                                type="file"
                                id="foto"
                                name="foto[]"
                                class="form-control form-control-sm"
                                accept=".jpg,.jpeg,.png"
                                multiple>

                            <p class="small text-secondary
                                      mt-2 mb-0"
                               id="jumlahFoto">

                                0 / 5 foto

                            </p>

                            <div id="previewFoto"
                                 class="d-flex flex-wrap
                                        gap-2 mt-3">

                            </div>

                        </div>

                    </div>

                    {{-- VIDEO BARU --}}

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
                                    Maks. 20 MB

                                </small>

                            </div>

                            <input
                                type="file"
                                id="video"
                                name="video"
                                class="form-control form-control-sm"
                                accept=".mp4">

                            <p class="small text-secondary
                                      mt-2 mb-0"
                               id="jumlahVideo">

                                0 / 1 video

                            </p>

                            <div id="previewVideo"
                                 class="mt-3">

                            </div>

                        </div>

                    </div>

                </div>

                <div id="pesanMedia"
                     class="small text-danger mt-3"
                     role="alert">

                </div>

            </div>

            {{-- INFORMASI PERUBAHAN --}}

            <div class="bg-light rounded-3 p-3
                        small text-secondary mb-4">

                <i class="bi bi-info-circle me-1"></i>

                Perubahan ulasan tidak menghapus
                tanggapan pengelola maupun percakapan
                yang telah tersedia.

                Media yang ditandai untuk dihapus
                akan dihapus setelah perubahan disimpan.

            </div>

            {{-- TOMBOL TINDAKAN --}}

            <div class="d-flex flex-wrap
                        justify-content-end gap-2">

                <a href="{{ route(
                    'ulasan-wisata.detail',
                    $ulasan->id_ulasan
                ) }}"
                   class="btn btn-outline-secondary">

                    Batal

                </a>

                <button type="submit"
                        class="btn btn-primary px-4">

                    <i class="bi bi-check-circle me-1"></i>

                    Simpan perubahan

                </button>

            </div>

        </form>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formUbahUlasan');

    // =================================================
    // RATING
    // =================================================

    const labelRating = {
        1: 'Sangat kurang',
        2: 'Kurang',
        3: 'Cukup',
        4: 'Baik',
        5: 'Sangat baik'
    };

    const ratingLabel = document.getElementById('ratingLabel');

    form.querySelectorAll('input[name="rating"]')
        .forEach(function (input) {

            input.addEventListener('change', function () {

                ratingLabel.textContent =
                    labelRating[this.value];

            });

            if (input.checked) {

                ratingLabel.textContent =
                    labelRating[input.value];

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
    // MEDIA LAMA DAN MEDIA BARU
    // =================================================

    const foto = document.getElementById('foto');

    const video = document.getElementById('video');

    const previewFoto = document.getElementById('previewFoto');

    const previewVideo = document.getElementById('previewVideo');

    const jumlahFoto = document.getElementById('jumlahFoto');

    const jumlahVideo = document.getElementById('jumlahVideo');

    const pesanMedia = document.getElementById('pesanMedia');

    const mediaLama = form.querySelectorAll('.media-item');

    let urlFoto = [];
    let urlVideo = null;

    function hitungMediaLama(jenis) {

        return Array.from(mediaLama).filter(function (item) {

            const checkbox = item.querySelector('.hapus-media');

            return item.dataset.jenis === jenis
                && !checkbox.checked;

        }).length;

    }

    function validasiMedia() {

        const totalFoto =
            hitungMediaLama('foto') + foto.files.length;

        const totalVideo =
            hitungMediaLama('video') + video.files.length;

        jumlahFoto.textContent = totalFoto + ' / 5 foto';

        jumlahVideo.textContent = totalVideo + ' / 1 video';

        pesanMedia.textContent = '';

        if (totalFoto > 5) {

            pesanMedia.textContent =
                'Jumlah keseluruhan foto maksimal 5.';

            return false;

        }

        if (totalVideo > 1) {

            pesanMedia.textContent =
                'Hapus video lama terlebih dahulu jika ingin menggantinya.';

            return false;

        }

        for (const berkas of foto.files) {

            if (!/\.(jpg|jpeg|png)$/i.test(berkas.name)
                || berkas.size > 2 * 1024 * 1024) {

                pesanMedia.textContent =
                    'Foto harus JPG, JPEG, atau PNG dan maksimal 2 MB.';

                return false;

            }

        }

        if (video.files.length > 0) {

            const berkas = video.files[0];

            if (!/\.mp4$/i.test(berkas.name)
                || berkas.size > 20 * 1024 * 1024) {

                pesanMedia.textContent =
                    'Video harus MP4 dan maksimal 20 MB.';

                return false;

            }

        }

        return true;

    }

    // =================================================
    // PENANDAAN PENGHAPUSAN MEDIA
    // =================================================

    mediaLama.forEach(function (item) {

        const checkbox = item.querySelector('.hapus-media');

        function tandaiMedia() {

            item.classList.toggle(
                'ditandai-hapus',
                checkbox.checked
            );

            validasiMedia();

        }

        checkbox.addEventListener('change', tandaiMedia);

        tandaiMedia();

    });

    // =================================================
    // PREVIEW FOTO BARU
    // =================================================

    foto.addEventListener('change', function () {

        urlFoto.forEach(function (url) {

            URL.revokeObjectURL(url);

        });

        urlFoto = [];

        previewFoto.replaceChildren();

        for (const berkas of this.files) {

            if (!/\.(jpg|jpeg|png)$/i.test(berkas.name)
                || berkas.size > 2 * 1024 * 1024) {

                validasiMedia();

                return;

            }

        }

        Array.from(this.files).forEach(function (berkas) {

            const url = URL.createObjectURL(berkas);

            urlFoto.push(url);

            const gambar = document.createElement('img');

            gambar.src = url;

            gambar.alt = 'Pratinjau foto baru';

            gambar.className = 'media-preview';

            previewFoto.appendChild(gambar);

        });

        validasiMedia();

    });

    // =================================================
    // PREVIEW VIDEO BARU
    // =================================================

    video.addEventListener('change', function () {

        if (urlVideo) {

            URL.revokeObjectURL(urlVideo);

            urlVideo = null;

        }

        previewVideo.replaceChildren();

        const berkas = this.files[0];

        if (berkas &&
            /\.mp4$/i.test(berkas.name) &&
            berkas.size <= 20 * 1024 * 1024) {

            urlVideo = URL.createObjectURL(berkas);

            const pemutar = document.createElement('video');

            pemutar.src = urlVideo;

            pemutar.controls = true;

            pemutar.preload = 'metadata';

            pemutar.className = 'w-100 rounded';

            previewVideo.appendChild(pemutar);

        }

        validasiMedia();

    });

    // =================================================
    // VALIDASI SEBELUM PENYIMPANAN
    // =================================================

    form.addEventListener('submit', function (event) {

        if (!validasiMedia()) {

            event.preventDefault();

            pesanMedia.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        }

    });

    validasiMedia();

});
</script>

@endsection
