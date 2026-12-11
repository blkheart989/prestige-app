@extends('layouts.app')
@section('title','Team')

@section('content')
<div class="pad">
  <div class="ph"><h1>My Team</h1><p>3-level commission on every plan purchase</p></div>

  <div class="gb" style="margin-top:14px"><div class="in" style="padding:16px">
    <small class="sub">TEAM COMMISSION EARNED</small>
    <div class="bal" style="font-size:34px">{{ number_format((float)$u->total_commission_earned, 2) }}</div>
    <div class="two" style="margin:0">
      <div><small>Total members</small><b>{{ $u->team_l1_count + $u->team_l2_count + $u->team_l3_count }}</b></div>
      <div><small>Commission events</small><b>{{ $commissions->count() }}</b></div>
    </div>
  </div></div>

  <div class="gl" style="display:flex;align-items:center;gap:12px;padding:14px;margin-top:14px">
    <div style="flex:1;min-width:0">
      <b style="display:block">Code {{ $u->referral_code }}</b>
      <span class="sub" style="font-size:12px">upline: {{ $u->sponsor_name ?? '—' }}</span>
    </div>
    <button class="cb" onclick="copyText('{{ url('/register?ref='.$u->referral_code) }}')">Copy</button>
  </div>

  <div class="st">Levels</div>
  @php
    $levels = [
      [1, setting('comm_l1_percent',31), $u->team_l1_count, '🥇'],
      [2, setting('comm_l2_percent',21), $u->team_l2_count, '🥈'],
      [3, setting('comm_l3_percent',7),  $u->team_l3_count, '🥉'],
    ];
  @endphp
  @foreach($levels as $l)
    <div class="gl li">
      <span class="e">{{ $l[3] }}</span>
      <div>
        <b>Level {{ $l[0] }} — {{ $l[1] }}%</b>
        <span>{{ $l[2] }} members · one-time on purchase</span>
      </div>
      <span class="badge">{{ $l[1] }}%</span>
    </div>
  @endforeach

  <div class="st">Commission history</div>
  @forelse($commissions as $c)
    <div class="gl li">
      <span class="e">💸</span>
      <div>
        <b>+{{ number_format((float)$c->amount, 2) }} USDT · Level {{ $c->level }} ({{ $c->percent }}%)</b>
        <span>{{ $c->from_name ?? 'user' }} bought {{ number_format((float)$c->base_amount, 2) }} USDT · {{ \Carbon\Carbon::parse($c->created_at)->format('d M') }}</span>
      </div>
    </div>
  @empty
    <div class="gl em2">
      No commissions yet.<br><br>
      Share your referral link — when a downline buys a plan you earn {{ setting('comm_l1_percent',31) }}% instantly.
    </div>
  @endforelse

  <p class="note">Commission is paid <b>once</b> per purchase — not daily. Level 1 gets {{ setting('comm_l1_percent',31) }}%, level 2 gets {{ setting('comm_l2_percent',21) }}%, level 3 gets {{ setting('comm_l3_percent',7) }}%. All editable from admin.</p>
</div>
@endsection