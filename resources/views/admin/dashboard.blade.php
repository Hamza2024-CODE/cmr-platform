@extends('layouts.app')

@section('title', 'مركز القيادة والتحليلات الوطنية - SAN3A Dashboard')

@section('styles')
<style>
    /* Fullscreen Enterprise Admin Dashboard Layout */
    .admin-layout-container {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 24px;
        min-height: calc(100vh - 120px);
        width: 100%;
        box-sizing: border-box;
        align-items: start;
    }

    /* Fixed Glass Sidebar */
    .admin-sidebar {
        background: var(--san3a-surface);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid var(--san3a-border);
        border-radius: var(--san3a-radius);
        padding: 24px 18px;
        box-shadow: var(--san3a-shadow);
        height: fit-content;
        position: sticky;
        top: 24px;
        width: 100%;
        box-sizing: border-box;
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

    /* Topbar */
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
        color: var(--san3a-text);
        font-size: 14px;
        font-family: inherit;
        outline: none;
    }

    .topbar-right-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .year-badge-select {
        background: var(--san3a-sky-soft);
        border: 1px solid var(--san3a-border);
        color: var(--san3a-blue);
        font-weight: 800;
        font-size: 13px;
        padding: 6px 16px;
        border-radius: 20px;
    }

    /* Dashboard Bento Header Banner */
    .dash-hero-banner {
        background: var(--san3a-gradient-hero);
        border-radius: 24px;
        padding: 32px 36px;
        color: white;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(0, 6, 26, 0.35);
        border: 1px solid rgba(110, 194, 230, 0.3);
    }

    .dash-hero-banner::after {
        content: '';
        position: absolute;
        top: -30%;
        left: -20%;
        width: 60%;
        height: 160%;
        background: radial-gradient(circle, rgba(110, 194, 230, 0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Bento Stats Grid - 4 Columns */
    .bento-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }

    .kpi-card {
        background: var(--san3a-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--san3a-border);
        border-radius: 20px;
        padding: 22px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: var(--san3a-shadow);
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        border-color: var(--san3a-sky);
        box-shadow: var(--san3a-glow);
    }

    .kpi-icon-badge {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .kpi-val {
        font-size: 32px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: var(--san3a-text);
    }

    .kpi-title {
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
    }

    .kpi-trend {
        font-size: 12px;
        font-weight: 800;
        margin-top: 10px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 12px;
    }

    .trend-up { background: #dcfce7; color: #15803d; }
    .trend-info { background: #e0f2fe; color: #0369a1; }
    .trend-warn { background: #fef3c7; color: #b45309; }

    /* Dashboard Analytics Layout Grid */
    .analytics-grid-2col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 28px;
    }

    .analytics-grid-3col {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 24px;
        margin-bottom: 28px;
    }

    .chart-box-card {
        background: var(--san3a-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--san3a-border);
        border-radius: 22px;
        padding: 24px;
        box-shadow: var(--san3a-shadow);
        position: relative;
    }

    .chart-box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--san3a-border);
    }

    .chart-box-title {
        font-size: 17px;
        font-weight: 900;
        color: var(--san3a-blue);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chart-canvas-container {
        position: relative;
        width: 100%;
        height: 250px;
    }

    /* Custom Demographics Progress List */
    .demo-bar-item {
        margin-bottom: 16px;
    }
    .demo-bar-header {
        display: flex;
        justify-content: space-between;
        font-size: 13.5px;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .demo-progress-track {
        height: 10px;
        border-radius: 10px;
        background: rgba(10, 61, 145, 0.08);
        overflow: hidden;
    }
    .demo-progress-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 1s ease;
    }

    @media (max-width: 1024px) {
        .admin-layout-container {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }
        .admin-sidebar {
            position: relative;
            top: 0;
            margin-bottom: 20px;
            width: 100%;
            padding: 16px !important;
        }
        .sidebar-nav-list {
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
            width: 100% !important;
        }
        .sidebar-nav-item {
            width: 100% !important;
            box-sizing: border-box !important;
            padding: 10px 14px !important;
            font-size: 13.5px !important;
            white-space: nowrap !important;
        }
        .topbar-search-wrapper {
            min-width: 100% !important;
            width: 100% !important;
        }
        .admin-topbar {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 12px 16px !important;
        }
        .topbar-right-actions {
            justify-content: space-between;
            flex-wrap: wrap;
            width: 100%;
        }
        .bento-kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 12px !important;
        }
        .analytics-grid-3col, .analytics-grid-2col {
            grid-template-columns: 1fr !important;
            gap: 16px !important;
        }
    }

    @media (max-width: 640px) {
        .bento-kpi-grid {
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }
        .dash-hero-banner {
            padding: 20px 16px !important;
            border-radius: 18px !important;
        }
        .dash-hero-banner h1 {
            font-size: 20px !important;
        }
        .kpi-card {
            padding: 14px !important;
            border-radius: 16px !important;
        }
        .kpi-val {
            font-size: 24px !important;
        }
        .chart-box-card {
            padding: 16px 12px !important;
            border-radius: 18px !important;
        }
        .topbar-right-actions {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 8px !important;
        }
        .topbar-right-actions a, .topbar-right-actions button, .year-badge-select {
            width: 100% !important;
            justify-content: center !important;
            box-sizing: border-box !important;
            text-align: center !important;
        }
        .sidebar-nav-list {
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
        }
    }
</style>
@endsection

@section('content')
<!-- Include Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="admin-layout-container">
    <!-- Fixed Glass Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Dashboard Content Area -->
    <section>
        <!-- Top Bar Navigation Header -->
        @include('admin.partials.topbar')

        <!-- Hero Dashboard Welcome Banner -->
        <div class="dash-hero-banner">
            <div style="position: relative; z-index: 2; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <div>
                    <span style="background: rgba(110, 194, 230, 0.2); border: 1px solid var(--san3a-sky); color: var(--san3a-sky); padding: 4px 16px; border-radius: 20px; font-size: 12px; font-weight: 800;">
                        <i class="fa-solid fa-satellite-dish"></i> مركز القيادة والإحصائيات المباشرة SAN3A Live Analytics
                    </span>
                    <h1 style="font-size: 28px; font-weight: 900; margin-top: 10px; margin-bottom: 6px;">
                        مرحباً بك، {{ auth()->user()->name }} 👋
                    </h1>
                    <p style="font-size: 14px; color: #E2E8F0; max-width: 680px; line-height: 1.6;">
                        متابعة دقيقة للتسجيلات الوطنية، التوزيع الديمغرافي للمترشحين حسب السن والجنس، نسبة شغور المقاعد البيداغوجية، ومراحل التوجيه الآلي لدورة 2026.
                    </p>
                </div>

                <div style="display: flex; gap: 12px;">
                    <a href="{{ route('admin.applications.index') }}" class="btn-apple btn-apple-primary" style="padding: 12px 22px; font-size: 14px;">
                        <i class="fa-solid fa-folder-open"></i> إدارة الطلبات
                    </a>
                    <a href="{{ route('admin.distribution.index') }}" class="btn-apple btn-apple-secondary" style="padding: 12px 22px; font-size: 14px; background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.3);">
                        <i class="fa-solid fa-wand-magic-sparkles"></i> التوزيع الذكي
                    </a>
                </div>
            </div>
        </div>

        <!-- Bento KPIs 4-Card Grid -->
        <div class="bento-kpi-grid">
            <!-- Card 1: Total Applications -->
            <div class="kpi-card">
                <div class="kpi-icon-badge" style="background: rgba(10, 61, 145, 0.1); color: var(--san3a-blue);">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div class="kpi-val">{{ number_format($totalApplications) }}</div>
                <div class="kpi-title">إجمالي التسجيلات والطلبات</div>
                <div class="kpi-trend trend-up">
                    <i class="fa-solid fa-database"></i> من قاعدة البيانات 100%
                </div>
            </div>

            <!-- Card 2: Accepted / Placed -->
            <div class="kpi-card">
                <div class="kpi-icon-badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <div class="kpi-val" style="color: #059669;">{{ number_format($acceptedCount) }}</div>
                <div class="kpi-title">الذين تم توجيههم ومقبولون</div>
                <div class="kpi-trend trend-up">
                    <i class="fa-solid fa-circle-check"></i> {{ $totalApplications > 0 ? round(($acceptedCount / $totalApplications) * 100, 1) : 100 }}% نسبة التوجيه والقبول
                </div>
            </div>

            <!-- Card 3: Pending / Unassigned -->
            <div class="kpi-card">
                <div class="kpi-icon-badge" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div class="kpi-val" style="color: #d97706;">{{ number_format($pendingCount) }}</div>
                <div class="kpi-title">الذين لم يوجهوا بعد (في الانتظار)</div>
                <div class="kpi-trend trend-warn">
                    <i class="fa-solid fa-hourglass-half"></i> قيد المعالجة والتوزيع الذكي
                </div>
            </div>

            <!-- Card 4: Applicants Database Count & Seats -->
            <div class="kpi-card">
                <div class="kpi-icon-badge" style="background: rgba(110, 194, 230, 0.15); color: var(--san3a-blue-light);">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div class="kpi-val" style="color: var(--san3a-blue-light);">{{ number_format($totalApplicants) }}</div>
                <div class="kpi-title">إجمالي قاعدة المترشحين</div>
                <div class="kpi-trend trend-info">
                    <i class="fa-solid fa-chair"></i> تغطية المقاعد: {{ $occupancyRate }}%
                </div>
            </div>
        </div>

        <!-- Demographics & Interactive Charts (Row 1: 3 Columns) -->
        <div class="analytics-grid-3col">
            
            <!-- Chart 1: Gender Distribution Donut Chart -->
            <div class="chart-box-card">
                <div class="chart-box-header">
                    <div class="chart-box-title">
                        <i class="fa-solid fa-venus-mars" style="color: #ec4899;"></i> التوزيع حسب الجنس
                    </div>
                    <span style="font-size: 12px; font-weight: 800; color: #64748b;">نسبة إناث / ذكور</span>
                </div>
                <div class="chart-canvas-container" style="height: 200px;">
                    <canvas id="genderChart"></canvas>
                </div>
                <div style="display: flex; justify-content: space-around; margin-top: 16px; padding-top: 12px; border-top: 1px dashed var(--san3a-border); font-size: 13px; font-weight: 800;">
                    <div style="color: #3b82f6;">
                        <i class="fa-solid fa-mars"></i> ذكور: {{ number_format($genderStats['male']) }} ({{ $genderStats['male_percent'] }}%)
                    </div>
                    <div style="color: #ec4899;">
                        <i class="fa-solid fa-venus"></i> إناث: {{ number_format($genderStats['female']) }} ({{ $genderStats['female_percent'] }}%)
                    </div>
                </div>
            </div>

            <!-- Chart 2: Age Group Breakdown Bar Chart -->
            <div class="chart-box-card">
                <div class="chart-box-header">
                    <div class="chart-box-title">
                        <i class="fa-solid fa-users-line" style="color: var(--san3a-blue);"></i> التوزيع حسب السن
                    </div>
                    <span style="font-size: 12px; font-weight: 800; color: var(--san3a-blue); background: var(--san3a-sky-soft); padding: 2px 8px; border-radius: 8px;">
                        الفئة المستهدفة: 15-16 سنة
                    </span>
                </div>
                <div class="chart-canvas-container" style="height: 200px;">
                    <canvas id="ageChart"></canvas>
                </div>
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 6px; margin-top: 14px; padding-top: 10px; border-top: 1px dashed var(--san3a-border); font-size: 11.5px; font-weight: 800;">
                    <span style="color: var(--san3a-blue); background: rgba(10, 61, 145, 0.08); padding: 2px 6px; border-radius: 6px;">
                        <i class="fa-solid fa-star"></i> 15-16 سنة: {{ number_format($ageStats['15_16']) }}
                    </span>
                    <span style="color: #3b82f6;">17-19: {{ number_format($ageStats['17_19']) }}</span>
                    <span style="color: #0284c7;">20-22: {{ number_format($ageStats['20_22']) }}</span>
                    <span style="color: #475569;">23-26: {{ number_format($ageStats['23_26']) }}</span>
                    <span style="color: #94a3b8;">27+: {{ number_format($ageStats['27_plus']) }}</span>
                </div>
            </div>

            <!-- Chart 3: Application Status Pie Chart -->
            <div class="chart-box-card">
                <div class="chart-box-header">
                    <div class="chart-box-title">
                        <i class="fa-solid fa-pie-chart" style="color: #10b981;"></i> حالة التوجيه والقبول
                    </div>
                    <span style="font-size: 12px; font-weight: 800; color: #64748b;">مقبول / منتظر / مرفوض</span>
                </div>
                <div class="chart-canvas-container" style="height: 200px;">
                    <canvas id="statusChart"></canvas>
                </div>
                <div style="display: flex; justify-content: space-around; margin-top: 16px; padding-top: 12px; border-top: 1px dashed var(--san3a-border); font-size: 12px; font-weight: 800;">
                    <span style="color: #10b981;"><i class="fa-solid fa-circle"></i> موجه: {{ number_format($acceptedCount) }}</span>
                    <span style="color: #f59e0b;"><i class="fa-solid fa-circle"></i> منتظر: {{ number_format($pendingCount) }}</span>
                    <span style="color: #ef4444;"><i class="fa-solid fa-circle"></i> مرفوض: {{ number_format($rejectedCount) }}</span>
                </div>
            </div>
        </div>

        <!-- Row 2: Specialty Demand & Wilaya Ranking (2 Columns) -->
        <div class="analytics-grid-2col">
            <!-- Chart 4: Top Specialties Demand (Ultra-Modern Bento Progress Cards) -->
            <div class="chart-box-card">
                <div class="chart-box-header">
                    <div class="chart-box-title">
                        <i class="fa-solid fa-shapes" style="color: var(--san3a-sky);"></i> إحصائيات التسجيلات والتوجيه حسب التخصص
                    </div>
                    <a href="{{ route('admin.specialites.index') }}" class="btn-apple btn-apple-secondary" style="font-size: 12.5px; padding: 6px 14px; border-radius: 10px; font-weight: 800; text-decoration: none;">
                        إدارة التخصصات <i class="fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <div style="display: flex; flex-direction: column; gap: 16px; max-height: 340px; overflow-y: auto; padding-left: 6px;">
                    @php
                        $maxSpecApps = max(1, $topSpecialites->first()->applications_count ?? 1);
                    @endphp
                    @forelse($topSpecialites as $index => $sp)
                        @php
                            $pct = round(($sp->applications_count / $maxSpecApps) * 100);
                        @endphp
                        <div class="demo-bar-item" style="background: var(--san3a-bg); padding: 12px 14px; border-radius: 14px; border: 1px solid var(--san3a-border);">
                            <div class="demo-bar-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <span>
                                    <strong style="color: var(--san3a-blue); background: var(--san3a-sky-soft); padding: 2px 8px; border-radius: 6px; font-size: 12px; margin-left: 6px;">
                                        #{{ $index + 1 }}
                                    </strong> 
                                    <span style="font-weight: 800; font-size: 13.5px; color: var(--san3a-text);">{{ $sp->name_ar }}</span>
                                </span>
                                <div style="display: flex; gap: 6px; align-items: center;">
                                    <span style="background: #d1fae5; color: #065f46; padding: 3px 8px; border-radius: 8px; font-size: 11px; font-weight: 800;" title="الذين تم توجيههم">
                                        <i class="fa-solid fa-user-check"></i> موجه: {{ number_format($sp->assigned_applications_count ?? 0) }}
                                    </span>
                                    <span style="background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 8px; font-size: 11px; font-weight: 800;" title="الذين لم يوجهوا بعد">
                                        <i class="fa-solid fa-clock"></i> منتظر: {{ number_format($sp->unassigned_applications_count ?? 0) }}
                                    </span>
                                    <span style="color: var(--san3a-blue); font-weight: 900; font-size: 13px;">
                                        ({{ number_format($sp->applications_count) }})
                                    </span>
                                </div>
                            </div>
                            <div class="demo-progress-track" style="height: 8px; border-radius: 8px; background: rgba(10, 61, 145, 0.08); overflow: hidden;">
                                <div class="demo-progress-fill" style="width: {{ $pct }}%; height: 100%; border-radius: 8px; background: linear-gradient(90deg, #3D8BFF 0%, #0A3D91 100%);"></div>
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: #64748b; padding: 20px;">لا توجد تخصصات مسجلة حالياً.</p>
                    @endforelse
                </div>
            </div>

            <!-- Wilayas Distribution Leaderboard -->
            <div class="chart-box-card">
                <div class="chart-box-header">
                    <div class="chart-box-title">
                        <i class="fa-solid fa-map-location-dot" style="color: #8b5cf6;"></i> التوزيع الجغرافي حسب الولايات
                    </div>
                    <span style="font-size: 12px; font-weight: 800; color: #64748b;">أعلى 10 ولايات مسجلة</span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 14px; max-height: 280px; overflow-y: auto; padding-left: 6px;">
                    @forelse($wilayaStats as $index => $w)
                        @php
                            $maxApps = max(1, $wilayaStats->first()->applications_count ?? 1);
                            $pct = round(($w->applications_count / $maxApps) * 100);
                        @endphp
                        <div class="demo-bar-item">
                            <div class="demo-bar-header">
                                <span>
                                    <strong style="color: var(--san3a-blue);">#{{ $index + 1 }}</strong> {{ $w->code }} - {{ $w->name_ar }}
                                </span>
                                <span style="color: var(--san3a-blue); font-weight: 900;">
                                    {{ number_format($w->applications_count) }} مترشح
                                </span>
                            </div>
                            <div class="demo-progress-track">
                                <div class="demo-progress-fill" style="width: {{ $pct }}%; background: linear-gradient(90deg, #0A3D91 0%, #6EC2E6 100%);"></div>
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: #64748b; padding: 20px;">لا توجد بيانات ولايات حالياً.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Row 3: Recent Applications Table (Ultra-Modern Bento Design) -->
        <div class="chart-box-card" style="margin-bottom: 28px; padding: 28px;">
            <div class="chart-box-header" style="margin-bottom: 24px; padding-bottom: 16px;">
                <div>
                    <h3 class="chart-box-title" style="font-size: 20px;">
                        <i class="fa-solid fa-bolt-lightning" style="color: #f59e0b;"></i> أحدث التسجيلات الواردة للنظام
                    </h3>
                    <p style="font-size: 13px; color: #64748b; margin-top: 4px; font-weight: 600;">
                        تحديث لحظي مباشر لطلبات المترشحين الجدد وحالات التوجيه والقبول
                    </p>
                </div>
                <a href="{{ route('admin.applications.index') }}" class="btn-apple btn-apple-secondary" style="font-size: 13px; padding: 10px 20px; border-radius: 14px;">
                    عرض كافة الطلبات <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
                    <thead>
                        <tr style="background: var(--san3a-bg); text-align: right; color: #64748b; font-size: 13px; font-weight: 800;">
                            <th style="padding: 14px 20px; border-radius: 14px 0 0 14px;">رمز التتبع</th>
                            <th style="padding: 14px 20px;">اسم المترشح</th>
                            <th style="padding: 14px 20px;">السن / الجنس</th>
                            <th style="padding: 14px 20px;">الولاية</th>
                            <th style="padding: 14px 20px;">التخصص المرغوب</th>
                            <th style="padding: 14px 20px;">الحالة</th>
                            <th style="padding: 14px 20px; border-radius: 0 14px 14px 0;">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentApplications as $app)
                            <tr style="background: var(--san3a-surface); border: 1px solid var(--san3a-border); box-shadow: 0 4px 14px rgba(0,0,0,0.03); transition: all 0.25s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                                <td style="padding: 16px 20px; font-family: monospace; font-weight: 900; color: var(--san3a-blue); border-radius: 16px 0 0 16px;">
                                    <span style="background: var(--san3a-sky-soft); padding: 6px 12px; border-radius: 10px;">
                                        {{ $app->tracking_number }}
                                    </span>
                                </td>
                                <td style="padding: 16px 20px; font-weight: 800; color: var(--san3a-text);">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 38px; height: 38px; border-radius: 12px; background: linear-gradient(135deg, #0A3D91 0%, #3D8BFF 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 15px;">
                                            {{ mb_substr($app->applicant?->nom_ar ?? 'م', 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 800; font-size: 14.5px;">{{ $app->applicant ? $app->applicant->full_name_ar : 'مترشح مسجل' }}</div>
                                            <div style="font-size: 11px; color: #94a3b8; font-weight: 600;">متربص جديد</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 16px 20px; font-weight: 700;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-weight: 800; font-size: 14px;">{{ $app->applicant ? $app->applicant->age . ' سنة' : '-' }}</span>
                                        @if($app->applicant?->gender == 'F')
                                            <span style="background: #fce7f3; color: #be185d; font-size: 11.5px; font-weight: 800; padding: 3px 10px; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                                <i class="fa-solid fa-venus"></i> أنثى
                                            </span>
                                        @else
                                            <span style="background: #dbeafe; color: #1e40af; font-size: 11.5px; font-weight: 800; padding: 3px 10px; border-radius: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                                <i class="fa-solid fa-mars"></i> ذكر
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 16px 20px; font-weight: 800;">
                                    <span style="background: rgba(148, 163, 184, 0.12); color: var(--san3a-text); padding: 4px 12px; border-radius: 10px; font-size: 13px;">
                                        <i class="fa-solid fa-location-dot" style="color: #ef4444;"></i> {{ $app->wilaya ? $app->wilaya->name_ar : '-' }}
                                    </span>
                                </td>
                                <td style="padding: 16px 20px; font-weight: 800; color: var(--san3a-blue);">
                                    <span style="background: var(--san3a-sky-soft); padding: 6px 14px; border-radius: 12px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-graduation-cap"></i> {{ $app->specialite ? $app->specialite->name_ar : '-' }}
                                    </span>
                                </td>
                                <td style="padding: 16px 20px;">
                                    @if(in_array($app->status, ['accepted', 'assigned']))
                                        <span style="background: #dcfce7; color: #166534; font-size: 12.5px; font-weight: 800; padding: 6px 14px; border-radius: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-circle-check"></i> مقبول وموجه
                                        </span>
                                    @elseif($app->status == 'rejected')
                                        <span style="background: #fef2f2; color: #991b1b; font-size: 12.5px; font-weight: 800; padding: 6px 14px; border-radius: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-circle-xmark"></i> غير متاح
                                        </span>
                                    @else
                                        <span style="background: #fef3c7; color: #92400e; font-size: 12.5px; font-weight: 800; padding: 6px 14px; border-radius: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-hourglass-half"></i> قيد المراجعة
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 16px 20px; font-size: 12.5px; color: #64748b; font-weight: 700; border-radius: 0 16px 16px 0;">
                                    {{ $app->created_at ? $app->created_at->diffForHumans() : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; color: #64748b; padding: 32px; font-weight: 800;">لا توجد تسجيلات حديثة.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Chart.js Live Rendering Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    
    // 1. Gender Donut Chart (ذكور vs إناث)
    const ctxGender = document.getElementById('genderChart').getContext('2d');
    new Chart(ctxGender, {
        type: 'doughnut',
        data: {
            labels: ['ذكور (Male)', 'إناث (Female)'],
            datasets: [{
                data: [{{ $genderStats['male'] }}, {{ $genderStats['female'] }}],
                backgroundColor: ['#3b82f6', '#ec4899'],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ' ' + context.label + ': ' + context.raw + ' مترشح';
                        }
                    }
                }
            },
            cutout: '68%'
        }
    });

    // 2. Age Distribution Bar Chart (الفئات العمرية)
    const ctxAge = document.getElementById('ageChart').getContext('2d');
    new Chart(ctxAge, {
        type: 'bar',
        data: {
            labels: ['15-16 سنة (الرئيسية)', '17-19 سنة', '20-22 سنة', '23-26 سنة', '+27 سنة'],
            datasets: [{
                label: 'عدد المترشحين',
                data: [
                    {{ $ageStats['15_16'] }},
                    {{ $ageStats['17_19'] }},
                    {{ $ageStats['20_22'] }},
                    {{ $ageStats['23_26'] }},
                    {{ $ageStats['27_plus'] }}
                ],
                backgroundColor: [
                    '#0A3D91', // Highlight main age 15-16
                    '#3D8BFF',
                    '#6EC2E6',
                    '#94a3b8',
                    '#cbd5e1'
                ],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 3. Status Pie Chart (حالة القبول والتوجيه)
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'pie',
        data: {
            labels: ['مقبول وموجه', 'قيد المراجعة', 'غير متاح'],
            datasets: [{
                data: [{{ $acceptedCount }}, {{ $pendingCount }}, {{ $rejectedCount }}],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 3,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endsection
