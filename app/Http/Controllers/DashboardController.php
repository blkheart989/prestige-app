<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $u = DB::table('users')->where('id', Auth::id())->first();
        $activeInvestments = DB::table('investments as i')
            ->leftJoin('plans as p', 'p.id', '=', 'i.plan_id')
            ->where('i.user_id', $u->id)
            ->where('i.status', 'active')
            ->orderByDesc('i.id')
            ->get(['i.*', 'p.name as plan_name', 'p.icon as plan_icon']);

        $todayBatch = DB::table('roi_batches')->where('batch_date', now()->toDateString())->first();
        $forexLatest = DB::table('forex_signals')->where('is_active', 1)->orderByDesc('id')->limit(1)->first();

        return view('dashboard', compact('u', 'activeInvestments', 'todayBatch', 'forexLatest'));
    }
}