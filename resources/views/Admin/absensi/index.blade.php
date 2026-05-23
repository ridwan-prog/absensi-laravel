@extends('layouts.admin')

@section('content')
<h4>Monitoring Absensi Dinas Luar</h4>

<!-- FILTER -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="date" name="tanggal" class="form-control"
               value="{{ request('tanggal') }}">
    </div>

    <div class="col-md-4">
        <select name="pegawai_id" class="form-control">
            <option value="">-- Semua Pegawai --</option>
            @foreach($pegawai as $p)
                <option value="{{ $p->id }}"
                    {{ request('pegawai_id') == $p->id ? 'selected' : '' }}>
                    {{ $p->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary">
            <i class="fas fa-filter"></i> Filter
        </button>
    </div>
</form>

<table class="table table-bordered table-striped">
<tr>
    <th>No</th>
    <th>Nama Pegawai</th>
    <th>Tanggal & Jam</th>
</tr>

@forelse($absensi as $a)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $a->dinas->pegawai->nama }}</td>

  <td>
    <span class="badge bg-success">Hadir</span> <br>
    <small class="text-muted">
        {{ \Carbon\Carbon::parse($a->waktu_absen)->format('d-m-Y H:i:s') }}
    </small>
</td>

</tr>
@empty
<tr>
    <td colspan="5" class="text-center">Data absensi belum ada</td>
</tr>
@endforelse
</table>
@endsection
