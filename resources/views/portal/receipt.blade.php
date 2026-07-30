<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وصل التسجيل الأولي — {{ $application->applicant?->full_name_ar ?? $application->tracking_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            direction: rtl;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .receipt-card {
            background: #ffffff;
            width: 210mm;
            min-height: 275mm;
            padding: 16mm 18mm;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            position: relative;
            margin: 0 auto;
            border: 2px solid #cbd5e1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Outer Security Border Frame */
        .receipt-inner-frame {
            border: 1px solid #94a3b8;
            padding: 16px;
            border-radius: 14px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        /* Header Layout */
        .receipt-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px double #0284c7;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .header-text {
            text-align: center;
            flex: 1;
        }

        .header-republic {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .header-ministry {
            font-size: 13.5px;
            font-weight: 700;
            color: #334155;
        }

        .header-platform {
            font-size: 12px;
            font-weight: 800;
            color: #0284c7;
            margin-top: 4px;
        }

        .receipt-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        /* Document Title */
        .document-title-box {
            text-align: center;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 14px;
            border-radius: 14px;
            border: 1px solid #bae6fd;
        }

        .document-title {
            font-size: 22px;
            font-weight: 900;
            color: #0369a1;
            letter-spacing: -0.5px;
        }

        .document-subtitle {
            font-size: 13px;
            font-weight: 700;
            color: #0369a1;
            margin-top: 4px;
        }

        /* Tracking Number Hero Banner */
        .tracking-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #0f172a;
            color: #ffffff;
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
        }

        .tracking-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .tracking-label {
            font-size: 12px;
            font-weight: 700;
            color: #94a3b8;
        }

        .tracking-val {
            font-family: monospace;
            font-size: 24px;
            font-weight: 900;
            color: #38bdf8;
            letter-spacing: 1px;
        }

        .qr-code-img {
            width: 70px;
            height: 70px;
            background: #ffffff;
            padding: 3px;
            border-radius: 8px;
        }

        /* Data Grid Tables */
        .section-heading {
            font-size: 15px;
            font-weight: 900;
            color: #0369a1;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            border-right: 4px solid #0284c7;
            padding-right: 10px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 13.5px;
        }

        .data-table td {
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
        }

        .data-table tr:nth-child(even) {
            background: #f8fafc;
        }

        .td-label {
            width: 32%;
            font-weight: 800;
            color: #334155;
            background: #f1f5f9;
        }

        .td-value {
            font-weight: 700;
            color: #0f172a;
        }

        .status-pill {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12.5px;
        }

        /* Instructions & Footer */
        .receipt-notice-box {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            padding: 14px;
            border-radius: 12px;
            font-size: 12.5px;
            color: #92400e;
            line-height: 1.6;
            margin-top: 10px;
        }

        .receipt-footer-stamp {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px dashed #cbd5e1;
            font-size: 12px;
            color: #64748b;
        }

        /* Top Controls Bar (Screen Only) */
        .print-controls-bar {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            background: #0f172a;
            color: #ffffff;
            padding: 10px 24px;
            border-radius: 30px;
            display: flex;
            gap: 14px;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            z-index: 99999;
            font-family: 'Tajawal', sans-serif;
            font-size: 13px;
        }

        .btn-control-action {
            background: #0ea5e9;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-control-action:hover {
            background: #0284c7;
        }

        .btn-control-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .receipt-card {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
            }
            .print-controls-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Print Control Bar -->
    <div class="print-controls-bar">
        <span><i class="fa-solid fa-file-invoice"></i> وصل التسجيل الأولي</span>
        <button onclick="window.print()" class="btn-control-action">
            <i class="fa-solid fa-print"></i> طباعة الوصل (PDF)
        </button>
        <a href="{{ route('portal.index') }}" class="btn-control-secondary">
            <i class="fa-solid fa-house"></i> العودة للمنصة
        </a>
    </div>

    @php
        $applicant = $application->applicant;
        $wilaya = $application->wilaya?->name_ar ?? 'سطيف';
        $specialite = $application->specialite;
    @endphp

    <div class="receipt-card">
        <div class="receipt-inner-frame">

            <div>
                <!-- Official Header -->
                <div class="receipt-header">
                    <div class="header-text">
                        <div class="header-republic">الجمهورية الجزائرية الديمقراطية الشعبية</div>
                        <div class="header-ministry">وزارة التكوين والتعليم المهنيين</div>
                        <div class="header-platform">المنصة الوطنية للتدريب والتأهيل المهني الأولي — SAN3A</div>
                    </div>
                </div>

                <!-- Document Title -->
                <div class="document-title-box">
                    <div class="document-title">وصل التسجيل الأولي الرسمية</div>
                    <div class="document-subtitle">دورة التكوين والتأهيل المهني الأولي — 2026</div>
                </div>

                <!-- National Tracking Banner -->
                <div class="tracking-banner">
                    <div class="tracking-info">
                        <span class="tracking-label">رقم التتبع الوطني الخاص بالطلب (Tracking Number):</span>
                        <span class="tracking-val">{{ $application->tracking_number }}</span>
                    </div>
                    <div>
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('portal.track', ['tracking_number' => $application->tracking_number])) }}" alt="QR Code" class="qr-code-img">
                    </div>
                </div>

                <!-- Applicant Personal Data -->
                <div class="section-heading">
                    <i class="fa-solid fa-user"></i> المعلومات الشخصية للمسجل
                </div>
                <table class="data-table">
                    <tr>
                        <td class="td-label">رقم التعريف الوطني (NIN):</td>
                        <td class="td-value" style="font-family: monospace; font-size: 15px;">{{ $applicant?->nin ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">الاسم واللقب (بالعربية):</td>
                        <td class="td-value" style="font-size: 15px; font-weight: 800;">{{ $applicant?->full_name_ar ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">الاسم واللقب (بالفرنسية):</td>
                        <td class="td-value" style="font-family: Arial, sans-serif;">{{ strtoupper($applicant?->nom_fr ?? '') }} {{ strtoupper($applicant?->prenom_fr ?? '') }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">تاريخ ومكان الميلاد:</td>
                        <td class="td-value">{{ $applicant?->date_of_birth?->format('d/m/Y') ?? '-' }} بـ {{ $applicant?->place_of_birth_ar ?? $wilaya }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">الجنس:</td>
                        <td class="td-value">{{ $applicant?->gender === 'F' ? 'أنثى' : 'ذكر' }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">رقم الهاتف المحمول:</td>
                        <td class="td-value" style="direction: ltr; text-align: right; font-family: monospace;">{{ $applicant?->phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">البريد الإلكتروني:</td>
                        <td class="td-value" style="font-family: monospace;">{{ $applicant?->email ?? '-' }}</td>
                    </tr>
                </table>

                <!-- Enrollment Choice Data -->
                <div class="section-heading">
                    <i class="fa-solid fa-graduation-cap"></i> بيانات خيار التكوين والولاية
                </div>
                <table class="data-table">
                    <tr>
                        <td class="td-label">ولاية التكوين والإقامة:</td>
                        <td class="td-value" style="font-weight: 800; color: #0284c7;">{{ $wilaya }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">التخصص المطلوبة:</td>
                        <td class="td-value" style="font-weight: 800; font-size: 15px;">{{ $specialite?->name_ar ?? '-' }} ({{ $specialite?->code }})</td>
                    </tr>
                    <tr>
                        <td class="td-label">مدة التكوين:</td>
                        <td class="td-value">{{ $specialite?->duration_label ?? '3 أشهر' }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">تاريخ وتوقيت التسجيل:</td>
                        <td class="td-value">{{ $application->created_at?->format('Y/m/d — H:i') ?? date('Y/m/d — H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="td-label">حالة الطلب الحالية:</td>
                        <td class="td-value">
                            <span class="status-pill"><i class="fa-solid fa-clock"></i> مسجل مبدئياً — قيد التوجيه المعالجة</span>
                        </td>
                    </tr>
                </table>

                <!-- Legal & Instructions Notice -->
                <div class="receipt-notice-box">
                    <strong><i class="fa-solid fa-triangle-exclamation"></i> تعليمات هامة للمسجل:</strong>
                    <ul style="margin-right: 20px; margin-top: 6px;">
                        <li>يرجى الاحتفاظ بهذا الوصل واستخدامه كإثبات رسمي عند مراجعة مؤسسة التكوين أو متابعة حالة الملف عبر المنصة.</li>
                        <li>تم حماية وتسجيل كافة المعطيات الشخصية المرفقة وفقاً لأحكام <strong>القانون 18-07 المتعلق بحماية المعطيات ذات الطابع الشخصي</strong>.</li>
                        <li>يمكنك متابعة حالة قبول وتوجيه ملفك في أي وقت بإدخال رقم التتبع عبر الرابط: <code>{{ route('portal.track') }}</code></li>
                    </ul>
                </div>
            </div>

            <!-- Receipt Footer Stamp -->
            <div class="receipt-footer-stamp">
                <div>منصة SAN3A الوطنية للتأهيل المهني الأولي</div>
                <div>رمز المصادقة الرقمية: <code>{{ md5($application->tracking_number . $application->created_at) }}</code></div>
            </div>

        </div>
    </div>

</body>
</html>
