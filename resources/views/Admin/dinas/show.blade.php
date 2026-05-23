@extends('layouts.admin')

@section('content')
<h4>Detail Pengajuan Dinas</h4>

<ul class="list-group mb-3">
<li class="list-group-item"><b>Nama:</b> {{ $dinas->pegawai->nama }}</li>
<li class="list-group-item"><b>Tujuan:</b> {{ $dinas->tujuan }}</li>
<li class="list-group-item"><b>Tanggal:</b> {{ $dinas->tanggal_mulai }} - {{ $dinas->tanggal_selesai }}</li>
<li class="list-group-item"><b>Keterangan:</b> {{ $dinas->keterangan }}</li>
</ul>
@if($dinas->status == 'pending')
<form method="POST" action="{{ route('admin.dinas.approve', $dinas->dinas_id) }}" class="d-inline">
@csrf
<button class="btn btn-success">Setujui</button>
</form>

<form method="POST" action="{{ route('admin.dinas.reject', $dinas->dinas_id) }}" class="d-inline">
@csrf
<button class="btn btn-danger">Tolak</button>
</form>
@endif
<a href="{{ route('admin.dinas.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
