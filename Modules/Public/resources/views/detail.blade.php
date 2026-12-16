
@extends('layouts.app')

@section('title', $product->name.' · PandeglangTrip')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="/">Beranda</a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route($kind.'.index') }}">
                {{ $kind === 'tours' ? 'Paket wisata' : 'Destinasi' }}
            </a>
        </li>

        <li class="breadcrumb-item active">
            {{ $product->name }}
        </li>

    </ol>
</nav>

<div class="row g-4 g-lg-5">

    <div class="col-lg-8">

        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            class="detail-image mb-4"
            onerror="this.onerror=null;this.src='{{ asset('images/placeholders/'.($kind==='tours' ? 'tour' : 'destination').'.svg') }}'"
        >

        <span class="eyebrow">
            {{ $kind === 'tours'
                ? 'PENGALAMAN LOKAL'
                : 'DESTINASI PILIHAN' }}
        </span>

        <h1 class="mt-2">
            {{ $product->name }}
        </h1>

        <p class="text-secondary">

            <i class="bi bi-geo-alt me-1"></i>

            {{ $product->location ?? 'Pandeglang, Banten' }}

            <span class="mx-2">·</span>

            Oleh
            {{ $product->owner->pengelolaProfile?->business_name
                ?? $product->owner->name }}

        </p>

        {{-- Informasi Perjalanan --}}
        <div class="card p-4 mb-4">

            <h2 class="h4">Tentang perjalanan</h2>

            <p class="preserve-lines mb-0">
                {{ $product->description }}
            </p>

            @if($kind === 'tours')

                <div class="d-flex gap-4 mt-4 small">

                    <span>
                        <i class="bi bi-clock me-2"></i>
                        {{ $product->duration }}
                    </span>

                    <span>
                        <i class="bi bi-person-badge me-2"></i>
                        Pemandu: {{ $product->guide_name }}
                    </span>

                </div>

                <hr>

                <h2 class="h4">Rencana perjalanan</h2>

                <p class="preserve-lines mb-0">
                    {{ $product->itinerary }}
                </p>

            @endif

        </div>

        
        {{-- Jadwal Operasional UC-04 --}}

        @if($kind === 'destinations' && $product->jadwalTiket()->exists())

            @php
                $sekarang = \Carbon\CarbonImmutable::now(
                    'Asia/Jakarta'
                );

                $daftarJadwalKunjungan = $product
                    ->schedules()
                    ->whereNotNull('id_jadwal')
                    ->where('is_active', true)
                    ->whereDate(
                        'visit_date',
                        '>=',
                        $sekarang->toDateString()
                    )
                    ->orderBy('visit_date')
                    ->orderBy('open_time')
                    ->get();
            @endphp

            <div class="card p-4 mb-4">

                <h2 class="h4 mb-2" style="color:#103F32;">
                    Jadwal Operasional
                </h2>

                <p class="small text-secondary mb-4">
                    Informasi tanggal kunjungan, jam buka
                    dan tutup, serta kapasitas tiket
                    destinasi wisata.
                </p>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead style="background:#F0F5F1;">

                            <tr>
                                <th>Hari dan Tanggal</th>
                                <th>Jam Operasional</th>
                                <th>Kuota Tiket</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($daftarJadwalKunjungan as $jadwal)

                                @php
                                    $tanggalKunjungan =
                                        \Carbon\CarbonImmutable::parse(
                                            $jadwal->visit_date
                                                ->format('Y-m-d'),
                                            'Asia/Jakarta'
                                        );

                                    $waktuBuka = $tanggalKunjungan
                                        ->setTimeFromTimeString(
                                            $jadwal->open_time
                                        );

                                    $waktuTutup = $tanggalKunjungan
                                        ->setTimeFromTimeString(
                                            $jadwal->close_time
                                        );

                                    if ($sekarang->greaterThanOrEqualTo($waktuTutup)) {

                                        $statusJadwal = 'Selesai';

                                        $warnaLatar = '#EDF0EE';

                                        $warnaTeks = '#758078';

                                    } elseif ($jadwal->remaining_quota <= 0) {

                                        $statusJadwal = 'Kuota Habis';

                                        $warnaLatar = '#FCEBEC';

                                        $warnaTeks = '#B94040';

                                    } elseif ($sekarang->lessThan($waktuBuka)) {

                                        $statusJadwal = 'Terjadwal';

                                        $warnaLatar = '#F8F1E2';

                                        $warnaTeks = '#A88746';

                                    } else {

                                        $statusJadwal = 'Beroperasi';

                                        $warnaLatar = '#E6F5EC';

                                        $warnaTeks = '#176B53';
                                    }
                                @endphp

                                <tr>

                                    <td class="fw-semibold">

                                        {{ $tanggalKunjungan
                                            ->locale('id')
                                            ->translatedFormat('l') }}

                                        <small class="d-block text-secondary">

                                            {{ $tanggalKunjungan
                                                ->locale('id')
                                                ->translatedFormat('d F Y') }}

                                        </small>

                                    </td>

                                    <td class="text-nowrap">

                                        {{ substr(
                                            $jadwal->open_time,
                                            0, 5
                                        ) }}

                                        &ndash;

                                        {{ substr(
                                            $jadwal->close_time,
                                            0, 5
                                        ) }}

                                        <small class="text-secondary">
                                            WIB
                                        </small>

                                    </td>

                                     <td>

                                        {{ number_format(
                                            $jadwal->quota,
                                            0, ',', '.'
                                        ) }} tiket

                                    </td>

                                    <td>

                                        <span
                                            class="badge rounded-pill"
                                            style="
                                                background:{{ $warnaLatar }};
                                                color:{{ $warnaTeks }};
                                            "
                                        >
                                            {{ $statusJadwal }}
                                        </span>

                                    </td>

                                </tr>

                              @empty

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center text-secondary py-4"
                                    >
                                        Jadwal kunjungan berikutnya
                                        belum tersedia.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div
                    class="rounded-3 p-3 mt-2 small"
                    style="
                        background:#F8FAF8;
                        border-left:3px solid #C5A467;
                        color:#526D5D;
                    "
                >

                    <i class="bi bi-info-circle me-2"></i>

                    Jadwal berlaku sesuai tanggal kunjungan
                    yang ditentukan pengelola.

                    Jam operasional menunjukkan waktu buka
                    dan tutup destinasi wisata.

                    Kuota yang ditampilkan merupakan kapasitas
                    harian. Ketersediaan tiket aktual mengikuti
                    tanggal kunjungan yang dipilih.

                </div>

            </div>


        @else

            {{-- Jadwal Bawaan Kelompok --}}
            <div class="card p-4 mb-4">

                <h2 class="h4 mb-3">
                    Jadwal tersedia
                </h2>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Jadwal</th>
                                <th>Waktu</th>
                                <th>Sisa kuota</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($schedules as $schedule)

                                <tr>

                                    <td>

                                        {{ ($schedule->visit_date
                                            ?? $schedule->start_date)
                                            ->format('d M Y') }}

                                        @if($kind === 'tours')

                                            <small class="d-block text-secondary">

                                                sampai
                                                {{ $schedule->end_date
                                                    ->format('d M Y') }}

                                            </small>

                                        @endif

                                    </td>

                                    <td>

                                        {{ substr(
                                            $schedule->open_time
                                            ?? $schedule->departure_time,
                                            0, 5
                                        ) }}

                                        @if($kind === 'destinations')

                                            &ndash;

                                            {{ substr(
                                                $schedule->close_time,
                                                0, 5
                                            ) }}

                                        @endif

                                    </td>

                                    <td>

                                        <span class="badge text-bg-light">

                                            {{ $schedule->remaining_quota }}
                                            orang

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="3"
                                        class="text-secondary py-4"
                                    >
                                        Jadwal berikutnya belum tersedia.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        @endif

        
{{-- UC-05 — Ulasan Wisata Destinasi --}}

