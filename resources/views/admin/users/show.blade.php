@extends('admin.layouts.app')
@section('title','User #'.$user->id)

@section('content')
<div class="ph"><h1>{{ $user->name }}</h1><p>{{ $user->email }} · referral {{ $user->referral_code }}</p></div>

<div class="grid" style="margin-top:16px">
  <div class="stat"><small>Balance</small><b>{{ number_format((float)$user->balance, 2) }}</b></div>
  <div class="stat"><small>Invested</small><b>{{ number_format((float)$user->total_invested, 2) }}</b></div>
  <div class="stat"><small>ROI earned</small><b>{{ number_format((float)$user->total_roi_earned, 2) }}</b></div>
  <div class="stat"><small>Commission</small><b>{{ number_format((float)$user->total_commission_earned, 2) }}</b></div>
  <div class="stat"><small>Team L1/L2/L3</small><b style="font-size:22px">{{ $user->team_l1_count }}/{{ $user->team_l2_count }}/{{ $user->team_l3_count }}</b></div>
  <div class="stat"><small>Status</small><b style="font-size:18px;color:{{ $user->status === 'active' ? 'var(--li)' : 'var(--rd)' }}">{{ ucfirst($user->status) }}</b></div>
</div>

<div class="card mt">
  <h3>Adjust balance</h3>
  <form method="POST" action="{{ route('admin.users.balance', $user->id) }}" onsubmit="return confirm('Apply this balance adjustment?')">
    @csrf
    <div class="row">
      <div class="fld"><label>Amount (positive = credit, negative = debit)</label><input type="number" step="0.00000001" name="amount" required placeholder="100 or -50"></div>
      <div class="fld" style="flex:2"><label>Reason (visible to user)</label><input name="reason" required placeholder="Bonus / correction / chargeback" maxlength="255"></div>
      <div style="display:flex;align-items:flex-end"><button class="btn" type="submit">Apply</button></div>
    </div>
  </form>
</div>

<div class="card mt">
  <h3>Set status</h3>
  <form method="POST" action="{{ route('admin.users.status', $user->id) }}" onsubmit="return confirm('Change user status?')">
    @csrf
    <div class="row">
      <div class="fld" style="flex:1"><select name="status">
        <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
        <option value="suspended" {{ $user->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
        <option value="banned" {{ $user->status === 'banned' ? 'selected' : '' }}>Banned</option>
      </select></div>
      <div style="display:flex;align-items:flex-end"><button class="btn" type="submit">Update status</button></div>
    </div>
  </form>
</div>

<div class="card mt">
  <h3>Investments ({{ count($invests) }})</h3>
  @if(empty($invests))
    <div class="empty">No investments</div>
  @else
    <table>
      <thead><tr><th>#</th><th>Amount</th><th>Daily %</th><th>Days</th><th>Credited</th><th>Earned</th><th>Status</th><th>Started</th></tr></thead>
      <tbody>
        @foreach($invests as $inv)
          <tr>
            <td>{{ $inv->id }}</td>
            <td>{{ number_format((float)$inv->amount, 2) }}</td>
            <td>{{ $inv->daily_percent }}%</td>
            <td>{{ $inv->duration_days }}</td>
            <td>{{ $inv->days_credited }}</td>
            <td style="color:var(--li)">{{ number_format((float)$inv->total_earned, 2) }}</td>
            <td><span class="tag {{ $inv->status === 'active' ? 'tb' : 'tg' }}">{{ $inv->status }}</span></td>
            <td style="font-size:11.5px;color:var(--s)">{{ $inv->started_at }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>

<div class="card mt">
  <h3>Transactions (latest 100)</h3>
  @if($txs->isEmpty())
    <div class="empty">No transactions</div>
  @else
    <table>
      <thead><tr><th>#</th><th>Type</th><th>Direction</th><th>Amount</th><th>Before</th><th>After</th><th>Description</th><th>When</th></tr></thead>
      <tbody>
        @foreach($txs as $t)
          <tr>
            <td>{{ $t->id }}</td>
            <td><span class="tag tb">{{ $t->type }}</span></td>
            <td><span class="tag {{ $t->direction === 'credit' ? 'tg' : 'tr2' }}">{{ $t->direction }}</span></td>
            <td><b>{{ number_format((float)$t->amount, 2) }}</b></td>
            <td class="mono">{{ number_format((float)$t->balance_before, 2) }}</td>
            <td class="mono">{{ number_format((float)$t->balance_after, 2) }}</td>
            <td style="font-size:12px">{{ $t->description }}</td>
            <td style="font-size:11px;color:var(--s)">{{ $t->created_at }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection