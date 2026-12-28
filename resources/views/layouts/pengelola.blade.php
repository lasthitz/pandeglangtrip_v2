
@extends('layouts.app')

@section('content')

@php
    $menuPengelola = [
        [
            'label' => 'Dashboard',
            'icon' => 'bi-grid-1x2',
            'route' => 'pengelola.dashboard',
            'pattern' => 'pengelola/dashboard*',
        ],
        [
            'label' => 'Kelola Tiket Destinasi',
            'icon' => 'bi-ticket-perforated',
            'route' => 'pengelola.tiket-destinasi.index',
            'pattern' => 'pengelola/tiket-destinasi*',
        ],
        [
            'label' => 'Kelola Jadwal Tiket',
            'icon' => 'bi-calendar3',
            'route' => 'pengelola.jadwal-tiket.index',
            'pattern' => 'pengelola/jadwal-tiket*',
        ],
        [
            'label' => 'Tanggapan Ulasan',
            'icon' => 'bi-chat-square-text',
            'route' => 'pengelola.tanggapan-ulasan.index',
            'pattern' => 'pengelola/tanggapan-ulasan*',
        ],
        [
            'label' => 'Kelola Deals / Kupon',
            'icon' => 'bi-ticket-detailed',
            'route' => 'pengelola.coupons.index',
            'pattern' => 'pengelola/coupons*',
        ],
        [
            'label' => 'Paket Tur',
            'icon' => 'bi-compass',
            'route' => 'pengelola.tours.index',
            'pattern' => 'pengelola/tours*',
        ],
        [
            'label' => 'Pesanan & Transaksi',
            'icon' => 'bi-receipt',
            'route' => 'pengelola.transactions.index',
            'pattern' => 'pengelola/transactions*',
        ],
    ];
@endphp

