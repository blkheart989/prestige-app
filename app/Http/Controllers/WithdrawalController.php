<?php

namespace App\Http\Controllers;

use App\Services\SettingsService;
use App\Services\WithdrawalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index()
    {
        $history = DB::table('withdrawals')->where('user_id', Auth::id())->orderByDesc('id')->limit(50)->get();
        $networks = array_map('trim', explode(',', (string) SettingsService::get('deposit_networks', 'TRC20')));
        $min = SettingsService::get('withdraw_min', '10');
        $fee = SettingsService::get('withdraw_fee_percent', '5');
        $balance = DB::table('users')->where('id', Auth::id())->value('balance');
        return view('withdrawals.index', compact('history', 'networks', 'min', 'fee', 'balance'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount'   => 'required|numeric|min:0.00000001',
            'network'  => 'required|string|max:20',
            'address'  => 'required|string|max:120',
        ]);

        try {
            WithdrawalService::request(Auth::id(), (string) $data['amount'], $data['network'], $data['address']);
            return back()->with('success', 'Withdrawal requested.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}