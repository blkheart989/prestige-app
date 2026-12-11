@extends('admin.layouts.app')
@section('title','Plans')

@section('content')
<div class="ph"><h1>Plans</h1><p>Edit any plan — changes apply to NEW purchases only</p></div>

@foreach($plans as $p)
  <div class="card mt">
    <form method="POST" action="{{ route('admin.plans.update', $p->id) }}">
      @csrf
      <div class="row" style="align-items:center;margin-bottom:8px">
        <h3 style="flex:2">#{{ $p->id }} · {{ $p->name }}</h3>
        <span class="tag {{ $p->is_active ? 'tg' : 'tr2' }}">{{ $p->is_active ? 'Active' : 'Disabled' }}</span>
      </div>
      <div class="row">
        <div class="fld"><label>Name</label><input name="name" value="{{ $p->name }}" required maxlength="60"></div>
        <div class="fld"><label>Icon (emoji)</label><input name="icon" value="{{ $p->icon }}" maxlength="20"></div>
        <div class="fld"><label>Daily %</label><input name="daily_percent" type="number" step="0.01" min="0" max="100" value="{{ $p->daily_percent }}" required></div>
        <div class="fld"><label>Duration (days)</label><input name="duration_days" type="number" min="1" value="{{ $p->duration_days }}" required></div>
      </div>
      <div class="row">
        <div class="fld"><label>Min amount (USDT)</label><input name="min_amount" type="number" step="0.00000001" value="{{ $p->min_amount }}" required></div>
        <div class="fld"><label>Max amount (USDT)</label><input name="max_amount" type="number" step="0.00000001" value="{{ $p->max_amount }}" required></div>
        <div class="fld" style="flex:0 0 180px"><label>Active</label>
          <select name="is_active">
            <option value="1" {{ $p->is_active ? 'selected' : '' }}>Yes</option>
            <option value="0" {{ !$p->is_active ? 'selected' : '' }}>No</option>
          </select>
        </div>
      </div>
      <button class="btn mt" type="submit">Save changes</button>
    </form>
  </div>
@endforeach

<p class="hint" style="margin-top:14px">Existing investments keep their original percentages (snapshotted at purchase) — safe to edit any plan.</p>
@endsection