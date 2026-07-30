<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px; width: 100%; flex-wrap: wrap;">
        <button type="button" class="mobile-sidebar-toggle-btn btn-apple btn-apple-primary" onclick="toggleSan3aAdminSidebar()" style="display: none; align-items: center; gap: 8px; font-weight: 800; padding: 8px 16px; font-size: 13px;">
            <i class="fa-solid fa-bars"></i> القائمة الرئيسية
        </button>

        <form method="GET" action="{{ route('admin.applications.index') }}" class="topbar-search-wrapper" style="margin: 0; flex: 1; min-width: 240px;">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" class="topbar-search-input" placeholder="بحث سريع عن رقم تتبع، اسم مترشح، أو تخصص..." value="{{ request('search') }}">
        </form>

    <div class="topbar-right-actions">
        <span class="year-badge-select">
            <i class="fa-solid fa-calendar-days"></i> دورة 2026
        </span>
        <a href="{{ route('portal.index') }}" class="btn-apple btn-apple-secondary" style="padding: 6px 14px; font-size: 13px;">
            <i class="fa-solid fa-globe"></i> البوابة العامة
        </a>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-apple btn-apple-secondary" style="padding: 6px 14px; font-size: 13px; cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> خروج
            </button>
        </form>
        <a href="{{ route('admin.profile.index') }}" class="btn-apple btn-apple-secondary" style="padding: 6px 14px; font-size: 13.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            @if(auth()->user()?->avatar && file_exists(public_path(ltrim(auth()->user()->avatar, '/'))))
                <img src="{{ asset(auth()->user()->avatar) }}" alt="Avatar" style="width: 26px; height: 26px; border-radius: 50%; object-fit: cover; border: 1px solid var(--san3a-sky);">
            @else
                <i class="fa-solid fa-user-circle" style="color: var(--san3a-blue); font-size: 18px;"></i>
            @endif
            <span style="font-weight: 800;">{{ auth()->user()?->name ?? 'الملف الشخصي' }}</span>
        </a>
    </div>
</div>

@if(session('success'))
    <div id="san3aFlashSuccess" style="margin: 0 24px 0; padding: 14px 20px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 14px; color: #166534; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
        {{ session('success') }}
        <button onclick="this.parentElement.remove()" style="margin-right: auto; background: none; border: none; cursor: pointer; color: #166534; font-size: 18px;">×</button>
    </div>
@endif
@if(session('error'))
    <div id="san3aFlashError" style="margin: 0 24px 0; padding: 14px 20px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 14px; color: #991b1b; font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
        {{ session('error') }}
        <button onclick="this.parentElement.remove()" style="margin-right: auto; background: none; border: none; cursor: pointer; color: #991b1b; font-size: 18px;">×</button>
    </div>
@endif

