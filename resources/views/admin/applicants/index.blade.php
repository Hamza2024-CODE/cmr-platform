@extends('layouts.app')

@section('title', 'قاعدة بيانات المترشحين - SAN3A')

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
    .btn-action-assign { background: #fef3c7; color: #b45309; }
    .btn-action-assign:hover { background: #fde68a; }
    .btn-action-print { background: #f1f5f9; color: #334155; }
    .btn-action-print:hover { background: #e2e8f0; }
    .btn-action-delete { background: #fef2f2; color: #991b1b; }
    .btn-action-delete:hover { background: #fecaca; }

    /* — مترشح تجاوز سن 26 — */
    .row-overage { background: #fff1f2 !important; }
    .row-overage:hover { background: #ffe4e6 !important; }
    .badge-overage {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5;
        padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 800;
        margin-right: 6px; white-space: nowrap;
    }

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
                    <i class="fa-solid fa-users" style="color: var(--san3a-sky);"></i> قاعدة بيانات المترشحين الوطنية
                    <span style="background: var(--san3a-gradient-blue); color: white; font-size: 13px; font-weight: 800; padding: 4px 14px; border-radius: 20px; letter-spacing: 0.3px;">
                        {{ number_format($applicants->total()) }} مترشح
                    </span>
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">تسيير، إضافة، توجيه، تعديل، طباعة وتصدير سجل المترشحين</p>
            </div>

            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button onclick="openSan3aModal('addApplicantModal')" class="btn-apple btn-apple-primary">
                    <i class="fa-solid fa-user-plus"></i> إضافة مترشح جديد
                </button>
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة السجل
                </button>
                <button id="btnExportExcelApplicants" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">

        {{-- ═══════════════ شريط الفلترة ═══════════════ --}}
        <form method="GET" action="{{ route('admin.applicants.index') }}" id="filterForm">
            <div style="display: grid; grid-template-columns: 1fr auto auto auto auto; gap: 12px; margin-bottom: 16px; align-items: end; flex-wrap: wrap;">

                {{-- البحث النصي --}}
                <div style="min-width: 220px;">
                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px;">
                        <i class="fa-solid fa-magnifying-glass"></i> الاسم / البريد الإلكتروني / رقم الهاتف
                    </label>
                    <input type="text" name="search" class="topbar-search-input" style="width: 100%;"
                        placeholder="ابحث هنا..." value="{{ request('search') }}">
                </div>

                {{-- الولاية --}}
                <div style="min-width: 180px;">
                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px;">
                        <i class="fa-solid fa-map-location-dot"></i> الولاية
                    </label>
                    <select name="wilaya_id" class="form-control-mac" style="height: 42px;">
                        <option value="">— كل الولايات —</option>
                        @foreach($wilayas as $w)
                            <option value="{{ $w->id }}" {{ request('wilaya_id') == $w->id ? 'selected' : '' }}>
                                {{ sprintf('%02d', $w->id) }} - {{ $w->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- التخصص المرغوب --}}
                <div style="min-width: 200px;">
                    <label style="font-size: 11px; font-weight: 700; color: #64748b; display: block; margin-bottom: 4px;">
                        <i class="fa-solid fa-shapes"></i> التخصص المرغوب
                    </label>
                    <select name="specialite_id" class="form-control-mac" style="height: 42px;">
                        <option value="">— جميع التخصصات —</option>
                        @foreach($specialites as $sp)
                            <option value="{{ $sp->id }}" {{ request('specialite_id') == $sp->id ? 'selected' : '' }}>
                                {{ $sp->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- فلتر تجاوز السن --}}
                <div style="align-self: end;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 10px 16px;
                        border: 1.5px solid {{ request('overage') ? '#fca5a5' : 'var(--san3a-border)' }};
                        border-radius: 12px; background: {{ request('overage') ? '#fef2f2' : 'var(--san3a-bg)' }};
                        font-size: 13px; font-weight: 700; color: {{ request('overage') ? '#b91c1c' : 'var(--san3a-text)' }};
                        white-space: nowrap; transition: all 0.2s;">
                        <input type="checkbox" name="overage" value="1" {{ request('overage') ? 'checked' : '' }}
                            style="accent-color: #ef4444; width: 15px; height: 15px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> متجاوزو السن +26
                    </label>
                </div>

                {{-- أزرار الإجراءات --}}
                <div style="display: flex; gap: 8px; align-self: end;">
                    <button type="submit" class="btn-apple btn-apple-primary" style="height: 42px; padding: 0 18px;">
                        <i class="fa-solid fa-filter"></i> تطبيق
                    </button>
                    <a href="{{ route('admin.applicants.index') }}" class="btn-apple btn-apple-secondary" style="height: 42px; padding: 0 14px;" title="إعادة تعيين الفلاتر">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </div>

            {{-- Active Filters Chips --}}
            @if(request('search') || request('wilaya_id') || request('specialite_id') || request('overage'))
            <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; align-items: center;">
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">الفلاتر النشطة:</span>
                @if(request('search'))
                    <span style="background: #dbeafe; color: #1d4ed8; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-magnifying-glass"></i> "{{ request('search') }}"
                        <a href="{{ request()->fullUrlWithoutQuery(['search']) }}" style="color: #1d4ed8; font-weight: 900; text-decoration: none;">×</a>
                    </span>
                @endif
                @if(request('wilaya_id'))
                    @php $selectedW = $wilayas->firstWhere('id', request('wilaya_id')); @endphp
                    <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-map-location-dot"></i> {{ $selectedW ? sprintf('%02d', $selectedW->id).' - '.$selectedW->name_ar : '' }}
                        <a href="{{ request()->fullUrlWithoutQuery(['wilaya_id']) }}" style="color: #065f46; font-weight: 900; text-decoration: none;">×</a>
                    </span>
                @endif
                @if(request('specialite_id'))
                    @php $selectedSp = $specialites->firstWhere('id', request('specialite_id')); @endphp
                    <span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-shapes"></i> {{ $selectedSp ? $selectedSp->name_ar : '' }}
                        <a href="{{ request()->fullUrlWithoutQuery(['specialite_id']) }}" style="color: #0369a1; font-weight: 900; text-decoration: none;">×</a>
                    </span>
                @endif
                @if(request('overage'))
                    <span style="background: #fef2f2; color: #b91c1c; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; border: 1px solid #fca5a5; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> متجاوزو السن +26
                        <a href="{{ request()->fullUrlWithoutQuery(['overage']) }}" style="color: #b91c1c; font-weight: 900; text-decoration: none;">×</a>
                    </span>
                @endif
                <span style="font-size: 12px; color: #64748b; margin-right: 4px;">
                    — {{ number_format($applicants->total()) }} نتيجة
                </span>
            </div>
            @endif
        </form>


        <table id="applicantsDataTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">الاسم واللقب</th>
                    <th style="padding: 14px;">التخصص المرغوب</th>
                    <th style="padding: 14px;">رقم التعريف الوطني</th>
                    <th style="padding: 14px;">تاريخ الميلاد</th>
                    <th style="padding: 14px;">الهاتف</th>
                    <th style="padding: 14px;">الطلبات</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applicants as $applicant)
                    @php $age = $applicant->date_of_birth ? (int) $applicant->date_of_birth->diffInYears(now()) : 0; @endphp
                    <tr style="border-bottom: 1px solid var(--san3a-border);" class="{{ $age > 26 ? 'row-overage' : '' }}">
                        <td style="padding: 14px;">
                            <strong>{{ $applicant->full_name_ar }}</strong>
                            @if($age > 26)
                                <span class="badge-overage"><i class="fa-solid fa-triangle-exclamation"></i> تجاوز السن</span>
                            @endif
                        </td>
                        <td style="padding: 14px; font-weight: 800; color: var(--san3a-blue);">
                            <span style="background: var(--san3a-sky-soft); padding: 4px 10px; border-radius: 10px; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-shapes" style="color: var(--san3a-sky);"></i>
                                {{ $applicant->applications->first()?->specialite?->name_ar ?? 'غير محدد' }}
                            </span>
                        </td>
                        <td style="padding: 14px;">
                            <span style="font-family: monospace; font-size: 13px; letter-spacing: 1px; color: #475569;" title="{{ $applicant->nin }}">
                                ••••••••••••••{{ $applicant->nin_last4 }}
                            </span>
                        </td>
                        <td style="padding: 14px; {{ $age > 26 ? 'color: #b91c1c; font-weight: 700;' : '' }}">
                            {{ $applicant->date_of_birth ? \Carbon\Carbon::parse($applicant->date_of_birth)->format('d/m/Y') : '-' }}
                            @if($age > 26)
                                <span style="font-size: 11px; color: #dc2626;">(العمر: {{ $age }} سنة)</span>
                            @endif
                        </td>
                        <td style="padding: 14px;">{{ $applicant->phone }}</td>
                        <td style="padding: 14px;"><span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 14px; font-weight: 800;">{{ $applicant->applications_count }}</span></td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <button class="btn-action-sm btn-action-details" title="عرض كافة التفاصيل" onclick="openApplicantDetailsModal('{{ addslashes($applicant->nin ?? '') }}', '{{ addslashes($applicant->full_name_ar) }}', '{{ addslashes($applicant->full_name_fr) }}', '{{ $applicant->date_of_birth ? \Carbon\Carbon::parse($applicant->date_of_birth)->format('d/m/Y') : '-' }}', '{{ $applicant->gender == 'M' ? 'ذكر (Masculin)' : 'أنثى (Féminin)' }}', '{{ addslashes($applicant->phone ?? '') }}', '{{ addslashes($applicant->email ?? '') }}', '{{ $applicant->applications_count }}')">
                                    <i class="fa-solid fa-eye"></i> تفاصيل
                                </button>
                                <a href="{{ route('admin.applications.index') }}?search={{ urlencode($applicant->nom_ar) }}" class="btn-action-sm btn-action-assign" title="توجيه ومتابعة الطلبات">
                                    <i class="fa-solid fa-route"></i> توجيه
                                </a>
                                <button class="btn-action-sm btn-action-print" title="طباعة ملف المترشح" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                                <button class="btn-action-sm btn-action-edit" title="تعديل المترشح" onclick="openEditApplicantModal('{{ $applicant->id }}', '{{ addslashes($applicant->nin ?? '') }}', '{{ addslashes($applicant->nom_ar ?? '') }}', '{{ addslashes($applicant->prenom_ar ?? '') }}', '{{ addslashes($applicant->nom_fr ?? '') }}', '{{ addslashes($applicant->prenom_fr ?? '') }}', '{{ $applicant->date_of_birth ? \Carbon\Carbon::parse($applicant->date_of_birth)->format('Y-m-d') : '' }}', '{{ $applicant->gender }}', '{{ addslashes($applicant->phone ?? '') }}', '{{ addslashes($applicant->email ?? '') }}')">
                                    <i class="fa-solid fa-pen"></i> تعديل
                                </button>
                                <button class="btn-action-sm btn-action-delete" title="حذف المترشح" onclick="openDeleteApplicantModal('{{ $applicant->id }}', '{{ addslashes($applicant->full_name_ar) }}')">
                                    <i class="fa-solid fa-trash"></i> حذف
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align: center; color: #64748b; padding: 32px;">لا يوجد مترشحون مسجلون.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $applicants->links() }}
        </div>
    </div>
</div>

<!-- Modal 1: Add Applicant -->
<div class="san3a-modal-backdrop" id="addApplicantModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-user-plus" style="color: var(--san3a-sky);"></i> تسجيل مترشح جديد</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('addApplicantModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="{{ route('admin.applicants.store') }}">
            @csrf
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">رقم التعريف الوطني (NIN) *</label>
                        <input type="text" name="nin" class="form-control-mac" maxlength="18" placeholder="18 رقم" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الجنس *</label>
                        <select name="gender" class="form-control-mac" required>
                            <option value="M">ذكر (Masculin)</option>
                            <option value="F">أنثى (Féminin)</option>
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اللقب بالعربية *</label>
                        <input type="text" name="nom_ar" class="form-control-mac" placeholder="اللقب بالعربية" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الاسم بالعربية *</label>
                        <input type="text" name="prenom_ar" class="form-control-mac" placeholder="الاسم بالعربية" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اللقب بالفرنسية *</label>
                        <input type="text" name="nom_fr" class="form-control-mac" placeholder="Nom en Français" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الاسم بالفرنسية *</label>
                        <input type="text" name="prenom_fr" class="form-control-mac" placeholder="Prénom en Français" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">تاريخ الميلاد *</label>
                        <input type="date" name="date_of_birth" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">رقم الهاتف *</label>
                        <input type="text" name="phone" class="form-control-mac" placeholder="06XXXXXXXX" required>
                    </div>
                </div>
                <div class="form-group-mac">
                    <label class="form-label-mac">البريد الإلكتروني *</label>
                    <input type="email" name="email" class="form-control-mac" placeholder="example@mail.dz" required>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('addApplicantModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-plus"></i> إضافة المترشح</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Applicant -->
<div class="san3a-modal-backdrop" id="editApplicantModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-pen-to-square" style="color: var(--san3a-sky);"></i> تعديل بيانات المترشح</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('editApplicantModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editApplicantForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="san3a-modal-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac">رقم التعريف الوطني (NIN) *</label>
                        <input type="text" name="nin" id="editNin" class="form-control-mac" maxlength="18" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الجنس *</label>
                        <select name="gender" id="editGender" class="form-control-mac" required>
                            <option value="M">ذكر (Masculin)</option>
                            <option value="F">أنثى (Féminin)</option>
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اللقب بالعربية *</label>
                        <input type="text" name="nom_ar" id="editNomAr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الاسم بالعربية *</label>
                        <input type="text" name="prenom_ar" id="editPrenomAr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">اللقب بالفرنسية *</label>
                        <input type="text" name="nom_fr" id="editNomFr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">الاسم بالفرنسية *</label>
                        <input type="text" name="prenom_fr" id="editPrenomFr" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">تاريخ الميلاد *</label>
                        <input type="date" name="date_of_birth" id="editDob" class="form-control-mac" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac">رقم الهاتف *</label>
                        <input type="text" name="phone" id="editPhone" class="form-control-mac" required>
                    </div>
                </div>
                <div class="form-group-mac">
                    <label class="form-label-mac">البريد الإلكتروني *</label>
                    <input type="email" name="email" id="editEmail" class="form-control-mac" required>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('editApplicantModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-save"></i> حفظ التحديثات</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Delete Applicant -->
<div class="san3a-modal-backdrop" id="deleteApplicantModal">
    <div class="san3a-modal-card" style="max-width: 480px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title" style="color: #991b1b;"><i class="fa-solid fa-user-xmark"></i> تأكيد حذف المترشح</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('deleteApplicantModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="deleteApplicantForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="san3a-modal-body">
                <p style="font-size: 15px; color: var(--san3a-text);">
                    هل أنت تأكد من حذف ملف المترشح <strong id="deleteApplicantName" style="color: #991b1b;"></strong> وكافة الطلبات التابعة له؟
                </p>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px;">هذا الإجراء غير قابل للتراجع.</p>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('deleteApplicantModal')">إلغاء</button>
                <button type="submit" class="btn-apple" style="background: #ef4444; color: white;"><i class="fa-solid fa-trash"></i> حذف المترشح</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: View Applicant Details -->
<div class="san3a-modal-backdrop" id="viewApplicantDetailsModal">
    <div class="san3a-modal-card" style="max-width: 600px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-id-card-clip" style="color: var(--san3a-sky);"></i> البطاقة الفنية والشخصية للمترشح</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('viewApplicantDetailsModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="san3a-modal-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                <div style="background: var(--san3a-sky-soft); padding: 14px; border-radius: 14px; grid-column: 1 / -1;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">رقم التعريف الوطني NIN</div>
                    <div style="font-size: 18px; font-weight: 900; font-family: monospace; color: var(--san3a-blue);" id="applicantDetNin"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">الاسم واللقب بالعربية</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text);" id="applicantDetNameAr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">الاسم واللقب بالفرنسية</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text);" id="applicantDetNameFr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">تاريخ الميلاد والجنس</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);"><span id="applicantDetDob"></span> - <span id="applicantDetGender"></span></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">عدد التسجيلات والطلبات المقدمة</div>
                    <div style="font-size: 15px; font-weight: 900; color: var(--san3a-blue);"><span id="applicantDetAppsCount"></span> طلب تسجيل</div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px; grid-column: 1 / -1;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">معلومات الاتصال التواصلية</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text); margin-top: 4px;"><i class="fa-solid fa-phone"></i> <span id="applicantDetPhone"></span></div>
                    <div style="font-size: 13px; color: #64748b; margin-top: 2px;"><i class="fa-solid fa-envelope"></i> <span id="applicantDetEmail"></span></div>
                </div>
            </div>
        </div>
        <div class="san3a-modal-footer">
            <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('viewApplicantDetailsModal')">إغلاق النافذة</button>
            <button type="button" class="btn-apple btn-apple-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> طباعة ملف المترشح</button>
        </div>
    </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function openApplicantDetailsModal(nin, nameAr, nameFr, dob, gender, phone, email, appsCount) {
        document.getElementById('applicantDetNin').innerText = nin || 'غير مسجل';
        document.getElementById('applicantDetNameAr').innerText = nameAr;
        document.getElementById('applicantDetNameFr').innerText = nameFr;
        document.getElementById('applicantDetDob').innerText = dob || '-';
        document.getElementById('applicantDetGender').innerText = gender || '-';
        document.getElementById('applicantDetPhone').innerText = phone || '-';
        document.getElementById('applicantDetEmail').innerText = email || '-';
        document.getElementById('applicantDetAppsCount').innerText = appsCount;
        openSan3aModal('viewApplicantDetailsModal');
    }
    function openEditApplicantModal(id, nin, nomAr, prenomAr, nomFr, prenomFr, dob, gender, phone, email) {
        document.getElementById('editApplicantForm').action = '/admin/applicants/' + id;
        document.getElementById('editNin').value = nin;
        document.getElementById('editNomAr').value = nomAr;
        document.getElementById('editPrenomAr').value = prenomAr;
        document.getElementById('editNomFr').value = nomFr;
        document.getElementById('editPrenomFr').value = prenomFr;
        document.getElementById('editDob').value = dob;
        document.getElementById('editGender').value = gender;
        document.getElementById('editPhone').value = phone;
        document.getElementById('editEmail').value = email;
        openSan3aModal('editApplicantModal');
    }

    function openDeleteApplicantModal(id, name) {
        document.getElementById('deleteApplicantForm').action = '/admin/applicants/' + id;
        document.getElementById('deleteApplicantName').innerText = name;
        openSan3aModal('deleteApplicantModal');
    }

    document.getElementById('btnExportExcelApplicants').addEventListener('click', () => {
        let table = document.getElementById('applicantsDataTable');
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
        downloadLink.download = 'SAN3A_Applicants_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
