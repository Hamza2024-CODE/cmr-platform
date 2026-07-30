@extends('layouts.app')

@section('title', 'الإحصائيات الوطنية - SAN3A')

@section('styles')
<style>
    @media print {
        .mac-nav, .topbar-search-wrapper, .toolbar-actions-flex, .mobile-bottom-nav, .site-footer { display: none !important; }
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
                    <i class="fa-solid fa-chart-column" style="color: var(--san3a-sky);"></i> الإحصائيات والتقارير الوطنية التجميعية
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">مؤشرات الأداء عبر الولايات الـ 69 والمؤسسات التكوينية</p>
            </div>
            
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;" class="toolbar-actions-flex">
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة التقرير الإحصائي
                </button>
                <button id="btnExportExcelStats" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">
        <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">التوزيع والتغطية حسب الـ 69 ولاية</h3>

        <table id="statsDataTable" style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">الرمز</th>
                    <th style="padding: 14px;">اسم الولاية</th>
                    <th style="padding: 14px;">مديرية التكوين المعنية</th>
                    <th style="padding: 14px;">عدد المؤسسات التابعة</th>
                    <th style="padding: 14px;">إجمالي التسجيلات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($wilayaStats as $w)
                    <tr style="border-bottom: 1px solid var(--san3a-border);">
                        <td style="padding: 14px;"><strong>{{ sprintf('%02d', $w->id) }}</strong></td>
                        <td style="padding: 14px;"><strong>{{ $w->name_ar }}</strong></td>
                        <td style="padding: 14px; color: #64748b;">{{ $w->directorate_name_ar }}</td>
                        <td style="padding: 14px;">{{ $w->institutions_count }} مؤسسة</td>
                        <td style="padding: 14px;"><strong style="color: var(--san3a-blue);">{{ number_format($w->applications_count) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('btnExportExcelStats').addEventListener('click', () => {
        let table = document.getElementById('statsDataTable');
        let csv = [];
        for (let i = 0; i < table.rows.length; i++) {
            let row = [], cols = table.rows[i].querySelectorAll('td, th');
            for (let j = 0; j < cols.length; j++) {
                row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
            }
            csv.push(row.join(','));
        }
        let csvFile = new Blob(['\uFEFF' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
        let downloadLink = document.createElement('a');
        downloadLink.download = 'SAN3A_Wilaya_Statistics_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection

