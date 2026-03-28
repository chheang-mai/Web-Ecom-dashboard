<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function Report(){
        $totalActivities = DB::table('activities')->count();

    $activitiesByType = DB::table('activities')
        ->select('type', DB::raw('count(*) as total'))
        ->groupBy('type')
        ->get();

    $activitiesByDate = DB::table('activities')
        ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('date', 'asc')
        ->get();

    $recentActivities = DB::table('activities')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

    return view('report.report', compact(
        'totalActivities',
        'activitiesByType',
        'activitiesByDate',
        'recentActivities'
    ));
    }
}
