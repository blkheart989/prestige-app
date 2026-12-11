@extends('admin.layouts.app')
@section('title','Forex Signals')

@section('content')
<div class="ph"><h1>Forex Signals</h1><p>Post signals for all users to see</p></div>

<div class="card mt">
  <h3>New signal</h3>
  <form method="POST" action="{{ route('admin.forex.store') }}">
    @csrf
    <div class="row">
      <div class="fld"><label>Pair</label><input name="pair" placeholder="BTC/USDT" required maxlength="20"></div>
      <div class="fld" style="flex:0 0 160px"><label>Side</label>
        <select name="side"><option>LONG</option><option>SHORT</option></select>
      </div>
      <div class="fld" style="flex:2"><label>Title (optional)</label><input name="title" maxlength="120"></div>
    </div>
    <div class="fld"><label>Details</label><textarea name="body" placeholder="Entry 61,200 · TP 64,800 · SL 59,400 · risk 2%" required></textarea></div>
    <button class="btn mt" type="submit">Post signal</button>
  </form>
</div>

<div class="card mt">
  <h3>All signals</h3>
  @if($signals->isEmpty())
    <div class="empty">No signals yet</div>
  @else
    <table>
      <thead><tr><th>#</th><th>Pair</th><th>Side</th><th>Title</th><th>Body</th><th>Active</th><th>Posted</th><th></th></tr></thead>
      <tbody>
        @foreach($signals as $s)
          <tr>
            <td>{{ $s->id }}</td>
            <td><b>{{ $s->pair }}</b></td>
            <td><span class="tag {{ $s->side === 'LONG' ? 'tg' : 'tr2' }}">{{ $s->side }}</span></td>
            <td style="font-size:12.5px">{{ $s->title ?: '—' }}</td>
            <td style="font-size:12px;max-width:280px;white-space:pre-line">{{ $s->body }}</td>
            <td>{{ $s->is_active ? '✓' : '—' }}</td>
            <td style="font-size:11.5px;color:var(--s)">{{ $s->created_at }}</td>
            <td>
              <form method="POST" action="{{ route('admin.forex.delete', $s->id) }}" onsubmit="return confirm('Delete signal?')">
                @csrf<button class="btn r sm">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</div>
@endsection