@extends('layouts.app')

@section('title', 'إدارة أسئلة استبيان تقييم التكوين - SAN3A')

@section('styles')
<style>
    .sv-q-card {
        background: #ffffff; border-radius: 20px; padding: 20px 24px; border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px -4px rgba(15,23,42,0.05); margin-bottom: 16px;
    }
    .sv-q-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .sv-step-tag { background: #eff6ff; color: #1d4ed8; padding: 4px 12px; border-radius: 12px; font-weight: 800; font-size: 12px; }
</style>
@endsection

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

        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); border-radius: 24px; padding: 24px 28px; margin-bottom: 24px; color: #fff;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h1 style="font-size: 22px; font-weight: 900; color: #fff; margin-bottom: 4px;">إدارة أسئلة وخيارات الاستبيان الوطنية</h1>
                    <p style="font-size: 13px; color: rgba(255,255,255,0.8);">تعديل النصوص، حالة التفعيل، والخيارات المتاحة لكل مرحلة من مراحل الاستبيان الـ 5</p>
                </div>
                <a href="{{ route('admin.survey.index') }}" class="btn-apple btn-apple-secondary" style="background: rgba(255,255,255,0.15); color: #fff; border-color: rgba(255,255,255,0.3);">
                    <i class="fa-solid fa-arrow-right"></i> لوحة التحليلات
                </a>
            </div>
        </div>

        @foreach($questions as $stepNum => $stepQuestions)
            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 18px; font-weight: 900; color: #0f172a; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                    <span class="sv-step-tag">المرحلة 0{{ $stepNum }}</span>
                </h2>

                @foreach($stepQuestions as $q)
                    <div class="sv-q-card">
                        <form method="POST" action="{{ route('admin.survey.questions.update', $q->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="sv-q-header">
                                <strong style="font-size: 14px; color: #0f172a; font-family: monospace;">{{ $q->question_key }}</strong>
                                <div style="display: flex; gap: 14px; align-items: center;">
                                    <label style="font-size: 13px; font-weight: 700; color: #475569; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                                        <input type="checkbox" name="active" value="1" {{ $q->active ? 'checked' : '' }}> مفعّل في الواجهة
                                    </label>
                                    <label style="font-size: 13px; font-weight: 700; color: #475569; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                                        <input type="checkbox" name="is_required" value="1" {{ $q->is_required ? 'checked' : '' }}> إجباري
                                    </label>
                                    <button type="submit" class="btn-apple btn-apple-primary" style="padding: 6px 16px; font-size: 12px;">
                                        <i class="fa-solid fa-save"></i> حفظ
                                    </button>
                                </div>
                            </div>

                            <div style="margin-bottom: 12px;">
                                <label style="display: block; font-size: 12px; font-weight: 800; color: #64748b; margin-bottom: 4px;">عنوان السؤال (بالعربية)</label>
                                <input type="text" name="title_ar" class="form-control-mac" value="{{ $q->title_ar }}" required>
                            </div>

                            @if($q->options)
                                <div>
                                    <label style="display: block; font-size: 12px; font-weight: 800; color: #64748b; margin-bottom: 4px;">الخيارات والبدائل (تنسيق JSON)</label>
                                    <textarea name="options_raw" class="form-control-mac" rows="3" style="font-family: monospace; font-size: 12px;">{{ json_encode($q->options, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) }}</textarea>
                                </div>
                            @endif
                        </form>
                    </div>
                @endforeach
            </div>
        @endforeach
    </section>
</div>
@endsection
