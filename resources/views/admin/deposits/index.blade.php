@extends('admin.layouts.app')
@section('title','Deposits')

@section('content')
<div class="ph" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:10px">
  <div><h1>Deposits</h1><p>Approve or reject user-submitted USDT deposits</p></div>
  <div class="row" style="flex:0 0 auto">
    <a href="{{ route('admin.deposits.index', ['status'=>'pending']) }}" class="btn {{ $status==='pending'?'':'o' }} sm">Pending</a>
    <a href="{{ route('admin.deposits.index', ['status'=>'approved']) }}" class="btn {{ $status==='approved'?'':'o' }} sm">Approved</a>
    <a href="{{ route('admin.deposits.index', ['status'=>'rejected']) }}" class="btn {{ $status==='rejected'?'':'o' }} sm">Rejected</a>
    <a href="{{ route('admin.deposits.index', ['status'=>'all']) }}" class="btn {{ $status==='all'?'':'o' }} sm">All</a>
  </div>
</div>

<div class="card mt">
  @if($rows->isEmpty())
    <div class="empty">No deposits in this view</div>
  @else
    <table>
      <thead><tr><th>#</th><th>User</th><th>Amount</th><th>Network</th><th>TX hash</th><th>Proof</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        @foreach($rows as $d)
          <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->user_name }}<div style="font-size:11px;color:var(--s)">{{ $d->user_email }}</div></td>
            <td><b>{{ number_format((float)$d->amount, 2) }}</b></td>
            <td><span class="tag tb">{{ $d->network }}</span></td>
            <td class="mono" style="max-width:180px">{{ $d->tx_hash }}</td>
            <td>
              @if($d->screenshot_path)
                <a href="{{ asset('storage/'.$d->screenshot_path) }}" target="_blank" class="cb" style="color:var(--cy);font-size:12px">View</a>
              @else
                <span style="color:var(--s);font-size:12px">—</span>
              @endif
            </td>
            <td style="font-size:11.5px;color:var(--s)">{{ $d->created_at }}</td>
            <td><span class="tag {{ $d->status==='approved'?'tg':($d->status==='rejected'?'tr2':'to') }}">{{ $d->status }}</span></td>
            <td>
              @if($d->status === 'pending')
                <div style="display:flex;gap:6px">
                  <form method="POST" action="{{ route('admin.deposits.approve', $d->id) }}" onsubmit="return confirm('Approve {{ $d->amount }} USDT?')">
                    @csrf<button class="btn g sm">Approve</button>
                  </form>
                  <form method="POST" action="{{ route('admin.deposits.reject', $d->id) }}" onsubmit="return confirm('Reject this deposit?')">
                    @csrf<button class="btn r sm">Reject</button>
                  </form>
                </div>
              @else
                <span style="color:var(--s);font-size:12px">{{ $d->reviewed_at ?? '—' }}</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection