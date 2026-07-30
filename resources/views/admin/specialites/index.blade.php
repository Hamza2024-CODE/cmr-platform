@extends('layouts.app')

@section('title', 'إدارة التخصصات - SAN3A')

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
                    <i class="fa-solid fa-shapes" style="color: var(--san3a-sky);"></i> دليل التخصصات التكوينية الوطنية
                    <span style="background: var(--san3a-gradient-blue); color: white; font-size: 13px; font-weight: 800; padding: 4px 14px; border-radius: 20px; letter-spacing: 0.3px;">
                        {{ number_format($specialites->total()) }} تخصص
                    </span>
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">إضافة، تعديل، حذف، طباعة وتصدير كافة التخصصات</p>
            </div>

            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                @if(auth()->user()?->wilaya_id === null)
                    <button onclick="openSan3aModal('addSpecialiteModal')" class="btn-apple btn-apple-primary">
                        <i class="fa-solid fa-plus"></i> إضافة تخصص جديد
                    </button>
                @else
                    <span style="background: #f0fdf4; color: #166534; font-size: 13px; font-weight: 800; padding: 8px 16px; border-radius: 12px; border: 1px solid #bbf7d0;">
                        <i class="fa-solid fa-lock"></i> دليل وطني موحد (عرض فقط)
                    </span>
                @endif
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة الدليل
                </button>
                <button id="btnExportExcelSpecs" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

@php
    $getSpecIcon = function($code, $name_ar) {
        $c = strtoupper($code);
        $n = $name_ar;

        if (str_contains($c, 'DEV') || str_contains($n, 'مواقع') || str_contains($n, 'تطبيق')) return ['icon' => 'fa-laptop-code', 'color' => '#2563eb', 'bg' => '#eff6ff'];
        if (str_contains($c, 'NET') || str_contains($c, 'SEC') || str_contains($n, 'أمن') || str_contains($n, 'شبكات')) return ['icon' => 'fa-shield-halved', 'color' => '#7c3aed', 'bg' => '#f5f3ff'];
        if (str_contains($c, 'PLOMB') || str_contains($n, 'سباكة') || str_contains($n, 'صرف')) return ['icon' => 'fa-faucet-drip', 'color' => '#0891b2', 'bg' => '#ecfeff'];
        if (str_contains($c, 'MACON') || str_contains($n, 'بناء') || str_contains($n, 'أشغال')) return ['icon' => 'fa-trowel-bricks', 'color' => '#c2410c', 'bg' => '#fff7ed'];
        if (str_contains($c, 'BOIS') || str_contains($n, 'تجصيص') || str_contains($n, 'نجارة') || str_contains($n, 'BA13')) return ['icon' => 'fa-border-all', 'color' => '#a16207', 'bg' => '#fefce8'];
        if (str_contains($c, 'COUTURE') || str_contains($n, 'خياطة') || str_contains($n, 'تفصيل')) return ['icon' => 'fa-scissors', 'color' => '#e11d48', 'bg' => '#fff1f2'];
        if (str_contains($c, 'ELEC') || str_contains($n, 'كهرباء')) return ['icon' => 'fa-plug-circle-bolt', 'color' => '#ca8a04', 'bg' => '#fefce8'];
        if (str_contains($c, 'ENRG') || str_contains($n, 'طاقات') || str_contains($n, 'شمسية')) return ['icon' => 'fa-solar-panel', 'color' => '#059669', 'bg' => '#ecfdf5'];
        if (str_contains($c, 'INFO') || str_contains($n, 'إعلام آلي')) return ['icon' => 'fa-desktop', 'color' => '#4f46e5', 'bg' => '#eef2ff'];
        if (str_contains($c, 'AUTO-IND') || str_contains($n, 'آلية') || str_contains($n, 'صيانة')) return ['icon' => 'fa-gears', 'color' => '#475569', 'bg' => '#f8fafc'];
        if (str_contains($c, 'AUTO-MEC') || str_contains($n, 'سيارات') || str_contains($n, 'محرك')) return ['icon' => 'fa-car-wrench', 'color' => '#dc2626', 'bg' => '#fef2f2'];

        return ['icon' => 'fa-screwdriver-wrench', 'color' => '#2563eb', 'bg' => '#eff6ff'];
    };
