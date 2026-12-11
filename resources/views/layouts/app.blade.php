@php
    $hour = (int) now()->setTimezone('Asia/Jakarta')->format('H');
    $greeting = match (true) {
        $hour >= 4 && $hour < 11 => 'Selamat Pagi',
        $hour >= 11 && $hour < 15 => 'Selamat Siang',
        $hour >= 15 && $hour < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };

    $hariMap = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
    ];
    $bulanMap = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $nowWib = now()->setTimezone('Asia/Jakarta');
    $tanggalIndo = ($hariMap[$nowWib->format('l')] ?? '') . ', ' . $nowWib->format('d') . ' ' . ($bulanMap[(int) $nowWib->format('n')] ?? '') . ' ' . $nowWib->format('Y');
    $inModulPenjabaran = request()->routeIs('lampiran-xi.*');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIANGGAR — Kabupaten Sragen')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #ffffff;
            --bg-sidebar: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --border-soft: #eef2f6;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #175cd3;
            --primary-dark: #1849a9;
            --primary-soft: #eff6ff;
            --success: #15803d;
            --success-bg: #dcfce7;
            --warn: #b45309;
            --warn-bg: #fef3c7;
            --danger: #dc2626;
            --danger-bg: #fee2e2;
        }
        * { box-sizing: border-box; }
        html, body {
            overflow-x: hidden;
        }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg-body);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            line-height: 1.5;
        }

        /* Backdrop for Mobile/Tablet Off-canvas Sidebar */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1040;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        /* SIDEBAR (SIPD Light Style) */
        .sidebar {
            width: 264px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: width 0.2s ease, transform 0.24s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @media (min-width: 1025px) {
            body.sidebar-collapsed .sidebar {
                width: 0;
                overflow: hidden;
                border-right: none;
            }
        }
        .sidebar-header {
            height: 68px;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            flex-shrink: 0;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text);
        }
        .brand-text .name {
            font-size: 1.18rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #0f172a;
            line-height: 1.1;
        }
        .brand-text .sub {
            font-size: 0.62rem;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            display: block;
            margin-top: 2px;
        }
        .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
            transition: background 0.15s, border-color 0.15s;
        }
        .icon-btn:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* Sidebar Search */
        .sidebar-search {
            padding: 14px 14px 8px;
            flex-shrink: 0;
        }
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 5px 8px 5px 5px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .search-icon-pill {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: var(--primary);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 0.84rem;
            font-family: inherit;
            color: var(--text);
            background: transparent;
        }
        .kbd-hint {
            font-size: 0.68rem;
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 1px 6px;
            white-space: nowrap;
        }

        /* Sidebar Nav Groups */
        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 6px 14px 16px;
        }
        .nav-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 10px 8px;
            margin-bottom: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.02);
        }
        .nav-group-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
            padding: 4px 10px 8px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 10px;
            text-decoration: none;
            color: #334155;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 3px;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            font-family: inherit;
            text-align: left;
            transition: background 0.15s, color 0.15s;
        }
        .nav-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        .nav-item-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .nav-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .nav-icon.tint-blue { background: #eff6ff; color: #175cd3; }
        .nav-icon.tint-purple { background: #f5f3ff; color: #6d28d9; }
        .nav-icon.tint-teal { background: #f0fdfa; color: #0f766e; }

        .nav-item.active {
            background: linear-gradient(90deg, #175cd3 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(23, 92, 211, 0.22);
        }
        .nav-item.active .nav-icon {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }
        .active-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.25);
            flex-shrink: 0;
        }
        .chevron {
            transition: transform 0.18s ease;
            color: #94a3b8;
        }
        .nav-item.active .chevron { color: #ffffff; }
        .nav-submenu {
            display: none;
            padding: 4px 0 2px 22px;
        }
        .nav-submenu.open {
            display: block;
        }
        .nav-sublink {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            margin-bottom: 2px;
            border-left: 2px solid #e2e8f0;
        }
        .nav-sublink:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .nav-sublink.sub-active {
            color: var(--primary);
            background: #eff6ff;
            border-left-color: var(--primary);
        }

        /* Sidebar Bottom Logout */
        .sidebar-footer {
            padding: 12px 14px;
            border-top: 1px solid var(--border);
            background: #f8fafc;
            flex-shrink: 0;
        }
        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #ef4444;
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
        }
        .logout-btn:hover {
            background: #fef2f2;
        }
        .logout-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #fee2e2;
            color: #ef4444;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* MAIN AREA */
        .main-shell {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            width: 100%;
            background: #ffffff;
        }
        .topbar {
            min-height: 68px;
            padding: 12px 28px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 900;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }
        .topbar-user-info {
            min-width: 0;
        }
        .expand-btn {
            display: none;
        }
        body.sidebar-collapsed .expand-btn {
            display: inline-flex;
        }
        .greeting-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .meta-chips {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
            font-size: 0.72rem;
            color: #475569;
        }
        .meta-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 1px 8px;
            border-radius: 6px;
            font-weight: 600;
            white-space: nowrap;
        }
        .meta-chip.chip-year {
            background: #eff6ff;
            border-color: #dbeafe;
            color: #175cd3;
            font-weight: 700;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .emblem-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(145deg, #fef9c3, #fde047);
            border: 1px solid #facc15;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 5px rgba(234, 179, 8, 0.2);
        }

        /* Content Container */
        .page-body {
            padding: 20px 28px 44px;
            width: 100%;
        }
        .breadcrumb-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            gap: 10px;
        }
        .breadcrumbs {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 500;
            min-width: 0;
        }
        .breadcrumbs a {
            color: #175cd3;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn-back {
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-back:hover { background: #f1f5f9; }

        .page-heading-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 22px;
        }
        .page-heading {
            min-width: 0;
        }
        .page-heading h1 {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
        }
        .page-heading p {
            margin: 3px 0 0;
            font-size: 0.85rem;
            color: #64748b;
        }
        .heading-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .date-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }
        .dark-pill-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8.5px 16px;
            border-radius: 999px;
            background: #0f172a;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            white-space: nowrap;
            transition: background 0.15s;
        }
        .dark-pill-btn:hover { background: #1e293b; }

        /* Shared UI Elements */
        .card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px 22px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
        .card-title {
            margin: 0 0 12px;
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            font-family: inherit;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-success { background: #16a34a; color: #fff; }
        .btn-success:hover { background: #15803d; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline { background: #ffffff; color: #334155; border-color: var(--border); }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-sm { padding: 5px 11px; font-size: 0.76rem; border-radius: 8px; }

        .alert {
            padding: 11px 15px;
            border-radius: 11px;
            margin-bottom: 14px;
            font-size: 0.85rem;
            font-weight: 500;
            word-break: break-word;
        }
        .alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; }
        .alert-success { background: var(--success-bg); border: 1px solid #86efac; color: var(--success); }
        .alert-warn { background: var(--warn-bg); border: 1px solid #fcd34d; color: var(--warn); }
        .alert-danger { background: var(--danger-bg); border: 1px solid #fca5a5; color: var(--danger); }

        .muted { color: var(--muted); }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* TABLET & MOBILE OFF-CANVAS RESPONSIVE */
        @media (max-width: 1024px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 276px;
                max-width: 84vw;
                z-index: 1050;
                transform: translateX(-100%);
                box-shadow: none;
            }
            body.mobile-nav-open {
                overflow: hidden;
            }
            body.mobile-nav-open .sidebar {
                transform: translateX(0);
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.28);
            }
            body.mobile-nav-open .sidebar-backdrop {
                display: block;
                opacity: 1;
            }
            .expand-btn {
                display: inline-flex !important;
            }
            .kbd-hint {
                display: none;
            }
            .topbar {
                padding: 12px 18px;
            }
            .page-body {
                padding: 18px 18px 36px;
            }
        }

        @media (max-width: 640px) {
            .topbar {
                padding: 10px 14px;
                align-items: flex-start;
            }
            .topbar-left {
                align-items: flex-start;
                gap: 10px;
            }
            .greeting-title {
                font-size: 0.9rem;
                white-space: normal;
                line-height: 1.25;
            }
            .meta-chips {
                gap: 4px;
                margin-top: 4px;
            }
            .meta-chip {
                font-size: 0.68rem;
                padding: 1px 6px;
            }
            .meta-chip.hide-xs {
                display: none;
            }
            .topbar-right {
                gap: 6px;
            }
            .icon-btn, .emblem-badge {
                width: 34px;
                height: 34px;
                border-radius: 9px;
            }
            .page-body {
                padding: 14px 14px 32px;
            }
            .page-heading-row {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 16px;
            }
            .page-heading h1 {
                font-size: 1.3rem;
            }
            .page-heading p {
                font-size: 0.81rem;
            }
            .heading-actions {
                width: 100%;
                justify-content: space-between;
            }
            .date-pill {
                font-size: 0.75rem;
                padding: 7px 12px;
            }
            .dark-pill-btn {
                font-size: 0.76rem;
                padding: 8px 14px;
            }
            .card {
                padding: 16px;
                border-radius: 14px;
                margin-bottom: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="brand-wrap">
                <svg width="30" height="30" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 10.5L15.5 3.5L23.5 8.5L12 15.5L4 10.5Z" fill="#0EA5E9"/>
                    <path d="M8.5 17L20.5 9.8L27.5 14L15.5 21.2L8.5 17Z" fill="#EAB308"/>
                    <path d="M4 23L16 15.8L24 20.5L12 27.8L4 23Z" fill="#175CD3"/>
                </svg>
                <div class="brand-text">
                    <span class="name">SIANGGAR</span>
                    <span class="sub">Kabupaten Sragen</span>
                </div>
            </a>
            <button type="button" class="icon-btn" id="collapseSidebarBtn" title="Tutup Sidebar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>

        <div class="sidebar-search">
            <div class="search-box">
                <span class="search-icon-pill">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <input type="text" id="menuSearchInput" placeholder="Cari menu">
                <span class="kbd-hint">ctrl k</span>
            </div>
        </div>

        <div class="sidebar-scroll">
            <div class="nav-card">
                <div class="nav-group-label">Menu Utama</div>

                <a href="{{ route('dashboard') }}" class="nav-item menu-filterable {{ request()->routeIs('dashboard') ? 'active' : '' }}" data-label="beranda dashboard ringkasan">
                    <span class="nav-item-left">
                        <span class="nav-icon tint-blue">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/></svg>
                        </span>
                        <span>Beranda</span>
                    </span>
                    @if (request()->routeIs('dashboard'))
                        <span class="active-dot"></span>
                    @endif
                </a>

                <div class="menu-filterable" data-label="modul penjabaran ix lampiran template upload master rka">
                    <button type="button" class="nav-item {{ $inModulPenjabaran ? 'active' : '' }}" id="togglePenjabaranMenu">
                        <span class="nav-item-left">
                            <span class="nav-icon tint-purple">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
                            </span>
                            <span>Modul Penjabaran IX</span>
                        </span>
                        <svg class="chevron" id="penjabaranChevron" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" style="{{ $inModulPenjabaran ? 'transform: rotate(90deg);' : '' }}"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>

                    <div class="nav-submenu {{ $inModulPenjabaran ? 'open' : '' }}" id="penjabaranSubmenu">
                        <a href="{{ route('lampiran-xi.index') }}" class="nav-sublink {{ request()->routeIs('lampiran-xi.index') && request('tab', 'data') !== 'template' ? 'sub-active' : '' }}">
                            <span>Olahan Data &amp; Upload</span>
                        </a>
                        <a href="{{ route('lampiran-xi.template') }}" class="nav-sublink {{ request()->routeIs('lampiran-xi.template') || request('tab') === 'template' ? 'sub-active' : '' }}">
                            <span>Template Lampiran</span>
                        </a>
                    </div>
                </div>
            </div>

            @if (auth()->user()->isAdmin())
                <div class="nav-card">
                    <div class="nav-group-label">Pengaturan</div>
                    <a href="{{ route('admin.users.index') }}" class="nav-item menu-filterable {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" data-label="pengguna user akun nip operator admin">
                        <span class="nav-item-left">
                            <span class="nav-icon tint-teal">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </span>
                            <span>Pengguna</span>
                        </span>
                        @if (request()->routeIs('admin.users.*'))
                            <span class="active-dot"></span>
                        @endif
                    </a>
                </div>
            @endif
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">
                    <span class="logout-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    </span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-shell">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="icon-btn expand-btn" id="expandSidebarBtn" title="Buka Menu">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div class="topbar-user-info">
                    <p class="greeting-title">{{ $greeting }}, {{ auth()->user()->name }}</p>
                    <div class="meta-chips">
                        <span class="meta-chip">{{ strtoupper(auth()->user()->role) }}</span>
                        <span class="meta-chip hide-xs">Kab. Sragen</span>
                        <span class="meta-chip">User/NIP: {{ auth()->user()->username }}</span>
                        <span class="meta-chip chip-year">Tahun {{ $data['tahun'] ?? '2027' }}</span>
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                <a href="{{ route('lampiran-xi.index') }}" class="icon-btn" title="Modul Penjabaran IX">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}" class="icon-btn" title="Pengaturan Pengguna">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </a>
                @endif
                <div class="emblem-badge" title="Pemerintah Kabupaten Sragen">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="#854d0e" stroke-width="2.1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
            </div>
        </header>

        <main class="page-body">
            <div class="breadcrumb-bar">
                <div class="breadcrumbs">
                    <a href="{{ route('dashboard') }}" title="Beranda">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"/></svg>
                    </a>
                    <span>&rsaquo;</span>
                    @yield('breadcrumb', 'Beranda')
                </div>
                @if (!request()->routeIs('dashboard'))
                    <a href="{{ route('dashboard') }}" class="btn-back">Kembali</a>
                @endif
            </div>

            <div class="page-heading-row">
                <div class="page-heading">
                    <h1>@yield('page_title', 'Beranda')</h1>
                    <p>@yield('page_subtitle', 'Portal Sistem Informasi Kebutuhan Anggaran Kab. Sragen')</p>
                </div>
                <div class="heading-actions">
                    <span class="date-pill">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ $tanggalIndo }}
                    </span>
                    @yield('header_action')
                </div>
            </div>

            @yield('content')
        </main>
    </div>

    <script>
        const collapseBtn = document.getElementById('collapseSidebarBtn');
        const expandBtn = document.getElementById('expandSidebarBtn');
        const backdrop = document.getElementById('sidebarBackdrop');
        const mqMobile = window.matchMedia('(max-width: 1024px)');

        function closeMobileNav() {
            document.body.classList.remove('mobile-nav-open');
        }

        collapseBtn?.addEventListener('click', () => {
            if (mqMobile.matches) {
                closeMobileNav();
            } else {
                document.body.classList.add('sidebar-collapsed');
            }
        });

        expandBtn?.addEventListener('click', () => {
            if (mqMobile.matches) {
                document.body.classList.toggle('mobile-nav-open');
            } else {
                document.body.classList.remove('sidebar-collapsed');
            }
        });

        backdrop?.addEventListener('click', closeMobileNav);

        window.addEventListener('resize', () => {
            if (!mqMobile.matches) {
                closeMobileNav();
            }
        });

        const togglePenjabaran = document.getElementById('togglePenjabaranMenu');
        const penjabaranSubmenu = document.getElementById('penjabaranSubmenu');
        const penjabaranChevron = document.getElementById('penjabaranChevron');
        togglePenjabaran?.addEventListener('click', () => {
            const isOpen = penjabaranSubmenu.classList.toggle('open');
            penjabaranChevron.style.transform = isOpen ? 'rotate(90deg)' : 'rotate(0deg)';
        });

        const searchInput = document.getElementById('menuSearchInput');
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeMobileNav();
            }
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (mqMobile.matches) {
                    document.body.classList.add('mobile-nav-open');
                } else {
                    document.body.classList.remove('sidebar-collapsed');
                }
                searchInput?.focus();
            }
        });
        searchInput?.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            document.querySelectorAll('.menu-filterable').forEach(el => {
                const label = (el.dataset.label || el.textContent || '').toLowerCase();
                el.style.display = (!q || label.includes(q)) ? '' : 'none';
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
