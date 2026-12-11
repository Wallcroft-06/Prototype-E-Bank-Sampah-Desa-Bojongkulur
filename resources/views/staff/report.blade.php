@extends('layout')

@section('content')
@php
    $period = \Carbon\Carbon::createFromFormat('Y-m', $month);
    $monthLabel = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$period->month - 1].' '.$period->year;
    $rupiah = fn($value) => 'Rp'.number_format((float)$value, 0, ',', '.');
    $weight = fn($value) => number_format((float)$value, 2, ',', '.').' kg';
    $romanMonth = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][$period->month - 1];
@endphp

<style>
.report-toolbar{display:flex;gap:12px;align-items:end;flex-wrap:wrap}
.report-toolbar>div{min-width:190px;flex:1}
.report-toolbar .actions{display:flex;gap:8px;flex-wrap:wrap}
.report-toolbar .actions a,.report-toolbar .actions button{margin:0}
.report-table-wrap{overflow-x:auto}
.report-total{font-weight:700;background:#f0fdf4}
.report-sheet{background:#fff;color:#111827;border:1px solid #d1d5db;padding:30px;max-width:900px;margin:18px auto}
.report-sheet table{font-size:13px}
.report-sheet th,.report-sheet td{border:1px solid #9ca3af;padding:7px}
.report-sheet .no-border td{border:0}
.report-sheet .kop{display:flex;align-items:center;gap:14px;padding-bottom:10px;margin-bottom:18px;border-bottom:4px solid #111}
.report-sheet .kop img{width:64px;height:auto;flex:none}
.report-sheet .kop>div{flex:1;text-align:center;margin-right:78px}
.report-sheet .kop p{margin:0;font-size:15px;font-weight:600}
.report-sheet .kop h2{font-size:24px;margin:2px 0 4px}
.report-sheet .kop small{display:block;font-size:11px;line-height:1.35;color:#111827}
.report-sheet .signature{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:42px;text-align:center}
.report-sheet .signature>div{min-height:125px}
@media print{
 @page{size:A4;margin:18mm}
 body{background:#fff!important;color:#000!important}
 header,footer,.no-print,main>h1,main>.muted,.report-toolbar,.screen-only{display:none!important}
 main{max-width:none;margin:0;padding:0}
 .report-sheet{border:0;margin:0;padding:0;max-width:none}
 .report-sheet table{page-break-inside:auto}
 .report-sheet tr{page-break-inside:avoid;page-break-after:auto}
}
@media(max-width:650px){.report-sheet{padding:14px}.report-sheet .signature{gap:10px;font-size:12px}}
</style>

<h1 class="screen-only">Laporan Bank Sampah</h1>
<p class="muted screen-only">Rekap setoran bulanan, ekspor data, dan cetak laporan untuk administrasi Desa Bojongkulur.</p>

<div class="card no-print">
    <form method="get" action="{{ route('report') }}" class="report-toolbar">
        <div>
            <label for="bulan">Periode laporan</label>
            <input id="bulan" type="month" name="bulan" value="{{ $month }}" required>
        </div>
        <div class="actions">
            <button type="submit">Tampilkan</button>
            <a class="btn" href="{{ route('report.export', ['bulan'=>$month]) }}">Ekspor CSV</a>
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </form>
    <small>Pilih tujuan “Save as PDF” pada dialog cetak untuk menyimpan laporan sebagai PDF.</small>
</div>

<div class="grid no-print">
    <div class="card stat">Total berat terkumpul<strong>{{ $weight($summary->kg) }}</strong></div>
    <div class="card stat">Total nilai setoran<strong>{{ $rupiah($summary->rupiah) }}</strong></div>
    <div class="card stat">Jumlah transaksi<strong>{{ number_format($summary->transaksi,0,',','.') }}</strong></div>
    <div class="card stat">Total poin<strong>{{ number_format($summary->poin,0,',','.') }}</strong></div>
</div>

<section class="report-sheet" id="report-sheet">
        <div class="kop">
        <img src="{{ asset('assets/logo.png') }}" alt="Logo Kabupaten Bogor">
        <div>
            <p>PEMERINTAH KABUPATEN BOGOR</p>
            <p>KECAMATAN GUNUNG PUTRI</p>
            <h2>DESA BOJONGKULUR</h2>
            <small>Alamat : Jl. Letda Muda Natsir No.584 Desa Bojongkulur, Kec. Gunung Putri Kabupaten Bogor Telp. (021)82771919<br>Email : bojongkulurkulurdesa, Website : desabojongkulur.id</small>
        </div>
    </div>

    <h2 style="font-size:17px;text-align:center;text-decoration:underline;margin:0">LAPORAN BULANAN BANK SAMPAH</h2>
    <p style="text-align:center;margin:4px 0 2px">Nomor: 480/{{ str_pad($period->month, 2, '0', STR_PAD_LEFT) }}/BS-BK/{{ $romanMonth }}/{{ $period->year }}</p>
    <p style="text-align:center;margin:2px 0 18px">Periode {{ $monthLabel }}</p>

    <p style="text-align:center">
        Berikut rekapitulasi transaksi setoran sampah warga
        @if($sc) RW {{ $sc }} @else Desa Bojongkulur @endif
        pada periode {{ $monthLabel }}.
    </p>

    <h3 style="font-size:14px;margin:18px 0 7px">A. Rekapitulasi per Jenis Sampah</h3>
    <div class="report-table-wrap">
        <table>
            <thead><tr><th style="width:40px">No.</th><th>Jenis sampah</th><th>Kategori</th><th>Berat</th><th>Nilai</th><th>Poin</th><th>Transaksi</th></tr></thead>
            <tbody>
            @forelse($rows as $i=>$row)
                <tr>
                    <td>{{ $i+1 }}</td><td>{{ $row->nama }}</td><td>{{ ucfirst($row->kategori) }}</td>
                    <td style="text-align:right">{{ $weight($row->kg) }}</td>
                    <td style="text-align:right">{{ $rupiah($row->rupiah) }}</td>
                    <td style="text-align:right">{{ number_format($row->poin,0,',','.') }}</td>
                    <td style="text-align:right">{{ number_format($row->transaksi,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
                <tr class="report-total">
                    <td colspan="3">TOTAL</td>
                    <td style="text-align:right">{{ $weight($summary->kg) }}</td>
                    <td style="text-align:right">{{ $rupiah($summary->rupiah) }}</td>
                    <td style="text-align:right">{{ number_format($summary->poin,0,',','.') }}</td>
                    <td style="text-align:right">{{ number_format($summary->transaksi,0,',','.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    @if(auth()->user()->role==='admin')
        <h3 style="font-size:14px;margin:18px 0 7px">B. Rekapitulasi per Wilayah RW</h3>
        <div class="report-table-wrap">
        <table>
            <thead><tr><th>Wilayah</th><th>Berat terkumpul</th><th>Nilai setoran</th><th>Transaksi</th></tr></thead>
            <tbody>
            @forelse($byRw as $row)
                <tr><td>RW {{ $row->rw }}</td><td style="text-align:right">{{ $weight($row->kg) }}</td><td style="text-align:right">{{ $rupiah($row->rupiah) }}</td><td style="text-align:right">{{ number_format($row->transaksi,0,',','.') }}</td></tr>
            @empty
                <tr><td colspan="4" style="text-align:center">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    @endif

    <h3 style="font-size:14px;margin:18px 0 7px">{{ auth()->user()->role==='admin'?'C':'B' }}. Ringkasan</h3>
    <div class="report-table-wrap">
    <table>
        <tbody>
            <tr><td style="width:42%">Periode laporan</td><td>{{ $monthLabel }}</td></tr>
            <tr><td>Wilayah</td><td>{{ $sc ? 'RW '.$sc : 'Seluruh RW Desa Bojongkulur' }}</td></tr>
            <tr><td>Total berat sampah</td><td>{{ $weight($summary->kg) }}</td></tr>
            <tr><td>Total nilai setoran</td><td>{{ $rupiah($summary->rupiah) }}</td></tr>
            <tr><td>Jumlah transaksi</td><td>{{ number_format($summary->transaksi,0,',','.') }} transaksi</td></tr>
            <tr><td>Dicetak oleh</td><td>{{ auth()->user()->nama }} ({{ auth()->user()->role==='admin'?'Petugas Desa':'Admin RW' }})</td></tr>
        </tbody>
    </table>
    </div>

    <p style="text-align:justify;margin-top:18px">Demikian laporan ini dibuat berdasarkan data transaksi yang tercatat pada sistem e-Bank Sampah Desa Bojongkulur.</p>

    <div class="signature">
        <div>Petugas Bank Sampah,<br><br><br><br><b><u>{{ auth()->user()->nama }}</u></b></div>
        <div>Bojongkulur, {{ now()->format('d/m/Y') }}<br>a.n. Kepala Desa Bojongkulur<br><br><br><br><b>(........................................)</b><br>NIP. ........................................</div>
    </div>
    <p style="font-size:10px;margin-top:25px;border-top:1px solid #9ca3af;padding-top:6px;font-style:italic">
        Dicetak otomatis oleh Prototype e-Bank Sampah Desa Bojongkulur. Pastikan data telah diverifikasi sebelum digunakan sebagai dokumen resmi.
    </p>
</section>
@endsection
