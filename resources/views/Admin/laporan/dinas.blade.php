@extends('layouts.admin')

@section('content')
<h4>Laporan Dinas Luar</h4>

<a href="{{ route('admin.laporan.dinas.pdf', request()->all()) }}"
   class="btn btn-danger mb-2">
   <i class="fas fa-file-pdf"></i> Cetak PDF
</a>


<!-- FILTER -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="pegawai_id" class="form-control">
            <option value="">-- Semua Pegawai --</option>
            @foreach($pegawai as $p)

                <option value="{{ $p->pegawai_id }}"
    {{ request('pegawai_id') == $p->pegawai_id ? 'selected' : '' }}>
    {{ $p->nama }}
</option>

            @endforeach
        </select>
    </div>

    
    

    <div class="col-md-2">
        <select name="status" class="form-control">
            <option value="">-- Semua Status --</option>
            <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="disetujui" {{ request('status')=='disetujui'?'selected':'' }}>Disetujui</option>
            <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
        </select>
    </div>

    <div class="col-md-2">
        <input type="date" name="tanggal_mulai" class="form-control"
               value="{{ request('tanggal_mulai') }}">
    </div>

    <div class="col-md-2">
        <input type="date" name="tanggal_selesai" class="form-control"
               value="{{ request('tanggal_selesai') }}">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary">
            <i class="fas fa-filter"></i> Tampilkan
        </button>
    </div>
</form>

<table class="table table-bordered table-striped">
<tr>
    <th>No</th>
    <th>Pegawai</th>
    <th>Tujuan</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Absensi</th>
</tr>

@forelse($dinas as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->pegawai->nama }}</td>
    <td>{{ $d->tujuan }}</td>
    <td>{{ $d->tanggal_mulai }} s/d {{ $d->tanggal_selesai }}</td>
    <td>
        <span class="badge bg-{{ 
            $d->status=='pending'?'warning':($d->status=='disetujui'?'success':'danger') }}">
            {{ strtoupper($d->status) }}
        </span>
    </td>
    <td>
        {{ $d->absensi->count() }} kali
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center">Data tidak ditemukan</td>
</tr>
@endforelse
</table>
@endsection
