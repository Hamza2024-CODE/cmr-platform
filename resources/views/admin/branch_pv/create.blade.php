@extends('layouts.app')

@section('title', 'استخراج محضر فتح الفرع - SAN3A')

@section('styles')
<style>
    .pv-preview-card { background: #ffffff; border-radius: 20px; padding: 24px; border: 1px solid #e2e8f0; margin-bottom: 20px; }
    .pv-stat-badge { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 10px 18px; border-radius: 14px; font-weight: 800; font-size: 14px; }
</style>
@endsection

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:14px 20px;border-radius:16px;margin-bottom:20px;font-weight:800;">
                <ul style="margin:0;padding-right:20px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); border-radius: 24px; padding: 24px 28px; margin-bottom: 24px; color: #fff;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h1 style="font-size: 22px; font-weight: 900; color: #fff; margin-bottom: 4px;">استخراج وتعبئة محضر فتح الفرع الرسمي</h1>
                    <p style="font-size: 13px; color: rgba(255,255,255,0.8);">المعهد الوطني المتخصص: {{ $branch->institution?->name_ar }} | التخصص: {{ $branch->specialite?->name_ar }} ({{ $branch->specialite?->code }}) | الفوج: {{ $branch->name }}</p>
                </div>
                <a href="{{ route('admin.branches.index') }}" class="btn-apple btn-apple-secondary" style="background: rgba(255,255,255,0.15); color: #fff; border-color: rgba(255,255,255,0.3);">
                    <i class="fa-solid fa-arrow-right"></i> رجوع للأفواج
                </a>
            </div>
        </div>

        <!-- Automatic DB Stats Summary (Server-Calculated, Read-Only) -->
        <div class="pv-preview-card" style="display: flex; gap: 20px; flex-wrap: wrap; align-items: center; justify-content: space-between; background: #f8fafc;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: #1d4ed8; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 800;">إحصائيات المتربصين (محسوبة أوتوماتيكياً من قاعدة البيانات)</div>
                    <div style="font-size: 14px; font-weight: 900; color: #0f172a; margin-top: 2px;">لا يمكن تعديل هذه الأرقام يدويًا لسلامة المستند الرسمي</div>
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <div class="pv-stat-badge">
                    <i class="fa-solid fa-users"></i> إجمالي المتكونين بالفرع: <span style="font-size: 18px; color: #0f172a;">{{ $stats['total'] }}</span>
                </div>
                <div class="pv-stat-badge" style="background: #fdf2f8; border-color: #fbcfe8; color: #db2777;">
                    <i class="fa-solid fa-person-dress"></i> منهم إناث: <span style="font-size: 18px; color: #db2777;">{{ $stats['female'] }}</span>
                </div>
            </div>
        </div>

        <!-- Form for User-Editable Metadata -->
        <form method="POST" action="{{ route('admin.branch-pv.store') }}">
            @csrf
            <input type="hidden" name="branch_id" value="{{ $branch->id }}">

            <div class="pv-preview-card">
                <h3 style="font-size: 16px; font-weight: 900; color: #0f172a; margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-pen-to-square" style="color: #1d4ed8;"></i> البيانات الإدارية القابلة للإدخال والتعديل
                </h3>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">رقم المحضر الرسمي *</label>
                        <input type="text" name="pv_number" class="form-control-mac" value="{{ old('pv_number', '1') }}" required>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">تاريخ المحضر *</label>
                        <input type="date" name="pv_date" class="form-control-mac" value="{{ old('pv_date', date('Y-m-d')) }}" required>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">مستوى التأهيل *</label>
                        <input type="text" name="qualification_level" class="form-control-mac" value="{{ old('qualification_level', 'الخامس') }}" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">بداية التكوين *</label>
                        <input type="date" name="training_start_date" class="form-control-mac" value="{{ old('training_start_date', date('Y-02-15')) }}" required>
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">نهاية التكوين *</label>
                        <input type="date" name="training_end_date" class="form-control-mac" value="{{ old('training_end_date', date('Y-m-d', strtotime('+2 years'))) }}" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">نمط تنظيم التكوين</label>
                        <input type="text" name="training_organization_mode" class="form-control-mac" value="{{ old('training_organization_mode', 'حضوري / عن طريق التمهين') }}">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">نمط التسيير</label>
                        <input type="text" name="management_mode" class="form-control-mac" value="{{ old('management_mode', 'عادي') }}">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">المسؤول عن الفرع</label>
                        <input type="text" name="branch_manager" class="form-control-mac" value="{{ old('branch_manager') }}" placeholder="اسم المسؤول">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">عدد الأجانب بالفرع</label>
                        <input type="number" name="foreign_trainees_count" class="form-control-mac" value="{{ old('foreign_trainees_count', 0) }}" min="0">
                    </div>

                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">ذوو الاحتياجات الخاصة بالفرع</label>
                        <input type="number" name="special_needs_count" class="form-control-mac" value="{{ old('special_needs_count', 0) }}" min="0">
                    </div>
                </div>
            </div>

            <!-- Preview of Trainees List Table -->
            <div class="pv-preview-card" style="padding: 0; overflow: hidden;">
                <div style="padding: 16px 24px; border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                    <h3 style="font-size: 15px; font-weight: 900; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-list-check" style="color: #1d4ed8;"></i> معاينة قائمة المتربصين بالفرع (الجدول الرسمي في المحضر)
                    </h3>
                </div>

                <div style="overflow-x: auto;">
                    <table class="table-mac" style="width: 100%; border-collapse: collapse; font-size: 12px; text-align: right;">
                        <thead>
                            <tr style="background: #0f172a; color: #fff;">
                                <th style="padding: 10px;">الرقم</th>
                                <th style="padding: 10px;">رقم التسجيل</th>
                                <th style="padding: 10px;">NIN (Last 4)</th>
                                <th style="padding: 10px;">اللقب</th>
                                <th style="padding: 10px;">الاسم</th>
                                <th style="padding: 10px;">تاريخ الميلاد</th>
                                <th style="padding: 10px;">مكان الميلاد</th>
                                <th style="padding: 10px;">المستوى الدراسي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($trainees as $idx => $t)
                                @php $app = $t->application?->applicant; @endphp
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 10px; font-weight: 800;">{{ $idx + 1 }}</td>
                                    <td style="padding: 10px; font-family: monospace; color: #1d4ed8;">{{ $t->application?->tracking_number ?? '-' }}</td>
                                    <td style="padding: 10px; font-family: monospace;">•••• {{ $app?->nin_last4 ?? '----' }}</td>
                                    <td style="padding: 10px; font-weight: 700;">{{ $app?->nom_ar }}</td>
                                    <td style="padding: 10px; font-weight: 700;">{{ $app?->prenom_ar }}</td>
                                    <td style="padding: 10px;">{{ $app?->date_of_birth?->format('Y/m/d') ?? '-' }}</td>
                                    <td style="padding: 10px;">{{ $t->application?->wilaya?->name_ar ?? '-' }}</td>
                                    <td style="padding: 10px;">الثالثة ثانوي</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 24px; color: #94a3b8;">لا يوجد متربصون موجهون لهذا الفوج بعد.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 30px;">
                <a href="{{ route('admin.branches.index') }}" class="btn-apple btn-apple-secondary">إلغاء</a>
                <button type="submit" class="btn-apple btn-apple-primary" style="padding: 14px 32px; font-size: 16px; background: #1d4ed8;">
                    <i class="fa-solid fa-file-circle-check"></i> حفظ واصدار محضر فتح الفرع
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
