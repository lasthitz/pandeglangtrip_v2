<article class="card travel-card h-100 overflow-hidden">
    <a href="{{ route($kind.'.show',$product) }}" class="position-relative d-block">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="card-img-top" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/placeholders/'.($kind==='tours' ? 'tour' : 'destination').'.svg') }}'">
        <span class="image-tag"><i class="bi {{ $kind==='tours' ? 'bi-compass' : 'bi-ticket-perforated' }} me-1"></i>{{ $kind==='tours' ? 'Paket wisata' : 'Tiket destinasi' }}</span>
    </a>
    <div class="card-body p-4">
        <div class="d-flex justify-content-between small text-secondary mb-2">
            <span><i class="bi {{ $kind==='tours' ? 'bi-clock' : 'bi-geo-alt' }} me-1"></i>{{ $product->location ?? $product->duration }}</span>
            <span class="text-warning"><i class="bi bi-star-fill"></i> {{ $product->reviews_avg_rating ? number_format($product->reviews_avg_rating,1) : 'Baru' }}</span>
        </div>
        <h3 class="h5"><a href="{{ route($kind.'.show',$product) }}" class="stretched-link text-decoration-none text-dark">{{ $product->name }}</a></h3>
        <p class="small text-secondary">{{ \Illuminate\Support\Str::limit($product->description,95) }}</p>
        @if($kind==='destinations' && !is_null($product->recommendation_score))
            <div class="small mb-3"><span class="badge bg-light text-dark border">{{ $product->recommendation_score }}% cocok</span><div class="text-secondary mt-1">{{ $product->recommendation_reason }}</div></div>
        @elseif($kind==='destinations' && $product->category)
            <div class="small mb-3"><span class="badge bg-light text-dark border">{{ $product->category }}</span></div>
        @endif
        <div class="d-flex justify-content-between align-items-end pt-3 border-top"><div><small class="text-secondary">Mulai dari / orang</small><div class="fw-bold text-success">Rp {{ number_format($product->price,0,',','.') }}</div></div><small class="{{ $product->available_quota ? 'text-success' : 'text-secondary' }}">{{ $product->available_quota ? $product->available_quota.' kuota tersedia' : 'Belum ada jadwal' }}</small></div>
    </div>
</article>
