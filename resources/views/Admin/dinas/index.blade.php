@extends('layouts.admin')

@section('content')

<div class="container-fluid py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="fas fa-plane-departure text-primary me-2"></i>
                Pengajuan Dinas Luar
            </h3>
            <p class="text-muted mb-0">
                Monitoring pengajuan, bukti kegiatan dan laporan pegawai
            </p>
        </div>

        {{-- <button class="btn btn-primary shadow-sm">
            <i class="fas fa-file-export me-2"></i>Export Data
        </button> --}}
    </div>


    <!-- Statistik -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-warning-subtle text-warning me-3">
                        <i class="fas fa-clock"></i>
                    </div>

                    <div>
                        <small class="text-muted">Pending</small>
                        <h4 class="mb-0 fw-bold">
                            {{ $dinas->where('status','pending')->count() }}
                        </h4>
                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-success-subtle text-success me-3">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <div>
                        <small class="text-muted">Disetujui</small>
                        <h4 class="mb-0 fw-bold">
                            {{ $dinas->where('status','disetujui')->count() }}
                        </h4>
                    </div>

                </div>
            </div>
        </div>


        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-danger-subtle text-danger me-3">
                        <i class="fas fa-times-circle"></i>
                    </div>

                    <div>
                        <small class="text-muted">Ditolak</small>
                        <h4 class="mb-0 fw-bold">
                            {{ $dinas->where('status','ditolak')->count() }}
                        </h4>
                    </div>

                </div>
            </div>
        </div>

    </div>



    <!-- Table -->
    <div class="card border-0 shadow rounded-4 overflow-hidden">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="mb-0 fw-semibold">
                Data Pengajuan Dinas
            </h5>
        </div>

        <div class="table-responsive">

            <table class="table align-middle table-hover mb-0">

                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pegawai</th>
                    <th>Tujuan</th>
                    <th>Periode</th>
                    <th>Surat Tugas</th>
                    <th>Bukti</th>
                    <th>Laporan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>


                <tbody>

                @forelse($dinas as $d)

                <tr>

                    <td>
                        <span class="fw-semibold">
                            {{ $loop->iteration }}
                        </span>
                    </td>


                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle me-3">
                                {{ strtoupper(substr($d->pegawai->nama,0,1)) }}
                            </div>

                            <div>
                                <div class="fw-semibold">
                                    {{ $d->pegawai->nama }}
                                </div>
                                <small class="text-muted">
                                    Pegawai
                                </small>
                            </div>
                        </div>
                    </td>


                    <td>
                        {{ $d->tujuan }}
                    </td>


                    <td>
                        <small class="d-block">
                            {{ $d->tanggal_mulai }}
                        </small>

                        <span class="text-muted">
                            s/d
                        </span>

                        <small class="d-block">
                            {{ $d->tanggal_selesai }}
                        </small>
                    </td>


                    <td>
                        @if($d->surat_tugas)
                            <a href="{{ asset('storage/'.$d->surat_tugas) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-primary rounded-pill">
                                <i class="fas fa-file-pdf me-1"></i>
                                Lihat
                            </a>
                        @else
                            <span class="badge bg-light text-danger">
                                Belum Ada
                            </span>
                        @endif
                    </td>



                    <td>
                        @if($d->bukti_kegiatan)
                            <a href="{{ asset('storage/'.$d->bukti_kegiatan) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-info rounded-pill">
                                <i class="fas fa-image me-1"></i>
                                Bukti
                            </a>
                        @else
                            <span class="badge bg-light text-secondary">
                                Belum Upload
                            </span>
                        @endif
                    </td>



                    <td style="max-width:250px">
                        @if($d->laporan_kegiatan)
                            <div class="text-truncate">
                                {{ $d->laporan_kegiatan }}
                            </div>
                        @else
                            <span class="text-muted">
                                Belum Ada
                            </span>
                        @endif
                    </td>



                    <td>

                        @if($d->status=='pending')
                            <span class="badge rounded-pill bg-warning">
                                Pending
                            </span>

                        @elseif($d->status=='disetujui')
                            <span class="badge rounded-pill bg-success">
                                Disetujui
                            </span>

                        @else
                            <span class="badge rounded-pill bg-danger">
                                Ditolak
                            </span>
                        @endif

                    </td>


                    <td class="text-center">
                        <a href="{{ route('admin.dinas.show',$d->dinas_id) }}"
                           class="btn btn-primary btn-sm rounded-pill shadow-sm">
                            <i class="fas fa-eye me-1"></i>
                            Detail
                        </a>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-2x mb-3 d-block"></i>
                        Belum ada data pengajuan
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<style>

body{
background:#f4f6fb;
}

.icon-box{
width:55px;
height:55px;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
}

.avatar-circle{
width:45px;
height:45px;
border-radius:50%;
background:linear-gradient(135deg,#0d6efd,#4f8dfd);
color:white;
display:flex;
align-items:center;
justify-content:center;
font-weight:bold;
}

.table tbody tr{
transition:.2s;
}

.table tbody tr:hover{
background:#f8fbff;
transform:scale(1.002);
}

.card{
border:none;
}

thead th{
font-weight:600;
white-space:nowrap;
}

</style>

@endsection