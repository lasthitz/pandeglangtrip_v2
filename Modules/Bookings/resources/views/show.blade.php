@extends('layouts.app')
@section('title','Detail pemesanan · PandeglangTrip')
@section('content')<a href="{{ route('bookings.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left me-2"></i>Pemesanan saya</a><div class="d-flex justify-content-between gap-3 align-items-center my-4"><div><span class="eyebrow">DETAIL PEMESANAN</span><h1 class="h2 mt-2">{{ $booking->bookable->name }}</h1><small class="text-secondary text-break">{{ $booking->booking_code }}</small></div>@include('components.status',['status'=>$booking->status])</div><div class="row g-4"><div class="col-lg-7"><div class="card p-4"><img src="{{ $booking->bookable->image_url }}" alt="{{ $booking->bookable->name }}" class="detail-image mb-4"><dl class="row"><dt class="col-sm-4">Wisatawan</dt><dd class="col-sm-8">{{ $booking->user->name }}</dd><dt class="col-sm-4">Jadwal</dt><dd class="col-sm-8">{{ $booking->schedule->label }}@if($booking->bookable_type==='tour')<small class="d-block">Sampai {{ $booking->schedule->end_date->format('d M Y') }}</small>@endif</dd><dt class="col-sm-4">Peserta</dt><dd class="col-sm-8">{{ $booking->quantity }} orang</dd><dt class="col-sm-4">Dipesan pada</dt><dd class="col-sm-8">{{ $booking->created_at->format('d M Y H:i') }}</dd><dt class="col-sm-4">Total</dt><dd class="col-sm-8 fw-bold text-success">Rp {{ number_format($booking->total_price,0,',','.') }}</dd></dl></div></div><div class="col-lg-5"><div class="card p-4 mb-4"><h2 class="h5">Pembayaran</h2><div class="d-flex justify-content-between my-3"><span>Status</span>@include('components.status',['status'=>$booking->payment->status])</div><p class="small text-secondary">{{ str_replace('_',' ',$booking->payment->payment_method) }}@if($booking->payment->paid_at) · {{ $booking->payment->paid_at->format('d M Y H:i') }} @endif</p>@if($booking->status==='PENDING')<a class="btn btn-primary w-100 mb-3 py-3" href="{{ route('payments.show',$booking) }}">Lanjutkan pembayaran</a><form method="POST" action="{{ route('bookings.cancel',$booking) }}" data-confirm="Batalkan pemesanan yang belum dibayar ini?">@csrf<button class="btn btn-outline-secondary w-100">Batalkan pemesanan</button></form>@elseif($booking->status==='PAID')<div class="alert alert-success small mb-0"><i class="bi bi-check-circle me-2"></i>Kuota Anda sudah dikonfirmasi. Simpan kode pemesanan ini.</div>@endif</div>
@if($booking->bookable_type === 'destination')

    {{-- UC-05 — PENGELOLAAN ULASAN WISATA --}}

    <section class="card p-4">

        <span class="eyebrow">
            PENGALAMAN WISATA
        </span>

        <h2 class="h5 mt-2">
            Ulasan wisata
        </h2>

        <p class="small text-secondary mb-3">
            Bagikan pengalaman perjalanan Anda setelah
            pembayaran berhasil dan kunjungan selesai.
        </p>

        <a href="{{ route(
            'ulasan-wisata.index',
            $booking->id
        ) }}"
           class="btn btn-primary w-100">

            <i class="bi bi-chat-square-text me-2"></i>
            Kelola ulasan wisata

        </a>

        <small class="d-block text-secondary mt-3">
            Lihat kelayakan, kelola ulasan, percakapan,
            dan histori ulasan Anda.
        </small>

    </section>

@elseif($booking->status==='PAID')<section class="card p-4">
<span class="eyebrow">BAGIKAN CERITA</span><h2 class="h5 mt-2">{{ $review ? 'Perbarui ulasan Anda' : 'Bagaimana perjalanan Anda?' }}</h2><form method="POST" action="{{ route('reviews.store',$booking) }}">@csrf<label for="rating" class="form-label mt-2">Penilaian</label><select class="form-select mb-3" id="rating" name="rating" required>@foreach([5=>'5 · Sangat baik',4=>'4 · Baik',3=>'3 · Cukup',2=>'2 · Kurang',1=>'1 · Sangat kurang'] as $value=>$label)<option value="{{ $value }}" @selected(old('rating',$review?->rating ?? 5)==$value)>{{ $label }}</option>@endforeach</select><label for="comment" class="form-label">Cerita Anda (opsional)</label><textarea id="comment" name="comment" class="form-control mb-3" rows="4" maxlength="2000">{{ old('comment',$review?->comment) }}</textarea><button class="btn btn-primary w-100">Simpan ulasan</button><small class="d-block text-secondary mt-3">Satu ulasan per produk. Menyimpan kembali akan memperbarui ulasan Anda.</small></form></section>@else<div class="card p-4 text-secondary small"><i class="bi bi-chat-square-heart fs-3 text-success mb-3"></i>Ulasan tersedia setelah pembayaran berhasil.</div>@endif</div></div>@endsection