@extends('layouts.app')

@section('title', 'إدارة الفروع والأفواج التكوينية - SAN3A')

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

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:14px 20px;border-radius:16px;margin-bottom:20px;font-weight:800;">
                <ul style="margin:0;padding-right:20px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Hero Header -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #1d4ed8 100%); border-radius: 24px; padding: 28px 32px; margin-bottom: 24px; color: #fff; box-shadow: 0 20px 50px -10px rgba(15,23,42,0.35);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div style="width: 54px; height: 54px; border-radius: 16px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <h1 style="font-size: 24px; font-weight: 900; color: #fff; margin-bottom: 4px;">إدارة الفروع والأفواج التكوينية</h1>
                        <p style="font-size: 13px; color: rgba(255,255,255,0.8); font-weight: 500;">توزيع المتربصين حسب الفوج وإصدار محاضر فتح الفروع الرسمية</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('createBranchModal').style.display='flex'" class="btn-apple btn-apple-primary" style="background: #38bdf8; color: #0f172a; border-color: #38bdf8;">
                    <i class="fa-solid fa-plus"></i> إضافة فوج جديد
                </button>
            </div>
        </div>

        <!-- Filter Bar -->
        <div style="background: #fff; border-radius: 20px; padding: 20px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
            <form method="GET" action="{{ route('admin.branches.index') }}" style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
                <div style="flex: 1; min-width: 180px;">
                    <label style="font-size: 12px; font-weight: 800; color: #64748b; margin-bottom: 4px; display: block;">الولاية</label>
                    <select name="wilaya_id" id="filterWilayaSelect" class="form-control-mac" onchange="this.form.submit()">
                        <option value="">– كافة الولايات –</option>
                        @foreach($wilayas as $w)
                            <option value="{{ $w->id }}" {{ request('wilaya_id') == $w->id ? 'selected' : '' }}>
                                {{ $w->id < 10 ? '0'.$w->id : $w->id }} - {{ $w->name_ar }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div style="flex: 1; min-width: 200px;">
                    <label style="font-size: 12px; font-weight: 800; color: #64748b; margin-bottom: 4px; display: block;">المؤسسة</label>
                    <select name="institution_id" class="form-control-mac">
                        <option value="">– جميع المؤسسات –</option>
                        @foreach($institutions as $inst)
                            <option value="{{ $inst->id }}" {{ request('institution_id') == $inst->id ? 'selected' : '' }}>{{ $inst->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="flex: 1; min-width: 200px;">
                    <label style="font-size: 12px; font-weight: 800; color: #64748b; margin-bottom: 4px; display: block;">التخصص</label>
                    <select name="specialite_id" class="form-control-mac">
                        <option value="">– جميع التخصصات –</option>
                        @foreach($specialites as $spec)
                            <option value="{{ $spec->id }}" {{ request('specialite_id') == $spec->id ? 'selected' : '' }}>{{ $spec->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display: flex; gap: 8px; margin-top: 20px;">
                    <button type="submit" class="btn-apple btn-apple-primary"><i class="fa-solid fa-filter"></i> تصفية</button>
                    <a href="{{ route('admin.branches.index') }}" class="btn-apple btn-apple-secondary">إلغاء</a>
                </div>
            </form>
        </div>

        <!-- Branches Table -->
        <div style="background: #fff; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden;">
            <table class="table-mac" style="width: 100%; border-collapse: collapse; text-align: right;">
                <thead>
                    <tr style="background: #0f172a; color: #fff; font-size: 12.5px;">
                        <th style="padding: 14px;">رمز الفوج</th>
                        <th style="padding: 14px;">اسم الفوج/الفرع</th>
                        <th style="padding: 14px;">المؤسسة / المعهد</th>
                        <th style="padding: 14px;">التخصص</th>
                        <th style="padding: 14px;">الطاقة الاستيعابية</th>
                        <th style="padding: 14px;">المتربصون الموجهون</th>
                        <th style="padding: 14px; text-align: center;">الإجراءات والطباعة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $b)
                        @php
                            $traineesCount = $b->placements->count();
                        @endphp
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 14px;"><span style="font-family: monospace; font-weight: 800; background: #eff6ff; color: #1d4ed8; padding: 4px 10px; border-radius: 8px;">{{ $b->code }}</span></td>
                            <td style="padding: 14px;"><strong>{{ $b->name }}</strong></td>
                            <td style="padding: 14px;">{{ $b->institution?->name_ar ?? '-' }}</td>
                            <td style="padding: 14px;">{{ $b->specialite?->name_ar ?? '-' }}</td>
                            <td style="padding: 14px;">{{ $b->capacity }} مقعد</td>
                            <td style="padding: 14px;">
                                <span style="background: #e0f2fe; color: #0284c7; padding: 4px 12px; border-radius: 12px; font-weight: 800;">
                                    {{ $traineesCount }} متربص
                                </span>
                            </td>
                            <td style="padding: 14px; text-align: center;">
                                <a href="{{ route('admin.branch-pv.create', $b->id) }}" class="btn-apple btn-apple-primary" style="padding: 6px 16px; font-size: 12px;">
                                    <i class="fa-solid fa-file-signature"></i> محضر فتح الفرع
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                لا توجد أفواج تكوينية مسجلة حالياً. انقر على "إضافة فوج جديد" لإنشاء الفوج الأول.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($branches->hasPages())
            <div style="margin-top: 20px;">
                {{ $branches->links() }}
            </div>
        @endif
    </section>
</div>

<!-- Modal: Create New Branch -->
<div id="createBranchModal" style="display: none; position: fixed; top:0;left:0;right:0;bottom:0; background: rgba(15,23,42,0.7); z-index: 9999; align-items: center; justify-content: center; direction: rtl;">
    <div style="background: #fff; border-radius: 24px; width: 100%; max-width: 540px; padding: 28px; border: 1px solid #e2e8f0; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 18px; font-weight: 900; color: #0f172a;"><i class="fa-solid fa-folder-plus" style="color: #1d4ed8;"></i> إضافة فوج / فرع جديد</h3>
            <button type="button" onclick="document.getElementById('createBranchModal').style.display='none'" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #64748b;">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.branches.store') }}">
            @csrf
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">الولاية *</label>
                <select name="modal_wilaya_id" id="modalWilayaSelect" class="form-control-mac" onchange="filterModalInstitutionsByWilaya(this.value)">
                    <option value="">– اختر الولاية لتصفية المؤسسات –</option>
                    @foreach($wilayas as $w)
                        <option value="{{ $w->id }}">{{ $w->id < 10 ? '0'.$w->id : $w->id }} - {{ $w->name_ar }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">المؤسسة التكوينية *</label>
                <select name="institution_id" id="modalInstitutionSelect" class="form-control-mac" required>
                    <option value="">– اختر المؤسسة –</option>
                    @foreach($institutions as $inst)
                        <option value="{{ $inst->id }}" data-wilaya="{{ $inst->wilaya_id }}">{{ $inst->name_ar }}</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">التخصص التكويني *</label>
                <select name="specialite_id" class="form-control-mac" required>
                    <option value="">– اختر التخصص –</option>
                    @foreach($specialites as $spec)
                        <option value="{{ $spec->id }}">{{ $spec->name_ar }} ({{ $spec->code }})</option>
                    @endforeach
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">اسم الفوج/الفرع *</label>
                    <input type="text" name="name" class="form-control-mac" placeholder="مثلاً: الفوج 01" required>
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">رمز الفوج *</label>
                    <input type="text" name="code" class="form-control-mac" placeholder="مثلاً: F01" required>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px;">الطاقة الاستيعابية (عدد المقاعد) *</label>
                <input type="number" name="capacity" class="form-control-mac" value="30" min="1" max="100" required>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('createBranchModal').style.display='none'" class="btn-apple btn-apple-secondary">إلغاء</button>
                <button type="submit" class="btn-apple btn-apple-primary">حفظ الفوج</button>
            </div>
        </form>
    </div>
</div>

<script>
function filterModalInstitutionsByWilaya(wilayaId) {
    const instSelect = document.getElementById('modalInstitutionSelect');
    if (!instSelect) return;
    const options = instSelect.querySelectorAll('option');

    options.forEach(opt => {
        if (!opt.value) {
            opt.style.display = 'block';
            return;
        }
        const optWilaya = opt.getAttribute('data-wilaya');
        if (!wilayaId || optWilaya === wilayaId) {
            opt.style.display = 'block';
        } else {
            opt.style.display = 'none';
        }
    });

    instSelect.value = '';
}
</script>
@endsection
