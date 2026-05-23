@extends('layouts.pegawai')

@section('content')

<div class="row mb-3 align-items-center">
<div class="col-md-6">
<h5>Pengajuan Dinas Luar</h5>
</div>

<div class="col-md-6 text-end">
<a href="{{ route('pegawai.dinas.create') }}"
class="btn btn-success">
<i class="fas fa-plus"></i>
Ajukan Dinas
</a>
</div>
</div>



@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
{{ session('error') }}
</div>
@endif



<div class="card shadow-sm">
<div class="card-body p-0">

<table class="table table-bordered table-striped mb-0">

<thead class="table-light">
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Tujuan</th>
<th>Surat Tugas</th>
<th>Bukti Kegiatan</th>
<th>Status</th>
<th width="280">
Aksi
</th>
</tr>
</thead>


<tbody>

@forelse($dinas as $item)

<tr>

<td>
{{ $loop->iteration }}
</td>


<td>
{{ $item->tanggal_mulai }}
<br>
s/d
<br>
{{ $item->tanggal_selesai }}
</td>


<td>
{{ $item->tujuan }}
</td>



<td>
@if($item->surat_tugas)

<a href="{{ asset('storage/'.$item->surat_tugas) }}"
target="_blank"
class="btn btn-sm btn-primary">

<i class="fas fa-file-alt"></i>
Lihat

</a>

@else

<span class="text-muted">
Belum Ada
</span>

@endif
</td>




<td>
@if($item->bukti_kegiatan)

<a href="{{ asset('storage/'.$item->bukti_kegiatan) }}"
target="_blank"
class="btn btn-sm btn-info">

<i class="fas fa-image"></i>
Lihat Bukti

</a>

@if($item->laporan_kegiatan)
<hr class="my-2">
<small>
<b>Laporan:</b><br>
{{ $item->laporan_kegiatan }}
</small>
@endif

@else

<span class="text-muted">
Belum Upload
</span>

@endif
</td>




<td>

<span class="badge
@if($item->status=='pending')
bg-warning
@elseif($item->status=='disetujui')
bg-success
@else
bg-danger
@endif
">

{{ ucfirst($item->status) }}

</span>

</td>





<td>

@if(
$item->status=='disetujui'
&& empty($item->bukti_kegiatan)
)

<form
action="{{ route('pegawai.dinas.uploadBukti',$item->dinas_id) }}"
method="POST"
enctype="multipart/form-data"
>

@csrf

<div class="mb-2">
<input
type="file"
name="bukti_kegiatan"
class="form-control form-control-sm"
required>
</div>


<div class="mb-2">
<textarea
name="laporan_kegiatan"
class="form-control form-control-sm"
rows="2"
placeholder="Isi laporan kegiatan..."
required
></textarea>
</div>


<button class="btn btn-success btn-sm">
<i class="fas fa-upload"></i>
Upload Bukti
</button>

</form>


@elseif($item->bukti_kegiatan)

<span class="text-success">
<i class="fas fa-check-circle"></i>
Sudah Upload
</span>

@else

-

@endif

</td>


</tr>

@empty

<tr>
<td colspan="7"
class="text-center">
Belum ada pengajuan dinas
</td>
</tr>

@endforelse


</tbody>
</table>

</div>
</div>

@endsection