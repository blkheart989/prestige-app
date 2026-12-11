<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function markAllRead()
    {
        DB::table('notifications')->where('user_id', Auth::id())->where('is_read', 0)->update([
            'is_read' => 1,
            'read_at' => now(),
        ]);
        return back();
    }
}