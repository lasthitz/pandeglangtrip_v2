@extends('layouts.pengelola')
@section('page-title', ($coupon->exists ? 'Edit Kupon Deals' : 'Tambah Kupon Deals'))
@section('manager-content')
<div class="card p-4 p-lg-5">
    @if($errors->any())
        <div class="alert alert-danger mb-4">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $coupon->exists ? route('pengelola.coupons.update', $coupon) : route('pengelola.coupons.store') }}">
        @csrf
        @if($coupon->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-md-4">
                <label for="code" class="form-label">Kode Kupon</label>
                <input id="code" name="code" type="text" maxlength="50" class="form-control text-uppercase" value="{{ old('code', $coupon->code) }}" placeholder="Contoh: OVO50K" required>
                <small class="text-secondary">Huruf kapital, angka, tanda hubung atau garis bawah.</small>
            </div>
            <div class="col-md-8">
                <label for="title" class="form-label">Judul Promo</label>
                <input id="title" name="title" type="text" maxlength="255" class="form-control" value="{{ old('title', $coupon->title) }}" placeholder="Contoh: Diskon OVO Rp 50.000 Min. Transaksi Rp 500.000" required>
            </div>

            <div class="col-md-4">
                <label for="discount_type" class="form-label">Tipe Potongan</label>
                <select id="discount_type" name="discount_type" class="form-select" required>
                    <option value="FIXED" @selected(old('discount_type', $coupon->discount_type) === 'FIXED')>Nominal Tetap (Rp)</option>
                    <option value="PERCENT" @selected(old('discount_type', $coupon->discount_type) === 'PERCENT')>Persentase (%)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="discount_value" class="form-label">Nilai Potongan</label>
                <input id="discount_value" name="discount_value" type="number" step="0.01" min="1" class="form-control" value="{{ old('discount_value', $coupon->discount_value) }}" required>
            </div>
            <div class="col-md-4">
                <label for="max_discount" class="form-label">Maksimal Potongan Rp (Opsional)</label>
                <input id="max_discount" name="max_discount" type="number" step="0.01" min="0" class="form-control" value="{{ old('max_discount', $coupon->max_discount) }}" placeholder="Khusus tipe persen">
            </div>

            <div class="col-md-4">
                <label for="min_transaction" class="form-label">Minimal Transaksi (Rp)</label>
                <input id="min_transaction" name="min_transaction" type="number" step="0.01" min="0" class="form-control" value="{{ old('min_transaction', $coupon->min_transaction ?? 0) }}" required>
            </div>
            <div class="col-md-4">
                <label for="payment_method" class="form-label">Syarat Kanal Pembayaran</label>
                <select id="payment_method" name="payment_method" class="form-select">
                    <option value="">Semua Metode Pembayaran</option>
                    @foreach($paymentMethods as $method)
                        <option value="{{ $method }}" @selected(old('payment_method', $coupon->payment_method) === $method)>Khusus {{ str_replace('_', ' ', $method) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="applies_to" class="form-label">Berlaku Untuk Layanan</label>
                <select id="applies_to" name="applies_to" class="form-select" required>
                    <option value="ALL" @selected(old('applies_to', $coupon->applies_to) === 'ALL')>Semua Layanan (Destinasi & Paket Tur)</option>
                    <option value="DESTINATION" @selected(old('applies_to', $coupon->applies_to) === 'DESTINATION')>Khusus Tiket Destinasi</option>
                    <option value="TOUR" @selected(old('applies_to', $coupon->applies_to) === 'TOUR')>Khusus Paket Tur</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="quota" class="form-label">Kuota Klaim</label>
                <input id="quota" name="quota" type="number" min="{{ $coupon->exists ? max(1, (int) $coupon->claimed_count) : 1 }}" max="100000" class="form-control" value="{{ old('quota', $coupon->quota ?? 50) }}" required>
                @if($coupon->exists)
                    <small class="text-secondary">Sudah diklaim: {{ $coupon->claimed_count }}</small>
                @endif
            </div>
            <div class="col-md-4">
                <label for="valid_from" class="form-label">Berlaku Mulai</label>
                <input id="valid_from" name="valid_from" type="datetime-local" class="form-control" value="{{ old('valid_from', optional($coupon->valid_from)->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}" required>
            </div>
            <div class="col-md-4">
                <label for="valid_until" class="form-label">Berlaku Sampai</label>
                <input id="valid_until" name="valid_until" type="datetime-local" class="form-control" value="{{ old('valid_until', optional($coupon->valid_until)->format('Y-m-d\TH:i') ?? now()->addDays(30)->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="col-md-8">
                <label for="terms" class="form-label">Syarat & Ketentuan</label>
                <textarea id="terms" name="terms" rows="3" maxlength="2000" class="form-control" placeholder="Jelaskan syarat dan ketentuan penggunaan kupon untuk wisatawan...">{{ old('terms', $coupon->terms) }}</textarea>
            </div>
            <div class="col-md-4">
                <label for="is_active" class="form-label">Status Kupon</label>
                <select id="is_active" name="is_active" class="form-select">
                    <option value="1" @selected(old('is_active', $coupon->is_active ?? true) == 1)>Aktif</option>
                    <option value="0" @selected(old('is_active', $coupon->is_active ?? true) == 0)>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="mt-4 d-flex gap-3">
            <button type="submit" class="btn btn-primary px-4">Simpan Kupon</button>
            <a class="btn btn-light" href="{{ route('pengelola.coupons.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
