<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // 🔴 INI TEMPAT update()
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'role' => $request->role,
            'is_active' => $request->is_active
        ]);

        return redirect()->route('users.index')
            ->with('success','User berhasil diperbarui');
    }
}
