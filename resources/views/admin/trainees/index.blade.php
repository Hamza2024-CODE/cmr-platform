@extends('layouts.app')
@section('title', 'ملفات المتربصين المقبولين – التوجيه والشهادات')
@section('styles')
<style>
.ti-hero { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 45%, #2563eb 100%); border-radius: 24px; padding: 28px 32px; margin-bottom: 24px; position: relative; overflow: hidden; box-shadow: 0 20px 60px -10px rgba(37,99,235,0.35); }
.ti-hero::before { content: ''; position: absolute; top: -60px; left: -60px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,0.04); pointer-events: none; }
.ti-hero::after { content: ''; position: absolute; bottom: -80px; right: 60px; width: 300px; height: 300px; border-radius: 50%; background: rgba(255,255,255,0.03); pointer-events: none; }
.ti-hero-inner { position: relative; z-index: 2; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
.ti-hero-title { display: flex; align-items: center; gap: 14px; color: #fff; }
.ti-hero-icon { width: 56px; height: 56px; border-radius: 16px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); display: flex; align-items: center; justify-content: center; font-size: 26px; color: #fff; box-shadow: 0 4px 16px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.25); flex-shrink: 0; }
.ti-hero-text h1 { font-size: clamp(18px, 2.5vw, 24px); font-weight: 900; color: #fff; line-height: 1.2; margin-bottom: 4px; }
.ti-hero-text p { font-size: 13px; color: rgba(255,255,255,0.7); font-weight: 500; }
.ti-hero-badge { background: rgba(255,255,255,0.2); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.3); color: #fff; font-size: 13px; font-weight: 900; padding: 5px 16px; border-radius: 20px; margin-right: 8px; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
.ti-hero-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.ti-btn-glass { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 14px; font-size: 13px; font-weight: 800; cursor: pointer; transition: all 0.25s ease; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: #fff; text-decoration: none; white-space: nowrap; }
.ti-btn-glass:hover { background: rgba(255,255,255,0.28); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); color: #fff; }
.ti-btn-glass.green { background: rgba(22,163,74,0.25); border-color: rgba(74,222,128,0.4); }
.ti-btn-glass.green:hover { background: rgba(22,163,74,0.4); }
.ti-stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
.ti-stat-card { background: #fff; border-radius: 20px; padding: 22px 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px -4px rgba(15,23,42,0.06); transition: all 0.3s cubic-bezier(0.16,1,0.3,1); position: relative; overflow: hidden; }
.ti-stat-card::before { content: ''; position: absolute; top: 0; right: 0; width: 4px; height: 100%; border-radius: 0 20px 20px 0; }
.ti-stat-card.blue::before  { background: linear-gradient(180deg,#3b82f6,#1d4ed8); }
.ti-stat-card.green::before { background: linear-gradient(180deg,#22c55e,#16a34a); }
.ti-stat-card.amber::before { background: linear-gradient(180deg,#f59e0b,#d97706); }
.ti-stat-card.violet::before{ background: linear-gradient(180deg,#a78bfa,#7c3aed); }
.ti-stat-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -10px rgba(15,23,42,0.1); }
.ti-stat-inner { display: flex; align-items: center; gap: 16px; }
.ti-stat-icon { width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
.ti-stat-icon.blue   { background: #dbeafe; color: #1d4ed8; }
.ti-stat-icon.green  { background: #dcfce7; color: #16a34a; }
.ti-stat-icon.amber  { background: #fef3c7; color: #d97706; }
.ti-stat-num { font-size: clamp(22px, 3vw, 30px); font-weight: 900; line-height: 1; }
.ti-stat-num.blue   { color: #1d4ed8; }
.ti-stat-num.green  { color: #16a34a; }
.ti-stat-num.amber  { color: #d97706; }
.ti-stat-num.violet { color: #7c3aed; }
.ti-stat-label { font-size: 12px; color: #64748b; font-weight: 700; margin-top: 4px; }
.ti-filter-card { background: #fff; border-radius: 20px; padding: 24px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px -4px rgba(15,23,42,0.05); margin-bottom: 24px; }
.ti-filter-header { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; }
.ti-filter-header-icon { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg,#eff6ff,#dbeafe); color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 15px; }
.ti-filter-header h3 { font-size: 15px; font-weight: 800; color: #0f172a; }
.ti-filter-grid { display: grid; grid-template-columns: 2fr repeat(3, 1fr) auto; gap: 14px; align-items: end; }
.ti-form-group label { display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 7px; display: flex; align-items: center; gap: 6px; }
.ti-form-control { width: 100%; padding: 10px 14px; border-radius: 12px; border: 1.5px solid #e2e8f0; font-size: 13px; font-family: inherit; color: #0f172a; background: #f8fafc; transition: all 0.2s ease; outline: none; appearance: none; -webkit-appearance: none; }
.ti-form-control:focus { border-color: #3b82f6; background: #fff; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
.ti-filter-actions { display: flex; gap: 8px; align-items: center; }
.ti-btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; border-radius: 12px; font-size: 13px; font-weight: 800; cursor: pointer; transition: all 0.25s ease; border: none; background: linear-gradient(135deg,#3b82f6,#1d4ed8); color: #fff; box-shadow: 0 4px 14px rgba(37,99,235,0.3); white-space: nowrap; }
.ti-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(37,99,235,0.4); }
.ti-btn-secondary { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 14px; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.25s ease; border: 1.5px solid #e2e8f0; background: #f8fafc; color: #64748b; text-decoration: none; }
.ti-btn-secondary:hover { border-color: #3b82f6; color: #3b82f6; background: #eff6ff; transform: translateY(-2px); }

.ti-alert { border-radius: 16px; padding: 14px 20px; margin-bottom: 18px; display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 14px; animation: slideDown 0.4s ease; }
.ti-alert.success { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
.ti-alert.error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
@keyframes slideDown { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }

.ti-table-card { background: #fff; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px -4px rgba(15,23,42,0.05); overflow: hidden; }
.ti-table-topbar { padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.ti-table-topbar-left { display: flex; align-items: center; gap: 10px; }
.ti-table-topbar-left .icon { width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg,#eff6ff,#dbeafe); color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 15px; }
.ti-table-topbar-left h3 { font-size: 15px; font-weight: 800; color: #0f172a; }
.ti-results-badge { background: #eff6ff; color: #2563eb; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px; border: 1px solid #bfdbfe; }
.ti-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.ti-table { width: 100%; border-collapse: collapse; font-size: 13px; text-align: right; min-width: 900px; }
.ti-table thead tr { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); }
.ti-table thead th { padding: 14px 16px; font-weight: 800; font-size: 12.5px; color: rgba(255,255,255,0.9); letter-spacing: 0.3px; border: none; white-space: nowrap; }
.ti-table tbody tr { transition: all 0.2s ease; border-bottom: 1px solid #f1f5f9; }
.ti-table tbody tr:hover { background: #f8fafc !important; }
.ti-table tbody tr:last-child { border-bottom: none; }
.ti-table tbody td { padding: 14px 16px; vertical-align: middle; color: #334155; }
.row-pending-score td { background: linear-gradient(90deg, #fffbeb 0%, #fff 30%) !important; }
.row-pending-score:hover td { background: #fef3c7 !important; }

.ti-tracking-num { font-family: 'Courier New', monospace; font-size: 12px; font-weight: 800; color: #2563eb; background: #eff6ff; padding: 4px 10px; border-radius: 8px; display: inline-block; white-space: nowrap; border: 1px solid #bfdbfe; }
.ti-trainee-name-ar { font-weight: 800; font-size: 13.5px; color: #0f172a; line-height: 1.3; }
.ti-trainee-name-fr { font-size: 11px; color: #64748b; margin-top: 2px; }
.ti-trainee-phone { font-size: 11px; color: #94a3b8; font-family: monospace; margin-top: 3px; display: flex; align-items: center; gap: 4px; }
.ti-wilaya-badge { font-weight: 700; font-size: 13px; color: #0f172a; }
.ti-spec-badge { background: #dbeafe; color: #1d4ed8; padding: 4px 10px; border-radius: 10px; font-size: 11.5px; font-weight: 700; display: inline-block; border: 1px solid #bfdbfe; }
.ti-inst-name { font-weight: 700; font-size: 12.5px; color: #1e293b; line-height: 1.3; }
.ti-inst-code { font-size: 11px; color: #94a3b8; margin-top: 2px; }
.ti-no-inst { color: #cbd5e1; font-size: 12px; font-style: italic; }
.ti-score-val { font-size: clamp(18px, 2vw, 22px); font-weight: 900; line-height: 1; }
.ti-score-unit { font-size: 11px; font-weight: 600; color: #94a3b8; }
.ti-score-label { font-size: 11px; font-weight: 800; margin-top: 4px; display: flex; align-items: center; gap: 4px; }
.ti-score-pending { background: #fef3c7; color: #b45309; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #fde68a; }

.ti-action-group { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; justify-content: center; }
.ti-action-btn { padding: 7px 12px; border-radius: 10px; font-size: 11.5px; font-weight: 800; border: 1px solid transparent; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; white-space: nowrap; }
.ti-action-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
.ti-btn-score  { background: #fef3c7; color: #b45309; border-color: #fde68a; }
.ti-btn-score:hover  { background: #fde68a; color: #78350f; }
.ti-btn-cert   { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
.ti-btn-cert:hover   { background: #dbeafe; color: #1e40af; }
.ti-btn-edit   { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
.ti-btn-edit:hover   { background: #e2e8f0; color: #334155; }

.ti-empty { text-align: center; padding: 60px 24px; color: #94a3b8; }
.ti-empty i { font-size: 48px; margin-bottom: 16px; display: block; opacity: 0.4; }
.ti-empty p { font-size: 15px; font-weight: 700; color: #cbd5e1; }
.ti-pagination { padding: 16px 24px; border-top: 1px solid #f1f5f9; }

@media (max-width: 1024px) {
    .ti-stats-grid { grid-template-columns: repeat(2, 1fr); }
    .ti-filter-grid { grid-template-columns: 1fr 1fr; }
    .ti-filter-grid .ti-filter-actions { grid-column: 1 / -1; justify-content: flex-start; }
}

@media (max-width: 768px) {
    .ti-hero { padding: 20px 18px; border-radius: 16px; }
    .ti-hero-icon { width: 44px; height: 44px; font-size: 20px; }
    .ti-hero-text h1 { font-size: 16px; }
    .ti-hero-actions { gap: 8px; }
    .ti-btn-glass { padding: 8px 14px; font-size: 12px; }
    .ti-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .ti-stat-card { padding: 16px 14px; border-radius: 16px; }
    .ti-stat-icon { width: 40px; height: 40px; font-size: 18px; }
    .ti-filter-card { padding: 16px; border-radius: 16px; }
    .ti-filter-grid { grid-template-columns: 1fr; gap: 12px; }
    .ti-filter-grid .ti-filter-actions { width: 100%; }
    .ti-btn-primary { flex: 1; justify-content: center; }
    .ti-table-card { border-radius: 16px; }
    .ti-table-topbar { padding: 14px 16px; }
    .ti-pagination { padding: 12px 16px; }
    .ti-action-group { flex-direction: column; align-items: stretch; }
    .ti-action-btn { justify-content: center; }
}

@media (max-width: 480px) {
    .ti-stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .ti-stat-num { font-size: 20px; }
    .ti-hero-text h1 { font-size: 14px; }
    .ti-hero-badge { font-size: 11px; padding: 4px 12px; }
    .ti-hero-actions .ti-btn-glass span { display: none; }
}

@media print {
    .admin-sidebar, .admin-topbar, .ti-hero-actions,
    .ti-filter-card, .ti-action-group, nav, aside, .ti-pagination { display: none !important; }
    .ti-hero { background: #0f172a !important; }
    .ti-stats-grid { grid-template-columns: repeat(4, 1fr) !important; }
}

.score-progress-track { height: 10px; border-radius: 99px; background: #f1f5f9; overflow: hidden; margin: 12px 0 6px; }
.score-progress-fill { height: 100%; border-radius: 99px; transition: width 0.5s cubic-bezier(0.16,1,0.3,1), background 0.3s; background: #3b82f6; width: 0%; }
.score-quick-btns { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
.score-quick-btn { padding: 6px 14px; border-radius: 10px; font-size: 12px; font-weight: 800; cursor: pointer; border: 1.5px solid #e2e8f0; background: #f8fafc; color: #475569; transition: all 0.2s ease; }
.score-quick-btn:hover { border-color: #3b82f6; background: #eff6ff; color: #2563eb; transform: translateY(-1px); }
</style>
@endsection

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')

        @if(session('success'))
            <div class="ti-alert success">
                <i class="fa-solid fa-circle-check fa-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="ti-alert error">
                <i class="fa-solid fa-triangle-exclamation fa-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="ti-hero">
            <div class="ti-hero-inner">
                <div class="ti-hero-title">
                    <div class="ti-hero-icon"><i class="fa-solid fa-user-graduate"></i></div>
                    <div class="ti-hero-text">
                        <h1>ملفات المتربصين المقبولين <span class="ti-hero-badge"><i class="fa-solid fa-users"></i> {{ number_format($stats['total']) }} متربص</span></h1>
                        <p>إدارة المتربصين – إدخال نقطة التربص التطبيقي (‎/20) واستخراج شهادات التأهيل المهني الأولي</p>
                    </div>
                </div>
                <div class="ti-hero-actions">
                    <button onclick="window.print()" class="ti-btn-glass"><i class="fa-solid fa-print"></i> <span>طباعة القائمة</span></button>
                    <button onclick="exportCsv()" class="ti-btn-glass green"><i class="fa-solid fa-file-excel"></i> <span>تصدير CSV</span></button>
                </div>
            </div>
        </div>

        <div class="ti-stats-grid">
            <div class="ti-stat-card blue"><div class="ti-stat-inner"><div class="ti-stat-icon blue"><i class="fa-solid fa-users"></i></div><div><div class="ti-stat-num blue">{{ number_format($stats['total']) }}</div><div class="ti-stat-label">إجمالي المتربصين</div></div></div></div>
            <div class="ti-stat-card green"><div class="ti-stat-inner"><div class="ti-stat-icon green"><i class="fa-solid fa-star"></i></div><div><div class="ti-stat-num green">{{ number_format($stats['scored'] ?? 0) }}</div><div class="ti-stat-label">شُكِّلت نقطتهم</div></div></div></div>
            <div class="ti-stat-card amber"><div class="ti-stat-inner"><div class="ti-stat-icon amber"><i class="fa-solid fa-hourglass-half"></i></div><div><div class="ti-stat-num amber">{{ number_format($stats['pending']) }}</div><div class="ti-stat-label">بانتظار النقطة</div></div></div></div>
            <div class="ti-stat-card violet"><div class="ti-stat-inner"><div class="ti-stat-icon violet"><i class="fa-solid fa-chart-line"></i></div><div><div class="ti-stat-num violet">{{ $stats['avg'] ? number_format($stats['avg'], 2) : '-' }}</div><div class="ti-stat-label">المعدل العام / 20</div></div></div></div>
        </div>

        <div class="ti-filter-card">
            <div class="ti-filter-header">
                <div class="ti-filter-header-icon"><i class="fa-solid fa-filter"></i></div>
                <h3>تصفية النتائج</h3>
                @if(request()->anyFilled(['search','wilaya_id','specialite_id','score_status']))
                    <span class="ti-results-badge"><i class="fa-solid fa-circle-dot"></i> فلتر مفعّل</span>
                @endif
            </div>

            <form method="GET" action="{{ route('admin.trainees.index') }}">
                <div class="ti-filter-grid">
                    <div class="ti-form-group">
                        <label><i class="fa-solid fa-magnifying-glass"></i> بحث بالمتربص</label>
                        <input type="text" name="search" class="ti-form-control" value="{{ request('search') }}" placeholder="رقم التتبع، الاسم، اللقب...">
                    </div>

                    @if(auth()->user()?->wilaya_id === null)
                    <div class="ti-form-group">
                        <label><i class="fa-solid fa-map-location-dot"></i> الولاية</label>
                        <select name="wilaya_id" class="ti-form-control">
                            <option value="">– كافة الولايات –</option>
                            @foreach($wilayas as $w)
                                <option value="{{ $w->id }}" {{ request('wilaya_id') == $w->id ? 'selected' : '' }}>
                                    {{ $w->id < 10 ? '0'.$w->id : $w->id }} - {{ $w->name_ar }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="ti-form-group">
                        <label><i class="fa-solid fa-graduation-cap"></i> التخصص</label>
                        <select name="specialite_id" class="ti-form-control">
                            <option value="">– كافة التخصصات –</option>
                            @foreach($specialites as $sp)
                                <option value="{{ $sp->id }}" {{ request('specialite_id') == $sp->id ? 'selected' : '' }}>
                                    {{ $sp->name_ar }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ti-form-group">
                        <label><i class="fa-solid fa-star-half-stroke"></i> حالة النقطة</label>
                        <select name="score_status" class="ti-form-control">
                            <option value="">– الكل –</option>
                            <option value="scored"   {{ request('score_status') === 'scored'   ? 'selected' : '' }}>سُجِّلت النقطة</option>
                            <option value="unscored" {{ request('score_status') === 'unscored' ? 'selected' : '' }}>لم تُسجَّل بعد</option>
                        </select>
                    </div>

                    <div class="ti-filter-actions">
                        <button type="submit" class="ti-btn-primary"><i class="fa-solid fa-filter"></i> تطبيق الفلتر</button>
                        <a href="{{ route('admin.trainees.index') }}" class="ti-btn-secondary" title="إعادة تعيين الفلاتر"><i class="fa-solid fa-rotate-left"></i></a>
                    </div>
                </div>
            </form>
        </div>

        <div class="ti-table-card">
            <div class="ti-table-topbar">
                <div class="ti-table-topbar-left">
                    <div class="icon"><i class="fa-solid fa-table-list"></i></div>
                    <h3>قائمة المتربصين</h3>
                    <span class="ti-results-badge">{{ $trainees->total() }} نتيجة</span>
                </div>
                <div style="font-size: 12px; color:#94a3b8; font-weight:600;">صفحة {{ $trainees->currentPage() }} من {{ $trainees->lastPage() }}</div>
            </div>

            <div class="ti-table-wrap">
                <table class="ti-table" id="traineesTable">
                    <thead>
                        <tr>
                            <th style="width:42px;">#</th>
                            <th>رقم التتبع</th>
                            <th>المتربص (الاسم واللقب)</th>
                            <th>الولاية</th>
                            <th>التخصص المقبول فيه</th>
                            <th>المؤسسة</th>
                            <th style="text-align:center;">نقطة التطبيقي (/20)</th>
                            <th style="text-align:center;">الإجراءات والشهادة</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($trainees as $idx => $app)
                            @php
                                $pl         = $app->placement;
                                $score      = $pl?->practical_score;
                                $hasScore   = $score !== null;
                                $scoreVal   = $hasScore ? (float)$score : null;
                                $scoreColor = $hasScore
                                    ? ($scoreVal >= 16 ? '#16a34a' : ($scoreVal >= 12 ? '#2563eb' : ($scoreVal >= 10 ? '#f59e0b' : '#dc2626')))
                                    : '#94a3b8';
                            @endphp
                            <tr class="{{ $hasScore ? '' : 'row-pending-score' }}">
                                <td style="color:#94a3b8;font-size:12px;font-weight:700;">{{ ($trainees->currentPage() - 1) * $trainees->perPage() + $idx + 1 }}</td>
                                <td><span class="ti-tracking-num">{{ $app->tracking_number }}</span></td>
                                <td>
                                    <div class="ti-trainee-name-ar">{{ $app->applicant?->full_name_ar ?? '-' }}</div>
                                    <div class="ti-trainee-name-fr">{{ $app->applicant?->full_name_fr ?? '' }}</div>
                                    @if($app->applicant?->phone)<div class="ti-trainee-phone"><i class="fa-solid fa-phone" style="font-size:10px;"></i> {{ $app->applicant->phone }}</div>@endif
                                </td>
                                <td><span class="ti-wilaya-badge">{{ $app->wilaya?->name_ar ?? '-' }}</span></td>
                                <td><span class="ti-spec-badge">{{ $app->specialite?->name_ar ?? '-' }}</span></td>
                                <td>
                                    @if($pl?->institution)
                                        <div class="ti-inst-name">{{ $pl->institution->name_ar }}</div>
                                        <div class="ti-inst-code">{{ $pl->institution->code }}</div>
                                    @else
                                        <span class="ti-no-inst">غير محدد المؤسسة</span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    @if($hasScore)
                                        <div class="ti-score-val" style="color:{{ $scoreColor }};">{{ number_format($scoreVal, 2) }} <span class="ti-score-unit">/20</span></div>
                                        <div class="ti-score-label" style="color:{{ $scoreVal >= 10 ? '#16a34a' : '#dc2626' }}; justify-content:center;">
                                            @if($scoreVal >= 10) <i class="fa-solid fa-circle-check"></i> ناجح @else <i class="fa-solid fa-circle-xmark"></i> راسب @endif
                                        </div>
                                    @else
                                        <span class="ti-score-pending"><i class="fa-solid fa-clock"></i> لم تُسجَّل</span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    <div class="ti-action-group">
                                        <button onclick="openScoreModal({{ $app->id }}, '{{ addslashes($app->tracking_number) }}', '{{ addslashes($app->applicant?->full_name_ar ?? '-') }}', '{{ $score ?? '' }}', '{{ addslashes($pl?->supervisor_notes ?? '') }}', '{{ $pl?->score_recorded_at?->format('Y-m-d') ?? date('Y-m-d') }}')" class="ti-action-btn ti-btn-score" title="تسجيل نقطة التربص"><i class="fa-solid fa-star"></i> النقطة</button>
                                        <button onclick="openCertModal({{ $app->id }}, '{{ addslashes($app->applicant?->full_name_ar ?? '-') }}', '{{ addslashes($app->specialite?->duration_label ?? '3 أشهر') }}')" class="ti-action-btn ti-btn-cert" title="استخراج شهادة التأهيل المهني الأولي"><i class="fa-solid fa-certificate"></i> شهادة</button>
                                        <button onclick="openEditTraineeModal({{ $app->id }}, '{{ addslashes($app->applicant?->nom_ar ?? '') }}', '{{ addslashes($app->applicant?->prenom_ar ?? '') }}', '{{ addslashes($app->applicant?->nom_fr ?? '') }}', '{{ addslashes($app->applicant?->prenom_fr ?? '') }}', '{{ addslashes($app->applicant?->nin ?? '') }}', '{{ $app->applicant?->date_of_birth?->format('Y-m-d') ?? '' }}', '{{ $app->applicant?->gender ?? 'M' }}', '{{ addslashes($app->applicant?->phone ?? '') }}', '{{ addslashes($app->applicant?->email ?? '') }}', '{{ $app->wilaya_id }}', '{{ $app->specialite_id }}', '{{ $pl?->institution_id ?? '' }}')" class="ti-action-btn ti-btn-edit" title="تعديل الملف الكامل للمتربص"><i class="fa-solid fa-pen-to-square"></i> تعديل</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><div class="ti-empty"><i class="fa-solid fa-users-slash"></i><p>لا يوجد متربصون مطابقون للمحددات الحالية</p></div></td>流</tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($trainees->hasPages())
                <div class="ti-pagination">{{ $trainees->links() }}</div>
            @endif
        </div>
    </section>
</div>

<script>
function openScoreModal(appId, tracking, nameAr, currentScore, supervisorNotes, recordedAt) {
    document.getElementById('scoreForm').action = '/admin/trainees/' + appId + '/score';
    document.getElementById('scoreModalName').innerText     = nameAr;
    document.getElementById('scoreModalTracking').innerText = tracking;
    document.getElementById('scoreInput').value             = currentScore || '';
    document.getElementById('supervisorNotes').value        = supervisorNotes || '';
    document.getElementById('scoreDate').value              = recordedAt || new Date().toISOString().slice(0,10);
    updateScorePreview(currentScore);
    openSan3aModal('scoreModal');
}

function setScore(val) {
    document.getElementById('scoreInput').value = val;
    updateScorePreview(val);
}

function updateScorePreview(val) {
    const bar   = document.getElementById('scoreProgressBar');
    const label = document.getElementById('scoreLabel');
    const v     = parseFloat(val);

    if (isNaN(v) || val === '') {
        bar.style.width = '0%';
        label.innerHTML = '';
        return;
    }
    const pct = Math.min((v / 20) * 100, 100);
    bar.style.width = pct + '%';

    if (v >= 16) {
        bar.style.background = '#16a34a';
        label.innerHTML = '<span style="color:#16a34a;"><i class="fa-solid fa-award"></i> ممتاز (ناجح)</span>';
    } else if (v >= 14) {
        bar.style.background = '#2563eb';
        label.innerHTML = '<span style="color:#2563eb;"><i class="fa-solid fa-thumbs-up"></i> جيد جداً (ناجح)</span>';
    } else if (v >= 12) {
        bar.style.background = '#f59e0b';
        label.innerHTML = '<span style="color:#f59e0b;"><i class="fa-solid fa-circle-check"></i> جيد (ناجح)</span>';
    } else if (v >= 10) {
        bar.style.background = '#ea580c';
        label.innerHTML = '<span style="color:#ea580c;"><i class="fa-solid fa-check"></i> مقبول (ناجح)</span>';
    } else {
        bar.style.background = '#dc2626';
        label.innerHTML = '<span style="color:#dc2626;"><i class="fa-solid fa-circle-xmark"></i> راسب – أقل من 10/20</span>';
    }
}

function openCertModal(appId, traineeName, specDuration) {
    document.getElementById('certModalTraineeName').innerText = traineeName;
    document.getElementById('certForm').action = '/admin/trainees/' + appId + '/certificate';
    if (specDuration) document.getElementById('certDuration').value = specDuration;
    openSan3aModal('certModal');
}

function openEditTraineeModal(appId, nomAr, prenomAr, nomFr, prenomFr, nin, dob, gender, phone, email, wilayaId, specId, instId) {
    document.getElementById('editTraineeForm').action = '/admin/trainees/' + appId;
    document.getElementById('editNomAr').value        = nomAr;
    document.getElementById('editPrenomAr').value     = prenomAr;
    document.getElementById('editNomFr').value        = nomFr;
    document.getElementById('editPrenomFr').value     = prenomFr;
    document.getElementById('editNin').value          = nin;
    document.getElementById('editDob').value          = dob;
    document.getElementById('editGender').value       = gender;
    document.getElementById('editPhone').value        = phone;
    document.getElementById('editEmail').value        = email;
    document.getElementById('editWilayaId').value     = wilayaId;
    document.getElementById('editSpecialiteId').value = specId;
    document.getElementById('editInstitutionId').value= instId || '';
    openSan3aModal('editTraineeModal');
}

function exportCsv() {
    const table = document.getElementById('traineesTable');
    let csv = [];
    for (let i = 0; i < table.rows.length; i++) {
        let row = [], cols = table.rows[i].querySelectorAll('td, th');
        for (let j = 0; j < cols.length - 1; j++) {
            row.push('"' + cols[j].innerText.replace(/"/g, '""').trim() + '"');
        }
        csv.push(row.join(','));
    }
    const blob = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.download = 'SAN3A_Trainees_' + new Date().toISOString().slice(0,10) + '.csv';
    a.href = URL.createObjectURL(blob);
    a.click();
}

document.querySelectorAll('.ti-alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-8px)';
        setTimeout(() => el.remove(), 500);
    }, 5000);
});
</script>
@endsection
