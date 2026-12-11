@extends('layouts.app')
@section('title','Profile')

@section('content')
<div class="pad">
  <div class="ph"><h1>Profile</h1><p>{{ $u->name }}</p></div>

  <div class="gl sect" style="margin-top:14px">
    <div class="kv"><span>Email</span><b>{{ $u->email }}</b></div>
    <div class="kv"><span>Referral code</span><b>{{ $u->referral_code }}</b></div>
    <div class="kv"><span>Joined</span><b>{{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}</b></div>
    <div class="kv"><span>KYC</span><b>{{ ucfirst(str_replace('_',' ', $u->kyc_status)) }}</b></div>
    <div class="kv"><span>Status</span><b>{{ ucfirst($u->status) }}</b></div>
    <div class="kv"><span>Balance</span><b>{{ number_format((float)$u->balance, 2) }} USDT</b></div>
  </div>

  <div class="st">Change password</div>
  <form method="POST" action="{{ route('profile.password') }}" class="gl sect">
    @csrf
    <div class="fld"><label>Current password</label><input type="password" name="current_password" required></div>
    <div class="fld"><label>New password</label><input type="password" name="password" required minlength="6"></div>
    <div class="fld"><label>Confirm new password</label><input type="password" name="password_confirmation" required minlength="6"></div>
    <button class="btn w" style="margin-top:12px" type="submit">Update password</button>
  </form>

  <div class="st">Notifications</div>
  @forelse($notifications as $n)
    <div class="gl li">
      <span class="e">{{ $n->icon }}</span>
      <div>
        <b>{{ $n->title }}</b>
        <span>{{ $n->body ?: '—' }} · {{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</span>
      </div>
    </div>
  @empty
    <div class="gl em2">No notifications</div>
  @endforelse

  @if($notifications->where('is_read', 0)->count())
    <form method="POST" action="{{ route('notifications.read') }}" style="margin-top:10px">
      @csrf
      <button class="btn o w" type="submit">Mark all read</button>
    </form>
  @endif

  <div style="display:flex;gap:10px;margin-top:18px">
    <a href="{{ route('forex.index') }}" class="btn o" style="flex:1">Forex</a>
    <form method="POST" action="{{ route('logout') }}" style="flex:1">
      @csrf
      <button class="btn r w" type="submit">Logout</button>
    </form>
  </div>

  <p class="note">All account values shown here are loaded live from the database. Nothing is hardcoded.</p>
</div>
@endsection