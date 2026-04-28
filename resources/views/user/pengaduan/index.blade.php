@extends('layouts.user')

@section('page-title', 'Pengaduan Saya')
@section('page-subtitle', 'Riwayat semua pengaduan yang telah Anda kirim')

@section('content')

{{-- Top Bar --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <p style="font-size:13px;color:#64748b;">
        Total: <strong style="color:#1e293b;">{{ $pengaduans->count() }}</strong> pengaduan
    </p>
    <a href="{{ route('user.pengaduan.create') }}"
       style="display:flex;align-items:center;gap:7px;padding:8px 16px;background:#134D5E;color:#fff;font-size:13px;font-weight:600;border-radius:8px;text-decoration:none;box-shadow:0 2px 6px rgba(19,77,94,0.2);">
        <svg style="width:13px;height:13px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Buat Pengaduan
    </a>
</div>

{{-- List --}}
@forelse($pengaduans as $p)
    @php
        $statusConfig = [
            'pending'  => ['bg'=>'#fffbeb','text'=>'#92400e','border'=>'#fcd34d','label'=>'Menunggu'],
            'diproses' => ['bg'=>'#eff6ff','text'=>'#1e40af','border'=>'#93c5fd','label'=>'Diproses'],
            'selesai'  => ['bg'=>'#f0fdf4','text'=>'#166534','border'=>'#86efac','label'=>'Selesai'],
        ];
        $s = $statusConfig[$p->status];
    @endphp

    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:12px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,0.04);transition:box-shadow 0.15s;"
         onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'"
         onmouseout="this.style.boxShadow='0 1px 4px rgba(0,0,0,0.04)'">
        <div style="padding:18px 20px;display:flex;align-items:flex-start;justify-content:space-between;gap:16px;">

            {{-- Info --}}
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                    <span style="font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;color:#94a3b8;background:#f1f5f9;padding:2px 8px;border-radius:99px;">
                        {{ ucfirst($p->kategori) }}
                    </span>
                    <span style="font-size:10px;color:#cbd5e1;">#{{ $p->id }}</span>
                </div>
                <p style="font-size:14px;font-weight:600;color:#1e293b;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $p->judul }}
                </p>
                <p style="font-size:12px;color:#64748b;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    {{ $p->isi }}
                </p>
                <p style="font-size:11px;color:#94a3b8;margin-top:8px;">
                    {{ $p->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            {{-- Status + Aksi --}}
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;flex-shrink:0;">
                <span style="font-size:11px;font-weight:600;padding:4px 12px;border-radius:99px;background:{{ $s['bg'] }};color:{{ $s['text'] }};border:1px solid {{ $s['border'] }};">
                    {{ $s['label'] }}
                </span>
                <a href="{{ route('user.pengaduan.show', $p) }}"
                   style="font-size:12px;color:#134D5E;font-weight:500;text-decoration:none;display:flex;align-items:center;gap:4px;"
                   onmouseover="this.style.color='#1a6b82'"
                   onmouseout="this.style.color='#134D5E'">
                    Lihat Detail
                    <svg style="width:12px;height:12px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

        </div>

        {{-- Balasan Admin (jika ada) --}}
        @if($p->balasan)
            <div style="border-top:1px solid #f1f5f9;padding:12px 20px;background:#f8fafc;display:flex;gap:10px;align-items:flex-start;">
                <div style="width:20px;height:20px;background:#134D5E;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                    <svg style="width:10px;height:10px;stroke:#78B280;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <div>
                    <p style="font-size:10px;font-weight:600;color:#134D5E;margin-bottom:2px;">Balasan Admin</p>
                    <p style="font-size:12px;color:#475569;line-height:1.5;">{{ $p->balasan }}</p>
                </div>
            </div>
        @endif
    </div>
@empty
    <div style="text-align:center;padding:60px 20px;background:#fff;border-radius:14px;border:1px solid #e2e8f0;">
        <svg style="width:48px;height:48px;stroke:#e2e8f0;margin:0 auto 12px;" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p style="font-size:14px;font-weight:600;color:#94a3b8;margin-bottom:4px;">Belum ada pengaduan</p>
        <p style="font-size:12px;color:#cbd5e1;margin-bottom:16px;">Pengaduan yang Anda kirim akan muncul di sini</p>
        <a href="{{ route('user.pengaduan.create') }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;background:#134D5E;color:#fff;font-size:13px;font-weight:600;border-radius:8px;text-decoration:none;">
            Buat Pengaduan Pertama
        </a>
    </div>
@endforelse

@endsection