<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Admin') — Prestige Admin</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:#070713;--cy:#35f2ff;--vi:#8b5cff;--pk:#ff4fd8;--li:#b6ff5c;--or:#ffb347;--rd:#ff5a6e;--t:#f2f4ff;--s:#9ba0c9;--gl:rgba(255,255,255,.06);--bd:rgba(255,255,255,.12)}
html,body{min-height:100%}
body{font:14px/1.45 system-ui,"Segoe UI",Roboto,sans-serif;background:radial-gradient(circle at 20% 10%,#1e1b5c,transparent 45%),radial-gradient(circle at 90% 90%,#0b4a5c,transparent 40%),#050510;color:var(--t);-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit;color:inherit}
button{border:0;background:none;cursor:pointer}
.top{display:flex;align-items:center;gap:14px;padding:12px 22px;background:rgba(14,14,42,.85);border-bottom:1px solid var(--bd);position:sticky;top:0;z-index:50;backdrop-filter:blur(14px)}
.lg{display:flex;align-items:center;gap:8px;font-weight:800;font-size:16px;letter-spacing:-.3px}
.lg i{width:30px;height:30px;border-radius:9px;background:linear-gradient(135deg,var(--cy),var(--vi));display:grid;place-items:center;font-style:normal;color:#07071a;font-weight:900;box-shadow:0 0 18px rgba(53,242,255,.5)}
.lg b{color:var(--cy)}
.tabs{display:flex;gap:2px;flex:1;overflow-x:auto;scrollbar-width:none}
.tabs::-webkit-scrollbar{display:none}
.tabs a{padding:8px 12px;border-radius:9px;font-weight:600;font-size:13px;color:var(--s);white-space:nowrap;transition:.2s}
.tabs a:hover{background:rgba(255,255,255,.06);color:var(--t)}
.tabs a.on{background:linear-gradient(135deg,var(--vi),var(--cy));color:#07071a;font-weight:800}
.who{display:flex;align-items:center;gap:10px;font-size:12.5px;color:var(--s)}
.who b{color:var(--t)}
.btn{position:relative;overflow:hidden;background:linear-gradient(135deg,var(--vi),var(--cy));color:#07071a;font-weight:800;border-radius:10px;padding:9px 14px;box-shadow:0 6px 16px rgba(53,242,255,.25);display:inline-flex;align-items:center;gap:6px;transition:transform .12s;font-size:13px}
.btn:active{transform:scale(.97)}
.btn.o{background:rgba(255,255,255,.08);color:var(--t);box-shadow:inset 0 0 0 1px var(--bd)}
.btn.g{background:rgba(182,255,92,.16);color:var(--li);box-shadow:inset 0 0 0 1px rgba(182,255,92,.32)}
.btn.r{background:rgba(255,90,110,.14);color:var(--rd);box-shadow:inset 0 0 0 1px rgba(255,90,110,.32)}
.btn.sm{padding:6px 10px;font-size:12px;border-radius:8px}
.wrap{max-width:1280px;margin:0 auto;padding:22px}
.card{background:var(--gl);border:1px solid var(--bd);border-radius:16px;padding:18px;backdrop-filter:blur(12px)}
.card+.card{margin-top:14px}
.card h3{font-size:15px;margin-bottom:12px;letter-spacing:-.2px}
.card h4{font-size:13.5px;margin-bottom:10px;letter-spacing:-.2px;color:var(--t)}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px}
.stat{background:var(--gl);border:1px solid var(--bd);border-radius:14px;padding:16px}
.stat small{color:var(--s);font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px}
.stat b{display:block;font-size:26px;font-weight:800;letter-spacing:-.7px;margin-top:4px;background:linear-gradient(120deg,#fff,var(--cy));-webkit-background-clip:text;background-clip:text;color:transparent}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{padding:10px 12px;text-align:left;border-bottom:1px solid rgba(255,255,255,.07);vertical-align:middle}
th{font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:var(--s);font-weight:700;background:rgba(255,255,255,.02)}
tr:hover td{background:rgba(255,255,255,.02)}
.tag{display:inline-block;font-size:10.5px;font-weight:800;padding:3px 7px;border-radius:6px;text-transform:uppercase;letter-spacing:.4px}
.tg{background:rgba(182,255,92,.16);color:var(--li)}
.tb{background:rgba(53,242,255,.14);color:var(--cy)}
.to{background:rgba(255,179,71,.16);color:var(--or)}
.tr2{background:rgba(255,90,110,.14);color:var(--rd)}
.fld{margin-top:10px}
.fld label{display:block;font-size:12px;font-weight:600;margin-bottom:5px;color:var(--s)}
.fld input,.fld select,.fld textarea{width:100%;padding:9px 11px;border:1px solid var(--bd);border-radius:10px;background:rgba(255,255,255,.06);outline:0;font-size:13px}
.fld select option{color:#000}
.fld input:focus,.fld textarea:focus{border-color:var(--cy)}
.fld textarea{resize:vertical;min-height:80px;font-family:inherit}
.row{display:flex;gap:10px;flex-wrap:wrap}
.row>*{flex:1;min-width:0}
.mono{font-family:ui-monospace,Consolas,monospace;font-size:12px;word-break:break-all}
.flash{padding:11px 16px;border-radius:12px;font-weight:700;font-size:13px;margin-bottom:14px;animation:up .3s}
.flash.ok{background:rgba(182,255,92,.14);color:var(--li);border:1px solid rgba(182,255,92,.35)}
.flash.err{background:rgba(255,90,110,.14);color:var(--rd);border:1px solid rgba(255,90,110,.35)}
@keyframes up{from{opacity:0;transform:translateY(-8px)}}
.ph h1{font-size:24px;letter-spacing:-.7px;margin-bottom:4px}
.ph p{color:var(--s);font-size:13px}
.mt{margin-top:18px}
.hint{font-size:12px;color:var(--s);margin-top:6px}
.empty{text-align:center;color:var(--s);padding:34px;font-size:13.5px}
.avatar{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--vi),var(--cy));display:grid;place-items:center;font-weight:800;color:#07071a;font-size:14px;flex:none}
.login-wrap{min-height:100vh;display:grid;place-items:center;padding:22px}
.login-card{width:100%;max-width:400px;background:linear-gradient(160deg,#14143a,#0b0b22);border:1px solid var(--bd);border-radius:22px;padding:26px;box-shadow:0 20px 60px rgba(0,0,0,.6),0 0 40px rgba(139,92,255,.15)}
.login-card h1{font-size:22px;letter-spacing:-.5px;margin-bottom:4px}
.login-card p{color:var(--s);font-size:13px;margin-bottom:16px}
.pagination{display:flex;gap:4px;margin-top:14px;flex-wrap:wrap}
.pagination a,.pagination span{padding:6px 11px;border-radius:8px;font-size:12.5px;background:rgba(255,255,255,.05);border:1px solid var(--bd)}
.pagination .active span{background:linear-gradient(135deg,var(--vi),var(--cy));color:#07071a;font-weight:800;border-color:transparent}
@media(max-width:700px){.top{flex-wrap:wrap}.who{margin-left:auto}.wrap{padding:14px}th,td{padding:8px}}
</style>
@stack('head')
</head>
<body>
<div class="top">
  <div class="lg"><i>₮</i>Prestige<b>Admin</b></div>
  <nav class="tabs">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Dashboard</a>
    <a href="{{ route('admin.roi.index') }}" class="{{ request()->routeIs('admin.roi.*') ? 'on' : '' }}">ROI</a>
    <a href="{{ route('admin.deposits.index') }}" class="{{ request()->routeIs('admin.deposits.*') ? 'on' : '' }}">Deposits</a>
    <a href="{{ route('admin.withdrawals.index') }}" class="{{ request()->routeIs('admin.withdrawals.*') ? 'on' : '' }}">Withdrawals</a>
    <a href="{{ route('admin.plans.index') }}" class="{{ request()->routeIs('admin.plans.*') ? 'on' : '' }}">Plans</a>
    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'on' : '' }}">Users</a>
    <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}">Settings</a>
    <a href="{{ route('admin.forex.index') }}" class="{{ request()->routeIs('admin.forex.*') ? 'on' : '' }}">Forex</a>
  </nav>
  <div class="who">
    <b>{{ auth('admin')->user()->name ?? 'Admin' }}</b>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="btn o sm" type="submit">Logout</button>
    </form>
  </div>
</div>
<div class="wrap">
@if(session('success'))<div class="flash ok">{{ session('success') }}</div>@endif
@if(session('error'))<div class="flash err">{{ session('error') }}</div>@endif
@yield('content')
</div>
@stack('scripts')
</body>
</html>