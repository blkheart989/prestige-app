@extends('layouts.app')
@section('title','Register')

@section('content')
<div class="pad" style="padding-top:calc(30px + env(safe-area-inset-top))!important;min-height:100vh;display:flex;flex-direction:column;justify-content:center">
  <div class="lg2" style="font-size:22px"><i>₮</i>Prestige</div>
  <h1 class="hl" style="margin:18px 0 6px">Join and start<br><em>earning today.</em></h1>
  <p class="sub">No fees to sign up. Refer friends to earn {{ setting('comm_l1_percent',31) }}/{{ setting('comm_l2_percent',21) }}/{{ setting('comm_l3_percent',7) }}%.</p>

  <div class="tabs">
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}" class="on">Register</a>
  </div>

  @if($errors->any())
    <div class="flash err" style="position:static;margin-top:14px;transform:none">{{ $errors->first() }}</div>
  @endif

  <form method="POST" action="{{ route('register.post') }}">
    @csrf
    <div class="fld"><label>Full name</label><input type="text" name="name" value="{{ old('name') }}" required autofocus></div>
    <div class="fld"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
    <div class="fld"><label>Password</label><input type="password" name="password" required minlength="6"></div>
    <div class="fld"><label>Confirm password</label><input type="password" name="password_confirmation" required minlength="6"></div>
    <div class="fld"><label>Referral code (optional)</label><input type="text" name="referral_code" value="{{ old('referral_code', $ref ?? '') }}" style="text-transform:uppercase"></div>
    <button class="btn w" type="submit" style="margin-top:18px">Create account</button>
  </form>
</div>
@endsection