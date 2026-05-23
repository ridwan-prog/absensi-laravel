<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
class ProfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        return view('admin.profil.index', compact('user'));
    }

   public function update(Request $request)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $request->validate([
        'nama'  => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('foto')) {

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $path = $request->file('foto')->store('foto_profil', 'public');

        $user->foto = $path;
    }

    $user->nama  = $request->nama;
    $user->email = $request->email;
    $user->save();

    return back()->with('success', 'Profil berhasil diperbarui');
}
}