@extends('layout')
@section('content')
<h1>Selamat datang, {{ auth()->user()->nama }}</h1>
<div class="kpis">
 <div class="kpi"><small>Total warga</small><b>{{ number_format($users,0,',','.') }}</b></div>
 <div class="kpi"><small>Total saldo warga</small><b>Rp{{ number_format($balance,0,',','.') }}</b></div>
 <div class="kpi"><small>Setoran tercatat</small><b>{{ number_format($recent->count(),0,',','.') }} terbaru</b></div>
 <div class="kpi"><small>Penarikan menunggu</small><b>{{ number_format($pending,0,',','.') }}</b></div>
</div>
@if($pending)<p class="card"><b>{{ $pending }} pengajuan penarikan</b> menunggu pemeriksaan. <a href="{{ route('withdrawals') }}">Periksa pengajuan →</a></p>@endif
<div class="card">
 <h2>Setoran terbaru</h2>
 <div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Warga</th><th>Jenis</th><th>Berat</th><th>Nilai</th></tr></thead><tbody>
 @forelse($recent as $x)<tr><td>{{ $x->dibuat }}</td><td>{{ $x->nama }}</td><td>{{ $x->jenis }}</td><td>{{ number_format($x->kg,2,',','.') }} kg</td><td>Rp{{ number_format($x->rupiah,0,',','.') }}</td></tr>
 @empty<tr><td colspan="5" class="muted">Belum ada transaksi untuk ditampilkan.</td></tr>@endforelse
 </tbody></table></div>
</div>
@endsection
