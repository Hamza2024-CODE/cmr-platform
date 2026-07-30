<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SecurityEvent;

class AuditAdminController extends Controller
{
    public function index()
    {
        if (auth()->user()?->wilaya_id !== null) {
            abort(403, 'غير مسموح لمديريات التكوين بالوصول إلى سجل الأمن والتدقيق.');
        }

        $auditLogs = AuditLog::latest('id')->paginate(15);
        $securityEvents = SecurityEvent::latest('id')->paginate(10);

        return view('admin.audit.index', compact('auditLogs', 'securityEvents'));
    }
}
