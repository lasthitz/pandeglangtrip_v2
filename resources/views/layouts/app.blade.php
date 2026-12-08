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
<body><nav class="navbar navbar-expand-lg bg-white sticky-top border-bottom py-3"><div class="container"><a id="nav-home" class="navbar-brand brand" href="{{ route('home') }}"><i class="bi bi-compass-fill me-2"></i>PandeglangTrip<span class="text-warning">.</span></a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainNav"><div class="navbar-nav mx-auto gap-lg-4"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Beranda</a><a id="nav-destinations" class="nav-link @if(request()->routeIs('destinations.*')) active @endif" href="{{ route('destinations.index') }}">Destinasi</a><a id="nav-tours" class="nav-link @if(request()->routeIs('tours.*')) active @endif" href="{{ route('tours.index') }}">Paket wisata</a>@auth @if(auth()->user()->role==='wisatawan')<a id="nav-bookings" class="nav-link @if(request()->routeIs('bookings.*')) active @endif" href="{{ route('bookings.index') }}"><i class="bi bi-receipt me-1"></i>Pesanan Saya</a>@endif @endauth</div><div class="d-flex align-items-center gap-3">@auth<a id="nav-dashboard" class="btn btn-light" href="{{ auth()->user()->role==='pengelola' ? route('pengelola.dashboard') : route('dashboard') }}"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button id="btn-logout" type="submit" class="btn btn-outline-secondary btn-sm">Keluar</button></form>@else<a id="nav-login" class="nav-link" href="{{ route('login') }}">Masuk</a><a id="nav-register" class="btn btn-primary" href="{{ route('register') }}">Daftar <i class="bi bi-arrow-up-right ms-2"></i></a>@endauth</div></div></div></nav>
<main class="container py-4 py-lg-5">@if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif @if($errors->any())<div class="alert alert-danger" role="alert"><strong>Periksa kembali isian Anda.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @yield('content')</main>
<footer class="footer mt-5 py-5"><div class="container"><div class="row g-4"><div class="col-md-6"><a class="brand text-white h4 text-decoration-none" href="/">PandeglangTrip.</a><p class="mt-3 text-white-50">Dekat dengan alam. Dekat dengan cerita lokal.<br>Temukan perjalanan Anda berikutnya di Pandeglang.</p></div><div class="col-md-3"><h2 class="h6">Jelajahi</h2><a href="{{ route('destinations.index') }}">Destinasi</a><a href="{{ route('tours.index') }}">Paket wisata</a></div><div class="col-md-3"><h2 class="h6">Bersama kami</h2><a href="{{ route('register.pengelola') }}">Menjadi pengelola</a><a href="{{ route('photo-credits') }}">Kredit foto</a><small class="text-white-50">Demo lokal · Pembayaran simulasi</small></div></div><div class="border-top border-light border-opacity-10 mt-4 pt-4 small text-white-50">© {{ date('Y') }} PandeglangTrip · Banten, Indonesia</div></div></footer></body></html>