<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Institution;
use App\Models\Specialite;
use App\Models\Wilaya;
use Illuminate\Http\Request;

class ApplicantAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Applicant::with(['applications.specialite', 'applications.wilaya'])->withCount('applications');

        // ── فلترة نصية (الاسم / البريد / الهاتف) ───────────────────────────────
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nom_ar',    'like', "%{$search}%")
                  ->orWhere('prenom_ar', 'like', "%{$search}%")
                  ->orWhere('nom_fr',    'like', "%{$search}%")
                  ->orWhere('prenom_fr', 'like', "%{$search}%")
                  ->orWhere('email',     'like', "%{$search}%")
                  ->orWhere('phone',     'like', "%{$search}%");
            });
        }

        // ── فلترة بالولاية (عبر الطلبات المرتبطة) ──────────────────────────────
        if ($request->filled('wilaya_id')) {
            $query->whereHas('applications', function ($q) use ($request) {
                $q->where('wilaya_id', $request->wilaya_id);
            });
        }

        // ── فلترة بالتخصص (عبر الطلبات المرتبطة) ──────────────────────────────
        if ($request->filled('specialite_id')) {
            $query->whereHas('applications', function ($q) use ($request) {
                $q->where('specialite_id', $request->specialite_id);
            });
        }

        // ── فلترة المتجاوزين سن 26 ──────────────────────────────────────────────
        if ($request->boolean('overage')) {
            $cutoff = now()->subYears(26)->toDateString();
            $query->where('date_of_birth', '<', $cutoff);
        }

        $applicants = $query->latest('id')->paginate(15)->withQueryString();
        $institutions = Institution::where('active', true)->get();
        $specialites  = Specialite::all();
        $wilayas      = Wilaya::orderBy('id')->get();

        return view('admin.applicants.index', compact('applicants', 'institutions', 'specialites', 'wilayas'));
    }


    public function store(Request $request)
    {
        $ninHmac = hash_hmac('sha256', preg_replace('/\D/', '', $request->nin ?? ''), config('app.key'));

        $validated = $request->validate([
            'nin' => [
                'required', 'string', 'size:18',
                function ($attribute, $value, $fail) use ($ninHmac) {
                    if (Applicant::where('nin_hmac', $ninHmac)->exists()) {
                        $fail('رقم التعريف الوطني (NIN) مسجل بملف مترشح آخر من قبل.');
                    }
                }
            ],
            'nom_ar' => 'required|string|max:100',
            'prenom_ar' => 'required|string|max:100',
            'nom_fr' => 'required|string|max:100',
            'prenom_fr' => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:M,F',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:150',
        ]);

        $applicant = Applicant::create($validated);

        return redirect()->back()->with('success', 'تم إضافة المترشح ' . $applicant->full_name_ar . ' بنجاح.');
    }

    public function update(Request $request, Applicant $applicant)
    {
        $ninHmac = hash_hmac('sha256', preg_replace('/\D/', '', $request->nin ?? ''), config('app.key'));

        $validated = $request->validate([
            'nin' => [
                'required', 'string', 'size:18',
                function ($attribute, $value, $fail) use ($ninHmac, $applicant) {
                    if (Applicant::where('nin_hmac', $ninHmac)->where('id', '!=', $applicant->id)->exists()) {
                        $fail('رقم التعريف الوطني (NIN) مسجل بملف مترشح آخر من قبل.');
                    }
                }
            ],
            'nom_ar' => 'required|string|max:100',
            'prenom_ar' => 'required|string|max:100',
            'nom_fr' => 'required|string|max:100',
            'prenom_fr' => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:M,F',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:150',
        ]);

        $applicant->update($validated);

        return redirect()->back()->with('success', 'تم تحديث بيانات المترشح ' . $applicant->full_name_ar . ' بنجاح.');
    }

    public function destroy(Applicant $applicant)
    {
        $name = $applicant->full_name_ar;
        $applicant->delete();

        return redirect()->back()->with('success', 'تم حذف المترشح ' . $name . ' بنجاح.');
    }
}
