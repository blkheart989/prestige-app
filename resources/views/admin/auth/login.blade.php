<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — Prestige</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font:14px/1.45 system-ui,"Segoe UI",Roboto,sans-serif;background:radial-gradient(circle at 20% 20%,#2a1b7a,transparent 45%),radial-gradient(circle at 85% 80%,#0b6f86,transparent 40%),#03030c;color:#f2f4ff;min-height:100vh;display:grid;place-items:center;padding:22px}
.card{width:100%;max-width:400px;background:linear-gradient(160deg,#14143a,#0b0b22);border:1px solid rgba(255,255,255,.12);border-radius:22px;padding:26px;box-shadow:0 20px 60px rgba(0,0,0,.6),0 0 40px rgba(139,92,255,.15)}
h1{font-size:22px;letter-spacing:-.5px;margin-bottom:4px}
p{color:#9ba0c9;font-size:13px;margin-bottom:16px}
.fld{margin-top:12px}
.fld label{display:block;font-size:12px;font-weight:600;margin-bottom:5px;color:#9ba0c9}
.fld input{width:100%;padding:10px 12px;border:1px solid rgba(255,255,255,.13);border-radius:10px;background:rgba(255,255,255,.06);color:#f2f4ff;outline:0;font-size:14px}
.fld input:focus{border-color:#35f2ff}
.btn{width:100%;padding:12px;border:0;border-radius:12px;background:linear-gradient(135deg,#8b5cff,#35f2ff);color:#07071a;font-weight:800;font-size:14px;margin-top:16px;cursor:pointer}
.err{padding:10px 14px;border-radius:10px;background:rgba(255,90,110,.14);color:#ff5a6e;border:1px solid rgba(255,90,110,.35);font-weight:600;font-size:12.5px;margin-bottom:12px}
.lg{display:flex;align-items:center;gap:8px;font-weight:800;font-size:16px;margin-bottom:16px}
.lg i{width:32px;height:32px;border-radius:9px;background:linear-gradient(135deg,#35f2ff,#8b5cff);display:grid;place-items:center;font-style:normal;color:#07071a;font-weight:900}
</style>
</head>
<body>
<div class="card">
  <div class="lg"><i>₮</i>Prestige Admin</div>
  <h1>Sign in</h1>
  <p>Administrative access only</p>
  @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
  <form method="POST" action="{{ route('admin.login.post') }}">
    @csrf
    <div class="fld"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus></div>
    <div class="fld"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn" type="submit">Login</button>
  </form>
</div>
</body>
</html>