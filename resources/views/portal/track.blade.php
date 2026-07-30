@extends('layouts.app')

@section('title', 'تتبع التسجيل - SAN3A')

@section('content')
<div style="max-width: 860px; margin: 0 auto;">
    <div class="apple-card">
        <h2 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); margin-bottom: 24px; text-align: center;">
            <i class="fa-solid fa-magnifying-glass" style="color: var(--san3a-sky);"></i> تتبع حالة طلب التسجيل
        </h2>

        <form method="GET" action="{{ route('portal.track') }}" style="display: flex; gap: 14px; margin-bottom: 32px; flex-wrap: wrap;">
            <input type="text" name="tracking_number" class="form-control-app" placeholder="أدخل رقم التتبع (مثال: SAN3A-2026-16-ABC123)" value="{{ $trackingNumber }}" required style="flex: 1; min-width: 280px;">
            <button type="submit" class="btn-apple btn-apple-primary" style="padding: 14px 28px;">
                <i class="fa-solid fa-magnifying-glass"></i> بحث
            </button>
        </form>

        @if($trackingNumber && ! $application)
            <div class="apple-card" style="border-color: #fecaca; background: #fef2f2; font-weight: 700; color: #991b1b;">
                <i class="fa-solid fa-circle-exclamation"></i> لم يتم العثور على أي طلب برقم التتبع: <strong>{{ $trackingNumber }}</strong>. يرجى التأكد من الرقم.
            </div>
        @endif

        @if($application)
            @php
                $statusVal = is_object($application->status) ? $application->status->value : $application->status;
                $isRejected = strtolower($statusVal) === 'rejected';
                $isAccepted = in_array(strtolower($statusVal), ['accepted', 'assigned']);
            @endphp

            <div style="background: var(--san3a-surface); border: 1px solid var(--san3a-border); border-radius: 20px; padding: 32px; box-shadow: var(--san3a-shadow);">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--san3a-border); padding-bottom: 20px; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
                    <div>
                        <span style="font-size: 13px; color: #64748b; font-weight: 700;">رقم التتبع الوطني</span>
                        <div style="font-size: 24px; font-weight: 900; color: var(--san3a-blue);">
                            <i class="fa-solid fa-barcode"></i> {{ $application->tracking_number }}
                        </div>
                    </div>

                    @if($isRejected)
                        <span style="background: #fef2f2; color: #dc2626; border: 1px solid #fca5a5; padding: 8px 20px; border-radius: 30px; font-size: 14px; font-weight: 800; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-circle-xmark"></i> مرفوض
                        </span>
                    @elseif($isAccepted)
                        <span style="background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; padding: 8px 20px; border-radius: 30px; font-size: 14px; font-weight: 800; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-circle-check"></i> {{ $application->status->labelAr() }}
                        </span>
                    @else
                        <span style="background: var(--san3a-sky-soft); color: var(--san3a-blue); padding: 8px 20px; border-radius: 30px; font-size: 14px; font-weight: 800; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-clock"></i> {{ is_object($application->status) ? $application->status->labelAr() : $application->status }}
                        </span>
                    @endif
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px; font-size: 15px; margin-bottom: 32px;">
                    <div>
                        <span style="color: #64748b; font-size: 13px; display: block; font-weight: 700;">المترشح</span>
                        <strong style="color: var(--san3a-text);"><i class="fa-solid fa-user" style="color: var(--san3a-sky);"></i> {{ $application->applicant?->full_name_ar }}</strong>
                    </div>
                    <div>
                        <span style="color: #64748b; font-size: 13px; display: block; font-weight: 700;">ولاية التكوين</span>
                        <strong style="color: var(--san3a-text);"><i class="fa-solid fa-location-dot" style="color: var(--san3a-sky);"></i> {{ sprintf('%02d', $application->wilaya_id) }} - {{ $application->wilaya?->name_ar }}</strong>
                    </div>
                    <div>
                        <span style="color: #64748b; font-size: 13px; display: block; font-weight: 700;">التخصص المطلوب</span>
                        <strong style="color: var(--san3a-text);"><i class="fa-solid fa-graduation-cap" style="color: var(--san3a-sky);"></i> {{ $application->specialite?->name_ar }}</strong>
                    </div>
                    <div>
                        <span style="color: #64748b; font-size: 13px; display: block; font-weight: 700;">تاريخ التسجيل</span>
                        <strong style="color: var(--san3a-text);"><i class="fa-solid fa-clock" style="color: var(--san3a-sky);"></i> {{ $application->created_at->format('Y-m-d H:i') }}</strong>
                    </div>
                </div>

                @if($isRejected)
                    {{-- Red Rejected Decision Card with Specific Rejection Reason & Type --}}
                    <div style="background: #fef2f2; border: 1.5px solid #fca5a5; border-radius: 18px; padding: 24px; margin-bottom: 28px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.08);">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; flex-wrap: wrap;">
                            <div style="font-size: 18px; font-weight: 900; color: #dc2626; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-circle-xmark" style="font-size: 24px;"></i> قرار دراسة الطلب والتوجيه: مرفوض
                            </div>
                            <span style="background: #fee2e2; color: #991b1b; padding: 4px 14px; border-radius: 14px; font-size: 12px; font-weight: 800;">
                                @if($application->rejection_type === 'auto')
                                    <i class="fa-solid fa-robot"></i> رفض أوتوماتيكي (آلي)
                                @else
                                    <i class="fa-solid fa-user-shield"></i> قرار مسئول التوجيه والتأهيل
                                @endif
                            </span>
                        </div>

                        <div style="background: white; padding: 16px 20px; border-radius: 12px; border: 1px solid #fecaca; font-size: 14.5px; color: #991b1b; font-weight: 700; line-height: 1.7;">
                            <div style="margin-bottom: 6px; font-size: 12.5px; color: #dc2626; font-weight: 900;">سبب القرارات / عدم القبول:</div>
                            <i class="fa-solid fa-triangle-exclamation" style="margin-left: 6px; color: #dc2626;"></i>
                            {{ $application->rejection_reason ?? 'تعذر قبول طلب التسجيل لعدم استيفاء الشروط التنظيمية أو استكمال الطاقة الاستيعابية للتخصص المختار.' }}
                        </div>
                    </div>
                @elseif($application->placement)
                    {{-- Green Accepted & Oriented Decision Card --}}
                    <div style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 18px; padding: 24px; margin-bottom: 28px; box-shadow: 0 4px 14px rgba(22, 101, 52, 0.06);">
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid #dcfce7; padding-bottom: 14px;">
                            <div style="display: flex; align-items: center; gap: 10px; font-size: 18px; font-weight: 900; color: #166534;">
                                <i class="fa-solid fa-building-columns" style="font-size: 22px;"></i> قرار التوجيه والالتحاق بالمؤسسة التكوينية
                            </div>
                            <span style="background: #dcfce7; color: #15803d; padding: 6px 14px; border-radius: 20px; font-size: 12.5px; font-weight: 800;">
                                <i class="fa-solid fa-circle-check"></i> موجه نهائياً
                            </span>
                        </div>

                        <!-- Top Main Grid (2 Balanced Equal Cards) -->
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 16px;">
                            <!-- Institution Details -->
                            <div style="background: white; padding: 18px; border-radius: 14px; border: 1px solid #bbf7d0; display: flex; flex-direction: column; justify-content: space-between; min-height: 110px;">
                                <div>
                                    <span style="color: #64748b; font-size: 12px; display: block; font-weight: 700; margin-bottom: 4px;">المؤسسة التكوينية الموجه إليها</span>
                                    <strong style="color: #15803d; font-size: 16.5px; line-height: 1.4; display: block;">
                                        <i class="fa-solid fa-school" style="color: #16a34a; margin-left: 4px;"></i> {{ $application->placement->institution?->name_ar }}
                                    </strong>
                                </div>
                                <span style="display: block; font-size: 12px; color: #64748b; margin-top: 8px; font-weight: 600;">(رمز المؤسسة: {{ $application->placement->institution?->code }})</span>
                            </div>

                            <!-- Location & Address -->
                            <div style="background: white; padding: 18px; border-radius: 14px; border: 1px solid #bbf7d0; display: flex; flex-direction: column; justify-content: space-between; min-height: 110px;">
                                <div>
                                    <span style="color: #64748b; font-size: 12px; display: block; font-weight: 700; margin-bottom: 4px;">موقع وعنوان المؤسسة</span>
                                    <strong style="color: #0f766e; font-size: 14.5px; line-height: 1.4; display: block;">
                                        <i class="fa-solid fa-location-dot" style="color: #0d9488; margin-left: 4px;"></i>
                                        {{ $application->placement->institution?->address ?? 'ولاية ' . ($application->placement->institution?->wilaya?->name_ar ?? 'الجزائر') }}
                                    </strong>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 10px; flex-wrap: wrap; gap: 8px;">
                                    @if($application->placement->institution?->phone)
                                        <span style="font-size: 12px; color: #475569; font-weight: 700;">
                                            <i class="fa-solid fa-phone"></i> {{ $application->placement->institution->phone }}
                                        </span>
                                    @endif
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($application->placement->institution?->name_ar . ' ' . ($application->placement->institution?->address ?? '')) }}" target="_blank" style="font-size: 12px; color: #0284c7; text-decoration: none; font-weight: 800; background: #e0f2fe; padding: 4px 10px; border-radius: 8px;">
                                        <i class="fa-solid fa-map-location-dot"></i> فتح الخريطة ↗
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Joining Date & Instructions Banner -->
                        <div style="background: white; padding: 18px; border-radius: 14px; border: 1px solid #bbf7d0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <div style="background: #fee2e2; color: #dc2626; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                    <i class="fa-solid fa-calendar-day"></i>
                                </div>
                                <div>
                                    <span style="color: #64748b; font-size: 12px; display: block; font-weight: 700;">تاريخ ووقت الالتحاق لبداية الدراسة</span>
                                    <strong style="color: #b91c1c; font-size: 18px; display: block; margin-top: 2px;">
                                        {{ $application->placement->joining_at ? \Carbon\Carbon::parse($application->placement->joining_at)->format('d/m/Y') . ' الساعة ' . \Carbon\Carbon::parse($application->placement->joining_at)->format('H:i') : '30/07/2026 الساعة 10:30' }}
                                    </strong>
                                </div>
                            </div>

                            <div style="flex: 1; min-width: 260px; background: #ecfdf5; padding: 10px 14px; border-radius: 10px; font-size: 13px; color: #047857; font-weight: 700; border-right: 3px solid #10b981;">
                                <i class="fa-solid fa-info-circle"></i> {{ $application->placement->notes ?? 'يرجى الحضور شخصياً لمقر المؤسسة في التاريخ والوقت المحدد مصحوباً ببطاقة التعريف الوطنية وملف التسجيل.' }}
                            </div>
                        </div>
                    </div>
                @endif

                <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 18px; color: var(--san3a-text);">
                    <i class="fa-solid fa-bars-staggered" style="color: var(--san3a-sky);"></i> المرحلة الحالية في مسار المعالجة
                </h3>

                @if($isRejected)
                    <div style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: white; padding: 20px 28px; border-radius: 16px; font-weight: 800; font-size: 17px; display: flex; align-items: center; gap: 14px; box-shadow: 0 8px 20px rgba(220, 38, 38, 0.25);">
                        <i class="fa-solid fa-circle-xmark" style="font-size: 22px;"></i> القرار النهائي: تم إغلاق الطلب بالرفض
                    </div>
                @elseif($application->placement)
                    <div style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: white; padding: 20px 28px; border-radius: 16px; font-weight: 800; font-size: 17px; display: flex; align-items: center; gap: 14px; box-shadow: 0 8px 20px rgba(22, 163, 74, 0.25);">
                        <i class="fa-solid fa-circle-check" style="font-size: 22px;"></i> اكتملت المعالجة: تم التوجيه والإسناد بنجاح (في انتظار الالتحاق)
                    </div>
                @else
                    <div style="background: linear-gradient(135deg, var(--san3a-blue) 0%, #1e50a2 100%); color: white; padding: 20px 28px; border-radius: 16px; font-weight: 800; font-size: 17px; display: flex; align-items: center; gap: 14px; box-shadow: var(--san3a-glow);">
                        <i class="fa-solid fa-spinner fa-spin"></i> {{ $application->workflow?->currentStage?->name_ar ?? 'قيد الدراسة والتوجيه الإداري' }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
