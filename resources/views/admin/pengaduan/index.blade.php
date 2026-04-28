@extends('layouts.admin')

@section('page-title', 'Semua Pengaduan')

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;gap:16px;">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#111827;">Manajemen Pengaduan</h1>
        <p style="font-size:13px;color:#6b7280;margin-top:2px;">
            Menampilkan <strong style="color:#111827;">{{ $pengaduans->count() }}</strong>
            pengaduan
            @if($activeFilter !== 'semua')
                dengan status <strong style="color:#134D5E;">{{ ucfirst($activeFilter) }}</strong>
            @endif
        </p>
    </div>

    {{-- Filter Tombol -- FIX: sekarang benar-benar filter data --}}
    <div style="display:flex;gap:6px;flex-wrap:wrap;">
        @php
        $filters = [
            'semua'    => ['label' => 'Semua',    'count' => $countAll,      'color' => '#134D5E'],
            'pending'  => ['label' => 'Pending',  'count' => $countPending,  'color' => '#92400e'],
            'diproses' => ['label' => 'Diproses', 'count' => $countDiproses, 'color' => '#1e40af'],
            'selesai'  => ['label' => 'Selesai',  'count' => $countSelesai,  'color' => '#166534'],
        ];
        @endphp

        @foreach($filters as $key => $f)
            <a href="{{ route('admin.pengaduan.index', ['status' => $key]) }}"
               style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;border:1.5px solid;transition:all 0.15s;
               {{ $activeFilter === $key
                  ? 'background:#134D5E;color:#fff;border-color:#134D5E;box-shadow:0 2px 6px rgba(19,77,94,0.25);'
                  : 'background:#fff;color:#64748b;border-color:#e2e8f0;' }}">
                {{ $f['label'] }}
                <span style="font-size:10px;font-weight:700;padding:1px 6px;border-radius:99px;
                    {{ $activeFilter === $key ? 'background:rgba(255,255,255,0.2);color:#fff;' : 'background:#f1f5f9;color:#64748b;' }}">
                    {{ $f['count'] }}
                </span>
            </a>
        @endforeach
    </div>
</div>

{{-- Tabel --}}
<div style="background:#fff;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,0.04);overflow:hidden;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">#</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Pengaduan</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Pelapor</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Kategori</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Status</th>
                <th style="padding:11px 16px;text-align:left;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Tanggal</th>
                <th style="padding:11px 16px;text-align:center;font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.06em;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduans as $p)
            @php
                $statusConf = [
                    'pending'  => ['bg'=>'#fffbeb','text'=>'#92400e','border'=>'#fcd34d','label'=>'Menunggu'],
                    'diproses' => ['bg'=>'#eff6ff','text'=>'#1e40af','border'=>'#93c5fd','label'=>'Diproses'],
                    'selesai'  => ['bg'=>'#f0fdf4','text'=>'#166534','border'=>'#86efac','label'=>'Selesai'],
                ];
                $s = $statusConf[$p->status];
            @endphp
            <tr style="border-bottom:1px solid #f3f4f6;transition:background 0.1s;"
                onmouseover="this.style.background='#f9fafb'"
                onmouseout="this.style.background='transparent'">

                <td style="padding:14px 16px;font-size:12px;color:#9ca3af;font-weight:600;">#{{ $p->id }}</td>

                <td style="padding:14px 16px;max-width:220px;">
                    <p style="font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $p->judul }}
                    </p>
                    <p style="font-size:11px;color:#9ca3af;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ Str::limit($p->isi, 55) }}
                    </p>
                </td>

                <td style="padding:14px 16px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;flex-shrink:0;
                            {{ $p->is_anonymous ? 'background:#f1f5f9;color:#94a3b8;' : 'background:#e8f4f7;color:#134D5E;' }}">
                            {{ $p->is_anonymous ? '?' : strtoupper(substr($p->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <span style="font-size:12px;color:#374151;font-weight:500;">
                                {{-- FIX Anonim: tampilkan nama atau "Anonim" --}}
                                {{ $p->is_anonymous ? 'Anonim' : $p->user->name }}
                            </span>
                            @if($p->is_anonymous)
                                <span style="font-size:10px;color:#94a3b8;display:block;">Identitas disembunyikan</span>
                            @endif
                        </div>
                    </div>
                </td>

                <td style="padding:14px 16px;">
                    <span style="font-size:11px;font-weight:600;color:#64748b;background:#f1f5f9;padding:3px 10px;border-radius:99px;">
                        {{ ucfirst($p->kategori) }}
                    </span>
                </td>

                <td style="padding:14px 16px;">
                    <span style="font-size:11px;font-weight:600;padding:4px 10px;border-radius:99px;background:{{ $s['bg'] }};color:{{ $s['text'] }};border:1px solid {{ $s['border'] }};">
                        {{ $s['label'] }}
                    </span>
                </td>

                <td style="padding:14px 16px;">
                    <span style="font-size:12px;color:#6b7280;">{{ $p->created_at->format('d M Y') }}</span><br>
                    <span style="font-size:11px;color:#9ca3af;">{{ $p->created_at->format('H:i') }}</span>
                    {{-- Tampilkan waktu selesai jika ada --}}
                    @if($p->resolved_at)
                        <br><span style="font-size:10px;color:#78B280;">✓ Selesai {{ $p->resolved_at->format('d M Y') }}</span>
                    @endif
                </td>

                {{-- FIX: Tombol aksi dikunci jika status selesai --}}
                <td style="padding:14px 16px;text-align:center;">
                    @if($p->status === 'selesai')
                        {{-- LOCKED: Pengaduan selesai, tidak bisa diubah --}}
                        <div style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;background:#f0fdf4;color:#166534;font-size:12px;font-weight:600;border-radius:7px;border:1px solid #86efac;">
                            <svg style="width:12px;height:12px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Selesai
                        </div>
                    @else
                        <a href="{{ route('admin.pengaduan.edit', $p) }}"
                           style="display:inline-flex;align-items:center;gap:5px;padding:6px 14px;background:#134D5E;color:#fff;font-size:12px;font-weight:600;border-radius:7px;text-decoration:none;transition:background 0.15s;"
                           onmouseover="this.style.background='#1a6b82'"
                           onmouseout="this.style.background='#134D5E'">
                            <svg style="width:12px;height:12px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Tindak Lanjut
                        </a>
                    @endif
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding:56px;text-align:center;">
                    <svg style="width:40px;height:40px;stroke:#e5e7eb;margin:0 auto 10px;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p style="font-size:13px;font-weight:500;color:#9ca3af;">
                        @if($activeFilter !== 'semua')
                            Tidak ada pengaduan dengan status <strong>{{ ucfirst($activeFilter) }}</strong>
                        @else
                            Belum ada pengaduan masuk
                        @endif
                    </p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection