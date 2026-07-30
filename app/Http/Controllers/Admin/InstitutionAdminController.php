<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Wilaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstitutionAdminController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Institution::with(['wilaya'])->withCount('institutionSpecialites');

        if ($user->wilaya_id !== null) {
            $query->where('wilaya_id', $user->wilaya_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('name_ar', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $institutions = $query->paginate(15);
        $wilayas = Wilaya::all();

        return view('admin.institutions.index', compact('institutions', 'wilayas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:institutions,code',
            'wilaya_id' => 'required|exists:wilayas,id',
            'name_ar' => 'required|string|max:150',
            'name_fr' => 'required|string|max:150',
            'capacity' => 'required|integer|min:1',
            'address' => 'nullable|string|max:255',
            'active' => 'nullable|boolean',
        ]);

        $validated['active'] = $request->has('active') ? true : false;
        $institution = Institution::create($validated);

        return redirect()->back()->with('success', 'تم إضافة المؤسسة التكوينية ' . $institution->name_ar . ' بنجاح.');
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:institutions,code,' . $institution->id,
            'wilaya_id' => 'required|exists:wilayas,id',
            'name_ar' => 'required|string|max:150',
            'name_fr' => 'required|string|max:150',
            'capacity' => 'required|integer|min:1',
            'address' => 'nullable|string|max:255',
            'active' => 'nullable|boolean',
        ]);

        $validated['active'] = $request->has('active') ? true : false;
        $institution->update($validated);

        return redirect()->back()->with('success', 'تم تحديث بيانات المؤسسة ' . $institution->name_ar . ' بنجاح.');
    }

    public function destroy(Institution $institution)
    {
        $name = $institution->name_ar;
        $institution->delete();

        return redirect()->back()->with('success', 'تم حذف المؤسسة ' . $name . ' بنجاح.');
    }
}
