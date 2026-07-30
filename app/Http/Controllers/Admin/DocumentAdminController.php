<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentAdminController extends Controller
{
    public function index()
    {
        if (auth()->user()?->wilaya_id !== null) {
            abort(403, 'غير مسموح لمديريات التكوين بالوصول إلى قسم الوثائق والشهادات العام.');
        }

        $documents = Document::with(['application.applicant'])->latest('id')->paginate(15);

        return view('admin.documents.index', compact('documents'));
    }
}
