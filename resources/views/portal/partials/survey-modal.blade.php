<!-- SAN3A macOS Sonoma / VisionOS Gamified Challenge Survey Modal -->
<style>
.san3a-survey-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.82);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    z-index: 99999;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: clamp(8px, 2vh, 24px) 12px;
    overflow-y: auto;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.35s ease, visibility 0.35s ease;
    direction: rtl;
    font-family: 'Cairo', 'Readex Pro', sans-serif;
}

.san3a-survey-overlay.active {
    opacity: 1;
    visibility: visible;
}

.san3a-survey-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(30px);
    -webkit-backdrop-filter: blur(30px);
    border: 1.5px solid rgba(56, 189, 248, 0.35);
    border-radius: 26px;
    width: 100%;
    max-width: 820px;
    max-height: calc(100vh - 24px);
    margin: auto;
    box-shadow: 0 30px 70px -15px rgba(15, 23, 42, 0.45), 0 0 40px rgba(56, 189, 248, 0.2);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
    transform: scale(0.96) translateY(12px);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}

.san3a-survey-overlay.active .san3a-survey-card {
    transform: scale(1) translateY(0);
}

/* Header */
.sv-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%);
    padding: 22px 28px 18px;
    color: #ffffff;
    position: relative;
    border-top-left-radius: 24px;
    border-top-right-radius: 24px;
    overflow: hidden;
    flex-shrink: 0;
}

.sv-header::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, #38bdf8, #1d4ed8, #38bdf8);
}

.sv-header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}

.sv-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(56, 189, 248, 0.2);
    border: 1px solid rgba(56, 189, 248, 0.4);
    color: #38bdf8;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 800;
}

.sv-close-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.25s ease;
}

.sv-close-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.sv-title {
    font-size: clamp(20px, 3vw, 24px);
    font-weight: 900;
    color: #ffffff;
    margin-bottom: 6px;
}

.sv-subtitle {
    font-size: 13.5px;
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
}

/* 5-Step Animated Progress Bar */
.sv-progress-bar-wrap {
    background: #f8fafc;
    padding: 16px 32px;
    border-bottom: 1px solid #e2e8f0;
}

