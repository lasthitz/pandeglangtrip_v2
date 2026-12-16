@php
    $remaining = $coupon->remainingQuota();
    $quotaTotal = max((int) $coupon->quota, 1);
    $quotaPercent = (int) min(100, round(($remaining / $quotaTotal) * 100));
    $scopeLabel = $coupon->applies_to === 'ALL' ? 'Semua Layanan' : ($coupon->applies_to === 'DESTINATION' ? 'Tiket Destinasi' : 'Paket Tur');
    $discountText = $coupon->discount_type === 'PERCENT'
        ? rtrim(rtrim((string) $coupon->discount_value, '0'), '.').'%'
        : 'Rp '.number_format((float) $coupon->discount_value, 0, ',', '.');
    $isClaimed = isset($activeUser) && $activeUser && (int) $activeUser->coupon_id === (int) $coupon->id && $activeUser->coupon_status === 'CLAIMED';
    $isUsed = isset($activeUser) && $activeUser && (int) $activeUser->coupon_id === (int) $coupon->id && $activeUser->coupon_status === 'USED';
@endphp
<article class="card deal-card h-100 overflow-hidden d-flex flex-column">
    <div class="deal-card-top p-4 text-white">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="deal-code-pill">{{ $coupon->code }}</span>
            <span class="badge bg-white bg-opacity-25 text-white border border-white border-opacity-25">{{ $scopeLabel }}</span>
        </div>
        <div class="h3 fw-bold mb-0">{{ $discountText }} <span class="fs-6 fw-normal opacity-75">OFF</span></div>
        @if($coupon->discount_type === 'PERCENT' && $coupon->max_discount)
            <small class="d-block opacity-75 mt-1">Maks. potongan Rp {{ number_format((float) $coupon->max_discount, 0, ',', '.') }}</small>
        @endif
    </div>
    <div class="card-body p-4 d-flex flex-column flex-grow-1">
        <h3 class="h5 mb-2">{{ $coupon->title }}</h3>
        @if($coupon->terms)
            <p class="small text-secondary mb-3">{{ \Illuminate\Support\Str::limit($coupon->terms, 95) }}</p>
        @endif
        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge bg-light text-dark border">Min. Rp {{ number_format((float) $coupon->min_transaction, 0, ',', '.') }}</span>
            <span class="badge bg-light text-dark border">Kanal: {{ $coupon->payment_method ? str_replace('_', ' ', $coupon->payment_method) : 'Semua Metode' }}</span>
        </div>
        <div class="mt-auto">
            <div class="d-flex justify-content-between small text-secondary mb-1">
                <span>Sisa kuota: <strong>{{ $remaining }}</strong> / {{ $coupon->quota }}</span>
                <span>s.d. {{ $coupon->valid_until?->format('d M Y') }}</span>
            </div>
            <div class="progress mb-3" style="height: 6px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $quotaPercent }}%;" aria-valuenow="{{ $quotaPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            @if(!auth()->check())
                <a href="{{ route('login') }}" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk untuk Klaim</a>
            @elseif(auth()->user()->role === 'wisatawan')
                @if($isClaimed)
                    <span class="btn btn-success disabled w-100"><i class="bi bi-check-circle me-1"></i>Sudah Diklaim · Siap Dipakai</span>
                @elseif($isUsed)
                    <span class="btn btn-light border disabled w-100">Sudah Digunakan</span>
                @elseif(!$coupon->isClaimable())
                    <span class="btn btn-secondary disabled w-100">Kuota Habis</span>
                @else
                    <form method="POST" action="{{ route('deals.claim', $coupon) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-ticket-perforated me-1"></i>Klaim Kupon</button>
                    </form>
                @endif
            @else
                <a href="{{ route('pengelola.coupons.index') }}" class="btn btn-outline-secondary w-100">Kelola di Panel Pengelola</a>
            @endif
        </div>
    </div>
</article>
