<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\DinasLuar;
use App\Models\Notification;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ================= ADMIN =================
        View::composer('layouts.admin', function ($view) {

            $notif = DinasLuar::with('pegawai')
                        ->where('status', 'pending')
                        ->latest()
                        ->get();

            $view->with([
                'jumlahNotif' => $notif->count(),
                'dataNotif'   => $notif
            ]);
        });


        // ================= PEGAWAI =================
        View::composer('layouts.pegawai', function ($view) {

            if (Auth::check()) {

                $notifikasi = Notification::where('user_id', Auth::id())
                    ->latest()
                    ->get();

                $view->with([
                    'jumlahNotif' => $notifikasi->where('is_read', 0)->count(),
                    'notifikasi'  => $notifikasi
                ]);
            }
        });
    }
}
