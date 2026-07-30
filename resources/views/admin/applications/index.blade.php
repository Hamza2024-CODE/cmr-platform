@extends('layouts.app')

@section('title', 'إدارة التسجيلات والطلبات - SAN3A')

@section('styles')
<style>
    .action-btn-group {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .btn-action-sm {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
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

    /* — طلب مترشح تجاوز سن 26 — */
    .row-overage { background: #fff1f2 !important; }
    .row-overage:hover { background: #ffe4e6 !important; }
    .badge-overage {
        display: inline-flex; align-items: center; gap: 4px;
        background: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5;
        padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 800;
        white-space: nowrap;
    }

    .toolbar-actions-flex {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    @media print {
        .mac-nav, .topbar-search-wrapper, .toolbar-actions-flex, .action-btn-group, .mobile-bottom-nav, .site-footer {
            display: none !important;
        }
        .apple-card { box-shadow: none !important; border: 1px solid #000 !important; }
    }
</style>
@endsection

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')

        <!-- Page Header Bar -->
    <div class="apple-card" style="margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-folder-open" style="color: var(--san3a-sky);"></i> إدارة طلبات التسجيل الوطنية
                    <span style="background: var(--san3a-gradient-blue); color: white; font-size: 13px; font-weight: 800; padding: 4px 14px; border-radius: 20px; letter-spacing: 0.3px;">
                        {{ number_format($applications->total()) }} سجل
                    </span>
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">إدارة، توجيه، تعديل، طباعة وتصدير كافة طلبات التسجيل</p>
            </div>

            <div class="toolbar-actions-flex">
                <button onclick="openBatchAssignModal()" class="btn-apple btn-apple-primary" style="background: var(--san3a-gradient-blue); border: none;">
                    <i class="fa-solid fa-users-gear"></i> توجيه دفعة من المترشحين (التوجيه الجماعي)
                </button>
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة التقرير
                </button>
                <button id="btnExportExcel" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>

                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <div class="apple-card">
        <form method="GET" action="{{ route('admin.applications.index') }}" style="display: flex; gap: 14px; margin-bottom: 24px; flex-wrap: wrap;">
            <input type="text" name="search" class="topbar-search-input" style="flex: 1; min-width: 280px;" placeholder="بحث برقم التتبع، الاسم، أو اللقب..." value="{{ request('search') }}">
            <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-magnifying-glass"></i> بحث</button>
        </form>

        <table class="san3a-data-table" id="applicationsDataTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
            <thead>
                <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                    <th style="padding: 14px;">رقم التتبع</th>
                    <th style="padding: 14px;">المترشح</th>
                    <th style="padding: 14px;">الولاية</th>
                    <th style="padding: 14px;">التخصص المطلوبة</th>
                    <th style="padding: 14px;">تاريخ التقديم</th>
                    <th style="padding: 14px;">الحالة</th>
                    <th style="padding: 14px; text-align: center;">الإجراءات والعمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    @php
                        $appAge = $app->applicant?->date_of_birth
                            ? (int) $app->applicant->date_of_birth->diffInYears(now())
                            : 0;
                        $formattedDob = $app->applicant?->date_of_birth ? \Carbon\Carbon::parse($app->applicant->date_of_birth)->format('d/m/Y') : '-';
                        $formattedJoining = $app->placement?->joining_at ? \Carbon\Carbon::parse($app->placement->joining_at)->format('d/m/Y H:i') : 'غير محدد بعد';
                    @endphp
                    <tr style="border-bottom: 1px solid var(--san3a-border);" class="{{ $appAge > 26 ? 'row-overage' : '' }}">
                        <td style="padding: 14px;"><strong style="color: var(--san3a-blue);">{{ $app->tracking_number }}</strong></td>
                        <td style="padding: 14px;">
                            {{ $app->applicant->full_name_ar }}
                            @if($appAge > 26)
                                <br>
                                <span class="badge-overage">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    تجاوز السن — {{ $appAge }} سنة
                                </span>
                            @endif
                        </td>
                        <td style="padding: 14px;">{{ sprintf('%02d', $app->wilaya_id) }} - {{ $app->wilaya->name_ar }}</td>
                        <td style="padding: 14px;">{{ $app->specialite->name_ar }}</td>
                        <td style="padding: 14px;">{{ $app->created_at->format('Y-m-d H:i') }}</td>
                        <td style="padding: 14px;">
                            <span style="background: #e0f2fe; color: #0369a1; padding: 4px 12px; border-radius: 16px; font-weight: 700; font-size: 12px;">
                                {{ $app->status->labelAr() }}
                            </span>
                        </td>
                        <td style="padding: 14px; text-align: center;">
                            <div class="action-btn-group" style="justify-content: center;">
                                <button class="btn-action-sm btn-action-details" title="عرض التفاصيل الكاملة" onclick="openAppDetailsModal('{{ addslashes($app->tracking_number) }}', '{{ addslashes($app->applicant?->full_name_ar ?? '') }}', '{{ addslashes($app->applicant?->full_name_fr ?? '') }}', '{{ addslashes($app->applicant?->nin ?? '') }}', '{{ $formattedDob }}', '{{ $app->applicant?->gender == 'M' ? 'ذكر' : 'أنثى' }}', '{{ addslashes($app->applicant?->phone ?? '') }}', '{{ addslashes($app->applicant?->email ?? '') }}', '{{ sprintf('%02d', $app->wilaya_id) }} - {{ addslashes($app->wilaya->name_ar) }}', '{{ addslashes($app->specialite->name_ar) }}', '{{ addslashes($app->placement?->institution?->name_ar ?? 'غير مسند بعد') }}', '{{ addslashes($app->status->labelAr()) }}', '{{ addslashes($app->workflow?->currentStage?->name_ar ?? 'الاستقبال والتسجيل') }}', '{{ $app->created_at->format('Y-m-d H:i') }}', '{{ $formattedJoining }}')">
                                    <i class="fa-solid fa-eye"></i> تفاصيل
                                </button>
                                <button class="btn-action-sm btn-action-assign" title="توجيه المترشح" onclick="openAssignModal('{{ $app->id }}', '{{ addslashes($app->tracking_number) }}', '{{ addslashes($app->applicant?->full_name_ar ?? '') }}', '{{ $app->wilaya_id }}', '{{ $app->placement?->institution_id }}', '{{ $app->status->value }}')">
                                    <i class="fa-solid fa-route"></i> توجيه
                                </button>
                                <button class="btn-action-sm btn-action-print" title="طباعة الاستدعاء" onclick="window.print()">
                                    <i class="fa-solid fa-print"></i> طباعة
                                </button>
                                <button class="btn-action-sm btn-action-edit" title="تعديل الطلب" onclick="openEditAppModal('{{ $app->id }}', '{{ addslashes($app->tracking_number) }}', '{{ $app->specialite_id }}', '{{ $app->wilaya_id }}', '{{ $app->status->value }}')">
                                    <i class="fa-solid fa-pen"></i> تعديل
                                </button>
                                <button class="btn-action-sm btn-action-delete" title="حذف الطلب" onclick="openDeleteAppModal('{{ $app->id }}', '{{ addslashes($app->tracking_number) }}')">
                                    <i class="fa-solid fa-trash"></i> حذف
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; color: #64748b; padding: 32px;">لا توجد طلبات مسجلة.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $applications->links() }}
        </div>
    </div>
</div>

<!-- Modal 1: Orientation & Assignment -->
<div class="san3a-modal-backdrop" id="assignModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-route" style="color: var(--san3a-sky);"></i> توجيه وإسناد المترشح</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('assignModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="assignForm" method="POST" action="">
            @csrf
            <div class="san3a-modal-body">
                <p style="font-size: 14px; margin-bottom: 18px; color: #64748b;">
                    المترشح: <strong id="assignApplicantName" style="color: var(--san3a-blue);"></strong> (رقم التتبع: <span id="assignTrackingNumber"></span>)
                </p>

                <div class="form-group-mac">
                    <label class="form-label-mac">المؤسسة التكوينية المستقبلة *</label>
                    <div id="assignInstLoading" style="display:none; color: #64748b; font-size: 13px; padding: 10px 0;"><i class="fa-solid fa-spinner fa-spin"></i> جاري تحميل مراكز الولاية...</div>
                    <select name="institution_id" id="assignInstitutionId" class="form-control-mac" required>
                        <option value="">-- اختر المركز أو المعهد التكويني --</option>
                    </select>
                    <p id="assignInstEmpty" style="display:none; font-size: 13px; color: #f59e0b; margin-top: 6px;"><i class="fa-solid fa-triangle-exclamation"></i> لا توجد مراكز تكوينية نشطة في هذه الولاية.</p>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">تاريخ ووقت الالتحاق بالمؤسسة التكوينية *</label>
                    <input type="datetime-local" name="joining_at" id="assignJoiningAt" class="form-control-mac" required>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">حالة الطلب بعد التوجيه *</label>
                    <select name="status" id="assignStatus" class="form-control-mac" required>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}">{{ $st->labelAr() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">ملاحظات وقرار اللجنة</label>
                    <textarea name="notes" class="form-control-mac" rows="3" placeholder="ملاحظات توجيهية إضافية..."></textarea>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('assignModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-check"></i> تأكيد التوجيه</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Edit Application -->
<div class="san3a-modal-backdrop" id="editAppModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-pen-to-square" style="color: var(--san3a-sky);"></i> تعديل بيانات طلب التسجيل</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('editAppModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editAppForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="san3a-modal-body">
                <p style="font-size: 14px; margin-bottom: 18px; color: #64748b;">
                    طلب التسجيل رقم: <strong id="editTrackingNumber" style="color: var(--san3a-blue);"></strong>
                </p>

                <div class="form-group-mac">
                    <label class="form-label-mac">التخصص المطلوبة *</label>
                    <select name="specialite_id" id="editSpecialiteId" class="form-control-mac" required>
                        @foreach($specialites as $spec)
                            <option value="{{ $spec->id }}">{{ $spec->code }} - {{ $spec->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">الولاية *</label>
                    <select name="wilaya_id" id="editWilayaId" class="form-control-mac" required>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->id }}">{{ sprintf('%02d', $wilaya->id) }} - {{ $wilaya->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-mac">
                    <label class="form-label-mac">حالة الطلب *</label>
                    <select name="status" id="editAppStatus" class="form-control-mac" required>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}">{{ $st->labelAr() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('editAppModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-save"></i> حفظ التغييرات</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Delete Confirmation -->
<div class="san3a-modal-backdrop" id="deleteAppModal">
    <div class="san3a-modal-card" style="max-width: 480px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title" style="color: #991b1b;"><i class="fa-solid fa-triangle-exclamation"></i> تأكيد الحذف والإلغاء</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('deleteAppModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="deleteAppForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="san3a-modal-body">
                <p style="font-size: 15px; color: var(--san3a-text);">
                    هل أنت تأكد من إلغاء وحذف الطلب رقم <strong id="deleteTrackingNumber" style="color: #991b1b;"></strong> نهائياً؟
                </p>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px;">لا يمكن التراجع عن هذا الإجراء بعد تنفيذه.</p>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('deleteAppModal')">إلغاء</button>
                <button type="submit" class="btn-apple" style="background: #ef4444; color: white;"><i class="fa-solid fa-trash"></i> تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: View Application & Applicant Details -->
<div class="san3a-modal-backdrop" id="viewAppDetailsModal">
    <div class="san3a-modal-card" style="max-width: 680px;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-address-card" style="color: var(--san3a-sky);"></i> تفاصيل طلب التسجيل والمترشح</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('viewAppDetailsModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="san3a-modal-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <div style="background: var(--san3a-sky-soft); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">رقم التتبع الرسمية</div>
                    <div style="font-size: 16px; font-weight: 900; color: var(--san3a-blue);" id="detTracking"></div>
                </div>

                <div style="background: var(--san3a-sky-soft); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">حالة الطلب ومرحلة العمل</div>
                    <div style="font-size: 15px; font-weight: 900; color: var(--san3a-blue);"><span id="detStatus"></span> (<span id="detStage"></span>)</div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">اسم المترشح (بالعربية والفرنسية)</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);" id="detNameAr"></div>
                    <div style="font-size: 12px; color: #64748b;" id="detNameFr"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">رقم التعريف الوطني NIN</div>
                    <div style="font-size: 14px; font-weight: 800; font-family: monospace; color: var(--san3a-text);" id="detNin"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">تاريخ الميلاد والجنس</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);"><span id="detDob"></span> - <span id="detGender"></span></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">معلومات الاتصال (الهاتف والبريد)</div>
                    <div style="font-size: 13.5px; font-weight: 800; color: var(--san3a-text);"><i class="fa-solid fa-phone"></i> <span id="detPhone"></span></div>
                    <div style="font-size: 12px; color: #64748b;"><i class="fa-solid fa-envelope"></i> <span id="detEmail"></span></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">الولاية والتخصص المطلوبة</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text);" id="detWilaya"></div>
                    <div style="font-size: 13px; color: var(--san3a-blue); font-weight: 700;" id="detSpec"></div>
                </div>

                <div style="background: #f8fafc; border: 1px solid var(--san3a-border); padding: 14px; border-radius: 14px;">
                    <div style="font-size: 11px; font-weight: 800; color: #64748b;">المؤسسة التكوينية المسندة</div>
                    <div style="font-size: 14px; font-weight: 800; color: #0369a1;" id="detInst"></div>
                </div>

                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 14px; border-radius: 14px; grid-column: 1 / -1;">
                    <div style="font-size: 11px; font-weight: 800; color: #166534;"><i class="fa-solid fa-calendar-check"></i> موعد وتاريخ الالتحاق بالمؤسسة التكوينية</div>
                    <div style="font-size: 15px; font-weight: 900; color: #15803d; margin-top: 4px;" id="detJoiningAt">غير محدد بعد</div>
                </div>
            </div>

            <div style="margin-top: 14px; font-size: 12px; color: #94a3b8; text-align: left;">
                تاريخ تقديم الطلب: <span id="detCreatedAt"></span>
            </div>
        </div>
        <div class="san3a-modal-footer">
            <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('viewAppDetailsModal')">إغلاق النافذة</button>
            <button type="button" class="btn-apple btn-apple-primary" onclick="window.print()"><i class="fa-solid fa-print"></i> طباعة البطاقة</button>
        </div>
    </div>
</div>

<!-- Modal 5: Batch Orientation — Full Applicant Selection -->
<div class="san3a-modal-backdrop" id="batchAssignModal">
    <div class="san3a-modal-card" style="max-width: 900px; width: 96vw;">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title">
                <i class="fa-solid fa-users-gear" style="color: var(--san3a-sky);"></i>
                التوجيه الجماعي للمترشحين — اختيار الدفعة
            </h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('batchAssignModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="san3a-modal-body" style="padding: 0;">

            {{-- ══ الشريط العلوي: الفلترة ══ --}}
            <div style="background: var(--san3a-sky-soft); border-bottom: 1px solid var(--san3a-border); padding: 18px 22px;">
                <div style="font-size: 13px; font-weight: 800; color: var(--san3a-blue); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                    <span style="background: var(--san3a-blue); color: white; border-radius: 50%; width: 24px; height: 24px; display:inline-flex; align-items:center; justify-content:center; font-size:12px;">1</span>
                    اختيار الولاية والتخصص لعرض المترشحين المؤهلين
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 12px; align-items: end;">
                    <div class="form-group-mac" style="margin-bottom: 0;">
                        <label class="form-label-mac"><i class="fa-solid fa-map-location-dot"></i> الولاية *</label>
                        <select id="batchWilayaId" class="form-control-mac" onchange="loadBatchApplicants()">
                            <option value="">— اختر الولاية أولاً —</option>
                            @foreach($wilayas as $w)
                                <option value="{{ $w->id }}">{{ sprintf('%02d', $w->id) }} - {{ $w->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-mac" style="margin-bottom: 0;">
                        <label class="form-label-mac"><i class="fa-solid fa-graduation-cap"></i> التخصص (اختياري)</label>
                        <select id="batchSpecialiteId" class="form-control-mac" onchange="loadBatchApplicants()">
                            <option value="">— كافة التخصصات —</option>
                            @foreach($specialites as $sp)
                                <option value="{{ $sp->id }}">{{ $sp->code }} - {{ $sp->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="button" class="btn-apple btn-apple-primary" style="height: 42px; white-space: nowrap;" onclick="loadBatchApplicants()">
                            <i class="fa-solid fa-rotate"></i> تحديث القائمة
                        </button>
                    </div>
                </div>
            </div>

            {{-- ══ منطقة الجدول: قائمة المترشحين ══ --}}
            <div style="padding: 18px 22px; border-bottom: 1px solid var(--san3a-border);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                    <div style="font-size: 13px; font-weight: 800; color: var(--san3a-blue); display: flex; align-items: center; gap: 8px;">
                        <span style="background: var(--san3a-blue); color: white; border-radius: 50%; width: 24px; height: 24px; display:inline-flex; align-items:center; justify-content:center; font-size:12px;">2</span>
                        اختيار المترشحين للدفعة
                        <span id="batchTotalBadge" style="background: #dbeafe; color: #1d4ed8; padding: 3px 10px; border-radius: 20px; font-size: 12px;"></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span id="batchSelectedBadge" style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 800; display: none;">
                            <i class="fa-solid fa-check-circle"></i> <span id="batchSelectedCount">0</span> / 30 مترشح محدد
                        </span>
                        <button type="button" id="btnSelectAll30" onclick="selectFirst30()" class="btn-apple btn-apple-secondary" style="font-size: 12px; padding: 6px 12px; display: none;">
                            <i class="fa-solid fa-check-double"></i> تحديد أول 30
                        </button>
                        <button type="button" id="btnClearAll" onclick="clearAllSelections()" class="btn-apple btn-apple-secondary" style="font-size: 12px; padding: 6px 12px; display: none;">
                            <i class="fa-solid fa-square-xmark"></i> إلغاء الكل
                        </button>
                    </div>
                </div>

                {{-- حالة التحميل / الفارغ --}}
                <div id="batchLoadingState" style="text-align: center; padding: 40px; color: #64748b; display: none;">
                    <i class="fa-solid fa-spinner fa-spin fa-2x"></i>
                    <div style="margin-top: 10px; font-size: 14px;">جاري تحميل المترشحين...</div>
                </div>
                <div id="batchEmptyState" style="text-align: center; padding: 40px; color: #94a3b8; display: none;">
                    <i class="fa-solid fa-users-slash fa-2x"></i>
                    <div style="margin-top: 10px; font-size: 14px;">لا يوجد مترشحون مؤهلون في هذه الولاية / التخصص المحدد</div>
                </div>
                <div id="batchInitState" style="text-align: center; padding: 40px; color: #94a3b8;">
                    <i class="fa-solid fa-map-location-dot fa-2x"></i>
                    <div style="margin-top: 10px; font-size: 14px;">اختر الولاية أعلاه لعرض قائمة المترشحين المؤهلين</div>
                </div>

                {{-- جدول المترشحين --}}
                <div id="batchTableWrapper" style="display: none; max-height: 320px; overflow-y: auto; border: 1px solid var(--san3a-border); border-radius: 12px;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 12.5px;">
                        <thead style="position: sticky; top: 0; z-index: 1;">
                            <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                                <th style="padding: 10px 12px; width: 40px;">
                                    <input type="checkbox" id="batchSelectAllChk" onchange="toggleAllBatch(this)" title="تحديد الكل (حد 30)" style="width: 15px; height: 15px; accent-color: var(--san3a-blue);">
                                </th>
                                <th style="padding: 10px 12px;">#</th>
                                <th style="padding: 10px 12px;">رقم التتبع</th>
                                <th style="padding: 10px 12px;">الاسم واللقب بالعربية</th>
                                <th style="padding: 10px 12px;">الاسم بالفرنسية</th>
                                <th style="padding: 10px 12px;">ت. الميلاد</th>
                                <th style="padding: 10px 12px;">الجنس</th>
                                <th style="padding: 10px 12px;">التخصص</th>
                                <th style="padding: 10px 12px;">الهاتف</th>
                            </tr>
                        </thead>
                        <tbody id="batchApplicantsBody"></tbody>
                    </table>
                </div>

                {{-- تحذير الحد 30 --}}
                <div id="batchLimitWarning" style="display: none; background: #fef3c7; border: 1px solid #fcd34d; border-radius: 10px; padding: 10px 14px; margin-top: 10px; font-size: 12.5px; color: #b45309; font-weight: 700;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    وصلت للحد الأقصى (30 مترشح لكل دفعة). قم بتأكيد التوجيه أو ألغِ بعض الاختيارات لإضافة آخرين.
                </div>
            </div>

            {{-- ══ الخطوة 3: المؤسسة + التاريخ ══ --}}
            <div id="batchStep3" style="padding: 18px 22px; display: none;">
                <div style="font-size: 13px; font-weight: 800; color: #166534; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                    <span style="background: #166534; color: white; border-radius: 50%; width: 24px; height: 24px; display:inline-flex; align-items:center; justify-content:center; font-size:12px;">3</span>
                    تحديد المؤسسة التكوينية وموعد الالتحاق
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                    <div class="form-group-mac">
                        <label class="form-label-mac"><i class="fa-solid fa-building-columns"></i> المؤسسة التكوينية المستقبلة *</label>
                        <div id="batchInstLoadingStep3" style="display:none; font-size:13px; color:#64748b; padding: 8px 0;"><i class="fa-solid fa-spinner fa-spin"></i> جاري تحميل المراكز...</div>
                        <select id="batchInstitutionId" name="institution_id" class="form-control-mac" required onchange="filterBatchBranchesByInst(this.value)">
                            <option value="">-- اختر الولاية أولاً --</option>
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac"><i class="fa-solid fa-people-roof"></i> الفوج / الفرع (القسم)</label>
                        <select id="batchBranchId" name="branch_id" class="form-control-mac">
                            <option value="">-- اختر الفوج/الفرع (اختياري) --</option>
                            @foreach(\App\Models\Branch::with('institution')->where('status', 'active')->get() as $br)
                                <option value="{{ $br->id }}" data-inst="{{ $br->institution_id }}">{{ $br->name }} ({{ $br->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac" style="color: #166534;"><i class="fa-solid fa-calendar-check"></i> تاريخ ووقت الالتحاق بالدراسة *</label>
                        <input type="datetime-local" id="batchJoiningAt" name="joining_at" class="form-control-mac" style="border-color: #86efac;" required>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac"><i class="fa-solid fa-flag"></i> حالة الطلبات بعد التوجيه *</label>
                        <select id="batchStatus" name="status" class="form-control-mac" required>
                            @foreach($statuses as $st)
                                <option value="{{ $st->value }}" {{ in_array($st->value, ['ORIENTED','ASSIGNED']) ? 'selected' : '' }}>
                                    {{ $st->labelAr() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-mac">
                        <label class="form-label-mac"><i class="fa-solid fa-note-sticky"></i> ملاحظات لجنة التوجيه</label>
                        <input type="text" id="batchNotes" name="notes" class="form-control-mac" placeholder="مثال: الدفعة الأولى — سبتمبر 2026">
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ Footer ══ --}}
        <div class="san3a-modal-footer">
            <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('batchAssignModal')">
                <i class="fa-solid fa-xmark"></i> إلغاء
            </button>
            <button type="button" id="btnConfirmBatch" class="btn-apple btn-apple-primary" onclick="submitBatchAssign()" style="display: none; background: var(--san3a-gradient-blue); border: none;">
                <i class="fa-solid fa-share-from-square"></i>
                تأكيد توجيه <span id="btnConfirmCount">0</span> مترشح
            </button>
        </div>
    </div>
</div>

    </section>
</div>
@endsection


@section('scripts')
<script>
    // ═══════════════════════════════════════════════════
    // Batch Assignment — Checkbox-based Selection Logic
    // ═══════════════════════════════════════════════════
    const BATCH_MAX = 30;
    let batchAllApplicants = []; // full list from API

    function openBatchAssignModal() {
        // Reset state
        batchAllApplicants = [];
        document.getElementById('batchWilayaId').value = '';
        document.getElementById('batchSpecialiteId').value = '';
        document.getElementById('batchApplicantsBody').innerHTML = '';
        document.getElementById('batchTableWrapper').style.display = 'none';
        document.getElementById('batchInitState').style.display = 'block';
        document.getElementById('batchEmptyState').style.display = 'none';
        document.getElementById('batchLoadingState').style.display = 'none';
        document.getElementById('batchStep3').style.display = 'none';
        document.getElementById('btnConfirmBatch').style.display = 'none';
        document.getElementById('btnSelectAll30').style.display = 'none';
        document.getElementById('btnClearAll').style.display = 'none';
        document.getElementById('batchSelectedBadge').style.display = 'none';
        document.getElementById('batchLimitWarning').style.display = 'none';
        document.getElementById('batchTotalBadge').innerText = '';
        document.getElementById('batchSelectAllChk').checked = false;
        document.getElementById('batchInstitutionId').innerHTML = '<option value="">-- اختر الولاية أولاً --</option>';
        openSan3aModal('batchAssignModal');
    }

    function loadBatchApplicants() {
        const wilayaId = document.getElementById('batchWilayaId').value;
        const specId   = document.getElementById('batchSpecialiteId').value;

        if (!wilayaId) return;

        // Show loading
        document.getElementById('batchInitState').style.display = 'none';
        document.getElementById('batchEmptyState').style.display = 'none';
        document.getElementById('batchTableWrapper').style.display = 'none';
        document.getElementById('batchLoadingState').style.display = 'block';
        document.getElementById('batchStep3').style.display = 'none';
        document.getElementById('btnConfirmBatch').style.display = 'none';
        document.getElementById('batchSelectedBadge').style.display = 'none';
        document.getElementById('btnSelectAll30').style.display = 'none';
        document.getElementById('btnClearAll').style.display = 'none';
        document.getElementById('batchLimitWarning').style.display = 'none';
        document.getElementById('batchTotalBadge').innerText = '';

        let url = '/admin/api/eligible-applicants?wilaya_id=' + wilayaId;
        if (specId) url += '&specialite_id=' + specId;

        fetch(url)
            .then(r => r.json())
            .then(data => {
                document.getElementById('batchLoadingState').style.display = 'none';
                batchAllApplicants = data;

                if (data.length === 0) {
                    document.getElementById('batchEmptyState').style.display = 'block';
                    document.getElementById('batchTotalBadge').innerText = '';
                    return;
                }

                document.getElementById('batchTotalBadge').innerText = data.length + ' مترشح مؤهل';

                // Render rows
                const tbody = document.getElementById('batchApplicantsBody');
                tbody.innerHTML = '';
                data.forEach((app, idx) => {
                    const tr = document.createElement('tr');
                    tr.style.cssText = 'border-bottom: 1px solid #e2e8f0; transition: background 0.15s;';
                    tr.innerHTML = `
                        <td style="padding: 9px 12px;">
                            <input type="checkbox" class="batchChk" data-id="${app.id}"
                                   onchange="updateBatchSelection()"
                                   style="width: 15px; height: 15px; accent-color: var(--san3a-blue); cursor: pointer;">
                        </td>
                        <td style="padding: 9px 12px; color: #64748b; font-size: 11px;">${idx + 1}</td>
                        <td style="padding: 9px 12px; font-family: monospace; font-size: 11px; color: var(--san3a-blue); white-space: nowrap;">${app.tracking_number}</td>
                        <td style="padding: 9px 12px; font-weight: 700; white-space: nowrap;">${app.full_name_ar}</td>
                        <td style="padding: 9px 12px; color: #64748b; font-size: 11px; white-space: nowrap;">${app.full_name_fr}</td>
                        <td style="padding: 9px 12px; white-space: nowrap; font-size: 11px;">${app.date_of_birth}</td>
                        <td style="padding: 9px 12px; white-space: nowrap;">
                            <span style="background: ${app.gender === 'ذكر' ? '#dbeafe' : '#fce7f3'}; color: ${app.gender === 'ذكر' ? '#1d4ed8' : '#be185d'}; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 700;">
                                ${app.gender}
                            </span>
                        </td>
                        <td style="padding: 9px 12px; font-size: 11px; color: #64748b; white-space: nowrap;">${app.specialite}</td>
                        <td style="padding: 9px 12px; font-size: 11px; font-family: monospace;">${app.phone}</td>
                    `;
                    tbody.appendChild(tr);
                });

                document.getElementById('batchTableWrapper').style.display = 'block';
                document.getElementById('btnSelectAll30').style.display = 'inline-flex';
                document.getElementById('btnClearAll').style.display = 'inline-flex';

                // Load institutions for this wilaya
                loadBatchInstitutions(wilayaId);
            })
            .catch(() => {
                document.getElementById('batchLoadingState').style.display = 'none';
                document.getElementById('batchEmptyState').style.display = 'block';
            });
    }

    function loadBatchInstitutions(wilayaId) {
        const sel     = document.getElementById('batchInstitutionId');
        const loading = document.getElementById('batchInstLoadingStep3');
        sel.innerHTML = '<option value="">-- جاري التحميل... --</option>';
        loading.style.display = 'block';

        fetch('/admin/api/institutions-by-wilaya/' + wilayaId)
            .then(r => r.json())
            .then(data => {
                loading.style.display = 'none';
                sel.innerHTML = '<option value="">-- اختر المركز أو المعهد التكويني --</option>';
                data.forEach(inst => {
                    const opt = document.createElement('option');
                    opt.value = inst.id;
                    opt.textContent = inst.code + ' - ' + inst.name_ar + ' (' + inst.total_capacity + ' مقعد)';
                    sel.appendChild(opt);
                });
            })
            .catch(() => {
                loading.style.display = 'none';
                sel.innerHTML = '<option value="">-- خطأ في التحميل --</option>';
            });
    }

    function updateBatchSelection() {
        const checked = document.querySelectorAll('.batchChk:checked');
        const count   = checked.length;
        const total   = document.querySelectorAll('.batchChk').length;

        document.getElementById('batchSelectedCount').innerText = count;
        document.getElementById('batchSelectedBadge').style.display = count > 0 ? 'inline-flex' : 'none';
        document.getElementById('batchLimitWarning').style.display = count >= BATCH_MAX ? 'block' : 'none';
        document.getElementById('batchSelectAllChk').checked = count === total && total > 0;
        document.getElementById('batchSelectAllChk').indeterminate = count > 0 && count < total;

        // Disable unchecked boxes when limit reached
        document.querySelectorAll('.batchChk').forEach(chk => {
            if (!chk.checked && count >= BATCH_MAX) {
                chk.disabled = true;
                chk.closest('tr').style.opacity = '0.4';
            } else {
                chk.disabled = false;
                chk.closest('tr').style.opacity = '1';
            }
        });

        // Show step 3 and confirm button when at least 1 selected
        document.getElementById('batchStep3').style.display = count > 0 ? 'block' : 'none';
        document.getElementById('btnConfirmBatch').style.display = count > 0 ? 'inline-flex' : 'none';
        document.getElementById('btnConfirmCount').innerText = count;
    }

    function toggleAllBatch(masterChk) {
        const checkboxes = document.querySelectorAll('.batchChk');
        let cnt = 0;
        checkboxes.forEach(chk => {
            if (masterChk.checked && cnt < BATCH_MAX) {
                chk.checked = true;
                chk.disabled = false;
                chk.closest('tr').style.opacity = '1';
                cnt++;
            } else if (!masterChk.checked) {
                chk.checked = false;
                chk.disabled = false;
                chk.closest('tr').style.opacity = '1';
            }
        });
        updateBatchSelection();
    }

    function selectFirst30() {
        const checkboxes = document.querySelectorAll('.batchChk');
        let cnt = 0;
        checkboxes.forEach(chk => {
            chk.checked = cnt < BATCH_MAX;
            chk.disabled = false;
            chk.closest('tr').style.opacity = '1';
            if (cnt < BATCH_MAX) cnt++;
        });
        updateBatchSelection();
    }

    function clearAllSelections() {
        document.querySelectorAll('.batchChk').forEach(chk => {
            chk.checked = false;
            chk.disabled = false;
            chk.closest('tr').style.opacity = '1';
        });
        document.getElementById('batchSelectAllChk').checked = false;
        updateBatchSelection();
    }

    function filterBatchBranchesByInst(instId) {
        const branchSelect = document.getElementById('batchBranchId');
        if (!branchSelect) return;
        const options = branchSelect.querySelectorAll('option');

        options.forEach(opt => {
            if (!opt.value) {
                opt.style.display = 'block';
                return;
            }
            const optInst = opt.getAttribute('data-inst');
            if (!instId || optInst === instId) {
                opt.style.display = 'block';
            } else {
                opt.style.display = 'none';
            }
        });
        branchSelect.value = '';
    }

    function submitBatchAssign() {
        const checked = document.querySelectorAll('.batchChk:checked');
        if (checked.length === 0) {
            alert('الرجاء تحديد مترشح واحد على الأقل!');
            return;
        }
        const institutionId = document.getElementById('batchInstitutionId').value;
        const branchId      = document.getElementById('batchBranchId')?.value || '';
        const joiningAt     = document.getElementById('batchJoiningAt').value;
        const status        = document.getElementById('batchStatus').value;
        const notes         = document.getElementById('batchNotes').value;

        if (!institutionId) { alert('الرجاء اختيار المؤسسة التكوينية!'); return; }
        if (!joiningAt)     { alert('الرجاء تحديد تاريخ ووقت الالتحاق!'); return; }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('admin.applications.batch-assign') }}';

        // CSRF
        const csrf = document.createElement('input');
        csrf.type = 'hidden'; csrf.name = '_token';
        csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
        form.appendChild(csrf);

        // IDs
        checked.forEach(chk => {
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = 'application_ids[]'; inp.value = chk.dataset.id;
            form.appendChild(inp);
        });

        const fields = {institution_id: institutionId, branch_id: branchId, joining_at: joiningAt, status, notes};
        Object.entries(fields).forEach(([k, v]) => {
            if (v !== '') {
                const inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = k; inp.value = v;
                form.appendChild(inp);
            }
        });

        document.body.appendChild(form);
        form.submit();
    }

    // ═══════════════════════════════════════════════════
    // Individual Assign Modal
    // ═══════════════════════════════════════════════════
    function openAssignModal(id, trackingNumber, applicantName, wilayaId, currentInstId, currentStatus) {
        document.getElementById('assignForm').action = '/admin/applications/' + id + '/assign';
        document.getElementById('assignTrackingNumber').innerText = trackingNumber;
        document.getElementById('assignApplicantName').innerText = applicantName;
        if (currentStatus) document.getElementById('assignStatus').value = currentStatus;

        const select  = document.getElementById('assignInstitutionId');
        const loading = document.getElementById('assignInstLoading');
        const emptyMsg = document.getElementById('assignInstEmpty');

        select.innerHTML = '<option value="">-- جاري التحميل... --</option>';
        select.style.display = 'none';
        loading.style.display = 'block';
        emptyMsg.style.display = 'none';

        fetch('/admin/api/institutions-by-wilaya/' + wilayaId)
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                select.innerHTML = '<option value="">-- اختر المركز أو المعهد التكويني --</option>';
                if (data.length === 0) {
                    emptyMsg.style.display = 'block';
                } else {
                    data.forEach(inst => {
                        const opt = document.createElement('option');
                        opt.value = inst.id;
                        opt.textContent = inst.code + ' - ' + inst.name_ar + ' (' + inst.total_capacity + ' مقعد)';
                        if (currentInstId && inst.id == currentInstId) opt.selected = true;
                        select.appendChild(opt);
                    });
                }
                select.style.display = 'block';
            })
            .catch(() => {
                loading.style.display = 'none';
                select.innerHTML = '<option value="">-- خطأ في التحميل --</option>';
                select.style.display = 'block';
            });

        openSan3aModal('assignModal');
    }

    function openAppDetailsModal(tracking, nameAr, nameFr, nin, dob, gender, phone, email, wilaya, spec, inst, status, stage, createdAt, joiningAt) {
        document.getElementById('detTracking').innerText = tracking;
        document.getElementById('detNameAr').innerText = nameAr;
        document.getElementById('detNameFr').innerText = nameFr;
        document.getElementById('detNin').innerText = nin || 'غير مسجل';
        document.getElementById('detDob').innerText = dob || '-';
        document.getElementById('detGender').innerText = gender || '-';
        document.getElementById('detPhone').innerText = phone || '-';
        document.getElementById('detEmail').innerText = email || '-';
        document.getElementById('detWilaya').innerText = wilaya;
        document.getElementById('detSpec').innerText = spec;
        document.getElementById('detInst').innerText = inst;
        document.getElementById('detStatus').innerText = status;
        document.getElementById('detStage').innerText = stage;
        document.getElementById('detCreatedAt').innerText = createdAt;
        document.getElementById('detJoiningAt').innerText = joiningAt || 'غير محدد بعد';
        openSan3aModal('viewAppDetailsModal');
    }

    function openEditAppModal(id, trackingNumber, specId, wilayaId, status) {
        document.getElementById('editAppForm').action = '/admin/applications/' + id;
        document.getElementById('editTrackingNumber').innerText = trackingNumber;
        document.getElementById('editSpecialiteId').value = specId;
        document.getElementById('editWilayaId').value = wilayaId;
        document.getElementById('editAppStatus').value = status;
        openSan3aModal('editAppModal');
    }

    function openDeleteAppModal(id, trackingNumber) {
        document.getElementById('deleteAppForm').action = '/admin/applications/' + id;
        document.getElementById('deleteTrackingNumber').innerText = trackingNumber;
        openSan3aModal('deleteAppModal');
    }

    document.getElementById('btnExportExcel').addEventListener('click', () => {
        let table = document.getElementById('applicationsDataTable');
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
        downloadLink.download = 'SAN3A_Applications_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
