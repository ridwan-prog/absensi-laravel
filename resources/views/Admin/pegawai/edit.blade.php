@extends('layouts.admin')

@section('content')
<h4>Edit Pegawai</h4>

<form method="POST" action="{{ route('admin.pegawai.update', $pegawai->id) }}">
@csrf
@method('PUT')

<div class="mb-2">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control"
           value="{{ $pegawai->nama }}" required>
</div>

<div class="mb-2">
    <label>NIP</label>
    <input type="text" name="nip" class="form-control"
           value="{{ $pegawai->nip }}" readonly>
</div>

<div class="mb-2">
    <label>Jabatan</label>
    <input type="text" name="jabatan" class="form-control"
           value="{{ $pegawai->jabatan }}">
</div>

<div class="mb-2">
    <label>Unit</label>
    <input type="text" name="unit" class="form-control"
           value="{{ $pegawai->unit }}">
</div>

<div class="mb-2">
    <label>No HP</label>
    <input type="text" name="no_hp" class="form-control"
           value="{{ $pegawai->no_hp }}">
</div>

<div class="mb-3">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control">{{ $pegawai->alamat }}</textarea>
</div>

<button class="btn btn-success">
    <i class="fas fa-save"></i> Update
</button>

<a href="{{ route('admin.pegawai.index') }}" class="btn btn-secondary">
    Kembali
</a>

@endsection
