@extends('layouts.app')
@section('title','Withdraw')

@section('content')
<div class="pad">
  <div class="ph"><h1>Withdraw</h1><p>Available: {{ number_format($balance, 2) }} USDT</p></div>

  <div class="st">New withdrawal</div>
  <form method="POST" action="{{ route('withdrawals.store') }}" class="gl sect">
    @csrf
    <div class="fld"><label>Network</label>
      <select name="network" required>
        @foreach($networks as $n)<option>{{ $n }}</option>@endforeach
      </select>
    </div>
    <div class="fld"><label>Amount (USDT) — min {{ $min }}</label>
      <input id="wd-amt" name="amount" type="number" step="0.00000001" min="{{ $min }}" required oninput="wdPrev()">
    </div>
    <div class="fld"><label>Your wallet address</label>
      <input name="address" required placeholder="T… / 0x…" maxlength="120">
    </div>
    <div id="wd-prev" style="margin-top:10px"></div>
    <button class="btn w" type="submit" style="margin-top:12px">Request withdrawal</button>
  </form>

  <p class="note">Fee {{ $fee }}% · admin approves manually · your balance is deducted on request and refunded automatically if rejected.</p>

  <div class="st">History</div>
  @forelse($history as $w)
    <div class="gl li">
      <span class="e">{{ $w->status === 'approved' ? '✅' : ($w->status === 'rejected' ? '↩️' : '⏳') }}</span>
      <div>
        <b>{{ number_format((float)$w->amount, 2) }} USDT → net {{ number_format((float)$w->net_amount, 2) }}</b>
        <span>{{ $w->network }} · {{ \Carbon\Carbon::parse($w->created_at)->format('d M, H:i') }}</span>
        <span class="tag {{ $w->status === 'approved' ? 'tg' : ($w->status === 'rejected' ? 'tr2' : 'to') }}">{{ ucfirst($w->status) }}</span>
      </div>
    </div>
  @empty
    <div class="gl em2">No withdrawals yet</div>
  @endforelse
</div>
@endsection

@push('scripts')
<script>
const wdBalance = {{ (float)$balance }};
const wdFee = {{ (float)$fee }};
const wdMin = {{ (float)$min }};
function wdPrev(){
  const v = parseFloat(document.getElementById('wd-amt').value) || 0;
  const fee = v * wdFee / 100;
  const net = v - fee;
  const ok = v >= wdMin && v <= wdBalance;
  document.getElementById('wd-prev').innerHTML = `
    <div style="padding:12px;border-radius:14px;font-size:13px;${ok ? 'background:rgba(53,242,255,.12);color:var(--cy)' : 'background:rgba(255,179,71,.14);color:var(--or)'}">
      ${ok ? '✓ You receive' : '⚠ Check amount / balance'}
      <div style="font-size:12px;margin-top:4px;opacity:.9">Fee ${wdFee}% (${fee.toFixed(2)}) · Net ${net > 0 ? net.toFixed(2) : '0.00'} USDT</div>
    </div>`;
}
</script>
@endpush