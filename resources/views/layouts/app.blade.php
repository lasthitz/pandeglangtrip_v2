<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="description" content="Temukan destinasi dan paket wisata Pandeglang. Pesan jadwal perjalanan bersama pengelola lokal."><title>@yield('title','PandeglangTrip · Perjalanan yang berkesan')</title>@vite(['resources/css/app.css','resources/js/app.js'])
<script>
(function () {
    function initKeyEventPolyfill(type, bubbles, cancelable, view, ctrlKey, altKey, shiftKey, metaKey, keyCode, charCode) {
        this.initEvent(type, !!bubbles, !!cancelable);
        Object.defineProperties(this, {
            keyCode: { value: keyCode || 0, configurable: true },
            which: { value: keyCode || charCode || 0, configurable: true },
            charCode: { value: charCode || 0, configurable: true },
            ctrlKey: { value: !!ctrlKey, configurable: true },
            altKey: { value: !!altKey, configurable: true },
            shiftKey: { value: !!shiftKey, configurable: true },
            metaKey: { value: !!metaKey, configurable: true }
        });
    }
    if (typeof KeyboardEvent !== 'undefined' && !KeyboardEvent.prototype.initKeyEvent) {
        KeyboardEvent.prototype.initKeyEvent = initKeyEventPolyfill;
    }
    if (typeof UIEvent !== 'undefined' && !UIEvent.prototype.initKeyEvent) {
        UIEvent.prototype.initKeyEvent = initKeyEventPolyfill;
    }
    if (typeof Event !== 'undefined' && !Event.prototype.initKeyEvent) {
        Event.prototype.initKeyEvent = initKeyEventPolyfill;
    }
    if (typeof Document !== 'undefined' && Document.prototype.createEvent) {
        var origCreateEvent = Document.prototype.createEvent;
        Document.prototype.createEvent = function (eventType) {
            try {
                return origCreateEvent.call(this, eventType);
            } catch (e) {
                if (eventType === 'KeyEvents' || eventType === 'KeyboardEvent') {
                    try {
                        return origCreateEvent.call(this, 'KeyboardEvent');
                    } catch (_) {
                        return origCreateEvent.call(this, 'Event');
                    }
                }
                throw e;
            }
        };
    }
})();
</script>
</head>
<body><nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom py-3"><div class="container"><a id="nav-home" class="navbar-brand brand" href="{{ route('home') }}"><i class="bi bi-compass-fill me-2"></i>PandeglangTrip<span class="text-warning">.</span></a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainNav"><div class="navbar-nav mx-auto gap-lg-4"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Beranda</a><a id="nav-destinations" class="nav-link @if(request()->routeIs('destinations.*')) active @endif" href="{{ route('destinations.index') }}">Destinasi</a><a id="nav-tours" class="nav-link @if(request()->routeIs('tours.*')) active @endif" href="{{ route('tours.index') }}">Paket wisata</a><a id="nav-deals" class="nav-link @if(request()->routeIs('deals.*')) active @endif" href="{{ route('deals.index') }}"><i class="bi bi-percent me-1"></i>Deals</a>@auth @if(auth()->user()->role==='wisatawan')<a id="nav-bookings" class="nav-link @if(request()->routeIs('bookings.*')) active @endif" href="{{ route('bookings.index') }}"><i class="bi bi-receipt me-1"></i>Pesanan Saya</a>@endif @endauth</div><div class="d-flex flex-wrap align-items-center gap-2 gap-lg-3 mt-3 mt-lg-0"><button id="nav-get-app" type="button" class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#getAppModal"><i class="bi bi-phone"></i><span>Unduh App</span></button>@auth<a id="nav-dashboard" class="btn btn-light" href="{{ auth()->user()->role==='pengelola' ? route('pengelola.dashboard') : route('dashboard') }}"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button id="btn-logout" type="submit" class="btn btn-outline-secondary btn-sm">Keluar</button></form>@else<a id="nav-login" class="nav-link" href="{{ route('login') }}">Masuk</a><a id="nav-register" class="btn btn-primary" href="{{ route('register') }}">Daftar <i class="bi bi-arrow-up-right ms-2"></i></a>@endauth</div></div></div></nav>
<main class="container py-4 py-lg-5">@if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Periksa kembali isian Anda.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @yield('content')</main>
<footer class="footer mt-5 py-5"><div class="container"><div class="row g-4"><div class="col-md-6"><a class="brand text-white h4 text-decoration-none" href="/">PandeglangTrip.</a><p class="mt-3 text-white-50">Dekat dengan alam. Dekat dengan cerita lokal.<br>Temukan perjalanan Anda berikutnya di Pandeglang.</p></div><div class="col-md-3"><h2 class="h6">Jelajahi</h2><a href="{{ route('destinations.index') }}">Destinasi</a><a href="{{ route('tours.index') }}">Paket wisata</a><a href="{{ route('deals.index') }}">Deals &amp; Promo</a><a href="{{ url('/mobile/') }}">Unduh Aplikasi Mobile</a></div><div class="col-md-3"><h2 class="h6">Bersama kami</h2><a href="{{ route('register.pengelola') }}">Menjadi pengelola</a><a href="{{ route('photo-credits') }}">Kredit foto</a><small class="text-white-50">Demo lokal · Pembayaran simulasi</small></div></div><div class="border-top border-light border-opacity-10 mt-4 pt-4 small text-white-50">© {{ date('Y') }} PandeglangTrip · Banten, Indonesia</div></div></footer>
<div class="modal fade" id="getAppModal" tabindex="-1" aria-labelledby="getAppModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #173b35, #147d64);">
                <div>
                    <span class="small text-warning fw-semibold text-uppercase" style="letter-spacing: .12em;">PandeglangTrip Mobile</span>
                    <h2 class="modal-title h5 fw-bold mb-0" id="getAppModalLabel">Unduh Aplikasi Mobile PandeglangTrip</h2>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small text-secondary mb-3">Akses pengalaman khusus wisatawan langsung dari ponsel: rekomendasi destinasi CBF, klaim kupon Deals, pemesanan tiket &amp; paket tur, hingga unduh E-Ticket PDF.</p>
                <div class="d-grid gap-2 mb-3">
                    <a id="btn-open-mobile-app" href="{{ url('/mobile/') }}" target="_blank" rel="noopener" class="btn btn-primary py-3">
                        <i class="bi bi-phone me-2"></i>Buka Aplikasi Mobile Sekarang
                    </a>
                    <button type="button" class="btn btn-outline-secondary btn-sm py-2" data-copy-url="{{ url('/mobile/') }}">
                        <i class="bi bi-clipboard me-1"></i>Salin Tautan Aplikasi Mobile
                    </button>
                </div>
                <div class="bg-light rounded-3 p-3 small">
                    <div class="fw-semibold mb-2"><i class="bi bi-download me-1 text-success"></i>Cara Pasang ke Layar Utama HP</div>
                    <ul class="mb-0 ps-3 text-secondary">
                        <li class="mb-1"><strong>iOS (Safari):</strong> Buka tautan mobile &rarr; ketuk tombol <strong>Bagikan (Share)</strong> &rarr; pilih <strong>Tambah ke Layar Utama</strong>.</li>
                        <li><strong>Android (Chrome):</strong> Buka tautan mobile &rarr; ketuk menu <strong>&#8942;</strong> &rarr; pilih <strong>Tambahkan ke Layar Utama / Instal Aplikasi</strong>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('click', function (event) {
    var btn = event.target.closest('[data-copy-url]');
    if (!btn || !navigator.clipboard) return;
    navigator.clipboard.writeText(btn.getAttribute('data-copy-url')).then(function () {
        var original = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tautan disalin!';
        setTimeout(function () { btn.innerHTML = original; }, 2000);
    });
});
</script>
</body></html>