@if($kind === 'destinations')

    @php
        $jumlahUlasan = 0;
        $totalNilaiRating = 0;

        for ($bintang = 1; $bintang <= 5; $bintang++) {

            $jumlahRating = (int) data_get(
                $statistikRating,
                'rating_' . $bintang,
                0
            );

            $jumlahUlasan += $jumlahRating;

            $totalNilaiRating +=
                $bintang * $jumlahRating;
        }

        $rataRataRating = $jumlahUlasan > 0
            ? $totalNilaiRating / $jumlahUlasan
            : 0;
    @endphp

    <section class="card p-3 p-md-4">

        {{-- JUDUL ULASAN --}}

        <span class="eyebrow">
            CERITA PERJALANAN
        </span>

        <h2 class="h4 mt-2 mb-2"
            style="color: #174C3C;">

            Ulasan wisatawan

        </h2>

        <p class="small text-secondary mb-4">

            Kenali destinasi melalui pengalaman
            wisatawan yang telah berkunjung.

        </p>

        {{-- RINGKASAN STATISTIK RATING --}}

        <div class="rounded-3 p-3 p-md-4 mb-4"
             style="background: #F5F8F5;
                    border: 1px solid #E5EBE7;">

            <div class="d-flex flex-wrap
                        align-items-center gap-3">

                <div class="display-5 fw-bold"
                     style="color: #174C3C;">

                    {{ $jumlahUlasan > 0
                        ? number_format(
                            $rataRataRating,
                            1,
                            ',',
                            '.'
                        )
                        : '–' }}

                </div>

                <div>

                    <div class="text-warning fs-5">

                        @for($i = 1; $i <= 5; $i++)

                            @if($rataRataRating >= $i)

                                <i class="bi bi-star-fill"></i>

                            @elseif($rataRataRating >= $i - 0.5)

                                <i class="bi bi-star-half"></i>

                            @else

                                <i class="bi bi-star"></i>

                            @endif

                        @endfor

                    </div>

                    <small class="text-secondary">

                        Berdasarkan {{ $jumlahUlasan }}
                        ulasan wisatawan

                    </small>

                </div>

            </div>

        </div>

        {{-- PRATINJAU ULASAN TERBARU --}}

        @forelse($daftarUlasan as $ulasan)

            <article class="border-bottom pb-3 mb-3">

                <div class="d-flex align-items-start
                            gap-3">

                    <div class="rounded-circle
                                d-flex align-items-center
                                justify-content-center
                                flex-shrink-0"
                         style="width: 44px;
                                height: 44px;
                                background: #E8F2EC;
                                color: #176B53;">

                        <i class="bi bi-person-fill fs-5"></i>

                    </div>

                    <div class="flex-grow-1"
                         style="min-width: 0;">

                        <div class="d-flex flex-wrap
                                    justify-content-between
                                    align-items-center gap-2">

                            <strong>

                                {{ $ulasan->pemesanan?->user?->name
                                    ?? 'Wisatawan' }}

                            </strong>

                            <div class="text-warning small"
                                 aria-label="{{ $ulasan->rating }} dari 5 bintang">

                                @for($i = 1; $i <= 5; $i++)

                                    <i class="bi {{ $i <= $ulasan->rating
                                        ? 'bi-star-fill'
                                        : 'bi-star' }}"></i>

                                @endfor

                            </div>

                        </div>

                        <small class="text-secondary">

                            {{ $ulasan->created_at
                                ->format('d M Y') }}

                            @if($ulasan->updated_at
                                ->gt($ulasan->created_at))

                                · Diubah

                            @endif

                        </small>

                        <p class="mt-2 mb-0 text-break"
                           style="white-space: pre-wrap;">{{ \Illuminate\Support\Str::limit($ulasan->teks_ulasan, 200) }}</p>

                    </div>

                </div>

            </article>

        @empty

            <div class="text-center py-4">

                <i class="bi bi-chat-square-heart
                          display-5 text-success"></i>

                <h3 class="h6 mt-3">

                    Belum ada ulasan wisatawan

                </h3>

                <p class="small text-secondary mb-0">

                    Ulasan dari wisatawan yang telah
                    berhasil melakukan pembayaran tiket destinasi
                    akan ditampilkan di sini.

                </p>

            </div>

        @endforelse

        {{-- AKSES HALAMAN ULASAN PUBLIK --}}

        <a href="{{ route(
            'ulasan-wisata.publik',
            $product->id
        ) }}"
           class="btn btn-outline-success w-100 mt-3">

            Lihat semua ulasan

            <i class="bi bi-arrow-right ms-2"></i>

        </a>

    </section>

