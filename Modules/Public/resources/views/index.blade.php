@extends('layouts.app')
@section('content')
<section class="hero hero-docked position-relative overflow-hidden">
    <img src="{{ asset(config('travel_images.hero.path')) }}" alt="{{ config('travel_images.hero.alt') }}" class="hero-art" width="1920" height="927" fetchpriority="high" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/placeholders/hero.svg') }}'">
    <div class="hero-copy position-relative">
        <span class="eyebrow text-white"><i class="bi bi-geo-alt me-2"></i>PANDEGLANG, BANTEN</span>
        <h1>Lebih dekat<br>dengan alam.<br><span>Lebih banyak cerita.</span></h1>
        <p>Pantai yang tenang, petualangan hijau, promo hemat, dan pengalaman lokal. Semua menunggu untuk Anda jelajahi.</p>
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <a id="btn-hero-explore" class="btn btn-warning px-4 py-3 fw-semibold" href="{{ route('destinations.index') }}">Temukan perjalanan <i class="bi bi-arrow-up-right ms-2"></i></a>
            <button type="button" class="btn btn-outline-light px-4 py-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#getAppModal"><i class="bi bi-phone me-2"></i>Unduh App</button>
        </div>
        <div class="mt-4 small text-white-50"><i class="bi bi-check-circle me-2"></i>Pilihan lokal <span class="mx-2">·</span> Jadwal &amp; kuota jelas <span class="mx-2">·</span> Promo Deals</div>
    </div>
</section>

<section class="discovery-dock card p-3 p-lg-4 mb-4" aria-label="Pencarian cepat PandeglangTrip">
    <ul class="nav nav-pills discovery-tabs gap-2 mb-3" id="discoveryTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-destinasi-btn" data-bs-toggle="pill" data-bs-target="#tab-destinasi" type="button" role="tab" aria-controls="tab-destinasi" aria-selected="true">
                <i class="bi bi-ticket-perforated me-1"></i>Tiket Destinasi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-paket-btn" data-bs-toggle="pill" data-bs-target="#tab-paket" type="button" role="tab" aria-controls="tab-paket" aria-selected="false">
                <i class="bi bi-compass me-1"></i>Paket Wisata
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-deals-btn" data-bs-toggle="pill" data-bs-target="#tab-deals" type="button" role="tab" aria-controls="tab-deals" aria-selected="false">
                <i class="bi bi-percent me-1"></i>Deals &amp; Kupon
            </button>
        </li>
    </ul>

    <div class="tab-content" id="discoveryTabsContent">
        <div class="tab-pane fade show active" id="tab-destinasi" role="tabpanel" aria-labelledby="tab-destinasi-btn">
            <form method="GET" action="{{ route('destinations.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-9">
                        <label class="visually-hidden" for="home-search-dest">Cari destinasi wisata</label>
                        <input id="home-search-dest" type="text" name="q" class="form-control" placeholder="Cari pantai, alam, lokasi, atau aktivitas di Pandeglang…" maxlength="100">
                    </div>
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary w-100 py-3"><i class="bi bi-search me-2"></i>Cari &amp; Rekomendasikan</button>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center mt-3">
                    <span class="small text-secondary fw-semibold me-1">Minat populer:</span>
                    @foreach(['Pantai','Alam','Petualangan','Snorkeling','Keluarga','Budaya','Trekking','Kuliner'] as $interest)
                        <label class="btn btn-sm btn-outline-secondary rounded-pill">
                            <input type="checkbox" class="form-check-input me-1" name="interests[]" value="{{ $interest }}">
                            {{ $interest }}
                        </label>
                    @endforeach
                </div>
            </form>
        </div>

        <div class="tab-pane fade" id="tab-paket" role="tabpanel" aria-labelledby="tab-paket-btn">
            <form method="GET" action="{{ route('tours.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-9">
                        <label class="visually-hidden" for="home-search-tour">Cari paket wisata</label>
                        <input id="home-search-tour" type="text" name="q" class="form-control" placeholder="Cari paket tur bersama pemandu lokal (mis. Ujung Kulon, Tanjung Lesung)…" maxlength="100">
                    </div>
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary w-100 py-3"><i class="bi bi-search me-2"></i>Cari Paket</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="tab-pane fade" id="tab-deals" role="tabpanel" aria-labelledby="tab-deals-btn">
            <form method="GET" action="{{ route('deals.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-7">
                        <label class="visually-hidden" for="home-search-deals">Cari kode kupon deals</label>
                        <input id="home-search-deals" type="text" name="q" class="form-control" placeholder="Cari kode promo atau judul kupon (mis. OVO50K, PANTAI20, QRIS25K)…" maxlength="100">
                    </div>
                    <div class="col-lg-3">
                        <button type="submit" class="btn btn-primary w-100 py-3"><i class="bi bi-search me-2"></i>Cari Promo</button>
                    </div>
                    <div class="col-lg-2">
                        <a href="#deals-section" class="btn btn-outline-success w-100 py-3">Lihat di Bawah</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<div class="row g-3 py-4 mb-5 feature-strip">
    @foreach(['bi-map'=>'Pilihan destinasi lokal & rekomendasi cerdas','bi-calendar-check'=>'Jadwal & kuota real-time jelas','bi-ticket-perforated'=>'Promo Deals & E-Ticket PDF instan'] as $icon=>$label)
        <div class="col-md-4"><i class="bi {{ $icon }} me-3 text-success"></i>{{ $label }}</div>
    @endforeach
