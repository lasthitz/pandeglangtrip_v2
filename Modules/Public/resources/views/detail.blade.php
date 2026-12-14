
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
                $hariOperasional = [
                    'Senin',
                    'Selasa',
                    'Rabu',
                    'Kamis',
                    'Jumat',
                    'Sabtu',
                    'Minggu',
                ];

                $jadwalMingguan = $product
                    ->jadwalTiket()
                    ->get()
                    ->keyBy('hari_operasional');
            @endphp

            <div class="card p-4 mb-4">

                <h2 class="h4 mb-2" style="color:#103F32;">
                    Jadwal Operasional
                </h2>

                <p class="small text-secondary mb-4">
                    Informasi hari operasional dan kapasitas
                    tiket destinasi wisata.
                </p>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead style="background:#F0F5F1;">

                            <tr>
                                <th>Hari</th>
                                <th>Jam Operasional</th>
                                <th>Dewasa</th>
                                <th>Anak</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($hariOperasional as $hari)

                                @php
                                    $jadwal = $jadwalMingguan->get($hari);
                                @endphp

                                <tr>

                                    <td class="fw-semibold">
                                        {{ $hari }}
                                    </td>

                                    @if($jadwal)

                                        <td class="text-nowrap">

                                            {{ substr($jadwal->jam_buka, 0, 5) }}

                                            &ndash;

                                            {{ substr($jadwal->jam_tutup, 0, 5) }}

                                            <small class="text-secondary">
                                                WIB
                                            </small>

                                        </td>

                                        <td>
                                            {{ $jadwal->kuota_dewasa }}
                                            tiket
                                        </td>

                                        <td>
                                            {{ $jadwal->kuota_anak }}
                                            tiket
                                        </td>

                                        <td>

                                            <span
                                                class="badge rounded-pill"
                                                style="
                                                    background:#E6F5EC;
                                                    color:#176B53;
                                                "
                                            >
                                                Beroperasi
                                            </span>

                                        </td>

                                    @else

                                        <td>&mdash;</td>
                                        <td>&mdash;</td>
                                        <td>&mdash;</td>

                                        <td>

                                            <span
                                                class="badge rounded-pill"
                                                style="
                                                    background:#EDF0EE;
                                                    color:#758078;
                                                "
                                            >
                                                Tutup
                                            </span>

                                        </td>

                                    @endif

                                </tr>

                            @endforeach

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

                    Jadwal berlaku setiap minggu.
                    Kuota yang ditampilkan merupakan
                    kapasitas harian. Ketersediaan tiket
                    aktual mengikuti tanggal kunjungan
                    yang dipilih.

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
