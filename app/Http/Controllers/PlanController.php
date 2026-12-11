<?php

namespace App\Http\Controllers;

use App\Services\InvestmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public function index()
    {
        $plans = DB::table('plans')->where('is_active', 1)->orderBy('sort_order')->get();
        $u = DB::table('users')->where('id', Auth::id())->first();
        return view('plans.index', compact('plans', 'u'));
    }

    public function buy(Request $request, int $id)
    {
        $request->validate(['amount' => 'required|numeric|min:0.00000001']);
        try {
            $res = InvestmentService::purchase(Auth::id(), $id, (string) $request->input('amount'));
            return redirect()->route('investments.index')->with('success', "Plan activated: {$res['amount']} USDT");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}