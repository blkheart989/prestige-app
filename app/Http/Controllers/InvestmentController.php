<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvestmentController extends Controller
{
    public function index()
    {
        $rows = DB::table('investments as i')
            ->leftJoin('plans as p', 'p.id', '=', 'i.plan_id')
            ->where('i.user_id', Auth::id())
            ->orderByDesc('i.id')
            ->get(['i.*', 'p.name as plan_name', 'p.icon as plan_icon']);

        $active = $rows->where('status', 'active');
        $done = $rows->where('status', 'completed');
        return view('investments.index', compact('active', 'done'));
    }
}