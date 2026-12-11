<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $rows = DB::table('users')
            ->when($q !== '', function ($b) use ($q) {
                $b->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('referral_code', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(50);
        return view('admin.users.index', compact('rows', 'q'));
    }

    public function show(int $id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        abort_unless($user, 404);
        $txs = DB::table('transactions')->where('user_id', $id)->orderByDesc('id')->limit(100)->get();
        $invests = DB::table('investments')->where('user_id', $id)->orderByDesc('id')->get();
        return view('admin.users.show', compact('user', 'txs', 'invests'));
    }

    public function adjustBalance(Request $request, int $id)
    {
        $data = $request->validate([
            'amount' => 'required|numeric',
            'reason' => 'required|string|max:255',
        ]);
        try {
            $amt = (string) $data['amount'];
            if (bccomp($amt, '0', 8) > 0) {
                WalletService::credit($id, $amt, 'adjustment', null, null, null, $data['reason']);
            } else {
                WalletService::debit($id, ltrim($amt, '-'), 'adjustment', null, null, null, $data['reason']);
            }
            return back()->with('success', 'Balance adjusted.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function setStatus(Request $request, int $id)
    {
        $data = $request->validate(['status' => 'required|in:active,suspended,banned']);
        DB::table('users')->where('id', $id)->update(['status' => $data['status'], 'updated_at' => now()]);
        return back()->with('success', "User status set to {$data['status']}.");
    }
}