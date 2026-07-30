@extends('layouts.app')

@section('title', 'التثبت والتحقق الرقمي من صحة شهادة التأهيل — SAN3A')

@section('content')
<div style="max-width: 860px; margin: 40px auto; padding: 0 16px;">

    {{-- ══ Header Card ══ --}}
    <div style="text-align: center; margin-bottom: 30px;">
        <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 20px; background: var(--san3a-gradient-hero); color: var(--san3a-sky); font-size: 28px; box-shadow: 0 10px 25px rgba(10, 61, 145, 0.3); margin-bottom: 14px;">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h1 style="font-size: 24px; font-weight: 900; color: var(--san3a-text);">
            البوابة الوطنية للتحقق والتثبت الرقمي من الشهادات
        </h1>
        <p style="font-size: 14px; color: #64748b; margin-top: 6px;">
            الجمهورية الجزائرية الديمقراطية الشعبية — وزارة التكوين والتعليم المهنيين
        </p>
    </div>

    @if($isValid && $application)
        @php
            $applicant   = $application->applicant;
            $placement   = $application->placement;
            $institution = $placement?->institution;
            $specialite  = $application->specialite;
            $wilaya      = $application->wilaya;
            $score       = $placement?->practical_score;
            $hash        = '1100' . str_pad($application->id, 6, '0', STR_PAD_LEFT) . date('dmY');
        @endphp

        {{-- ══ Valid Certificate Banner ══ --}}
        <div class="apple-card" style="border: 2px solid #16a34a; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); padding: 24px; margin-bottom: 24px; text-align: center;">
            <div style="display: inline-flex; align-items: center; gap: 10px; background: #16a34a; color: white; padding: 8px 20px; border-radius: 30px; font-weight: 900; font-size: 16px; margin-bottom: 12px; box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3);">
                <i class="fa-solid fa-circle-check"></i> شهادة أصيلة ومعتمدة رسمياً
            </div>
            <h2 style="font-size: 20px; font-weight: 900; color: #166534; margin-bottom: 6px;">
                شهادة التأهيل المهني الأولي
            </h2>
            <p style="font-size: 13.5px; color: #15803d; max-width: 600px; margin: 0 auto 12px;">
                تم التثبت الرقمي بنجاح. هذه الشهادة صادرة رسمياً ومسجلة في السجل الوطني لوزارة التكوين والتعليم المهنيين.
            </p>
            <div style="font-family: monospace; font-size: 12px; background: rgba(255, 255, 255, 0.7); color: #166534; padding: 6px 14px; border-radius: 10px; display: inline-block; font-weight: 700; border: 1px solid #bbf7d0;">
                <i class="fa-solid fa-key"></i> الرمز الرقمي المشفر للشهادة: {{ $hash }}
            </div>
        </div>

        {{-- ══ Certified Details Card ══ --}}
        <div class="apple-card" style="padding: 28px; margin-bottom: 24px;">
            <div style="font-size: 15px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--san3a-border); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-address-card"></i> البيانات الرسمية للمتخرج
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">الاسم واللقب (بالعربية)</div>
                    <div style="font-size: 16px; font-weight: 900; color: var(--san3a-text); margin-top: 2px;">
                        {{ $applicant?->full_name_ar ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">Nom et Prénom (الفرنسية)</div>
                    <div style="font-size: 15px; font-weight: 800; color: var(--san3a-text); margin-top: 2px; text-transform: uppercase;">
                        {{ $applicant?->full_name_fr ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">رقم التسجيل الوطني</div>
                    <div style="font-size: 14px; font-weight: 800; font-family: monospace; color: var(--san3a-blue); margin-top: 2px;">
                        {{ $application->tracking_number }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">الرقم التعريفي (NIN)</div>
                    <div style="font-size: 14px; font-weight: 800; font-family: monospace; color: var(--san3a-text); margin-top: 2px;">
                        {{ $applicant?->nin ?? 'مسجل' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">تاريخ ومكان الميلاد</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text); margin-top: 2px;">
                        {{ $applicant?->date_of_birth?->format('d/m/Y') ?? '-' }} بـ {{ $applicant?->place_of_birth_ar ?? $wilaya?->name_ar }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">التخصص التكويني</div>
                    <div style="font-size: 14px; font-weight: 900; color: #1d4ed8; background: #dbeafe; padding: 4px 10px; border-radius: 8px; display: inline-block; margin-top: 2px;">
                        {{ $specialite?->name_ar ?? '-' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">المؤسسة التكوينية</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text); margin-top: 2px;">
                        {{ $institution?->name_ar ?? 'المؤسسة التكوينية المعتمدة' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: #64748b; font-weight: 700;">الولاية</div>
                    <div style="font-size: 14px; font-weight: 800; color: var(--san3a-text); margin-top: 2px;">
                        {{ $wilaya?->name_ar ?? '-' }}
                    </div>
                </div>

                @if($score !== null)
                    <div>
                        <div style="font-size: 12px; color: #64748b; font-weight: 700;">نقطة التربص التطبيقي النهائي</div>
                        <div style="font-size: 16px; font-weight: 900; color: {{ $score >= 10 ? '#16a34a' : '#dc2626' }}; margin-top: 2px;">
                            {{ number_format($score, 2) }} / 20 ({{ $score >= 10 ? 'ناجح' : 'راسب' }})
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- ══ Actions ══ --}}
        <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
            <button onclick="window.print()" class="btn-apple btn-apple-primary">
                <i class="fa-solid fa-print"></i> طباعة وثيقة التثبت الرقمي
            </button>
            <a href="{{ route('portal.index') }}" class="btn-apple btn-apple-secondary">
                <i class="fa-solid fa-house"></i> العودة للمنصة الوطنية
            </a>
        </div>

    @else
        {{-- ══ Invalid Certificate Banner ══ --}}
        <div class="apple-card" style="border: 2px solid #fca5a5; background: #fef2f2; padding: 32px; text-align: center;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 50%; background: #fee2e2; color: #dc2626; font-size: 28px; margin-bottom: 14px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h2 style="font-size: 22px; font-weight: 900; color: #991b1b; margin-bottom: 8px;">
                شهادة غير مسجلة أو غير مطابقة
            </h2>
            <p style="font-size: 14px; color: #7f1d1d; max-width: 540px; margin: 0 auto 20px;">
                لم يتم العثور على أي شهادة تأهيل مطابقة لرمز التسجيل المدخل (<span style="font-family: monospace; font-weight: 800;">{{ $trackingNumber }}</span>). يرجى التثبت من صحة الرمز أو مراجعة إدارة المؤسسة التكوينية.
            </p>
            <a href="{{ route('portal.index') }}" class="btn-apple btn-apple-primary" style="background: #dc2626; color: white;">
                <i class="fa-solid fa-house"></i> العودة للمستقبل الرئيسي
            </a>
        </div>
    @endif

</div>
@endsection
