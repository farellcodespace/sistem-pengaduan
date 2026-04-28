<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SiPengaduan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0f4f8;
        }

        /* ── Kiri: Panel Branding ── */
        .left-panel {
            width: 45%;
            background: linear-gradient(160deg, #0d3a47 0%, #134D5E 50%, #1a6b82 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi lingkaran di background */
        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(120,178,128,0.06);
            top: -100px; right: -100px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -80px; left: -80px;
        }

        /* Logo di panel kiri */
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .brand-logo-icon {
            width: 42px; height: 42px;
            background: rgba(255,255,255,0.12);
            border: 1.5px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-logo-icon svg { width: 22px; height: 22px; stroke: #78B280; }
        .brand-logo-name { color: #fff; font-size: 18px; font-weight: 700; }
        .brand-logo-sub  { color: rgba(255,255,255,0.4); font-size: 11px; margin-top: 2px; }

        /* Konten tengah panel kiri */
        .left-content {
            position: relative;
            z-index: 1;
        }
        .left-tagline {
            font-size: 30px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }
        .left-tagline span { color: #78B280; }
        .left-desc {
            font-size: 14px;
            color: rgba(255,255,255,0.55);
            line-height: 1.7;
            margin-bottom: 36px;
        }

        /* Feature list */
        .feature-list { display: flex; flex-direction: column; gap: 14px; }
        .feature-item {
            display: flex; align-items: center; gap: 12px;
        }
        .feature-dot {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: rgba(120,178,128,0.15);
            border: 1px solid rgba(120,178,128,0.3);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .feature-dot svg { width: 13px; height: 13px; stroke: #78B280; }
        .feature-text { font-size: 13px; color: rgba(255,255,255,0.65); }

        /* Footer panel kiri */
        .left-footer {
            font-size: 11px;
            color: rgba(255,255,255,0.25);
            position: relative;
            z-index: 1;
        }

        /* ── Kanan: Form Login ── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            background: #f8fafc;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        /* Header form */
        .login-header { margin-bottom: 32px; }
        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .login-subtitle { font-size: 13px; color: #64748b; }

        /* Form fields */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }
        .form-input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 9px;
            font-size: 13px;
            color: #1e293b;
            font-family: 'Inter', sans-serif;
            background: #fff;
            outline: none;
            transition: all 0.15s;
        }
        .form-input:focus {
            border-color: #134D5E;
            box-shadow: 0 0 0 3px rgba(19,77,94,0.08);
        }
        .form-input.error { border-color: #fca5a5; background: #fff5f5; }
        .form-input::placeholder { color: #94a3b8; }

        /* Error message */
        .form-error {
            font-size: 11px;
            color: #ef4444;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Alert error global */
        .alert-error {
            background: #fff5f5;
            border: 1.5px solid #fecaca;
            border-radius: 9px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #dc2626;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .alert-error svg { width: 14px; height: 14px; stroke: currentColor; flex-shrink: 0; margin-top: 1px; }

        /* Remember me */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }
        .remember-row input {
            width: 15px; height: 15px;
            accent-color: #134D5E;
            cursor: pointer;
        }
        .remember-row label {
            font-size: 12px;
            color: #64748b;
            cursor: pointer;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #134D5E;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            box-shadow: 0 3px 10px rgba(19,77,94,0.25);
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-login:hover {
            background: #1a6b82;
            transform: translateY(-1px);
            box-shadow: 0 5px 16px rgba(19,77,94,0.3);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login svg { width: 15px; height: 15px; stroke: #78B280; }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 22px 0;
        }
        .divider-line { flex: 1; height: 1px; background: #e2e8f0; }
        .divider-text { font-size: 11px; color: #94a3b8; white-space: nowrap; }

        /* Info akun */
        .account-info {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 9px;
            padding: 12px 14px;
        }
        .account-info-title {
            font-size: 11px;
            font-weight: 700;
            color: #0369a1;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .account-item {
            display: flex; justify-content: space-between;
            font-size: 11px; color: #475569;
            padding: 3px 0;
            border-bottom: 1px solid #e0f2fe;
        }
        .account-item:last-child { border-bottom: none; }
        .account-item strong { color: #134D5E; font-weight: 600; }
    </style>
</head>
<body>

    {{-- ── KIRI: Panel Branding ── --}}
    <div class="left-panel">

        {{-- Logo --}}
        <div class="brand-logo">
            <div class="brand-logo-icon">
                <svg fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <div class="brand-logo-name">SiPengaduan</div>
                <div class="brand-logo-sub">Sistem Pengaduan Digital</div>
            </div>
        </div>

        {{-- Konten Tengah --}}
        <div class="left-content">
            <h1 class="left-tagline">
                Suara Anda <span>Penting</span><br>
                untuk Kami
            </h1>
            <p class="left-desc">
                Platform pengaduan digital yang memudahkan Anda menyampaikan aspirasi
                dan keluhan secara cepat, aman, dan terstruktur.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-dot">
                        <svg fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <span class="feature-text">Identitas terlindungi dengan fitur anonim</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot">
                        <svg fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="feature-text">Pantau status pengaduan secara real-time</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot">
                        <svg fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <span class="feature-text">Respons langsung dari admin yang berwenang</span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="left-footer">
            © {{ date('Y') }} SiPengaduan · Tangsel Digital Academy
        </div>
    </div>

    {{-- ── KANAN: Form Login ── --}}
    <div class="right-panel">
        <div class="login-box">

            {{-- Header --}}
            <div class="login-header">
                <h2 class="login-title">Selamat Datang Kembali</h2>
                <p class="login-subtitle">Masuk untuk mengakses portal pengaduan Anda</p>
            </div>

            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="alert-error">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        autocomplete="email"
                        autofocus
                        class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                        required>
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                        required>
                </div>

                {{-- Remember --}}
                <div class="remember-row">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Ingat saya selama 30 hari</label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk ke Sistem
                </button>

                {{-- Divider --}}
                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">Info akun demo</span>
                    <div class="divider-line"></div>
                </div>

                {{-- Info akun demo untuk presentasi --}}
                <div class="account-info">
                    <p class="account-info-title">Akun untuk Testing</p>
                    <div class="account-item">
                        <span>Admin</span>
                        <strong>admin@pengaduan.com / admin123</strong>
                    </div>
                    <div class="account-item">
                        <span>User</span>
                        <strong>Register terlebih dahulu oleh Administrator</strong>
                    </div>
                </div>

            </form>
        </div>
    </div>

</body>
</html>