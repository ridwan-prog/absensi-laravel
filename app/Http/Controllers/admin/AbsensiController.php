<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbsensiDinas;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $pegawai = Pegawai::all();

        $query = AbsensiDinas::with('dinas.pegawai');

        if ($request->tanggal) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->pegawai_id) {
            $query->whereHas('dinas', function ($q) use ($request) {
                $q->where('pegawai_id', $request->pegawai_id);
            });
        }

        $absensi = $query->latest()->get();

        return view('admin.absensi.index', compact('absensi', 'pegawai'));
    }
}
