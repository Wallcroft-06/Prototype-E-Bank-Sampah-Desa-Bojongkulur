@extends('layout')
@section('title','Nasabah')
@section('content')
<h1>Nasabah</h1>
<p class="muted">{{ $items->count() }} dari {{ $total }} nasabah{{ $sc ? ' · RW '.$sc : '' }}</p>

<details class="card nsb-add" @if($errors->any()) open @endif>
 <summary><b>+ Daftarkan Nasabah</b></summary>
 <form method="post" action="{{ route('nasabah') }}">
  @csrf
  <label>Nama lengkap</label><input name="nama" value="{{ old('nama') }}" maxlength="60" required>
  <label>Username</label><input name="username" value="{{ old('username') }}" maxlength="30" placeholder="huruf kecil/angka, tanpa spasi" required>
  <div class="grid">
   <div><label>RT</label><input name="rt" value="{{ old('rt') }}" maxlength="3" inputmode="numeric" placeholder="001" required></div>
   <div><label>RW</label><input name="rw" value="{{ old('rw', $sc) }}" maxlength="3" inputmode="numeric" placeholder="005" {{ $sc ? 'readonly' : '' }} required></div>
   <div><label>No. WA (opsional)</label><input name="no_wa" value="{{ old('no_wa') }}" maxlength="20" inputmode="tel"></div>
  </div>
  <button type="submit">Daftarkan</button>
 </form>
</details>

<div class="card">
 <form method="get" action="{{ route('nasabah') }}" class="nsb-filter">
  <div><label>Cari</label><input name="cari" value="{{ request('cari') }}" placeholder="nama / username / RT"></div>
  @unless($sc)
  <div><label>RW</label><select name="rw"><option value="">Semua RW</option>@foreach($rwList as $w)<option value="{{ $w }}" @selected(request('rw')===$w)>RW {{ $w }}</option>@endforeach</select></div>
  @endunless
  <div><label>Urutkan</label><select name="urut">@foreach(['poin'=>'Poin tertinggi','saldo'=>'Saldo tertinggi','nama'=>'Nama A-Z','baru'=>'Terbaru'] as $k=>$v)<option value="{{ $k }}" @selected(request('urut','poin')===$k)>{{ $v }}</option>@endforeach</select></div>
  <button type="submit">Tampilkan</button>
 </form>
</div>

<div class="card table-wrap">
 <table>
  <thead><tr><th>Nasabah</th><th>RT/RW</th><th>Saldo</th><th>Poin</th><th>Aksi</th></tr></thead>
  <tbody>
  @forelse($items as $u)
   <tr>
    <td><b>{{ $u->nama }}</b><br><small class="muted">{{ '@'.$u->username }}</small></td>
    <td>{{ $u->rt }}/{{ $u->rw }}</td>
    <td><b>Rp{{ number_format($u->saldo,0,',','.') }}</b></td>
    <td>{{ number_format($u->poin,0,',','.') }}</td>
    <td class="nsb-act">
     <details>
      <summary class="btn btn-secondary">Ubah</summary>
      <form method="post" action="{{ url('/nasabah/'.$u->id) }}">
       @csrf
       <label>Nama</label><input name="nama" value="{{ $u->nama }}" maxlength="60" required>
       <label>RT</label><input name="rt" value="{{ $u->rt }}" maxlength="3" inputmode="numeric" required>
       <label>RW</label><input name="rw" value="{{ $u->rw }}" maxlength="3" inputmode="numeric" {{ $sc ? 'readonly' : '' }} required>
       <label>No. WA</label><input name="no_wa" value="{{ $u->no_wa }}" maxlength="20" inputmode="tel">
       <button type="submit">Simpan</button>
      </form>
     </details>
     <form method="post" action="{{ url('/nasabah/'.$u->id.'/hapus') }}" onsubmit="return confirm('Hapus nasabah {{ e($u->nama) }}?')">
      @csrf<button type="submit" class="danger">Hapus</button>
     </form>
    </td>
   </tr>
  @empty
   <tr><td colspan="5" class="muted">Tidak ada nasabah yang cocok.</td></tr>
  @endforelse
  </tbody>
 </table>
</div>
@endsection
