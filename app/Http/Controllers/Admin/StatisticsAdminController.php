<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wilaya;

class StatisticsAdminController extends Controller
{
    public function index()
    {
        $wilayaStats = Wilaya::withCount(['applications', 'institutions'])->orderBy('id')->get();

        return view('admin.statistics.index', compact('wilayaStats'));
    }
}
