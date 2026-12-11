<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $u = DB::table('users')->where('id', Auth::id())->first();
        $notifications = DB::table('notifications')
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->limit(20)
            ->get();
        return view('profile.index', compact('u', 'notifications'));
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);
        $u = DB::table('users')->where('id', Auth::id())->first();
        if (!Hash::check($data['current_password'], $u->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }
        DB::table('users')->where('id', Auth::id())->update([
            'password'   => Hash::make($data['password']),
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Password updated.');
    }
}