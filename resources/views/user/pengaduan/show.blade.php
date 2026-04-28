@extends('layouts.user')

@section('page-title', 'Detail Pengaduan')
@section('page-subtitle')
    Informasi lengkap pengaduan #{{ $pengaduan->id }}
@endsection

@section('content')
@php
    $statusConfig = [
        'pending'  => ['bg'=>'#fffbeb','text'=>'#92400e','border'=>'#fcd34d','label'=>'Menunggu Tindakan','icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        'diproses' => ['bg'=>'#eff6ff','text'=>'#1e40af','border'=>'#93c5fd','label'=>'Sedang Diproses','icon'=>'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
        'selesai'  => ['bg'=>'#f0fdf4','text'=>'#166534','border'=>'#86efac','label'=>'Selesai Ditangani','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
    $s = $statusConfig[$pengaduan->status];
@endphp

<div style="max-width:720px;margin:0 auto;">

    {{-- Back --}}
    <a href="{{ route('user.pengaduan.index') }}"
       style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#64748b;text-decoration:none;margin-bottom:20px;font-weight:500;"
       onmouseover="this.style.color='#134D5E'"
       onmouseout="this.style.color='#64748b'">
        <svg style="width:14px;height:14px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar
    </a>

    {{-- Status Banner --}}
    <div style="background:{{ $s['bg'] }};border:1px solid {{ $s['border'] }};border-radius:12px;padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;gap:10px;">
        <svg style="width:18px;height:18px;stroke:{{ $s['text'] }};flex-shrink:0;" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/>
        </svg>
        <div>
            <p style="font-size:12px;font-weight:700;color:{{ $s['text'] }};">Status: {{ $s['label'] }}</p>
            <p style="font-size:11px;color:{{ $s['text'] }};opacity:0.7;margin-top:1px;">
                Dikirim {{ $pengaduan->created_at->diffForHumans() }} · {{ $pengaduan->created_at->format('d M Y, H:i') }}
            </p>
        </div>
    </div>

    {{-- Main Card --}}
    <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 1px 6px rgba(0,0,0,0.04);overflow:hidden;margin-bottom:16px;">
        <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span style="font-size:10px;font-weight:600;text-transform:uppercase;color:#94a3b8;background:#f1f5f9;padding:2px 8px;border-radius:99px;">
                    {{ ucfirst($pengaduan->kategori) }}
                </span>
                <span style="font-size:10px;color:#cbd5e1;">#{{ $pengaduan->id }}</span>
            </div>
            <h2 style="font-size:17px;font-weight:700;color:#1e293b;line-height:1.4;">{{ $pengaduan->judul }}</h2>
        </div>
        <div style="padding:20px 24px;">
            <p style="font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;">Isi Pengaduan</p>
            <p style="font-size:13px;color:#475569;line-height:1.8;white-space:pre-wrap;">{{ $pengaduan->isi }}</p>
        </div>

        {{-- Foto --}}
        @if($pengaduan->foto)
            <div style="padding:0 24px 20px;">
                <p style="font-size:12px;font-weight:600;color:#374151;margin-bottom:8px;">Foto Bukti</p>
                <img src="{{ asset('storage/'.$pengaduan->foto) }}"
                     alt="Foto bukti"
                     style="max-width:100%;border-radius:10px;border:1px solid #e2e8f0;">
            </div>
        @endif
    </div>

    {{-- Balasan Admin --}}
    @if($pengaduan->balasan)
        <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 1px 6px rgba(0,0,0,0.04);overflow:hidden;">
            <div style="padding:16px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:10px;">
                <div style="width:28px;height:28px;background:#134D5E;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <svg style="width:13px;height:13px;stroke:#78B280;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <p style="font-size:13px;font-weight:700;color:#1e293b;">Balasan dari Admin</p>
            </div>
            <div style="padding:18px 24px;">
                <p style="font-size:13px;color:#475569;line-height:1.8;">{{ $pengaduan->balasan }}</p>
            </div>
        </div>
    @else
        <div style="text-align:center;padding:24px;background:#fff;border-radius:14px;border:1px dashed #e2e8f0;">
            <p style="font-size:12px;color:#94a3b8;">Belum ada balasan dari admin. Harap bersabar.</p>
        </div>
    @endif

</div>
@endsection