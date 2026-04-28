<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f0f4f8; min-height: 100vh; }

        /* ══════════════════════════════
           NAVBAR — Clean White Style
        ══════════════════════════════ */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        }

        .navbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 62px;
        }

        /* ── Brand ── */
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #134D5E, #1a6b82);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 8px rgba(19,77,94,0.25);
        }
        .brand-icon svg { width: 18px; height: 18px; stroke: #78B280; }
        .brand-name {
            font-size: 15px; font-weight: 700;
            color: #134D5E;
            letter-spacing: -0.3px;
        }
        .brand-tagline {
            font-size: 10px; color: #94a3b8;
            display: block; line-height: 1; margin-top: 1px;
        }

        /* ── Nav Links ── */
        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px; font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.15s;
        }
        .nav-item svg { width: 15px; height: 15px; stroke: currentColor; flex-shrink: 0; }
        .nav-item:hover {
            color: #134D5E;
            background: #f1f5f9;
        }
        .nav-item.active {
            color: #134D5E;
            font-weight: 600;
            background: #e8f4f7;
            border-bottom: 2px solid #134D5E;
            border-radius: 8px 8px 0 0;
            padding-bottom: 5px;
        }
        .nav-item.active svg { stroke: #78B280; }

        /* ── Right Side ── */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* CTA Button */
        .btn-create {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 18px;
            background: #134D5E;
            color: #fff;
            font-size: 13px; font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.15s;
            box-shadow: 0 2px 6px rgba(19,77,94,0.2);
        }
        .btn-create:hover {
            background: #1a6b82;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(19,77,94,0.3);
        }
        .btn-create svg { width: 14px; height: 14px; stroke: #78B280; }

        /* Divider */
        .nav-divider {
            width: 1px; height: 28px;
            background: #e2e8f0;
        }

        /* User Chip */
        .user-chip {
            display: flex; align-items: center; gap: 8px;
            padding: 5px 12px 5px 5px;
            border-radius: 99px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            cursor: default;
        }
        .user-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #78B280, #5a9e63);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }
        .user-name-text {
            font-size: 12px; font-weight: 600; color: #374151;
            max-width: 100px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        /* Logout */
        .logout-btn {
            display: flex; align-items: center; gap: 5px;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 12px; font-weight: 500;
            color: #94a3b8;
            background: none; border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.15s;
        }
        .logout-btn:hover {
            background: #fff1f2;
            color: #ef4444;
            border-color: #fecaca;
        }
        .logout-btn svg { width: 13px; height: 13px; stroke: currentColor; }

        /* ══════════════════════════════
           SUB-HEADER (Page Title Bar)
        ══════════════════════════════ */
        .sub-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
        }
        .sub-header-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-title { font-size: 16px; font-weight: 700; color: #1e293b; }
        .page-subtitle { font-size: 12px; color: #94a3b8; margin-top: 1px; }

        /* ══════════════════════════════
           CONTENT
        ══════════════════════════════ */
        .page-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px;
        }

        /* Alert */
        .alert-success {
            display: flex; align-items: center; gap: 10px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            color: #166534; padding: 11px 16px;
            border-radius: 10px; font-size: 13px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .alert-success svg { width: 16px; height: 16px; flex-shrink: 0; fill: currentColor; }
    </style>
</head>
<body>

    {{-- ═══ NAVBAR PUTIH ═══ --}}
    <nav class="navbar">
        <div class="navbar-inner">

            {{-- Brand --}}
            <a href="{{ route('user.dashboard') }}" class="navbar-brand">
                <div class="brand-icon">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <span class="brand-name">SiPengaduan</span>
                    <span class="brand-tagline">Portal Pengaduan Siswa</span>
                </div>
            </a>

            {{-- Menu --}}
            <div class="navbar-menu">
                <a href="{{ route('user.dashboard') }}"
                   class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Beranda
                </a>

                <a href="{{ route('user.pengaduan.index') }}"
                   class="nav-item {{ request()->routeIs('user.pengaduan.index') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Pengaduan Saya
                </a>
            </div>

            {{-- Right --}}
            <div class="navbar-right">

                <a href="{{ route('user.pengaduan.create') }}" class="btn-create">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Pengaduan
                </a>

                <div class="nav-divider"></div>

                <div class="user-chip">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="user-name-text">{{ auth()->user()->name }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-btn" type="submit">
                        <svg fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>

    {{-- ═══ SUB HEADER ═══ --}}
    <div class="sub-header">
        <div class="sub-header-inner">
            <div>
                <div class="page-title">@yield('page-title', 'Dashboard')</div>
                <div class="page-subtitle">@yield('page-subtitle', 'Selamat datang di portal pengaduan')</div>
            </div>
        </div>
    </div>

    {{-- ═══ CONTENT ═══ --}}
    <div class="page-content">
        @if(session('success'))
            <div class="alert-success">
                <svg viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>