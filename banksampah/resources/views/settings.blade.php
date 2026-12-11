@extends('layout')
@section('content')
<h1>Pengaturan akun</h1>
@if(session('force_password_change') || !$u->password_changed_at)<div class="err"><b>Wajib:</b> Ganti password demo sebelum melanjutkan menggunakan aplikasi.</div>@endif<div class="card"><form method="post" action="/pengaturan/profil">@csrf<label>Nama</label><input name="nama" value="{{ $u->nama }}" maxlength="60" required><label>WhatsApp</label><input name="no_wa" value="{{ $u->no_wa }}"><label>Warna avatar</label><input name="warna" value="{{ $u->warna }}" type="color"><label>Tema</label><select name="tema"><option value="terang" @selected($u->tema==='terang')>Terang</option><option value="gelap" @selected($u->tema==='gelap')>Gelap</option></select><button>Simpan profil</button></form></div>
<div class="card"><h2>Ganti password</h2><form method="post" action="/pengaturan/password">@csrf<label>Password lama</label><input type="password" name="lama" required><label>Password baru</label><input type="password" name="baru" required minlength="8"><label>Ulangi password baru</label><input type="password" name="baru_confirmation" required minlength="8"><button>Ganti password</button></form></div>
@endsection
