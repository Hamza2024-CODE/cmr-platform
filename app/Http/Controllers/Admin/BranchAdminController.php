<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Institution;
use App\Models\Placement;
use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BranchAdminController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Branch::with(['institution.wilaya', 'specialite', 'placements']);

        if ($user && $user->wilaya_id !== null) {
            $query->whereHas('institution', fn($q) => $q->where('wilaya_id', $user->wilaya_id));
        }

        if ($request->filled('wilaya_id')) {
            $query->whereHas('institution', fn($q) => $q->where('wilaya_id', $request->wilaya_id));
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        if ($request->filled('specialite_id')) {
            $query->where('specialite_id', $request->specialite_id);
        }

        $branches = $query->latest('id')->paginate(15);

        $wilayas = \App\Models\Wilaya::orderBy('id')->get();

        $institutionsQuery = Institution::query();
        if ($user && $user->wilaya_id !== null) {
            $institutionsQuery->where('wilaya_id', $user->wilaya_id);
        } elseif ($request->filled('wilaya_id')) {
            $institutionsQuery->where('wilaya_id', $request->wilaya_id);
        }
        $institutions = $institutionsQuery->get();

        $specialites = Specialite::all();

        return view('admin.branches.index', compact('branches', 'institutions', 'specialites', 'wilayas'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'specialite_id' => 'required|exists:specialites,id',
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1|max:100',
        ]);

        $institution = Institution::findOrFail($request->institution_id);
        if ($user && $user->wilaya_id !== null && (int) $institution->wilaya_id !== (int) $user->wilaya_id) {
            abort(403, 'غير مصرح لك بإنشاء فوج لمؤسسة خارج ولايتك.');
        }

        $branch = Branch::create([
            'public_id' => (string) Str::uuid(),
            'institution_id' => $request->institution_id,
            'specialite_id' => $request->specialite_id,
            'code' => $request->code,
            'name' => $request->name,
            'capacity' => $request->capacity,
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'تم إنشاء الفوج/الفرع "' . $branch->name . '" بنجاح.');
    }

    public function assignTrainees(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'placement_ids' => 'required|array',
            'placement_ids.*' => 'exists:placements,id',
        ]);

        $branch = Branch::findOrFail($request->branch_id);
        $user = Auth::user();

        if ($user && $user->wilaya_id !== null && (int) $branch->institution->wilaya_id !== (int) $user->wilaya_id) {
            abort(403, 'غير مصرح لك بتعيين متربصين لفوج خارج ولايتك.');
        }

        Placement::whereIn('id', $request->placement_ids)->update([
            'branch_id' => $branch->id,
        ]);

        return redirect()->back()->with('success', 'تم توجيه وتعيين المتربصين المحددين للفوج "' . $branch->name . '" بنجاح.');
    }
}
