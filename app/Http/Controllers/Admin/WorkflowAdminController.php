<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkflowStage;
use Illuminate\Http\Request;

class WorkflowAdminController extends Controller
{
    public function index()
    {
        if (auth()->user()?->wilaya_id !== null) {
            abort(403, 'غير مسموح لمديريات التكوين بالوصول إلى مسار Workflow.');
        }

        $stages = WorkflowStage::orderBy('stage_order')->get();

        return view('admin.workflow.index', compact('stages'));
    }
}