<style>
    /* ========================================
       PANDEGLANGTRIP - EMERALD & GOLD
       Layout khusus ruang pengelola
       ======================================== */

    .pt-manager {
        --pt-emerald: #103F32;
        --pt-emerald-light: #176B53;
        --pt-gold: #C5A467;
        --pt-gold-light: #E5D1A5;
        --pt-muted: var(--bs-secondary-color, #78877F);
        --pt-border: var(--bs-border-color, #E4E9E4);

        display: flex;
        align-items: flex-start;
        gap: 28px;
        min-height: 680px;
        padding: 12px 0 32px;
    }

    /* Sidebar utama */

    .pt-manager .pt-sidebar {
        position: sticky;
        top: 24px;
        flex: 0 0 248px;
        width: 248px;
        min-height: 640px;
        border-radius: 20px;
        padding: 20px 14px;
        background: linear-gradient(
            165deg,
            #164C3B 0%,
            #103F32 40%,
            #0B3026 100%
        );
        box-shadow: 0 12px 30px rgba(13, 48, 36, .12);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: width .28s ease,
                    flex-basis .28s ease,
                    padding .28s ease;
        z-index: 20;
    }

    /* Identitas sidebar */

    .pt-manager .pt-sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 4px 5px 20px;
        border-bottom: 1px solid rgba(197, 164, 103, .22);
        margin-bottom: 24px;
    }

    .pt-manager .pt-brand-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(197, 164, 103, .12);
        border: 1px solid rgba(197, 164, 103, .30);
        color: var(--pt-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .pt-manager .pt-brand-name {
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pt-manager .pt-brand-caption {
        color: var(--pt-gold-light);
        font-size: 9px;
        letter-spacing: 1.4px;
        margin-top: 4px;
        white-space: nowrap;
    }

    /* Label navigasi */

    .pt-manager .pt-nav-heading {
        color: #A5BFB1;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: 1.6px;
        padding: 0 12px;
        margin-bottom: 16px;
        white-space: nowrap;
    }

    .pt-manager .pt-navigation {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    /* Menu sidebar */

    .pt-manager .pt-nav-link {
        position: relative;
        min-height: 49px;
        padding: 13px 12px;
        border-radius: 10px;
        color: #CFDFD6;
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
        transition: background .2s ease,
                    color .2s ease;
    }

    .pt-manager .pt-nav-link:hover {
        background: rgba(255,255,255,.07);
        color: #FFFFFF;
    }

    .pt-manager .pt-nav-icon {
        width: 22px;
        flex-shrink: 0;
        text-align: center;
        font-size: 17px;
    }

    .pt-manager .pt-nav-link.active {
        background: linear-gradient(
            90deg,
            rgba(197,164,103,.19),
            rgba(197,164,103,.06)
        );
        color: var(--pt-gold-light);
        font-weight: 600;
    }

    .pt-manager .pt-nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 11px;
        bottom: 11px;
        width: 3px;
        border-radius: 4px;
        background: var(--pt-gold);
    }

    .pt-manager .pt-nav-link.active .pt-nav-icon {
        color: var(--pt-gold);
    }

    /* Menu yang belum tersedia */

    .pt-manager .pt-nav-disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .pt-manager .pt-menu-lock {
        font-size: 10px;
        margin-left: auto;
    }

    /* Catatan bagian bawah sidebar */

    .pt-manager .pt-sidebar-note {
        position: relative;
        overflow: hidden;
        margin-top: auto;
        padding: 18px 14px;
        border: 1px solid rgba(197,164,103,.20);
        border-radius: 14px;
        background: rgba(255,255,255,.035);
    }

    .pt-manager .pt-sidebar-note::after {
        content: '';
        position: absolute;
        width: 120px;
        height: 120px;
        border: 1px solid rgba(197,164,103,.15);
        border-radius: 50%;
        right: -55px;
        bottom: -55px;
        pointer-events: none;
    }

    .pt-manager .pt-note-icon {
        color: var(--pt-gold);
        font-size: 25px;
    }

    .pt-manager .pt-note-title {
        color: var(--pt-gold-light);
        font-size: 12px;
        font-weight: 600;
        margin: 12px 0 4px;
    }

    .pt-manager .pt-note-description {
        color: #A5BFB1;
        font-size: 11px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .pt-manager .pt-sidebar-footer {
        color: #91AC9D;
        text-align: center;
        font-size: 9px;
        letter-spacing: 1px;
        margin-top: 20px;
        white-space: nowrap;
    }

    /* Area konten */

    .pt-manager .pt-main {
        flex: 1;
        min-width: 0;
    }

    .pt-manager .pt-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 28px;
        padding: 5px 0 20px;
        border-bottom: 1px solid var(--pt-border);
    }

    .pt-manager .pt-page-context {
        font-size: 9px;
        letter-spacing: 1.8px;
        font-weight: 700;
        color: var(--pt-emerald-light);
        margin-bottom: 8px;
    }

    .pt-manager .pt-page-title {
        font-size: clamp(21px, 2.5vw, 29px);
        font-weight: 700;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .pt-manager .pt-date {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--pt-muted);
        font-size: 11px;
        white-space: nowrap;
    }

    .pt-manager .pt-date i {
        color: #A88746;
        font-size: 16px;
    }

    /* Tombol buka-tutup sidebar */

    .pt-manager .pt-toggle {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--pt-border);
        border-radius: 11px;
        background: var(--bs-body-bg, #FFFFFF);
        color: var(--pt-emerald-light);
        font-size: 20px;
        cursor: pointer;
        transition: background .2s ease,
                    color .2s ease;
    }

    .pt-manager .pt-toggle:hover {
        background: var(--pt-emerald);
        color: var(--pt-gold-light);
        border-color: var(--pt-emerald);
    }

    .pt-manager .pt-toggle:focus-visible,
    .pt-manager .pt-nav-link:focus-visible,
    .pt-manager .pt-mobile-close:focus-visible {
        outline: 2px solid var(--pt-gold);
        outline-offset: 3px;
    }

    /* Sidebar diperkecil pada desktop */

    .pt-manager.is-collapsed .pt-sidebar {
        flex-basis: 76px;
        width: 76px;
        padding: 20px 10px;
    }

    .pt-manager.is-collapsed .pt-brand-text,
    .pt-manager.is-collapsed .pt-nav-heading,
    .pt-manager.is-collapsed .pt-menu-text,
    .pt-manager.is-collapsed .pt-menu-lock,
    .pt-manager.is-collapsed .pt-note-title,
    .pt-manager.is-collapsed .pt-note-description,
    .pt-manager.is-collapsed .pt-sidebar-footer {
        display: none;
    }

    .pt-manager.is-collapsed .pt-sidebar-brand {
        justify-content: center;
        padding: 4px 0 20px;
    }

    .pt-manager.is-collapsed .pt-nav-link {
        justify-content: center;
        padding: 14px 0;
    }

    .pt-manager.is-collapsed .pt-sidebar-note {
        text-align: center;
        padding: 14px 0;
    }

    /* Komponen sidebar mobile */

    .pt-manager .pt-overlay,
    .pt-manager .pt-mobile-close {
        display: none;
    }

    @media (max-width: 991px) {

        .pt-manager {
            display: block;
            padding: 8px 0 24px;
            min-height: 0;
        }

        .pt-manager .pt-sidebar,
        .pt-manager.is-collapsed .pt-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 268px;
            max-width: 85vw;
            min-height: 100dvh;
            border-radius: 0 20px 20px 0;
            padding: 22px 16px;
            transform: translateX(-110%);
            visibility: hidden;
            overflow-y: auto;
            transition: transform .28s ease,
                        visibility .28s ease;
            z-index: 1051;
        }

        .pt-manager.is-mobile-open .pt-sidebar {
            transform: translateX(0);
            visibility: visible;
        }

        .pt-manager .pt-overlay {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(5,25,18,.48);
            opacity: 0;
            visibility: hidden;
            transition: opacity .28s ease,
                        visibility .28s ease;
            z-index: 1050;
        }

        .pt-manager.is-mobile-open .pt-overlay {
            opacity: 1;
            visibility: visible;
        }

        .pt-manager .pt-mobile-close {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            border: 0;
            border-radius: 8px;
            width: 28px;
            height: 28px;
            background: transparent;
            color: var(--pt-gold-light);
            flex-shrink: 0;
        }

        .pt-manager .pt-topbar {
            margin-bottom: 20px;
            gap: 12px;
        }

        .pt-manager .pt-date {
            margin-left: auto;
        }
    }

    @media (max-width: 575px) {

        .pt-manager .pt-topbar {
            align-items: flex-start;
        }

        .pt-manager .pt-page-context {
            font-size: 8px;
            letter-spacing: 1px;
        }

        .pt-manager .pt-date {
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .pt-manager *,
        .pt-manager *::before,
        .pt-manager *::after {
            transition: none !important;
        }
    }

</style>

<div class="pt-manager" id="ptManager">

    {{-- Overlay untuk perangkat mobile --}}
    <div class="pt-overlay"
         id="ptOverlay"
         aria-hidden="true">
    </div>

    {{-- Sidebar khusus pengelola --}}
    <aside class="pt-sidebar"
           id="ptSidebar"
           aria-label="Navigasi pengelola">

        {{-- Identitas ruang pengelola --}}
        <div class="pt-sidebar-brand">

            <div class="pt-brand-icon">
                <i class="bi bi-compass"></i>
            </div>

            <div class="pt-brand-text">

                <div class="pt-brand-name">
                    PandeglangTrip<span style="color: #C5A467;">.</span>
                </div>

                <div class="pt-brand-caption">
                    PARTNER SPACE
                </div>

            </div>

            <button type="button"
                    class="pt-mobile-close"
                    id="ptMobileClose"
                    aria-label="Tutup sidebar">

                <i class="bi bi-x-lg"></i>

            </button>

        </div>

        <div class="pt-nav-heading">
            RUANG PENGELOLA
        </div>

        {{-- Navigasi utama --}}
        <nav class="pt-navigation">

            @foreach($menuPengelola as $menu)

                @php
                    $tersedia = \Illuminate\Support\Facades\Route::has(
                        $menu['route']
                    );

                    $aktif = request()->is($menu['pattern']);
                @endphp

                @if($tersedia)

                    <a href="{{ route($menu['route']) }}"
                       class="pt-nav-link {{ $aktif ? 'active' : '' }}"
                       title="{{ $menu['label'] }}"
                       aria-label="{{ $menu['label'] }}"
                       @if($aktif) aria-current="page" @endif>

                        <i class="bi {{ $menu['icon'] }} pt-nav-icon"></i>

                        <span class="pt-menu-text">
                            {{ $menu['label'] }}
                        </span>

                    </a>

                @else

                    <span class="pt-nav-link pt-nav-disabled"
                          aria-disabled="true"
                          title="{{ $menu['label'] }} — Dalam pengembangan">

                        <i class="bi {{ $menu['icon'] }} pt-nav-icon"></i>

                        <span class="pt-menu-text">
                            {{ $menu['label'] }}
                        </span>

                        <i class="bi bi-lock pt-menu-lock"></i>

                    </span>

                @endif

            @endforeach

        </nav>

        {{-- Identitas visual premium --}}
        <div class="pt-sidebar-note">

            <i class="bi bi-flower1 pt-note-icon"></i>

            <div class="pt-note-title">
                Perjalanan lokal.
            </div>

            <p class="pt-note-description">
                Dampak yang lebih besar.
                Tumbuh bersama pariwisata Pandeglang.
            </p>

        </div>

        <div class="pt-sidebar-footer">
            PANDEGLANGTRIP &copy; {{ now()->year }}
        </div>

    </aside>

    {{-- Konten halaman --}}
    <main class="pt-main">

        <header class="pt-topbar">

            <div class="d-flex align-items-center gap-3">

                <button type="button"
                        id="ptSidebarToggle"
                        class="pt-toggle"
                        aria-label="Buka atau perkecil sidebar"
                        aria-controls="ptSidebar"
                        aria-expanded="true"
                        title="Buka atau perkecil sidebar">

                    <i class="bi bi-layout-sidebar"
                       id="ptToggleIcon">
                    </i>

                </button>

                <div>

                    <div class="pt-page-context">
                        PANDEGLANGTRIP / PENGELOLA
                    </div>

                    <h1 class="pt-page-title">
                        @yield('page-title', 'Dashboard')
                    </h1>

                </div>

            </div>

            <div class="pt-date">

                <i class="bi bi-calendar3"></i>

                {{ now()->translatedFormat('d F Y') }}

            </div>

        </header>

        {{-- Konten Dashboard, UC-03, UC-04 dan UC-05 --}}
        @yield('manager-content')

    </main>

</div>

<script>
    (function () {

        const manager =
            document.getElementById('ptManager');

        const sidebar =
            document.getElementById('ptSidebar');

        const toggle =
            document.getElementById('ptSidebarToggle');

        const toggleIcon =
            document.getElementById('ptToggleIcon');

        const overlay =
            document.getElementById('ptOverlay');

        const mobileClose =
            document.getElementById('ptMobileClose');

        const mobile =
            window.matchMedia('(max-width: 991px)');

        const storageKey =
            'pandeglangtrip_sidebar_collapsed';

        let collapsed = false;

        // Membaca preferensi sidebar desktop
        try {
            collapsed =
                localStorage.getItem(storageKey) === 'true';
        } catch (error) {
            collapsed = false;
        }

        // Memperbarui kondisi sidebar
        function updateSidebar() {

            manager.classList.toggle(
                'is-collapsed',
                !mobile.matches && collapsed
            );

            const expanded = mobile.matches
                ? manager.classList.contains('is-mobile-open')
                : !collapsed;

            toggle.setAttribute(
                'aria-expanded',
                String(expanded)
            );

            toggleIcon.className = expanded
                ? 'bi bi-layout-sidebar'
                : 'bi bi-list';

            sidebar.inert = mobile.matches && !expanded;
        }

        // Menutup sidebar mobile
        function closeMobileSidebar(restoreFocus = true) {

            manager.classList.remove('is-mobile-open');

            if (restoreFocus && mobile.matches) {
                toggle.focus();
            }

            updateSidebar();
        }

        // Membuka atau memperkecil sidebar
        toggle.addEventListener('click', function () {

            if (mobile.matches) {

                const opened = manager.classList.toggle(
                    'is-mobile-open'
                );

                updateSidebar();

                if (opened) {
                    mobileClose.focus();
                } else {
                    toggle.focus();
                }

            } else {

                collapsed = !collapsed;

                try {
                    localStorage.setItem(
                        storageKey,
                        String(collapsed)
                    );
                } catch (error) {
                    // Sidebar tetap berfungsi tanpa penyimpanan.
                }

                updateSidebar();
            }

        });

        overlay.addEventListener('click', function () {
            closeMobileSidebar();
        });

        mobileClose.addEventListener('click', function () {
            closeMobileSidebar();
        });

        // Menutup sidebar dengan tombol Escape
        document.addEventListener('keydown', function (event) {

            if (
                event.key === 'Escape'
                && manager.classList.contains('is-mobile-open')
            ) {
                closeMobileSidebar();
            }

        });

        // Menutup sidebar mobile ketika menu dipilih
        document.querySelectorAll(
            '.pt-manager a.pt-nav-link'
        ).forEach(function (link) {

            link.addEventListener('click', function () {

                if (mobile.matches) {
                    closeMobileSidebar(false);
                }

            });

        });

        // Menyesuaikan kondisi saat ukuran layar berubah
        mobile.addEventListener('change', function () {

            manager.classList.remove('is-mobile-open');

            updateSidebar();

        });

        updateSidebar();

    })();
</script>

@endsection
