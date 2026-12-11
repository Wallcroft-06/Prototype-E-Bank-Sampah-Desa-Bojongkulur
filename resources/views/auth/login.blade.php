@extends('layout')
@section('content')
<div class="lg">
 <section class="lg-hero">
  <div class="lg-bg"></div>
  <div class="lg-in">
   <span class="lg-eyebrow">PEMERINTAH DESA BOJONGKULUR</span>
   <h2>Bank Sampah Digital Bojongkulur</h2>
   <p>Kelola setoran, saldo, dan aktivitas bank sampah bersama warga Desa Bojongkulur.</p>
  </div>
  <div class="lg-cards lg-in">
   <div><small>SETOR</small><b>Sampah</b></div>
   <div><small>PANTAU</small><b>Saldo</b></div>
   <div><small>TARIK</small><b>Tabungan</b></div>
  </div>
 </section>
 <section class="lg-form">
  <div class="lg-top">
   <img src="{{ asset('assets/logo.png') }}" alt="Logo Desa Bojongkulur">
   <div><b>e-Bank Sampah</b><small>Desa Bojongkulur</small></div>
   <a class="btn btn-secondary" href="{{ route('home') }}">← Beranda</a>
  </div>
  <div class="card">
   <h1>Masuk ke akun Anda</h1>
   <p class="muted">Gunakan username yang diberikan petugas.</p>
   <form method="post" action="{{ route('login') }}">
    @csrf
    <label for="username">Username</label>
    <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
    <label for="password">Password</label>
    <div class="pw">
     <input id="password" type="password" name="password" autocomplete="current-password" required>
     <button type="button" class="eye" aria-label="Tampilkan password" onclick="const i=document.getElementById('password');i.type=i.type==='password'?'text':'password'">👁</button>
    </div>
    <button type="submit">Masuk</button>
   </form>
   <p class="muted note">Belum punya akun? <a href="{{ route('register') }}"><b>Buat akun baru</b></a></p>
   <p class="muted note">Jangan bagikan kata sandi kepada orang lain.</p>
  </div>
 </section>
</div>
@endsection