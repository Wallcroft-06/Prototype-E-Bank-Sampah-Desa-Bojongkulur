@extends('layout')
@section('content')
<h1>Input setoran</h1>
@if(session('setoran_receipt'))
@php($receipt=session('setoran_receipt'))
<div class="card" id="setoran-receipt" style="border-left:5px solid #15803d"><h2>Setoran berhasil dikonfirmasi</h2><p>No. transaksi: <b>#{{ $receipt['id'] }}</b></p><p><b>{{ $receipt['nama'] }}</b> · {{ $receipt['dibuat'] }}</p><p>{{ $receipt['jenis'] }} · {{ number_format($receipt['kg'],2,',','.') }} kg</p><p>Nilai setoran: <b>Rp{{ number_format($receipt['rupiah'],0,',','.') }}</b></p><p>Poin: {{ number_format($receipt['poin'],0,',','.') }} · Saldo terbaru: <b>Rp{{ number_format($receipt['saldo'],0,',','.') }}</b></p><button type="button" onclick="window.print()">Cetak bukti</button></div>
<style>@media print{body *{visibility:hidden}#setoran-receipt,#setoran-receipt *{visibility:visible}#setoran-receipt{position:absolute;left:0;top:0;width:100%;border:0!important;box-shadow:none!important}}</style>
@endif<div class="card"><form method="post">@csrf<label>Warga</label><select name="warga" required>@foreach($warga as $u)<option value="{{ $u->id }}">{{ $u->nama }} (RT {{ $u->rt }}/RW {{ $u->rw }})</option>@endforeach</select><label>Jenis sampah</label><select name="jenis" required>@foreach($jenis as $j)<option value="{{ $j->id }}">{{ $j->nama }} · Rp{{ number_format($j->harga_kg) }}/kg · {{ $j->poin_kg }} poin/kg</option>@endforeach</select><label>Berat (kg)</label><input type="number" name="kg" step="0.01" min="0.01" max="1000" required><button>Simpan setoran</button></form></div>
@endsection
