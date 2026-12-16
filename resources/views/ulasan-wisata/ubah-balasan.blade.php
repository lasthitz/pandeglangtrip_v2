@extends('layouts.app')

@section('title', 'Ubah Balasan | PandeglangTrip')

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

    .ulasan-photo {
        width: 100px;
        height: 90px;
        object-fit: cover;
        border-radius: 12px;
    }

    .ulasan-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f2ec;
        color: #176b53;
    }

    .ringkasan-ulasan {
        background: #f7f9f8;
        border: 1px solid #e5ebe7;
        border-radius: 12px;
    }
</style>

<div class="mx-auto" style="max-width: 820px;">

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

            Ubah balasan

        </h1>

        <p class="text-secondary mb-0">

            Perbarui balasan Anda dalam percakapan
            bersama pengelola destinasi.

        </p>

    </div>

    {{-- INFORMASI PEMESANAN --}}

    <section class="card ulasan-card p-3 p-md-4 mb-4">

        <div class="d-flex align-items-center gap-3">

            @if($pemesanan->bookable?->image_url)

                <img
                    src="{{ $pemesanan->bookable->image_url }}"
                    alt="{{ $pemesanan->bookable->name }}"
                    class="ulasan-photo">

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

                <div class="small text-secondary">

                    <i class="bi bi-calendar-event me-1"></i>

                    {{ $pemesanan->schedule?->visit_date
                        ?->format('d M Y') ?? '-' }}

                </div>

            </div>

        </div>

    </section>

    {{-- FORMULIR UBAH BALASAN --}}

    <section class="card ulasan-card p-3 p-md-4">

        {{-- RINGKASAN ULASAN --}}

        <div class="ringkasan-ulasan p-3 mb-4">

            <small class="text-secondary">

                Ulasan terkait

            </small>

            <div class="text-warning my-2">

                @for($i = 1; $i <= 5; $i++)

                    <i class="bi {{ $i <= $ulasan->rating
                        ? 'bi-star-fill'
                        : 'bi-star' }}"></i>

                @endfor

                <span class="text-dark small ms-2">

                    {{ $ulasan->rating }}/5

                </span>

            </div>

            <p class="small text-break mb-0"
               style="white-space: pre-wrap;">{{ $ulasan->teks_ulasan }}</p>

        </div>

        {{-- INFORMASI PEMILIK BALASAN --}}

        <div class="d-flex align-items-center gap-3 mb-4">

            <div class="ulasan-avatar">

                <i class="bi bi-person-fill fs-5"></i>

            </div>

            <div>

                <h2 class="h6 mb-1">

                    {{ auth()->user()->name }}

                </h2>

                <small class="text-secondary">

                    Balasan dikirim pada

                    {{ $pesan->created_at
                        ->format('d M Y, H:i') }}

                </small>

                @if($pesan->updated_at->gt($pesan->created_at))

                    <small class="d-block text-secondary">

                        Terakhir diubah

                        {{ $pesan->updated_at
                            ->format('d M Y, H:i') }}

                    </small>

                @endif

            </div>

        </div>

        {{-- FORMULIR --}}

        <form method="POST"
              action="{{ route(
                  'ulasan-wisata.balasan.ubah',
                  $pesan->id_pesan
              ) }}">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label for="teks_pesan"
                       class="form-label fw-semibold">

                    Balasan Anda

                    <span class="text-danger">*</span>

                </label>

                <textarea
                    name="teks_pesan"
                    id="teks_pesan"
                    class="form-control @error('teks_pesan') is-invalid @enderror"
                    rows="5"
                    minlength="1"
                    maxlength="1000"
                    placeholder="Tuliskan balasan Anda..."
                    required>{{ old('teks_pesan', $pesan->teks_pesan) }}</textarea>

                @error('teks_pesan')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

                <div class="text-end small
                            text-secondary mt-2"
                     id="jumlahKarakter">

                    0 / 1.000 karakter

                </div>

            </div>

            {{-- INFORMASI PERUBAHAN --}}

            <div class="bg-light rounded-3 p-3
                        small text-secondary mb-4">

                <i class="bi bi-info-circle me-1"></i>

                Perubahan hanya berlaku pada balasan Anda.
                Tanggapan pengelola dan percakapan lainnya
                tetap dipertahankan.

            </div>

            {{-- TOMBOL TINDAKAN --}}

            <div class="d-flex flex-wrap
                        justify-content-end gap-2">

                <a href="{{ route(
                    'ulasan-wisata.detail',
                    $ulasan->id_ulasan
                ) }}"
                   class="btn btn-outline-secondary px-4">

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

    const teks = document.getElementById('teks_pesan');

    const jumlah = document.getElementById(
        'jumlahKarakter'
    );

    if (!teks || !jumlah) return;

    function hitungKarakter() {

        jumlah.textContent =
            teks.value.length + ' / 1.000 karakter';

    }

    teks.addEventListener('input', hitungKarakter);

    hitungKarakter();

});
</script>

@endsection
