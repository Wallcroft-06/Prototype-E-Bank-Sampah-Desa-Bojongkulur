
@extends('layout')

@section('content')
<h1>Bank Sampah Digital Bojongkulur</h1>

<p>
    Kelola sampah, kumpulkan nilai ekonomi, dan
    bangun lingkungan yang lebih bersih bersama
    Desa Bojongkulur.
</p>

<div class="kpis">
    <div class="kpi">
        <small>Total warga terdaftar</small>
        <b>{{ number_format($totalWarga, 0, ',', '.') }}</b>
    </div>

    <div class="kpi">
        <small>Setoran bulan ini</small>
        <b>{{ number_format($stats->kg, 2, ',', '.') }} kg</b>
    </div>

    <div class="kpi">
        <small>Nilai setoran bulan ini</small>
        <b>Rp{{ number_format($stats->rupiah, 0, ',', '.') }}</b>
    </div>

    <div class="kpi">
        <small>Transaksi bulan ini</small>
        <b>{{ number_format($stats->transaksi, 0, ',', '.') }}</b>
    </div>
</div>

<div class="card">
    <h2>Tentang Bank Sampah</h2>
    <p>
        e-Bank Sampah Desa Bojongkulur merupakan sistem
        pengelolaan sampah berbasis digital untuk membantu
        pencatatan setoran, saldo warga, penarikan,
        dan aktivitas pengelolaan sampah.
    </p>

    @guest
        <a href="{{ route('login') }}" class="btn">
            Masuk ke Akun
        </a>
    @endguest

    @auth
        @if(auth()->user()->role === 'warga')
            <a href="{{ route('dashboard') }}" class="btn">
                Buka Dasbor Saya
            </a>
        @else
            <a href="{{ route('staff.dashboard') }}" class="btn">
                Buka Dasbor Petugas
            </a>
        @endif
    @endauth
</div>

<div class="card">
    <h2>Pengumuman Terbaru</h2>

    @forelse($announcements as $item)
        <div class="item">
            <div class="grow">
                <b>{{ $item->judul }}</b>
                <p>{{ $item->isi }}</p>
                <small>{{ $item->dibuat }}</small>
            </div>
        </div>
    @empty
        <p class="muted">Belum ada pengumuman.</p>
    @endforelse
</div>
@endsection
