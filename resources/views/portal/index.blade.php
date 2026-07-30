@extends('layouts.app')

@section('title', 'SAN3A - تعلّم صنعة واصنع مستقبلك')

@section('styles')
<style>
    /* Hero Banner Matched to Official Poster Palette */
    .bento-hero {
        background: var(--san3a-gradient-hero);
        border-radius: 28px;
        padding: 48px 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 40px;
        box-shadow: 0 20px 50px -10px rgba(0, 6, 26, 0.4);
        border: 1px solid rgba(110, 194, 230, 0.25);
    }

    .bento-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(110, 194, 230, 0.12) 0%, transparent 60%);
        pointer-events: none;
    }

    .hero-flex-layout {
        display: flex;
        align-items: center;
        gap: 48px;
        justify-content: space-between;
        position: relative;
        z-index: 2;
    }

    .hero-text-side {
        flex: 1.1;
        text-align: right;
    }

    .hero-image-side {
        flex: 0.9;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .hero-poster-img {
        width: 100%;
        max-width: 440px;
        height: auto;
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(0, 6, 26, 0.7), var(--san3a-glow);
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.4s ease;
    }

    .hero-poster-img:hover {
        transform: scale(1.02) translateY(-4px);
    }

    .ministry-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(110, 194, 230, 0.18);
        border: 1px solid var(--san3a-sky);
        color: var(--san3a-sky);
        padding: 8px 24px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 20px;
        box-shadow: 0 4px 14px rgba(110, 194, 230, 0.2);
    }

    .hero-title {
        font-size: 46px;
        font-weight: 900;
        margin-bottom: 18px;
        line-height: 1.25;
        letter-spacing: -1px;
        color: #FFFFFF;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
    }

    .hero-subtitle {
        font-size: 18px;
        color: #E2E8F0;
        margin-bottom: 36px;
        font-weight: 500;
        line-height: 1.7;
    }

    /* Bento Stats Grid - 4 Columns */
    .bento-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-top: 40px;
        width: 100%;
        position: relative;
        z-index: 2;
    }

    .bento-stat-card {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 22px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .bento-stat-card:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: var(--san3a-sky);
        transform: translateY(-4px);
    }

    .stat-number {
        font-size: 38px;
        font-weight: 900;
        color: var(--san3a-sky);
        line-height: 1;
        margin-bottom: 6px;
        text-shadow: 0 0 15px rgba(110, 194, 230, 0.4);
    }

    .stat-label {
        font-size: 14px;
        font-weight: 700;
        color: #F8FAFC;
    }

    .discovery-header {
        text-align: center;
        margin: 56px 0 32px;
    }

    .discovery-title {
        font-size: 34px;
        font-weight: 900;
        color: var(--san3a-text);
        margin-bottom: 8px;
    }

    .discovery-sub {
        font-size: 16px;
        color: #64748b;
        font-weight: 600;
    }

    .search-filter-box {
        max-width: 860px;
        margin: 0 auto 40px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        align-items: center;
    }

    .search-input-wrapper {
        position: relative;
        width: 100%;
    }

    .search-input-wrapper i {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--san3a-sky);
        font-size: 18px;
    }

    .search-input {
        width: 100%;
        padding: 18px 54px 18px 20px;
        border-radius: 18px;
        border: 1px solid var(--san3a-border);
        background: var(--san3a-surface);
        backdrop-filter: blur(15px);
        font-size: 16px;
        font-family: inherit;
        color: var(--san3a-text);
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--san3a-sky);
        box-shadow: var(--san3a-glow);
    }

    .filter-pills-bar {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pill-filter {
        padding: 10px 22px;
        border-radius: 30px;
        border: 1px solid var(--san3a-border);
        background: var(--san3a-surface);
        color: var(--san3a-text);
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .pill-filter.active, .pill-filter:hover {
        background: var(--san3a-blue);
        color: white;
        border-color: var(--san3a-blue);
        box-shadow: 0 4px 14px rgba(10, 61, 145, 0.3);
    }

    /* Specialty Grid - Responsive Layout */
    .specialties-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px;
    }

    .spec-bento-card {
        background: var(--san3a-surface);
        backdrop-filter: blur(20px);
        border: 1.5px solid var(--san3a-border);
        border-radius: 26px;
        padding: 30px 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.05);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .spec-bento-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0; left: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #60a5fa, #2563eb);
        opacity: 0;
        transition: opacity 0.35s ease;
    }

    .spec-bento-card:hover {
        transform: translateY(-10px) scale(1.025);
        border-color: #3b82f6;
        box-shadow: 0 20px 45px -12px rgba(37, 99, 235, 0.22);
    }

    .spec-bento-card:hover::before {
        opacity: 1;
    }

    .card-icon-box {
        width: 62px;
        height: 62px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 22px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.12);
        position: relative;
    }

    .card-icon-box i {
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.3s ease;
    }

    .spec-bento-card:hover .card-icon-box {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.35);
    }

    .spec-bento-card:hover .card-icon-box i {
        transform: scale(1.22) rotate(-8deg);
        color: #ffffff !important;
    }

    .spec-bento-card .btn-open-modal {
        transition: all 0.3s ease;
    }

    .spec-bento-card .btn-open-modal i {
        transition: transform 0.3s ease;
    }

    .spec-bento-card:hover .btn-open-modal {
        background: #1d4ed8;
        color: #ffffff;
        border-color: #1d4ed8;
        box-shadow: 0 6px 18px rgba(29, 78, 216, 0.3);
    }

    .spec-bento-card:hover .btn-open-modal i {
        transform: translateX(-5px);
    }

    .spec-modal-backdrop {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 6, 26, 0.82);
        backdrop-filter: blur(15px);
        z-index: 10000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .spec-modal-card {
        background: var(--san3a-surface);
        backdrop-filter: blur(25px);
        border: 1px solid var(--san3a-sky);
        border-radius: 24px;
        max-width: 620px;
        width: 100%;
        padding: 36px;
        box-shadow: var(--san3a-glow);
        position: relative;
    }

    .cta-card {
        background: var(--san3a-gradient-hero);
        border: 1px solid rgba(110, 194, 230, 0.3);
        border-radius: 28px;
        padding: 56px 40px;
        color: white;
        text-align: center;
        margin-top: 64px;
        box-shadow: var(--san3a-shadow);
    }

    @media (max-width: 1100px) {
        .specialties-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .bento-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 900px) {
        .hero-flex-layout { flex-direction: column; text-align: center; }
        .hero-text-side { text-align: center; }
        .hero-title { font-size: 34px; }
        .hero-subtitle { font-size: 15px; }
        .bento-hero { padding: 36px 20px; }
    }

    @media (max-width: 640px) {
        .specialties-grid { grid-template-columns: 1fr; }
        .bento-stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<!-- Hero Section Matched to Poster Palette -->
<div class="bento-hero">
    <div class="hero-flex-layout">
        <div class="hero-text-side">
            <div class="ministry-tag">
                وزارة التكوين والتعليم المهنيين
            </div>
            <div class="hero-title">تعلّم صنعة<br>واصنع مستقبلك</div>
            <div class="hero-subtitle">
                {{ \App\Models\SystemSetting::get('hero_subtitle', 'مراكز التكوين المهني تفتح أبوابها لكل شاب من 15 إلى 16 سنة في 6 تخصصات لاكتساب مهارات حقيقية') }}
            </div>

            <a href="{{ route('portal.register') }}" class="btn-apple btn-apple-primary" style="padding: 16px 38px; font-size: 18px;">
                التسجيل في دورة 2026 <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <div class="hero-image-side">
            <img src="{{ asset('hero.png') }}" alt="صنعة 2026 - وزارة التكوين والتعليم المهنيين" class="hero-poster-img">
        </div>
    </div>

    <!-- Bento Stats Grid -->
    <div class="bento-stats-grid">
        <div class="bento-stat-card">
            <div class="stat-number" data-target="{{ $stats['total_wilayas'] }}">0</div>
            <div class="stat-label">ولاية</div>
        </div>
        <div class="bento-stat-card">
            <div class="stat-number" data-target="{{ $stats['total_specialites'] }}">0</div>
            <div class="stat-label">تخصص مهني</div>
        </div>
        <div class="bento-stat-card">
            <div class="stat-number" data-target="{{ $stats['total_available_seats'] }}">0</div>
            <div class="stat-label">مقعد متاح</div>
        </div>
        <div class="bento-stat-card">
            <div class="stat-number" data-target="{{ $stats['today_applications'] }}">0</div>
            <div class="stat-label">التسجيلات اليوم</div>
        </div>
    </div>
</div>

<!-- Specialty Discovery Experience -->
<div id="specialites" class="discovery-header">
    <div class="discovery-title">التخصصات المتاحة</div>
    <div class="discovery-sub">ابحث عن التخصص الذي يناسبك واكتشف تفاصيل مسيرتك المهنية</div>
</div>

<div class="search-filter-box">
    <div class="search-input-wrapper">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="specSearchInput" class="search-input" placeholder="🔍 ابحث عن تخصص...">
    </div>

    <div class="filter-pills-bar">
        <button class="pill-filter active" data-cat="">الكل</button>
        <button class="pill-filter" data-cat="تطوير المواقع">تطوير المواقع والتطبيقات</button>
        <button class="pill-filter" data-cat="أمن الشبكات">أمن الشبكات والأنظمة</button>
        <button class="pill-filter" data-cat="الصيانة الصناعية">الصيانة الصناعية والآلية</button>
        <button class="pill-filter" data-cat="الطاقات المتجددة">الطاقات المتجددة</button>
    </div>
</div>

<!-- Specialty Cards Grid -->
@php
    $getSpecIcon = function($code, $name_ar) {
        $c = strtoupper($code);
        $n = $name_ar;

        if (str_contains($c, 'DEV') || str_contains($n, 'مواقع') || str_contains($n, 'تطبيق')) {
            return ['icon' => 'fa-laptop-code', 'bg' => '#eff6ff', 'color' => '#1d4ed8', 'border' => '#bfdbfe'];
        }
        if (str_contains($c, 'NET') || str_contains($c, 'SEC') || str_contains($n, 'أمن') || str_contains($n, 'شبكات')) {
            return ['icon' => 'fa-shield-halved', 'bg' => '#f5f3ff', 'color' => '#7c3aed', 'border' => '#ddd6fe'];
        }
        if (str_contains($c, 'PLOMB') || str_contains($n, 'سباكة') || str_contains($n, 'صرف')) {
            return ['icon' => 'fa-faucet-drip', 'bg' => '#ecfeff', 'color' => '#0891b2', 'border' => '#cffafe'];
        }
        if (str_contains($c, 'MACON') || str_contains($n, 'بناء') || str_contains($n, 'أشغال')) {
            return ['icon' => 'fa-trowel-bricks', 'bg' => '#fff7ed', 'color' => '#c2410c', 'border' => '#ffedd5'];
        }
        if (str_contains($c, 'BOIS') || str_contains($n, 'تجصيص') || str_contains($n, 'نجارة') || str_contains($n, 'BA13')) {
            return ['icon' => 'fa-border-all', 'bg' => '#fefce8', 'color' => '#a16207', 'border' => '#fef08a'];
        }
        if (str_contains($c, 'COUTURE') || str_contains($n, 'خياطة') || str_contains($n, 'تفصيل')) {
            return ['icon' => 'fa-scissors', 'bg' => '#fff1f2', 'color' => '#e11d48', 'border' => '#ffe4e6'];
        }
        if (str_contains($c, 'ELEC') || str_contains($n, 'كهرباء')) {
            return ['icon' => 'fa-plug-circle-bolt', 'bg' => '#fefce8', 'color' => '#ca8a04', 'border' => '#fef08a'];
        }
        if (str_contains($c, 'ENRG') || str_contains($n, 'طاقات') || str_contains($n, 'شمسية')) {
            return ['icon' => 'fa-solar-panel', 'bg' => '#ecfdf5', 'color' => '#059669', 'border' => '#a7f3d0'];
        }
        if (str_contains($c, 'INFO') || str_contains($n, 'إعلام آلي')) {
            return ['icon' => 'fa-desktop', 'bg' => '#eef2ff', 'color' => '#4f46e5', 'border' => '#c7d2fe'];
        }
        if (str_contains($c, 'AUTO-IND') || str_contains($n, 'آلية') || str_contains($n, 'صيانة')) {
            return ['icon' => 'fa-gears', 'bg' => '#f8fafc', 'color' => '#475569', 'border' => '#e2e8f0'];
        }
        if (str_contains($c, 'AUTO-MEC') || str_contains($n, 'سيارات') || str_contains($n, 'محرك')) {
            return ['icon' => 'fa-car-wrench', 'bg' => '#fef2f2', 'color' => '#dc2626', 'border' => '#fecaca'];
        }
        if (str_contains($n, 'طبخ') || str_contains($n, 'حلويات')) {
            return ['icon' => 'fa-utensils', 'bg' => '#fff7ed', 'color' => '#ea580c', 'border' => '#ffedd5'];
        }
        if (str_contains($n, 'تبريد') || str_contains($n, 'تكييف')) {
            return ['icon' => 'fa-snowflake', 'bg' => '#f0f9ff', 'color' => '#0284c7', 'border' => '#bae6fd'];
        }

        return ['icon' => 'fa-screwdriver-wrench', 'bg' => '#eff6ff', 'color' => '#1d4ed8', 'border' => '#bfdbfe'];
    };
@endphp

<div class="specialties-grid" id="specialtiesGrid">
    @forelse($specialites as $spec)
        @php $meta = $getSpecIcon($spec->code, $spec->name_ar); @endphp
        <div class="spec-bento-card" data-title="{{ $spec->name_ar }}" data-code="{{ $spec->code }}" data-fr="{{ $spec->name_fr }}" data-seats="{{ $spec->total_seats ?: 24 }}" data-id="{{ $spec->id }}">
            <div>
                <div class="card-icon-box" style="background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; border-color: {{ $meta['border'] }};">
                    <i class="fa-solid {{ $meta['icon'] }}"></i>
                </div>

                <div style="font-size: 20px; font-weight: 800; color: var(--san3a-text); margin-bottom: 4px;">{{ $spec->name_ar }}</div>
                <div style="font-size: 13px; color: #64748b; font-weight: 600; margin-bottom: 20px;">{{ $spec->code }} — {{ $spec->name_fr }}</div>
            </div>

            <div>
                <div style="border-top: 1px dashed var(--san3a-border); padding-top: 14px; display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; color: var(--san3a-text);">
                    <span><i class="fa-solid fa-user-clock"></i> السن: {{ $spec->min_age }} - {{ $spec->max_age }} سنة</span>
                    <span style="color: var(--san3a-blue);"><i class="fa-solid fa-chair"></i> المقاعد: {{ $spec->total_seats ?: 24 }}</span>
                </div>

                <button class="btn-apple btn-apple-secondary btn-open-modal" style="width: 100%; margin-top: 16px; justify-content: center;"
                        data-name="{{ $spec->name_ar }}" data-code="{{ $spec->code }}" data-fr="{{ $spec->name_fr }}" data-seats="{{ $spec->total_seats ?: 24 }}" data-id="{{ $spec->id }}">
                    التفاصيل <i class="fa-solid fa-arrow-left"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="apple-card" style="grid-column: 1 / -1; text-align: center; color: #64748b; padding: 48px;">
            <i class="fa-solid fa-box-open" style="font-size: 40px; color: var(--san3a-sky); margin-bottom: 16px;"></i>
            <p>لا توجد تخصصات مطابقة للبحث.</p>
        </div>
    @endforelse
</div>

<!-- Interactive Survey Challenge Banner -->
<div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); border-radius: 28px; padding: 40px; color: white; margin-top: 56px; border: 1.5px solid rgba(56, 189, 248, 0.35); box-shadow: 0 20px 50px -10px rgba(15, 23, 42, 0.45); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px;">
    <div style="max-width: 580px;">
        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(56, 189, 248, 0.18); border: 1px solid #38bdf8; color: #38bdf8; padding: 6px 18px; border-radius: 20px; font-size: 13px; font-weight: 800; margin-bottom: 14px;">
            <i class="fa-solid fa-gamepad"></i> تحدي تقييم تجربة التكوين
        </div>
        <h3 style="font-size: 28px; font-weight: 900; margin-bottom: 8px; color: #ffffff;">شاركنا رأيك في برنامج صنعة 2026</h3>
        <p style="font-size: 15px; color: #e2e8f0; font-weight: 500; line-height: 1.6;">
            ساعدنا في تطوير وتحديث ورشات التكوين المهني من خلال إجابتك التفاعلية السريعة في هذا التحدي.
        </p>
    </div>
    <button onclick="openSan3aSurveyModal()" class="btn-apple btn-apple-primary" style="padding: 16px 36px; font-size: 16.5px; background: #38bdf8; color: #0f172a; border-color: #38bdf8;">
        خوض التحدي والتقييم الآن <i class="fa-solid fa-trophy"></i>
    </button>
