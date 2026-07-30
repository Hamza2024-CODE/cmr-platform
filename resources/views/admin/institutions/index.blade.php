@extends('layouts.app')

@section('title', 'المؤسسات المراكز - SAN3A')

@section('styles')
<style>
    .action-btn-group { display: flex; gap: 6px; align-items: center; }
    .btn-action-sm {
        padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; border: none; cursor: pointer;
        transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;
    }
    .btn-action-details { background: #f0fdf4; color: #166534; }
    .btn-action-details:hover { background: #dcfce7; }
    .btn-action-edit { background: #e0f2fe; color: #0369a1; }
    .btn-action-edit:hover { background: #bae6fd; }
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
                    <i class="fa-solid fa-building-columns" style="color: var(--san3a-sky);"></i> مراكز ومعاهد التكوين المهني المقيدة
                    <span style="background: var(--san3a-gradient-blue); color: white; font-size: 13px; font-weight: 800; padding: 4px 14px; border-radius: 20px; letter-spacing: 0.3px;">
                        {{ number_format($institutions->total()) }} مؤسسة
                    </span>
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">إضافة، تعديل، حذف، طباعة وتصدير سجل المؤسسات المراكز المعنية</p>
            </div>

            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button onclick="openSan3aModal('addInstitutionModal')" class="btn-apple btn-apple-primary">
                    <i class="fa-solid fa-plus"></i> إضافة مركز / مؤسسة
                </button>
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة الدليل
                </button>
                <button id="btnExportExcelInsts" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">
        <form method="GET" action="{{ route('admin.institutions.index') }}" style="display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap;">
            <input type="text" name="search" class="topbar-search-input" style="flex: 1; min-width: 280px;" placeholder="بحث برمز أو اسم المؤسسة..." value="{{ request('search') }}">
            <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-magnifying-glass"></i> بحث</button>
        </form>

        <table id="institutionsDataTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">الكود</th>
                    <th style="padding: 14px;">اسم المؤسسة التكوينية</th>
                    <th style="padding: 14px;">الولاية التابعة</th>
                    <th style="padding: 14px;">الطاقة الاستيعابية</th>
                    <th style="padding: 14px;">التخصصات المفتوحة</th>
                    <th style="padding: 14px;">الحالة</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($institutions as $inst)
                    <tr style="border-bottom: 1px solid var(--san3a-border);">
                        <td style="padding: 14px;"><strong style="color: var(--san3a-blue);">{{ $inst->code }}</strong></td>
                        <td style="padding: 14px;"><strong>{{ $inst->name_ar }}</strong></td>
                        <td style="padding: 14px;">{{ sprintf('%02d', $inst->wilaya_id) }} - {{ $inst->wilaya->name_ar }}</td>
                        <td style="padding: 14px;">{{ number_format($inst->total_capacity) }} مقعد</td>
                        <td style="padding: 14px;"><span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 14px; font-weight: 800;">{{ $inst->institution_specialites_count }}</span></td>
                        <td style="padding: 14px;"><span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 16px; font-weight: 700; font-size: 12px;">{{ $inst->active ? 'نشط' : 'مغلق' }}</span></td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <button class="btn-action-sm btn-action-details" title="عرض تفاصيل المؤسسة" onclick="openInstDetailsModal('{{ addslashes($inst->code) }}', '{{ addslashes($inst->name_ar) }}', '{{ addslashes($inst->name_fr) }}', '{{ sprintf('%02d', $inst->wilaya_id) }} - {{ addslashes($inst->wilaya->name_ar) }}', '{{ number_format($inst->total_capacity) }}', '{{ $inst->institution_specialites_count }}', '{{ addslashes($inst->address ?? 'غير محدد') }}', '{{ $inst->active ? 'نشط وتقبل المتربصين' : 'مغلق مؤقتاً' }}')">
                                    <i class="fa-solid fa-eye"></i> تفاصيل
                                </button>
                                <a href="{{ route('admin.applications.index') }}?search={{ urlencode($inst->name_ar) }}" class="btn-action-sm btn-action-assign" title="توجيه وإسناد">
                                    <i class="fa-solid fa-route"></i> توجيه
                                </a>
                                <button class="btn-action-sm btn-action-print" title="طباعة بيانات المركز" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                                <button class="btn-action-sm btn-action-edit" title="تعديل المؤسسة" onclick="openEditInstModal('{{ $inst->id }}', '{{ addslashes($inst->code) }}', '{{ $inst->wilaya_id }}', '{{ addslashes($inst->name_ar) }}', '{{ addslashes($inst->name_fr) }}', '{{ $inst->total_capacity }}', '{{ addslashes($inst->address ?? '') }}', '{{ $inst->active ? 1 : 0 }}')">
                                    <i class="fa-solid fa-pen"></i> تعديل
                                </button>
                                <button class="btn-action-sm btn-action-delete" title="حذف المؤسسة" onclick="openDeleteInstModal('{{ $inst->id }}', '{{ addslashes($inst->name_ar) }}')">
                                    <i class="fa-solid fa-trash"></i> حذف
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 32px;">لا توجد مؤسسات تابعة لهذا النطاق.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $institutions->links() }}
        </div>
    </div>
</div>

<!-- Modal 1: Add Institution -->
<div class="san3a-modal-backdrop" id="addInstitutionModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-building-columns" style="color: var(--san3a-sky);"></i> إضافة مؤسسة تكوينية جديدة</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('addInstitutionModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.institutions.store') }}">
            @csrf
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">الكود الرقمي للمركز *</label>
                        <input type="text" name="code" class="form-control-mac" placeholder="مثال: INSFP-16-01" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الولاية التابعة *</label>
                        <select name="wilaya_id" class="form-control-mac" required>
                            @foreach($wilayas as $wilaya)
                                <option value="{{ $wilaya->id }}">{{ sprintf('%02d', $wilaya->id) }} - {{ $wilaya->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم المؤسسة بالعربية *</label>
                        <input type="text" name="name_ar" class="form-control-mac" placeholder="اسم المعهد أو المركز بالعربية" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم المؤسسة بالفرنسية *</label>
                        <input type="text" name="name_fr" class="form-control-mac" placeholder="Nom de l'établissement" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الطاقة الاستيعابية (عدد المقاعد) *</label>
                        <input type="number" name="capacity" class="form-control-mac" min="1" value="500" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">العنوان بالتفصيل</label>
                        <input type="text" name="address" class="form-control-mac" placeholder="شارع..." >
                    </div>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('addInstitutionModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-plus"></i> إضافة المؤسسة</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Institution -->
<div class="san3a-modal-backdrop" id="editInstitutionModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-pen-to-square" style="color: var(--san3a-sky);"></i> تعديل بيانات المؤسسة التكوينية</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('editInstitutionModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editInstitutionForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">الكود الرقمي للمركز *</label>
                        <input type="text" name="code" id="editInstCode" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الولاية التابعة *</label>
                        <select name="wilaya_id" id="editInstWilayaId" class="form-control-mac" required>
                            @foreach($wilayas as $wilaya)
                                <option value="{{ $wilaya->id }}">{{ sprintf('%02d', $wilaya->id) }} - {{ $wilaya->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم المؤسسة بالعربية *</label>
                        <input type="text" name="name_ar" id="editInstNameAr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم المؤسسة بالفرنسية *</label>
                        <input type="text" name="name_fr" id="editInstNameFr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الطاقة الاستيعابية (عدد المقاعد) *</label>
                        <input type="number" name="capacity" id="editInstCapacity" class="form-control-mac" min="1" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">العنوان بالتفصيل</label>
                        <input type="text" name="address" id="editInstAddress" class="form-control-mac">
                    </div>
                    <div class="form-group-mac" style="grid-column: 1 / -1;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 700; font-size: 14px;">
                            <input type="checkbox" name="active" id="editInstActive" value="1" style="width: 18px; height: 18px; cursor: pointer;">
                            المؤسسة نشطة وتقبل المتربصين
                        </label>
                    </div>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('editInstitutionModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-save"></i> حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Delete Institution -->
<div class="san3a-modal-backdrop" id="deleteInstitutionModal">
    <div class="san3a-modal-card" style="max-width: 480px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title" style="color: #991b1b;"><i class="fa-solid fa-triangle-exclamation"></i> تأكيد حذف المؤسسة</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('deleteInstitutionModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="deleteInstitutionForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="san3a-modal-body">
                <p style="font-size: 15px; color: var(--san3a-text);">
                    هل أنت تأكد من حذف المؤسسة <strong id="deleteInstName" style="color: #991b1b;"></strong> نهائياً؟
                </p>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px;">هذا الإجراء غير قابل للتراجع.</p>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('deleteInstitutionModal')">إلغاء</button>
                <button type="submit" class="btn-apple" style="background: #ef4444; color: white;"><i class="fa-solid fa-trash"></i> تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: View Institution Details -->
<div class="san3a-modal-backdrop" id="viewInstDetailsModal">
    <div class="san3a-modal-card" style="max-width: 600px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-building-columns" style="color: var(--san3a-sky);"></i> البطاقة الفنية للمؤسسة التكوينية</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('viewInstDetailsModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="san3a-modal-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                <div style="background: var(--san3a-sky-soft); padding: 14px; border-radius: 14px; grid-column: 1 / -1;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">كود ورقم المؤسسة الرسمي</div>
                    <div style="font-size: 18px; font-weight: 900; font-family: monospace; color: var(--san3a-blue);" id="instDetCode"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">اسم المؤسسة بالعربية</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text);" id="instDetNameAr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">اسم المؤسسة بالفرنسية</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text);" id="instDetNameFr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">الولاية والموقع الجغرافي</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);" id="instDetWilaya"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">الطاقة الاستيعابية والحالة</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);"><span id="instDetCap"></span> مقعد (<span id="instDetActive"></span>)</div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px; grid-column: 1 / -1;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">العنوان بالتفصيل</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);" id="instDetAddr"></div>
                </div>
            </div>
        </div>
        <div class="san3a-modal-footer">
            <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('viewInstDetailsModal')">إغلاق النافذة</button>
            <button type="button" class="btn-apple btn-apple-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> طباعة البطاقة الفنية</button>
        </div>
    </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function openInstDetailsModal(code, nameAr, nameFr, wilaya, cap, specCount, address, active) {
        document.getElementById('instDetCode').innerText = code;
        document.getElementById('instDetNameAr').innerText = nameAr;
        document.getElementById('instDetNameFr').innerText = nameFr;
        document.getElementById('instDetWilaya').innerText = wilaya;
        document.getElementById('instDetCap').innerText = cap;
        document.getElementById('instDetAddr').innerText = address;
        document.getElementById('instDetActive').innerText = active;
        openSan3aModal('viewInstDetailsModal');
    }
    function openEditInstModal(id, code, wilayaId, nameAr, nameFr, capacity, address, active) {
        document.getElementById('editInstitutionForm').action = '/admin/institutions/' + id;
        document.getElementById('editInstCode').value = code;
        document.getElementById('editInstWilayaId').value = wilayaId;
        document.getElementById('editInstNameAr').value = nameAr;
        document.getElementById('editInstNameFr').value = nameFr;
        document.getElementById('editInstCapacity').value = capacity;
        document.getElementById('editInstAddress').value = address;
        document.getElementById('editInstActive').checked = (active == '1');
        openSan3aModal('editInstitutionModal');
    }

    function openDeleteInstModal(id, name) {
        document.getElementById('deleteInstitutionForm').action = '/admin/institutions/' + id;
        document.getElementById('deleteInstName').innerText = name;
        openSan3aModal('deleteInstitutionModal');
    }

    document.getElementById('btnExportExcelInsts').addEventListener('click', () => {
        let table = document.getElementById('institutionsDataTable');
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
        downloadLink.download = 'SAN3A_Institutions_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
