@extends('admin.layouts.app')
@section('title','Withdrawals')

@section('content')
<div class="ph" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:10px">
  <div><h1>Withdrawals</h1><p>Approve after you send the payout externally</p></div>
  <div class="row" style="flex:0 0 auto">
    <a href="{{ route('admin.withdrawals.index', ['status'=>'pending']) }}" class="btn {{ $status==='pending'?'':'o' }} sm">Pending</a>
    <a href="{{ route('admin.withdrawals.index', ['status'=>'approved']) }}" class="btn {{ $status==='approved'?'':'o' }} sm">Approved</a>
    <a href="{{ route('admin.withdrawals.index', ['status'=>'rejected']) }}" class="btn {{ $status==='rejected'?'':'o' }} sm">Rejected</a>
    <a href="{{ route('admin.withdrawals.index', ['status'=>'all']) }}" class="btn {{ $status==='all'?'':'o' }} sm">All</a>
  </div>
</div>

<div class="card mt">
  @if($rows->isEmpty())
    <div class="empty">No withdrawals in this view</div>
  @else
    <table>
      <thead><tr><th>#</th><th>User</th><th>Gross</th><th>Fee</th><th>Net</th><th>Network</th><th>Address</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        @foreach($rows as $w)
          <tr>
            <td>{{ $w->id }}</td>
            <td>{{ $w->user_name }}<div style="font-size:11px;color:var(--s)">{{ $w->user_email }}</div></td>
            <td><b>{{ number_format((float)$w->amount, 2) }}</b></td>
            <td>{{ number_format((float)$w->fee_amount, 2) }}</td>
            <td style="color:var(--li)"><b>{{ number_format((float)$w->net_amount, 2) }}</b></td>
            <td><span class="tag tb">{{ $w->network }}</span></td>
            <td class="mono" style="max-width:180px">{{ $w->wallet_address }}</td>
            <td style="font-size:11.5px;color:var(--s)">{{ $w->created_at }}</td>
            <td><span class="tag {{ $w->status==='approved'?'tg':($w->status==='rejected'?'tr2':'to') }}">{{ $w->status }}</span></td>
            <td>
              @if($w->status === 'pending')
                <div style="display:flex;gap:6px;flex-wrap:wrap">
                  <form method="POST" action="{{ route('admin.withdrawals.approve', $w->id) }}" onsubmit="return confirm('Mark as PAID for {{ $w->net_amount }} USDT? Make sure you have sent the crypto.')">
                    @csrf
                    <input type="hidden" name="payout_tx" value="">
                    <button class="btn g sm">Mark paid</button>
                  </form>
                  <form method="POST" action="{{ route('admin.withdrawals.reject', $w->id) }}" onsubmit="return confirm('Reject & refund {{ $w->amount }} USDT?')">
                    @csrf<button class="btn r sm">Reject</button>
                  </form>
                </div>
              @else
                <span style="color:var(--s);font-size:12px">{{ $w->reviewed_at ?? '—' }}</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection