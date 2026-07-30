<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Specialite;
use App\Models\Wilaya;
use Illuminate\Http\Request;

class SpecialiteAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Specialite::with(['institutions'])->withCount(['applications', 'institutionSpecialites']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('name_ar', 'like', "%{$search}%")
                  ->orWhere('name_fr', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $specialites = $query->paginate(15);
        $institutions = Institution::where('active', true)->orderBy('name_ar')->get();
        $wilayas = Wilaya::orderBy('id')->get();

        return view('admin.specialites.index', compact('specialites', 'institutions', 'wilayas'));
    }

    public function store(Request $request)
    {
        if (auth()->user()?->wilaya_id !== null) {
            abort(403, 'غير مسموح لمديريات التكوين بالتعديل على دليل التخصصات التكوينية الوطنية.');
        }

        $validated = $request->validate([
            'code'           => 'required|string|max:50|unique:specialites,code',
            'name_ar'        => 'required|string|max:150',
            'name_fr'        => 'required|string|max:150',
            'level'          => 'required|integer|min:1|max:5',
            'duration_value' => 'required|integer|min:1',
            'duration_unit'  => 'required|in:days,months',
            'branch'         => 'required|string|max:100',
            'min_age'        => 'nullable|integer|min:10|max:60',
            'max_age'        => 'nullable|integer|min:16|max:60',
            'institution_ids'   => 'nullable|array',
            'institution_ids.*' => 'exists:institutions,id',
        ]);

        $specialite = Specialite::create($validated);

        if ($request->has('institution_ids')) {
            $specialite->institutions()->sync($request->input('institution_ids', []));
        }

        return redirect()->back()->with('success', 'تم إضافة التخصص ' . $specialite->name_ar . ' وتحديد المؤسسات التابعة بنجاح.');
    }

    public function update(Request $request, Specialite $specialite)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:50|unique:specialites,code,' . $specialite->id,
            'name_ar'        => 'required|string|max:150',
            'name_fr'        => 'required|string|max:150',
            'level'          => 'required|integer|min:1|max:5',
            'duration_value' => 'required|integer|min:1',
            'duration_unit'  => 'required|in:days,months',
            'branch'         => 'required|string|max:100',
            'min_age'        => 'nullable|integer|min:10|max:60',
            'max_age'        => 'nullable|integer|min:16|max:60',
            'institution_ids'   => 'nullable|array',
            'institution_ids.*' => 'exists:institutions,id',
        ]);

        $specialite->update($validated);
        $specialite->institutions()->sync($request->input('institution_ids', []));

        return redirect()->back()->with('success', 'تم تحديث بيانات التخصص ' . $specialite->name_ar . ' والمؤسسات التابعة بنجاح.');
    }

    public function destroy(Specialite $specialite)
    {
        $name = $specialite->name_ar;
        $specialite->delete();

        return redirect()->back()->with('success', 'تم حذف التخصص ' . $name . ' بنجاح.');
    }
}
