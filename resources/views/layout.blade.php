<!doctype html>
<html lang="id"{!! auth()->user()?->tema === 'gelap' ? ' data-theme="gelap"' : '' !!}>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#256b3b">
<title>{{ $title ?? 'e-Bank Sampah Desa Bojongkulur' }}</title>
<link rel="stylesheet" href="{{ asset('assets/app.css') }}?v={{ file_exists(public_path('assets/app.css')) ? filemtime(public_path('assets/app.css')) : 1 }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
</head>
<body class="{{ request()->routeIs('login', 'register') ? 'login' : '' }}">
@unless(request()->routeIs('login', 'register'))
<header class="mobile-header">
    <button type="button" id="mobile-menu-open" aria-label="Buka menu" aria-controls="mobile-sidebar" aria-expanded="false">
        ☰
    </button>

    <a href="{{ route('home') }}" class="mobile-header-brand">
        <span class="mobile-brand-icon">♻</span>
        <span>
            <strong>e-Bank Sampah</strong>
            <small>Desa Bojongkulur</small>
        </span>
    </a>

    @auth
        <a href="{{ route('settings') }}" class="mobile-user" title="Pengaturan akun">
            {{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
        </a>
    @else
        <a href="{{ route('login') }}" class="mobile-user" aria-label="Masuk">↗</a>
    @endauth
</header>

<div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>
@endunless

<div class="wrap">
<aside class="side" id="mobile-sidebar">
 <div class="sh">
  <img src="{{ asset('assets/logo.png') }}" alt="Logo Desa Bojongkulur">
  <div><b>e-Bank Sampah</b><small>Desa Bojongkulur</small></div>
  <button type="button" class="mobile-menu-close" id="mobile-menu-close" aria-label="Tutup menu">✕</button>
 </div>
 <nav class="nv" aria-label="Navigasi utama">
  <div class="lbl">UTAMA</div>
  <a class="{{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}"><span class="nav-ic">⌂</span>Beranda</a>
  <a class="{{ request()->routeIs('ranking') ? 'on' : '' }}" href="{{ route('ranking') }}"><span class="nav-ic">★</span>Peringkat</a>
  @auth
   @if(auth()->user()->role==='warga')
    <div class="lbl">AKUN SAYA</div>
    <a class="{{ request()->routeIs('dashboard') ? 'on' : '' }}" href="{{ route('dashboard') }}"><span class="nav-ic">▦</span>Dasbor saya</a>
   @else
    <div class="lbl">DATA BANK SAMPAH</div>
    <a class="{{ request()->routeIs('staff.dashboard') ? 'on' : '' }}" href="{{ route('staff.dashboard') }}"><span class="nav-ic">▦</span>Dasbor</a>
    <a class="{{ request()->routeIs('nasabah') ? 'on' : '' }}" href="{{ route('nasabah') }}"><span class="nav-ic">☺</span>Nasabah</a>
    <a class="{{ request()->routeIs('unit') ? 'on' : '' }}" href="{{ route('unit') }}"><span class="nav-ic">◎</span>Unit & Lokasi</a>
    <a class="{{ request()->routeIs('setoran') ? 'on' : '' }}" href="{{ route('setoran') }}"><span class="nav-ic">＋</span>Input setoran</a>
    <a class="{{ request()->routeIs('withdrawals') ? 'on' : '' }}" href="{{ route('withdrawals') }}"><span class="nav-ic">◫</span>Penarikan @if(($nav['penarikan'] ?? 0) > 0)<span class="nbadge">{{ $nav['penarikan'] }}</span>@endif</a>
    <a class="{{ request()->routeIs('schedules') ? 'on' : '' }}" href="{{ route('schedules') }}"><span class="nav-ic">↗</span>Jadwal & jemput @if(($nav['jemput'] ?? 0) > 0)<span class="nbadge">{{ $nav['jemput'] }}</span>@endif</a>
    <a class="{{ request()->routeIs('report*') ? 'on' : '' }}" href="{{ route('report') }}"><span class="nav-ic">▤</span>Laporan</a>
    <a class="{{ request()->routeIs('audit') ? 'on' : '' }}" href="{{ route('audit') }}"><span class="nav-ic">◷</span>Aktivitas</a>
    @if(auth()->user()->role==='admin')
     <div class="lbl">PENGELOLAAN</div>
     <a class="{{ request()->routeIs('prices') ? 'on' : '' }}" href="{{ route('prices') }}"><span class="nav-ic">◇</span>Master harga</a>
     <a class="{{ request()->routeIs('announcements') ? 'on' : '' }}" href="{{ route('announcements') }}"><span class="nav-ic">▣</span>Pengumuman</a>
    @endif
   @endif
   <div class="lbl">AKUN</div>
   <a class="{{ request()->routeIs('settings') ? 'on' : '' }}" href="{{ route('settings') }}"><span class="nav-ic">⚙</span>Pengaturan</a>
  @endauth
 </nav>
 <div class="me">
  @auth
   <a class="who" href="{{ route('settings') }}">
    <span class="ava">{{ mb_strtoupper(mb_substr(auth()->user()->nama,0,1)) }}</span>
    <span><b>{{ auth()->user()->nama }}</b><small>
     @if(auth()->user()->role==='admin')Petugas Desa
     @elseif(auth()->user()->role==='rw')Admin RW {{ auth()->user()->rw }}
     @else Warga · RW {{ auth()->user()->rw }} @endif
    </small></span>
   </a>
   <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-secondary">Keluar</button></form>
  @else
   <a href="{{ route('login') }}">Masuk ke akun →</a>
   <a href="{{ route('register') }}">Buat akun baru →</a>
  @endauth
 </div>
</aside>
<div class="cont">
 <div class="crumb">
  <span><a href="{{ route('home') }}">Beranda</a><span class="sep">›</span><b>{{ $title ?? (View::hasSection('title') ? trim($__env->yieldContent('title')) : 'Bojongkulur') }}</b></span>
  <span class="crumb-r">
   <span class="date">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</span>
   @auth<form method="post" action="{{ route('theme') }}">@csrf<button type="submit" class="theme-btn">{{ auth()->user()->tema === 'gelap' ? '☀ Terang' : '☾ Gelap' }}</button></form>@endauth
  </span>
 </div>
 <main>
  @if(session('success'))<p class="ok" role="status">{{ session('success') }}</p>@endif
  @if(session('error'))<p class="err" role="alert">{{ session('error') }}</p>@endif
  @if($errors->any())<div class="err" role="alert"><b>Periksa kembali input:</b><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
 </main>
 <footer>Prototype e-Bank Sampah · Desa Bojongkulur</footer>
</div>
</div>
<script>if ('serviceWorker' in navigator) { window.addEventListener('load', () => navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(() => {})); }</script>

@unless(request()->routeIs('login', 'register'))
{{-- MOBILE BOTTOM NAVIGATION --}}
<nav class="mobile-bottom-nav" aria-label="Navigasi cepat mobile">
    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
        <span>⌂</span>
        <small>Beranda</small>
    </a>

    <a class="{{ request()->routeIs('ranking') ? 'active' : '' }}" href="{{ route('ranking') }}">
        <span>★</span>
        <small>Peringkat</small>
    </a>

    @auth
        @if(auth()->user()->role === 'warga')
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span>▦</span>
                <small>Dasbor</small>
            </a>
        @else
            <a class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}">
                <span>▦</span>
                <small>Dasbor</small>
            </a>
        @endif
    @else
        <a class="{{ request()->routeIs('login', 'register') ? 'active' : '' }}" href="{{ route('login') }}">
            <span>↗</span>
            <small>Masuk</small>
        </a>
    @endauth

    <button type="button" id="mobile-menu-toggle" aria-controls="mobile-sidebar" aria-expanded="false">
        <span>☰</span>
        <small>Menu</small>
    </button>
</nav>

<script>
(() => {
    const sidebar = document.getElementById('mobile-sidebar');
    const overlay = document.getElementById('mobile-menu-overlay');
    const openButton = document.getElementById('mobile-menu-open');
    const closeButton = document.getElementById('mobile-menu-close');
    const toggleButton = document.getElementById('mobile-menu-toggle');

    if (!sidebar || !overlay || !openButton || !toggleButton) return;

    function setMenu(open) {
        document.body.classList.toggle('mobile-menu-open', open);
        const expanded = open ? 'true' : 'false';
        openButton.setAttribute('aria-expanded', expanded);
        toggleButton.setAttribute('aria-expanded', expanded);
    }

    openButton.addEventListener('click', () => setMenu(true));

    if (closeButton) {
        closeButton.addEventListener('click', () => setMenu(false));
    }

    toggleButton.addEventListener('click', () => {
        setMenu(!document.body.classList.contains('mobile-menu-open'));
    });

    overlay.addEventListener('click', () => setMenu(false));

    sidebar.addEventListener('click', event => {
        if (event.target.closest('a')) setMenu(false);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') setMenu(false);
    });

    const desktopMedia = window.matchMedia('(min-width: 761px)');
    desktopMedia.addEventListener('change', event => {
        if (event.matches) setMenu(false);
    });
})();
</script>
@endunless

</body></html>