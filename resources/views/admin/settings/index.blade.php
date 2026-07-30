@extends('layouts.app')

@section('title', 'تعديل الإعدادات والهوية البصرية - SAN3A')

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')
    <div class="apple-card" style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-sliders" style="color: var(--san3a-sky);"></i> إعدادات المنصة والهوية البصرية ومفاتيح الـ API
                </h1>
                <p style="font-size: 14px; color: #64748b; margin-top: 4px;">التحكم في الألوان، الصور، ملصق الهيرو، وإصدار مفاتيح ربط منظومة التسيير</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                <i class="fa-solid fa-arrow-right"></i> العودة للوحة التحكم
            </a>
        </div>
    </div>

    <!-- 2-Column Section Layout -->
    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 28px;">

        <!-- Form 1: Branding & Theme Palette Settings -->
        <div class="apple-card">
            <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-palette" style="color: var(--san3a-sky);"></i> تخصيص الهوية البصرية والألوان والملصق
            </h3>

            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px;">العنوان والشعار الرسمي للوزارة *</label>
                    <input type="text" name="ministry_header_title" class="topbar-search-input" style="width: 100%; padding: 14px;" value="{{ $ministryTitle }}" required>
                </div>

                {{-- شعار / لوغو المنصة الرسمي --}}
                <div style="margin-bottom: 24px; background: var(--san3a-surface); padding: 18px; border-radius: 14px; border: 1px solid var(--san3a-border);">
                    <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px; color: var(--san3a-blue);">
                        <i class="fa-solid fa-image" style="color: var(--san3a-sky);"></i> تغيير لوغو / شعار المنصة الرسمي (Platform Logo)
                    </label>
                    <input type="file" name="platform_logo" class="topbar-search-input" style="width: 100%; padding: 12px; background: white;" accept="image/*">
                    <p style="font-size: 12px; color: #64748b; margin-top: 6px;">مسار اللوغو الحالي: <code>{{ $platformLogoUrl }}</code></p>
                    @if($platformLogoUrl)
                        <div style="margin-top: 10px; display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 13px; font-weight: 700;">معاينة اللوغو الحالي:</span>
                            <div style="background: rgba(10, 61, 145, 0.05); padding: 8px 16px; border-radius: 12px; border: 1px solid var(--san3a-border);">
                                <img src="{{ asset($platformLogoUrl) }}" alt="Platform Logo Preview" style="height: 48px; max-width: 160px; object-fit: contain;">
                            </div>
                        </div>
                    @endif
                </div>

                {{-- الجملة التعريفية والوصف في صفحة الزوار / الهيرو --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px; color: var(--san3a-text);">
                        <i class="fa-solid fa-align-right" style="color: var(--san3a-sky);"></i> الجملة التعريفية لصفحة الزوار الرئيسية (Hero Subtitle) *
                    </label>
                    <textarea name="hero_subtitle" class="topbar-search-input" style="width: 100%; padding: 14px; min-height: 90px; line-height: 1.6;" required>{{ $heroSubtitle }}</textarea>
                    <p style="font-size: 12px; color: #64748b; margin-top: 6px;">يتم عرض هذه الجملة مباشرة تحت عنوان الواجهة في صفحة الزوار الرئيسية، ويمكن للأدمن تعديلها في أي وقت.</p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px;">اللون الرئيسي (Navy / Blue) *</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="color" name="primary_color" value="{{ $primaryColor }}" style="width: 46px; height: 46px; border: none; border-radius: 10px; cursor: pointer;">
                            <input type="text" class="topbar-search-input" value="{{ $primaryColor }}" readonly style="flex: 1;">
                        </div>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px;">اللون الثانوي الضوئي (Sky Blue) *</label>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="color" name="sky_color" value="{{ $skyColor }}" style="width: 46px; height: 46px; border: none; border-radius: 10px; cursor: pointer;">
                            <input type="text" class="topbar-search-input" value="{{ $skyColor }}" readonly style="flex: 1;">
                        </div>
                    </div>
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px;">تغيير ملصق / صورة الهيرو الرسمية (Hero Poster Image)</label>
                    <input type="file" name="hero_poster" class="topbar-search-input" style="width: 100%; padding: 12px;" accept="image/*">
                    <p style="font-size: 12px; color: #64748b; margin-top: 6px;">الصورة الحالية: <code>{{ $heroPosterUrl }}</code></p>
                </div>

                {{-- خلفية شهادة التأهيل المهني الأولي الرسمية --}}
                <div style="margin-bottom: 24px; background: var(--san3a-sky-soft); padding: 16px; border-radius: 14px; border: 1px solid var(--san3a-border);">
                    <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px; color: var(--san3a-blue);">
                        <i class="fa-solid fa-certificate"></i> تغيير صورة خلفية وإطار شهادة التأهيل الرسمية (Certificate Background)
                    </label>
                    <input type="file" name="cert_bg_image" class="topbar-search-input" style="width: 100%; padding: 12px; background: white;" accept="image/*">
                    <p style="font-size: 12px; color: #64748b; margin-top: 6px;">الصورة الحالية المستخدمة كخلفية أصلية للشهادات: <code>{{ $certBgUrl }}</code></p>
                    @if($certBgUrl)
                        <div style="margin-top: 10px; display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 12px; font-weight: 700;">معاينة الخلفية:</span>
                            <img src="{{ $certBgUrl }}" alt="Certificate Background Preview" style="height: 60px; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        </div>
                    @endif
                </div>

                {{-- خيار تفعيل/تعطيل التحقق عبر رمز OTP --}}
                <div style="margin-bottom: 24px; background: var(--san3a-surface); padding: 18px; border-radius: 14px; border: 1px solid var(--san3a-border);">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; font-weight: 800; font-size: 14.5px; color: var(--san3a-blue);">
                        <input type="checkbox" name="enable_otp_verification" value="1" {{ $enableOtp === '1' ? 'checked' : '' }} style="width: 22px; height: 22px; accent-color: var(--san3a-blue);">
                        <span><i class="fa-solid fa-shield-halved" style="color: var(--san3a-sky);"></i> تفعيل مرحلة التحقق عبر رمز الـ OTP عند تسجيل المترشحين الجدد</span>
                    </label>
                    <p style="font-size: 13px; color: #64748b; margin-top: 8px; margin-right: 34px; line-height: 1.6;">
                        عند إلغاء التحديد، سيتم استبعاد وتخطي خطوة الـ OTP تلقائياً للمترشحين الجدد والانتقال المباشر لتأكيد التسجيل دون الحاجة لإدخال الرمز.
                    </p>
                </div>

                <button type="submit" class="btn-apple btn-apple-primary" style="width: 100%; padding: 16px; font-size: 16px; justify-content: center;">
                    <i class="fa-solid fa-floppy-disk"></i> حفظ كافة إعدادات الهوية والألوان
                </button>
            </form>
        </div>

        <!-- Section 2: External ERP / GMAO Certificate API Integration -->
        <div class="apple-card">
            <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-key" style="color: var(--san3a-sky);"></i> ربط منظومة التسيير (GMAO / ERP API)
            </h3>

            <p style="font-size: 13.5px; color: var(--san3a-text); line-height: 1.7; margin-bottom: 20px;">
                يتيح هذا المفتاح لمنظومات التسيير الولائية والمؤسسات استخراج وتأكيد بيانات الشهادات والمترشحين المقبولين آلياً عبر الـ API.
            </p>

            <div style="background: var(--san3a-sky-soft); padding: 18px; border-radius: 16px; border: 1px solid var(--san3a-border); margin-bottom: 20px;">
                <div style="font-size: 12px; font-weight: 800; color: var(--san3a-blue); margin-bottom: 6px;">مفتاح الوصول النشط (API Access Key)</div>
                <div style="font-family: monospace; font-size: 14px; font-weight: 900; color: var(--san3a-blue); word-break: break-all;">
                    {{ $erpApiKey }}
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <div style="font-size: 13px; font-weight: 800; color: var(--san3a-text); margin-bottom: 6px;">رابط الـ Endpoint الخاص باستخراج الشهادات:</div>
                <code style="display: block; background: #00061a; color: var(--san3a-sky); padding: 12px; border-radius: 12px; font-size: 12px; word-break: break-all;">
                    GET /api/v1/certificates/export
                </code>
            </div>

            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                <input type="hidden" name="primary_color" value="{{ $primaryColor }}">
                <input type="hidden" name="sky_color" value="{{ $skyColor }}">
                <input type="hidden" name="ministry_header_title" value="{{ $ministryTitle }}">
                <input type="hidden" name="regenerate_api_key" value="1">

                <button type="submit" class="btn-apple btn-apple-secondary" style="width: 100%; padding: 14px; justify-content: center; background: #fff7ed; border-color: #fed7aa; color: #c2410c;">
                    <i class="fa-solid fa-arrows-rotate"></i> إعادة توليد مفتاح الـ API جديد
                </button>
            </form>
        </div>
    </div>
    </section>
</div>
@endsection
