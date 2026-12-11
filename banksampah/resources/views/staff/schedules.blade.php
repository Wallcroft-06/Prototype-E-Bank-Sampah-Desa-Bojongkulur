
@extends('layout')

@section('content')
    <h1>Jadwal & Penjemputan</h1>

    {{-- Form tambah jadwal --}}
    <div class="card">
        <h2>Tambah Jadwal</h2>

        <form method="POST" action="{{ url('/jadwal') }}">
            @csrf

            @if(!$sc)
                <label>RW</label>
                <input
                    name="rw"
                    type="number"
                    min="1"
                    max="999"
                    required
                >
            @endif

            <label>Tanggal</label>
            <input
                name="tanggal"
                type="date"
                min="{{ now()->toDateString() }}"
                required
            >

            <label>Jam</label>
            <input
                name="jam"
                type="text"
                maxlength="20"
                placeholder="Contoh: 08:00 - 10:00"
            >

            <label>Lokasi</label>
            <input
                name="lokasi"
                type="text"
                maxlength="100"
                required
            >

            <button type="submit">Simpan Jadwal</button>
        </form>
    </div>

    {{-- Jadwal mendatang --}}
    <div class="card">
        <h2>Jadwal Mendatang</h2>

        @forelse($schedules as $s)
            <div class="item">
                <div class="grow">
                    <b>RW {{ $s->rw }}</b>
                    <p>
                        {{ $s->tanggal }}
                        · {{ $s->jam ?: 'Jam belum ditentukan' }}
                    </p>
                    <small>{{ $s->lokasi }}</small>
                </div>
            </div>
        @empty
            <p class="muted">Belum ada jadwal mendatang.</p>
        @endforelse
    </div>

    {{-- Ajuan penjemputan warga --}}
    <div class="card">
        <h2>Ajuan Warga</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Warga</th>
                        <th>RT/RW</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pickups as $a)
                        <tr>
                            <td>{{ $a->nama }}</td>
                            <td>{{ $a->rt }}/{{ $a->rw }}</td>
                            <td>{{ $a->pesan ?: '-' }}</td>
                            <td>{{ ucfirst($a->status) }}</td>
                            <td>
                                @if($a->status === 'baru')
                                    <div class="actions">
                                        <form
                                            method="POST"
                                            action="{{ url('/jemput/' . $a->id) }}"
                                            class="inline"
                                        >
                                            @csrf
                                            <input
                                                type="hidden"
                                                name="status"
                                                value="dikonfirmasi"
                                            >
                                            <button type="submit">
                                                Konfirmasi
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ url('/jemput/' . $a->id) }}"
                                            class="inline"
                                        >
                                            @csrf
                                            <input
                                                type="hidden"
                                                name="status"
                                                value="ditolak"
                                            >
                                            <button type="submit">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                Belum ada ajuan penjemputan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
