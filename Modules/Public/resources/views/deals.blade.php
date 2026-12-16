@extends('layouts.app')
@section('title', 'Deals & Kupon Promo · PandeglangTrip')
@section('content')
<div class="catalog-header mb-4">
    <span class="eyebrow">DEALS &amp; PROMO PANDEGLANG</span>
    <h1>Klaim kupon hemat sebelum memesan</h1>
    <p class="text-secondary">Pilih kupon promo aktif, periksa syarat minimal transaksi dan kanal pembayarannya, lalu klaim sebelum kuota habis.</p>
</div>

@if($activeUser && $activeUser->isWisatawan() && $activeUser->coupon_status === 'CLAIMED' && $activeUser->claimedCoupon)
    @php($myCoupon = $activeUser->claimedCoupon)
    <div class="card border-success bg-success bg-opacity-10 p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge text-bg-success mb-2">KUPON AKTIF ANDA</span>
                <h2 class="h5 mb-1">{{ $myCoupon->code }} · {{ $myCoupon->title }}</h2>
                <p class="small text-secondary mb-0">
                    Potongan
                    <strong>{{ $myCoupon->discount_type === 'PERCENT' ? rtrim(rtrim((string) $myCoupon->discount_value, '0'), '.').'%' : 'Rp '.number_format((float) $myCoupon->discount_value, 0, ',', '.') }}</strong>
                    · Min. transaksi Rp {{ number_format((float) $myCoupon->min_transaction, 0, ',', '.') }}
                    · Kanal: {{ $myCoupon->payment_method ? str_replace('_', ' ', $myCoupon->payment_method) : 'Semua Metode' }}
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary btn-sm" href="{{ route('destinations.index') }}">Pakai di Destinasi</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('tours.index') }}">Pakai di Paket Tur</a>
            </div>
        </div>
    </div>
@endif

<form method="GET" action="{{ route('deals.index') }}" class="card p-3 p-md-4 mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-5">
            <label class="visually-hidden" for="deals-q">Cari kupon</label>
            <input class="form-control" id="deals-q" name="q" placeholder="Cari kode atau nama promo…" value="{{ request('q') }}" maxlength="100">
        </div>
        <div class="col-md-3">
            <label class="visually-hidden" for="deals-applies-to">Berlaku untuk</label>
            <select class="form-select" id="deals-applies-to" name="applies_to">
                <option value="">Semua Layanan</option>
                <option value="ALL" @selected(request('applies_to') === 'ALL')>Semua Produk (ALL)</option>
                <option value="DESTINATION" @selected(request('applies_to') === 'DESTINATION')>Tiket Destinasi</option>
                <option value="TOUR" @selected(request('applies_to') === 'TOUR')>Paket Tur</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="visually-hidden" for="deals-payment">Metode pembayaran</label>
            <select class="form-select" id="deals-payment" name="payment_method">
                <option value="">Semua Metode</option>
                @foreach(\App\Models\Payment::METHODS as $method)
                    <option value="{{ $method }}" @selected(request('payment_method') === $method)>{{ str_replace('_', ' ', $method) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100 py-3"><i class="bi bi-search me-1"></i>Filter</button>
        </div>
    </div>
</form>

<p class="small text-secondary mb-4">{{ $coupons->total() }} kupon promo aktif tersedia</p>

<div class="row g-4">
    @forelse($coupons as $coupon)
        <div class="col-md-6 col-lg-4">@include('public::partials.coupon-card', ['coupon' => $coupon, 'activeUser' => $activeUser])</div>
    @empty
        <div class="col-12 card text-center p-5">
            <i class="bi bi-ticket-perforated display-5 text-success mb-3"></i>
            <h2 class="h4">Belum ada kupon promo yang cocok</h2>
            <p class="text-secondary">Coba ubah filter pencarian atau lihat semua kupon promo yang tersedia.</p>
            <div><a href="{{ route('deals.index') }}" class="btn btn-outline-success">Lihat Semua Promo</a></div>
        </div>
    @endforelse
</div>

<div class="mt-5">{{ $coupons->links() }}</div>
@endsection