</div>

<section id="deals-section" class="mb-5">
    <div class="section-heading">
        <div>
            <span class="eyebrow">DEALS &amp; PROMO</span>
            <h2>Klaim kupon hemat untuk perjalanan Anda</h2>
            <p>Klaim promo sebelum kuota habis, lalu gunakan saat memesan tiket destinasi atau paket wisata.</p>
        </div>
        <a href="{{ route('deals.index') }}" class="text-success fw-semibold">Semua deals <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
    <div class="row g-4">
        @forelse($coupons as $coupon)
            <div class="col-md-6 col-lg-4">@include('public::partials.coupon-card', ['coupon' => $coupon, 'activeUser' => $activeUser])</div>
        @empty
            <div class="col-12 card p-4 text-center text-secondary">Promo kupon diskon segera hadir.</div>
        @endforelse
    </div>
</section>

<section class="mb-5">
    <div class="section-heading">
        <div>
            <span class="eyebrow">MULAI DARI SINI</span>
            <h2>Tempat untuk melepas penat</h2>
            <p>Pilih destinasi dan tentukan hari terbaik Anda.</p>
        </div>
        <a href="{{ route('destinations.index') }}" class="text-success fw-semibold">Semua destinasi <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
    <div class="row g-4">
        @forelse($destinations as $product)
            <div class="col-md-6 col-lg-4">@include('public::partials.card',['kind'=>'destinations'])</div>
        @empty
            <p>Destinasi segera hadir.</p>
        @endforelse
    </div>
</section>

<section class="mb-5">
    <div class="section-heading">
        <div>
            <span class="eyebrow">PERJALANAN PILIHAN</span>
            <h2>Petualangan, sudah direncanakan</h2>
            <p>Jelajahi lebih jauh bersama pemandu lokal.</p>
        </div>
        <a href="{{ route('tours.index') }}" class="text-success fw-semibold">Semua paket <i class="bi bi-arrow-right ms-2"></i></a>
    </div>
    <div class="row g-4">
        @forelse($tours as $product)
            <div class="col-md-6 col-lg-4">@include('public::partials.card',['kind'=>'tours'])</div>
        @empty
            <p>Paket wisata segera hadir.</p>
        @endforelse
    </div>
</section>

<section class="get-app-banner row g-4 align-items-center m-0 p-4 p-lg-5 mb-5 text-white">
    <div class="col-lg-8">
        <span class="eyebrow text-warning">APLIKASI MOBILE WISATAWAN</span>
        <h2 class="mt-2">Jelajahi Pandeglang Lebih Praktis di Ponsel Anda</h2>
        <p class="text-white-50 mb-3">Akses katalog rekomendasi destinasi berbasis minat, klaim kupon Deals, pesan tiket, hingga simpan E-Ticket PDF langsung di layar utama HP Anda.</p>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white"><i class="bi bi-stars me-1 text-warning"></i>Rekomendasi Cerdas</span>
            <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white"><i class="bi bi-ticket-perforated me-1 text-warning"></i>Klaim Deals</span>
            <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white"><i class="bi bi-file-earmark-pdf me-1 text-warning"></i>E-Ticket PDF</span>
        </div>
        <div class="d-flex flex-wrap gap-3">
            <a id="btn-banner-get-app" class="btn btn-warning px-4 py-3 fw-semibold" href="{{ url('/mobile/') }}" target="_blank" rel="noopener"><i class="bi bi-phone me-2"></i>Buka / Unduh App</a>
            <button type="button" class="btn btn-outline-light px-4 py-3" data-bs-toggle="modal" data-bs-target="#getAppModal">Cara Pasang di HP</button>
        </div>
    </div>
    <div class="col-lg-4 d-flex justify-content-lg-end justify-content-center">
        <div class="get-app-phone-mock">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong class="small text-white"><i class="bi bi-compass-fill text-warning me-1"></i>PandeglangTrip</strong>
                <span class="badge bg-warning text-dark">Mobile</span>
            </div>
            <div class="bg-white text-dark rounded-3 p-3 mb-2">
                <div class="small fw-bold text-success">Deals Aktif Tersedia</div>
                <div class="small text-secondary">Klaim kupon hemat langsung dari HP Anda.</div>
            </div>
            <div class="bg-white bg-opacity-10 rounded-3 p-2 small text-white-50 d-flex justify-content-between">
                <span><i class="bi bi-qr-code me-1"></i>E-Ticket Digital</span>
                <span class="text-warning fw-semibold">Siap Pakai</span>
            </div>
        </div>
    </div>
</section>

<section class="partner-banner row g-4 align-items-center m-0 p-4 p-lg-5">
    <div class="col-lg-8">
        <span class="eyebrow">TUMBUH BERSAMA</span>
        <h2>Punya pengalaman wisata untuk dibagikan?</h2>
        <p class="mb-0">Kelola destinasi, jadwal, kupon deals, dan transaksi Anda dalam satu tempat.</p>
    </div>
    <div class="col-lg-4 text-lg-end">
        <a class="btn btn-primary px-4 py-3" href="{{ route('register.pengelola') }}">Daftar pengelola <i class="bi bi-arrow-up-right ms-2"></i></a>
    </div>
</section>
@endsection
