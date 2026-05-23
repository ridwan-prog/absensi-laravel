<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('user')->get();
        return view('admin.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'nip' => 'required|unique:pegawai,nip',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name' => $request->nama,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    Pegawai::create([
          'user_id' => $user->user_id,
        'nip' => $request->nip,
        'nama' => $request->nama,
        'jabatan' => $request->jabatan,
        'unit' => $request->unit,
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat
    ]);

    return redirect()->route('admin.pegawai.index')
        ->with('success', 'Pegawai berhasil ditambahkan');
}
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $pegawai->update($request->all());

        return redirect()->route('admin.pegawai.index')->with('success', 'Pegawai berhasil diupdate');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->user()->delete();
        $pegawai->delete();

        return back()->with('success', 'Pegawai berhasil dihapus');
    }
}
