@extends('layout')
@section('content')
<div class="lg">
 <section class="lg-hero">
  <div class="lg-bg"></div>
  <div class="lg-in">
   <span class="lg-eyebrow">PEMERINTAH DESA BOJONGKULUR</span>
   <h2>Daftar Nasabah Bank Sampah</h2>
   <p>Buat akun warga untuk mencatat setoran sampah, memantau saldo, dan mengajukan penarikan atau jemput sampah.</p>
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
   <h1>Buat akun baru</h1>
   <p class="muted">Isi data warga Desa Bojongkulur untuk mulai menabung sampah.</p>
   <form method="post" action="{{ route('register') }}">
    @csrf
    <label for="nama">Nama lengkap</label>
    <input id="nama" name="nama" value="{{ old('nama') }}" maxlength="60" placeholder="Contoh: Budi Santoso" required autofocus>

    <label for="username">Username</label>
    <input id="username" name="username" value="{{ old('username') }}" maxlength="30" placeholder="huruf kecil/angka, tanpa spasi" autocomplete="username" required>

    <div class="lg-row">
     <div>
      <label for="rt">RT</label>
      <input id="rt" name="rt" value="{{ old('rt') }}" maxlength="3" inputmode="numeric" placeholder="001" required>
     </div>
     <div>
      <label for="rw">RW</label>
      <input id="rw" name="rw" value="{{ old('rw') }}" maxlength="3" inputmode="numeric" placeholder="005" required>
     </div>
    </div>

    <label for="no_wa">No. WhatsApp (opsional)</label>
    <input id="no_wa" name="no_wa" value="{{ old('no_wa') }}" maxlength="20" inputmode="tel" placeholder="08xxxxxxxxxx">

    <label for="password">Password</label>
    <div class="pw">
     <input id="password" type="password" name="password" autocomplete="new-password" minlength="6" placeholder="Minimal 6 karakter" required>
     <button type="button" class="eye" aria-label="Tampilkan password" onclick="const i=document.getElementById('password');i.type=i.type==='password'?'text':'password'">👁</button>
    </div>

    <label for="password_confirmation">Konfirmasi password</label>
    <div class="pw">
     <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="6" placeholder="Ulangi password" required>
     <button type="button" class="eye" aria-label="Tampilkan konfirmasi password" onclick="const i=document.getElementById('password_confirmation');i.type=i.type==='password'?'text':'password'">👁</button>
    </div>

    <button type="submit">Buat Akun</button>
   </form>
   <p class="muted note lg-switch">Sudah punya akun? <a href="{{ route('login') }}"><b>Masuk di sini</b></a></p>
  </div>
 </section>
</div>
@endsection
