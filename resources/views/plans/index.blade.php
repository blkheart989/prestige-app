@extends('layouts.app')
@section('title','Plans')

@section('content')
<div class="pad">
  <div class="ph"><h1>Plans</h1><p>Daily ROI · fixed duration · USDT</p></div>

  @php $mx = max(array_map(fn($p)=>$p->daily_percent, $plans->toArray())) ?: 1; @endphp

  @foreach($plans as $i => $p)
    @php
      $totalReturn = $p->daily_percent * $p->duration_days;
      $icon = $p->icon ?: '🥉';
    @endphp
    <div class="gl sect tilt" style="animation:up .5s {{ $i*60 }}ms both">
      <div style="display:flex;align-items:center;gap:10px">
        <div class="pt" style="width:48px;height:48px;border-radius:16px;display:grid;place-items:center;font-size:24px;background:linear-gradient(135deg,rgba(139,92,255,.35),rgba(53,242,255,.2))">{{ $icon }}</div>
        <div style="flex:1">
          <b style="font-size:15px">{{ $p->name }}</b>
          <div class="sub" style="font-size:12px">{{ number_format((float)$p->min_amount,2) }} – {{ number_format((float)$p->max_amount,2) }} USDT</div>
        </div>
        <span class="badge">{{ $p->daily_percent }}% / day</span>
      </div>

      <div class="race">
        <div class="rl"><b>{{ $p->daily_percent }}%</b><small>daily ROI</small></div>
        <div class="rb"><i class="lo" style="--w:{{ ($p->daily_percent/$mx)*100 }}%"></i><span>{{ $p->daily_percent }}%</span></div>
      </div>
      <div class="race">
        <div class="rl"><b>{{ number_format($totalReturn, 1) }}%</b><small>total return</small></div>
        <div class="rb"><i style="--w:{{ min(100, $totalReturn/2) }}%"></i><span>{{ number_format($totalReturn, 0) }}%</span></div>
      </div>

      <div style="display:flex;gap:8px;margin-top:12px">
        <button class="btn o" style="flex:1" type="button" onclick="openPlan({{ $p->id }})">Details</button>
        <button class="btn" style="flex:1" type="button" onclick="openBuy({{ $p->id }})">Buy</button>
      </div>
    </div>
  @endforeach

  <p class="note">
    Percentages, durations and limits are all editable from the admin panel. ROI is credited per active investment, once per day, only when admin triggers the batch.
  </p>
</div>

<div id="sheet-ov" style="position:fixed;inset:0;background:rgba(3,3,14,.65);z-index:80;display:none;align-items:flex-end;backdrop-filter:blur(5px)" onclick="if(event.target===this)closeSheet()">
  <div id="sheet" style="background:linear-gradient(180deg,#171744,#0d0d26);border:1px solid var(--bd);border-bottom:0;width:100%;max-height:92%;overflow-y:auto;border-radius:30px 30px 0 0;padding:8px 18px calc(26px + env(safe-area-inset-bottom))"></div>
</div>
@endsection

@push('scripts')
<script>
const plans = @json($plans);
const userBalance = {{ (float)$u->balance }};
function openSheet(html){
  document.getElementById('sheet').innerHTML = '<div style="width:44px;height:5px;background:rgba(255,255,255,.25);border-radius:9px;margin:4px auto 12px"></div>' + html;
  document.getElementById('sheet-ov').style.display = 'flex';
}
function closeSheet(){ document.getElementById('sheet-ov').style.display = 'none'; }

function openPlan(id){
  const p = plans.find(x => x.id == id);
  const minDaily = (p.min_amount * p.daily_percent / 100).toFixed(2);
  openSheet(`
    <h3 style="font-size:20px">${p.name} plan</h3>
    <p class="sub">${(+p.min_amount).toFixed(2)} – ${(+p.max_amount).toFixed(2)} USDT</p>
    <div class="kv"><span>Daily ROI</span><b>${p.daily_percent}%</b></div>
    <div class="kv"><span>Duration</span><b>${p.duration_days} days</b></div>
    <div class="kv"><span>Total return</span><b>${(p.daily_percent*p.duration_days).toFixed(1)}%</b></div>
    <div class="kv"><span>On ${(+p.min_amount).toFixed(0)} USDT</span><b>${minDaily} / day</b></div>
    <button class="btn w" style="margin-top:14px" onclick="openBuy(${p.id})">Buy this plan</button>
    <button class="btn o w" style="margin-top:10px" onclick="closeSheet()">Close</button>
  `);
}

function openBuy(id){
  const p = plans.find(x => x.id == id);
  openSheet(`
    <h3 style="font-size:20px">Buy ${p.name}</h3>
    <p class="sub">Balance: ${userBalance.toFixed(2)} USDT</p>
    <form method="POST" action="/plans/${p.id}/buy">
      <input type="hidden" name="_token" value="{{ csrf_token() }}">
      <div class="fld"><label>Amount (USDT) — min ${(+p.min_amount).toFixed(0)}, max ${(+p.max_amount).toFixed(0)}</label>
        <input id="buy-amt" name="amount" type="number" step="0.00000001" value="${p.min_amount}" oninput="preview(${p.id})" required>
      </div>
      <div id="prev" style="margin-top:10px"></div>
      <button class="btn w" style="margin-top:14px" type="submit">Confirm purchase</button>
      <button class="btn o w" style="margin-top:10px" type="button" onclick="closeSheet()">Cancel</button>
    </form>
  `);
  preview(id);
}

function preview(id){
  const p = plans.find(x => x.id == id);
  const v = parseFloat(document.getElementById('buy-amt').value) || 0;
  const d = v * p.daily_percent / 100;
  const t = d * p.duration_days;
  const ok = v >= +p.min_amount && v <= +p.max_amount && v <= userBalance;
  document.getElementById('prev').innerHTML = `
    <div style="padding:12px;border-radius:14px;font-size:13px;${ok ? 'background:rgba(53,242,255,.12);color:var(--cy)' : 'background:rgba(255,179,71,.14);color:var(--or)'}">
      ${ok ? '✓ Ready' : '⚠ Check amount / balance'}
      <div style="font-size:12px;margin-top:4px;opacity:.9">Daily ${d.toFixed(2)} USDT · Total ${t.toFixed(2)} over ${p.duration_days} days</div>
    </div>`;
}
</script>
@endpush