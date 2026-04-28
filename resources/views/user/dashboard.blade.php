@extends('layouts.user')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang di portal pengaduan')

@section('content')

<div style="margin-bottom:6px;">
    <h1 style="font-size:20px;font-weight:700;color:#1e293b;">
        Halo, <span style="color:#134D5E;">{{ auth()->user()->name }}</span> 👋
    </h1>
    <p style="font-size:13px;color:#64748b;margin-top:3px;">
        {{ now()->format('l, d F Y') }}
    </p>
</div>

{{-- FIX: Banner CTA hanya muncul jika belum ada pengaduan --}}
@if($pengaduans->isEmpty())
    <div style="background:linear-gradient(135deg,#134D5E,#1a6b82);border-radius:14px;padding:24px 28px;margin-bottom:20px;margin-top:20px;">
        <h3 style="font-size:16px;font-weight:700;color:#fff;margin-bottom:6px;">Sampaikan Pengaduan Anda</h3>
        <p style="font-size:13px;color:rgba(255,255,255,0.7);margin-bottom:16px;">Pengaduan Anda akan diproses dan ditanggapi secepatnya.</p>
        <a href="{{ route('user.pengaduan.create') }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:9px 20px;background:#fff;color:#134D5E;font-size:13px;font-weight:700;border-radius:8px;text-decoration:none;box-shadow:0 2px 8px rgba(0,0,0,0.1);transition:all 0.15s;"
           onmouseover="this.style.background='#f0fdf4'"
           onmouseout="this.style.background='#fff'">
            <svg style="width:14px;height:14px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Buat Pengaduan Pertama
        </a>
    </div>
@else
    {{-- Statistik mini jika sudah ada pengaduan --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:20px;margin-bottom:20px;">
        @php
            $myPending  = $pengaduans->where('status','pending')->count();
            $myDiproses = $pengaduans->where('status','diproses')->count();
            $mySelesai  = $pengaduans->where('status','selesai')->count();
        @endphp
        <div style="background:#fff;border-radius:12px;padding:14px 16px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
            <p style="font-size:10px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Pending</p>
            <p style="font-size:24px;font-weight:700;color:#92400e;">{{ $myPending }}</p>
        </div>
        <div style="background:#fff;border-radius:12px;padding:14px 16px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
            <p style="font-size:10px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Diproses</p>
            <p style="font-size:24px;font-weight:700;color:#1e40af;">{{ $myDiproses }}</p>
        </div>
        <div style="background:#fff;border-radius:12px;padding:14px 16px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
            <p style="font-size:10px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">Selesai</p>
            <p style="font-size:24px;font-weight:700;color:#166534;">{{ $mySelesai }}</p>
        </div>
    </div>
@endif

{{-- Daftar Pengaduan Terbaru --}}
<div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 1px 4px rgba(0,0,0,0.04);overflow:hidden;">
    <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
        <p style="font-size:13px;font-weight:700;color:#1e293b;">Pengaduan Terbaru</p>
        @if($pengaduans->isNotEmpty())
            <a href="{{ route('user.pengaduan.index') }}"
               style="font-size:12px;color:#134D5E;font-weight:600;text-decoration:none;">
                Lihat semua →
            </a>
        @endif
    </div>

    @forelse($pengaduans as $p)
    @php
        $badge = [
            'pending'  => ['bg'=>'#fffbeb','text'=>'#92400e','label'=>'Pending'],
            'diproses' => ['bg'=>'#eff6ff','text'=>'#1e40af','label'=>'Diproses'],
            'selesai'  => ['bg'=>'#f0fdf4','text'=>'#166534','label'=>'Selesai'],
        ];
        $b = $badge[$p->status];
    @endphp
    <a href="{{ route('user.pengaduan.show', $p) }}"
       style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid #f8fafc;text-decoration:none;transition:background 0.1s;"
       onmouseover="this.style.background='#f8fafc'"
       onmouseout="this.style.background='transparent'">
        <div style="min-width:0;flex:1;">
            <p style="font-size:13px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                {{ $p->judul }}
            </p>
            <p style="font-size:11px;color:#94a3b8;margin-top:2px;">
                {{ $p->created_at->format('d M Y, H:i') }}
            </p>
        </div>
        <span style="flex-shrink:0;margin-left:12px;font-size:11px;font-weight:600;padding:3px 10px;border-radius:99px;background:{{ $b['bg'] }};color:{{ $b['text'] }};">
            {{ $b['label'] }}
        </span>
    </a>
    @empty
    <div style="padding:40px;text-align:center;">
        <svg style="width:36px;height:36px;stroke:#e2e8f0;margin:0 auto 10px;" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p style="font-size:13px;color:#94a3b8;">Belum ada pengaduan</p>
    </div>
    @endforelse
</div>

@endsection