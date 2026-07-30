@extends('layouts.app')

@section('title', 'الأمن والتدقيق - SAN3A')

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')
    <div class="apple-card" style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-shield-halved" style="color: var(--san3a-sky);"></i> سجل الأمن والتدقيق الوطني
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">تتبع الأنشطة الإدارية والأحداث الأمنية الحساسة</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                <i class="fa-solid fa-arrow-right"></i> العودة للوحة التحكم
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.6fr 1fr; gap: 28px;">
        <div class="apple-card">
            <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">سجل التعديلات والأنشطة الإدارية</h3>

            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
                <thead>
                    <tr style="background: var(--san3a-sky-soft); color: var(--san3a-blue); text-align: right;">
                        <th style="padding: 12px;">الإجراء</th>
                        <th style="padding: 12px;">الكائن</th>
                        <th style="padding: 12px;">المستخدم المعني</th>
                        <th style="padding: 12px;">التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $audit)
                        <tr style="border-bottom: 1px solid var(--san3a-border);">
                            <td style="padding: 12px;"><strong>{{ $audit->action }}</strong></td>
                            <td style="padding: 12px; color: #64748b;">{{ $audit->entity_type }} #{{ $audit->entity_id }}</td>
                            <td style="padding: 12px;">{{ $audit->user?->name ?? 'النظام' }}</td>
                            <td style="padding: 12px;">{{ $audit->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align: center; color: #64748b; padding: 24px;">لا توجد أنشطة مسجلة.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="apple-card">
            <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">الأحداث الأمنية والتنبيهات</h3>

            @forelse($securityEvents as $sec)
                <div style="border-bottom: 1px dashed var(--san3a-border); padding: 12px 0;">
                    <div style="font-weight: 800; color: var(--san3a-text);">{{ $sec->event_type }}</div>
                    <div style="font-size: 12px; color: #64748b;">IP: {{ $sec->ip_address }}</div>
                    <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">{{ $sec->created_at->format('Y-m-d H:i') }}</div>
                </div>
            @empty
                <p style="color: #64748b; text-align: center; padding: 24px;">لا توجد تنبيهات أمنية مسجلة.</p>
            @endforelse
        </div>
    </div>
    </section>
</div>
@endsection
