
@extends('layout')

@section('content')

<h1>Peringkat Bank Sampah</h1>

<p>
    Peringkat warga berdasarkan akumulasi poin
    dari transaksi setoran yang tercatat.
</p>

{{-- GRAFIK PERINGKAT WARGA --}}
<div class="card">
    <h2>Grafik Top 10 Warga</h2>
    <p>Perbandingan akumulasi poin warga.</p>

    <div style="position:relative; height:350px; max-width:100%;">
        <canvas id="rankingChart"></canvas>
    </div>
</div>

{{-- TABEL PERINGKAT WARGA --}}
<div class="card">
    <h2>Peringkat Warga</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Warga</th>
                    <th>RT/RW</th>
                    <th>Total Berat</th>
                    <th>Transaksi</th>
                    <th>Total Poin</th>
                </tr>
            </thead>

            <tbody>
                @forelse($ranking as $index => $user)
                    <tr>
                        <td>
                            @if($index === 0)
                                <b>1</b>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </td>

                        <td>{{ $user->nama }}</td>

                        <td>{{ $user->rt }} / {{ $user->rw }}</td>

                        <td>
                            {{ number_format($user->total_kg, 2, ',', '.') }} kg
                        </td>

                        <td>
                            {{ number_format($user->total_transaksi) }}
                        </td>

                        <td>
                            <b>{{ number_format($user->total_poin) }}</b>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            Belum ada data peringkat warga.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- GRAFIK PERINGKAT RT/RW --}}
<div class="card">
    <h2>Grafik Setoran RT/RW Bulan Ini</h2>
    <p>Perbandingan total berat setoran setiap RT/RW.</p>

    <div style="position:relative; height:350px; max-width:100%;">
        <canvas id="rtRankingChart"></canvas>
    </div>
</div>

{{-- TABEL PERINGKAT RT/RW --}}
<div class="card">
    <h2>Peringkat RT/RW Bulan Ini</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>RT</th>
                    <th>RW</th>
                    <th>Total Setoran</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rtRanking as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->rt }}</td>
                        <td>{{ $item->rw }}</td>
                        <td>
                            {{ number_format($item->total_kg, 2, ',', '.') }} kg
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">
                            Belum ada setoran bulan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Grafik warga
    const rankingCanvas = document.getElementById('rankingChart');

    if (rankingCanvas) {
        new Chart(rankingCanvas, {
            type: 'bar',

            data: {
                labels: @json($ranking->take(10)->pluck('nama')->values()),

                datasets: [{
                    label: 'Total Poin',
                    data: @json($ranking->take(10)->pluck('total_poin')->values()),
                    backgroundColor: '#16a34a',
                    borderRadius: 6,
                    maxBarThickness: 35
                }]
            },

            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Grafik RT/RW
    const rtCanvas = document.getElementById('rtRankingChart');

    if (rtCanvas) {
        new Chart(rtCanvas, {
            type: 'bar',

            data: {
                labels: @json(
                    $rtRanking->map(function ($item) {
                        return 'RT ' . $item->rt . ' / RW ' . $item->rw;
                    })->values()
                ),

                datasets: [{
                    label: 'Total Setoran (kg)',
                    data: @json($rtRanking->pluck('total_kg')->values()),
                    backgroundColor: '#0d9488',
                    borderRadius: 6,
                    maxBarThickness: 35
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

});
</script>

@endsection