@else

    {{-- Cerita Wisatawan Bawaan Kelompok --}}
    <section class="card p-4">


            <h2 class="h4 mb-3">

                Cerita wisatawan

                <span class="text-secondary fs-6">
                    ({{ $reviews->total() }})
                </span>

            </h2>

            @forelse($reviews as $review)

                <div class="border-bottom pb-3 mb-3">

                    <div class="d-flex justify-content-between">

                        <strong>
                            {{ $review->user->name }}
                        </strong>

                        <span
                            class="text-warning"
                            aria-label="{{ $review->rating }} dari 5 bintang"
                        >

                            {{ str_repeat('★', $review->rating) }}

                            {{ str_repeat('☆', 5 - $review->rating) }}

                        </span>

                    </div>

                    <small class="text-secondary">

                        {{ $review->updated_at->format('d M Y') }}

                    </small>

                    <p class="mb-0 mt-2 preserve-lines">

                        {{ $review->comment }}

                    </p>

                </div>

            @empty

                <p class="text-secondary mb-0">

                    Belum ada ulasan.
                    Jadilah yang pertama membagikan cerita.

                </p>

            @endforelse

            {{ $reviews->links() }}

        </section>

    @endif

    </div>

    {{-- Formulir Pemesanan Bawaan Kelompok --}}
    <aside class="col-lg-4">

        <div class="card p-4 booking-panel">

            <span class="small text-secondary">
                Harga per orang
            </span>

            <div class="h2 text-success fw-bold mt-1">

                Rp {{ number_format($product->price, 0, ',', '.') }}

            </div>

            <p class="small text-secondary">
                Pilih jadwal dan jumlah peserta.
            </p>

            <hr>

            @if($schedules->isEmpty())

                <div class="alert alert-light">
                    Belum ada jadwal yang dapat dipesan.
                </div>

            @elseif(!auth()->check())

                <a
                    class="btn btn-primary w-100 py-3"
                    href="{{ route('login') }}"
                >
                    Masuk untuk memesan
                </a>

                <p class="small text-secondary mt-3">

                    Belum punya akun?

                    <a href="{{ route('register') }}">
                        Daftar wisatawan
                    </a>

                </p>

            @elseif(auth()->user()->role === 'wisatawan')

                @if(Route::has('bookings.'.$kind.'.store'))

                    <form
                        method="POST"
                        action="{{ route(
                            'bookings.'.$kind.'.store',
                            $product
                        ) }}"
                    >

                        @csrf

                        <label
                            for="schedule_id"
                            class="form-label"
                        >
                            Jadwal perjalanan
                        </label>

                        <select
                            class="form-select mb-3"
                            id="schedule_id"
                            name="schedule_id"
                            required
                        >

                            @foreach($schedules as $schedule)

                                <option
                                    value="{{ $schedule->id }}"
                                    @selected(old('schedule_id') == $schedule->id)
                                >

                                    {{ $schedule->label }}

                                    ·

                                    {{ $schedule->remaining_quota }}
                                    kuota

                                </option>

                            @endforeach

                        </select>

                        <label
                            for="quantity"
                            class="form-label"
                        >
                            Jumlah peserta
                        </label>

                        <input
                            id="quantity"
                            name="quantity"
                            type="number"
                            min="1"
                            max="10000"
                            class="form-control mb-3"
                            value="{{ old('quantity', 1) }}"
                            required
                        >

                        <button class="btn btn-primary w-100 py-3">

                            Pesan perjalanan

                            <i class="bi bi-arrow-right ms-2"></i>

                        </button>

                    </form>

                    <small class="text-secondary d-block mt-3">

                        <i class="bi bi-info-circle me-1"></i>

                        Kuota dikurangi saat pembayaran berhasil.
                        Pembayaran dalam aplikasi ini adalah simulasi.

                    </small>

                @else

                    <p>
                        Formulir pemesanan segera tersedia.
                    </p>

                @endif

            @else

                <div class="alert alert-light">

                    Pemesanan tersedia untuk akun wisatawan.

                </div>

            @endif

        </div>

    </aside>

</div>

@endsection
