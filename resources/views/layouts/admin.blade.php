<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #eef2f7;
    font-size: 14px;
    margin: 0;
}

.navbar-admin {
    background: linear-gradient(120deg, #4f46e5 0%, #6366f1 40%, #8b5cf6 100%);
    box-shadow: 0 4px 14px rgba(0,0,0,.15);
}

.navbar-admin .navbar-brand,
.navbar-admin .btn,
.navbar-admin .dropdown-toggle {
    color: #fff !important;
}

.navbar-admin .btn-admin {
    background: rgba(255,255,255,.15);
    border: none;
}

.navbar-admin .btn-admin:hover {
    background: rgba(255,255,255,.25);
}

.nav-avatar,
.user-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
}

.sidebar {
    width: 260px;
    min-height: 100vh;
    background: linear-gradient(120deg, #4f46e5 0%, #6366f1 40%, #8b5cf6 100%);
    color: #ffffff;
    transition: transform .3s ease;
}

.sidebar-header {
    padding: 20px;
    text-align: center;
    background: rgba(255,255,255,.1);
}

.user-box {
    margin: 16px;
    padding: 12px;
    background: rgba(255,255,255,.15);
    border-radius: 12px;
    display: flex;
    gap: 12px;
    align-items: center;
}

.sidebar .nav-link {
    color: #e0e7ff;
    padding: 12px 18px;
    margin: 6px 12px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar .nav-link:hover {
    background: rgba(255,255,255,.2);
    color: #fff;
}

.sidebar .nav-link.active {
    background: #fff;
    color: #4f46e5;
    font-weight: 600;
}

.content {
    padding: 24px;
    flex: 1;
}

@media (max-width: 991px) {
    .sidebar {
        position: fixed;
        z-index: 1050;
        transform: translateX(-100%);
    }
    .sidebar.show {
        transform: translateX(0);
        box-shadow: 6px 0 20px rgba(0,0,0,.35);
    }
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-admin">
<div class="container-fluid">

<button class="btn btn-admin d-lg-none" id="toggleSidebar">
<i class="fas fa-bars"></i>
</button>

{{-- <span class="navbar-brand fw-semibold ms-2">Dinas Luar UM Metro</span> --}}

<div class="ms-auto d-flex align-items-center gap-3">

<!-- NOTIFIKASI -->
<div class="dropdown">
<button class="btn btn-admin position-relative" data-bs-toggle="dropdown">
<i class="fas fa-bell"></i>

@if($jumlahNotif > 0)
<span class="position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill">
{{ $jumlahNotif }}
</span>
@endif
</button>

<ul class="dropdown-menu dropdown-menu-end shadow" style="width:300px">
<li class="dropdown-header fw-semibold">Pengajuan Dinas Baru</li>

@forelse($dataNotif as $item)
<li>
<a href="{{ route('admin.dinas.show', $item->dinas_id) }}" class="dropdown-item small">
<strong>{{ $item->pegawai->nama ?? '-' }}</strong><br>
<span class="text-muted">Mengajukan dinas luar</span>
</a>
</li>
@empty
<li class="dropdown-item text-center text-muted">
Tidak ada notifikasi
</li>
@endforelse

</ul>
</div>

<!-- USER DROPDOWN -->
<div class="dropdown">

<button class="btn btn-admin dropdown-toggle d-flex align-items-center gap-2"
data-bs-toggle="dropdown">

@if(Auth::guard('operator')->user()->foto)
<img src="{{ asset('storage/' . Auth::guard('operator')->user()->foto) }}"
class="nav-avatar">
@else
<img src="https://ui-avatars.com/api/?name={{ Auth::guard('operator')->user()->username }}"
class="nav-avatar">
@endif

<span class="d-none d-md-inline">
{{ Auth::guard('operator')->user()->username }}
</span>
</button>

<ul class="dropdown-menu dropdown-menu-end shadow">

<li class="dropdown-header fw-semibold">
{{ Auth::guard('operator')->user()->username }}
</li>

<li><hr class="dropdown-divider"></li>

<li>
<a class="dropdown-item" href="{{ route('admin.profil') }}">
<i class="fas fa-user me-2"></i> Profil
</a>
</li>

<li><hr class="dropdown-divider"></li>

<li>
<form action="{{ route('logout') }}" method="POST" class="m-0">
@csrf
<button type="submit" class="dropdown-item text-danger">
<i class="fas fa-right-from-bracket me-2"></i> Logout
</button>
</form>
</li>

</ul>
</div>

</div>
</div>
</nav>

<!-- ================= LAYOUT ================= -->
<div class="d-flex">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

<div class="sidebar-header">
<i class="fas fa-university fa-lg"></i>
<h6 class="mt-2 text-white">Admin Panel</h6>
<small>UM Metro</small>
</div>

<div class="user-box">

@if(Auth::guard('operator')->user()->foto)
<img src="{{ asset('storage/' . Auth::guard('operator')->user()->foto) }}"
class="user-avatar">
@else
<img src="https://ui-avatars.com/api/?name={{ Auth::guard('operator')->user()->username }}"
class="user-avatar">
@endif

<div>
<strong class="text-white">
{{ Auth::guard('operator')->user()->username }}
</strong><br>
<small class="text-light">Online</small>
</div>
</div>

<ul class="nav flex-column mt-2">

<li class="nav-item">
<a href="{{ route('admin.dashboard') }}"
class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
<i class="fas fa-home"></i> Dashboard
</a>
</li>

{{-- <li class="nav-item">
<a href="{{ route('admin.profil') }}"
class="nav-link {{ request()->routeIs('admin.profil') ? 'active' : '' }}">
<i class="fas fa-user"></i> Profil
</a>
</li> --}}

<li class="nav-item">
<a href="{{ route('admin.pegawai.index') }}"
class="nav-link {{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}">
<i class="fas fa-users"></i> Data Pegawai
</a>
</li>

<li class="nav-item">
<a href="{{ route('admin.dinas.index') }}"
class="nav-link {{ request()->routeIs('admin.dinas.*') ? 'active' : '' }}">
<i class="fas fa-plane"></i> Pengajuan Dinas
</a>
</li>

<li class="nav-item">
<a href="{{ route('admin.absensi.index') }}"
class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
<i class="fas fa-clock"></i> Absensi Dinas
</a>
</li>

<li class="nav-item">
<a href="{{ route('admin.laporan.dinas') }}"
class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
<i class="fas fa-file-alt"></i> Laporan
</a>
</li>

</ul>
</aside>

<!-- CONTENT -->
<main class="content">
@yield('content')
</main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('toggleSidebar').onclick = () => {
document.getElementById('sidebar').classList.toggle('show');
};
</script>

</body>
</html>