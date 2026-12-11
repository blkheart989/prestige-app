<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
    public function index()
    {
        $u = DB::table('users as u2')
            ->leftJoin('users as s', 's.id', '=', 'u2.sponsor_id')
            ->where('u2.id', Auth::id())
            ->first(['u2.*', 's.name as sponsor_name']);

        $commissions = DB::table('commissions as c')
            ->leftJoin('users as f', 'f.id', '=', 'c.from_user_id')
            ->where('c.user_id', Auth::id())
            ->orderByDesc('c.id')
            ->limit(50)
            ->get(['c.*', 'f.name as from_name']);

        return view('team.index', compact('u', 'commissions'));
    }
}