@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="pad">
  <div class="bar">
    <div class="lg2"><i>₮</i>Prestige</div>
    <span class="sp"></span>
    <a href="{{ route('profile.index') }}" class="ib gl">🔔</a>
  </div>

  <div class="gb tilt" style="margin-top:16px"><div class="in">
    <small class="sub" style="letter-spacing:.8px;font-weight:700">TOTAL BALANCE</small>
    <div class="bal">{{ number_format((float)$u->balance, 2) }}</div>
    <div class="two">
      <div><small>ROI earned</small><b>{{ number_format((float)$u->total_roi_earned, 2) }} USDT</b></div>
      <div><small>Commission</small><b>{{ number_format((float)$u->total_commission_earned, 2) }} USDT</b></div>
    </div>
    <div style="display:flex;gap:10px;margin-top:14px">
      <a href="{{ route('deposits.index') }}" class="btn" style="flex:1">＋ Deposit</a>
      <a href="{{ route('withdrawals.index') }}" class="btn o" style="flex:1">↗ Withdraw</a>
    </div>
  </div></div>

  @php
    $firstActive = $activeInvestments->first();
    $pct = $firstActive ? round($firstActive->days_credited / max(1,$firstActive->duration_days) * 100) : 0;
    $credited = $todayBatch ? true : false;
  @endphp
  <div class="bento">
    <div class="gl tile">
      <div class="ring">
        <svg viewBox="0 0 96 96" width="96" height="96">
          <circle class="tr" cx="48" cy="48" r="42"/>
          <circle class="pg" cx="48" cy="48" r="42" style="--o:{{ 264*(1-$pct/100) }};stroke:{{ $credited ? 'var(--li)' : 'var(--or)' }}"/>
        </svg>
        <div>{{ $credited ? '✓' : '⏳' }}</div>
      </div>
      <small>{{ $credited ? 'ROI credited today' : 'Awaiting admin credit' }}</small>
      <b style="font-size:13px">{{ $firstActive ? 'Day '.$firstActive->days_credited.' / '.$firstActive->duration_days : 'No active plan' }}</b>
    </div>
    <div class="gl tile">
      <div style="font-size:40px;line-height:1.3;animation:bob 3.4s ease-in-out infinite">⏱️</div>
      <small>Next cycle in (IST)</small>
      <b style="font-variant-numeric:tabular-nums" id="ist-timer">--:--:--</b>
    </div>
  </div>

  <div class="quick">
    <a href="{{ route('plans.index') }}" class="gl"><i>📈</i>Buy plan</a>
    <a href="{{ route('team.index') }}" class="gl"><i>👥</i>My team</a>
    <a href="{{ route('forex.index') }}" class="gl"><i>💱</i>Forex</a>
    <a href="{{ route('investments.index') }}" class="gl"><i>💼</i>Investments</a>
    <a href="{{ route('deposits.index') }}" class="gl"><i>⬇️</i>Deposit</a>
    <a href="{{ route('profile.index') }}" class="gl"><i>👤</i>Profile</a>
  </div>

  <div class="st">Active plan <a href="{{ route('investments.index') }}">Details</a></div>
  @if($firstActive)
  <a href="{{ route('investments.index') }}" class="gl pr tilt">
    <div class="pt">{{ $firstActive->plan_icon ?? '🥉' }}</div>
    <div class="pm">
      <b>{{ $firstActive->plan_name }} · {{ number_format((float)$firstActive->amount, 2) }} USDT</b>
      <span>{{ $firstActive->daily_percent }}% daily · {{ $firstActive->duration_days }} days</span>
      <div>
        <strong>{{ number_format((float)$firstActive->total_earned, 2) }} USDT</strong>
        <span class="tag tb">{{ $firstActive->days_credited }}/{{ $firstActive->duration_days }} credited</span>
      </div>
    </div>
    <span class="cb">View</span>
  </a>
  @else
  <div class="gl em2">No active plan yet.<br><br><a href="{{ route('plans.index') }}" class="btn">Choose a plan</a></div>
  @endif

  <div class="st">Referral link</div>
  <div class="gl" style="display:flex;align-items:center;gap:12px;padding:14px">
    <div style="flex:1;min-width:0">
      <b style="display:block">Your code: {{ $u->referral_code }}</b>
      <span class="sub" style="font-size:12px">Earn {{ setting('comm_l1_percent',31) }}% / {{ setting('comm_l2_percent',21) }}% / {{ setting('comm_l3_percent',7) }}% on 3 levels</span>
    </div>
    <button class="cb" onclick="copyText('{{ url('/register?ref='.$u->referral_code) }}')">Copy</button>
  </div>

  <div class="st">Latest forex signal <a href="{{ route('forex.index') }}">All</a></div>
  @if($forexLatest)
    <div class="gl li">
      <span class="e">💱</span>
      <div>
        <b>{{ $forexLatest->pair }} · {{ $forexLatest->side }}</b>
        <span>{{ \Illuminate\Support\Str::limit($forexLatest->body, 80) }}</span>
      </div>
    </div>
  @else
    <div class="gl em2">No signals yet</div>
  @endif

  <p class="note">Daily ROI is credited only when admin triggers the batch. All plan values, fees and percentages come from the admin panel in real time.</p>
</div>
@endsection

@push('scripts')
<script>
function updateIstTimer() {
  const now = new Date();
  const ist = new Date(now.getTime() + now.getTimezoneOffset()*60000 + 5.5*3600000);
  const e = new Date(ist); e.setHours(24,0,0,0);
  let secs = Math.max(0, Math.floor((e-ist)/1000));
  const z = x => String(x).padStart(2,'0');
  const el = document.getElementById('ist-timer');
  if (el) el.textContent = z(secs/3600|0)+':'+z(secs/60%60|0)+':'+z(secs%60);
}
setInterval(updateIstTimer, 1000); updateIstTimer();
</script>
@endpush