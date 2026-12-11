@extends('admin.layouts.app')
@section('title','Users')

@section('content')
<div class="ph"><h1>Users</h1><p>{{ $rows->total() }} total — search by name, email, referral code</p></div>

<form method="GET" action="{{ route('admin.users.index') }}" class="card mt">
  <div class="row">
    <div class="fld" style="flex:4;margin:0"><input name="q" value="{{ $q }}" placeholder="Search..."></div>
    <button class="btn" style="flex:0 0 auto" type="submit">Search</button>
    @if($q)<a href="{{ route('admin.users.index') }}" class="btn o" style="flex:0 0 auto">Clear</a>@endif
  </div>
</form>

<div class="card mt">
  @if($rows->isEmpty())
    <div class="empty">No users match</div>
  @else
    <table>
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Referral</th><th>Balance</th><th>Team</th><th>Status</th><th>Joined</th><th></th></tr></thead>
      <tbody>
        @foreach($rows as $u)
          <tr>
            <td>{{ $u->id }}</td>
            <td><b>{{ $u->name }}</b></td>
            <td style="font-size:12.5px">{{ $u->email }}</td>
            <td class="mono">{{ $u->referral_code }}</td>
            <td><b style="color:var(--li)">{{ number_format((float)$u->balance, 2) }}</b></td>
            <td style="font-size:12px">{{ $u->team_l1_count }}/{{ $u->team_l2_count }}/{{ $u->team_l3_count }}</td>
            <td><span class="tag {{ $u->status === 'active' ? 'tg' : ($u->status === 'banned' ? 'tr2' : 'to') }}">{{ $u->status }}</span></td>
            <td style="font-size:11.5px;color:var(--s)">{{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}</td>
            <td><a href="{{ route('admin.users.show', $u->id) }}" class="btn o sm">Open</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <div class="pagination">{{ $rows->withQueryString()->links() }}</div>
  @endif
</div>
@endsection