@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Edit User</h5>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('users.update',$user->id) }}">
@csrf
@method('PUT')

<label>Role</label>
<select name="role" class="form-control">
    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
    <option value="pegawai" {{ $user->role=='pegawai'?'selected':'' }}>Pegawai</option>
</select>

<label>Status Akun</label>
<select name="is_active" class="form-control mt-2">
    <option value="1" {{ $user->is_active ? 'selected':'' }}>Aktif</option>
    <option value="0" {{ !$user->is_active ? 'selected':'' }}>Nonaktif</option>
</select>

<button class="btn btn-primary mt-3">Simpan</button>
</form>

    </div>
</div>
@endsection
