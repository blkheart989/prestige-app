<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DepositService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $rows = DB::table('deposits as d')
            ->leftJoin('users as u', 'u.id', '=', 'd.user_id')
            ->when(in_array($status, ['pending', 'approved', 'rejected']), fn ($q) => $q->where('d.status', $status))
            ->orderByDesc('d.id')
            ->limit(200)
            ->get(['d.*', 'u.name as user_name', 'u.email as user_email']);
        return view('admin.deposits.index', compact('rows', 'status'));
    }

    public function approve(Request $request, int $id)
    {
        try {
            DepositService::approve($id, Auth::guard('admin')->id(), $request->input('notes'));
            return back()->with('success', "Deposit #{$id} approved.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, int $id)
    {
        try {
            DepositService::reject($id, Auth::guard('admin')->id(), $request->input('notes'));
            return back()->with('success', "Deposit #{$id} rejected.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}