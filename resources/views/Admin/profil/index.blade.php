@extends('layouts.admin')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-user me-2"></i> Profil Administrator
    </div>

    <div class="card-body">

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.profil.update') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf

            {{-- FOTO PROFIL --}}
            <div class="text-center mb-4">

                @if($user->foto)
                    <img src="{{ asset('storage/'.$user->foto) }}"
                         width="120"
                         height="120"
                         class="rounded-circle shadow"
                         style="object-fit:cover;">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ $user->username }}"
                         width="120"
                         height="120"
                         class="rounded-circle shadow">
                @endif

            </div>

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $user->nama) }}"
                       class="form-control"
                       required>
            </div>

            {{-- EMAIL --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="form-control"
                       required>
            </div>

            {{-- UPLOAD FOTO --}}
            <div class="mb-3">
                <label class="form-label">Foto Profil</label>
                <input type="file"
                       name="foto"
                       class="form-control">
                <small class="text-muted">
                    Format: JPG/PNG, maksimal 2MB
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>

        </form>

    </div>
</div>

@endsection