.sv-progress-steps {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.sv-progress-line-track {
    position: absolute;
    top: 50%;
    left: 40px;
    right: 40px;
    height: 4px;
    background: #e2e8f0;
    transform: translateY(-50%);
    z-index: 1;
}

.sv-progress-line-fill {
    height: 100%;
    background: linear-gradient(90deg, #1d4ed8, #38bdf8);
    width: 0%;
    transition: width 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.sv-step-node {
    position: relative;
    z-index: 2;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    color: #64748b;
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: 13px;
    transition: all 0.35s ease;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    cursor: pointer;
}

.sv-step-node.active {
    background: #1d4ed8;
    border-color: #38bdf8;
    color: #ffffff;
    box-shadow: 0 0 20px rgba(56, 189, 248, 0.4);
    transform: scale(1.12);
}

.sv-step-node.completed {
    background: #0f172a;
    border-color: #1d4ed8;
    color: #38bdf8;
}

.sv-step-label {
    position: absolute;
    top: 50px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    color: #64748b;
}

.sv-step-node.active .sv-step-label {
    color: #1d4ed8;
}

/* Body Content */
.sv-body {
    padding: 24px 28px;
    flex: 1 1 auto;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
}

.sv-step-panel {
    display: none;
    animation: fadeInStep 0.4s ease forwards;
}

.sv-step-panel.active {
    display: block;
}

@keyframes fadeInStep {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}

.sv-panel-heading {
    margin-bottom: 24px;
}

.sv-panel-heading h3 {
    font-size: 19px;
    font-weight: 900;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 10px;
}

.sv-panel-heading p {
    font-size: 13px;
    color: #64748b;
    margin-top: 4px;
}

/* Grid Cards Selection */
.sv-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 14px;
    margin-bottom: 24px;
}

.sv-choice-card {
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 18px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
}

.sv-choice-card:hover {
    border-color: #38bdf8;
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(56, 189, 248, 0.15);
}

.sv-choice-card.selected {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border-color: #1d4ed8;
    box-shadow: 0 8px 24px rgba(29, 78, 216, 0.2);
}

.sv-choice-card.selected .sv-card-icon {
    background: #1d4ed8;
    color: #ffffff;
}

.sv-card-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: #f1f5f9;
    color: #1d4ed8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.sv-card-label {
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.3;
}

/* 1 to 5 Rating Card Item */
.sv-rating-item {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 20px;
    padding: 20px 22px;
    margin-bottom: 16px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
}

.sv-rating-title {
    font-size: 14.5px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sv-rating-cards-row {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
}

.sv-rate-card {
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    padding: 12px 6px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
}

.sv-rate-card:hover {
    border-color: #38bdf8;
    background: #eff6ff;
    transform: translateY(-2px);
}

.sv-rate-card.selected {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
    border-color: #38bdf8;
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(56, 189, 248, 0.35);
    transform: scale(1.05);
}

.sv-rate-num {
    font-size: 18px;
    font-weight: 900;
    line-height: 1;
}

.sv-rate-desc {
    font-size: 10.5px;
    font-weight: 700;
    margin-top: 4px;
    color: #64748b;
}

.sv-rate-card.selected .sv-rate-desc {
    color: #38bdf8;
}

/* 0 to 10 Scale */
.sv-scale-10-row {
    display: grid;
    grid-template-columns: repeat(11, 1fr);
    gap: 6px;
    margin-bottom: 24px;
}

.sv-scale-btn {
    aspect-ratio: 1;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    background: #ffffff;
    font-weight: 900;
    font-size: 15px;
    color: #0f172a;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.25s ease;
}

.sv-scale-btn:hover {
    border-color: #38bdf8;
    background: #eff6ff;
    transform: translateY(-2px);
}

.sv-scale-btn.selected {
    background: #1d4ed8;
    border-color: #38bdf8;
    color: #ffffff;
    box-shadow: 0 0 16px rgba(56, 189, 248, 0.4);
    transform: scale(1.1);
}

/* Textareas & Inputs */
.sv-form-group {
    margin-bottom: 18px;
}

.sv-form-label {
    display: block;
    font-size: 13px;
    font-weight: 800;
    color: #334155;
    margin-bottom: 6px;
}

.sv-form-control {
    width: 100%;
    padding: 12px 16px;
    border-radius: 14px;
    border: 1.5px solid #cbd5e1;
    font-size: 14px;
    font-family: inherit;
    color: #0f172a;
    background: #ffffff;
    transition: all 0.25s ease;
    outline: none;
}

.sv-form-control:focus {
    border-color: #1d4ed8;
    box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12);
}

.sv-textarea-wrap {
    position: relative;
}

.sv-counter {
    position: absolute;
    bottom: 8px;
    left: 12px;
    font-size: 11px;
    font-weight: 700;
    color: #94a3b8;
}

/* Footer Navigation */
.sv-footer {
    padding: 16px 28px 20px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    border-bottom-left-radius: 24px;
    border-bottom-right-radius: 24px;
    flex-shrink: 0;
}

.btn-sv-prev {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    background: #ffffff;
    border: 1.5px solid #bfdbfe;
    color: #1d4ed8;
    transition: all 0.25s ease;
}

.btn-sv-prev:hover {
    background: #eff6ff;
    transform: translateY(-2px);
}

.btn-sv-next {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 32px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
    border: none;
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(29, 78, 216, 0.35);
    transition: all 0.25s ease;
}

.btn-sv-next:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(29, 78, 216, 0.45);
}

.btn-sv-next i {
    transition: transform 0.25s ease;
}

.btn-sv-next:hover i {
    transform: translateX(-4px);
}

/* Toast Message */
.sv-toast {
    position: fixed;
    bottom: 24px;
    right: 50%;
    transform: translateX(50%) translateY(40px);
    background: #0f172a;
    color: #38bdf8;
    border: 1px solid #38bdf8;
    padding: 12px 24px;
    border-radius: 16px;
    font-size: 13.5px;
    font-weight: 800;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    z-index: 100000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    align-items: center;
    gap: 10px;
}

.sv-toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateX(50%) translateY(0);
}

/* Success Screen */
.sv-success-panel {
    text-align: center;
    padding: 40px 20px;
}

.sv-success-icon-box {
    width: 86px;
    height: 86px;
    border-radius: 28px;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border: 2px solid #38bdf8;
    color: #1d4ed8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 42px;
    margin: 0 auto 24px;
    box-shadow: 0 12px 30px rgba(56, 189, 248, 0.3);
    animation: successPulse 2s infinite ease-in-out;
}

@keyframes successPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.06); }
}

