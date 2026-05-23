<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Pegawai</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<style>
body { background: #eef2f7; font-size: 14px; margin: 0; }

.navbar-pegawai {
    background: linear-gradient(90deg, #0f766e, #14b8a6);
    box-shadow: 0 4px 14px rgba(0,0,0,.15);
}

.navbar-pegawai .btn,
.navbar-pegawai .navbar-brand { color: #fff; }

.btn-pegawai { background: rgba(255,255,255,.2); border: none; }
.btn-pegawai:hover { background: rgba(255,255,255,.3); }

.sidebar {
    width: 260px;
    min-height: 100vh;
    background: linear-gradient(180deg, #115e59, #0f766e);
    color: #ecfeff;
}

.sidebar-header {
    padding: 20px;
    text-align: center;
    background: rgba(255,255,255,.15);
}

.sidebar .nav-link {
    color: #ecfeff;
    padding: 12px 18px;
    margin: 6px 12px;
    border-radius: 10px;
    display: flex;
    gap: 10px;
}

.sidebar .nav-link:hover {
    background: rgba(255,255,255,.2);
    color: #fff;
}

.sidebar .nav-link.active {
    background: #fff;
    color: #0f766e;
    font-weight: 600;
}

.content { padding: 24px; flex: 1; }

@media (max-width: 991px) {
    .sidebar { position: fixed; transform: translateX(-100%); z-index: 1050; }
    .sidebar.show { transform: translateX(0); }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-pegawai">
<div class="container-fluid">

<button class="btn btn-pegawai d-lg-none" id="toggleSidebar">
    <i class="fas fa-bars"></i>
</button>

<span class="navbar-brand fw-semibold ms-2">Dinas Luar UM Metro</span>

<div class="ms-auto d-flex align-items-center">

    {{-- 🔔 NOTIF --}}
    <div class="dropdown me-2">
        <button class="btn btn-pegawai position-relative" data-bs-toggle="dropdown">
            <i class="fas fa-bell"></i>

            @if($jumlahNotif > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill">
                {{ $jumlahNotif }}
            </span>
            @endif
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow" style="width:320px; max-height:400px; overflow-y:auto">
            <li class="dropdown-header fw-semibold">Notifikasi</li>

            @forelse($notifikasi as $item)
            <li>
                
                <a href="{{ route('pegawai.notif.baca',$item->notification_id) }}"
                   class="dropdown-item small {{ $item->is_read ? '' : 'bg-light' }}">

                    <strong>{{ $item->title }}</strong><br>
                    <span class="text-muted">{{ $item->message }}</span>

                    @if(!$item->is_read)
                        <span class="badge bg-danger ms-2">Belum</span>
                    @else
                        <span class="badge bg-success ms-2">✔</span>
                    @endif
                </a>
            </li>
            @empty
            <li class="dropdown-item text-center text-muted">Tidak ada notifikasi</li>
            @endforelse
        </ul>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-pegawai">
            <i class="fas fa-right-from-bracket"></i>
        </button>
    </form>

</div>
</div>
</nav>

<div class="d-flex">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
<div class="sidebar-header">
<i class="fas fa-user fa-lg"></i>
<h6 class="mt-2 text-white">Pegawai</h6>
<small>UM Metro</small>
</div>

<ul class="nav flex-column mt-3">
<li class="nav-item">
<a href="{{ route('pegawai.dashboard') }}"
class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
<i class="fas fa-home"></i> Dashboard
</a>
</li>

<li class="nav-item">
<a href="{{ route('pegawai.dinas.index') }}"
class="nav-link {{ request()->routeIs('pegawai.dinas.*') ? 'active' : '' }}">
<i class="fas fa-plane"></i> Pengajuan Dinas
</a>
</li>

<li class="nav-item">
<a href="{{ route('pegawai.absensi.index') }}"
class="nav-link {{ request()->routeIs('pegawai.absensi.*') ? 'active' : '' }}">
<i class="fas fa-location-dot"></i> Absensi Dinas
</a>
</li>
</ul>
</aside>

<!-- CONTENT -->
<main class="content">
<h4 class="fw-semibold mb-2">
Selamat Datang, {{ auth()->user()->name }} 👋
</h4>

@yield('content')
</main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.getElementById('toggleSidebar').onclick = () => {
    document.getElementById('sidebar').classList.toggle('show');
};
</script>

{{-- SCRIPT KHUSUS HALAMAN --}}


@stack('scripts')

</body>
</html>