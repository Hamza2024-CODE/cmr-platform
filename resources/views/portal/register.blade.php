@extends('layouts.app')

@section('title', 'التسجيل - SAN3A')

@section('styles')
<style>
    .wizard-container { max-width: 900px; margin: 0 auto; }

    .step-progress-bar {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 40px;
    }

    .step-progress-bar::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--san3a-border);
        z-index: 1;
    }

    .step-progress-fill {
        position: absolute;
        top: 20px;
        right: 0;
        height: 3px;
        background: var(--san3a-sky);
        z-index: 2;
        transition: width 0.4s ease;
        width: 0%;
    }

    .step-node {
        position: relative;
        z-index: 3;
        background: var(--san3a-surface);
        border: 2px solid var(--san3a-border);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
        color: var(--san3a-text);
        transition: all 0.3s ease;
    }

    .step-node.active, .step-node.completed {
        background: var(--san3a-blue);
        border-color: var(--san3a-sky);
        color: white;
        box-shadow: var(--san3a-glow);
    }

    .step-label-box {
        text-align: center;
        margin-top: 8px;
        font-size: 12px;
        font-weight: 700;
        color: var(--san3a-text);
    }

    .wizard-step-panel { display: none; }
    .wizard-step-panel.active { display: block; animation: fadeInStep 0.4s ease; }

    @keyframes fadeInStep {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-group-app { margin-bottom: 22px; }
    .form-group-app label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 800;
        font-size: 14px;
        margin-bottom: 8px;
        color: var(--san3a-text);
    }

    .form-control-app {
        width: 100%;
        padding: 14px 18px;
        border-radius: 14px;
        border: 1px solid var(--san3a-border);
        background: var(--san3a-bg);
        color: var(--san3a-text);
        font-size: 15px;
        font-family: inherit;
        transition: all 0.25s ease;
        display: block;
    }

    .form-control-app:focus {
        outline: none;
        border-color: var(--san3a-sky);
        box-shadow: var(--san3a-glow);
        background: var(--san3a-surface);
    }

    .form-row { display: flex; gap: 20px; }
    .form-col { flex: 1; }

    .wizard-nav-btns {
        display: flex;
        justify-content: space-between;
        margin-top: 36px;
        border-top: 1px dashed var(--san3a-border);
        padding-top: 24px;
    }

    .modal-backdrop {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 6, 26, 0.75);
        backdrop-filter: blur(15px);
        z-index: 10000;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-card {
        background: var(--san3a-surface);
        backdrop-filter: blur(25px);
        border: 1px solid var(--san3a-sky);
        border-radius: 24px;
        max-width: 680px;
        width: 100%;
        padding: 32px;
        box-shadow: var(--san3a-glow);
        max-height: 85vh;
        overflow-y: auto;
    }

    @media (max-width: 640px) {
        .form-row { flex-direction: column; gap: 0; }
        .step-label-box { font-size: 10px; }
    }
</style>
@endsection

