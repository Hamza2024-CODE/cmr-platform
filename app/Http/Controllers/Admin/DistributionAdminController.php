<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DistributionRun;
use App\Models\Placement;
use App\Models\RegistrationCampaign;
use App\Services\DistributionEngine;
use Illuminate\Http\Request;

class DistributionAdminController extends Controller
{
    public function index()
    {
        $distributionRuns = DistributionRun::latest('id')->paginate(10);
        $totalPlacements = Placement::count();
        $campaigns = RegistrationCampaign::all();

        return view('admin.distribution.index', compact('distributionRuns', 'totalPlacements', 'campaigns'));
    }

    public function run(Request $request, DistributionEngine $engine)
    {
        $campaign = RegistrationCampaign::firstOrCreate(
            ['code' => 'CAMP-2026-AUTUMN'],
            [
                'academic_year_id' => \App\Models\AcademicYear::firstOrCreate(
                    ['code' => '2025/2026'],
                    ['start_date' => '2025-09-01', 'end_date' => '2026-06-30', 'is_current' => true]
                )->id,
                'name_ar' => 'دورة خريف 2026',
                'name_fr' => 'Session Automne 2026',
                'start_date' => '2026-09-01',
                'end_date' => '2026-10-31',
                'status' => 'active',
            ]
        );

        $run = $engine->executeRun($campaign);

        return redirect()->back()->with('success', 'تم إطلاق وتنفيذ عملية التوجيه والتوزيع الآلي بنجاح. رقم العملية: ' . $run->run_number);
    }
}
