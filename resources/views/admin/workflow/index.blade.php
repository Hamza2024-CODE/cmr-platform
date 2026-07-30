@extends('layouts.app')

@section('title', 'مسار Workflow - SAN3A')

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
    <div class="apple-card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-bars-staggered" style="color: var(--san3a-sky);"></i> تتبع مسار معالجة الطلبات (Workflow Stages)
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">مراحل المعالجة الإدارية والتسلسل الزمني للتحقق وتأكيد القبول</p>
            </div>

            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button onclick="openSan3aModal('addStageModal')" class="btn-apple btn-apple-primary">
                    <i class="fa-solid fa-plus"></i> إضافة مرحلة عمل
                </button>
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة مخطط المسار
                </button>
                <button id="btnExportExcelWorkflow" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">
        <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">مراحل العمل الإدارية المعتمدة في منصة SAN3A</h3>

        <table id="workflowDataTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">الترتيب</th>
                    <th style="padding: 14px;">رمز المرحلة (Code)</th>
                    <th style="padding: 14px;">اسم المرحلة بالعربية</th>
                    <th style="padding: 14px;">الاسم بالفرنسية</th>
                    <th style="padding: 14px;">الصلاحية المطلوبة</th>
                    <th style="padding: 14px;">الانتقال التلقائي</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stages as $stage)
                    <tr style="border-bottom: 1px solid var(--san3a-border);">
                        <td style="padding: 14px;"><strong style="background: var(--san3a-sky-soft); color: var(--san3a-blue); padding: 4px 10px; border-radius: 10px;">#{{ $stage->stage_order }}</strong></td>
                        <td style="padding: 14px;"><code style="background: #f1f5f9; padding: 2px 8px; border-radius: 6px; color: #334155;">{{ $stage->code }}</code></td>
                        <td style="padding: 14px;"><strong>{{ $stage->name_ar }}</strong></td>
                        <td style="padding: 14px; color: #64748b;">{{ $stage->name_fr }}</td>
                        <td style="padding: 14px;"><span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 12px; font-weight: 700; font-size: 12px;">{{ $stage->required_role ?? 'الكل' }}</span></td>
                        <td style="padding: 14px;">{{ $stage->auto_transition ? 'نعم' : 'يدوي' }}</td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <button class="btn-action-sm btn-action-print" title="طباعة البطاقة الفنية للمرحلة" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                                <button class="btn-action-sm btn-action-edit" title="تعديل المرحلة"
                                    onclick="openEditStageModal(
                                        '{{ $stage->id }}',
                                        '{{ addslashes($stage->code) }}',
                                        '{{ addslashes($stage->name_ar) }}',
                                        '{{ addslashes($stage->name_fr ?? '') }}',
                                        '{{ $stage->stage_order }}',
                                        '{{ addslashes($stage->required_role ?? '') }}',
                                        '{{ $stage->auto_transition ? 1 : 0 }}'
                                    )">
                                    <i class="fa-solid fa-pen"></i> تعديل
                                </button>
                                <button class="btn-action-sm btn-action-delete" title="حذف المرحلة"
                                    onclick="openDeleteStageModal('{{ $stage->id }}', '{{ addslashes($stage->name_ar) }}')">
                                    <i class="fa-solid fa-trash"></i> حذف
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 32px;">لا توجد مراحل معتمدة مسجلة حالياً.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </section>
</div>

