@extends('layouts.app')

@section('title', 'تحليلات استبيان تقييم التكوين - SAN3A')

@section('styles')
<style>
    .sv-admin-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
    .sv-stat-card {
        background: #ffffff; border-radius: 20px; padding: 22px 20px; border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15,23,42,0.06); transition: all 0.3s ease; position: relative; overflow: hidden;
    }
    .sv-stat-card::before { content: ''; position: absolute; top: 0; right: 0; width: 4px; height: 100%; }
    .sv-stat-card.blue::before { background: linear-gradient(180deg, #38bdf8, #1d4ed8); }
    .sv-stat-card.navy::before { background: linear-gradient(180deg, #1e3a8a, #0f172a); }
    .sv-stat-card.sky::before  { background: linear-gradient(180deg, #0284c7, #38bdf8); }
    .sv-stat-card.slate::before{ background: linear-gradient(180deg, #64748b, #334155); }

    .sv-stat-inner { display: flex; align-items: center; gap: 16px; }
    .sv-stat-icon {
        width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
        font-size: 22px; flex-shrink: 0; background: #eff6ff; color: #1d4ed8;
    }
    .sv-stat-num { font-size: 28px; font-weight: 900; line-height: 1; color: #0f172a; }
    .sv-stat-label { font-size: 12.5px; color: #64748b; font-weight: 700; margin-top: 4px; }

    .sv-charts-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px; }
    .sv-card-box {
        background: #ffffff; border-radius: 20px; padding: 24px; border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15,23,42,0.05);
    }
    .sv-card-header {
        display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;
    }
    .sv-card-header h3 { font-size: 16px; font-weight: 900; color: #0f172a; display: flex; align-items: center; gap: 8px; }

    .sv-criteria-row { margin-bottom: 14px; }
    .sv-criteria-meta { display: flex; justify-content: space-between; font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 4px; }
    .sv-progress-track { height: 10px; border-radius: 99px; background: #f1f5f9; overflow: hidden; }
    .sv-progress-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg, #1d4ed8, #38bdf8); transition: width 0.6s ease; }

    .sv-table { width: 100%; border-collapse: collapse; font-size: 13px; text-align: right; }
    .sv-table thead tr { background: #0f172a; color: #ffffff; }
    .sv-table thead th { padding: 12px 14px; font-weight: 800; font-size: 12px; border: none; white-space: nowrap; }
    .sv-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: all 0.2s ease; }
    .sv-table tbody tr:hover { background: #f8fafc; }
    .sv-table tbody td { padding: 12px 14px; vertical-align: middle; color: #334155; }

    @media (max-width: 1024px) {
        .sv-admin-grid { grid-template-columns: repeat(2, 1fr); }
        .sv-charts-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')

        @if(session('success'))
            <div style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;padding:14px 20px;border-radius:16px;margin-bottom:20px;font-weight:800;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Hero Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); border-radius: 24px; padding: 28px 32px; margin-bottom: 24px; color: #fff; box-shadow: 0 20px 50px -10px rgba(15,23,42,0.35);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div style="width: 54px; height: 54px; border-radius: 16px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <h1 style="font-size: 24px; font-weight: 900; color: #fff; margin-bottom: 4px;">تحليلات استبيان تقييم التكوين المهني</h1>
                        <p style="font-size: 13px; color: rgba(255,255,255,0.8); font-weight: 500;">لوحة متابعة إحصائيات المشاركين ومؤشرات جودة التأطير والتجهيزات عبر الولايات</p>
                    </div>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('admin.survey.questions') }}" class="btn-apple btn-apple-secondary" style="background: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.3); color: #fff;">
                        <i class="fa-solid fa-pen-to-square"></i> إدارة الأسئلة
                    </a>
                    <a href="{{ route('admin.survey.export') }}" class="btn-apple btn-apple-primary" style="background: #38bdf8; color: #0f172a; border-color: #38bdf8;">
                        <i class="fa-solid fa-file-excel"></i> تصدير البيانات (CSV)
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Stat Summary Cards -->
        <div class="sv-admin-grid">
            <div class="sv-stat-card blue">
                <div class="sv-stat-inner">
                    <div class="sv-stat-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <div class="sv-stat-num">{{ number_format($analytics['total_participants']) }}</div>
                        <div class="sv-stat-label">إجمالي المشاركين في التقييم</div>
                    </div>
                </div>
            </div>

            <div class="sv-stat-card sky">
                <div class="sv-stat-inner">
                    <div class="sv-stat-icon" style="background:#e0f2fe;color:#0284c7;"><i class="fa-solid fa-star-half-stroke"></i></div>
                    <div>
                        <div class="sv-stat-num" style="color:#0284c7;">{{ $analytics['avg_rating_5'] }} <span style="font-size:14px;color:#94a3b8;">/ 5</span></div>
                        <div class="sv-stat-label">متوسط تقييم المعايير (9)</div>
                    </div>
                </div>
            </div>

            <div class="sv-stat-card navy">
                <div class="sv-stat-inner">
                    <div class="sv-stat-icon" style="background:#f1f5f9;color:#0f172a;"><i class="fa-solid fa-trophy"></i></div>
                    <div>
                        <div class="sv-stat-num" style="color:#0f172a;">{{ $analytics['avg_score_10'] }} <span style="font-size:14px;color:#94a3b8;">/ 10</span></div>
                        <div class="sv-stat-label">التقييم الإجمالي للبرنامج</div>
                    </div>
                </div>
            </div>

            <div class="sv-stat-card slate">
                <div class="sv-stat-inner">
                    <div class="sv-stat-icon" style="background:#f8fafc;color:#475569;"><i class="fa-solid fa-thumbs-up"></i></div>
                    <div>
                        <div class="sv-stat-num" style="color:#1d4ed8;">{{ $analytics['recommend_percent'] }}%</div>
                        <div class="sv-stat-label">نسبة التوصية بالبرنامج</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 9 Criteria Breakdown & Referral Sources -->
        <div class="sv-charts-grid">
            <div class="sv-card-box">
                <div class="sv-card-header">
                    <h3><i class="fa-solid fa-list-check" style="color:#1d4ed8;"></i> متوسط تقييم محاور التكوين التسعة (/5)</h3>
                </div>

                @forelse($analytics['criteria_averages'] as $ckey => $item)
                    <div class="sv-criteria-row">
                        <div class="sv-criteria-meta">
                            <span>{{ $item['label'] }}</span>
                            <span style="color:#1d4ed8;">{{ number_format($item['avg'], 2) }} / 5</span>
                        </div>
                        <div class="sv-progress-track">
                            <div class="sv-progress-fill" style="width: {{ ($item['avg'] / 5) * 100 }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px;">لا توجد تقييمات مسجلة بعد.</p>
                @endforelse
            </div>

            <div class="sv-card-box">
                <div class="sv-card-header">
                    <h3><i class="fa-solid fa-share-nodes" style="color:#1d4ed8;"></i> مصادر المعرفة بالبرنامج</h3>
                </div>

                @forelse($analytics['referral_sources'] as $ref)
                    <div class="sv-criteria-row">
                        <div class="sv-criteria-meta">
                            <span>{{ $ref['label'] }}</span>
                            <span style="color:#0f172a;">{{ $ref['count'] }} ({{ $ref['percent'] }}%)</span>
                        </div>
                        <div class="sv-progress-track">
                            <div class="sv-progress-fill" style="width: {{ $ref['percent'] }}%; background: #38bdf8;"></div>
                        </div>
                    </div>
                @empty
                    <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px;">لا توجد بيانات بعد.</p>
                @endforelse
            </div>
        </div>

        <!-- Table of Submissions -->
        <div class="sv-card-box" style="padding:0;overflow:hidden;">
            <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;">
                <h3 style="font-size:16px;font-weight:900;color:#0f172a;display:flex;align-items:center;gap:8px;">
                    <i class="fa-solid fa-table-list" style="color:#1d4ed8;"></i> سجل المشاركات والإجابات الأخيرة
                </h3>
            </div>

            <div style="overflow-x:auto;">
                <table class="sv-table">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>الرقم المرجعي</th>
                            <th>الجنس</th>
                            <th>الولاية</th>
                            <th>التخصص</th>
                            <th>الفئة العمرية</th>
                            <th>الوضعية</th>
                            <th>التقييم (/10)</th>
                            <th>التوصية</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($analytics['recent_responses'] as $idx => $resp)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><span style="font-family:monospace;font-size:11px;background:#eff6ff;color:#1d4ed8;padding:2px 6px;border-radius:6px;">{{ substr($resp->public_id, 0, 8) }}</span></td>
                                <td>{{ $resp->gender === 'M' ? 'ذكر' : 'أنثى' }}</td>
                                <td><strong>{{ $resp->wilaya?->name_ar ?? '-' }}</strong></td>
                                <td>{{ $resp->specialite_name }}</td>
                                <td>{{ $resp->age_group }}</td>
                                <td>{{ $resp->current_status }}</td>
                                <td><strong style="color:#1d4ed8;font-size:15px;">{{ $resp->overall_score }}</strong> / 10</td>
                                <td>
                                    @if($resp->recommend === 'yes')
                                        <span style="background:#eff6ff;color:#1d4ed8;padding:3px 8px;border-radius:8px;font-size:11px;font-weight:800;">يوصي به</span>
                                    @else
                                        <span style="background:#f1f5f9;color:#64748b;padding:3px 8px;border-radius:8px;font-size:11px;">متحفظ</span>
                                    @endif
                                </td>
                                <td>{{ $resp->submitted_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" style="text-align:center;padding:36px;color:#94a3b8;">لا توجد مشاركات مسجلة في الاستبيان بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($analytics['recent_responses'] && method_exists($analytics['recent_responses'], 'hasPages') && $analytics['recent_responses']->hasPages())
                <div style="padding:16px 24px;border-top:1px solid #f1f5f9;">
                    {{ $analytics['recent_responses']->links() }}
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
