@extends('layouts.app')

@section('title', 'التوزيع الذكي - SAN3A')

@section('styles')
<style>
    .action-btn-group { display: flex; gap: 6px; align-items: center; }
    .btn-action-sm {
        padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; border: none; cursor: pointer;
        transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;
    }
    .btn-action-edit { background: #e0f2fe; color: #0369a1; }
    .btn-action-edit:hover { background: #bae6fd; }
    .btn-action-assign { background: #fef3c7; color: #b45309; }
    .btn-action-assign:hover { background: #fde68a; }
    .btn-action-print { background: #f1f5f9; color: #334155; }
    .btn-action-print:hover { background: #e2e8f0; }
    .btn-action-delete { background: #fef2f2; color: #991b1b; }
    .btn-action-delete:hover { background: #fecaca; }

    @media print {
        .mac-nav, .topbar-search-wrapper, .toolbar-actions-flex, .action-btn-group, .mobile-bottom-nav, .site-footer { display: none !important; }
        .apple-card { box-shadow: none !important; border: 1px solid #000 !important; }
    }
</style>
@endsection

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')
    <div class="apple-card" style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-layer-group" style="color: var(--san3a-sky);"></i> التوزيع التلقائي الذكي للمترشحين
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">محرك التوزيع والاستحقاق المبني على معايير الاختيار والمقاعد المتاحة</p>
            </div>
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;" class="toolbar-actions-flex">
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة السجل
                </button>
                <button id="btnExportExcelDist" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue);">دورات التوزيع الذكية المنفذة</h3>
            <button class="btn-apple btn-apple-primary" onclick="openSan3aModal('runDistributionModal')"><i class="fa-solid fa-play"></i> تشغيل دورة توزيع جديدة</button>
        </div>

        <table id="distributionDataTable" style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">رقم الدورة</th>
                    <th style="padding: 14px;">رمز العملية</th>
                    <th style="padding: 14px;">تاريخ التنفيذ</th>
                    <th style="padding: 14px;">الحالة</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($distributionRuns as $run)
                    <tr style="border-bottom: 1px solid var(--san3a-border);">
                        <td style="padding: 14px;"><strong>#{{ $run->id }}</strong></td>
                        <td style="padding: 14px;"><strong style="color: var(--san3a-blue);">{{ $run->run_number }}</strong></td>
                        <td style="padding: 14px;">{{ $run->created_at->format('Y-m-d H:i') }}</td>
                        <td style="padding: 14px;"><span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 16px; font-weight: 700; font-size: 12px;">{{ $run->status->value ?? 'مكتملة' }}</span></td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <a href="{{ route('admin.applications.index') }}" class="btn-action-sm btn-action-assign" title="عرض نتائج التوجيه">
                                    <i class="fa-solid fa-route"></i> نتائج التوجيه
                                </a>
                                <button class="btn-action-sm btn-action-print" title="طباعة محضر الدورة" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة المحضر
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">لا توجد دورات توزيع منفذة حالياً.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Run Smart Distribution -->
<div class="san3a-modal-backdrop" id="runDistributionModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-layer-group" style="color: var(--san3a-sky);"></i> تشغيل محرك التوجيه والتوزيع الآلي الذكي</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('runDistributionModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.distribution.run') }}">
            @csrf
            <div class="san3a-modal-body">
                <div style="background: var(--san3a-sky-soft); padding: 16px 20px; border-radius: 16px; margin-bottom: 20px; border: 1px solid var(--san3a-border);">
                    <h4 style="font-weight: 800; color: var(--san3a-blue); margin-bottom: 6px;"><i class="fa-solid fa-circle-info"></i> كيفية عمل المحرك:</h4>
                    <p style="font-size: 13.5px; color: var(--san3a-text);">
                        يقوم المحرك تلقائياً بقراءة كافة طلبات التسجيل المعلقة (`pending`) ومطابقتها حاسوبياً مع الطاقة الاستيعابية والشواغر في مراكز التكوين المقترحة حسب القرب الجغرافي للولاية والاستحقاق.
                    </p>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">دورة التسجيل المستهدفة *</label>
                    <select name="campaign_id" class="form-control-mac" required>
                        @foreach($campaigns as $camp)
                            <option value="{{ $camp->id }}">{{ $camp->code }} - {{ $camp->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">معيار الأولوية الإضافي</label>
                    <select name="rule" class="form-control-mac">
                        <option value="geo">القرب الجغرافي + الأسبقية في التسجيل</option>
                        <option value="age">السن والشهادات الأكاديمية</option>
                    </select>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('runDistributionModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-rocket"></i> إطلاق التوجيه الآن</button>
            </div>
        </form>
    </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('btnExportExcelDist').addEventListener('click', () => {
        let table = document.getElementById('distributionDataTable');
        let csv = [];
        for (let i = 0; i < table.rows.length; i++) {
            let row = [], cols = table.rows[i].querySelectorAll('td, th');
            for (let j = 0; j < cols.length - 1; j++) {
                row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
            }
            csv.push(row.join(','));
        }
        let csvFile = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        let downloadLink = document.createElement('a');
        downloadLink.download = 'SAN3A_Distribution_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
