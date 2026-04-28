@extends('layouts.admin')

@section('page-title', 'Manajemen Pengguna')

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;gap:16px;flex-wrap:wrap;">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#111827;">Manajemen Pengguna</h1>
        <p style="font-size:13px;color:#6b7280;margin-top:2px;">Kelola akun dan status aktivasi pengguna</p>
    </div>

    {{-- Statistik Mini --}}
    <div style="display:flex;gap:8px;">
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:10px 16px;text-align:center;min-width:80px;">
            <p style="font-size:20px;font-weight:700;color:#111827;">{{ $totalUser }}</p>
            <p style="font-size:10px;color:#6b7280;text-transform:uppercase;letter-spacing:0.05em;">Total</p>
        </div>
        <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:10px;padding:10px 16px;text-align:center;min-width:80px;">
            <p style="font-size:20px;font-weight:700;color:#166534;">{{ $totalAktif }}</p>
            <p style="font-size:10px;color:#166534;text-transform:uppercase;letter-spacing:0.05em;">Aktif</p>
        </div>
        <div style="background:#fffbeb;border:1px solid #fcd34d;border-radius:10px;padding:10px 16px;text-align:center;min-width:80px;">
            <p style="font-size:20px;font-weight:700;color:#92400e;">{{ $totalPending }}</p>
            <p style="font-size:10px;color:#92400e;text-transform:uppercase;letter-spacing:0.05em;">Pending</p>
        </div>
    </div>
</div>

{{-- Tabel User --}}
<div style="background:#fff;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,0.04);overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">#</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Pengguna</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Email</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Pengaduan</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Status</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Daftar</th>
                <th style="padding:11px 16px;text-align:center;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr style="border-bottom:1px solid #f3f4f6;transition:background 0.1s;"
                onmouseover="this.style.background='#f9fafb'"
                onmouseout="this.style.background='transparent'">

                {{-- No --}}
                <td style="padding:14px 16px;font-size:12px;color:#9ca3af;font-weight:600;">
                    {{ $loop->iteration }}
                </td>

                {{-- Nama --}}
                <td style="padding:14px 16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:32px;height:32px;border-radius:50%;
                            background:{{ $user->is_active ? '#e8f4f7' : '#f3f4f6' }};
                            color:{{ $user->is_active ? '#134D5E' : '#9ca3af' }};
                            display:flex;align-items:center;justify-content:center;
                            font-size:12px;font-weight:700;flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p style="font-size:13px;font-weight:600;color:#111827;">{{ $user->name }}</p>
                            <p style="font-size:10px;color:#9ca3af;">User</p>
                        </div>
                    </div>
                </td>

                {{-- Email --}}
                <td style="padding:14px 16px;font-size:12px;color:#6b7280;">
                    {{ $user->email }}
                </td>

                {{-- Jumlah Pengaduan --}}
                <td style="padding:14px 16px;">
                    <span style="font-size:12px;font-weight:600;color:#134D5E;background:#e8f4f7;padding:3px 10px;border-radius:99px;">
                        {{ $user->pengaduans->count() }} pengaduan
                    </span>
                </td>

                {{-- Status Aktif --}}
                <td style="padding:14px 16px;">
                    @if($user->is_active)
                        <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;padding:4px 10px;border-radius:99px;background:#f0fdf4;color:#166534;border:1px solid #86efac;">
                            <span style="width:6px;height:6px;border-radius:50%;background:#22c55e;display:inline-block;"></span>
                            Aktif
                        </span>
                    @else
                        <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;padding:4px 10px;border-radius:99px;background:#fffbeb;color:#92400e;border:1px solid #fcd34d;">
                            <span style="width:6px;height:6px;border-radius:50%;background:#f59e0b;display:inline-block;"></span>
                            Menunggu Aktivasi
                        </span>
                    @endif
                </td>

                {{-- Tanggal Daftar --}}
                <td style="padding:14px 16px;">
                    <span style="font-size:12px;color:#6b7280;">{{ $user->created_at->format('d M Y') }}</span><br>
                    <span style="font-size:11px;color:#9ca3af;">{{ $user->created_at->format('H:i') }}</span>
                </td>

                {{-- Tombol Aksi --}}
                <td style="padding:14px 16px;">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px;">

                        @if($user->is_active)
                            {{-- Tombol Nonaktifkan --}}
                            <form method="POST" action="{{ route('admin.users.deactivate', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    onclick="return confirm('Nonaktifkan akun {{ $user->name }}?')"
                                    style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#fffbeb;color:#92400e;font-size:11px;font-weight:600;border:1px solid #fcd34d;border-radius:7px;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.15s;"
                                    onmouseover="this.style.background='#fef3c7'"
                                    onmouseout="this.style.background='#fffbeb'">
                                    <svg style="width:11px;height:11px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                    </svg>
                                    Nonaktifkan
                                </button>
                            </form>
                        @else
                            {{-- Tombol Aktifkan --}}
                            <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;background:#134D5E;color:#fff;font-size:11px;font-weight:600;border:none;border-radius:7px;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.15s;box-shadow:0 1px 4px rgba(19,77,94,0.2);"
                                    onmouseover="this.style.background='#1a6b82'"
                                    onmouseout="this.style.background='#134D5E'">
                                    <svg style="width:11px;height:11px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Aktifkan
                                </button>
                            </form>
                        @endif

                        {{-- Tombol Hapus --}}
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Hapus akun {{ $user->name }}? Semua pengaduannya juga akan terhapus!')"
                                style="display:inline-flex;align-items:center;gap:5px;padding:6px 10px;background:#fff5f5;color:#dc2626;font-size:11px;font-weight:600;border:1px solid #fecaca;border-radius:7px;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.15s;"
                                onmouseover="this.style.background='#fee2e2'"
                                onmouseout="this.style.background='#fff5f5'">
                                <svg style="width:11px;height:11px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:56px;text-align:center;">
                    <svg style="width:40px;height:40px;stroke:#e5e7eb;margin:0 auto 10px;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <p style="font-size:13px;font-weight:500;color:#9ca3af;">Belum ada pengguna terdaftar</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection