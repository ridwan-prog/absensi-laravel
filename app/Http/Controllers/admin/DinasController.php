<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DinasLuar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class DinasController extends Controller
{
    public function index()
    {
        $dinas = DinasLuar::with('pegawai')->latest()->get();
        return view('admin.dinas.index', compact('dinas'));
    }

    public function show($dinas_id)
    {
        $dinas = DinasLuar::with('pegawai')->findOrFail($dinas_id);
        return view('admin.dinas.show', compact('dinas'));
    }

    public function reject($dinas_id)
    {
        $dinas = DinasLuar::findOrFail($dinas_id);
        $dinas->update(['status' => 'ditolak']);

        return back()->with('success', 'Pengajuan ditolak');
    }

    public function edit($dinas_id)
    {
        $dinas = DinasLuar::findOrFail($dinas_id);
        return view('admin.dinas.edit', compact('dinas'));
    }

    public function update(Request $request, $dinas_id)
    {
        $request->validate([
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $dinas = DinasLuar::findOrFail($dinas_id);

        $dinas->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('admin.dinas.index')
            ->with('success', 'Koordinat berhasil diperbarui');
    }

    public function approve($dinas_id)
    {
        $dinas = DinasLuar::with('pegawai.user')->findOrFail($dinas_id);

        $dinas->update([
            'status' => 'disetujui',
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);

        Notification::create([
           'user_id' => $dinas->pegawai->user->user_id,
            'title'   => 'Pengajuan Dinas Disetujui',
            'message' => 'Pengajuan dinas Anda ke '.$dinas->tujuan.' telah disetujui',
        ]);

        return back()->with('success', 'Pengajuan disetujui');
    }
}