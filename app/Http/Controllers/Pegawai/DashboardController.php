<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     return view('pegawai.dashboard');
    // }

     public function index()
    {
        // Ambil 5 notifikasi terbaru milik user yang login
        $notifikasi = Notification::where('user_id', Auth::id())
                        ->latest()
                        ->take(5)
                        ->get();

        // Hitung jumlah notifikasi yang belum dibaca
        $jumlahNotif = Notification::where('user_id', Auth::id())
                        ->where('is_read', false)
                        ->count();

        return view('pegawai.dashboard', compact('notifikasi', 'jumlahNotif'));
    }
}
