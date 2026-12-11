
@extends('layout')

@section('content')
    <h1>Pengajuan Penarikan</h1>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Warga</th>
                    <th>RW</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row->nama }}</td>
                        <td>{{ $row->rw }}</td>
                        <td>
                            Rp{{ number_format((float) $row->jumlah, 0, ',', '.') }}
                        </td>
                        <td>{{ ucfirst($row->status) }}</td>
                        <td>
                            @if ($row->status === 'menunggu')
                                <form method="POST"
                                      action="{{ url('/penarikan/' . $row->id) }}"
                                      style="display:inline">
                                    @csrf
                                    <input type="hidden" name="aksi" value="setuju">
                                    <button type="submit">Setujui</button>
                                </form>

                                <form method="POST"
                                      action="{{ url('/penarikan/' . $row->id) }}"
                                      style="display:inline">
                                    @csrf
                                    <input type="hidden" name="aksi" value="tolak">
                                    <button type="submit">Tolak</button>
                                </form>
                            @else
                                <span>-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada pengajuan penarikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
