@extends('layouts.app')
@section('title','Deposit')

@section('content')
<div class="pad">
  <div class="ph"><h1>Deposit</h1><p>USDT · manual approval by admin</p></div>

  @if($addr)
  <div class="gl sect" style="margin-top:14px">
    <div style="font-size:12px;color:var(--s);font-weight:700;letter-spacing:.5px">SEND USDT TO</div>
    <div style="display:flex;align-items:center;gap:10px;margin-top:8px">
      <code style="flex:1;font-size:11.5px;word-break:break-all;background:rgba(255,255,255,.06);padding:10px;border-radius:10px">{{ $addr }}</code>
      <button class="cb" onclick="copyText('{{ $addr }}')">Copy</button>
    </div>
  </div>
  @endif

  <div class="st">New deposit</div>
  <form method="POST" action="{{ route('deposits.store') }}" enctype="multipart/form-data" class="gl sect">
    @csrf
    <div class="fld"><label>Network</label>
      <select name="network" required>
        @foreach($networks as $n)<option>{{ $n }}</option>@endforeach
      </select>
    </div>
    <div class="fld"><label>Amount sent (USDT) — min {{ $min }}</label>
      <input name="amount" type="number" step="0.00000001" min="{{ $min }}" required>
    </div>
    <div class="fld"><label>Transaction hash</label>
      <input name="tx_hash" required placeholder="0x… / T…" maxlength="120">
    </div>
    <div class="fld"><label>Proof screenshot (optional)</label>
      <input name="screenshot" type="file" accept="image/*" style="padding:9px">
    </div>
    <button class="btn w" type="submit" style="margin-top:12px">Submit deposit</button>
  </form>

  <div class="st">History</div>
  @forelse($history as $d)
    <div class="gl li">
      <span class="e">{{ $d->status === 'approved' ? '✅' : ($d->status === 'rejected' ? '❌' : '⏳') }}</span>
      <div>
        <b>{{ number_format((float)$d->amount, 2) }} USDT · {{ $d->network }}</b>
        <span>{{ $d->tx_hash }} · {{ \Carbon\Carbon::parse($d->created_at)->format('d M, H:i') }}</span>
        <span class="tag {{ $d->status === 'approved' ? 'tg' : ($d->status === 'rejected' ? 'tr2' : 'to') }}">{{ ucfirst($d->status) }}</span>
      </div>
    </div>
  @empty
    <div class="gl em2">No deposits yet</div>
  @endforelse

  <p class="note">Admin verifies every deposit against the transaction hash before crediting your balance.</p>
</div>
@endsection