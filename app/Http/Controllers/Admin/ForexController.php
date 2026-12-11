<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ForexController extends Controller
{
    public function index()
    {
        $signals = DB::table('forex_signals')->orderByDesc('id')->limit(100)->get();
        return view('admin.forex.index', compact('signals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pair'  => 'required|string|max:20',
            'side'  => 'required|in:LONG,SHORT',
            'title' => 'nullable|string|max:120',
            'body'  => 'required|string',
        ]);
        DB::table('forex_signals')->insert($data + [
            'is_active'  => 1,
            'created_by' => Auth::guard('admin')->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Signal posted.');
    }

    public function destroy(int $id)
    {
        DB::table('forex_signals')->where('id', $id)->delete();
        return back()->with('success', 'Signal deleted.');
    }
}