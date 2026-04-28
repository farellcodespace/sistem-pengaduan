<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // ═══════════════════════════════════════════
    // USER — Lihat daftar pengaduan milik sendiri
    // ═══════════════════════════════════════════
    public function index()
    {
        $pengaduans = Pengaduan::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('user.pengaduan.index', compact('pengaduans'));
    }

    // ═══════════════════════════════════════════
    // USER — Form buat pengaduan baru
    // ═══════════════════════════════════════════
    public function create()
    {
        return view('user.pengaduan.create');
    }

    // ═══════════════════════════════════════════
    // USER — Simpan pengaduan baru
    // ═══════════════════════════════════════════
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|min:5|max:255',
            'isi'          => 'required|min:10',
            'kategori'     => 'required',
            'foto'         => 'nullable|image|max:2048',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id'      => Auth::id(),
            'judul'        => $request->judul,
            'isi'          => $request->isi,
            'kategori'     => $request->kategori,
            'foto'         => $fotoPath,
            'is_anonymous' => $request->boolean('is_anonymous'),
        ]);

        return redirect()->route('user.pengaduan.index')
                         ->with('success', 'Pengaduan berhasil dikirim! Kami akan segera menindaklanjutinya.');
    }

    // ═══════════════════════════════════════════
    // USER — Lihat detail pengaduan milik sendiri
    // ═══════════════════════════════════════════
    public function show(Pengaduan $pengaduan)
    {
        // Pastikan user hanya bisa lihat pengaduannya sendiri
        if ($pengaduan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        return view('user.pengaduan.show', compact('pengaduan'));
    }

    // ═══════════════════════════════════════════
    // ADMIN — Lihat semua pengaduan + filter status
    // ═══════════════════════════════════════════
    public function adminIndex(Request $request)
    {
        $query = Pengaduan::with('user')->latest();

        // FIX: Filter berdasarkan status dari URL query string
        $statusFilter = $request->query('status');
        if ($statusFilter && $statusFilter !== 'semua') {
            // Validasi nilai status agar aman
            if (in_array($statusFilter, ['pending', 'diproses', 'selesai'])) {
                $query->where('status', $statusFilter);
            }
        }

        $pengaduans   = $query->get();
        $activeFilter = $statusFilter ?? 'semua';

        // Hitung total per status untuk badge di tombol filter
        $countAll      = Pengaduan::count();
        $countPending  = Pengaduan::where('status', 'pending')->count();
        $countDiproses = Pengaduan::where('status', 'diproses')->count();
        $countSelesai  = Pengaduan::where('status', 'selesai')->count();

        return view('admin.pengaduan.index', compact(
            'pengaduans',
            'activeFilter',
            'countAll',
            'countPending',
            'countDiproses',
            'countSelesai'
        ));
    }

    // ═══════════════════════════════════════════
    // ADMIN — Form update status & balasan
    // ═══════════════════════════════════════════
    public function adminEdit(Pengaduan $pengaduan)
    {
        // FIX: Tolak akses edit jika pengaduan sudah selesai
        if ($pengaduan->status === 'selesai') {
            return redirect()->route('admin.pengaduan.index')
                             ->with('error', 'Pengaduan yang sudah selesai tidak dapat diubah.');
        }

        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    // ═══════════════════════════════════════════
    // ADMIN — Simpan update status & balasan
    // ═══════════════════════════════════════════
    public function adminUpdate(Request $request, Pengaduan $pengaduan)
    {
        // FIX LAPIS 2: Proteksi di controller — wajib ada meski view sudah dikunci
        if ($pengaduan->status === 'selesai') {
            return back()->with('error', 'Pengaduan yang sudah selesai tidak dapat diubah.');
        }

        $request->validate([
            'status'  => 'required|in:pending,diproses,selesai',
            'balasan' => 'nullable|string|max:1000',
        ]);

        // Tentukan resolved_at — diisi saat status jadi 'selesai', dikosongkan jika bukan
        $resolvedAt = null;
        if ($request->status === 'selesai') {
            $resolvedAt = now();
        }

        $pengaduan->update([
            'status'      => $request->status,
            'balasan'     => $request->balasan,
            'resolved_at' => $resolvedAt,
        ]);

        $pesanStatus = [
            'pending'  => 'Status dikembalikan ke Pending.',
            'diproses' => 'Pengaduan sedang diproses.',
            'selesai'  => 'Pengaduan berhasil diselesaikan!',
        ];

        return redirect()->route('admin.pengaduan.index')
                         ->with('success', $pesanStatus[$request->status]);
    }
}