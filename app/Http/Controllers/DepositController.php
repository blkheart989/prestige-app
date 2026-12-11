<?php

namespace App\Http\Controllers;

use App\Services\DepositService;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DepositController extends Controller
{
    public function index()
    {
        $history = DB::table('deposits')->where('user_id', Auth::id())->orderByDesc('id')->limit(50)->get();
        $networks = array_map('trim', explode(',', (string) SettingsService::get('deposit_networks', 'TRC20')));
        $addr = SettingsService::get('deposit_address', '');
        $min = SettingsService::get('deposit_min', '10');
        return view('deposits.index', compact('history', 'networks', 'addr', 'min'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount'  => 'required|numeric|min:0.00000001',
            'network' => 'required|string|max:20',
            'tx_hash' => 'required|string|max:120',
            'screenshot' => 'nullable|image|max:4096',
        ]);

        $path = null;
        if ($request->hasFile('screenshot')) {
            $path = $request->file('screenshot')->store('deposits', 'public');
        }

        try {
            DepositService::request(Auth::id(), (string) $data['amount'], $data['network'], $data['tx_hash'], $path);
            return back()->with('success', 'Deposit submitted for review.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}