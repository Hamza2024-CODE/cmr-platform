@extends('layouts.app')

@section('title', 'محضر فتح الفرع رقم (' . $pv->pv_number . ') - SAN3A')

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')

        @if(session('success'))
            <div style="background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;padding:14px 20px;border-radius:16px;margin-bottom:20px;font-weight:800;display:flex;align-items:center;gap:10px;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <!-- Hero Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); border-radius: 24px; padding: 28px 32px; margin-bottom: 24px; color: #fff; box-shadow: 0 20px 50px -10px rgba(15,23,42,0.35);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(56,189,248,0.2); border: 1px solid rgba(56,189,248,0.4); color: #38bdf8; padding: 4px 14px; border-radius: 12px; font-size: 12px; font-weight: 800; margin-bottom: 8px;">
                        <i class="fa-solid fa-file-check"></i> محضر موثّق ومسجل في النظام
                    </div>
                    <h1 style="font-size: 24px; font-weight: 900; color: #fff; margin-bottom: 4px;">محضر فتح الفرع - الرقم: {{ $pv->pv_number }}</h1>
                    <p style="font-size: 13px; color: rgba(255,255,255,0.8);">تاريخ المحضر: {{ $pv->pv_date?->format('Y/m/d') }} | المؤسسة: {{ $pv->snapshot_data['institution']['name_ar'] ?? '' }}</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.branches.index') }}" class="btn-apple btn-apple-secondary" style="background: rgba(255,255,255,0.15); color: #fff; border-color: rgba(255,255,255,0.3);">
                        <i class="fa-solid fa-arrow-right"></i> الرجوع للأفواج
                    </a>
                    <a href="{{ route('admin.branch-pv.print', $pv->public_id) }}" target="_blank" class="btn-apple btn-apple-primary" style="background: #38bdf8; color: #0f172a; border-color: #38bdf8; padding: 12px 24px; font-size: 15px;">
                        <i class="fa-solid fa-print"></i> طباعة المستند الرسمي A4
                    </a>
                </div>
            </div>
        </div>

        <!-- PV Details Grid -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px;">
            <div style="background: #fff; border-radius: 20px; padding: 24px; border: 1px solid #e2e8f0;">
                <h3 style="font-size: 16px; font-weight: 900; color: #0f172a; margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-circle-info" style="color: #1d4ed8;"></i> تفاصيل محضر فتح الفرع
                </h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 13.5px;">
                    <div style="background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <div style="font-size: 11px; color: #64748b; font-weight: 800;">الاختصاص</div>
                        <div style="font-size: 15px; font-weight: 900; color: #0f172a; margin-top: 2px;">{{ $pv->snapshot_data['specialite']['name_ar'] ?? '' }}</div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <div style="font-size: 11px; color: #64748b; font-weight: 800;">رمز الاختصاص</div>
                        <div style="font-size: 15px; font-weight: 900; color: #1d4ed8; font-family: monospace; margin-top: 2px;">{{ $pv->snapshot_data['specialite']['code'] ?? '' }}</div>
                    </div>

                    <div style="background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <div style="font-size: 11px; color: #64748b; font-weight: 800;">الفوج / الفرع</div>
                        <div style="font-size: 15px; font-weight: 900; color: #0f172a; margin-top: 2px;">{{ $pv->snapshot_data['branch']['name'] ?? '' }}</div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <div style="font-size: 11px; color: #64748b; font-weight: 800;">مستوى التأهيل</div>
                        <div style="font-size: 15px; font-weight: 900; color: #0f172a; margin-top: 2px;">{{ $pv->qualification_level }}</div>
                    </div>

                    <div style="background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <div style="font-size: 11px; color: #64748b; font-weight: 800;">تاريخ بداية التكوين</div>
                        <div style="font-size: 15px; font-weight: 900; color: #0f172a; margin-top: 2px;">{{ $pv->training_start_date?->format('Y/m/d') }}</div>
                    </div>
                    <div style="background: #f8fafc; padding: 12px 16px; border-radius: 12px; border: 1px solid #f1f5f9;">
                        <div style="font-size: 11px; color: #64748b; font-weight: 800;">تاريخ نهاية التكوين</div>
                        <div style="font-size: 15px; font-weight: 900; color: #0f172a; margin-top: 2px;">{{ $pv->training_end_date?->format('Y/m/d') }}</div>
                    </div>
                </div>
            </div>

            <div style="background: #fff; border-radius: 20px; padding: 24px; border: 1px solid #e2e8f0;">
                <h3 style="font-size: 16px; font-weight: 900; color: #0f172a; margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-chart-simple" style="color: #1d4ed8;"></i> إحصائيات لقطة المحضر
                </h3>

                <div style="margin-bottom: 14px; background: #eff6ff; padding: 14px 18px; border-radius: 14px; border: 1px solid #bfdbfe;">
                    <div style="font-size: 11px; color: #1d4ed8; font-weight: 800;">إجمالي عدد المتكونين</div>
                    <div style="font-size: 26px; font-weight: 900; color: #0f172a;">{{ $pv->total_trainees }} <span style="font-size: 13px; color: #64748b;">متكون</span></div>
                </div>

                <div style="margin-bottom: 14px; background: #fdf2f8; padding: 14px 18px; border-radius: 14px; border: 1px solid #fbcfe8;">
                    <div style="font-size: 11px; color: #db2777; font-weight: 800;">منهم إناث</div>
                    <div style="font-size: 26px; font-weight: 900; color: #db2777;">{{ $pv->female_trainees }} <span style="font-size: 13px; color: #64748b;">إناث</span></div>
                </div>

                <div style="font-size: 12px; color: #64748b; line-height: 1.5; padding: 10px; background: #f8fafc; border-radius: 10px;">
                    <i class="fa-solid fa-lock" style="color: #1d4ed8;"></i> تم حفظ وحماية هذه الإحصائيات في لقطة تاريخية غير قابلة للتغيير.
                </div>
            </div>
        </div>

        <!-- Trainees List Table Snapshot -->
        <div style="background: #fff; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden;">
            <div style="padding: 16px 24px; border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                <h3 style="font-size: 15px; font-weight: 900; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-users-rectangle" style="color: #1d4ed8;"></i> قائمة المتربصين المسجلين في محضر فتح الفرع
                </h3>
            </div>

            <div style="overflow-x: auto;">
                <table class="table-mac" style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: right;">
                    <thead>
                        <tr style="background: #0f172a; color: #fff;">
                            <th style="padding: 12px 14px;">الرقم</th>
                            <th style="padding: 12px 14px;">رقم التسجيل</th>
                            <th style="padding: 12px 14px;">NIN (Last 4)</th>
                            <th style="padding: 12px 14px;">اللقب</th>
                            <th style="padding: 12px 14px;">الاسم</th>
                            <th style="padding: 12px 14px;">تاريخ الميلاد</th>
                            <th style="padding: 12px 14px;">مكان الميلاد</th>
                            <th style="padding: 12px 14px;">المستوى الدراسي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pv->snapshot_data['trainees'] ?? [] as $t)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 14px; font-weight: 800;">{{ $t['index'] }}</td>
                                <td style="padding: 12px 14px; font-family: monospace; color: #1d4ed8;">{{ $t['registration_number'] }}</td>
                                <td style="padding: 12px 14px; font-family: monospace;">•••• {{ $t['nin_last4'] }}</td>
                                <td style="padding: 12px 14px; font-weight: 700;">{{ $t['last_name'] }}</td>
                                <td style="padding: 12px 14px; font-weight: 700;">{{ $t['first_name'] }}</td>
                                <td style="padding: 12px 14px;">{{ $t['birth_date'] }}</td>
                                <td style="padding: 12px 14px;">{{ $t['birth_place'] }}</td>
                                <td style="padding: 12px 14px;">{{ $t['education_level'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 24px; color: #94a3b8;">لا توجد بيانات متربصين مسجلة في المحضر.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
