@extends('layouts.app')

@section('title', 'الوثائق والشهادات - SAN3A')

@section('styles')
<style>
    .action-btn-group { display: flex; gap: 6px; align-items: center; }
    .btn-action-sm {
        padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; border: none; cursor: pointer;
        transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;
    }
    .btn-action-print { background: #f1f5f9; color: #334155; }
    .btn-action-print:hover { background: #e2e8f0; }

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
                    <i class="fa-solid fa-file-pdf" style="color: var(--san3a-sky);"></i> أرشيف الوثائق والشهادات الرسمية
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">إصدار وتصديق الاستدعاءات ومحاضر التوجيه والتسجيل النهائية</p>
            </div>
            
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;" class="toolbar-actions-flex">
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة الأرشيف
                </button>
                <button id="btnExportExcelDocs" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">
        <table id="documentsDataTable" style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">نوع الوثيقة</th>
                    <th style="padding: 14px;">طلب التسجيل</th>
                    <th style="padding: 14px;">المترشح المعني</th>
                    <th style="padding: 14px;">تاريخ الإصدار</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr style="border-bottom: 1px solid var(--san3a-border);">
                        <td style="padding: 14px;"><strong>{{ $doc->type }}</strong></td>
                        <td style="padding: 14px; color: var(--san3a-blue);">{{ $doc->application->tracking_number }}</td>
                        <td style="padding: 14px;">{{ $doc->application->applicant->full_name_ar }}</td>
                        <td style="padding: 14px;">{{ $doc->created_at->format('Y-m-d H:i') }}</td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <a href="#" onclick="window.print(); return false;" class="btn-action-sm btn-action-print" style="padding: 6px 14px; font-size: 12px;">
                                    <i class="fa-solid fa-download"></i> تحميل PDF
                                </a>
                                <button class="btn-action-sm btn-action-print" title="طباعة" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 32px;">لا توجد وثائق صادرة حالياً.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('btnExportExcelDocs').addEventListener('click', () => {
        let table = document.getElementById('documentsDataTable');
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
        downloadLink.download = 'SAN3A_Documents_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection

