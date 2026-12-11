@extends('admin.layouts.app')
@section('title','Dashboard')

@section('content')
<div class="ph"><h1>Dashboard</h1><p>Live overview — all counts from DB</p></div>

<div class="grid" style="margin-top:18px">
  <div class="stat"><small>Total users</small><b>{{ number_format($stats['users']) }}</b></div>
  <div class="stat"><small>Active investments</small><b>{{ number_format($stats['active_inv']) }}</b></div>
  <div class="stat"><small>USDT in active plans</small><b>{{ number_format((float)$stats['total_inv'], 2) }}</b></div>
  <div class="stat"><small>Pending deposits</small><b>{{ number_format($stats['pending_dep']) }}</b></div>
  <div class="stat"><small>Pending withdrawals</small><b>{{ number_format($stats['pending_wd']) }}</b></div>
  <div class="stat"><small>Today's ROI batch</small>
    @if($stats['today_batch'])
      <b style="font-size:20px;color:var(--li)">✓ Done</b>
      <div style="font-size:12px;color:var(--s);margin-top:2px">{{ $stats['today_batch']->total_credits }} credits · {{ number_format((float)$stats['today_batch']->total_amount,2) }} USDT</div>
    @else
      <b style="font-size:20px;color:var(--or)">⏳ Pending</b>
      <div style="font-size:12px;color:var(--s);margin-top:2px"><a href="{{ route('admin.roi.index') }}" style="color:var(--cy)">Credit now →</a></div>
    @endif
  </div>
</div>

<div class="card mt">
  <h3>Quick actions</h3>
  <div class="row">
    <a href="{{ route('admin.roi.index') }}" class="btn">⚡ Credit Daily ROI</a>
    <a href="{{ route('admin.deposits.index') }}" class="btn o">Review deposits ({{ $stats['pending_dep'] }})</a>
    <a href="{{ route('admin.withdrawals.index') }}" class="btn o">Review withdrawals ({{ $stats['pending_wd'] }})</a>
    <a href="{{ route('admin.settings.index') }}" class="btn o">Edit commissions %</a>
  </div>
</div>

<div class="card mt">
  <h3>Reminders</h3>
  <ul style="list-style:none;font-size:13px;line-height:1.9;color:var(--s)">
    <li>• ROI batch uses unique <span class="mono">batch_date</span> — clicking twice is safe, but the second click does nothing.</li>
    <li>• Commissions are paid automatically when a user buys a plan (no manual action).</li>
    <li>• Withdrawal approvals do NOT send crypto — you send it externally and mark approved here.</li>
    <li>• Change admin password before going live.</li>
  </ul>
</div>
@endsection