@media (max-width: 640px) {
    .san3a-survey-overlay { padding: 8px; }
    .san3a-survey-card { border-radius: 20px; max-height: 96vh; }
    .sv-header { padding: 14px 16px 12px; border-top-left-radius: 18px; border-top-right-radius: 18px; }
    .sv-header-top { margin-bottom: 6px; }
    .sv-badge { font-size: 11px; padding: 4px 10px; }
    .sv-close-btn { width: 30px; height: 30px; font-size: 13px; }
    .sv-title { font-size: 15px; margin-bottom: 2px; }
    .sv-subtitle { font-size: 11px; }
    .sv-progress-bar-wrap { padding: 10px 14px; }
    .sv-progress-line-track { left: 20px; right: 20px; }
    .sv-step-node { width: 34px; height: 34px; font-size: 11px; border-radius: 10px; }
    .sv-body { padding: 16px 14px; }
    .sv-panel-heading { margin-bottom: 16px; }
    .sv-panel-heading h3 { font-size: 15px; gap: 6px; }
    .sv-panel-heading p { font-size: 11.5px; }
    .sv-cards-grid { grid-template-columns: 1fr; gap: 10px; }
    .sv-choice-card { padding: 12px 14px; border-radius: 14px; }
    .sv-card-icon { width: 36px; height: 36px; font-size: 15px; border-radius: 10px; }
    .sv-card-label { font-size: 13px; }
    .sv-rating-item { padding: 14px; border-radius: 16px; margin-bottom: 12px; }
    .sv-rating-title { font-size: 13px; margin-bottom: 10px; }
    .sv-rating-cards-row { grid-template-columns: repeat(5, 1fr); gap: 4px; }
    .sv-rate-card { padding: 8px 2px; border-radius: 10px; }
    .sv-rate-num { font-size: 15px; }
    .sv-rate-desc { font-size: 9.5px; }
    .sv-scale-10-row { grid-template-columns: repeat(6, 1fr); gap: 4px; }
    .sv-scale-btn { font-size: 13px; border-radius: 8px; }
    .sv-footer { padding: 12px 16px 16px; border-bottom-left-radius: 18px; border-bottom-right-radius: 18px; }
    .btn-sv-prev { padding: 10px 16px; font-size: 12px; border-radius: 12px; }
    .btn-sv-next { padding: 10px 20px; font-size: 12.5px; border-radius: 12px; }
}
</style>

