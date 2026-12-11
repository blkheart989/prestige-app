<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ForexController extends Controller
{
    public function index()
    {
        $signals = DB::table('forex_signals')->where('is_active', 1)->orderByDesc('id')->limit(50)->get();
        return view('forex.index', compact('signals'));
    }
}