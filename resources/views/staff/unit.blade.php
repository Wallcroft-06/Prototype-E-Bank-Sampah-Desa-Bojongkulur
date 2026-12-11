@extends('layout')
@section('title','Unit dan Lokasi')
@section('content')
@php $admin = auth()->user()->role === 'admin'; @endphp
<h1>Unit &amp; Lokasi</h1>
<p class="muted">{{ $units->count() }} titik bank sampah{{ $admin ? '' : ' di cakupan Anda' }}</p>

@if($admin)
<details class="card nsb-add" @if($errors->any()) open @endif>
 <summary><b>+ Tambah Unit</b></summary>
 <form method="post" action="{{ url('/unit') }}">
  @csrf
  <label>Nama unit</label><input name="nama_unit" value="{{ old('nama_unit') }}" maxlength="150" required>
  <div class="grid">
   <div><label>Jenis</label><select name="jenis_unit"><option>Unit</option><option>Induk</option></select></div>
   <div><label>Cakupan RW</label><input name="cakupan_rw" value="{{ old('cakupan_rw') }}" placeholder="005 atau Semua RW" maxlength="30" required></div>
   <div><label>Jam layanan</label><input name="jam_layanan" value="{{ old('jam_layanan') }}" placeholder="Sab 08.00–11.00" maxlength="100"></div>
  </div>
  <label>Alamat</label><input name="alamat" value="{{ old('alamat') }}" maxlength="255">
  <button type="submit">Simpan unit</button>
 </form>
</details>
@endif

<div class="card table-wrap">
 <table>
  <thead><tr><th>Unit</th><th>Cakupan</th><th>Alamat</th><th>Jam layanan</th>@if($admin)<th>Aksi</th>@endif</tr></thead>
  <tbody>
  @forelse($units as $u)
   <tr>
    <td><b>{{ $u->nama_unit }}</b><br><span class="b {{ $u->jenis_unit === 'Induk' ? 'g' : '' }}">{{ $u->jenis_unit }}</span></td>
    <td>{{ $u->cakupan_rw === 'Semua RW' ? 'Semua RW' : 'RW '.$u->cakupan_rw }}</td>
    <td>
     {{ $u->alamat ?: '-' }}
     @if($u->alamat)<br><a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($u->alamat.', Bojongkulur, Gunung Putri, Bogor') }}" target="_blank" rel="noopener">📍 Lihat di peta</a>@endif
    </td>
    <td>{{ $u->jam_layanan ?: '-' }}</td>
    @if($admin)
    <td class="nsb-act">
     <details>
      <summary class="btn btn-secondary">Ubah</summary>
      <form method="post" action="{{ url('/unit/'.$u->id) }}">
       @csrf
       <label>Nama</label><input name="nama_unit" value="{{ $u->nama_unit }}" maxlength="150" required>
       <label>Jenis</label><select name="jenis_unit"><option @selected($u->jenis_unit==='Unit')>Unit</option><option @selected($u->jenis_unit==='Induk')>Induk</option></select>
       <label>Cakupan</label><input name="cakupan_rw" value="{{ $u->cakupan_rw }}" maxlength="30" required>
       <label>Alamat</label><input name="alamat" value="{{ $u->alamat }}" maxlength="255">
       <label>Jam</label><input name="jam_layanan" value="{{ $u->jam_layanan }}" maxlength="100">
       <button type="submit">Simpan</button>
      </form>
     </details>
     <form method="post" action="{{ url('/unit/'.$u->id.'/hapus') }}" onsubmit="return confirm('Hapus unit {{ e($u->nama_unit) }}?')">
      @csrf<button type="submit" class="danger">Hapus</button>
     </form>
    </td>
    @endif
   </tr>
  @empty
   <tr><td colspan="5" class="muted">Belum ada unit.</td></tr>
  @endforelse
  </tbody>
 </table>
</div>
@endsection
