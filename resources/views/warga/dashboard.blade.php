@extends('layout')
@section('content')
<h1>Halo, {{ $u->nama }}</h1><div class="grid">
<div class="card stat">Saldo tersedia<strong>Rp{{ number_format($u->saldo,0,',','.') }}</strong></div>
<div class="card stat">Poin<strong>{{ number_format($u->poin) }}</strong></div>
<div class="card stat">Level<strong>{{ $u->poin>=500?'Penjaga Bumi':($u->poin>=100?'Pemilah':'Tunas') }}</strong></div></div>
<div class="grid"><section><div class="card"><h2>Ajukan penarikan</h2><form method="post" action="/ajukan-penarikan">@csrf<label>Jumlah (Rp)</label><input name="jumlah" type="number" min="1" required><button>Ajukan</button></form><h3>Riwayat pengajuan</h3>@foreach($withdrawals as $x)<p>Rp{{ number_format($x->jumlah,0,',','.') }} · {{ $x->status }}</p>@endforeach</div>
<div class="card"><h2>Ajukan penjemputan</h2><form method="post" action="/ajukan-jemput">@csrf<label>Pesan untuk petugas</label><textarea name="pesan" minlength="5" maxlength="200" required></textarea><button>Kirim</button></form>@foreach($pickups as $x)<p>{{ $x->pesan }} · {{ $x->status }}</p>@endforeach</div></section>
<section><div class="card"><h2>Jadwal RW {{ $u->rw }}</h2>@forelse($schedules as $x)<p>{{ $x->tanggal }} · {{ $x->jam }} · {{ $x->lokasi }}</p>@empty<p class="muted">Belum ada jadwal.</p>@endforelse</div>
<div class="card"><h2>Riwayat setoran</h2><div class="table-wrap"><table><tr><th>Tanggal</th><th>Jenis</th><th>Kg</th><th>Nilai</th><th>Poin</th></tr>@foreach($history as $x)<tr><td>{{ $x->dibuat }}</td><td>{{ $x->jenis }}</td><td>{{ $x->kg }}</td><td>Rp{{ number_format($x->rupiah,0,',','.') }}</td><td>{{ $x->poin }}</td></tr>@endforeach</table></div></div></section></div>
@endsection