@endphp

    <div class="apple-card">
        <table id="specialitesDataTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">الرمز</th>
                    <th style="padding: 14px;">اسم التخصص بالعربية</th>
                    <th style="padding: 14px;">الاسم بالفرنسية</th>
                    <th style="padding: 14px;">المستوى / مدة التكوين</th>
                    <th style="padding: 14px;">السن المسموح بها</th>
                    <th style="padding: 14px;">عدد الطلبات</th>
                    <th style="padding: 14px;">المؤسسات التابعة</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specialites as $spec)
                    @php $meta = $getSpecIcon($spec->code, $spec->name_ar); @endphp
                    <tr style="border-bottom: 1px solid var(--san3a-border); transition: all 0.25s ease;">
                        <td style="padding: 14px;"><strong style="color: var(--san3a-blue);">{{ $spec->code }}</strong></td>
                        <td style="padding: 14px;">
                            <span style="display: inline-flex; align-items: center; gap: 8px;">
                                <span style="width: 32px; height: 32px; border-radius: 10px; background: {{ $meta['bg'] }}; color: {{ $meta['color'] }}; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                                    <i class="fa-solid {{ $meta['icon'] }}"></i>
                                </span>
                                <strong>{{ $spec->name_ar }}</strong>
                            </span>
                        </td>
                        <td style="padding: 14px; color: #64748b;">{{ $spec->name_fr }}</td>
                        <td style="padding: 14px;">مستوى {{ $spec->level }} — {{ $spec->duration_label }}</td>
                        <td style="padding: 14px;"><span style="background: #fef3c7; color: #b45309; padding: 4px 10px; border-radius: 12px; font-weight: 800; font-size: 12px;"><i class="fa-solid fa-user-clock"></i> {{ $spec->min_age ?? 16 }} - {{ $spec->max_age ?? 26 }} سنة</span></td>
                        <td style="padding: 14px;"><span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 14px; font-weight: 800;">{{ $spec->applications_count }}</span></td>
                        <td style="padding: 14px;">{{ $spec->institution_specialites_count }} مؤسسة</td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <button class="btn-action-sm btn-action-details" title="عرض تفاصيل التخصص" onclick="openSpecDetailsModal('{{ addslashes($spec->code) }}', '{{ addslashes($spec->name_ar) }}', '{{ addslashes($spec->name_fr) }}', '{{ addslashes($spec->branch ?? 'غير محددة') }}', '{{ $spec->level }}', '{{ $spec->duration_value }}', '{{ $spec->duration_unit }}', '{{ $spec->applications_count }}', '{{ $spec->institution_specialites_count }}')">
                                    <i class="fa-solid fa-eye"></i> تفاصيل
                                </button>
                                <a href="{{ route('admin.applications.index') }}?search={{ urlencode($spec->name_ar) }}" class="btn-action-sm btn-action-assign" title="توجيه التخصص">
                                    <i class="fa-solid fa-route"></i> توجيه
                                </a>
                                <button class="btn-action-sm btn-action-print" title="طباعة البطاقة الفنية" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                                @if(auth()->user()?->wilaya_id === null)
                                    <button class="btn-action-sm btn-action-edit" title="تعديل التخصص والسن" onclick="openEditSpecialiteModal('{{ $spec->id }}', '{{ addslashes($spec->code) }}', '{{ addslashes($spec->name_ar) }}', '{{ addslashes($spec->name_fr) }}', '{{ $spec->level }}', '{{ $spec->duration_value }}', '{{ $spec->duration_unit }}', '{{ addslashes($spec->branch ?? '') }}', '{{ $spec->min_age ?? 16 }}', '{{ $spec->max_age ?? 26 }}')">
                                        <i class="fa-solid fa-pen"></i> تعديل
                                    </button>
                                    <button class="btn-action-sm btn-action-delete" title="حذف التخصص" onclick="openDeleteSpecialiteModal('{{ $spec->id }}', '{{ addslashes($spec->name_ar) }}')">
                                        <i class="fa-solid fa-trash"></i> حذف
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 32px;">لا توجد تخصصات مسجلة.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $specialites->links() }}
        </div>
    </div>
</div>

