<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public function index()
    {
        $plans = DB::table('plans')->orderBy('sort_order')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:60',
            'icon'          => 'nullable|string|max:20',
            'min_amount'    => 'required|numeric|min:0',
            'max_amount'    => 'required|numeric|gt:min_amount',
            'daily_percent' => 'required|numeric|min:0|max:100',
            'duration_days' => 'required|integer|min:1',
            'is_active'     => 'nullable|boolean',
        ]);
        $data['icon'] = $data['icon'] ?? '🥉';
        $data['is_active'] = $request->boolean('is_active') ? 1 : 0;
        DB::table('plans')->where('id', $id)->update($data + ['updated_at' => now()]);
        return back()->with('success', 'Plan updated.');
    }
}