@section('content')
<div class="wizard-container">
    <div class="apple-card">
        <h2 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); margin-bottom: 24px; text-align: center;">
            استمارة التسجيل الأولي — دورة 2026
        </h2>

        <!-- Step Progress Indicator -->
        <div class="step-progress-bar">
            <div class="step-progress-fill" id="progressFill"></div>

            <div style="text-align: center;">
                <div class="step-node active" id="node-1">01</div>
                <div class="step-label-box">المعلومات الشخصية</div>
            </div>
            <div style="text-align: center;">
                <div class="step-node" id="node-2">02</div>
                <div class="step-label-box">الولاية والتخصص</div>
            </div>
            <div style="text-align: center;">
                <div class="step-node" id="node-3">03</div>
                <div class="step-label-box">التحقق (OTP)</div>
            </div>
            <div style="text-align: center;">
                <div class="step-node" id="node-4">04</div>
                <div class="step-label-box">تأكيد التسجيل</div>
            </div>
            <div style="text-align: center;">
                <div class="step-node" id="node-5">05</div>
                <div class="step-label-box">تم التسجيل</div>
            </div>
        </div>

        <form id="wizardForm" onsubmit="return false;">
            @csrf

            <!-- STEP 01: Personal Information -->
            <div class="wizard-step-panel active" id="stepPanel-1">
                <div class="form-group-app">
                    <label for="nin"><i class="fa-solid fa-fingerprint" style="color: var(--san3a-sky);"></i> رقم التعريف الوطني (NIN) — 18 رقم *</label>
                    <input type="text" id="nin" name="nin" class="form-control-app" maxlength="18" placeholder="100234567890123456" required>
                </div>

                <div class="form-row">
                    <div class="form-col form-group-app">
                        <label for="nom_ar">اللقب (بالعربية) *</label>
                        <input type="text" id="nom_ar" name="nom_ar" class="form-control-app" placeholder="بن علي" required>
                    </div>
                    <div class="form-col form-group-app">
                        <label for="prenom_ar">الاسم (بالعربية) *</label>
                        <input type="text" id="prenom_ar" name="prenom_ar" class="form-control-app" placeholder="محمد" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col form-group-app">
                        <label for="nom_fr">اللقب (بالفرنسية) *</label>
                        <input type="text" id="nom_fr" name="nom_fr" class="form-control-app" placeholder="BENALI" required>
                    </div>
                    <div class="form-col form-group-app">
                        <label for="prenom_fr">الاسم (بالفرنسية) *</label>
                        <input type="text" id="prenom_fr" name="prenom_fr" class="form-control-app" placeholder="MOHAMED" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col form-group-app">
                        <label for="date_of_birth"><i class="fa-solid fa-calendar-days" style="color: var(--san3a-sky);"></i> تاريخ الميلاد *</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-control-app" required>
                    </div>
                    <div class="form-col form-group-app">
                        <label for="gender"><i class="fa-solid fa-venus-mars" style="color: var(--san3a-sky);"></i> الجنس *</label>
                        <select id="gender" name="gender" class="form-control-app" required>
                            <option value="M">ذكر</option>
                            <option value="F">أنثى</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- STEP 02: Wilaya & Specialite -->
            <div class="wizard-step-panel" id="stepPanel-2">
                <div class="form-group-app">
                    <label for="wilaya_id"><i class="fa-solid fa-location-dot" style="color: var(--san3a-sky);"></i> ولاية الإقامة والتكوين *</label>
                    <select id="wilaya_id" name="wilaya_id" class="form-control-app" required>
                        @foreach($wilayas as $w)
                            <option value="{{ $w->id }}">{{ sprintf('%02d', $w->id) }} - {{ $w->name_ar }} ({{ $w->name_fr }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-app">
                    <label for="specialite_id"><i class="fa-solid fa-graduation-cap" style="color: var(--san3a-sky);"></i> التخصص المطلوب *</label>
                    <select id="specialite_id" name="specialite_id" class="form-control-app" required>
                        @foreach($specialites as $s)
                            <option value="{{ $s->id }}" {{ request()->query('specialite_id') == $s->id ? 'selected' : '' }}>{{ $s->code }} — {{ $s->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-col form-group-app">
                        <label for="phone"><i class="fa-solid fa-phone" style="color: var(--san3a-sky);"></i> رقم الهاتف المحمول *</label>
                        <input type="tel" id="phone" name="phone" class="form-control-app" placeholder="0661234567" required>
                    </div>
                    <div class="form-col form-group-app">
                        <label for="email"><i class="fa-solid fa-envelope" style="color: var(--san3a-sky);"></i> البريد الإلكتروني *</label>
                        <input type="email" id="email" name="email" class="form-control-app" placeholder="example@domain.dz" required>
                    </div>
                </div>
            </div>

            <!-- STEP 03: Verification (OTP) -->
            <div class="wizard-step-panel" id="stepPanel-3">
                @if($enableOtp)
                    <div style="background: var(--san3a-sky-soft); padding: 24px; border-radius: 20px; border: 1px dashed var(--san3a-sky); margin-bottom: 24px;">
                        <h3 style="font-size: 18px; font-weight: 800; color: var(--san3a-blue); margin-bottom: 12px;">
                            <i class="fa-solid fa-shield-halved"></i> التحقق الفوري عبر رمز OTP
                        </h3>
                        <p style="font-size: 14px; color: var(--san3a-text); margin-bottom: 18px;">سيتم إرسال رمز تحقق مكون من 6 أرقام إلى رقم الهاتف المزود.</p>

                        <button type="button" id="btnSendOtpWizard" class="btn-apple btn-apple-primary" style="margin-bottom: 16px;">
                            <i class="fa-solid fa-paper-plane"></i> إرسال رمز OTP
                        </button>

                        <div id="otpInputArea" style="display: none;">
                            <input type="text" id="otp_code_val" class="form-control-app" maxlength="6" placeholder="أدخل الرمز المكون من 6 أرقام (123456 للتجربة)" style="margin-bottom: 12px;">
                            <button type="button" id="btnVerifyOtpWizard" class="btn-apple btn-apple-secondary" style="width: 100%;">
                                <i class="fa-solid fa-circle-check"></i> تأكيد الرمز
                            </button>
                        </div>
                        <div id="otpWizardStatus" style="font-size: 14px; font-weight: 700; margin-top: 12px;"></div>
                    </div>
                @else
                    <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; padding: 24px; border-radius: 20px; text-align: center; margin-bottom: 24px;">
                        <div style="font-size: 40px; color: #10b981; margin-bottom: 12px;"><i class="fa-solid fa-circle-check"></i></div>
                        <h3 style="font-size: 18px; font-weight: 900; color: #10b981; margin-bottom: 8px;">التحقق التلقائي مفعل</h3>
                        <p style="font-size: 14px; color: var(--san3a-text);">تم تعطيل خطوة طلب رمز الـ OTP بقرار إداري. يمكنك المتابعة مباشرة لتأكيد التسجيل.</p>
                    </div>
                @endif
            </div>

            <!-- STEP 04: Final Confirmation & Law 18-07 Consent -->
            <div class="wizard-step-panel" id="stepPanel-4">
                <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 16px;">مراجعة والتزام حماية المعطيات</h3>
                <div style="background: var(--san3a-surface); padding: 24px; border-radius: 16px; border: 1px solid var(--san3a-border); font-size: 15px; margin-bottom: 24px;" id="summaryBox">
                </div>

                <!-- Law 18-07 Consent Checkbox -->
                <div style="background: var(--san3a-sky-soft); padding: 18px; border-radius: 14px; border: 1px solid var(--san3a-sky);">
                    <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 700; color: var(--san3a-text);">
                        <input type="checkbox" id="lawConsentCheckbox" style="margin-top: 3px; width: 18px; height: 18px;">
                        <span>
                            أوافق على القواعد المتعلقة بـ 
                            <a href="javascript:void(0)" id="btnOpenLawModal" style="color: var(--san3a-blue); text-decoration: underline;">
                                القانون 18-07 الخاص بحماية المعطيات ذات الطابع الشخصي
                            </a>.
                        </span>
                    </label>
                </div>
            </div>

            <!-- STEP 05: Success Registered -->
            <div class="wizard-step-panel" id="stepPanel-5">
                <div style="text-align: center; padding: 40px 20px;">
                    <div style="width: 90px; height: 90px; background: var(--san3a-sky-soft); color: var(--san3a-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 24px; box-shadow: var(--san3a-glow);">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h3 style="font-size: 28px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 10px;">تم التسجيل بنجاح!</h3>
                    <p style="font-size: 16px; color: var(--san3a-text); margin-bottom: 24px;">تم تسجيل طلبك رسمياً في المنصة الوطنية لدورة 2026. يمكن الاحتفاظ بوصل التسجيل لاستخدامه عند مراجعة مركز التكوين.</p>

                    <div style="background: var(--san3a-sky-soft); padding: 20px; border-radius: 16px; display: inline-block; margin-bottom: 30px;">
                        <span style="font-size: 13px; font-weight: 700; color: #64748b; display: block;">رقم التتبع الوطني الخاص بك</span>
                        <span style="font-size: 24px; font-weight: 900; color: var(--san3a-blue);" id="resTrackingNumber">SAN3A-2026-00-XXXXXX</span>
                    </div>

                    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
                        <a href="" id="btnReceiptLink" target="_blank" class="btn-apple btn-apple-primary" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); padding: 16px 28px; font-size: 16px; font-weight: 800;">
                            <i class="fa-solid fa-file-invoice"></i> عرض وطباعة وصل التسجيل الرسمي
                        </a>
                        <a href="" id="btnTrackLink" class="btn-apple btn-apple-secondary" style="padding: 16px 24px; font-size: 16px; font-weight: 700;">
                            <i class="fa-solid fa-magnifying-glass"></i> تتبع التسجيل
                        </a>
                    </div>
                </div>
            </div>

            <!-- Wizard Navigation Buttons -->
            <div class="wizard-nav-btns" id="wizardNavBtns">
                <button type="button" class="btn-apple btn-apple-secondary" id="btnPrev" style="visibility: hidden;">
                    <i class="fa-solid fa-arrow-right"></i> السابق
                </button>
                <button type="button" class="btn-apple btn-apple-primary" id="btnNext">
                    التالي <i class="fa-solid fa-arrow-left"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Focused Single Error Notification Modal -->
<div class="modal-backdrop" id="singleErrorModal">
    <div class="modal-card" style="max-width: 460px; text-align: center; border-color: #ef4444; padding: 28px;">
        <div style="width: 70px; height: 70px; background: rgba(239, 68, 68, 0.12); color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 34px; margin: 0 auto 16px;">
            <i class="fa-solid fa-circle-exclamation"></i>
        </div>
        <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-text); margin-bottom: 8px;" id="errorModalTitle">تنبيه في البيانات</h3>
        <p style="font-size: 15px; font-weight: 700; color: #ef4444; margin-bottom: 24px; line-height: 1.6;" id="errorModalText">
            يرجى التأكد من تصحيح الحقل المحدّد.
        </p>
        <button type="button" id="btnCloseErrorModal" class="btn-apple btn-apple-primary" style="background: #ef4444; width: 100%; justify-content: center; padding: 14px; font-size: 15px; font-weight: 800;">
            <i class="fa-solid fa-check"></i> حسناً، سأقوم بالتصحيح
        </button>
    </div>
</div>

<!-- Law 18-07 Information Modal -->
<div class="modal-backdrop" id="lawModal">
    <div class="modal-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-blue); display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-shield-halved" style="color: var(--san3a-sky);"></i> حماية المعطيات ذات الطابع الشخصي
            </h3>
            <button type="button" id="btnCloseLawModal" style="background: transparent; border: none; font-size: 22px; cursor: pointer; color: var(--san3a-text);">&times;</button>
        </div>

        <div style="font-size: 14px; font-weight: 700; color: var(--san3a-text);">وثيقة معلومات — القانون 18-07</div>

        <div style="background: var(--san3a-sky-soft); border-radius: 16px; padding: 20px; font-size: 14px; margin: 20px 0; line-height: 1.8;">
            <div style="font-weight: 800; color: var(--san3a-blue); margin-bottom: 12px;">أهم مضامين القانون 18-07</div>
            <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">(هذا المحتوى لتسهيل الفهم ولا يغني عن النص الرسمي).</p>

            <div style="margin-bottom: 14px;">
                <div style="font-weight: 800; color: var(--san3a-blue); margin-bottom: 4px;">• النطاق والأهداف</div>
                <div>يطبّق القانون على معالجة المعطيات ذات الطابع الشخصي التي تقوم بها جهات عمومية أو خاصة عندما تتم المعالجة على التراب الوطني، بما يصون الخصوصية والحريات الأساسية.</div>
            </div>

            <div style="margin-bottom: 14px;">
                <div style="font-weight: 800; color: var(--san3a-blue); margin-bottom: 4px;">• مبادئ المعالجة</div>
                <div>يجب جمع المعطيات لأغراض محددة وصريحة ومشروعة. من المبادئ: المشروعية، النزاهة، الشفافية، تحديد مدة الاحتفاظ، الدقة، السلامة والسرية.</div>
            </div>

            <div style="margin-bottom: 14px;">
                <div style="font-weight: 800; color: var(--san3a-blue); margin-bottom: 4px;">• حقوق الأشخاص المعنيين</div>
                <div>يعترف القانون بحقوق منها: الإعلام، الاطلاع، التصحيح، المسح أو الاعتراض وفق الشروط المنصوص عليها.</div>
            </div>

            <div style="margin-bottom: 14px;">
                <div style="font-weight: 800; color: var(--san3a-blue); margin-bottom: 4px;">• الأمن والجزاءات</div>
                <div>على مسؤول المعالجة اتخاذ تدابير تقنية وتنظيمية ملائمة. قد تُوقَع جزاءات في حال مخالفة الالتزامات القانونية.</div>
            </div>

            <div style="margin-top: 16px; font-weight: 700;">
                للاطلاع على النص الرسمي: <strong>السلطة الوطنية لحماية المعطيات ذات الطابع الشخصي (ANPDP)</strong>
            </div>
        </div>

        <button type="button" id="btnAcceptLawInModal" class="btn-apple btn-apple-primary" style="width: 100%; padding: 14px;">
            <i class="fa-solid fa-check"></i> أوافق على القواعد المتعلقة بـ القانون 18-07 الخاص بحماية المعطيات ذات الطابع الشخصي.
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const enableOtp = {{ $enableOtp ? 'true' : 'false' }};
    let currentStep = 1;
    const totalSteps = 5;
    let isOtpVerified = !enableOtp;

    const btnNext = document.getElementById('btnNext');
    const btnPrev = document.getElementById('btnPrev');
    const progressFill = document.getElementById('progressFill');
    const navBtns = document.getElementById('wizardNavBtns');

    const lawModal = document.getElementById('lawModal');
    const btnOpenLawModal = document.getElementById('btnOpenLawModal');
    const btnCloseLawModal = document.getElementById('btnCloseLawModal');
    const btnAcceptLawInModal = document.getElementById('btnAcceptLawInModal');
    const lawConsentCheckbox = document.getElementById('lawConsentCheckbox');

    btnOpenLawModal.addEventListener('click', () => lawModal.style.display = 'flex');
    btnCloseLawModal.addEventListener('click', () => lawModal.style.display = 'none');
    btnAcceptLawInModal.addEventListener('click', () => {
        lawConsentCheckbox.checked = true;
        lawModal.style.display = 'none';
    });

    function showSingleError(msg, targetId = null) {
        let cleanMsg = String(msg).replace(/^خطأ:\s*/, '').replace(/^Error:\s*/, '');
        document.getElementById('errorModalText').innerText = cleanMsg;
        const modal = document.getElementById('singleErrorModal');
        modal.style.display = 'flex';

        if (targetId) {
            const el = document.getElementById(targetId);
            if (el) {
                el.style.borderColor = '#ef4444';
                el.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.2)';
                el.focus();

                const clearErr = () => {
                    el.style.borderColor = '';
                    el.style.boxShadow = '';
                    el.removeEventListener('input', clearErr);
                    el.removeEventListener('change', clearErr);
                };
                el.addEventListener('input', clearErr);
                el.addEventListener('change', clearErr);
            }
        }
    }

    document.getElementById('btnCloseErrorModal').addEventListener('click', () => {
        document.getElementById('singleErrorModal').style.display = 'none';
    });

    btnPrev.addEventListener('click', () => {
        if (currentStep === 4 && !enableOtp) {
            currentStep = 2;
        } else if (currentStep > 1) {
            currentStep--;
        }
        updateStepUI();
    });

    function updateStepUI() {
        document.querySelectorAll('.wizard-step-panel').forEach(panel => panel.classList.remove('active'));
        document.getElementById(`stepPanel-${currentStep}`).classList.add('active');

        for (let i = 1; i <= 5; i++) {
            const node = document.getElementById(`node-${i}`);
            if (i <= currentStep) node.classList.add('active');
            else node.classList.remove('active');
        }

        const fillPercent = ((currentStep - 1) / (totalSteps - 1)) * 100;
        progressFill.style.width = `${fillPercent}%`;

        btnPrev.style.visibility = currentStep === 1 || currentStep === 5 ? 'hidden' : 'visible';

        if (currentStep === 4) {
            btnNext.innerHTML = 'ابدأ رحلتك الآن <i class="fa-solid fa-arrow-left"></i>';
        } else if (currentStep === 5) {
            navBtns.style.display = 'none';
        } else {
            btnNext.innerHTML = 'التالي <i class="fa-solid fa-arrow-left"></i>';
        }

        if (currentStep === 4) {
            document.getElementById('summaryBox').innerHTML = `
                <div style="margin-bottom: 8px;"><strong>NIN:</strong> ${document.getElementById('nin').value}</div>
                <div style="margin-bottom: 8px;"><strong>الاسم واللقب:</strong> ${document.getElementById('nom_ar').value} ${document.getElementById('prenom_ar').value}</div>
                <div style="margin-bottom: 8px;"><strong>رقم الهاتف:</strong> ${document.getElementById('phone').value}</div>
                <div><strong>البريد الإلكتروني:</strong> ${document.getElementById('email').value}</div>
            `;
        }
    }

    btnNext.addEventListener('click', async () => {
        if (currentStep === 1) {
            const nin = document.getElementById('nin').value.trim();
            const nomAr = document.getElementById('nom_ar').value.trim();
            const prenomAr = document.getElementById('prenom_ar').value.trim();
            const nomFr = document.getElementById('nom_fr').value.trim();
            const prenomFr = document.getElementById('prenom_fr').value.trim();
            const dob = document.getElementById('date_of_birth').value;

            if (!nin) {
                showSingleError('يرجى أدخال رقم التعريف الوطني (NIN)', 'nin');
                return;
            }
            if (nin.length !== 18 || !/^\d+$/.test(nin)) {
                showSingleError('رقم التعريف الوطني (NIN) يجب أن يتكون من 18 رقماً بالضبط', 'nin');
                return;
            }
            if (!nomAr) {
                showSingleError('يرجى كتابة اللقب باللغة العربية', 'nom_ar');
                return;
            }
            if (!prenomAr) {
                showSingleError('يرجى كتابة الاسم باللغة العربية', 'prenom_ar');
                return;
            }
            if (!nomFr) {
                showSingleError('يرجى كتابة اللقب باللغة الفرنسية', 'nom_fr');
                return;
            }
            if (!prenomFr) {
                showSingleError('يرجى كتابة الاسم باللغة الفرنسية', 'prenom_fr');
                return;
            }
            if (!dob) {
                showSingleError('يرجى تحديد تاريخ الميلاد', 'date_of_birth');
                return;
            }
            const birthDate = new Date(dob);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            if (age > 26) {
                showSingleError(`عذراً، لا يمكن التسجيل لمن تجاوز عمرهم 26 سنة (عمرك الحالي: ${age} سنة). تم رفض الطلب أوتوماتيكياً وفقاً للتنظيم المعمول به.`, 'date_of_birth');
                return;
            }
            currentStep++;
        } else if (currentStep === 2) {
            const wilayaId = document.getElementById('wilaya_id').value;
            const specId = document.getElementById('specialite_id').value;
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();

            if (!wilayaId) {
                showSingleError('يرجى اختيار ولاية الإقامة والتكوين', 'wilaya_id');
                return;
            }
            if (!specId) {
                showSingleError('يرجى اختيار التخصص المطلوب', 'specialite_id');
                return;
            }
            if (!phone) {
                showSingleError('يرجى كتابة رقم الهاتف المحمول', 'phone');
                return;
            }
            const cleanPhone = phone.replace(/[^0-9]/g, '');
            if (cleanPhone.length < 9 || cleanPhone.length > 13) {
                showSingleError('رقم الهاتف المحمول غير صحيح (مثال: 0661234567)', 'phone');
                return;
            }
            if (!email) {
                showSingleError('يرجى كتابة البريد الإلكتروني', 'email');
                return;
            }
            if (!email.includes('@') || !email.includes('.')) {
                showSingleError('البريد الإلكتروني غير صحيح (مثال: name@domain.dz)', 'email');
                return;
            }
            currentStep = enableOtp ? 3 : 4;
        } else if (currentStep === 3) {
            if (!isOtpVerified && enableOtp) {
                showSingleError('يرجى التحقق من رمز OTP أولاً قبل الانتقال للخطوة التالية');
                return;
            }
            currentStep++;
        } else if (currentStep === 4) {
            if (!lawConsentCheckbox.checked) {
                showSingleError('يرجى التحديد والموافقة على القواعد المتعلقة بالقانون 18-07 لحماية المعطيات الشخصية للمتابعة.');
                return;
            }

            btnNext.disabled = true;
            btnNext.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري إرسال الطلب...';

            const payload = {
                nin: document.getElementById('nin').value.trim(),
                nom_ar: document.getElementById('nom_ar').value.trim(),
                prenom_ar: document.getElementById('prenom_ar').value.trim(),
                nom_fr: document.getElementById('nom_fr').value.trim(),
                prenom_fr: document.getElementById('prenom_fr').value.trim(),
                date_of_birth: document.getElementById('date_of_birth').value,
                gender: document.getElementById('gender').value,
                phone: document.getElementById('phone').value.trim(),
                email: document.getElementById('email').value.trim(),
                wilaya_id: document.getElementById('wilaya_id').value,
                specialite_id: document.getElementById('specialite_id').value,
            };

            try {
                const res = await fetch('/api/v1/applications/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok) {
                    document.getElementById('resTrackingNumber').innerText = data.data.tracking_number;
                    document.getElementById('btnTrackLink').href = `/track?tracking_number=${data.data.tracking_number}`;
                    document.getElementById('btnReceiptLink').href = `/receipt/${data.data.tracking_number}`;
                    currentStep = 5;
                    updateStepUI();
                } else {
                    let errorMsg = data.message || 'حدث خطأ غير متوقع أثناء إرسال طلب التسجيل';
                    let focusField = null;

                    if (data.errors && typeof data.errors === 'object') {
                        const keys = Object.keys(data.errors);
                        if (keys.length > 0) {
                            focusField = keys[0];
                            errorMsg = data.errors[focusField][0];
                        }
                    }

                    showSingleError(errorMsg, focusField);
                    btnNext.disabled = false;
                    btnNext.innerHTML = 'ابدأ رحلتك الآن <i class="fa-solid fa-arrow-left"></i>';
                }
            } catch (e) {
                showSingleError('حدث خطأ في الاتصال بالخادم. يرجى المحاولة لاحقاً.');
                btnNext.disabled = false;
                btnNext.innerHTML = 'ابدأ رحلتك الآن <i class="fa-solid fa-arrow-left"></i>';
            }
            return;
        }

        updateStepUI();
    });
</script>
@endsection
