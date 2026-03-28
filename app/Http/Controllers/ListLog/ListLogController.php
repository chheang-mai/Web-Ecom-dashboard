<?php

namespace App\Http\Controllers\ListLog;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use function Ramsey\Uuid\v1;

class ListLogController extends Controller
{
    // public function logactivity(){
    //     return view('log.list-log');
    // }


public function logactivity()
{
    $Activity = DB::table('activities')->latest()->get();
    return view('log.list-log', compact('Activity'));
}

}

