@extends('layouts.app')

@section('title', 'الملف الشخصي وإعدادات الحساب - SAN3A')

@section('content')
<div class="admin-layout-container">
    @include('admin.partials.sidebar')

    <section>
        @include('admin.partials.topbar')

        <!-- Header Card -->
        <div class="apple-card" style="margin-bottom: 28px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h1 style="font-size: 26px; font-weight: 900; color: var(--san3a-text); display: flex; align-items: center; gap: 12px;">
                        <i class="fa-solid fa-user-gear" style="color: var(--san3a-sky);"></i> الملف الشخصي وإعدادات الحساب
                    </h1>
                    <p style="font-size: 14px; color: #64748b; margin-top: 4px;">تحديث بيانات الحساب، رفع الصورة الشخصية، وتغيير كلمة المرور بأمان</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn-apple btn-apple-secondary">
                    <i class="fa-solid fa-arrow-right"></i> العودة للوحة التحكم
                </a>
            </div>
        </div>

        <!-- Main Form Grid -->
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1.6fr; gap: 28px;">
                
                <!-- Left Column: Avatar & Account Metadata -->
                <div>
                    <div class="apple-card" style="text-align: center; margin-bottom: 24px;">
                        <h3 style="font-size: 18px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 20px;">
                            <i class="fa-solid fa-camera" style="color: var(--san3a-sky);"></i> الصورة الشخصية
                        </h3>

                        <div style="position: relative; width: 140px; height: 140px; margin: 0 auto 20px; border-radius: 50%; padding: 4px; background: var(--san3a-gradient-sky); box-shadow: 0 10px 30px rgba(110, 194, 230, 0.4);">
                            @if($user->avatar && file_exists(public_path(ltrim($user->avatar, '/'))))
                                <img id="avatarPreview" src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; background: white;">
                            @else
                                <div id="avatarFallback" style="width: 100%; height: 100%; border-radius: 50%; background: var(--san3a-gradient-hero); display: flex; align-items: center; justify-content: center; color: white; font-size: 54px; font-weight: 900;">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </div>
                                <img id="avatarPreview" src="" alt="{{ $user->name }}" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 50%; background: white;">
                            @endif
                        </div>

                        <label class="btn-apple btn-apple-secondary" style="display: inline-flex; cursor: pointer; padding: 10px 20px; font-size: 14px;">
                            <i class="fa-solid fa-upload"></i> اختر صورة جديدة
                            <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;" onchange="previewImage(this)">
                        </label>
                        <p style="font-size: 12px; color: #64748b; margin-top: 10px;">الصيغ المسموحة: PNG, JPG, WEBP (حجم أقصى 5MB)</p>
                    </div>

                    <!-- Role & Organization Card -->
                    <div class="apple-card">
                        <h4 style="font-size: 16px; font-weight: 800; color: var(--san3a-text); margin-bottom: 16px;">
                            <i class="fa-solid fa-id-badge" style="color: var(--san3a-blue);"></i> معلومات الصفة الوظيفية
                        </h4>

                        <div style="display: flex; flex-direction: column; gap: 12px; font-size: 14px;">
                            <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px dashed var(--san3a-border);">
                                <span style="color: #64748b; font-weight: 600;">الدور / الصلاحية:</span>
                                <span style="font-weight: 800; color: var(--san3a-blue);">
                                    {{ $user->roles->pluck('name_ar')->join(' ، ') ?: 'مستخدم النظام' }}
                                </span>
                            </div>

                            <div style="display: flex; justify-content: space-between; padding-bottom: 8px; border-bottom: 1px dashed var(--san3a-border);">
                                <span style="color: #64748b; font-weight: 600;">الولاية التابعة:</span>
                                <span style="font-weight: 800; color: var(--san3a-text);">
                                    {{ $user->wilaya ? $user->wilaya->code . ' - ' . $user->wilaya->name_ar : 'الإدارة المركزية (الكل)' }}
                                </span>
                            </div>

                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #64748b; font-weight: 600;">المؤسسة / المركز:</span>
                                <span style="font-weight: 800; color: var(--san3a-text);">
                                    {{ $user->institution ? $user->institution->name_ar : 'مديرية التكوين ولائي' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Personal Info & Password Form -->
                <div>
                    <!-- Personal Info Card -->
                    <div class="apple-card" style="margin-bottom: 28px;">
                        <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-user-pen" style="color: var(--san3a-sky);"></i> المعلومات الشخصية
                        </h3>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px;">الاسم الكامل *</label>
                            <input type="text" name="name" class="topbar-search-input" style="width: 100%; padding: 14px;" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div style="color: #dc2626; font-size: 13px; margin-top: 6px; font-weight: 700;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px;">البريد الإلكتروني *</label>
                            <input type="email" name="email" class="topbar-search-input" style="width: 100%; padding: 14px;" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div style="color: #dc2626; font-size: 13px; margin-top: 6px; font-weight: 700;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Change Card -->
                    <div class="apple-card" style="margin-bottom: 28px; background: var(--san3a-sky-soft); border: 1px solid var(--san3a-border);">
                        <h3 style="font-size: 20px; font-weight: 900; color: var(--san3a-blue); margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-key" style="color: var(--san3a-sky);"></i> تغيير كلمة المرور (اختياري)
                        </h3>
                        <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">اترك هذه الحقول فارغة إذا كنت لا ترغب في تغيير كلمة السر الحالية.</p>

                        <div style="margin-bottom: 18px;">
                            <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px; color: var(--san3a-blue);">كلمة السر الحالية</label>
                            <input type="password" name="current_password" class="topbar-search-input" style="width: 100%; padding: 14px; background: white;" placeholder="أدخل كلمة السر الحالية للتأكيد">
                            @error('current_password')
                                <div style="color: #dc2626; font-size: 13px; margin-top: 6px; font-weight: 700;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                            <div>
                                <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px; color: var(--san3a-blue);">كلمة السر الجديدة</label>
                                <input type="password" name="new_password" class="topbar-search-input" style="width: 100%; padding: 14px; background: white;" placeholder="6 أحرف على الأقل">
                                @error('new_password')
                                    <div style="color: #dc2626; font-size: 13px; margin-top: 6px; font-weight: 700;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label style="display: block; font-weight: 800; font-size: 14px; margin-bottom: 8px; color: var(--san3a-blue);">تأكيد كلمة السر الجديدة</label>
                                <input type="password" name="new_password_confirmation" class="topbar-search-input" style="width: 100%; padding: 14px; background: white;" placeholder="أعد إدخال كلمة السر">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-apple btn-apple-primary" style="width: 100%; padding: 16px; font-size: 16px; justify-content: center;">
                        <i class="fa-solid fa-floppy-disk"></i> حفظ كافة التعديلات والتغييرات
                    </button>
                </div>
            </div>
        </form>
    </section>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatarPreview');
                const fallback = document.getElementById('avatarFallback');
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (fallback) {
                    fallback.style.display = 'none';
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
