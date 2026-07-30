@extends('layouts.app')

@section('title', 'تفويض وحسابات المؤسسات - SAN3A')

@section('styles')
<style>
    .action-btn-group { display: flex; gap: 6px; align-items: center; }
    .btn-action-sm {
        padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; border: none; cursor: pointer;
        transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 5px; text-decoration: none;
    }
    .btn-action-edit { background: #e0f2fe; color: #0369a1; }
    .btn-action-edit:hover { background: #bae6fd; }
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
                    <i class="fa-solid fa-user-plus" style="color: var(--san3a-sky);"></i> تفويض وتسيير الحسابات الفرعية للمؤسسات المراكز
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">
                    {{ $wilaya ? 'مديرية التكوين والتعليم المهنيين لولاية ' . $wilaya->name_ar : 'الإدارة المركزية العامة' }}
                </p>
            </div>

            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <button onclick="window.print()" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-print"></i> طباعة قائمة الحسابات
                </button>
                <button id="btnExportExcelUsers" class="btn-apple btn-apple-secondary" style="background: #f0fdf4; border-color: #bbf7d0; color: #166534;">
                    <i class="fa-solid fa-file-excel"></i> تصدير Excel
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحكم
                </a>
            </div>
        </div>
    </div>

    <!-- 2-Column Grid: Form + List -->
    <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 28px;">

        <!-- Sub-Account Creation Form Card -->
        <div class="apple-card">
            <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">
                <i class="fa-solid fa-id-card-clip"></i> إضافة وتفويض حساب جديد لمؤسسة
            </h3>

            <form method="POST" action="{{ route('admin.users.delegate.store') }}">
                @csrf

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-weight: 800; font-size: 13.5px; margin-bottom: 6px;">اسم الموظف / المسؤول *</label>
                    <input type="text" name="name" class="topbar-search-input" style="width: 100%; padding: 12px;" placeholder="أدخل اسم المسؤول الكامل" required>
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-weight: 800; font-size: 13.5px; margin-bottom: 6px;">البريد الإلكتروني المهني *</label>
                    <input type="email" name="email" class="topbar-search-input" style="width: 100%; padding: 12px;" placeholder="inst.code@san3a.gov.dz" required>
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-weight: 800; font-size: 13.5px; margin-bottom: 6px;">كلمة المرور *</label>
                    <input type="password" name="password" class="topbar-search-input" style="width: 100%; padding: 12px;" placeholder="••••••••" required>
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display: block; font-weight: 800; font-size: 13.5px; margin-bottom: 6px;">الصلاحية / الرتبة *</label>
                    <select name="role_id" class="topbar-search-input" style="width: 100%; padding: 12px;" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name_ar }} ({{ $role->name }})</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 800; font-size: 13.5px; margin-bottom: 6px;">المؤسسة التكوينية التابعة *</label>
                    <select name="institution_id" class="topbar-search-input" style="width: 100%; padding: 12px;">
                        <option value="">-- بدون تحديد مؤسسة (مديرية ولائية) --</option>
                        @foreach($institutions as $inst)
                            <option value="{{ $inst->id }}">{{ $inst->code }} — {{ $inst->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-apple btn-apple-primary" style="width: 100%; padding: 14px; justify-content: center;">
                    <i class="fa-solid fa-user-check"></i> تأكيد إضافة وتفويض الحساب
                </button>
            </form>
        </div>

        <!-- Delegated Sub-Accounts List Table -->
        <div class="apple-card">
            <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">
                <i class="fa-solid fa-users-gear"></i> الحسابات المفوضة النشطة
            </h3>

            <table id="usersDataTable" style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
                <thead>
                    <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                        <th style="padding: 12px 14px;">المسؤول</th>
                        <th style="padding: 12px 14px;">البريد الإلكتروني</th>
                        <th style="padding: 12px 14px;">الرتبة</th>
                        <th style="padding: 12px 14px;">المؤسسة</th>
                        <th style="padding: 12px 14px; text-align: center;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subAccounts as $acc)
                        <tr style="border-bottom: 1px solid var(--san3a-border);">
                            <td style="padding: 12px 14px;"><strong>{{ $acc->name }}</strong></td>
                            <td style="padding: 12px 14px; color: #64748b;">{{ $acc->email }}</td>
                            <td style="padding: 12px 14px;">
                                <span style="background: #e0f2fe; color: #0369a1; padding: 3px 10px; border-radius: 12px; font-weight: 700; font-size: 11.5px;">
                                    {{ $acc->roles->pluck('name_ar')->implode(', ') ?: 'موظف' }}
                                </span>
                            </td>
                            <td style="padding: 12px 14px;">{{ $acc->institution?->name_ar ?? 'المديرية الولائية' }}</td>
                            <td style="padding: 12px 14px; text-align: center;">
                                <div class="action-btn-group" style="justify-content: center;">
                                    <button class="btn-action-sm btn-action-print" title="طباعة وثيقة التفويض" onclick="window.print()">
                                        <i class="fa-solid fa-print"></i> طباعة
                                    </button>
                                    <button class="btn-action-sm btn-action-edit" title="تعديل الحساب" onclick="openEditUserModal('{{ $acc->id }}', '{{ addslashes($acc->name) }}', '{{ addslashes($acc->email) }}', '{{ $acc->wilaya_id }}', '{{ $acc->institution_id }}')">
                                        <i class="fa-solid fa-pen"></i> تعديل
                                    </button>
                                    <button class="btn-action-sm btn-action-delete" title="إلغاء التفويض والحذف" onclick="openDeleteUserModal('{{ $acc->id }}', '{{ addslashes($acc->name) }}')">
                                        <i class="fa-solid fa-trash"></i> حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">لا توجد حسابات مفوضة حالياً.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top: 16px;">
                {{ $subAccounts->links() }}
            </div>
        </div>
    </div>
<!-- Modal 2: Edit User Account -->
<div class="san3a-modal-backdrop" id="editUserModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title"><i class="fa-solid fa-user-pen" style="color: var(--san3a-sky);"></i> تعديل بيانات الحساب المفوض</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('editUserModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="editUserForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="san3a-modal-body">
                <div class="form-group-mac">
                    <label class="form-label-mac">الاسم الكامل *</label>
                    <input type="text" name="name" id="editUserName" class="form-control-mac" required>
                </div>
                <div class="form-group-mac">
                    <label class="form-label-mac">البريد الإلكتروني *</label>
                    <input type="email" name="email" id="editUserEmail" class="form-control-mac" required>
                </div>
                <div class="form-group-mac">
                    <label class="form-label-mac">الكلمة السرية الجديدة (اختياري)</label>
                    <input type="password" name="password" class="form-control-mac" placeholder="اتركه فارغاً للحفاظ على كلمة السر الحالية">
                </div>
                <div class="form-group-mac">
                    <label class="form-label-mac">الولاية المنسوبة *</label>
                    <select name="wilaya_id" id="editUserWilayaId" class="form-control-mac" required>
                        @foreach($wilayas as $w)
                            <option value="{{ $w->id }}">{{ sprintf('%02d', $w->id) }} - {{ $w->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('editUserModal')">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-floppy-disk"></i> حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Delete User Account -->
<div class="san3a-modal-backdrop" id="deleteUserModal">
    <div class="san3a-modal-card">
        <div class="san3a-modal-header">
            <h3 class="san3a-modal-title" style="color: #991b1b;"><i class="fa-solid fa-user-xmark"></i> تأكيد إلغاء وحذف الحساب</h3>
            <button class="san3a-modal-close" onclick="closeSan3aModal('deleteUserModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="deleteUserForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="san3a-modal-body">
                <p style="font-size: 15px; color: var(--san3a-text);">
                    هل أنت تأكد من إلغاء تفويض وحذف حساب المستخدم <strong id="deleteUserName" style="color: #991b1b;"></strong> نهائياً؟
                </p>
                <p style="font-size: 13px; color: #64748b; margin-top: 8px;">سيتم سحب كافة صلاحيات التسيير المرتبطة بهذا الحساب.</p>
            </div>
            <div class="san3a-modal-footer">
                <button type="button" class="btn-apple btn-apple-secondary" onclick="closeSan3aModal('deleteUserModal')">إلغاء</button>
                <button type="submit" class="btn-apple" style="background: #ef4444; color: white;"><i class="fa-solid fa-trash"></i> تأكيد الحذف</button>
            </div>
        </form>
    </div>
</div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    function openEditUserModal(id, name, email, wilayaId, instId) {
        document.getElementById('editUserForm').action = '/admin/users/' + id;
        document.getElementById('editUserName').value = name;
        document.getElementById('editUserEmail').value = email;
        document.getElementById('editUserWilayaId').value = wilayaId;
        openSan3aModal('editUserModal');
    }

    function openDeleteUserModal(id, name) {
        document.getElementById('deleteUserForm').action = '/admin/users/' + id;
        document.getElementById('deleteUserName').innerText = name;
        openSan3aModal('deleteUserModal');
    }

    document.getElementById('btnExportExcelUsers').addEventListener('click', () => {
        let table = document.getElementById('usersDataTable');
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
        downloadLink.download = 'SAN3A_Users_Export_' + new Date().toISOString().slice(0,10) + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.click();
    });
</script>
@endsection
