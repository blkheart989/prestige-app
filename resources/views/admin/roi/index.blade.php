@extends('admin.layouts.app')
@section('title','ROI Batches')

@section('content')
<div class="ph"><h1>Daily ROI</h1><p>Credit every active investment once for the chosen date</p></div>

<div class="card mt">
  <h3>⚡ Credit ROI batch</h3>
  <form method="POST" action="{{ route('admin.roi.credit') }}" onsubmit="return confirm('Credit ROI for this date now? This cannot be undone.')">
    @csrf
    <div class="row">
      <div class="fld" style="flex:2"><label>Batch date</label>
        <input type="date" name="batch_date" value="{{ now()->toDateString() }}" required>
      </div>
      <div style="display:flex;align-items:flex-end;flex:1"><button class="btn" type="submit" style="width:100%">Credit now</button></div>
    </div>
  </form>
  <p class="hint">Safe: unique <span class="mono">batch_date</span> prevents double-crediting. Re-running a partially-completed batch skips already-paid investments automatically.</p>
</div>

<div class="card mt">
  <h3>Recent batches</h3>
  @if($batches->isEmpty())
    <div class="empty">No batches yet</div>
  @else
    <table>
      <thead><tr><th>Date</th><th>Credits</th><th>Total USDT</th><th>Status</th><th>Created</th></tr></thead>
      <tbody>
        @foreach($batches as $b)
          <tr>
            <td><b>{{ $b->batch_date }}</b></td>
            <td>{{ $b->total_credits }}</td>
            <td>{{ number_format((float)$b->total_amount, 2) }}</td>
            <td><span class="tag {{ $b->status === 'completed' ? 'tg' : ($b->status === 'failed' ? 'tr2' : 'to') }}">{{ $b->status }}</span></td>
            <td class="mono">{{ $b->created_at }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection
