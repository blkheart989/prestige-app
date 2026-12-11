@extends('layouts.app')
@section('title','Login')

@section('content')
<div class="pad" style="padding-top:calc(30px + env(safe-area-inset-top))!important;min-height:100vh;display:flex;flex-direction:column;justify-content:center">
  <div class="lg2" style="font-size:22px"><i>₮</i>Prestige</div>
  <h1 class="hl" style="margin:18px 0 6px">Grow your <em>USDT</em><br>with a team.</h1>
  <p class="sub">3-level referral · daily plan returns · admin-approved payouts</p>

  <div class="tabs">
    <a href="{{ route('login') }}" class="on">Login</a>
    <a href="{{ route('register') }}">Register</a>
  </div>

  @if($errors->any())
    <div class="flash err" style="position:static;margin-top:14px;transform:none">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div class="fld"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div class="fld"><label>Password</label><input type="password" name="password" required></div>
    <div style="display:flex;align-items:center;gap:8px;margin-top:14px">
      <input type="checkbox" name="remember" value="1" id="rm" style="width:16px;height:16px">
      <label for="rm" class="sub" style="margin:0">Remember me</label>
    </div>
    <button class="btn w" type="submit" style="margin-top:18px">Login</button>
  </form>
</div>
@endsection