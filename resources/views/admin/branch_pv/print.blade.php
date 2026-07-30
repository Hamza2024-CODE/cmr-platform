<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محضر فتح الفرع - رقم {{ $pv->pv_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        @page landscape-section {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: 'Cairo', 'Traditional Arabic', serif;
            background: #ffffff;
            color: #000000;
            margin: 0;
            padding: 0;
            direction: rtl;
            font-size: 14pt;
            line-height: 1.5;
        }

        .print-btn-bar {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #0f172a;
            color: #ffffff;
            padding: 10px 20px;
            border-radius: 30px;
            z-index: 99999;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .print-btn-bar button {
            background: #38bdf8;
            color: #0f172a;
            border: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
        }

        /* PAGE 1: COVER REPORT (PORTRAIT) */
        .page-cover {
            width: 100%;
            min-height: 270mm;
            box-sizing: border-box;
            padding: 10mm 15mm;
            position: relative;
            page-break-after: always;
        }

        .gov-header {
            text-align: center;
            font-weight: 800;
            font-size: 13pt;
            margin-bottom: 25px;
            line-height: 1.4;
        }

        .gov-sub-header {
            text-align: right;
            font-size: 12pt;
            font-weight: 700;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .doc-title {
            text-align: center;
            font-size: 26pt;
            font-weight: 900;
            margin: 30px 0 15px 0;
            letter-spacing: 1px;
        }

        .doc-pv-num {
            text-align: center;
            font-size: 16pt;
            font-weight: 800;
            margin-bottom: 40px;
        }

        .pv-meta-grid {
            margin: 20px 0;
            font-size: 14pt;
        }

        .pv-meta-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 16px;
            font-weight: 700;
        }

        .dots-underline {
            border-bottom: 1px dotted #000;
            display: inline-block;
            min-width: 180px;
            text-align: center;
            font-weight: 900;
        }

        .signatures-block {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            text-align: center;
            font-weight: 800;
            font-size: 13pt;
        }

        .stamp-box {
            margin-top: 40px;
            text-align: center;
            font-size: 12pt;
            font-weight: 800;
            color: #444;
        }

        /* PAGE 2: TRAINEES TABLE (LANDSCAPE) */
        .page-landscape {
            page: landscape-section;
            width: 100%;
            min-height: 190mm;
            box-sizing: border-box;
            padding: 5mm;
            page-break-before: always;
        }

        .landscape-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-weight: 800;
            font-size: 12pt;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
        }

        .official-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
            text-align: center;
        }

        .official-table th, .official-table td {
            border: 1px solid #000;
            padding: 6px 4px;
            vertical-align: middle;
        }

        .official-table th {
            background: #f2f2f2;
            font-weight: 900;
            font-size: 10pt;
        }

        @media print {
            .print-btn-bar { display: none !important; }
            body { background: #ffffff !important; }
            .page-cover { page-break-after: always; }
            .page-landscape { page-break-before: always; }
        }
    </style>
</head>
<body>

    <div class="print-btn-bar">
        <span><i class="fa-solid fa-file-pdf"></i> محضر فتح الفرع جاهز للطباعة A4</span>
        <button onclick="window.print()"><i class="fa-solid fa-print"></i> طباعة المحضر الآن</button>
    </div>

    <!-- PAGE 1: COVER REPORT (PORTRAIT) -->
    <div class="page-cover">
        <div class="gov-header">
            الجمهورية الجزائرية الديمقراطية الشعبية<br>
            وزارة التكوين والتعليم المهنيين
        </div>

        <div class="gov-sub-header">
            ولاية {{ $pv->snapshot_data['wilaya']['name_ar'] ?? '' }}<br>
            مديرية التكوين والتعليم المهنيين لولاية {{ $pv->snapshot_data['wilaya']['name_ar'] ?? '' }}<br>
            {{ $pv->snapshot_data['institution']['name_ar'] ?? '' }}
        </div>

        <div class="doc-title">
            محضر فتح الفرع
        </div>

        <div class="doc-pv-num">
            الرقم : {{ $pv->pv_number }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; التاريخ : {{ $pv->pv_date?->format('Y/m/d') }}
        </div>

        <div class="pv-meta-grid">
            <div class="pv-meta-row" style="margin-bottom: 24px;">
                <span>الاختصاص : <strong>{{ $pv->snapshot_data['specialite']['name_ar'] ?? '' }}</strong></span>
            </div>

            <div class="pv-meta-row">
                <span>رمز الاختصاص : <strong>{{ $pv->snapshot_data['specialite']['code'] ?? '' }}</strong></span>
                <span>الفوج : <strong>{{ $pv->snapshot_data['branch']['name'] ?? '' }}</strong></span>
                <span>مستوى التأهيل : <strong>{{ $pv->qualification_level }}</strong></span>
            </div>

            <div class="pv-meta-row" style="margin-top: 24px;">
                <span>نمط تنظيم التكوين : <span class="dots-underline">{{ $pv->training_organization_mode ?? '................................' }}</span></span>
            </div>

            <div class="pv-meta-row">
                <span>نمط التسيير : <span class="dots-underline">{{ $pv->management_mode ?? '................................' }}</span></span>
            </div>

            <div class="pv-meta-row" style="margin-top: 30px;">
                <span>بداية التكوين : <strong>{{ $pv->training_start_date?->format('Y/m/d') }}</strong></span>
                <span>نهاية التكوين : <strong>{{ $pv->training_end_date?->format('Y/m/d') }}</strong></span>
            </div>

            <div class="pv-meta-row" style="margin-top: 24px;">
                <span>
                    عدد المتكونين : <strong>{{ $pv->total_trainees }}</strong> &nbsp;&nbsp;&nbsp;
                    منهم إناث : <strong>{{ $pv->female_trainees }}</strong> &nbsp;&nbsp;&nbsp;
                    أجانب : <strong>{{ $pv->foreign_trainees_count }}</strong> &nbsp;&nbsp;&nbsp;
                    احتياجات خاصة : <strong>{{ $pv->special_needs_count }}</strong>
                </span>
            </div>

            <div class="pv-meta-row" style="margin-top: 24px;">
                <span>المسؤول عن الفرع : <span class="dots-underline">{{ $pv->branch_manager ?? '................................' }}</span></span>
            </div>
        </div>

        <div class="signatures-block">
            <div>
                المسؤول البيداغوجي
            </div>
            <div>
                مدير المؤسسة
            </div>
        </div>

        <div class="stamp-box">
            تأشيرة المديرية
        </div>
    </div>

    <!-- PAGE 2: TRAINEES TABLE (LANDSCAPE) -->
    <div class="page-landscape">
        <div class="landscape-header">
            <div>الاختصاص: {{ $pv->snapshot_data['specialite']['name_ar'] ?? '' }}</div>
            <div>الفوج: {{ $pv->snapshot_data['branch']['name'] ?? '' }}</div>
            <div>تاريخ بداية التكوين: {{ $pv->training_start_date?->format('Y/m/d') }}</div>
        </div>

        <table class="official-table">
            <thead>
                <tr>
                    <th style="width: 35px;">الرقم</th>
                    <th>رقم التسجيل</th>
                    <th>الرقم التعريف الوطني</th>
                    <th>اللقب</th>
                    <th>الاسم</th>
                    <th>تاريخ الميلاد</th>
                    <th>مكان الميلاد</th>
                    <th>المستوى الدراسي</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pv->snapshot_data['trainees'] ?? [] as $t)
                    <tr>
                        <td><strong>{{ $t['index'] }}</strong></td>
                        <td>{{ $t['registration_number'] }}</td>
                        <td>•••• {{ $t['nin_last4'] }}</td>
                        <td><strong>{{ $t['last_name'] }}</strong></td>
                        <td><strong>{{ $t['first_name'] }}</strong></td>
                        <td>{{ $t['birth_date'] }}</td>
                        <td>{{ $t['birth_place'] }}</td>
                        <td>{{ $t['education_level'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 20px;">لا يوجد متربصون مسجلون.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
