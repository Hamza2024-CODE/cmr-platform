<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>شهادة التأهيل المهني الأولي — {{ $application->applicant?->full_name_ar }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Amiri', 'Tajawal', serif;
            background: #cbd5e1;
            color: #000000;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            direction: rtl;
        }

        /* Outer Frame Wrapper */
        .cert-outer-wrapper {
            background: #ffffff;
            width: 297mm;
            height: 210mm;
            padding: 8mm;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
            position: relative;
            margin: 0 auto;
        }

        /* Certificate Double Border Frame matching sample */
        .cert-border-frame {
            border: 3px solid #334155;
            outline: 2px dashed #94a3b8;
            outline-offset: -6px;
            width: 100%;
            height: 100%;
            padding: 8mm 14mm;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #ffffff;
            overflow: hidden;
        }

        /* Official Admin Background Image Layer */
        .cert-bg-image-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ $certBgUrl }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            pointer-events: none;
            z-index: 1;
            opacity: 0.95;
        }

        /* Hide background & border when .hide-cert-bg class is toggled */
        body.hide-cert-bg .cert-outer-wrapper {
            box-shadow: none;
            background: transparent;
        }
        body.hide-cert-bg .cert-border-frame {
            border: none !important;
            outline: none !important;
            background: transparent !important;
        }
        body.hide-cert-bg .cert-bg-image-layer {
            display: none !important;
        }

        .cert-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        @php
            $defaultTopMargin   = $showTitle == '0' ? 115 : 15;
            $titleTopMargin     = $certLayoutOffsets['title_top_margin'] ?? 0;
            $titleFontSize      = $certLayoutOffsets['title_font_size'] ?? 44;
            $directorTopMargin  = $certLayoutOffsets['director_top_margin'] ?? 18;
            $bodyTopMargin      = $certLayoutOffsets['body_top_margin'] ?? $defaultTopMargin;
            $bodyFontSize       = $certLayoutOffsets['body_font_size'] ?? 17.5;
            $bodyLineHeight     = $certLayoutOffsets['body_line_height'] ?? 1.95;
            $frenchLeftMargin   = $certLayoutOffsets['french_left_margin'] ?? 0;
            $frenchTopMargin    = $certLayoutOffsets['french_top_margin'] ?? 0;
            $frenchFontSize    = $certLayoutOffsets['french_font_size'] ?? 11;
            $qrTopMargin        = $certLayoutOffsets['qr_top_margin'] ?? 0;
            $qrLeftMargin       = $certLayoutOffsets['qr_left_margin'] ?? 0;
            $qrSize             = $certLayoutOffsets['qr_size'] ?? 82;
            $sigsTopMargin      = $certLayoutOffsets['sigs_top_margin'] ?? 0;
            $sigsFontSize       = $certLayoutOffsets['sigs_font_size'] ?? 16;
            $headerTopMargin    = $certLayoutOffsets['header_top_margin'] ?? 0;
        @endphp

        /* Header Section */
        .cert-header-wrapper {
            direction: ltr;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            width: 100%;
            margin-top: {{ $headerTopMargin }}px;
            margin-bottom: 2px;
            transition: all 0.1s ease;
        }

        .header-left-col {
            text-align: left;
            font-size: 13.5px;
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            line-height: 1.55;
            color: #000000;
            width: 32%;
        }

        .header-center-col {
            text-align: center;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.45;
            color: #000000;
            width: 34%;
        }

        .header-right-col {
            direction: rtl;
            text-align: right;
            font-size: 13.5px;
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
            line-height: 1.45;
            color: #000000;
            width: 34%;
            padding-left: 25px;
        }

        /* Certificate Title */
        .cert-title {
            text-align: center;
            font-size: {{ $titleFontSize }}px;
            font-weight: 900;
            font-family: 'Amiri', serif;
            color: #000000;
            margin-top: {{ $titleTopMargin }}px;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
            transition: all 0.1s ease;
        }

        /* Body Text Paragraphs */
        .cert-body {
            font-size: {{ $bodyFontSize }}px;
            line-height: {{ $bodyLineHeight }};
            color: #000000;
            font-weight: 700;
            text-align: justify;
            direction: rtl;
            margin-top: {{ $bodyTopMargin }}px;
            transition: margin-top 0.1s ease;
        }

        .cert-body p {
            margin-bottom: 2px;
        }

        .cert-body-start {
            margin-top: {{ $directorTopMargin }}px;
            margin-bottom: 6px;
            transition: margin-top 0.1s ease;
        }

        .highlight-bold {
            font-weight: 900;
            font-size: 18.5px;
            color: #000000;
            padding: 0 3px;
        }

        /* Footer Layout matching target image strictly */
        .cert-footer-wrapper {
            direction: ltr;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 8px;
            width: 100%;
        }

        /* LEFT SIDE: French Text Block + QR Code Directly Below */
        .cert-left-side {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
            width: 45%;
            text-align: left;
        }

        .french-block {
            font-family: Arial, sans-serif;
            font-size: {{ $frenchFontSize }}px;
            line-height: 1.45;
            color: #000000;
            direction: ltr;
            text-align: left;
            font-weight: bold;
            margin-left: {{ $frenchLeftMargin }}px;
            margin-top: {{ $frenchTopMargin }}px;
            transition: all 0.1s ease;
        }

        .qr-block {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            margin-top: {{ $qrTopMargin }}px;
            margin-left: {{ $qrLeftMargin }}px;
            transition: all 0.1s ease;
        }

        .qr-block img {
            width: {{ $qrSize }}px;
            height: {{ $qrSize }}px;
            border: 1px solid #000000;
            padding: 2px;
            background: #ffffff;
            transition: all 0.1s ease;
        }

        .qr-serial {
            font-family: monospace;
            font-size: 10px;
            font-weight: bold;
            margin-top: 3px;
            color: #000000;
            letter-spacing: 0.5px;
        }

        /* RIGHT SIDE: Signatures + Notice Text */
        .cert-right-side {
            direction: rtl;
            text-align: right;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: stretch;
            width: 52%;
            min-height: 135px;
            margin-top: {{ $sigsTopMargin }}px;
            transition: margin-top 0.1s ease;
        }

        .signatures-wrapper {
            display: flex;
            justify-content: space-between;
            width: 100%;
            padding: 0 10px;
        }

        .sig-box {
            text-align: center;
            font-size: {{ $sigsFontSize }}px;
            font-weight: 700;
            font-family: 'Amiri', serif;
            color: #000000;
            transition: font-size 0.1s ease;
        }

        .notice-text {
            font-size: 12.5px;
            color: #000000;
            font-weight: bold;
            font-family: 'Tajawal', sans-serif;
            text-align: right;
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
            gap: 12px;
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
            padding: 7px 16px;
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

        .btn-control-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Admin Calibrator Drawer Panel with Accordions */
        .calibrator-drawer {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 380px;
            max-height: 82vh;
            overflow-y: auto;
            background: #0f172a;
            color: #ffffff;
            border: 2px solid #38bdf8;
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            z-index: 999999;
            font-family: 'Tajawal', sans-serif;
            display: none;
            direction: rtl;
        }

        .calibrator-drawer.active {
            display: block;
        }

        .calibrator-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding-bottom: 10px;
        }

        .calibrator-title {
            font-weight: 900;
            font-size: 14.5px;
            color: #38bdf8;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .calibrator-section {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
        }

        .calibrator-section-title {
            font-weight: 800;
            font-size: 13px;
            color: #38bdf8;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .calibrator-group {
            margin-bottom: 10px;
        }

        .calibrator-label {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 3px;
            color: #cbd5e1;
        }

        .calibrator-range {
            width: 100%;
            accent-color: #0ea5e9;
            cursor: pointer;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000000 !important;
            }
            .cert-outer-wrapper {
                box-shadow: none !important;
                width: 100% !important;
                height: 100vh !important;
                padding: 4mm !important;
            }
            .print-controls-bar, .calibrator-drawer {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Control Bar -->
    <div class="print-controls-bar">
        <span><i class="fa-solid fa-certificate"></i> شهادة التأهيل المهني الأولي</span>

        <button onclick="printWithBg()" class="btn-control-action">
            <i class="fa-solid fa-print"></i> طباعة كاملة (مع الخلفية)
        </button>

        <button onclick="printNoBg()" class="btn-control-action" style="background: #059669;">
            <i class="fa-solid fa-file-lines"></i> طباعة بدون خلفية (ورق مسبق الطباعة)
        </button>

        <button id="toggleTitleBtn" onclick="toggleTitle()" class="btn-control-secondary">
            <i class="fa-solid fa-heading"></i> {{ $showTitle == '0' ? 'إظهار العنوان' : 'إخفاء العنوان' }}
        </button>

        <button id="toggleBgBtn" onclick="toggleBg()" class="btn-control-secondary">
            <i class="fa-solid fa-eye"></i> إخفاء/إظهار الخلفية
        </button>

        <button onclick="toggleCalibratorModal()" class="btn-control-action" style="background: #8b5cf6;">
            <i class="fa-solid fa-sliders"></i> معايرة كل عنصر على حدى (للأدمن)
        </button>

        <a href="javascript:history.back()" class="btn-control-secondary">
            <i class="fa-solid fa-xmark"></i> إغلاق
        </a>
    </div>

    <!-- Admin Visual Calibrator Drawer (Independent Controls for Every Element) -->
    <div class="calibrator-drawer" id="calibratorDrawer">
        <div class="calibrator-header">
            <div class="calibrator-title">
                <i class="fa-solid fa-sliders"></i> معايرة مواضع وتنسيق العناصر على حدى
            </div>
            <button onclick="toggleCalibratorModal()" style="background: none; border: none; color: #ffffff; font-size: 16px; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- 1. العنوان الرئيسي والترويسة -->
        <div class="calibrator-section">
            <div class="calibrator-section-title"><i class="fa-solid fa-heading"></i> 1. العنوان والترويسة</div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة الترويسة العلوية لأسفل:</span>
                    <span id="val_header_top">{{ $headerTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_header_top" min="-20" max="60" value="{{ $headerTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة عنوان الشهادة لأسفل:</span>
                    <span id="val_title_top">{{ $titleTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_title_top" min="-20" max="100" value="{{ $titleTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>🔠 حجم خط عنوان الشهادة:</span>
                    <span id="val_title_size">{{ $titleFontSize }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_title_size" min="26" max="58" value="{{ $titleFontSize }}" oninput="updateLiveOffsets()">
            </div>
        </div>

        <!-- 2. النص العربي والقرارات -->
        <div class="calibrator-section">
            <div class="calibrator-section-title"><i class="fa-solid fa-align-right"></i> 2. النص العربي والقرارات</div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة عبارة "إن مدير المؤسسة":</span>
                    <span id="val_director_top">{{ $directorTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_director_top" min="0" max="60" value="{{ $directorTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة النص الرئيسي لأسفل (Margin Top):</span>
                    <span id="val_body_top">{{ $bodyTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_body_top" min="0" max="220" value="{{ $bodyTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>🔠 حجم خط النص العربي:</span>
                    <span id="val_body_size">{{ $bodyFontSize }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_body_size" min="14" max="24" step="0.5" value="{{ $bodyFontSize }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ تباعد أسطر النص (Line Height):</span>
                    <span id="val_line_height">{{ $bodyLineHeight }}</span>
                </div>
                <input type="range" class="calibrator-range" id="input_line_height" min="1.4" max="2.8" step="0.05" value="{{ $bodyLineHeight }}" oninput="updateLiveOffsets()">
            </div>
        </div>

        <!-- 3. النص الفرنسي والـ QR Code -->
        <div class="calibrator-section">
            <div class="calibrator-section-title"><i class="fa-solid fa-language"></i> 3. النص الفرنسي والـ QR Code</div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↔️ إزاحة النص الفرنسي أفقياً:</span>
                    <span id="val_french_left">{{ $frenchLeftMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_french_left" min="-40" max="100" value="{{ $frenchLeftMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة النص الفرنسي عمودياً:</span>
                    <span id="val_french_top">{{ $frenchTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_french_top" min="-40" max="100" value="{{ $frenchTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>🔠 حجم خط النص الفرنسي:</span>
                    <span id="val_french_size">{{ $frenchFontSize }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_french_size" min="8" max="16" value="{{ $frenchFontSize }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↔️ إزاحة الـ QR Code أفقياً:</span>
                    <span id="val_qr_left">{{ $qrLeftMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_qr_left" min="-40" max="100" value="{{ $qrLeftMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة الـ QR Code عمودياً:</span>
                    <span id="val_qr_top">{{ $qrTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_qr_top" min="-40" max="100" value="{{ $qrTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>🖼️ مقاس الـ QR Code:</span>
                    <span id="val_qr_size">{{ $qrSize }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_qr_size" min="50" max="140" value="{{ $qrSize }}" oninput="updateLiveOffsets()">
            </div>
        </div>

        <!-- 4. التوقيعات والختام -->
        <div class="calibrator-section">
            <div class="calibrator-section-title"><i class="fa-solid fa-pen-nib"></i> 4. التوقيعات والختام</div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>↕️ إزاحة منطقة التوقيعات لأسفل:</span>
                    <span id="val_sigs_top">{{ $sigsTopMargin }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_sigs_top" min="-40" max="100" value="{{ $sigsTopMargin }}" oninput="updateLiveOffsets()">
            </div>
            <div class="calibrator-group">
                <div class="calibrator-label">
                    <span>🔠 حجم خط نص التوقيعات:</span>
                    <span id="val_sigs_size">{{ $sigsFontSize }}px</span>
                </div>
                <input type="range" class="calibrator-range" id="input_sigs_size" min="12" max="22" value="{{ $sigsFontSize }}" oninput="updateLiveOffsets()">
            </div>
        </div>

        <button onclick="saveOffsetsGlobally()" id="saveOffsetsBtn" class="btn-control-action" style="width: 100%; justify-content: center; background: #059669; padding: 12px; font-size: 14px; margin-top: 6px;">
            <i class="fa-solid fa-floppy-disk"></i> حفظ وتعميم المواضع لكافة المؤسسات
        </button>
    </div>

    @php
        $applicant    = $application->applicant;
        $wilaya       = $application->wilaya?->name_ar ?? 'سطيف';
        $instName     = $application->placement?->institution?->name_ar ?? 'المعهد الوطني المتخصص في التكوين المهني عين أرنات';
        $instCity     = $application->placement?->institution?->city_ar ?? $wilaya;
        $specAr       = $application->specialite?->name_ar ?? 'التخصص التكويني';
        $specFr       = strtoupper($application->specialite?->name_fr ?? $application->specialite?->code ?? 'SPECIALITE');
        $fullNameAr   = $applicant?->full_name_ar ?? 'الاسم واللقب';
        $nomFr        = strtoupper($applicant?->nom_fr ?? 'NOM');
        $prenomFr     = strtoupper($applicant?->prenom_fr ?? 'PRENOM');
        $dob          = $applicant?->date_of_birth?->format('d/m/Y') ?? '10/07/2006';
        $pob          = $applicant?->place_of_birth_ar ?? $wilaya;
        $pobFr        = strtoupper($applicant?->place_of_birth_fr ?? $wilaya);
        $nin          = $applicant?->nin ?? '4813534';
        $regNumber    = $application->tracking_number;
        $qrSerialCode = '1100' . str_pad($application->id, 6, '0', STR_PAD_LEFT) . date('dmY');
    @endphp

    <div class="cert-outer-wrapper">
        <div class="cert-border-frame">

            <!-- Dynamic Admin Certificate Background Image Layer -->
            <div class="cert-bg-image-layer"></div>

            <div class="cert-content">

                <!-- Header (Explicit LTR Container to guarantee correct registration & NIN alignment) -->
                <div class="cert-header-wrapper">
                    <!-- LEFT COLUMN: Registration Number & NIN -->
                    <div class="header-left-col">
                        <div style="display: flex; justify-content: flex-start; gap: 6px; direction: rtl;">
                            <span style="font-weight: 700;">رقم التسجيل :</span>
                            <span style="font-family: monospace; font-weight: 900; direction: ltr;">{{ $regNumber }}</span>
                        </div>
                        <div style="display: flex; justify-content: flex-start; gap: 6px; direction: rtl; margin-top: 2px;">
                            <span style="font-weight: 700;">الرقم التعريفي :</span>
                            <span style="font-family: monospace; font-weight: 900; direction: ltr;">{{ $nin }}</span>
                        </div>
                    </div>

                    <!-- CENTER COLUMN: Republic & Ministry -->
                    <div class="header-center-col">
                        <div>الجمهورية الجزائرية الديمقراطية الشعبية</div>
                        <div style="margin-top: 2px;">وزارة التكوين و التعليم المهنيين</div>
                    </div>

                    <!-- RIGHT COLUMN: Directorate & Institution -->
                    <div class="header-right-col">
                        <div>مديرية التكوين و التعليم المهنيين لولاية {{ $wilaya }}</div>
                        <div style="font-weight: 800;">{{ $instName }}</div>
                    </div>
                </div>

                <!-- Certificate Title (Toggleable via showTitle parameter or top button) -->
                <div class="cert-title" id="certTitleElement" style="{{ $showTitle == '0' ? 'display: none !important;' : '' }}">
                    شهادة التأهيل المهني الأولي
                </div>

                <!-- Body Text Paragraphs -->
                <div class="cert-body">
                    <p class="cert-body-start">إن مدير المؤسسة</p>

                    <p>
                        بمقتضى القرار الوزاري رقم : <span class="highlight-bold">127</span> المؤرخ في <span class="highlight-bold">15 أبريل 2019</span> ، الذي يحدد دليل التكوينات الأولية التأهيلية و كذا كيفيات تنظيمها و تتويجها
                    </p>

                    <p>
                        بناءا على محضر لجنة مداولات نهاية التكوين رقم : <span class="highlight-bold">{{ $pvNumber }}</span> المؤرخ في : <span class="highlight-bold">{{ $pvDate }}</span>
                    </p>

                    <p style="margin-top: 5px;">
                        يشهد بأن السيد(ة) : <span class="highlight-bold" style="font-size: 21px;">{{ $fullNameAr }}</span>
                        بتاريخ : <span class="highlight-bold">{{ $dob }}</span>
                        بـ <span class="highlight-bold">{{ $pob }}</span>
                    </p>

                    <p>
                        قد تابع(ت) بنجاح التكوين المهني التأهيلي الأولي في تخصص : <span class="highlight-bold" style="font-size: 20px;">{{ $specAr }}</span>
                    </p>

                    <p>
                        مدة التكوين : <span class="highlight-bold">{{ $duration }}</span> ابتداءً من : <span class="highlight-bold">{{ $startDate }}</span> إلى : <span class="highlight-bold">{{ $endDate }}</span>
                    </p>

                    <p style="margin-top: 6px;">
                        حرر بـ : <span class="highlight-bold">{{ $instCity }}</span> في : <span class="highlight-bold">{{ $issueDate }}</span>
                    </p>
                </div>

                <!-- Footer Layout matching target image strictly -->
                <div class="cert-footer-wrapper">

                    <!-- LEFT COLUMN: French Details + QR Code Directly Below -->
                    <div class="cert-left-side">
                        <div class="french-block">
                            <div>Nom : {{ $nomFr }}</div>
                            <div>Prénom : {{ $prenomFr }}</div>
                            <div>Date et Lieu de naissance : {{ $dob }} {{ $pobFr }}</div>
                            <div>Attestation : Certificat de qualification professionnelle</div>
                            <div>Qualification : {{ $specFr }}</div>
                        </div>

                        <div class="qr-block">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('portal.verify.certificate', $application->tracking_number)) }}" alt="QR Code Verification" id="qrCodeImg">
                            <div class="qr-serial">{{ $qrSerialCode }}</div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: Signatures + Notice Text -->
                    <div class="cert-right-side">
                        <!-- Signatures Row: Left = مدير المؤسسة, Right = المسؤول البيداغوجي -->
                        <div class="signatures-wrapper">
                            <div class="sig-box">
                                <div>مدير (ة) المؤسسة</div>
                            </div>
                            <div class="sig-box">
                                <div>المسؤول (ة) البيداغوجي (ة)</div>
                            </div>
                        </div>

                        <div class="notice-text">
                            لا تسلم إلا نسخة واحدة من هذه الشهادة
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <script>
        function printWithBg() {
            document.body.classList.remove('hide-cert-bg');
            window.print();
        }

        function printNoBg() {
            document.body.classList.add('hide-cert-bg');
            window.print();
        }

        function toggleBg() {
            document.body.classList.toggle('hide-cert-bg');
            const isHidden = document.body.classList.contains('hide-cert-bg');
            document.getElementById('toggleBgBtn').innerHTML = isHidden
                ? '<i class="fa-solid fa-eye-slash"></i> إظهار الخلفية'
                : '<i class="fa-solid fa-eye"></i> إخفاء الخلفية';
        }

        function toggleTitle() {
            const el = document.getElementById('certTitleElement');
            const body = document.querySelector('.cert-body');
            const btn = document.getElementById('toggleTitleBtn');
            const isHidden = (el.style.display === 'none');
            
            if (isHidden) {
                el.style.display = 'block';
                body.style.marginTop = '15px';
                btn.innerHTML = '<i class="fa-solid fa-heading"></i> إخفاء العنوان';
                document.getElementById('input_body_top').value = 15;
                document.getElementById('val_body_top').innerText = '15px';
            } else {
                el.style.display = 'none';
                body.style.marginTop = '115px';
                btn.innerHTML = '<i class="fa-solid fa-heading"></i> إظهار العنوان';
                document.getElementById('input_body_top').value = 115;
                document.getElementById('val_body_top').innerText = '115px';
            }
        }

        function toggleCalibratorModal() {
            document.getElementById('calibratorDrawer').classList.toggle('active');
        }

        function updateLiveOffsets() {
            const headerTop   = document.getElementById('input_header_top').value;
            const titleTop    = document.getElementById('input_title_top').value;
            const titleSize   = document.getElementById('input_title_size').value;
            const directorTop = document.getElementById('input_director_top').value;
            const bodyTop     = document.getElementById('input_body_top').value;
            const bodySize    = document.getElementById('input_body_size').value;
            const lineHeight  = document.getElementById('input_line_height').value;
            const frenchLeft  = document.getElementById('input_french_left').value;
            const frenchTop   = document.getElementById('input_french_top').value;
            const frenchSize  = document.getElementById('input_french_size').value;
            const qrLeft      = document.getElementById('input_qr_left').value;
            const qrTop       = document.getElementById('input_qr_top').value;
            const qrSize      = document.getElementById('input_qr_size').value;
            const sigsTop     = document.getElementById('input_sigs_top').value;
            const sigsSize    = document.getElementById('input_sigs_size').value;

            document.getElementById('val_header_top').innerText   = headerTop + 'px';
            document.getElementById('val_title_top').innerText    = titleTop + 'px';
            document.getElementById('val_title_size').innerText   = titleSize + 'px';
            document.getElementById('val_director_top').innerText = directorTop + 'px';
            document.getElementById('val_body_top').innerText     = bodyTop + 'px';
            document.getElementById('val_body_size').innerText    = bodySize + 'px';
            document.getElementById('val_line_height').innerText  = lineHeight;
            document.getElementById('val_french_left').innerText  = frenchLeft + 'px';
            document.getElementById('val_french_top').innerText   = frenchTop + 'px';
            document.getElementById('val_french_size').innerText  = frenchSize + 'px';
            document.getElementById('val_qr_left').innerText      = qrLeft + 'px';
            document.getElementById('val_qr_top').innerText       = qrTop + 'px';
            document.getElementById('val_qr_size').innerText      = qrSize + 'px';
            document.getElementById('val_sigs_top').innerText     = sigsTop + 'px';
            document.getElementById('val_sigs_size').innerText    = sigsSize + 'px';

            const headerEl = document.querySelector('.cert-header-wrapper');
            if (headerEl) headerEl.style.marginTop = headerTop + 'px';

            const titleEl = document.getElementById('certTitleElement');
            if (titleEl) {
                titleEl.style.marginTop = titleTop + 'px';
                titleEl.style.fontSize = titleSize + 'px';
            }

            const directorEl = document.querySelector('.cert-body-start');
            if (directorEl) directorEl.style.marginTop = directorTop + 'px';

            const bodyEl = document.querySelector('.cert-body');
            if (bodyEl) {
                bodyEl.style.marginTop = bodyTop + 'px';
                bodyEl.style.fontSize = bodySize + 'px';
                bodyEl.style.lineHeight = lineHeight;
            }

            const frenchEl = document.querySelector('.french-block');
            if (frenchEl) {
                frenchEl.style.marginLeft = frenchLeft + 'px';
                frenchEl.style.marginTop = frenchTop + 'px';
                frenchEl.style.fontSize = frenchSize + 'px';
            }

            const qrBlockEl = document.querySelector('.qr-block');
            if (qrBlockEl) {
                qrBlockEl.style.marginTop = qrTop + 'px';
                qrBlockEl.style.marginLeft = qrLeft + 'px';
            }

            const qrImg = document.getElementById('qrCodeImg');
            if (qrImg) {
                qrImg.style.width = qrSize + 'px';
                qrImg.style.height = qrSize + 'px';
            }

            const sigsSideEl = document.querySelector('.cert-right-side');
            if (sigsSideEl) sigsSideEl.style.marginTop = sigsTop + 'px';

            document.querySelectorAll('.sig-box').forEach(box => {
                box.style.fontSize = sigsSize + 'px';
            });
        }

        function saveOffsetsGlobally() {
            const btn = document.getElementById('saveOffsetsBtn');
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري حفظ وتعميم المواضع...';
            btn.disabled = true;

            const data = {
                header_top_margin: document.getElementById('input_header_top').value,
                title_top_margin: document.getElementById('input_title_top').value,
                title_font_size: document.getElementById('input_title_size').value,
                director_top_margin: document.getElementById('input_director_top').value,
                body_top_margin: document.getElementById('input_body_top').value,
                body_font_size: document.getElementById('input_body_size').value,
                body_line_height: document.getElementById('input_line_height').value,
                french_left_margin: document.getElementById('input_french_left').value,
                french_top_margin: document.getElementById('input_french_top').value,
                french_font_size: document.getElementById('input_french_size').value,
                qr_left_margin: document.getElementById('input_qr_left').value,
                qr_top_margin: document.getElementById('input_qr_top').value,
                qr_size: document.getElementById('input_qr_size').value,
                sigs_top_margin: document.getElementById('input_sigs_top').value,
                sigs_font_size: document.getElementById('input_sigs_size').value
            };

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch('/admin/settings/cert-layout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token || '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(res => {
                btn.innerHTML = '<i class="fa-solid fa-check"></i> تم حفظ كافة مواضع العناصر بنجاح!';
                btn.style.background = '#047857';
                setTimeout(() => {
                    btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> حفظ وتعميم المواضع لكافة المؤسسات';
                    btn.style.background = '#059669';
                    btn.disabled = false;
                }, 2500);
            })
            .catch(err => {
                alert('حدث خطأ أثناء حفظ مواضع العناصر!');
                btn.innerHTML = '<i class="fa-solid fa-floppy-disk"></i> حفظ وتعميم المواضع لكافة المؤسسات';
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>
