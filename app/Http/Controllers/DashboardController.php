<?php

namespace App\Http\Controllers;

use App\Models\Inspection;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCount = Inspection::count();
        $passedCount = Inspection::where('overall_status', 'Passed')->count();
        $conditionalCount = Inspection::where('overall_status', 'Conditional')->count();
        $failedCount = Inspection::where('overall_status', 'Failed')->count();

        $recentInspections = Inspection::latest('inspection_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCount',
            'passedCount',
            'conditionalCount',
            'failedCount',
            'recentInspections'
        ));
    }

    public function companyProfile()
    {
        return view('company.profile');
    }
}