</div>

<!-- CTA Card -->
<div class="cta-card">
    <h2 style="font-size: 34px; font-weight: 900; margin-bottom: 12px;">جاهز لتعلّم صنعتك؟</h2>
    <p style="font-size: 18px; color: #E2E8F0; max-width: 600px; margin: 0 auto 28px; font-weight: 500;">
        انضم إلى آلاف الشباب الجزائري الذين بنوا مستقبلهم المهني بأيديهم
    </p>
    <a href="{{ route('portal.register') }}" class="btn-apple btn-apple-primary" style="padding: 16px 38px; font-size: 18px;">
        ابدأ مسيرتك الآن <i class="fa-solid fa-arrow-left"></i>
    </a>
</div>

<!-- Apple Specialty Details Modal -->
<div class="spec-modal-backdrop" id="specModal">
    <div class="spec-modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 22px; font-weight: 900; color: var(--san3a-blue);" id="mSpecTitle">تفاصيل التخصص</h3>
            <button type="button" id="mSpecClose" style="background: transparent; border: none; font-size: 24px; cursor: pointer; color: var(--san3a-text);">&times;</button>
        </div>

        <div style="background: var(--san3a-sky-soft); padding: 20px; border-radius: 16px; margin-bottom: 20px; border: 1px solid rgba(110, 194, 230, 0.3);">
            <div style="font-size: 14px; font-weight: 700; color: var(--san3a-blue); margin-bottom: 6px;" id="mSpecCode">CODE</div>
            <div style="font-size: 15px; font-weight: 600; color: var(--san3a-text);" id="mSpecFr">French Title</div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 14px; margin-bottom: 24px;">
            <div style="background: var(--san3a-surface); padding: 14px; border-radius: 12px; border: 1px solid var(--san3a-border);">
                <span style="color: #64748b; display: block; font-size: 12px; font-weight: 700;">السن المسموح</span>
                <strong style="color: var(--san3a-text);"><i class="fa-solid fa-user-clock" style="color: var(--san3a-sky);"></i> من 15 إلى 26 سنة</strong>
            </div>
            <div style="background: var(--san3a-surface); padding: 14px; border-radius: 12px; border: 1px solid var(--san3a-border);">
                <span style="color: #64748b; display: block; font-size: 12px; font-weight: 700;">المقاعد المتاحة</span>
                <strong style="color: var(--san3a-blue);"><i class="fa-solid fa-chair" style="color: var(--san3a-sky);"></i> <span id="mSpecSeats">24</span> مقعد</strong>
            </div>
        </div>

        <p style="font-size: 14px; color: var(--san3a-text); line-height: 1.7; margin-bottom: 28px;">
            يمنح هذا التخصص المتربص مهارات علمية وتقنية عالية تضمن له الانخراط السريع في سوق العمل واكتساب خبرة مهنية تطبيقية في مراكز التكوين والتعليم المهنيين.
        </p>

        <a href="{{ route('portal.register') }}" class="btn-apple btn-apple-primary" style="width: 100%; padding: 14px; font-size: 16px; text-align: center; justify-content: center;" id="mSpecRegisterBtn">
            التسجيل في هذا التخصص الآن <i class="fa-solid fa-arrow-left"></i>
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.stat-number');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 1200;
            const increment = target / (duration / 16);
            let current = 0;
            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.innerText = Math.ceil(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.innerText = target;
                }
            };
            updateCounter();
        });
    });

    const searchInput = document.getElementById('specSearchInput');
    const filterPills = document.querySelectorAll('.pill-filter');
    const cards = document.querySelectorAll('.spec-bento-card');

    function filterCards() {
        const query = searchInput.value.toLowerCase().trim();
        const activeCat = document.querySelector('.pill-filter.active').getAttribute('data-cat').toLowerCase();

        cards.forEach(card => {
            const title = card.getAttribute('data-title').toLowerCase();
            const code = card.getAttribute('data-code').toLowerCase();

            const matchesSearch = title.includes(query) || code.includes(query);
            const matchesCat = activeCat === '' || title.includes(activeCat);

            if (matchesSearch && matchesCat) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterCards);
    filterPills.forEach(pill => {
        pill.addEventListener('click', () => {
            filterPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            filterCards();
        });
    });

    const specModal = document.getElementById('specModal');
    const mSpecClose = document.getElementById('mSpecClose');

    document.querySelectorAll('.btn-open-modal').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const name = btn.getAttribute('data-name');
            const code = btn.getAttribute('data-code');
            const fr = btn.getAttribute('data-fr');
            const seats = btn.getAttribute('data-seats');
            const specId = btn.getAttribute('data-id');

            document.getElementById('mSpecTitle').innerText = name;
            document.getElementById('mSpecCode').innerText = 'رمز التخصص: ' + code;
            document.getElementById('mSpecFr').innerText = fr;
            document.getElementById('mSpecSeats').innerText = seats;
            document.getElementById('mSpecRegisterBtn').href = `{{ route('portal.register') }}?specialite_id=${specId}`;

            specModal.style.display = 'flex';
        });
    });

    mSpecClose.addEventListener('click', () => specModal.style.display = 'none');
</script>

@include('portal.partials.survey-modal')
@endsection
