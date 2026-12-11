<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\WithdrawalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $rows = DB::table('withdrawals as w')
            ->leftJoin('users as u', 'u.id', '=', 'w.user_id')
            ->when(in_array($status, ['pending', 'approved', 'rejected']), fn ($q) => $q->where('w.status', $status))
            ->orderByDesc('w.id')
            ->limit(200)
            ->get(['w.*', 'u.name as user_name', 'u.email as user_email']);
        return view('admin.withdrawals.index', compact('rows', 'status'));
    }

    public function approve(Request $request, int $id)
    {
        try {
            WithdrawalService::approve($id, Auth::guard('admin')->id(), $request->input('payout_tx'), $request->input('notes'));
            return back()->with('success', "Withdrawal #{$id} approved.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, int $id)
    {
        try {
            WithdrawalService::reject($id, Auth::guard('admin')->id(), $request->input('notes'));
            return back()->with('success', "Withdrawal #{$id} rejected & refunded.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}