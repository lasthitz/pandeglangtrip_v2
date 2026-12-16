@extends('layouts.pengelola')
@section('page-title', 'Deals & Kupon Diskon')
@section('manager-content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <p class="text-secondary mb-0">Kelola promo kupon diskon, kuota klaim, minimal transaksi, dan kanal pembayaran khusus untuk wisatawan.</p>
    <a class="btn btn-primary" href="{{ route('pengelola.coupons.create') }}">
        <i class="bi bi-plus-lg me-2"></i>Tambah Kupon Deals
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card p-4 h-100 stat-card">
            <span class="small text-secondary">Total Kupon Dibuat</span>
            <strong class="h3 mt-2 mb-0">{{ $totalCoupons }}</strong>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card p-4 h-100 stat-card">
            <span class="small text-secondary">Kupon Aktif Berlaku</span>
            <strong class="h3 mt-2 mb-0 text-success">{{ $activeCoupons }}</strong>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card p-4 h-100 stat-card">
            <span class="small text-secondary">Total Klaim Wisatawan</span>
            <strong class="h3 mt-2 mb-0">{{ $totalClaimed }}</strong>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">{{ $errors->first() }}</div>
@endif

<div class="card p-4">
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <label class="visually-hidden" for="q">Cari kupon</label>
            <input id="q" class="form-control" name="q" placeholder="Cari kode atau judul kupon..." value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <label class="visually-hidden" for="active">Status kupon</label>
            <select class="form-select" id="active" name="active">
                <option value="">Semua status</option>
                <option value="1" @selected(request('active') === '1')>Aktif</option>
                <option value="0" @selected(request('active') === '0')>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-light w-100 py-3">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode & Judul</th>
                    <th>Potongan</th>
                    <th>Syarat & Ketentuan</th>
                    <th>Kuota Klaim</th>
                    <th>Masa Berlaku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    <tr>
                        <td>
                            <span class="badge text-bg-dark mb-1">{{ $coupon->code }}</span>
                            <div class="fw-semibold">{{ $coupon->title }}</div>
                            <small class="text-secondary">
                                Berlaku: {{ $coupon->applies_to === 'ALL' ? 'Semua Layanan' : ($coupon->applies_to === 'DESTINATION' ? 'Tiket Destinasi' : 'Paket Tur') }}
                            </small>
                        </td>
                        <td class="text-nowrap fw-semibold text-success">
                            @if($coupon->discount_type === 'PERCENT')
                                {{ rtrim(rtrim((string) $coupon->discount_value, '0'), '.') }}%
                                @if($coupon->max_discount)
                                    <small class="d-block text-secondary fw-normal">Maks. Rp {{ number_format($coupon->max_discount, 0, ',', '.') }}</small>
                                @endif
                            @else
                                Rp {{ number_format($coupon->discount_value, 0, ',', '.') }}
                            @endif
                        </td>
                        <td>
                            <small class="d-block">Min. transaksi: <strong>Rp {{ number_format($coupon->min_transaction, 0, ',', '.') }}</strong></small>
                            <small class="d-block text-secondary">
                                Kanal: <strong>{{ $coupon->payment_method ? str_replace('_', ' ', $coupon->payment_method) : 'Semua Metode' }}</strong>
                            </small>
                        </td>
                        <td class="text-nowrap">
                            <strong>{{ $coupon->claimed_count }}</strong> / {{ $coupon->quota }}
                            <small class="d-block text-secondary">Sisa {{ $coupon->remainingQuota() }}</small>
                        </td>
                        <td>
                            <small class="d-block">{{ $coupon->valid_from?->format('d M Y H:i') }}</small>
                            <small class="d-block text-secondary">s.d. {{ $coupon->valid_until?->format('d M Y H:i') }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $coupon->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                {{ $coupon->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('pengelola.coupons.toggle', $coupon) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-light btn-sm" type="submit">
                                        {{ $coupon->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <a class="btn btn-outline-success btn-sm" href="{{ route('pengelola.coupons.edit', $coupon) }}">Edit</a>
                                <form method="POST" action="{{ route('pengelola.coupons.destroy', $coupon) }}" onsubmit="return confirm('Hapus kupon ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-secondary">
                            Belum ada kupon deals. Mulai dengan menambahkan kupon diskon untuk wisatawan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $coupons->links() }}
</div>
@endsection