<div class="san3a-survey-overlay" id="san3aSurveyModalOverlay">
    <div class="san3a-survey-card">
        <!-- Header -->
        <div class="sv-header">
            <div class="sv-header-top">
                <span class="sv-badge"><i class="fa-solid fa-gamepad"></i> تحدي تقييم تجربة صنعة 2026</span>
                <button type="button" class="sv-close-btn" onclick="closeSan3aSurveyModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="sv-title">شاركنا رأيك واصنع التغيير في التكوين المهني</div>
            <div class="sv-subtitle">إجابتك ساهمت وتساهم في تطوير وتحديث ورشات وبرامج التكوين الوطنية</div>
        </div>

        <!-- 5-Step Progress Bar -->
        <div class="sv-progress-bar-wrap">
            <div class="sv-progress-steps">
                <div class="sv-progress-line-track">
                    <div class="sv-progress-line-fill" id="svProgressLine"></div>
                </div>

                <div class="sv-step-node active" id="svStepNode1" onclick="jumpToSurveyStep(1)">
                    01
                </div>
                <div class="sv-step-node" id="svStepNode2" onclick="jumpToSurveyStep(2)">
                    02
                </div>
                <div class="sv-step-node" id="svStepNode3" onclick="jumpToSurveyStep(3)">
                    03
                </div>
                <div class="sv-step-node" id="svStepNode4" onclick="jumpToSurveyStep(4)">
                    04
                </div>
                <div class="sv-step-node" id="svStepNode5" onclick="jumpToSurveyStep(5)">
                    05
                </div>
            </div>
        </div>

        <!-- Form Body -->
        <div class="sv-body">
            <form id="san3aSurveyForm">
                @csrf
                <input type="hidden" name="idempotency_key" id="svIdempotencyKey">
                <input type="hidden" name="completion_time_seconds" id="svCompletionTimeSeconds" value="0">

                <!-- STEP 1: General Info -->
                <div class="sv-step-panel active" id="svPanel1">
                    <div class="sv-panel-heading">
                        <h3><i class="fa-solid fa-user-gear" style="color: #1d4ed8;"></i> 01. معلومات عامة حول المشارك</h3>
                        <p>يرجى تحديد معلوماتك الأساسية لبدء التحدي والتقييم</p>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">الجنس *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectCardOption('gender', 'M', this)">
                                <div class="sv-card-icon"><i class="fa-solid fa-mars"></i></div>
                                <div class="sv-card-label">ذكر</div>
                            </div>
                            <div class="sv-choice-card" onclick="selectCardOption('gender', 'F', this)">
                                <div class="sv-card-icon"><div class="sv-card-icon"><i class="fa-solid fa-venus"></i></div></div>
                                <div class="sv-card-label">أنثى</div>
                            </div>
                        </div>
                        <input type="hidden" name="gender" id="inp_gender" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">مكان الإقامة - الولاية *</label>
                        <select name="wilaya_id" id="inp_wilaya_id" class="sv-form-control" required onchange="saveSurveyField('wilaya_id', this.value)">
                            <option value="">– اختر الولاية –</option>
                            @foreach(\App\Models\Wilaya::orderBy('id')->get() as $w)
                                <option value="{{ $w->id }}">{{ $w->id < 10 ? '0'.$w->id : $w->id }} - {{ $w->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">التخصص التكويني *</label>
                        <select name="specialite_name" id="inp_specialite_name" class="sv-form-control" required onchange="saveSurveyField('specialite_name', this.value)">
                            <option value="">– اختر التخصص –</option>
                            @foreach(\App\Models\Specialite::orderBy('name_ar')->get() as $sp)
                                <option value="{{ $sp->name_ar }}">{{ $sp->name_ar }} ({{ $sp->code }})</option>
                            @endforeach
                            <option value="تخصص آخر">تخصص آخر غير مدرج</option>
                        </select>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">الفئة العمرية *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectCardOption('age_group', '15-18', this)"><div class="sv-card-icon"><i class="fa-solid fa-child"></i></div><div class="sv-card-label">15 - 18 سنة</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('age_group', '19-25', this)"><div class="sv-card-icon"><i class="fa-solid fa-user-graduate"></i></div><div class="sv-card-label">19 - 25 سنة</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('age_group', '26-35', this)"><div class="sv-card-icon"><i class="fa-solid fa-user-tie"></i></div><div class="sv-card-label">26 - 35 سنة</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('age_group', '36+', this)"><div class="sv-card-icon"><i class="fa-solid fa-user-clock"></i></div><div class="sv-card-label">أكثر من 35 سنة</div></div>
                        </div>
                        <input type="hidden" name="age_group" id="inp_age_group" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">الوضعية الحالية *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectCardOption('current_status', 'student', this)"><div class="sv-card-icon"><i class="fa-solid fa-book-open"></i></div><div class="sv-card-label">تلميذ / طالب</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('current_status', 'job_seeker', this)"><div class="sv-card-icon"><i class="fa-solid fa-magnifying-glass"></i></div><div class="sv-card-label">طالب شغل / بطال</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('current_status', 'employed', this)"><div class="sv-card-icon"><i class="fa-solid fa-briefcase"></i></div><div class="sv-card-label">عامل / موظف</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('current_status', 'freelancer', this)"><div class="sv-card-icon"><i class="fa-solid fa-hammer"></i></div><div class="sv-card-label">حرفي / عمل حر</div></div>
                        </div>
                        <input type="hidden" name="current_status" id="inp_current_status" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">المستوى الدراسي *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectCardOption('education_level', 'primary', this)"><div class="sv-card-icon"><i class="fa-solid fa-school"></i></div><div class="sv-card-label">ابتدائي / متوسط</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('education_level', 'secondary', this)"><div class="sv-card-icon"><i class="fa-solid fa-building-columns"></i></div><div class="sv-card-label">ثانوي</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('education_level', 'university', this)"><div class="sv-card-icon"><i class="fa-solid fa-user-graduate"></i></div><div class="sv-card-label">جامعي / معهد</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('education_level', 'none', this)"><div class="sv-card-icon"><i class="fa-solid fa-certificate"></i></div><div class="sv-card-label">بدون مستوى مؤهل</div></div>
                        </div>
                        <input type="hidden" name="education_level" id="inp_education_level" required>
                    </div>
                </div>

                <!-- STEP 2: Referral Source -->
                <div class="sv-step-panel" id="svPanel2">
                    <div class="sv-panel-heading">
                        <h3><i class="fa-solid fa-bullhorn" style="color: #1d4ed8;"></i> 02. كيف تعرفت على برنامج صنعة؟</h3>
                        <p>اختر القناة الأساسية التي اكتشفت منها منصة وبرنامج صنعة الوطنية</p>
                    </div>

                    <div class="sv-cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
                        <div class="sv-choice-card" onclick="selectCardOption('referral_source', 'family_friends', this)"><div class="sv-card-icon"><i class="fa-solid fa-users"></i></div><div class="sv-card-label">الأهل أو الأصدقاء</div></div>
                        <div class="sv-choice-card" onclick="selectCardOption('referral_source', 'institution', this)"><div class="sv-card-icon"><i class="fa-solid fa-building-columns"></i></div><div class="sv-card-label">مؤسسة التكوين المهني</div></div>
                        <div class="sv-choice-card" onclick="selectCardOption('referral_source', 'social_media', this)"><div class="sv-card-icon"><i class="fa-solid fa-share-nodes"></i></div><div class="sv-card-label">منصات التواصل الاجتماعي</div></div>
                        <div class="sv-choice-card" onclick="selectCardOption('referral_source', 'media', this)"><div class="sv-card-icon"><i class="fa-solid fa-newspaper"></i></div><div class="sv-card-label">وسائل الإعلام والصحافة</div></div>
                        <div class="sv-choice-card" onclick="selectCardOption('referral_source', 'other', this)"><div class="sv-card-icon"><i class="fa-solid fa-ellipsis"></i></div><div class="sv-card-label">طريقة أخرى</div></div>
                    </div>
                    <input type="hidden" name="referral_source" id="inp_referral_source" required>
                </div>

                <!-- STEP 3: Ratings 1 to 5 -->
                <div class="sv-step-panel" id="svPanel3">
                    <div class="sv-panel-heading">
                        <h3><i class="fa-solid fa-star-half-stroke" style="color: #1d4ed8;"></i> 03. تقييم التكوين المهني والتأطير</h3>
                        <p>قيم المعايير التالية من 1 (ضعيف جداً) إلى 5 (ممتاز)</p>
                    </div>

                    @php
                        $ratingsList = [
                            'rating_content'                => 'تقييم محتوى التكوين والبرنامج',
                            'rating_instructor_tech'        => 'الكفاءة التقنية للمكوِّن والمؤطر',
                            'rating_knowledge_transfer'    => 'قدرة المكوِّن على نقل المعارف والتطبيق',
                            'rating_time_punctuality'       => 'احترام الوقت والبرنامج الزمني',
                            'rating_equipment_status'       => 'حالة التجهيزات والورشات',
                            'rating_equipment_suitability'  => 'مناسبة التجهيزات لمتطلبات التخصص',
                            'rating_safety'                 => 'الأمن والسلامة داخل المؤسسة والورشة',
                            'rating_raw_materials'          => 'توفر المواد الأولية والمستلزمات',
                            'rating_duration'               => 'مناسبة مدة التكوين والتربص',
                        ];
                    @endphp

                    @foreach($ratingsList as $rk => $rtitle)
                        <div class="sv-rating-item">
                            <div class="sv-rating-title"><i class="fa-solid fa-circle-check" style="color: #38bdf8;"></i> {{ $rtitle }} *</div>
                            <div class="sv-rating-cards-row">
                                @foreach([1 => 'ضعيف جداً', 2 => 'ضعيف', 3 => 'متوسط', 4 => 'جيد', 5 => 'ممتاز'] as $num => $desc)
                                    <div class="sv-rate-card" onclick="selectRateCard('{{ $rk }}', {{ $num }}, this)">
                                        <div class="sv-rate-num">{{ $num }}</div>
                                        <div class="sv-rate-desc">{{ $desc }}</div>
                                    </div>
                                @endforeach
                            </div>
                            <input type="hidden" name="ratings[{{ $rk }}]" id="inp_{{ $rk }}" required>
                        </div>
                    @endforeach
                </div>

                <!-- STEP 4: Impact & Results -->
                <div class="sv-step-panel" id="svPanel4">
                    <div class="sv-panel-heading">
                        <h3><i class="fa-solid fa-chart-line" style="color: #1d4ed8;"></i> 04. الأثر والنتائج المستقبليّة</h3>
                        <p>ما هو مدى تأثير هذا التكوين على مساركم المهني ومستقبلكم؟</p>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">مدى الاستفادة المباشرة من التكوين *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_benefit', 'high', this)"><div class="sv-card-icon"><i class="fa-solid fa-circle-check"></i></div><div class="sv-card-label">استفادة عالية جداً</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_benefit', 'medium', this)"><div class="sv-card-icon"><i class="fa-solid fa-circle-dot"></i></div><div class="sv-card-label">استفادة متوسطة</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_benefit', 'low', this)"><div class="sv-card-icon"><i class="fa-solid fa-circle-minus"></i></div><div class="sv-card-label">استفادة محدودة</div></div>
                        </div>
                        <input type="hidden" name="impact_answers[impact_benefit]" id="inp_impact_benefit" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">هل المهنة توفر فرص عمل مستدامة؟ *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_sustainable_job', 'yes', this)"><div class="sv-card-icon"><i class="fa-solid fa-briefcase"></i></div><div class="sv-card-label">نعم، فرص واعدة جداً</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_sustainable_job', 'maybe', this)"><div class="sv-card-icon"><i class="fa-solid fa-location-dot"></i></div><div class="sv-card-label">فرص متوسطة / حسب المنطقة</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_sustainable_job', 'no', this)"><div class="sv-card-icon"><i class="fa-solid fa-triangle-exclamation"></i></div><div class="sv-card-label">فرص محدودة</div></div>
                        </div>
                        <input type="hidden" name="impact_answers[impact_sustainable_job]" id="inp_impact_sustainable_job" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">هل تفكر في متابعة تكوين أعمق لاحقاً؟ *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_further_training', 'yes', this)"><div class="sv-card-icon"><i class="fa-solid fa-graduation-cap"></i></div><div class="sv-card-label">نعم، بالتأكيد</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_further_training', 'maybe', this)"><div class="sv-card-icon"><i class="fa-solid fa-clock"></i></div><div class="sv-card-label">ربما في المستقبل</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_further_training', 'no', this)"><div class="sv-card-icon"><i class="fa-solid fa-circle-xmark"></i></div><div class="sv-card-label">لا، أكتفي بهذا القدر</div></div>
                        </div>
                        <input type="hidden" name="impact_answers[impact_further_training]" id="inp_impact_further_training" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">هل بدأت نشاطاً اقتصادياً أو مشروعاً خاصاً؟ *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_started_business', 'started', this)"><div class="sv-card-icon"><i class="fa-solid fa-rocket"></i></div><div class="sv-card-label">بدأت بالفعل مشروعاً</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_started_business', 'planning', this)"><div class="sv-card-icon"><i class="fa-solid fa-lightbulb"></i></div><div class="sv-card-label">أخطط للبدء قريباً</div></div>
                            <div class="sv-choice-card" onclick="selectImpactOption('impact_started_business', 'not_yet', this)"><div class="sv-card-icon"><i class="fa-solid fa-pause"></i></div><div class="sv-card-label">لم أبدأ بعد</div></div>
                        </div>
                        <input type="hidden" name="impact_answers[impact_started_business]" id="inp_impact_started_business" required>
                    </div>
                </div>

                <!-- STEP 5: Overall Rating & Suggestions -->
                <div class="sv-step-panel" id="svPanel5">
                    <div class="sv-panel-heading">
                        <h3><i class="fa-solid fa-trophy" style="color: #1d4ed8;"></i> 05. التقييم العام والاقتراحات</h3>
                        <p>ضع تقييمك الإجمالي النهائي واكتب ملاحظاتك القيمة للتحسين</p>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">التقييم الإجمالي للبرنامج (من 0 إلى 10) *</label>
                        <div class="sv-scale-10-row">
                            @for($i = 0; $i <= 10; $i++)
                                <div class="sv-scale-btn" onclick="selectScale10({{ $i }}, this)">{{ $i }}</div>
                            @endfor
                        </div>
                        <input type="hidden" name="overall_score" id="inp_overall_score" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">هل توصي زملائك بالالتحاق ببرنامج صنعة؟ *</label>
                        <div class="sv-cards-grid">
                            <div class="sv-choice-card" onclick="selectCardOption('recommend', 'yes', this)"><div class="sv-card-icon"><i class="fa-solid fa-thumbs-up"></i></div><div class="sv-card-label">نعم، أوصي به بشدة</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('recommend', 'maybe', this)"><div class="sv-card-icon"><i class="fa-solid fa-hand-shake"></i></div><div class="sv-card-label">ربما / حسب التخصص</div></div>
                            <div class="sv-choice-card" onclick="selectCardOption('recommend', 'no', this)"><div class="sv-card-icon"><i class="fa-solid fa-thumbs-down"></i></div><div class="sv-card-label">لا أوصي به</div></div>
                        </div>
                        <input type="hidden" name="recommend" id="inp_recommend" required>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">الفترة المقترحة للدورات المقبلة</label>
                        <input type="text" name="suggested_period" class="sv-form-control" placeholder="مثال: دورة أكتوبر، دورة فيفري..." maxlength="100">
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">النقطة الأكثر إيجابية في التكوين</label>
                        <div class="sv-textarea-wrap">
                            <textarea name="positive_notes" class="sv-form-control" rows="2" maxlength="1000" placeholder="ما الذي أعجبك أكثر في التكوين؟" oninput="updateTextCounter(this, 'cnt_pos')"></textarea>
                            <span class="sv-counter" id="cnt_pos">0 / 1000</span>
                        </div>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">النقطة التي تستوجب التحسين والتطوير</label>
                        <div class="sv-textarea-wrap">
                            <textarea name="improvement_notes" class="sv-form-control" rows="2" maxlength="1000" placeholder="ما هي النقاط التي تتمنى تحسينها في الدورات المقابلة؟" oninput="updateTextCounter(this, 'cnt_imp')"></textarea>
                            <span class="sv-counter" id="cnt_imp">0 / 1000</span>
                        </div>
                    </div>

                    <div class="sv-form-group">
                        <label class="sv-form-label">أهم الصعوبات والعراقيل المواجهة</label>
                        <div class="sv-textarea-wrap">
                            <textarea name="difficulties_notes" class="sv-form-control" rows="2" maxlength="1000" placeholder="ملاحظات حول التنقل، التجهيزات، الورشات..." oninput="updateTextCounter(this, 'cnt_diff')"></textarea>
                            <span class="sv-counter" id="cnt_diff">0 / 1000</span>
                        </div>
                    </div>
                </div>

                <!-- SUCCESS SCREEN -->
                <div class="sv-step-panel" id="svPanelSuccess">
                    <div class="sv-success-panel">
                        <div class="sv-success-icon-box"><i class="fa-solid fa-shield-check"></i></div>
                        <h2 style="font-size: 26px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">شكراً جزيلاً لمشاركتك!</h2>
                        <p style="font-size: 15px; color: #64748b; max-width: 500px; margin: 0 auto 28px;">
                            تم تسجيل تقييمك بنجاح في قاعدة البيانات الوطنية. تساهم إجاباتك بشكل مباشر في تحسين وتحديث ورشات برنامج صنعة.
                        </p>
                        <button type="button" class="btn-sv-next" onclick="closeSan3aSurveyModal()">
                            <i class="fa-solid fa-house"></i> العودة إلى منصة SAN3A
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer Navigation -->
        <div class="sv-footer" id="svFooter">
            <button type="button" class="btn-sv-prev" id="btnSvPrev" onclick="navigateSurveyStep(-1)">
                <i class="fa-solid fa-arrow-right"></i> السابق
            </button>
            <button type="button" class="btn-sv-next" id="btnSvNext" onclick="navigateSurveyStep(1)">
                <span>التالي</span> <i class="fa-solid fa-arrow-left"></i>
            </button>
        </div>
    </div>
