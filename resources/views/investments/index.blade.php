@extends('layouts.app')
@section('title','Investments')

@section('content')
<div class="pad">
  <div class="ph"><h1>Investments</h1><p>{{ $active->count() }} active · {{ $done->count() }} completed</p></div>

  @php
    $totalIn = $active->sum('amount') + $done->sum('amount');
    $totalEr = $active->sum('total_earned') + $done->sum('total_earned');
  @endphp
  <div class="gb" style="margin-top:14px"><div class="in" style="padding:16px">
    <div class="two" style="margin:0">
      <div><small>Invested</small><b>{{ number_format($totalIn, 2) }} USDT</b></div>
      <div><small>ROI earned</small><b>{{ number_format($totalEr, 2) }} USDT</b></div>
    </div>
  </div></div>

  <div class="st">Active</div>
  @forelse($active as $i => $inv)
    @php
      $pct = round($inv->days_credited / max(1, $inv->duration_days) * 100);
    @endphp
    <div class="gl sect" style="animation:up .5s {{ $i*60 }}ms both">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="flex:1">
          <b>{{ $inv->plan_name }} · {{ number_format((float)$inv->amount,2) }} USDT</b>
          <div class="sub" style="font-size:12px">Started {{ $inv->started_at }} · {{ $inv->daily_percent }}% daily</div>
        </div>
        <div class="ring" style="width:56px;height:56px;margin:0">
          <svg viewBox="0 0 96 96" width="56" height="56">
            <circle class="tr" cx="48" cy="48" r="42"/>
            <circle class="pg" cx="48" cy="48" r="42" style="--o:{{ 264*(1-$pct/100) }};stroke-width:12"/>
          </svg>
          <div style="font-size:12px">{{ $pct }}%</div>
        </div>
      </div>
      <div class="kv"><span>Days credited</span><b>{{ $inv->days_credited }} / {{ $inv->duration_days }}</b></div>
      <div class="kv"><span>Earned so far</span><b>{{ number_format((float)$inv->total_earned, 2) }} USDT</b></div>
      <div class="kv"><span>Daily credit</span><b>{{ number_format((float)$inv->daily_amount, 2) }} USDT</b></div>
    </div>
  @empty
    <div class="gl em2">No active investments.<br><br><a href="{{ route('plans.index') }}" class="btn">Buy a plan</a></div>
  @endforelse

  <div class="st">Completed</div>
  @forelse($done as $inv)
    <div class="gl li">
      <span class="e">✅</span>
      <div>
        <b>{{ $inv->plan_name }} · {{ number_format((float)$inv->amount,2) }} USDT</b>
        <span>Total earned {{ number_format((float)$inv->total_earned,2) }} USDT</span>
      </div>
    </div>
  @empty
    <div class="gl em2">Nothing completed yet</div>
  @endforelse

  <p class="note">Each active investment is credited once per calendar day by the admin batch. Multiple plans = multiple credits per day.</p>
</div>
@endsection