<!-- Modal 1: Add Stage -->
<div class="san3a-modal-backdrop" id="addStageModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-bars-staggered" style="color: var(--san3a-sky);"></i> إضافة مرحلة عمل جديدة</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('addStageModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="/admin/workflow/stages">
            @csrf
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">رمز المرحلة (Code) *</label>
                        <input type="text" name="code" class="form-control-mac" placeholder="مثال: RECEPTION" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الترتيب (رقم) *</label>
                        <input type="number" name="stage_order" class="form-control-mac" min="1" value="{{ ($stages->max('stage_order') ?? 0) + 1 }}" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم المرحلة بالعربية *</label>
                        <input type="text" name="name_ar" class="form-control-mac" placeholder="استقبال الملفات" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم المرحلة بالفرنسية</label>
                        <input type="text" name="name_fr" class="form-control-mac" placeholder="Réception des dossiers">
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الصلاحية المطلوبة</label>
                        <select name="required_role" class="form-control-mac">
                            <option value="">الكل</option>
                            <option value="super_admin">المشرف المركزي</option>
                            <option value="wilaya_manager">مدير الولاية</option>
                            <option value="institution_manager">مدير المؤسسة</option>
                            <option value="registration_officer">ضابط التسجيل</option>
                        </select>
                    </div>
                    <div class="form-group-mac" style="display: flex; align-items: center; gap: 10px; padding-top: 24px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 700; font-size: 14px;">
                            <input type="checkbox" name="auto_transition" value="1" style="width: 18px; height: 18px;">
                            انتقال تلقائي
                        </label>
                    </div>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('addStageModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-plus"></i> إضافة المرحلة</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Stage -->
<div class="san3a-modal-backdrop" id="editStageModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-pen-to-square" style="color: var(--san3a-sky);"></i> تعديل مرحلة العمل</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('editStageModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editStageForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">رمز المرحلة *</label>
                        <input type="text" name="code" id="editStageCode" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الترتيب *</label>
                        <input type="number" name="stage_order" id="editStageOrder" class="form-control-mac" min="1" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الاسم بالعربية *</label>
                        <input type="text" name="name_ar" id="editStageNameAr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الاسم بالفرنسية</label>
                        <input type="text" name="name_fr" id="editStageNameFr" class="form-control-mac">
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الصلاحية المطلوبة</label>
                        <select name="required_role" id="editStageRole" class="form-control-mac">
                            <option value="">الكل</option>
                            <option value="super_admin">المشرف المركزي</option>
                            <option value="wilaya_manager">مدير الولاية</option>
                            <option value="institution_manager">مدير المؤسسة</option>
                            <option value="registration_officer">ضابط التسجيل</option>
                        </select>
                    </div>
                    <div class="form-group-mac" style="display: flex; align-items: center; gap: 10px; padding-top: 24px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 700; font-size: 14px;">
                            <input type="checkbox" name="auto_transition" id="editStageAuto" value="1" style="width: 18px; height: 18px;">
                            انتقال تلقائي
                        </label>
                    </div>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('editStageModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Delete Stage -->
<div class="san3a-modal-backdrop" id="deleteStageModal">
    <div class="san3a-modal-card" style="max-width: 480px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title" style="color: #991b1b;"><i class="fa-solid fa-triangle-exclamation"></i> تأكيد حذف المرحلة</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('deleteStageModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="deleteStageForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="san3a-modal-body">
                <p style="font-size: 15px; color: var(--san3a-text);">
                    هل أنت متأكد من حذف مرحلة <strong id="deleteStageName" style="color: #991b1b;"></strong> نهائياً من مسار العمل؟
                </p>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px;">قد يؤثر هذا الإجراء على الطلبات الموجودة في هذه المرحلة حالياً.</p>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('deleteStageModal')">إلغاء</button>
                <button type="submit" class="btn-apple" style="background: #ef4444; color: white;"><i class="fa-solid fa-trash"></i> تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditStageModal(id, code, nameAr, nameFr, order, role, autoTransition) {
        document.getElementById('editStageForm').action = '/admin/workflow/stages/' + id;
        document.getElementById('editStageCode').value = code;
        document.getElementById('editStageNameAr').value = nameAr;
        document.getElementById('editStageNameFr').value = nameFr;
        document.getElementById('editStageOrder').value = order;
        document.getElementById('editStageRole').value = role;
        document.getElementById('editStageAuto').checked = (autoTransition == '1');
        openSan3aModal('editStageModal');
    }

    function openDeleteStageModal(id, name) {
        document.getElementById('deleteStageForm').action = '/admin/workflow/stages/' + id;
        document.getElementById('deleteStageName').innerText = name;
        openSan3aModal('deleteStageModal');
    }

    document.getElementById('btnExportExcelWorkflow').addEventListener('click', () => {
        let table = document.getElementById('workflowDataTable');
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
        downloadLink.download = 'SAN3A_Workflow_Stages_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