</div>

<!-- Inline Toast Message -->
<div class="sv-toast" id="svToast">
    <i class="fa-solid fa-triangle-exclamation"></i>
    <span id="svToastText">يرجى إكمال الحقول المطلوبة قبل الانتقال.</span>
</div>

<script>
let currentSurveyStep = 1;
let surveyStartTime = Date.now();

document.addEventListener('DOMContentLoaded', function() {
    // Generate Idempotency Key
    if (!document.getElementById('svIdempotencyKey').value) {
        document.getElementById('svIdempotencyKey').value = 'idem_' + Math.random().toString(36).substring(2, 15) + Date.now();
    }

    // Auto open popup modal on first visit if not already submitted
    if (!sessionStorage.getItem('san3a_survey_dismissed') && !localStorage.getItem('san3a_survey_submitted')) {
        setTimeout(() => {
            openSan3aSurveyModal();
        }, 1500);
    }

    // Load saved inputs from sessionStorage
    restoreSurveyDraft();
});

function openSan3aSurveyModal() {
    document.getElementById('san3aSurveyModalOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSan3aSurveyModal() {
    document.getElementById('san3aSurveyModalOverlay').classList.remove('active');
    document.body.style.overflow = '';
    sessionStorage.setItem('san3a_survey_dismissed', '1');
}

function selectCardOption(field, value, el) {
    const parent = el.parentElement;
    parent.querySelectorAll('.sv-choice-card').forEach(card => card.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('inp_' + field).value = value;
    saveSurveyField(field, value);
}

function selectImpactOption(field, value, el) {
    const parent = el.parentElement;
    parent.querySelectorAll('.sv-choice-card').forEach(card => card.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('inp_' + field).value = value;
    saveSurveyField('impact_' + field, value);
}

function selectRateCard(fieldKey, value, el) {
    const parent = el.parentElement;
    parent.querySelectorAll('.sv-rate-card').forEach(card => card.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('inp_' + fieldKey).value = value;
    saveSurveyField('rate_' + fieldKey, value);
}

function selectScale10(value, el) {
    const parent = el.parentElement;
    parent.querySelectorAll('.sv-scale-btn').forEach(btn => btn.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('inp_overall_score').value = value;
    saveSurveyField('overall_score', value);
}

function updateTextCounter(el, counterId) {
    document.getElementById(counterId).innerText = el.value.length + ' / 1000';
    saveSurveyField(el.name, el.value);
}

function saveSurveyField(key, val) {
    try {
        let draft = JSON.parse(sessionStorage.getItem('san3a_survey_draft') || '{}');
        draft[key] = val;
        sessionStorage.setItem('san3a_survey_draft', JSON.stringify(draft));
    } catch(e){}
}

function restoreSurveyDraft() {
    try {
        let draft = JSON.parse(sessionStorage.getItem('san3a_survey_draft') || '{}');
        for (let k in draft) {
            let inp = document.getElementById('inp_' + k) || document.querySelector('[name="' + k + '"]');
            if (inp) {
                inp.value = draft[k];
            }
        }
    } catch(e){}
}

function navigateSurveyStep(delta) {
    if (delta > 0) {
        if (!validateCurrentStep(currentSurveyStep)) {
            return;
        }
    }

    if (currentSurveyStep === 5 && delta > 0) {
        submitSan3aSurvey();
        return;
    }

    jumpToSurveyStep(currentSurveyStep + delta);
}

function jumpToSurveyStep(step) {
    if (step < 1 || step > 5) return;

    currentSurveyStep = step;
    updateProgressUI();
}

function updateProgressUI() {
    for (let i = 1; i <= 5; i++) {
        const panel = document.getElementById('svPanel' + i);
        const node  = document.getElementById('svStepNode' + i);

        if (panel) panel.classList.remove('active');
        if (node) {
            node.classList.remove('active', 'completed');
            if (i === currentSurveyStep) node.classList.add('active');
            else if (i < currentSurveyStep) node.classList.add('completed');
        }
    }

    const activePanel = document.getElementById('svPanel' + currentSurveyStep);
    if (activePanel) activePanel.classList.add('active');

    // Update Progress Line Fill
    const pct = ((currentSurveyStep - 1) / 4) * 100;
    document.getElementById('svProgressLine').style.width = pct + '%';

    // Buttons Visibility
    const prevBtn = document.getElementById('btnSvPrev');
    const nextBtn = document.getElementById('btnSvNext');

    if (currentSurveyStep === 1) {
        prevBtn.style.visibility = 'hidden';
    } else {
        prevBtn.style.visibility = 'visible';
    }

    if (currentSurveyStep === 5) {
        nextBtn.innerHTML = '<span>إرسال وإنهاء التحدي</span> <i class="fa-solid fa-paper-plane"></i>';
    } else {
        nextBtn.innerHTML = '<span>التالي</span> <i class="fa-solid fa-arrow-left"></i>';
    }
}

function validateCurrentStep(step) {
    if (step === 1) {
        if (!document.getElementById('inp_gender').value) return showSvToast('يرجى تحديد الجنس');
        if (!document.getElementById('inp_wilaya_id').value) return showSvToast('يرجى اختيار ولاية الإقامة');
        if (!document.getElementById('inp_specialite_name').value) return showSvToast('يرجى اختيار التخصص التكويني');
        if (!document.getElementById('inp_age_group').value) return showSvToast('يرجى تحديد الفئة العمرية');
        if (!document.getElementById('inp_current_status').value) return showSvToast('يرجى تحديد الوضعية الحالية');
        if (!document.getElementById('inp_education_level').value) return showSvToast('يرجى تحديد المستوى الدراسي');
    }
    if (step === 2) {
        if (!document.getElementById('inp_referral_source').value) return showSvToast('يرجى تحديد كيف تعرفت على برنامج صنعة');
    }
    if (step === 3) {
        const ratingKeys = [
            'rating_content', 'rating_instructor_tech', 'rating_knowledge_transfer',
            'rating_time_punctuality', 'rating_equipment_status', 'rating_equipment_suitability',
            'rating_safety', 'rating_raw_materials', 'rating_duration'
        ];
        for (let rk of ratingKeys) {
            if (!document.getElementById('inp_' + rk).value) {
                return showSvToast('يرجى إكمال جميع تقييمات التكوين الـ 9');
            }
        }
    }
    if (step === 4) {
        if (!document.getElementById('inp_impact_benefit').value) return showSvToast('يرجى الإجابة على مدى الاستفادة');
        if (!document.getElementById('inp_impact_sustainable_job').value) return showSvToast('يرجى الإجابة على وفرة فرص العمل');
        if (!document.getElementById('inp_impact_further_training').value) return showSvToast('يرجى تحديد رغبتك في متابعة تكوين أعمق');
        if (!document.getElementById('inp_impact_started_business').value) return showSvToast('يرجى الإجابة عن النشاط الاقتصادي');
    }
    if (step === 5) {
        if (document.getElementById('inp_overall_score').value === '') return showSvToast('يرجى اختيار التقييم الإجمالي من 0 إلى 10');
        if (!document.getElementById('inp_recommend').value) return showSvToast('يرجى الإجابة هل توصي ببرنامج صنعة');
    }

    return true;
}

function showSvToast(msg) {
    const toast = document.getElementById('svToast');
    document.getElementById('svToastText').innerText = msg;
    toast.classList.add('show');
    setTimeout(() => {
        toast.classList.remove('show');
    }, 4000);
    return false;
}

function submitSan3aSurvey() {
    const nextBtn = document.getElementById('btnSvNext');
    nextBtn.disabled = true;
    nextBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>جاري الإرسال والأرشفة...</span>';

    // Set duration
    const duration = Math.round((Date.now() - surveyStartTime) / 1000);
    document.getElementById('svCompletionTimeSeconds').value = duration;

    const form = document.getElementById('san3aSurveyForm');
    const formData = new FormData(form);

    fetch('/survey/submit', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'X-Idempotency-Key': document.getElementById('svIdempotencyKey').value,
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            localStorage.setItem('san3a_survey_submitted', '1');
            sessionStorage.removeItem('san3a_survey_draft');
            document.getElementById('svPanel5').classList.remove('active');
            document.getElementById('svPanelSuccess').classList.add('active');
            document.getElementById('svFooter').style.display = 'none';
        } else {
            showSvToast(data.message || 'حدث خطأ أثناء الإرسال. يرجى المحاولة مرة أخرى.');
            nextBtn.disabled = false;
            nextBtn.innerHTML = '<span>إرسال وإنهاء التحدي</span> <i class="fa-solid fa-paper-plane"></i>';
        }
    })
    .catch(err => {
        showSvToast('حدث خطأ في الاتصال بالشبكة. يرجى إعادة الإرسال.');
        nextBtn.disabled = false;
        nextBtn.innerHTML = '<span>إرسال وإنهاء التحدي</span> <i class="fa-solid fa-paper-plane"></i>';
    });
}
</script>
