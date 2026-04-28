@extends('layouts.admin')

@section('page-title', 'Tindak Lanjut Pengaduan')

@section('content')
@php
    $statusConfig = [
        'pending'  => ['bg'=>'#fffbeb','text'=>'#92400e','border'=>'#fcd34d','label'=>'Menunggu'],
        'diproses' => ['bg'=>'#eff6ff','text'=>'#1e40af','border'=>'#93c5fd','label'=>'Diproses'],
        'selesai'  => ['bg'=>'#f0fdf4','text'=>'#166534','border'=>'#86efac','label'=>'Selesai'],
    ];
    $s = $statusConfig[$pengaduan->status];
@endphp

{{-- Back --}}
<a href="{{ route('admin.pengaduan.index') }}"
   style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#6b7280;text-decoration:none;margin-bottom:22px;font-weight:500;"
   onmouseover="this.style.color='#134D5E'"
   onmouseout="this.style.color='#6b7280'">
    <svg style="width:14px;height:14px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Kembali ke Daftar
</a>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">

    {{-- Kiri: Detail Pengaduan --}}
    <div>
        <div style="background:#fff;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,0.04);overflow:hidden;margin-bottom:16px;">
            <div style="padding:18px 22px;border-bottom:1px solid #f3f4f6;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                    <span style="font-size:10px;font-weight:600;color:#94a3b8;background:#f1f5f9;padding:2px 8px;border-radius:99px;text-transform:uppercase;">
                        {{ ucfirst($pengaduan->kategori) }}
                    </span>
                    <span style="font-size:10px;color:#d1d5db;">#{{ $pengaduan->id }}</span>
                    <span style="font-size:11px;font-weight:600;padding:3px 10px;border-radius:99px;background:{{ $s['bg'] }};color:{{ $s['text'] }};border:1px solid {{ $s['border'] }};">
                        {{ $s['label'] }}
                    </span>
                </div>
                <h2 style="font-size:16px;font-weight:700;color:#111827;line-height:1.4;">{{ $pengaduan->judul }}</h2>
            </div>
            <div style="padding:18px 22px;">
                <p style="font-size:11px;font-weight:600;color:#374151;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em;">Isi Pengaduan</p>
                <p style="font-size:13px;color:#475569;line-height:1.8;white-space:pre-wrap;">{{ $pengaduan->isi }}</p>
            </div>
            @if($pengaduan->foto)
                <div style="padding:0 22px 18px;">
                    <p style="font-size:11px;font-weight:600;color:#374151;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em;">Foto Bukti</p>
                    <img src="{{ asset('storage/'.$pengaduan->foto) }}" style="max-width:100%;border-radius:10px;border:1px solid #e5e7eb;">
                </div>
            @endif
        </div>

        {{-- Info Pelapor --}}
        <div style="background:#fff;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,0.04);padding:18px 22px;">
            <p style="font-size:11px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:12px;">Informasi Pelapor</p>
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:36px;height:36px;background:#e8f4f7;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#134D5E;">
                    {{ strtoupper(substr($pengaduan->user->name, 0, 1)) }}
                </div>
                <div>
                    <p style="font-size:13px;font-weight:600;color:#111827;">{{ $pengaduan->user->name }}</p>
                    <p style="font-size:12px;color:#6b7280;">{{ $pengaduan->user->email }}</p>
                    <p style="font-size:11px;color:#9ca3af;margin-top:2px;">Dikirim {{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Kanan: Form Update --}}
    <div style="background:#fff;border-radius:14px;border:1px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,0.04);overflow:hidden;position:sticky;top:80px;">
        <div style="padding:16px 20px;border-bottom:1px solid #f3f4f6;background:#f9fafb;">
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:28px;height:28px;background:#134D5E;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                    <svg style="width:13px;height:13px;stroke:#78B280;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p style="font-size:13px;font-weight:700;color:#111827;">Tindak Lanjut</p>
                    <p style="font-size:11px;color:#9ca3af;">Update status & berikan balasan</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan) }}" style="padding:20px;">
            @csrf
            @method('PUT')

            {{-- Status --}}
            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:8px;">
                    Update Status <span style="color:#ef4444;">*</span>
                </label>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @foreach(['pending'=>['label'=>'Menunggu','desc'=>'Belum ditangani','color'=>'#92400e','bg'=>'#fffbeb','border'=>'#fcd34d'],
                               'diproses'=>['label'=>'Diproses','desc'=>'Sedang ditangani','color'=>'#1e40af','bg'=>'#eff6ff','border'=>'#93c5fd'],
                               'selesai'=>['label'=>'Selesai','desc'=>'Sudah ditangani','color'=>'#166534','bg'=>'#f0fdf4','border'=>'#86efac']] as $val => $cfg)
                        <label style="display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:9px;cursor:pointer;border:1.5px solid {{ $pengaduan->status == $val ? $cfg['border'] : '#e5e7eb' }};background:{{ $pengaduan->status == $val ? $cfg['bg'] : '#fff' }};transition:all 0.15s;">
                            <input type="radio" name="status" value="{{ $val }}" {{ $pengaduan->status == $val ? 'checked' : '' }}
                                   style="accent-color:#134D5E;width:15px;height:15px;flex-shrink:0;">
                            <div>
                                <p style="font-size:12px;font-weight:600;color:{{ $cfg['color'] }};">{{ $cfg['label'] }}</p>
                                <p style="font-size:10px;color:#94a3b8;">{{ $cfg['desc'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('status')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Balasan --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;">
                    Balasan / Tanggapan
                    <span style="font-weight:400;color:#9ca3af;">(opsional)</span>
                </label>
                <textarea name="balasan" rows="4"
                    placeholder="Tuliskan tanggapan atau informasi untuk pelapor..."
                    style="width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px;color:#374151;font-family:'Inter',sans-serif;outline:none;resize:vertical;line-height:1.6;background:#fafafa;"
                    onfocus="this.style.borderColor='#134D5E';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e5e7eb';this.style.background='#fafafa'">{{ old('balasan', $pengaduan->balasan) }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit"
                style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:11px;background:#134D5E;color:#fff;font-size:13px;font-weight:600;border:none;border-radius:9px;cursor:pointer;font-family:'Inter',sans-serif;box-shadow:0 2px 8px rgba(19,77,94,0.25);transition:all 0.15s;"
                onmouseover="this.style.background='#1a6b82'"
                onmouseout="this.style.background='#134D5E'">
                <svg style="width:14px;height:14px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Simpan Perubahan
            </button>
        </form>
    </div>

</div>
@endsection