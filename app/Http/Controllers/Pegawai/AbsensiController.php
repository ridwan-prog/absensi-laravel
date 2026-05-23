<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AbsensiDinas;
use App\Models\DinasLuar;
use App\Models\Pegawai;

class AbsensiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::where('user_id', Auth::id())->first();

        if (!$pegawai) {
            abort(403, 'Data pegawai belum lengkap');
        }

        $today = now()->toDateString();

        // ✅ FIX: simpan ke variabel
        $dinasAktif = DinasLuar::where('pegawai_id', $pegawai->pegawai_id)
            ->where('status', 'disetujui')
            ->whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        return view('pegawai.absensi.index', compact('dinasAktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dinas_id'  => 'required|exists:dinas_luar,dinas_id',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $pegawai = Pegawai::where('user_id', Auth::id())->first();

        if (!$pegawai) {
            abort(403, 'Data pegawai belum lengkap');
        }

        // ✅ FIX ambil dinas
        $dinas = DinasLuar::where('dinas_id', $request->dinas_id)->firstOrFail();

        // ✅ FIX cek kepemilikan
        if ($dinas->pegawai_id !== $pegawai->pegawai_id) {
            abort(403, 'Anda tidak berhak mengakses dinas ini');
        }

        // ✅ cek status
        if ($dinas->status !== 'disetujui') {
            return back()->with('error', 'Dinas belum disetujui');
        }

        $today = now()->toDateString();

        // ✅ cek tanggal aktif
        if ($today < $dinas->tanggal_mulai || $today > $dinas->tanggal_selesai) {
            return back()->with('error', 'Dinas tidak aktif hari ini');
        }

        // ✅ FIX: simpan ke variabel $cek
        $cek = AbsensiDinas::where('dinas_id', $dinas->dinas_id)
            ->where('tanggal_absen', $today)
            ->first();

        if ($cek) {
            return back()->with('error', 'Anda sudah absen hari ini');
        }

        // ✅ cek koordinat
        if (!$dinas->latitude || !$dinas->longitude) {
            return back()->with('error', 'Koordinat lokasi dinas belum diatur admin');
        }

        // radius 100 meter
        $radius = 100;

        $jarak = $this->hitungJarak(
            $request->latitude,
            $request->longitude,
            $dinas->latitude,
            $dinas->longitude
        );

        if ($jarak > $radius) {
            return back()->with(
                'error',
                'Anda berada di luar radius lokasi dinas (' . round($jarak) . ' meter)'
            );
        }

        // ✅ FIX TOTAL INSERT
        AbsensiDinas::create([
            'dinas_id'      => $dinas->dinas_id, // 🔥 FIX
            'waktu_absen'   => now(),
            'tanggal_absen' => $today,
            'status_absen'  => 'hadir',
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
        ]);

        return back()->with('success', 'Absensi berhasil');
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}