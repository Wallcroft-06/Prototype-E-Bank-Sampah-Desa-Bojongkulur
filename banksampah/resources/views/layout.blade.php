<!doctype html>
<html lang="id"{!! auth()->user()?->tema === 'gelap' ? ' data-theme="gelap"' : '' !!}>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#256b3b">
<title>{{ $title ?? 'e-Bank Sampah Desa Bojongkulur' }}</title>
<link rel="stylesheet" href="{{ asset('assets/app.css') }}">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
</head>
<body class="{{ request()->routeIs('login') ? 'login' : '' }}">
<div class="wrap">
<aside class="side">
 <div class="sh">
  <img src="{{ asset('assets/logo.png') }}" alt="Logo Desa Bojongkulur">
  <div><b>e-Bank Sampah</b><small>Desa Bojongkulur</small></div>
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
</body></html>
