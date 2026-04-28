@extends('layouts.user')

@section('page-title', 'Buat Pengaduan')
@section('page-subtitle', 'Sampaikan pengaduan atau aspirasi Anda')

@section('content')
<div style="max-width:720px;margin:0 auto;">

    <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 1px 6px rgba(0,0,0,0.04);overflow:hidden;">

        {{-- Card Header --}}
        <div style="padding:20px 28px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:12px;">
            <div style="width:38px;height:38px;background:#e8f4f7;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg style="width:18px;height:18px;stroke:#134D5E;" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:14px;font-weight:700;color:#1e293b;">Form Pengaduan</p>
                <p style="font-size:12px;color:#94a3b8;margin-top:1px;">Isi semua field dengan jelas dan lengkap</p>
            </div>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('user.pengaduan.store') }}" enctype="multipart/form-data" style="padding:28px;">
            @csrf

            {{-- Judul --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;">
                    Judul Pengaduan <span style="color:#ef4444;">*</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul') }}"
                    placeholder="Contoh: Kerusakan fasilitas kelas 10A"
                    style="width:100%;padding:10px 14px;border:1.5px solid {{ $errors->has('judul') ? '#fca5a5' : '#e2e8f0' }};border-radius:8px;font-size:13px;color:#1e293b;font-family:'Inter',sans-serif;outline:none;background:#fafafa;"
                    onfocus="this.style.borderColor='#134D5E';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#fafafa'">
                @error('judul')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;">
                    Kategori <span style="color:#ef4444;">*</span>
                </label>
                <select name="kategori"
                    style="width:100%;padding:10px 14px;border:1.5px solid {{ $errors->has('kategori') ? '#fca5a5' : '#e2e8f0' }};border-radius:8px;font-size:13px;color:#1e293b;font-family:'Inter',sans-serif;outline:none;background:#fafafa;cursor:pointer;"
                    onfocus="this.style.borderColor='#134D5E';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#fafafa'">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(['Fasilitas','Akademik','Kebersihan','Keamanan','Pelayanan','Lainnya'] as $kat)
                        <option value="{{ strtolower($kat) }}" {{ old('kategori') == strtolower($kat) ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Isi Pengaduan --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;">
                    Isi Pengaduan <span style="color:#ef4444;">*</span>
                </label>
                <textarea name="isi" rows="5"
                    placeholder="Jelaskan pengaduan Anda secara detail. Sertakan lokasi, waktu kejadian, dan hal-hal yang perlu diketahui..."
                    style="width:100%;padding:10px 14px;border:1.5px solid {{ $errors->has('isi') ? '#fca5a5' : '#e2e8f0' }};border-radius:8px;font-size:13px;color:#1e293b;font-family:'Inter',sans-serif;outline:none;resize:vertical;background:#fafafa;line-height:1.6;"
                    onfocus="this.style.borderColor='#134D5E';this.style.background='#fff'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.background='#fafafa'">{{ old('isi') }}</textarea>
                @error('isi')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload Foto --}}
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:6px;">
                    Foto Bukti
                    <span style="font-weight:400;color:#94a3b8;">(opsional, maks. 2MB)</span>
                </label>
                <div style="border:2px dashed #e2e8f0;border-radius:10px;padding:18px;text-align:center;background:#fafafa;transition:border 0.15s;"
                     onmouseover="this.style.borderColor='#134D5E'"
                     onmouseout="this.style.borderColor='#e2e8f0'">
                    <svg style="width:26px;height:26px;stroke:#cbd5e1;margin:0 auto 6px;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p style="font-size:12px;color:#94a3b8;margin-bottom:6px;">Klik untuk memilih foto</p>
                    <input type="file" name="foto" accept="image/*" style="font-size:12px;color:#64748b;">
                </div>
                @error('foto')
                    <p style="font-size:11px;color:#ef4444;margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            {{-- FITUR BARU: Kirim secara Anonim --}}
            <div style="margin-bottom:28px;padding:16px;background:#f8fafc;border-radius:10px;border:1.5px solid #e2e8f0;">
                <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;">
                    <input type="checkbox" name="is_anonymous" value="1"
                           {{ old('is_anonymous') ? 'checked' : '' }}
                           style="width:16px;height:16px;accent-color:#134D5E;margin-top:2px;flex-shrink:0;cursor:pointer;">
                    <div>
                        <p style="font-size:13px;font-weight:600;color:#374151;margin-bottom:3px;">
                            Kirim secara Anonim
                        </p>
                        <p style="font-size:12px;color:#64748b;line-height:1.5;">
                            Nama Anda tidak akan ditampilkan kepada admin. Namun identitas Anda tetap tersimpan
                            di sistem untuk keperluan keamanan dan audit.
                        </p>
                    </div>
                </label>
            </div>

            {{-- Actions --}}
            <div style="display:flex;align-items:center;gap:10px;padding-top:20px;border-top:1px solid #f1f5f9;">
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:8px;padding:10px 24px;background:#134D5E;color:#fff;font-size:13px;font-weight:600;border:none;border-radius:8px;cursor:pointer;font-family:'Inter',sans-serif;box-shadow:0 2px 8px rgba(19,77,94,0.25);transition:all 0.15s;"
                    onmouseover="this.style.background='#1a6b82'"
                    onmouseout="this.style.background='#134D5E'">
                    <svg style="width:14px;height:14px;stroke:currentColor;" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Pengaduan
                </button>
                <a href="{{ route('user.dashboard') }}"
                   style="padding:10px 18px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:13px;font-weight:500;color:#64748b;text-decoration:none;transition:all 0.15s;"
                   onmouseover="this.style.background='#f8fafc'"
                   onmouseout="this.style.background='transparent'">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection