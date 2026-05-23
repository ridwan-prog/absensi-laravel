@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-semibold mb-1">Dashboard Admin</h4>
            <small class="text-muted">Ringkasan data sistem</small>
        </div>
        {{-- <span class="badge bg-success px-3 py-2 shadow-sm">
            <i class="fas fa-circle me-1"></i> Live Monitoring
        </span> --}}
    </div>

    {{-- Statistik --}}
    {{-- Statistik --}}
<div class="row g-3">

    {{-- Total Pegawai --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-info text-white rounded-3 p-3">
                    <i class="fas fa-users"></i>
                </div>
                <div class="ms-3">
                    <small class="text-muted">Total Pegawai</small>
                    <h4 class="fw-bold mb-0">{{ $totalPegawai }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Dinas Aktif --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success text-white rounded-3 p-3">
                    <i class="fas fa-plane"></i>
                </div>
                <div class="ms-3">
                    <small class="text-muted">Dinas Aktif</small>
                    <h4 class="fw-bold mb-0">{{ $dinasAktif }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Pengajuan --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning text-white rounded-3 p-3">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="ms-3">
                    <small class="text-muted">Pengajuan</small>
                    <h4 class="fw-bold mb-0">{{ $pengajuan }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Selesai --}}
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white rounded-3 p-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="ms-3">
                    <small class="text-muted">Selesai</small>
                    <h4 class="fw-bold mb-0">{{ $selesai }}</h4>
                </div>
            </div>
        </div>
    </div>

</div>

    {{-- Pengguna Online --}}
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-semibold mb-1">Pengguna Online</h5>
                    <small class="text-muted">
                        {{ $onlineUsers->count() }} pengguna aktif (5 menit terakhir)
                    </small>
                </div>
                {{-- <span class="badge bg-success px-3 py-2">
                    <i class="fas fa-circle me-1"></i> Live
                </span> --}}
            </div>

            @forelse($onlineUsers as $user)

                <div class="d-flex align-items-center justify-content-between p-3 mb-2 rounded-3"
                     style="background: #f8f9ff;">

                    {{-- Kiri --}}
                    <div class="d-flex align-items-center">
                        <img src="{{ 'https://ui-avatars.com/api/?name='.$user->name }}"
                             class="rounded-circle me-3"
                             width="45" height="45"
                             style="object-fit: cover;">

                        <div>
                            <div class="fw-semibold text-primary">
                                {{ $user->name }}
                            </div>
                            <small class="text-muted">
                                {{ $user->email }}
                            </small>
                        </div>
                    </div>

                    {{-- Kanan --}}
                    <div class="text-end">
                        <div class="text-success mb-1">
                            <i class="fas fa-eye"></i>
                        </div>
                        <small class="text-muted">
                            {{ $user->last_seen->diffForHumans() }}
                        </small>
                    </div>

                </div>

            @empty

                <div class="text-center text-muted py-4">
                    <i class="fas fa-user-slash mb-2"></i><br>
                    Tidak ada pengguna online
                </div>

            @endforelse

        </div>
    </div>

</div>

@endsection