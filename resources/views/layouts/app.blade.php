<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0A3D91">
    <title>@yield('title', 'SAN3A - منصة صنعة الرقمية')</title>

    <!-- PWA Manifest & App Icons -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('icon-192.png') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Readex+Pro:wght@300;400;500;600;700;800&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>
        (function() {
            const saved = localStorage.getItem('san3a_theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>

    <!-- Official Apple/macOS SAN3A Design System -->
    <style>
        :root {
            --san3a-white: #FFFFFF;
            --san3a-bg: #F8FAFC;
            --san3a-surface: #FFFFFF;
            --san3a-sky-soft: #F0F9FF;
            --san3a-sky: #38BDF8;
            --san3a-blue-light: #3B82F6;
            --san3a-blue: #1D4ED8;
            --san3a-blue-dark: #1E3A8A;
            --san3a-midnight: #0F172A;

            --san3a-text: #0F172A;
            --san3a-border: #E2E8F0;
            --san3a-shadow: 0 14px 34px -10px rgba(15, 23, 42, 0.08);
            --san3a-glow: 0 0 35px rgba(59, 130, 246, 0.35);
            --san3a-radius: 20px;

            --san3a-gradient-hero: linear-gradient(135deg, #0F172A 0%, #1E3A8A 50%, #1D4ED8 100%);
            --san3a-gradient-blue: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            --san3a-gradient-sky: linear-gradient(135deg, #0284C7 0%, #2563EB 100%);
        }

        [data-theme="dark"] {
            --san3a-bg: #090d16;
            --san3a-surface: #111827;
            --san3a-sky-soft: rgba(56, 189, 248, 0.15);
            --san3a-text: #f8fafc;
            --san3a-border: #1e293b;
            --san3a-shadow: 0 20px 45px -15px rgba(0, 0, 0, 0.8);
        }

        [data-theme="dark"] body {
            background-color: var(--san3a-bg) !important;
            color: var(--san3a-text) !important;
        }

        [data-theme="dark"] .mac-nav {
            background: rgba(17, 24, 39, 0.85) !important;
            border-bottom: 1px solid #1e293b !important;
        }

        [data-theme="dark"] .brand-mac img {
            filter: drop-shadow(0 0 8px rgba(255,255,255,0.7));
        }

        [data-theme="dark"] .apple-card,
        [data-theme="dark"] .form-control-mac {
            background: #111827 !important;
            border-color: #1e293b !important;
            color: #f8fafc !important;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        /* Universal SVG Safeguard to prevent oversized pagination arrows */
        svg { max-width: 100%; }
        svg.w-5, svg.h-5, nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', 'Readex Pro', 'Tajawal', system-ui, -apple-system, sans-serif;
            background: var(--san3a-bg);
            color: var(--san3a-text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Top Header Navbar for Public Portal */
        .mac-nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--san3a-surface);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border-bottom: 1px solid var(--san3a-border);
            padding: 16px 0;
            box-shadow: 0 4px 20px rgba(10, 61, 145, 0.06);
        }

        .san3a-container {
            width: min(1600px, calc(100% - 48px));
            margin-inline: auto;
        }

        body.admin-page .san3a-container,
        main.admin-main-app {
            width: 100% !important;
            max-width: 1600px !important;
            margin-inline: auto !important;
            padding: clamp(12px, 2.2vw, 32px) !important;
            box-sizing: border-box !important;
        }

        /* ═══════════════ Multi-Device Responsive Architecture ═══════════════ */
        .mobile-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10, 25, 47, 0.65);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 9998;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .mobile-sidebar-backdrop.active {
            display: block !important;
            opacity: 1 !important;
        }

        @media (min-width: 1920px) {
            .san3a-container {
                max-width: 1600px !important;
            }
            .admin-layout-container {
                grid-template-columns: 280px 1fr !important;
                gap: 36px !important;
            }
        }

        @media (min-width: 1440px) and (max-width: 1919px) {
            .admin-layout-container {
                grid-template-columns: 260px 1fr !important;
                gap: 28px !important;
            }
        }

        @media (min-width: 1025px) and (max-width: 1439px) {
            .admin-layout-container {
                grid-template-columns: 240px 1fr !important;
                gap: 22px !important;
            }
        }

        @media (max-width: 1024px) {
            .admin-layout-container {
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }
            .mobile-sidebar-toggle-btn {
                display: inline-flex !important;
            }
            .admin-sidebar {
                display: none;
            }
            .admin-sidebar.mobile-sidebar-open {
                display: block !important;
                position: fixed !important;
                top: 0 !important;
                right: 0 !important;
                bottom: 0 !important;
                width: min(320px, 85vw) !important;
                height: 100vh !important;
                z-index: 9999 !important;
                border-radius: 0 !important;
                overflow-y: auto !important;
                box-shadow: -10px 0 35px rgba(0,0,0,0.35) !important;
                background: var(--san3a-surface) !important;
                animation: slideInRight 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            /* أنماط القائمة الجانبية الهيكلية للأجهزة اللوحية والهواتف */
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }

        @media (max-width: 768px) {
            .san3a-container {
                width: calc(100% - 20px) !important;
            }
            body.admin-page .san3a-container,
            main.admin-main-app {
                padding: 10px 10px 24px !important;
            }
            .apple-card {
                padding: 16px 12px !important;
                border-radius: 16px !important;
            }
        }

        @media (max-width: 480px) {
            .san3a-container {
                width: calc(100% - 16px) !important;
            }
            body.admin-page .san3a-container,
            main.admin-main-app {
                padding: 8px 8px 20px !important;
            }
            .btn-apple {
                padding: 10px 18px !important;
                font-size: 13.5px !important;
                min-height: 44px !important;
            }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            .admin-sidebar.mobile-sidebar-open {
                width: 270px !important;
            }
            .admin-topbar {
                padding: 8px 12px !important;
                margin-bottom: 14px !important;
            }
        }

        .nav-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-mac {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--san3a-text);
        }

        .brand-badge {
            width: 48px;
            height: 48px;
            background: var(--san3a-gradient-hero);
            border: 1px solid rgba(110, 194, 230, 0.3);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--san3a-sky);
            font-size: 26px;
            font-weight: 900;
            box-shadow: 0 6px 18px rgba(10, 61, 145, 0.35);
        }

        .brand-name {
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: var(--san3a-text);
        }

        .nav-menu {
            display: flex;
            gap: 20px;
            align-items: center;
            list-style: none;
        }

        .nav-item-link {
            color: var(--san3a-text);
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            padding: 10px 18px;
            border-radius: 14px;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            opacity: 0.9;
        }

        .nav-item-link:hover {
            opacity: 1;
            background: var(--san3a-sky-soft);
            color: var(--san3a-blue);
        }

        .btn-apple {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 26px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border: none;
            outline: none;
        }

        .btn-apple-primary {
            background: var(--san3a-gradient-sky);
            color: var(--san3a-midnight);
            box-shadow: 0 6px 22px rgba(110, 194, 230, 0.4);
        }

        .btn-apple-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--san3a-glow);
        }

        .btn-apple-secondary {
            background: var(--san3a-sky-soft);
            color: var(--san3a-blue);
            border: 1px solid var(--san3a-border);
        }

        .theme-toggle-btn {
            background: var(--san3a-sky-soft);
            border: 1px solid var(--san3a-border);
            color: var(--san3a-text);
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .main-app {
            flex: 1 0 auto;
            margin: 28px auto;
            padding-bottom: 20px;
        }

        /* Fullscreen Enterprise Admin Dashboard Layout */
        .admin-layout-container {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 28px;
            min-height: calc(100vh - 180px);
        }

        /* Fixed Glass Sidebar with Scrollbar */
        .admin-sidebar {
            background: var(--san3a-surface);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--san3a-border);
            border-radius: var(--san3a-radius);
            padding: 24px 18px;
            box-shadow: var(--san3a-shadow);
            max-height: calc(100vh - 48px);
            overflow-y: auto;
            position: sticky;
            top: 24px;
        }

        /* Custom smooth scrollbar for sidebar */
        .admin-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .admin-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(10, 61, 145, 0.2);
            border-radius: 10px;
        }
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--san3a-blue);
        }

        .sidebar-section-label {
            font-size: 11px;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 20px 12px 10px;
        }

        .sidebar-nav-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-nav-item {
            color: var(--san3a-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 11px 16px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.25s ease;
            opacity: 0.85;
        }

        .sidebar-nav-item:hover, .sidebar-nav-item.active {
            opacity: 1;
            background: var(--san3a-blue);
            color: white;
            box-shadow: 0 6px 18px rgba(10, 61, 145, 0.25);
        }

        /* Admin Top Bar Header Inside Content Area */
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--san3a-surface);
            backdrop-filter: blur(25px);
            border: 1px solid var(--san3a-border);
            border-radius: 18px;
            padding: 14px 24px;
            margin-bottom: 28px;
            box-shadow: var(--san3a-shadow);
            flex-wrap: wrap;
            gap: 16px;
        }

        .topbar-search-wrapper {
            position: relative;
            min-width: 320px;
        }

        .topbar-search-wrapper i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--san3a-blue);
        }

        .topbar-search-input {
            width: 100%;
            padding: 10px 42px 10px 16px;
            border-radius: 12px;
            border: 1px solid var(--san3a-border);
            background: var(--san3a-bg);
            font-size: 14px;
            font-family: inherit;
            color: var(--san3a-text);
            outline: none;
        }

        .topbar-right-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .year-badge-select {
            background: var(--san3a-sky-soft);
            color: var(--san3a-blue);
            border: 1px solid var(--san3a-border);
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 13px;
        }

        .apple-card {
            background: var(--san3a-surface);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--san3a-border);
            border-radius: var(--san3a-radius);
            padding: 32px;
            box-shadow: var(--san3a-shadow);
            margin-bottom: 28px;
        }

        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: var(--san3a-surface);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-top: 1px solid var(--san3a-border);
            z-index: 9999;
            justify-content: space-around;
            align-items: center;
            padding: 0 10px;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--san3a-text);
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            gap: 4px;
            opacity: 0.75;
            transition: opacity 0.2s;
        }

        .mobile-nav-item.active, .mobile-nav-item:hover {
            opacity: 1;
            color: var(--san3a-blue);
        }

        .mobile-nav-item i { font-size: 18px; }

        /* Modern Edge-to-Edge Footer */
        .site-footer {
            flex-shrink: 0;
            background: var(--san3a-gradient-hero);
            color: #94a3b8;
            padding: 44px 24px 80px;
            text-align: center;
            font-size: 14px;
            width: 100%;
            margin-top: auto;
            border-top: 1px solid rgba(110, 194, 230, 0.2);
            box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.3);
        }

        @media (min-width: 769px) {
            .site-footer { padding-bottom: 44px; }
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .mobile-bottom-nav { display: flex; }
            .mac-nav { padding: 12px 0; }
            .main-app { margin: 18px auto; padding-bottom: 20px; }
            .apple-card { padding: 20px; border-radius: 16px; }
            .san3a-container { width: calc(100% - 24px); }
        }

        /* Universal Apple Glassmorphism Modal System */
        .san3a-modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(6, 27, 74, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.25s ease-in-out;
        }
        .san3a-modal-backdrop.active {
            display: flex;
            opacity: 1;
        }
        .san3a-modal-card {
            background: var(--san3a-white);
            border: 1px solid var(--san3a-border);
            border-radius: 28px;
            width: min(650px, 100%);
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 30px 60px rgba(6, 27, 74, 0.35);
            transform: scale(0.92);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-theme="dark"] .san3a-modal-card {
            background: #061b4a;
            color: #ffffff;
        }
        .san3a-modal-backdrop.active .san3a-modal-card {
            transform: scale(1);
        }
        .san3a-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 28px 18px;
            border-bottom: 1px solid var(--san3a-border);
        }
        .san3a-modal-title {
            font-size: 20px;
            font-weight: 900;
            color: var(--san3a-text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .san3a-modal-close {
            background: var(--san3a-sky-soft);
            border: none;
            color: var(--san3a-text);
            width: 36px;
            height: 36px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .san3a-modal-close:hover {
            background: #e2e8f0;
        }
        .san3a-modal-body {
            padding: 24px 28px;
        }
        .san3a-modal-footer {
            padding: 18px 28px 24px;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid var(--san3a-border);
        }
        .form-group-mac {
            margin-bottom: 18px;
        }
        .form-label-mac {
            display: block;
            font-weight: 700;
            font-size: 13.5px;
            margin-bottom: 6px;
            color: var(--san3a-text);
        }
        .form-control-mac {
            width: 100%;
            padding: 12px 16px;
            border-radius: 14px;
            border: 1px solid var(--san3a-border);
            background: var(--san3a-bg);
            color: var(--san3a-text);
            font-family: 'Tajawal', sans-serif;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
        }
        .form-control-mac:focus {
            border-color: var(--san3a-blue-light);
            box-shadow: 0 0 0 3px rgba(61, 139, 255, 0.2);
        }
    </style>
    @yield('styles')
</head>
<body class="{{ request()->is('admin*') ? 'admin-page' : '' }}">

    <!-- Top Navigation Header (Exclusively rendered on Public Portal pages) -->
    @unless(request()->is('admin*'))
        <nav class="mac-nav">
            <div class="san3a-container nav-wrapper">
                <a href="{{ route('portal.index') }}" class="brand-mac">
                    @php
                        $logoUrl = \App\Models\SystemSetting::get('platform_logo_url', '/uploads/platform_logo.png');
                    @endphp
                    @if($logoUrl && file_exists(public_path(ltrim($logoUrl, '/'))))
                        <img src="{{ asset($logoUrl) }}?v=5" alt="منصة صنعة الرقمية" style="height: 72px; width: auto; max-width: 320px; object-fit: contain; transform: scale(1.4); transform-origin: right center; filter: drop-shadow(0 4px 12px rgba(10, 61, 145, 0.15)); margin-left: 14px;">
                    @else
                        <div class="brand-badge" style="font-size: 26px; font-weight: 900; background: var(--san3a-blue); color: white; border-radius: 12px; padding: 6px 14px;">صنعة</div>
                    @endif
                </a>

                <ul class="nav-menu">
                    <li><a href="{{ route('portal.index') }}" class="nav-item-link"><i class="fa-solid fa-house"></i> الرئيسية</a></li>
                    <li><a href="{{ route('portal.index') }}#specialites" class="nav-item-link"><i class="fa-solid fa-shapes"></i> التخصصات</a></li>
                    <li><a href="{{ route('portal.register') }}" class="nav-item-link"><i class="fa-solid fa-pen-to-square"></i> التسجيل</a></li>
                    <li><a href="{{ route('portal.track') }}" class="nav-item-link"><i class="fa-solid fa-magnifying-glass"></i> تتبع التسجيل</a></li>
                    <li>
                        <button id="pwaInstallBtn" class="btn-apple btn-apple-primary" style="display: none; padding: 8px 16px; font-size: 13px; background: #38bdf8; color: #0f172a; border-radius: 12px;">
                            <i class="fa-solid fa-download"></i> تثبيت التطبيق
                        </button>
                    </li>
                    @auth
                        <li><a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary"><i class="fa-solid fa-gauge-high"></i> لوحة التحكم</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="btn-apple btn-apple-secondary"><i class="fa-solid fa-right-to-bracket"></i> دخول</a></li>
                    @endauth
                    <li>
                        <button class="theme-toggle-btn" id="themeToggle" title="تبديل الوضع">
                            <i class="fa-solid fa-moon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </nav>
    @endunless

    <!-- Main Content Container -->
    <main class="main-app san3a-container {{ request()->is('admin*') ? 'admin-main-app' : '' }}">
        @unless(request()->is('admin*'))
            @if(session('success'))
                <div class="apple-card" style="border-color: var(--san3a-sky); background: var(--san3a-sky-soft); padding: 18px 24px; font-weight: 700; color: var(--san3a-blue); margin-bottom: 16px;">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="apple-card" style="border-color: #fecaca; background: #fef2f2; padding: 18px 24px; font-weight: 700; color: #991b1b; margin-bottom: 16px;">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif
        @endunless

        @yield('content')
    </main>

    <!-- Mobile Bottom Navigation (Exclusively rendered on Public Portal pages) -->
    @unless(request()->is('admin*'))
        <nav class="mobile-bottom-nav">
            <a href="{{ route('portal.index') }}" class="mobile-nav-item active">
                <i class="fa-solid fa-house"></i>
                <span>الرئيسية</span>
            </a>
            <a href="{{ route('portal.index') }}#specialites" class="mobile-nav-item">
                <i class="fa-solid fa-shapes"></i>
                <span>التخصصات</span>
            </a>
            <a href="{{ route('portal.register') }}" class="mobile-nav-item">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>التسجيل</span>
            </a>
            <a href="{{ route('portal.track') }}" class="mobile-nav-item">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>التتبع</span>
            </a>
            <button id="mobileThemeToggle" class="mobile-nav-item" style="background:none;border:none;cursor:pointer;" title="تبديل الوضع">
                <i class="fa-solid fa-moon"></i>
                <span>الليلي</span>
            </button>
            <button id="mobilePwaInstallBtn" class="mobile-nav-item" style="background:none;border:none;cursor:pointer;display:none;" title="تثبيت التطبيق">
                <i class="fa-solid fa-download"></i>
                <span>تثبيت</span>
            </button>
        </nav>

        <!-- Edge-to-Edge Footer (Exclusively rendered on Public Portal pages) -->
        <footer class="site-footer">
            <div style="font-size: 17px; font-weight: 900; color: #ffffff; margin-bottom: 6px; letter-spacing: 0.3px;">
                الجمهورية الجزائرية الديمقراطية الشعبية
            </div>
            <div style="font-size: 15px; font-weight: 800; color: var(--san3a-sky); margin-bottom: 14px;">
                وزارة التكوين والتعليم المهنيين
            </div>
            <div style="font-size: 13px; color: #94a3b8; font-weight: 600;">
                © 2026 منصة صنعة الرقمية (SAN3A). جميع الحقوق محفوظة.
            </div>
        </footer>
    @endunless

    <div id="mobileSidebarBackdrop" class="mobile-sidebar-backdrop" onclick="toggleSan3aAdminSidebar()"></div>

    <script>
        window.toggleSan3aAdminSidebar = function() {
            const sidebar = document.querySelector('.admin-sidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            if (sidebar) {
                const isOpen = sidebar.classList.toggle('mobile-sidebar-open');
                if (backdrop) {
                    if (isOpen) {
                        backdrop.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    } else {
                        backdrop.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                }
            }
        };

        window.openSan3aModal = function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        };

        window.closeSan3aModal = function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        };

        // --- Theme Toggle (desktop + mobile) ---
        const htmlEl = document.documentElement;
        function applyTheme(theme) {
            htmlEl.setAttribute('data-theme', theme);
            localStorage.setItem('san3a_theme', theme);
            const isDark = theme === 'dark';
            const iconHtml = isDark ? '<i class="fa-solid fa-sun"></i>' : '<i class="fa-solid fa-moon"></i>';
            const label   = isDark ? 'النهاري' : 'الليلي';
            const desktopBtn = document.getElementById('themeToggle');
            const mobileBtn  = document.getElementById('mobileThemeToggle');
            if (desktopBtn) desktopBtn.innerHTML = iconHtml;
            if (mobileBtn)  mobileBtn.innerHTML  = iconHtml + '<span>' + label + '</span>';
        }
        // Sync icon with saved theme on load
        applyTheme(localStorage.getItem('san3a_theme') || 'light');

        ['themeToggle','mobileThemeToggle'].forEach(function(id) {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', function() {
                    const cur = htmlEl.getAttribute('data-theme');
                    applyTheme(cur === 'dark' ? 'light' : 'dark');
                });
            }
        });

        // --- PWA Service Worker & Install Prompt ---
        let deferredPwaPrompt = null;

        if ('serviceWorker' in navigator) {
            const swBase = '{{ rtrim(url("/"), "/") }}';
            navigator.serviceWorker.register(swBase + '/sw.js', { scope: swBase + '/' })
                .then(reg => console.log('✅ PWA SW registered:', reg.scope))
                .catch(err => console.warn('PWA SW error:', err));
        }

        function triggerPwaInstall() {
            if (!deferredPwaPrompt) return;
            deferredPwaPrompt.prompt();
            deferredPwaPrompt.userChoice.then(choice => {
                console.log('PWA choice:', choice.outcome);
                deferredPwaPrompt = null;
                // Hide both buttons after install attempt
                ['pwaInstallBtn','mobilePwaInstallBtn'].forEach(id => {
                    const b = document.getElementById(id);
                    if (b) b.style.display = 'none';
                });
            });
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPwaPrompt = e;
            // Show desktop button
            const desktopBtn = document.getElementById('pwaInstallBtn');
            if (desktopBtn) { desktopBtn.style.display = 'inline-flex'; desktopBtn.onclick = triggerPwaInstall; }
            // Show mobile bottom-nav button
            const mobileBtn = document.getElementById('mobilePwaInstallBtn');
            if (mobileBtn) { mobileBtn.style.display = 'flex'; mobileBtn.onclick = triggerPwaInstall; }
        });

        window.addEventListener('appinstalled', () => {
            deferredPwaPrompt = null;
            ['pwaInstallBtn','mobilePwaInstallBtn'].forEach(id => {
                const b = document.getElementById(id);
                if (b) b.style.display = 'none';
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
