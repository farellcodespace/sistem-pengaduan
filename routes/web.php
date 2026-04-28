<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\UserController;

// Halaman utama → redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Setelah login → redirect sesuai role
Route::middleware('auth')->get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->name('dashboard');

// ─── ADMIN ROUTES ────────────────────────────────
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', function () {
        $total     = \App\Models\Pengaduan::count();
        $pending   = \App\Models\Pengaduan::where('status','pending')->count();
        $diproses  = \App\Models\Pengaduan::where('status','diproses')->count();
        $selesai   = \App\Models\Pengaduan::where('status','selesai')->count();
        return view('admin.dashboard', compact('total','pending','diproses','selesai'));
    })->name('dashboard');

    Route::get('/pengaduan', [PengaduanController::class, 'adminIndex'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'adminEdit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'adminUpdate'])->name('pengaduan.update');

    // ── User Management ──
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::patch('/users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// ─── USER ROUTES ─────────────────────────────────
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

    Route::get('/dashboard', function () {
        $pengaduans = \App\Models\Pengaduan::where('user_id', auth()->id())->latest()->take(5)->get();
        return view('user.dashboard', compact('pengaduans'));
    })->name('dashboard');

    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
});

require __DIR__.'/auth.php';