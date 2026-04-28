<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; }

        /* ── Sidebar Base ── */
        .sidebar {
            background: linear-gradient(180deg, #0d3a47 0%, #134D5E 40%, #165a6d 100%);
            width: 240px;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 30;
        }

        /* ── Logo Area ── */
        .sidebar-logo {
            padding: 20px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            backdrop-filter: blur(4px);
        }
        .logo-icon svg { width: 18px; height: 18px; color: #78B280; stroke: #78B280; }
        .logo-name { color: #fff; font-weight: 700; font-size: 14px; line-height: 1.2; }
        .logo-sub  { color: rgba(255,255,255,0.35); font-size: 11px; margin-top: 1px; }

        /* ── Nav Section ── */
        .nav-section { flex: 1; padding: 18px 12px; overflow-y: auto; }
        .nav-section-title {
            font-size: 10px; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: rgba(120,178,128,0.5);
            padding: 0 10px; margin-bottom: 8px;
        }

        /* ── Nav Link ── */
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: 8px;
            font-size: 13px; font-weight: 400;
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            margin-bottom: 2px;
            position: relative;
            transition: all 0.18s ease;
            border: 1px solid transparent;
        }
        .nav-link svg { width: 16px; height: 16px; stroke: currentColor; shrink: 0; flex-shrink: 0; }

        /* Hover */
        .nav-link:hover {
            color: rgba(255,255,255,0.85);
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.08);
        }

        /* Active — putih semi transparan + garis kiri putih */
        .nav-link.active {
            color: #fff;
            font-weight: 600;
            background: rgba(255,255,255,0.12);
            border-color: rgba(255,255,255,0.15);
            box-shadow: inset 3px 0 0 #fff, 0 1px 3px rgba(0,0,0,0.15);
        }
        .nav-link.active svg { stroke: #78B280; }

        /* ── Divider ── */
        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 12px;
        }

        /* ── User Info ── */
        .user-info {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 10px; border-radius: 8px;
            margin-bottom: 4px;
        }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: #78B280;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: #fff;
            flex-shrink: 0;
            border: 1.5px solid rgba(255,255,255,0.2);
        }
        .user-name  { color: #fff; font-size: 12px; font-weight: 600; }
        .user-role  { color: rgba(255,255,255,0.35); font-size: 11px; }

        .logout-btn {
            width: 100%; display: flex; align-items: center; gap: 8px;
            padding: 8px 10px; border-radius: 8px;
            font-size: 12px; color: rgba(255,255,255,0.35);
            background: none; border: none; cursor: pointer;
            transition: all 0.15s;
            text-align: left;
        }
        .logout-btn:hover { background: rgba(239,68,68,0.1); color: #fca5a5; }
        .logout-btn svg { width: 14px; height: 14px; stroke: currentColor; }

        /* ── Top Header ── */
        .top-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky; top: 0; z-index: 20;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }
        .top-header-inner {
            padding: 10px 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; }
        .breadcrumb-home { color: #9ca3af; }
        .breadcrumb-sep  { color: #d1d5db; }
        .breadcrumb-page { color: #111827; font-weight: 600; }

        .header-right { display: flex; align-items: center; gap: 10px; }
        .role-badge {
            font-size: 11px; font-weight: 600;
            padding: 3px 10px; border-radius: 99px;
            background: #e8f5e9; color: #134D5E;
            border: 1px solid rgba(19,77,94,0.15);
        }
        .header-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: #78B280;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: #fff;
        }

        /* ── Alert ── */
        .alert-success {
            display: flex; align-items: center; gap: 10px;
            background: #ecfdf5; border: 1px solid #6ee7b7;
            color: #065f46; padding: 10px 16px;
            border-radius: 8px; font-size: 13px;
            margin-bottom: 20px;
        }
        .alert-error {
            display: flex; align-items: center; gap: 10px;
            background: #fef2f2; border: 1px solid #fca5a5;
            color: #991b1b; padding: 10px 16px;
            border-radius: 8px; font-size: 13px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body style="background:#f3f4f6;">
<div style="display:flex; min-height:100vh;">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar">

        {{-- Logo --}}
        <div class="sidebar-logo">
            <div class="logo-icon">
                <svg fill="none" stroke="#78B280" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <div class="logo-name">SiPengaduan</div>
                <div class="logo-sub">Admin Panel</div>
            </div>
        </div>

        {{-- Nav --}}
        <div class="nav-section">
            <div class="nav-section-title">Main Menu</div>

            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.pengaduan.index') }}"
               class="nav-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Semua Pengaduan
            </a>
        </div>

                <a href="{{ route('admin.users.index') }}"
        class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}
                flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm mb-0.5
                {{ request()->routeIs('admin.users.*') ? '' : 'text-gray-400 hover:text-white hover:bg-gray-800/60' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Manajemen User
        </a>

        {{-- User --}}
        <div class="sidebar-divider">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn">
                    <svg fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar / Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══ CONTENT AREA ═══ --}}
    <div style="flex:1; margin-left:240px; display:flex; flex-direction:column; min-height:100vh;">

        {{-- TOP HEADER --}}
        <header class="top-header">
            <div class="top-header-inner">
                <div class="breadcrumb">
                    <svg class="breadcrumb-home" style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span class="breadcrumb-sep">/</span>
                    <span class="breadcrumb-page">@yield('page-title', 'Dashboard')</span>
                </div>
                <div class="header-right">
                    <span class="role-badge">Administrator</span>
                    <div class="header-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main style="flex:1; padding:24px; background:#f3f4f6;">
            @if(session('success'))
                <div class="alert-success">
                    <svg style="width:16px;height:16px;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-error">
                    <svg style="width:16px;height:16px;flex-shrink:0;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>

</div>
</body>
</html>