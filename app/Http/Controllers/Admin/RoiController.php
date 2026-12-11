<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RoiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoiController extends Controller
{
    public function index()
    {
        $batches = DB::table('roi_batches')->orderByDesc('batch_date')->limit(60)->get();
        return view('admin.roi.index', compact('batches'));
    }

    public function credit(Request $request)
    {
        $request->validate(['batch_date' => 'required|date_format:Y-m-d']);
        try {
            $res = RoiService::creditDailyBatch($request->input('batch_date'), Auth::guard('admin')->id());
            $msg = $res['skipped']
                ? "Already credited for {$request->input('batch_date')} — nothing to do."
                : "Credited {$res['credits']} investments · total {$res['amount']} USDT.";
            return back()->with('success', $msg);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}