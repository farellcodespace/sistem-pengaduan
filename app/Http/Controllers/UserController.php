<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Tampilkan semua user (bukan admin)
     */
    public function index()
    {
        $users = User::where('role', 'user')
                     ->latest()
                     ->get();

        $totalUser    = $users->count();
        $totalAktif   = $users->where('is_active', true)->count();
        $totalPending = $users->where('is_active', false)->count();

        return view('admin.users.index', compact(
            'users',
            'totalUser',
            'totalAktif',
            'totalPending'
        ));
    }

    /**
     * Aktifkan akun user
     */
    public function activate(User $user)
    {
        $user->update(['is_active' => true]);

        return back()->with('success', "Akun {$user->name} berhasil diaktifkan.");
    }

    /**
     * Nonaktifkan akun user
     */
    public function deactivate(User $user)
    {
        $user->update(['is_active' => false]);

        return back()->with('success', "Akun {$user->name} berhasil dinonaktifkan.");
    }

    /**
     * Hapus akun user beserta semua pengaduannya
     */
    public function destroy(User $user)
    {
        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$nama} berhasil dihapus.");
    }
}