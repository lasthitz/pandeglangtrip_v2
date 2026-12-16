@extends('layouts.pengelola')

@section('title', 'Histori Ulasan Wisata')
@section('page-title', 'Histori Ulasan Wisata')

@section('manager-content')

@php
    $destinasiById = $daftarTiketDestinasi->keyBy('id');
@endphp

<style>
    .hu-page {
        --hu-green: #174C3C;
        --hu-dark: #103F32;
        --hu-gold: #C5A467;
        --hu-muted: #78857E;
        --hu-border: #E4EBE6;
        --hu-light: #F5F8F5;
        color: #243D32;
    }

    .hu-page a {
        text-decoration: none;
    }

    .hu-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 13px;
        color: var(--hu-muted);
        margin-bottom: 24px;
    }

    .hu-breadcrumb a {
        color: var(--hu-muted);
    }

    .hu-breadcrumb .current {
        color: var(--hu-green);
        font-weight: 600;
    }

    .hu-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .hu-eyebrow {
        color: #A88746;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .hu-header h1 {
        color: var(--hu-dark);
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .hu-header p {
        color: var(--hu-muted);
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .hu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid transparent;
        transition: .2s ease;
    }

    .hu-btn-outline {
        background: #FFFFFF;
        color: var(--hu-green);
        border-color: #CCDAD1;
    }

    .hu-btn-outline:hover {
        background: var(--hu-light);
        color: var(--hu-dark);
    }

    .hu-btn-primary {
        background: var(--hu-green);
        color: #FFFFFF;
    }

    .hu-btn-primary:hover {
        background: var(--hu-dark);
        color: #FFFFFF;
    }

    .hu-card {
        background: #FFFFFF;
        border: 1px solid var(--hu-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(23,76,60,.035);
        overflow: hidden;
    }

    .hu-summary {
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 17px;
        height: 100%;
    }

    .hu-summary-icon {
        width: 56px;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF3ED;
        color: var(--hu-green);
        font-size: 24px;
    }

    .hu-summary-label {
        color: var(--hu-muted);
        font-size: 13px;
        margin-bottom: 5px;
    }

    .hu-summary-value {
        color: var(--hu-dark);
        font-size: 28px;
        font-weight: 700;
        line-height: 1.3;
    }

    .hu-summary-caption {
        color: var(--hu-muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .hu-notice {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        height: 100%;
        padding: 20px;
        background: #FBF6E9;
        border: 1px solid #EDE0C5;
        border-radius: 12px;
        color: #8B713F;
        font-size: 13px;
        line-height: 1.8;
    }

    .hu-notice-icon {
        font-size: 22px;
        flex-shrink: 0;
    }

    .hu-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 22px 24px;
    }

    .hu-section-title {
        color: var(--hu-dark);
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .hu-section-caption {
        color: var(--hu-muted);
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    .hu-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .hu-table thead {
        background: #F4F7F4;
    }

    .hu-table th {
        padding: 15px 18px;
        font-size: 12px;
        font-weight: 600;
        color: #526C5C;
        border-top: 1px solid var(--hu-border);
        border-bottom: 1px solid var(--hu-border);
        white-space: nowrap;
    }

    .hu-table td {
        padding: 20px 18px;
        font-size: 13px;
        vertical-align: middle;
        border-bottom: 1px solid #EDF1ED;
    }

    .hu-table tbody tr:last-child td {
        border-bottom: none;
    }

    .hu-table tbody tr:hover {
        background: #FCFDFC;
    }

    .hu-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 155px;
    }

    .hu-avatar {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #EEF1EF;
        color: #758078;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .hu-user-name {
        color: var(--hu-dark);
        font-weight: 600;
        font-size: 13px;
    }

    .hu-date {
        color: var(--hu-muted);
        font-size: 11px;
        line-height: 1.7;
        margin-top: 4px;
    }

    .hu-review {
        min-width: 190px;
        max-width: 280px;
        color: #43584B;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .hu-destination {
        color: var(--hu-green);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .hu-media {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 8px;
        color: var(--hu-muted);
        font-size: 11px;
    }

    .hu-stars {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        color: var(--hu-gold);
        font-size: 14px;
    }

    .hu-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .hu-badge-neutral {
        background: #EEF1EF;
        color: #758078;
    }

    .hu-badge-warning {
        background: #F8F1E2;
        color: #A88746;
    }

    .hu-badge-success {
        background: #E6F3EB;
        color: #347955;
    }

    .hu-badge-danger {
        background: #FCEEEE;
        color: #AD5555;
    }

    .hu-empty {
        text-align: center;
        padding: 65px 20px !important;
    }

    .hu-empty-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #EFF5F0;
        color: #739382;
        font-size: 29px;
    }

    .hu-empty h5 {
        color: var(--hu-green);
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .hu-empty p {
        color: var(--hu-muted);
        font-size: 13px;
        line-height: 1.8;
        max-width: 430px;
        margin: 0 auto;
    }

    .hu-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px 24px;
        border-top: 1px solid var(--hu-border);
        color: var(--hu-muted);
        font-size: 12px;
    }

    .hu-pagination .pagination {
        margin: 0;
    }

    .hu-pagination .page-link {
        color: var(--hu-green);
        font-size: 12px;
    }

    .hu-pagination .active .page-link {
        color: #FFFFFF;
        background: var(--hu-green);
        border-color: var(--hu-green);
    }

    @media (max-width: 767px) {

        .hu-header h1 {
            font-size: 23px;
        }

        .hu-header > .hu-btn {
            width: 100%;
        }

        .hu-summary {
            padding: 18px;
        }

        .hu-summary-value {
            font-size: 25px;
        }

        .hu-notice {
            padding: 17px;
        }

        .hu-table-header {
            padding: 18px;
        }

        .hu-table th,
        .hu-table td {
            padding: 14px;
        }
    }
</style>

<div class="hu-page">

    {{-- BREADCRUMB --}}

    <nav class="hu-breadcrumb"
         aria-label="breadcrumb">

        <a href="{{ route('pengelola.dashboard') }}">

            <i class="bi bi-house-door"></i>

            Dashboard

        </a>

        <i class="bi bi-chevron-right"
           style="font-size: 10px;"></i>

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.index'
        ) }}">

            Kelola Tanggapan Ulasan

        </a>

        <i class="bi bi-chevron-right"
           style="font-size: 10px;"></i>

        <span class="current">

            Histori Ulasan

        </span>

    </nav>

    {{-- HEADER HALAMAN --}}

    <div class="hu-header">

        <div>

            <div class="hu-eyebrow">

                ULASAN WISATAWAN

            </div>

            <h1>Histori Ulasan</h1>

            <p>

                Lihat riwayat ulasan wisatawan yang
                telah dihapus dan masih tersimpan.

            </p>

        </div>

        <a href="{{ route(
            'pengelola.tanggapan-ulasan.index'
        ) }}"
           class="hu-btn hu-btn-outline">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

    {{-- RINGKASAN HISTORI --}}

    <div class="row g-3 mb-4">

        <div class="col-lg-4">

            <div class="hu-card hu-summary">

                <div class="hu-summary-icon">

                    <i class="bi bi-clock-history"></i>

                </div>

                <div>

                    <div class="hu-summary-label">

                        Total Histori Ulasan

                    </div>

                    <div class="hu-summary-value">

                        {{ number_format(
                            $daftarHistori->total(),
                            0, ',', '.'
                        ) }}

                    </div>

                    <div class="hu-summary-caption">

                        Ulasan yang diarsipkan

                    </div>

                </div>

            </div>

        </div>

        {{-- INFORMASI HAK AKSES HISTORI --}}

        <div class="col-lg-8">

            <div class="hu-notice">

                <i class="bi bi-lock
                          hu-notice-icon"></i>

                <div>

                    <strong>

                        Histori Ulasan — Hanya Baca

                    </strong>

                    <div>

                        Ulasan yang telah dihapus secara
                        Soft Delete tetap disimpan untuk
                        mempertahankan riwayat percakapan.

                        Anda hanya dapat melihat detail
                        ulasan dan percakapan, tanpa
                        menambahkan, mengubah, atau
                        menghapus tanggapan.

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- PESAN KESALAHAN --}}

    @if($errors->any())

        <div class="alert alert-danger mb-4"
             role="alert">

            <strong>Terjadi kesalahan.</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- DAFTAR HISTORI ULASAN --}}

    <div class="hu-card">

        <div class="hu-table-header">

            <div>

                <h2 class="hu-section-title">

                    Daftar Histori Ulasan

                </h2>

                <p class="hu-section-caption">

                    Riwayat ulasan pada destinasi
                    wisata yang Anda kelola.

                </p>

            </div>

            <span class="hu-badge hu-badge-neutral">

                {{ $daftarHistori->total() }} histori

            </span>

        </div>

        <div class="table-responsive">

            <table class="hu-table">

                <thead>

                    <tr>

                        <th>Wisatawan</th>

                        <th>Destinasi dan Ulasan</th>

                        <th>Rating</th>

                        <th>Sentimen</th>

                        <th>Tanggal Dihapus</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($daftarHistori as $ulasan)

                        @php
                            $namaWisatawan =
                                $ulasan->pemesanan?->user?->name
                                ?? 'Wisatawan';

                            $namaDestinasi =
                                $destinasiById->get(
                                    $ulasan->pemesanan?->bookable_id
                                )?->name
                                ?? 'Destinasi Wisata';

                            $jumlahFoto = $ulasan->media
                                ->where('jenis_media', 'foto')
                                ->count();

                            $jumlahVideo = $ulasan->media
                                ->where('jenis_media', 'video')
                                ->count();

                            $statusSentimen =
                                match ($ulasan->sentimen) {
                                    'positif' => 'Positif',
                                    'netral' => 'Netral',
                                    'negatif' => 'Negatif',
                                    default => 'Belum Dianalisis',
                                };

                            $kelasSentimen =
                                match ($ulasan->sentimen) {
                                    'positif' => 'success',
                                    'netral' => 'warning',
                                    'negatif' => 'danger',
                                    default => 'neutral',
                                };
                        @endphp

                        <tr>

                            {{-- IDENTITAS WISATAWAN --}}

                            <td>

                                <div class="hu-user">

                                    <div class="hu-avatar">

                                        {{ \Illuminate\Support\Str::upper(
                                            \Illuminate\Support\Str::substr(
                                                $namaWisatawan,
                                                0, 1
                                            )
                                        ) }}

                                    </div>

                                    <div>

                                        <div class="hu-user-name">

                                            {{ $namaWisatawan }}

                                        </div>

                                        <div class="hu-date">

                                            Diulas pada

                                            {{ $ulasan->created_at
                                                ->timezone('Asia/Jakarta')
                                                ->locale('id')
                                                ->translatedFormat(
                                                    'd M Y'
                                                ) }}

                                        </div>

                                    </div>

                                </div>

                            </td>

                            {{-- DESTINASI DAN ISI ULASAN --}}

                            <td>

                                <div class="hu-review">

                                    <div class="hu-destination">

                                        {{ $namaDestinasi }}

                                    </div>

                                    <div>

                                        {{ \Illuminate\Support\Str::limit(
                                            $ulasan->teks_ulasan,
                                            100
                                        ) }}

                                    </div>

                                    @if(
                                        $jumlahFoto > 0
                                        || $jumlahVideo > 0
                                    )

                                        <div class="hu-media">

                                            @if($jumlahFoto > 0)

                                                <span>

                                                    <i class="bi bi-image me-1"></i>

                                                    {{ $jumlahFoto }} foto

                                                </span>

                                            @endif

                                            @if($jumlahVideo > 0)

                                                <span>

                                                    <i class="bi bi-camera-video me-1"></i>

                                                    {{ $jumlahVideo }} video

                                                </span>

                                            @endif

                                        </div>

                                    @endif

                                </div>

                            </td>

                            {{-- RATING --}}

                            <td>

                                <div class="hu-stars">

                                    @for($i = 1; $i <= 5; $i++)

                                        <i class="bi {{
                                            $i <= $ulasan->rating
                                                ? 'bi-star-fill'
                                                : 'bi-star'
                                        }}"></i>

                                    @endfor

                                </div>

                                <div class="hu-date">

                                    {{ $ulasan->rating }} dari 5

                                </div>

                            </td>

                            {{-- SENTIMEN --}}

                            <td>

                                <span class="hu-badge
                                             hu-badge-{{ $kelasSentimen }}">

                                    {{ $statusSentimen }}

                                </span>

                            </td>

                            {{-- TANGGAL PENGHAPUSAN --}}

                            <td style="white-space: nowrap;">

                                <div style="font-weight: 600;
                                            color: #43584B;">

                                    {{ $ulasan->deleted_at
                                        ->timezone('Asia/Jakarta')
                                        ->locale('id')
                                        ->translatedFormat(
                                            'd M Y'
                                        ) }}

                                </div>

                                <div class="hu-date">

                                    {{ $ulasan->deleted_at
                                        ->timezone('Asia/Jakarta')
                                        ->format('H:i') }}

                                    WIB

                                </div>

                            </td>

                            {{-- STATUS HISTORI --}}

                            <td>

                                <span class="hu-badge
                                             hu-badge-neutral">

                                    <i class="bi bi-archive"></i>

                                    Histori

                                </span>

                                <div class="hu-date">

                                    <i class="bi bi-lock me-1"></i>

                                    Hanya Baca

                                </div>

                            </td>

                            {{-- AKSI LIHAT HISTORI --}}

                            <td>

                                <a href="{{ route(
                                    'pengelola.tanggapan-ulasan.detail-histori',
                                    $ulasan->id_ulasan
                                ) }}"
                                   class="hu-btn hu-btn-outline"
                                   style="white-space: nowrap;">

                                    <i class="bi bi-eye"></i>

                                    Lihat Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        {{-- KONDISI HISTORI KOSONG --}}

                        <tr>

                            <td colspan="7"
                                class="hu-empty">

                                <div class="hu-empty-icon">

                                    <i class="bi bi-clock-history"></i>

                                </div>

                                <h5>

                                    Belum Ada Histori Ulasan

                                </h5>

                                <p>

                                    Ulasan wisatawan yang
                                    dihapus dan masih memiliki
                                    riwayat percakapan akan
                                    ditampilkan pada halaman ini.

                                </p>

                                <a href="{{ route(
                                    'pengelola.tanggapan-ulasan.index'
                                ) }}"
                                   class="hu-btn
                                          hu-btn-primary mt-4">

                                    <i class="bi bi-arrow-left"></i>

                                    Kembali ke Daftar Ulasan

                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}

        @if($daftarHistori->total() > 0)

            <div class="hu-pagination">

                <span>

                    Menampilkan

                    {{ $daftarHistori->firstItem() }}

                    –

                    {{ $daftarHistori->lastItem() }}

                    dari

                    {{ $daftarHistori->total() }}

                    histori ulasan

                </span>

                @if($daftarHistori->hasPages())

                    {{ $daftarHistori->links(
                        'pagination::bootstrap-5'
                    ) }}

                @endif

            </div>

        @endif

    </div>

</div>

@endsection