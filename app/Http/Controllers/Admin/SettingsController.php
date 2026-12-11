<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        $groups = DB::table('settings')->orderBy('group')->orderBy('id')->get()->groupBy('group');
        return view('admin.settings.index', compact('groups'));
    }

    public function update(Request $request)
    {
        $payload = $request->input('settings', []);
        foreach ($payload as $key => $value) {
            DB::table('settings')->where('key', $key)->update([
                'value'      => $value,
                'updated_at' => now(),
            ]);
        }
        SettingsService::forget();
        return back()->with('success', 'Settings saved.');
    }
}