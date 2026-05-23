@extends('layouts.admin')

@section('content')
<h4>Data Pegawai</h4>

<a href="{{ route('admin.pegawai.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Pegawai
</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>No</th>
        {{-- <th>NIP</th> --}}
        <th>Nama</th>
        {{-- <th>Jabatan</th>
        <th>Unit</th> --}}
        <th>Aksi</th>
    </tr>

    @foreach($pegawai as $p)
    <tr>
        <td>{{ $loop->iteration }}</td>
        {{-- <td>{{ $p->nip }}</td> --}}
        <td>{{ $p->nama }}</td>
        {{-- <td>{{ $p->jabatan }}</td>
        <td>{{ $p->unit }}</td> --}}
        <td>
            <a href="{{ route('admin.pegawai.edit', $p->pegawai_id) }}" class="btn btn-sm btn-warning">Edit</a>

            <form action="{{ route('admin.pegawai.destroy', $p->pegawai_id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"
                    onclick="return confirm('Hapus pegawai?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
