<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('logActivity')) {
    function logActivity($title, $type, $action)
    {
        DB::table('activities')->insert([
            'title'      => $title,
            'type'       => $type,
            'name'       => Auth::user()->name ?? 'System',
            'action'     => $action,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
