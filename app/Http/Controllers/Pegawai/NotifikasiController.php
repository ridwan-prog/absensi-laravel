<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function baca($id)
{
    $notif = Notification::where('notification_id', $id)
                ->where('user_id', Auth::id())
                ->first();

    if ($notif) {
        $notif->update(['is_read' => 1]);
    }

    return back();
}
}
