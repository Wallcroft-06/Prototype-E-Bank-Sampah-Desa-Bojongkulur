@extends('layout')
@section('content')
<h1>Pengumuman</h1><div class="card"><form method="post">@csrf<label>Judul</label><input name="judul" maxlength="80" required><label>Isi</label><textarea name="isi" maxlength="500" required></textarea><button>Terbitkan</button></form></div>
@foreach($items as $a)<div class="card"><b>{{ $a->judul }}</b><p>{{ $a->isi }}</p><small>{{ $a->dibuat }}</small></div>@endforeach
@endsection
