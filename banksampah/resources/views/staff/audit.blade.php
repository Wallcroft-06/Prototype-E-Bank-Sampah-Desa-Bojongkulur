@extends('layout')
@section('content')
<h1>Riwayat aktivitas</h1>
<p class="muted">Maksimal 200 aktivitas terbaru. Catatan dibuat saat transaksi/perubahan penting terjadi dan tidak memiliki fitur edit atau hapus di aplikasi.</p>
<div class="card" style="overflow-x:auto"><table><thead><tr><th>Waktu</th><th>Pelaku</th><th>Warga terkait</th><th>Aktivitas</th><th>Data perubahan</th><th>IP</th></tr></thead><tbody>
@forelse($rows as $row)
<tr><td>{{ \Illuminate\Support\Carbon::parse($row->created_at)->format('d/m/Y H:i:s') }}</td><td>{{ $row->actor_name ?? 'Akun dihapus' }}</td><td>{{ $row->subject_name ?? '-' }}</td><td>{{ $row->action }}<br><small>{{ $row->entity_type }} #{{ $row->entity_id }}</small></td><td><small>Sebelum: {{ $row->before_data ?? '-' }}<br>Sesudah: {{ $row->after_data ?? '-' }}</small></td><td>{{ $row->ip_address ?? '-' }}</td></tr>
@empty<tr><td colspan="6">Belum ada aktivitas yang tercatat.</td></tr>@endforelse
</tbody></table></div>
@endsection
