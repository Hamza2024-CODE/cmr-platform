<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBranchPvRequest;
use App\Models\Branch;
use App\Models\BranchOpeningPv;
use App\Services\BranchPvService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchPvAdminController extends Controller
{
    protected BranchPvService $pvService;

    public function __construct(BranchPvService $pvService)
    {
        $this->pvService = $pvService;
    }

    /**
     * Show form to create/fill PV for a specific Branch.
     */
    public function create(Request $request, Branch $branch)
    {
        $user = Auth::user();

        // 1. Authorize Wilaya Boundary
        $this->pvService->authorizeBranch($user, $branch);

        // 2. Fetch branch trainees and server-side strict statistics
        $trainees = $this->pvService->getBranchTrainees($branch);
        $stats = $this->pvService->calculateStatistics($trainees);

        return view('admin.branch_pv.create', compact('branch', 'trainees', 'stats'));
    }

    /**
     * Store Branch Opening PV with strict server calculations and historical snapshot.
     */
    public function store(StoreBranchPvRequest $request)
    {
        $user = Auth::user();
        $branch = Branch::findOrFail($request->branch_id);

        $pv = $this->pvService->createPv($user, $branch, $request->validated());

        return redirect()->route('admin.branch-pv.show', $pv->public_id)
            ->with('success', 'تم تسجيل محضر فتح الفرع رقم (' . $pv->pv_number . ') واستخراج المستند الرسمي بنجاح.');
    }

    /**
     * Show details of a stored Branch PV.
     */
    public function show(string $publicId)
    {
        $pv = BranchOpeningPv::where('public_id', $publicId)->firstOrFail();
        $user = Auth::user();

        if ($user && $user->wilaya_id !== null && (int) $pv->wilaya_id !== (int) $user->wilaya_id) {
            abort(403, 'غير مصرح لك باستعراض محضر ينتمي لمؤسسة خارج ولايتك.');
        }

        return view('admin.branch_pv.show', compact('pv'));
    }

    /**
     * Official Printable View (2-Page A4 Government Document).
     */
    public function print(string $publicId)
    {
        $pv = BranchOpeningPv::where('public_id', $publicId)->firstOrFail();
        $user = Auth::user();

        if ($user && $user->wilaya_id !== null && (int) $pv->wilaya_id !== (int) $user->wilaya_id) {
            abort(403, 'غير مصرح لك بطباعة محضر ينتمي لمؤسسة خارج ولايتك.');
        }

        return view('admin.branch_pv.print', compact('pv'));
    }
}
