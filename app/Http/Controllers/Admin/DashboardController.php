<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'         => DB::table('users')->count(),
            'active_inv'    => DB::table('investments')->where('status', 'active')->count(),
            'total_inv'     => DB::table('investments')->where('status', 'active')->sum('amount'),
            'pending_dep'   => DB::table('deposits')->where('status', 'pending')->count(),
            'pending_wd'    => DB::table('withdrawals')->where('status', 'pending')->count(),
            'today_batch'   => DB::table('roi_batches')->where('batch_date', now()->toDateString())->first(),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}