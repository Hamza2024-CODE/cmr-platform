<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Institution;
use App\Models\Specialite;
use App\Models\Wilaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationAdminController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Application::with(['applicant', 'wilaya', 'specialite', 'placement.institution', 'workflow.currentStage']);

        if ($user->wilaya_id !== null) {
            $query->where('wilaya_id', $user->wilaya_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhereHas('applicant', function ($q2) use ($search) {
                      $q2->where('nom_ar', 'like', "%{$search}%")
                         ->orWhere('prenom_ar', 'like', "%{$search}%");
                  });
            });
        }

        $applications = $query->latest('id')->paginate(15);
        $institutions = Institution::where('active', true)->get();
        $specialites = Specialite::all();
        $wilayas = Wilaya::all();
        $statuses = ApplicationStatus::cases();

        return view('admin.applications.index', compact('applications', 'institutions', 'specialites', 'wilayas', 'statuses'));
    }

    public function assign(Request $request, Application $application)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'status' => 'required|string',
            'joining_at' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $application->placement()->updateOrCreate(
            ['application_id' => $application->id],
            [
                'institution_id' => $request->institution_id,
                'specialite_id' => $application->specialite_id,
                'assigned_at' => now(),
                'joining_at' => $request->joining_at,
                'notes' => $request->notes,
            ]
        );

        $statusEnum = ApplicationStatus::tryFrom($request->status) ?? ApplicationStatus::ASSIGNED;
        $isRejected = $statusEnum === ApplicationStatus::REJECTED;

        $application->update([
            'status' => $statusEnum->value,
            'rejection_type' => $isRejected ? 'manual' : null,
            'rejection_reason' => $isRejected ? ($request->input('rejection_reason') ?: 'مرفوض بقرار من مسؤول التوجيه والتأهيل') : null,
        ]);

        $joiningText = $request->joining_at ? ' (موعد الالتحاق: ' . \Carbon\Carbon::parse($request->joining_at)->format('Y-m-d H:i') . ')' : '';

        return redirect()->back()->with('success', 'تم تحديث توجيه وحالة المترشح رقم ' . $application->tracking_number . ' بنجاح' . $joiningText . '.');
    }

    public function batchAssign(Request $request)
    {
        $request->validate([
            'application_ids'  => 'required|array|min:1|max:30',
            'application_ids.*'=> 'required|integer|exists:applications,id',
            'institution_id'   => 'required|exists:institutions,id',
            'branch_id'        => 'nullable|exists:branches,id',
            'joining_at'       => 'required|date',
            'status'           => 'required|string',
            'notes'            => 'nullable|string|max:500',
        ]);

        $applications = Application::whereIn('id', $request->application_ids)->get();

        if ($applications->isEmpty()) {
            return redirect()->back()->with('error', 'لا يوجد مترشحون محددون للتوجيه.');
        }

        $inst        = Institution::find($request->institution_id);
        $statusEnum  = ApplicationStatus::tryFrom($request->status) ?? ApplicationStatus::ASSIGNED;
        $joiningFmt  = \Carbon\Carbon::parse($request->joining_at)->format('Y-m-d H:i');
        $isRejected  = $statusEnum === ApplicationStatus::REJECTED;

        $assignedCount = 0;
        foreach ($applications as $app) {
            $placementData = [
                'institution_id' => $request->institution_id,
                'specialite_id'  => $app->specialite_id,
                'assigned_at'    => now(),
                'joining_at'     => $request->joining_at,
                'notes'          => $request->notes,
            ];

            if ($request->filled('branch_id')) {
                $placementData['branch_id'] = $request->branch_id;
            }

            $app->placement()->updateOrCreate(
                ['application_id' => $app->id],
                $placementData
            );
            $app->update([
                'status' => $statusEnum->value,
                'rejection_type' => $isRejected ? 'manual' : null,
                'rejection_reason' => $isRejected ? ($request->input('rejection_reason') ?: 'مرفوض بقرار من مسؤول التوجيه والتأهيل') : null,
            ]);
            $assignedCount++;
        }

        return redirect()->back()->with('success', "تم توجيه دفعة مكونة من ({$assignedCount}) مترشحاً إلى \"{$inst->name_ar}\" بنجاح. موعد الالتحاق: {$joiningFmt}.");
    }

    public function update(Request $request, Application $application)
    {
        $request->validate([
            'specialite_id' => 'required|exists:specialites,id',
            'wilaya_id' => 'required|exists:wilayas,id',
            'status' => 'required|string',
            'rejection_reason' => 'nullable|string|max:255',
        ]);

        $statusEnum = ApplicationStatus::tryFrom($request->status) ?? ApplicationStatus::PENDING;
        $isRejected = $statusEnum === ApplicationStatus::REJECTED;

        $application->update([
            'specialite_id' => $request->specialite_id,
            'wilaya_id' => $request->wilaya_id,
            'status' => $statusEnum->value,
            'rejection_type' => $isRejected ? 'manual' : null,
            'rejection_reason' => $isRejected ? ($request->input('rejection_reason') ?: 'مرفوض بقرار من مسؤول التوجيه والتأهيل') : null,
        ]);

        return redirect()->back()->with('success', 'تم تحديث بيانات الطلب ' . $application->tracking_number . ' بنجاح.');
    }

    public function destroy(Application $application)
    {
        $trackingNumber = $application->tracking_number;
        $application->delete();

        return redirect()->back()->with('success', 'تم حذف وإلغاء الطلب ' . $trackingNumber . ' بنجاح.');
    }
}
