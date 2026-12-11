@extends('admin.layouts.app')
@section('title','Settings')

@section('content')
<div class="ph"><h1>Settings</h1><p>Every value below is live — changes apply immediately to all users</p></div>

<form method="POST" action="{{ route('admin.settings.update') }}">
  @csrf
  @foreach($groups as $group => $rows)
    <div class="card mt">
      <h3 style="text-transform:capitalize">{{ $group }}</h3>
      @foreach($rows as $s)
        <div class="fld">
          <label>{{ $s->label }} <span class="mono" style="color:var(--s);font-weight:400;font-size:11px">({{ $s->key }})</span></label>
          @if($s->type === 'bool')
            <select name="settings[{{ $s->key }}]">
              <option value="1" {{ $s->value == '1' ? 'selected' : '' }}>On</option>
              <option value="0" {{ $s->value != '1' ? 'selected' : '' }}>Off</option>
            </select>
          @elseif(str_contains($s->key, 'address') || str_contains($s->key, 'url') || str_contains($s->key, 'networks'))
            <textarea name="settings[{{ $s->key }}]" rows="2" class="mono">{{ $s->value }}</textarea>
          @else
            <input name="settings[{{ $s->key }}]" value="{{ $s->value }}" {{ $s->type === 'decimal' || $s->type === 'int' ? 'type=number step=0.0001' : '' }}>
          @endif
          @if($s->description)<div class="hint">{{ $s->description }}</div>@endif
        </div>
      @endforeach
    </div>
  @endforeach

  <div style="margin-top:16px;position:sticky;bottom:14px;background:rgba(7,7,19,.9);padding:12px;border-radius:12px;backdrop-filter:blur(10px);border:1px solid var(--bd)">
    <button class="btn" type="submit">Save all settings</button>
  </div>
</form>
@endsection