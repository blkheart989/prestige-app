@extends('layouts.app')
@section('title','Forex')

@section('content')
<div class="pad">
  <div class="ph"><h1>Forex</h1><p>Signals posted by the trading desk</p></div>

  <div class="gl tile" style="margin-top:14px;text-align:left">
    <div style="font-size:38px;animation:bob 3.4s ease-in-out infinite">💱</div>
    <b style="font-size:16px;display:block;margin-top:6px">Prestige trading desk</b>
    <span class="sub" style="font-size:12.5px">Signals are informational only. They are not tied to your plan balance.</span>
  </div>

  @php $embed = setting('forex_embed_url', ''); @endphp
  @if($embed)
    <div class="gl" style="margin-top:14px;padding:0;overflow:hidden;border-radius:20px">
      <iframe src="{{ $embed }}" style="width:100%;height:340px;border:0;display:block" loading="lazy"></iframe>
    </div>
  @endif

  <div class="st">Live signals</div>
  @forelse($signals as $f)
    <div class="gl sect">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <b>{{ $f->pair }}</b>
        <span class="tag {{ $f->side === 'LONG' ? 'tg' : 'tr2' }}">{{ $f->side }}</span>
      </div>
      @if($f->title)
        <div style="font-size:13px;font-weight:600;margin-top:6px">{{ $f->title }}</div>
      @endif
      <div class="sub" style="font-size:12.5px;margin-top:6px;line-height:1.55;white-space:pre-line">{{ $f->body }}</div>
      <div class="sub" style="font-size:11.5px;margin-top:8px">{{ \Carbon\Carbon::parse($f->created_at)->diffForHumans() }}</div>
    </div>
  @empty
    <div class="gl em2">No signals yet</div>
  @endforelse

  <p class="note">Nothing on this page is financial advice. Trading involves risk of loss.</p>
</div>
@endsection