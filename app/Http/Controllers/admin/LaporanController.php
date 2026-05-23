<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DinasLuar;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $pegawai = Pegawai::all();

        $query = DinasLuar::with(['pegawai', 'absensi']);

        if ($request->pegawai_id) {
            $query->where('pegawai_id', $request->pegawai_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->tanggal_mulai && $request->tanggal_selesai) {
            $query->whereBetween('tanggal_mulai', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ]);
        }

        $dinas = $query->latest()->get();

        return view('admin.laporan.dinas', compact('dinas', 'pegawai'));
    }

    public function pdf(Request $request)
{
    $query = DinasLuar::with(['pegawai', 'absensi']);

    if ($request->pegawai_id) {
        $query->where('pegawai_id', $request->pegawai_id);
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->tanggal_mulai && $request->tanggal_selesai) {
        $query->whereBetween('tanggal_mulai', [
            $request->tanggal_mulai,
            $request->tanggal_selesai
        ]);
    }

    $dinas = $query->get();

    $pdf = Pdf::loadView('admin.laporan.dinas_pdf', compact('dinas'))
              ->setPaper('A4', 'landscape');

    return $pdf->download('laporan-dinas-luar.pdf');
}
}
