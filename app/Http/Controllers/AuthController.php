<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('web')->check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('web')->attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();
            DB::table('users')->where('id', Auth::id())->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
                'updated_at'    => now(),
            ]);
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function showRegister(Request $request)
    {
        if (Auth::guard('web')->check()) return redirect()->route('dashboard');
        return view('auth.register', ['ref' => strtoupper((string) $request->query('ref', ''))]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6|confirmed',
            'referral_code' => 'nullable|string|max:16',
        ]);

        $sponsor = null;
        if (!empty($data['referral_code'])) {
            $sponsor = DB::table('users')->where('referral_code', strtoupper($data['referral_code']))->first();
            if (!$sponsor) return back()->withErrors(['referral_code' => 'Invalid referral code'])->withInput();
        }

        $myCode = $this->generateCode();

        $id = DB::table('users')->insertGetId([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password'      => Hash::make($data['password']),
            'referral_code' => $myCode,
            'sponsor_id'    => $sponsor?->id,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        // Bump team counters up the chain
        if ($sponsor) {
            DB::table('users')->where('id', $sponsor->id)->increment('team_l1_count');
            $cursor = $sponsor->sponsor_id;
            $level = 2;
            while ($cursor && $level <= 3) {
                DB::table('users')->where('id', $cursor)->increment('team_l' . $level . '_count');
                $cursor = DB::table('users')->where('id', $cursor)->value('sponsor_id');
                $level++;
            }
        }

        Auth::guard('web')->loginUsingId($id);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', "Welcome! Your referral code: {$myCode}");
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function generateCode(): string
    {
        do {
            $code = 'PST' . strtoupper(Str::random(6));
        } while (DB::table('users')->where('referral_code', $code)->exists());
        return $code;
    }
}