@extends('layouts.app')

@section('title', 'Konfirmasi Penghapusan | PandeglangTrip')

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

    .hapus-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fceced;
        color: #b43d3d;
        margin: 0 auto;
    }

    .hapus-preview {
        background: #f7f9f8;
        border: 1px solid #e5ebe7;
        border-radius: 12px;
    }
</style>

@php

    $hapusUlasan = $jenis === 'ulasan';

    $namaObjek = $hapusUlasan
        ? 'ulasan'
        : 'balasan';

    $softDelete = in_array(
        $metodePenghapusan,
        ['soft', 'soft_delete'],
        true
    );

    $hardDelete = in_array(
        $metodePenghapusan,
        ['hard', 'hard_delete'],
        true
    );

@endphp

<div class="mx-auto" style="max-width: 720px;">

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

            Konfirmasi penghapusan

        </h1>

        <p class="text-secondary mb-0">

            Periksa kembali data sebelum melanjutkan
            penghapusan.

        </p>

    </div>

    {{-- KONFIRMASI --}}

    <section class="card ulasan-card p-3 p-md-4">

        <div class="text-center py-3">

            <div class="hapus-icon mb-3">

                <i class="bi bi-trash3 fs-2"></i>

            </div>

            <h2 class="h4 ulasan-heading">

                Hapus {{ $namaObjek }}?

            </h2>

            <p class="text-secondary mb-0">

                Apakah Anda yakin ingin menghapus
                {{ $namaObjek }} ini?

            </p>

        </div>

        {{-- INFORMASI PEMESANAN --}}

        <div class="border-bottom pb-3 mb-3 mt-3">

            <small class="text-secondary">
                Destinasi wisata
            </small>

            <h3 class="h6 ulasan-heading mt-1">

                {{ $pemesanan->bookable?->name
                    ?? 'Destinasi wisata' }}

            </h3>

            <div class="small text-secondary">

                <i class="bi bi-ticket-perforated me-1"></i>

                {{ $pemesanan->booking_code }}

            </div>

        </div>

        {{-- DATA YANG AKAN DIHAPUS --}}

        <div class="hapus-preview p-3 mb-4">

            @if($hapusUlasan)

                <small class="text-secondary">

                    Ulasan Anda

                </small>

                <div class="text-warning fs-5 my-2">

                    @for($i = 1; $i <= 5; $i++)

                        <i class="bi {{ $i <= $ulasan->rating
                            ? 'bi-star-fill'
                            : 'bi-star' }}"></i>

                    @endfor

                    <span class="text-dark small ms-2">

                        {{ $ulasan->rating }}/5

                    </span>

                </div>

                <p class="text-break mb-2"
                   style="white-space: pre-wrap;">{{ $ulasan->teks_ulasan }}</p>

                <small class="text-secondary">

                    {{ $ulasan->created_at
                        ->format('d M Y, H:i') }}

                </small>

            @else

                <small class="text-secondary">

                    Balasan Anda

                </small>

                <p class="text-break mt-2 mb-2"
                   style="white-space: pre-wrap;">{{ $pesan->teks_pesan }}</p>

                <small class="text-secondary">

                    {{ $pesan->created_at
                        ->format('d M Y, H:i') }}

                </small>

            @endif

        </div>

        {{-- INFORMASI METODE PENGHAPUSAN --}}

        @if($softDelete)

            <div class="alert alert-warning small mb-4">

                <div class="d-flex align-items-start gap-2">

                    <i class="bi bi-info-circle fs-5"></i>

                    <div>

                        <strong>

                            Informasi penghapusan

                        </strong>

                        @if($hapusUlasan)

                            <p class="mt-2 mb-0">

                                Ulasan ini memiliki riwayat
                                percakapan. Ulasan akan
                                diarsipkan dan tidak lagi
                                ditampilkan kepada publik.

                                Anda tetap dapat melihatnya
                                melalui histori ulasan.

                            </p>

                        @else

                            <p class="mt-2 mb-0">

                                Balasan ini memiliki riwayat
                                balasan lanjutan.

                                Isi balasan tidak akan
                                ditampilkan lagi, tetapi
                                riwayat percakapan tetap
                                dipertahankan.

                            </p>

                        @endif

                    </div>

                </div>

            </div>

        @elseif($hardDelete)

            <div class="alert alert-danger small mb-4">

                <div class="d-flex align-items-start gap-2">

                    <i class="bi bi-exclamation-triangle fs-5"></i>

                    <div>

                        <strong>

                            Penghapusan permanen

                        </strong>

                        <p class="mt-2 mb-0">

                            {{ ucfirst($namaObjek) }} ini
                            akan dihapus secara permanen
                            dan tidak dapat dikembalikan.

                            @if($hapusUlasan)

                                Dokumentasi foto dan video
                                yang terkait juga akan
                                dihapus.

                            @endif

                        </p>

                    </div>

                </div>

            </div>

        @else

            <div class="alert alert-danger small mb-4">

                Metode penghapusan tidak dikenali.
                Silakan kembali ke detail ulasan.

            </div>

        @endif

        {{-- FORMULIR KONFIRMASI --}}

        @if($softDelete || $hardDelete)

            <form method="POST"
                  action="{{ $hapusUlasan
                      ? route(
                          'ulasan-wisata.hapus',
                          $ulasan->id_ulasan
                      )
                      : route(
                          'ulasan-wisata.balasan.hapus',
                          $pesan->id_pesan
                      ) }}">

                @csrf
                @method('DELETE')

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
                            class="btn btn-danger px-4">

                        <i class="bi bi-trash me-1"></i>

                        Ya, hapus {{ $namaObjek }}

                    </button>

                </div>

            </form>

        @else

            <div class="text-end">

                <a href="{{ route(
                    'ulasan-wisata.detail',
                    $ulasan->id_ulasan
                ) }}"
                   class="btn btn-outline-secondary">

                    Kembali

                </a>

            </div>

        @endif

    </section>

</div>

@endsection
