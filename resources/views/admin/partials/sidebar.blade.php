<aside class="admin-sidebar">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 20px; padding: 0 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            @php
                $sidebarLogoUrl = \App\Models\SystemSetting::get('platform_logo_url', '/uploads/platform_logo.png');
            @endphp
            @if($sidebarLogoUrl && file_exists(public_path(ltrim($sidebarLogoUrl, '/'))))
                <img src="{{ asset($sidebarLogoUrl) }}?v=3" alt="منصة صنعة" style="height: 52px; max-width: 170px; object-fit: contain;">
            @else
                <div class="brand-badge" style="width: 44px; height: 44px; font-size: 22px;">ص</div>
            @endif
            <div>
                <div style="font-weight: 900; font-size: 16px; color: var(--san3a-text);">منصة صنعة</div>
                <div style="font-size: 11px; color: var(--san3a-blue); font-weight: 700;">لوحة التحكم والإدارة</div>
            </div>
        </div>
        <button type="button" onclick="toggleSan3aAdminSidebar()" class="mobile-sidebar-toggle-btn" style="display: none; background: rgba(239,68,68,0.1); color: #ef4444; border: none; font-size: 20px; font-weight: 900; border-radius: 50%; width: 34px; height: 34px; align-items: center; justify-content: center; cursor: pointer;">
            ×
        </button>
    </div>

    @php
        $isSuperAdmin = auth()->user()?->wilaya_id === null;
    @endphp

    <div class="sidebar-section-label">الرئيسية</div>
    <ul class="sidebar-nav-list">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> لوحة التحكم
            </a>
        </li>
    </ul>

    <div class="sidebar-section-label">إدارة التكوين والمديريات</div>
    <ul class="sidebar-nav-list">
        <li>
            <a href="{{ route('admin.applications.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-open"></i> التسجيلات والطلبات
            </a>
        </li>
        <li>
            <a href="{{ route('admin.applicants.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> قاعدة المترشحين
            </a>
        </li>
        <li>
            <a href="{{ route('admin.specialites.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.specialites.*') ? 'active' : '' }}">
                <i class="fa-solid fa-shapes"></i> التخصصات
            </a>
        </li>
        <li>
            <a href="{{ route('admin.institutions.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.institutions.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-columns"></i> المؤسسات والمراكز
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users.delegate') }}" class="sidebar-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-plus"></i> تفويض وحسابات
            </a>
        </li>
        <li>
            <a href="{{ route('admin.distribution.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.distribution.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i> التوزيع الذكي
            </a>
        </li>
        <li>
            <a href="{{ route('admin.branches.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.branches.*') || request()->routeIs('admin.branch-pv.*') ? 'active' : '' }}">
                <i class="fa-solid fa-people-roof"></i> الأفواج ومحاضر الفروع
            </a>
        </li>
        <li>
            <a href="{{ route('admin.trainees.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.trainees.*') ? 'active' : '' }}"
               style="{{ request()->routeIs('admin.trainees.*') ? '' : 'position:relative;' }}">
                <i class="fa-solid fa-id-card"></i> ملفات المتربصين
                <span style="background: #f59e0b; color: white; font-size: 9px; font-weight: 800; padding: 2px 6px; border-radius: 10px; margin-right: 4px;">نقطة /20</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.survey.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.survey.*') ? 'active' : '' }}">
                <i class="fa-solid fa-gamepad"></i> استبيان تقييم التكوين
            </a>
        </li>
    </ul>

    @if($isSuperAdmin)
    <div class="sidebar-section-label">المستندات والعمليات</div>
    <ul class="sidebar-nav-list">
        <li>
            <a href="{{ route('admin.documents.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-pdf"></i> الوثائق والشهادات
            </a>
        </li>
        <li>
            <a href="{{ route('admin.workflow.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.workflow.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bars-staggered"></i> مسار Workflow
            </a>
        </li>
        <li>
            <a href="{{ route('admin.statistics.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.statistics.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-column"></i> الإحصائيات العامة
            </a>
        </li>
    </ul>
    @endif

    <div class="sidebar-section-label">الأمن والنظام</div>
    <ul class="sidebar-nav-list">
        <li>
            <a href="{{ route('admin.profile.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-gear"></i> الملف الشخصي
            </a>
        </li>
        @if($isSuperAdmin)
        <li>
            <a href="{{ route('admin.audit.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                <i class="fa-solid fa-shield-halved"></i> سجل الأمن والتدقيق
            </a>
        </li>
        <li>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i> إعدادات النظام
            </a>
        </li>
        @endif
    </ul>

    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--san3a-border);">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-nav-item" style="width: 100%; border: none; background: transparent; cursor: pointer; color: #ef4444;">
                <i class="fa-solid fa-right-from-bracket"></i> تسجيل الخروج
            </button>
        </form>
    </div>
</aside>
