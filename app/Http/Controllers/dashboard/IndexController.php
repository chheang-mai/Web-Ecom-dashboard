<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\ShoeBrand;
use App\Models\ShoesBrand;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IndexController extends Controller
{
    public function index()
{
      $totalActivities = DB::table('activities')->count();
    $totalUsers = DB::table('users')->count();

    $topType = DB::table('activities')
        ->select('type', DB::raw('COUNT(*) as total'))
        ->groupBy('type')
        ->orderByDesc('total')
        ->first();

    

$latestLogs = DB::table('activities')
    ->orderByDesc('created_at')
    ->limit(5)
    ->get()
    ->map(function ($log) {
        $log->created_at = Carbon::parse($log->created_at);
        return $log;
    });


    return view('dashboard.home', compact(
        'totalActivities',
        'totalUsers',
        'topType',
        'latestLogs'
    ));
}
}

