<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DinasLuar;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        $totalPegawai = User::where('is_active', 1)->count();

        $dinasAktif = DinasLuar::where('status', 'approved')
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->count();

        $pengajuan = DinasLuar::where('status', 'pending')->count();

        $selesai = DinasLuar::where('status', 'selesai')->count();

        $onlineUsers = User::where('last_seen', '>=', now()->subMinutes(5))->get();

        // 🔔 NOTIFIKASI (INI HARUS DI ATAS RETURN)
        $dataNotif = DinasLuar::with('pegawai')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $jumlahNotif = $dataNotif->count();

        return view('admin.dashboard', compact(
            'users',
            'onlineUsers',
            'totalPegawai',
            'dinasAktif',
            'pengajuan',
            'selesai',
            'dataNotif',
            'jumlahNotif'
        ));
    }
}