<!-- Modal 1: Add Specialite -->
<div class="san3a-modal-backdrop" id="addSpecialiteModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-shapes" style="color: var(--san3a-sky);"></i> إضافة تخصص مهني جديد</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('addSpecialiteModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.specialites.store') }}">
            @csrf
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">رمز التخصص (Code) *</label>
                        <input type="text" name="code" class="form-control-mac" placeholder="مثال: INF0701" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الشعبة المهنية *</label>
                        <input type="text" name="branch" class="form-control-mac" placeholder="مثال: الإعلام الآلي والرقمنة" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم التخصص بالعربية *</label>
                        <input type="text" name="name_ar" class="form-control-mac" placeholder="اسم التخصص بالعربية" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم التخصص بالفرنسية *</label>
                        <input type="text" name="name_fr" class="form-control-mac" placeholder="Intitulé en Français" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">مستوى التأهيل (1-5) *</label>
                        <input type="number" name="level" class="form-control-mac" min="1" max="5" value="4" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">مدة التكوين *</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="number" name="duration_value" class="form-control-mac" min="1" value="24" required style="flex: 1;">
                            <select name="duration_unit" class="form-control-mac" style="flex: 0 0 130px; font-weight: 700;">
                                <option value="months" selected>📅 بالأشهر</option>
                                <option value="days">🗓️ بالأيام</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac"><i class="fa-solid fa-user-clock" style="color: var(--san3a-sky);"></i> السن الأدنى والأقصى المسموح به *</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="number" name="min_age" class="form-control-mac" min="10" max="60" value="16" placeholder="أدنى (16)" title="السن الأدنى" required style="flex: 1;">
                            <span style="font-weight: 800; color: #64748b;">إلى</span>
                            <input type="number" name="max_age" class="form-control-mac" min="16" max="60" value="26" placeholder="أقصى (26)" title="السن الأقصى" required style="flex: 1;">
                        </div>
                    </div>
                    <div class="form-group-mac" style="grid-column: 1 / -1;">
                        <label class="form-label-mac"><i class="fa-solid fa-map-location-dot" style="color: var(--san3a-sky);"></i> اختيار الولاية لإضافة مؤسسة</label>
                        <select id="addWilayaSelect" class="form-control-mac" onchange="loadInstsByWilaya('add', this.value)" style="margin-bottom: 10px;">
                            <option value="">— اختر الولاية أولاً —</option>
                            @foreach($wilayas as $w)
                                <option value="{{ $w->id }}">{{ sprintf('%02d', $w->id) }} - {{ $w->name_ar }}</option>
                            @endforeach
                        </select>

                        <div id="addInstPanel" style="display:none;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <label class="form-label-mac" style="margin:0;"><i class="fa-solid fa-building-columns" style="color: var(--san3a-sky);"></i> مؤسسات الولاية المختارة</label>
                                <span id="addInstCountBadge" style="font-size: 12px; background: #dbeafe; color: #1d4ed8; padding: 3px 10px; border-radius: 20px; font-weight: 700;">0 محدد</span>
                            </div>
                            <div id="addInstList" style="max-height: 200px; overflow-y: auto; border: 1.5px solid var(--san3a-border); border-radius: 12px; padding: 8px; background: var(--san3a-bg);">
                                <p id="addInstLoading" style="text-align:center; color:#64748b; padding:16px; font-size:13px;">
                                    <i class="fa-solid fa-spinner fa-spin"></i> جاري تحميل المؤسسات...
                                </p>
                            </div>
                            <p style="font-size: 11.5px; color: #64748b; margin-top: 6px;"><i class="fa-solid fa-circle-info"></i> يمكن تكرار العملية لولايات متعددة — المؤسسات المحددة تتراكم.</p>
                        </div>
                        <div id="addInstEmpty" style="display:none; text-align:center; color:#f59e0b; font-size:13px; padding:10px; background:#fffbeb; border-radius:10px; border:1px solid #fde68a;">
                            <i class="fa-solid fa-triangle-exclamation"></i> لا توجد مؤسسات نشطة في هذه الولاية.
                        </div>
                    </div>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('addSpecialiteModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-plus"></i> إضافة التخصص</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Specialite -->
<div class="san3a-modal-backdrop" id="editSpecialiteModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-pen-to-square" style="color: var(--san3a-sky);"></i> تعديل التخصص المهني</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('editSpecialiteModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editSpecialiteForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">رمز التخصص *</label>
                        <input type="text" name="code" id="editSpecCode" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الشعبة المهنية *</label>
                        <input type="text" name="branch" id="editSpecBranch" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم التخصص بالعربية *</label>
                        <input type="text" name="name_ar" id="editSpecNameAr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اسم التخصص بالفرنسية *</label>
                        <input type="text" name="name_fr" id="editSpecNameFr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">المستوى (1-5) *</label>
                        <input type="number" name="level" id="editSpecLevel" class="form-control-mac" min="1" max="5" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">مدة التكوين *</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="number" name="duration_value" id="editSpecDurVal" class="form-control-mac" min="1" required style="flex: 1;">
                            <select name="duration_unit" id="editSpecDurUnit" class="form-control-mac" style="flex: 0 0 130px; font-weight: 700;">
                                <option value="months">📅 بالأشهر</option>
                                <option value="days">🗓️ بالأيام</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac"><i class="fa-solid fa-user-clock" style="color: var(--san3a-sky);"></i> السن الأدنى والأقصى المسموح به *</label>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="number" name="min_age" id="editSpecMinAge" class="form-control-mac" min="10" max="60" required style="flex: 1;">
                            <span style="font-weight: 800; color: #64748b;">إلى</span>
                            <input type="number" name="max_age" id="editSpecMaxAge" class="form-control-mac" min="16" max="60" required style="flex: 1;">
                        </div>
                    </div>
                    <div class="form-group-mac" style="grid-column: 1 / -1;">
                        <label class="form-label-mac"><i class="fa-solid fa-map-location-dot" style="color: var(--san3a-sky);"></i> اختيار الولاية لإضافة / تعديل مؤسسة</label>
                        <select id="editWilayaSelect" class="form-control-mac" onchange="loadInstsByWilaya('edit', this.value)" style="margin-bottom: 10px;">
                            <option value="">— اختر ولاية لعرض مؤسساتها —</option>
                            @foreach($wilayas as $w)
                                <option value="{{ $w->id }}">{{ sprintf('%02d', $w->id) }} - {{ $w->name_ar }}</option>
                            @endforeach
                        </select>

                        <div id="editInstPanel" style="display:none;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                <label class="form-label-mac" style="margin:0;"><i class="fa-solid fa-building-columns" style="color: var(--san3a-sky);"></i> مؤسسات الولاية</label>
                                <span id="editInstLoadingBadge" style="display:none; font-size: 12px; color: #64748b;"><i class="fa-solid fa-spinner fa-spin"></i> جاري...</span>
                                <span id="editInstSelectedBadge" style="font-size: 12px; background: #dbeafe; color: #1d4ed8; padding: 3px 10px; border-radius: 20px; font-weight: 700;"><span id="editInstSelectedCount">0</span> محدد</span>
                            </div>
                            <div id="editInstList" style="max-height: 200px; overflow-y: auto; border: 1.5px solid var(--san3a-border); border-radius: 12px; padding: 8px; background: var(--san3a-bg);">
                                <p style="text-align:center; color:#64748b; padding:16px; font-size:13px;">اختر ولاية من القائمة أعلاه.</p>
                            </div>
                            <p style="font-size: 11.5px; color: #64748b; margin-top: 6px;"><i class="fa-solid fa-circle-info"></i> المؤسسات المضببة <strong>✓</strong> مرتبطة حالياً. يمكن تغيير الولاية وإضافة المزيد.</p>
                        </div>
                        <div id="editInstEmpty" style="display:none; text-align:center; color:#f59e0b; font-size:13px; padding:10px; background:#fffbeb; border-radius:10px; border:1px solid #fde68a;">
                            <i class="fa-solid fa-triangle-exclamation"></i> لا توجد مؤسسات نشطة في هذه الولاية.
                        </div>
                    </div>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('editSpecialiteModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-save"></i> حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Delete Specialite -->
<div class="san3a-modal-backdrop" id="deleteSpecialiteModal">
    <div class="san3a-modal-card" style="max-width: 480px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title" style="color: #991b1b;"><i class="fa-solid fa-triangle-exclamation"></i> تأكيد حذف التخصص</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('deleteSpecialiteModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="deleteSpecialiteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="san3a-modal-body">
                <p style="font-size: 15px; color: var(--san3a-text);">
                    هل أنت تأكد من حذف التخصص <strong id="deleteSpecName" style="color: #991b1b;"></strong> نهائياً؟
                </p>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px;">هذا الإجراء غير قابل للتراجع.</p>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('deleteSpecialiteModal')">إلغاء</button>
                <button type="submit" class="btn-apple" style="background: #ef4444; color: white;"><i class="fa-solid fa-trash"></i> حذف التخصص</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: View Specialite Details -->
<div class="san3a-modal-backdrop" id="viewSpecDetailsModal">
    <div class="san3a-modal-card" style="max-width: 600px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-shapes" style="color: var(--san3a-sky);"></i> البطاقة الفنية للتخصص المهني</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('viewSpecDetailsModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="san3a-modal-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                <div style="background: var(--san3a-sky-soft); padding: 14px; border-radius: 14px; grid-column: 1 / -1;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">رمز التخصص (Code)</div>
                    <div style="font-size: 18px; font-weight: 900; font-family: monospace; color: var(--san3a-blue);" id="specDetCode"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">اسم التخصص بالعربية</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text);" id="specDetNameAr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">اسم التخصص بالفرنسية</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text);" id="specDetNameFr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">الشعبة المهنية</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);" id="specDetBranch"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">مستوى التأهيل ومدة التكوين</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);">مستوى <span id="specDetLevel"></span> — <span id="specDetDuration"></span></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">عدد طلبات التسجيل</div>
                    <div style="font-size: 15px; font-weight: 900; color: var(--san3a-blue);"><span id="specDetAppsCount"></span> طلب</div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">المؤسسات التابعة التي توفره</div>
                    <div style="font-size: 15px; font-weight: 900; color: #0369a1;"><span id="specDetInstsCount"></span> مؤسسة</div>
                </div>
            </div>
        </div>
        <div class="san3a-modal-footer">
            <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('viewSpecDetailsModal')">إغلاق النافذة</button>
            <button type="button" class="btn-apple btn-apple-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> طباعة البطاقة الفنية</button>
        </div>
    </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    // ── Details modal ──────────────────────────────────────────────────────
    function openSpecDetailsModal(code, nameAr, nameFr, branch, level, durVal, durUnit, appsCount, instsCount) {
        document.getElementById('specDetCode').innerText = code;
        document.getElementById('specDetNameAr').innerText = nameAr;
        document.getElementById('specDetNameFr').innerText = nameFr;
        document.getElementById('specDetBranch').innerText = branch;
        document.getElementById('specDetLevel').innerText = level;
        const unitLabel = durUnit === 'days' ? 'يوماً' : 'شهراً';
        document.getElementById('specDetDuration').innerText = durVal + ' ' + unitLabel;
        document.getElementById('specDetAppsCount').innerText = appsCount;
        document.getElementById('specDetInstsCount').innerText = instsCount;
        openSan3aModal('viewSpecDetailsModal');
    }

    // ── Wilaya → Institutions AJAX cascade (shared for add & edit) ─────────────
    // selectedIds: array of already-linked institution IDs (edit mode)
    function loadInstsByWilaya(ctx, wilayaId, selectedIds) {
        selectedIds = selectedIds || [];
        const panel   = document.getElementById(ctx + 'InstPanel');
        const empty   = document.getElementById(ctx + 'InstEmpty');
        const list    = document.getElementById(ctx + 'InstList');
        const loading = document.getElementById(ctx === 'add' ? 'addInstLoading' : 'editInstLoadingBadge');
        const badge   = ctx === 'add' ? document.getElementById('addInstCountBadge') : null;

        if (!wilayaId) {
            panel.style.display = 'none';
            empty.style.display = 'none';
            return;
        }

        panel.style.display = 'none';
        empty.style.display = 'none';
        if (loading) loading.style.display = 'inline';

        fetch('/admin/api/institutions-by-wilaya/' + wilayaId)
            .then(r => r.json())
            .then(data => {
                if (loading) loading.style.display = 'none';
                if (!data.length) {
                    empty.style.display = 'block';
                    return;
                }

                // Build checkbox rows
                list.innerHTML = data.map(inst => {
                    const checked = selectedIds.includes(inst.id) ? 'checked' : '';
                    const bg      = checked ? "background:'var(--san3a-sky-soft)'" : '';
                    return `
                    <label style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:9px;cursor:pointer;transition:background 0.15s;margin:0;${bg}" class="inst-check-row"
                        onmouseover="this.style.background='var(--san3a-sky-soft)'" onmouseout="this.style.background=this.querySelector('input').checked?'var(--san3a-sky-soft)':''">
                        <input type="checkbox" name="institution_ids[]" value="${inst.id}" class="${ctx}-inst-cb"
                            style="accent-color:var(--san3a-blue);width:16px;height:16px;cursor:pointer;"
                            ${checked} onchange="updateInstCount('${ctx}')">
                        <span style="display:flex;flex-direction:column;gap:1px;flex:1;">
                            <span style="font-weight:700;font-size:13px;color:var(--san3a-text);">${inst.name_ar}</span>
                            <span style="font-size:11px;color:#64748b;">${inst.code} &bull; طاقة ${inst.total_capacity.toLocaleString()} مقعد</span>
                        </span>
                    </label>`;
                }).join('');

                panel.style.display = 'block';
                updateInstCount(ctx);
            })
            .catch(() => { if (loading) loading.style.display = 'none'; });
    }

    // ── Count selected checkboxes for a context ───────────────────────────
    function updateInstCount(ctx) {
        const count = document.querySelectorAll('.' + ctx + '-inst-cb:checked').length;
        if (ctx === 'add') {
            const b = document.getElementById('addInstCountBadge');
            if (b) b.innerText = count + ' محدد';
        } else {
            const s = document.getElementById('editInstSelectedCount');
            if (s) s.innerText = count;
        }
    }

    // ── Edit modal: open + AJAX pre-selection ─────────────────────────────
    function openEditSpecialiteModal(id, code, nameAr, nameFr, level, durVal, durUnit, branch, minAge, maxAge) {
        document.getElementById('editSpecialiteForm').action = '/admin/specialites/' + id;
        document.getElementById('editSpecCode').value  = code;
        document.getElementById('editSpecNameAr').value = nameAr;
        document.getElementById('editSpecNameFr').value = nameFr;
        document.getElementById('editSpecLevel').value  = level;
        document.getElementById('editSpecDurVal').value = durVal;
        document.getElementById('editSpecDurUnit').value = durUnit;
        document.getElementById('editSpecBranch').value = branch;
        document.getElementById('editSpecMinAge').value = minAge || 16;
        document.getElementById('editSpecMaxAge').value = maxAge || 26;

        // Reset wilaya picker
        document.getElementById('editWilayaSelect').value = '';
        document.getElementById('editInstPanel').style.display = 'none';
        document.getElementById('editInstEmpty').style.display = 'none';
        document.getElementById('editInstList').innerHTML = '<p style="text-align:center;color:#64748b;padding:16px;font-size:13px;">اختر ولاية من القائمة أعلاه.</p>';
        document.getElementById('editInstSelectedCount').innerText = '0';

        // Fetch currently linked institution IDs, then auto-show their wilaya
        const loadingBadge = document.getElementById('editInstLoadingBadge');
        loadingBadge.style.display = 'inline';
        fetch('/admin/api/specialite-institutions/' + id)
            .then(r => r.json())
            .then(data => {
                loadingBadge.style.display = 'none';
                const linkedIds = data.institution_ids || [];
                // Store linked IDs on the form for later wilaya changes
                document.getElementById('editSpecialiteForm').dataset.linkedIds = JSON.stringify(linkedIds);
                if (linkedIds.length > 0) {
                    // Try to detect wilaya from first linked institution via API response
                    // Show summary of already-linked count
                    document.getElementById('editInstSelectedCount').innerText = linkedIds.length;
                }
            })
            .catch(() => { loadingBadge.style.display = 'none'; });

        openSan3aModal('editSpecialiteModal');
    }

    // When admin picks a wilaya in edit mode, load institutions pre-selecting linked ones
    document.getElementById('editWilayaSelect').addEventListener('change', function() {
        const form = document.getElementById('editSpecialiteForm');
        const linked = JSON.parse(form.dataset.linkedIds || '[]');
        loadInstsByWilaya('edit', this.value, linked);
    });

    // ── Delete modal ────────────────────────────────────────────────────
    function openDeleteSpecialiteModal(id, name) {
        document.getElementById('deleteSpecialiteForm').action = '/admin/specialites/' + id;
        document.getElementById('deleteSpecName').innerText = name;
        openSan3aModal('deleteSpecialiteModal');
    }

    // ── Excel export ────────────────────────────────────────────────────
    document.getElementById('btnExportExcelSpecs').addEventListener('click', () => {
        let table = document.getElementById('specialitesDataTable');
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
        downloadLink.download = 'SAN3A_Specialities_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
