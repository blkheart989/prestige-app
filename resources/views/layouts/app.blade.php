<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#070713">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — {{ setting('app_name', 'Prestige') }}</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
:root{--bg:#070713;--cy:#35f2ff;--vi:#8b5cff;--pk:#ff4fd8;--li:#b6ff5c;--or:#ffb347;--rd:#ff5a6e;--t:#f2f4ff;--s:#9ba0c9;--gl:rgba(255,255,255,.07);--bd:rgba(255,255,255,.13)}
html,body{height:100%}
body{font:15px/1.4 system-ui,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--t);overflow:hidden;-webkit-font-smoothing:antialiased}
button,input,select,textarea{font:inherit;color:inherit}button{border:0;background:none;cursor:pointer}a{color:inherit;text-decoration:none}
#phone{position:relative;height:100vh;height:100dvh;overflow:hidden;background:var(--bg)}
#bg{position:absolute;inset:0;width:100%;height:100%}
.aur{position:absolute;border-radius:50%;filter:blur(70px);opacity:.5;pointer-events:none}
.a1{width:300px;height:300px;background:var(--vi);left:-100px;top:-60px;animation:fl 11s ease-in-out infinite}
.a2{width:260px;height:260px;background:var(--cy);right:-110px;top:260px;animation:fl 13s -5s ease-in-out infinite reverse;opacity:.32}
.a3{width:280px;height:280px;background:var(--pk);left:-90px;bottom:-60px;animation:fl 15s -8s ease-in-out infinite;opacity:.3}
#screen{position:relative;z-index:2;height:100%;overflow-y:auto;overflow-x:hidden;padding-bottom:124px;scrollbar-width:none;overscroll-behavior:contain}
#screen::-webkit-scrollbar{display:none}
@media(min-width:600px){body{display:grid;place-items:center;background:radial-gradient(circle at 20% 20%,#2a1b7a,transparent 45%),radial-gradient(circle at 85% 80%,#0b6f86,transparent 40%),#03030c}
#phone{width:390px;height:min(844px,calc(100vh - 28px));border-radius:50px;border:11px solid #0b0b1a;box-shadow:0 0 0 2px #3a3f78,0 40px 100px rgba(0,0,0,.7),0 0 80px rgba(139,92,255,.25)}
#phone:before{content:"";position:absolute;top:8px;left:50%;transform:translateX(-50%);width:104px;height:26px;border-radius:20px;background:#0b0b1a;z-index:500;pointer-events:none}
.pad{padding-top:46px!important}}
@keyframes fl{50%{transform:translate(30px,40px) scale(1.15)}}
@keyframes spn{to{transform:rotate(360deg)}}
@keyframes up{from{opacity:0;transform:translateY(18px) scale(.98)}}
@keyframes bob{50%{transform:translateY(-9px) rotate(3deg)}}
@keyframes shm{to{background-position:-200% 0}}
@keyframes grow{from{width:0}}
@keyframes gp{to{stroke-dashoffset:var(--o)}}
@keyframes rip{from{opacity:.3}to{transform:scale(1);opacity:0}}
.pad{padding:calc(16px + env(safe-area-inset-top)) 16px 0}
.gl{background:var(--gl);border:1px solid var(--bd);border-radius:24px;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px)}
.gb{position:relative;overflow:hidden;border-radius:28px;padding:2px}
.gb:before{content:"";position:absolute;inset:-70%;background:conic-gradient(from 0deg,transparent 0,var(--cy),var(--vi),var(--pk),transparent 55%);animation:spn 5s linear infinite}
.gb>.in{position:relative;border-radius:26px;background:linear-gradient(160deg,#14143a,#0b0b22);padding:18px}
.tilt{transition:transform .18s ease-out;will-change:transform;position:relative}
.bar{display:flex;align-items:center;gap:10px}
.sp{flex:1}
.lg2{display:flex;align-items:center;gap:8px;font-weight:800;font-size:19px;letter-spacing:-.4px}
.lg2 i{width:34px;height:34px;border-radius:11px;background:linear-gradient(135deg,var(--cy),var(--vi));display:grid;place-items:center;font-style:normal;color:#07071a;box-shadow:0 0 22px rgba(53,242,255,.6)}
.lg2 b{color:var(--cy)}
.ib{width:42px;height:42px;border-radius:14px;display:grid;place-items:center;font-size:19px;position:relative}
.hl{margin:22px 0 14px;font-size:32px;line-height:1.05;font-weight:800;letter-spacing:-1.2px}
.hl em{font-style:normal;background:linear-gradient(100deg,var(--cy),var(--vi),var(--pk),var(--cy));background-size:250% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shm 4s linear infinite}
.bal{font-size:40px;font-weight:800;letter-spacing:-1.8px;background:linear-gradient(100deg,#fff,var(--cy));-webkit-background-clip:text;background-clip:text;color:transparent;margin:4px 0 12px}
.sub{color:var(--s);font-size:13px}
.two{display:flex;gap:10px;margin-top:12px}.two div{flex:1;background:rgba(255,255,255,.07);border-radius:14px;padding:10px 12px}.two b{display:block;font-size:15px}.two small{color:var(--s);font-size:11.5px}
.bento{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:16px}
.tile{padding:16px;text-align:center;position:relative;overflow:hidden}
.tile small{display:block;color:var(--s);font-size:12px;margin-top:6px}.tile b{font-size:15px}
.ring{width:96px;height:96px;margin:0 auto;position:relative}.ring svg{transform:rotate(-90deg)}.ring circle{fill:none;stroke-width:8;stroke-linecap:round}
.ring .tr{stroke:rgba(255,255,255,.1)}.ring .pg{stroke:var(--cy);stroke-dasharray:264;stroke-dashoffset:264;animation:gp 1.4s .2s cubic-bezier(.3,.8,.3,1) forwards}
.ring div{position:absolute;inset:0;display:grid;place-items:center;font-weight:800;font-size:20px}
.quick{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:16px}
.quick a{display:flex;flex-direction:column;align-items:center;gap:6px;padding:14px 6px;border-radius:20px;font-size:11.5px;font-weight:700;color:var(--s)}
.quick a i{font-style:normal;font-size:24px}
.st{display:flex;justify-content:space-between;align-items:baseline;margin:26px 2px 6px;font-weight:800;font-size:18px;letter-spacing:-.4px}.st a{color:var(--cy);font-size:13px;font-weight:600}
.btn{position:relative;overflow:hidden;background:linear-gradient(135deg,var(--vi),var(--cy));color:#07071a;font-weight:800;border-radius:16px;padding:13px 16px;box-shadow:0 10px 26px rgba(53,242,255,.3);transition:transform .15s;display:inline-flex;align-items:center;justify-content:center;gap:6px;text-decoration:none}
.btn:active{transform:scale(.96)}
.btn.o{background:rgba(255,255,255,.08);color:var(--t);box-shadow:inset 0 0 0 1px var(--bd)}
.btn.g{background:rgba(182,255,92,.16);color:var(--li);box-shadow:inset 0 0 0 1px rgba(182,255,92,.3)}
.btn.r{background:rgba(255,90,110,.14);color:var(--rd);box-shadow:inset 0 0 0 1px rgba(255,90,110,.3)}
.btn.w{width:100%}
.rip{position:absolute;border-radius:50%;background:currentColor;transform:scale(0);animation:rip .6s ease-out forwards;pointer-events:none}
.pr{display:flex;align-items:center;gap:12px;margin:12px 0 0;padding:14px;text-align:left;animation:up .5s both}
.pr .pt{width:56px;height:56px;border-radius:18px;display:grid;place-items:center;font-size:26px;background:linear-gradient(135deg,rgba(139,92,255,.35),rgba(53,242,255,.2));flex:none}
.pm{flex:1;min-width:0}.pm b{display:block;font-size:14px;line-height:1.25}.pm span{font-size:12px;color:var(--s)}.pm strong{font-size:17px}
.cb{background:rgba(53,242,255,.14);color:var(--cy);font-weight:700;font-size:12.5px;padding:9px 12px;border-radius:12px;display:inline-block;cursor:pointer;border:0}
.race{display:flex;align-items:center;gap:10px;margin-top:12px;animation:up .5s both}
.rl{width:96px;flex:none}.rl b{font-size:13.5px}.rl small{display:block;font-size:10.5px;color:var(--s);line-height:1.2}
.rb{flex:1;height:32px;border-radius:12px;background:rgba(255,255,255,.07);position:relative;overflow:hidden}
.rb i{position:absolute;inset:0 auto 0 0;width:var(--w);border-radius:12px;background:linear-gradient(90deg,var(--vi),var(--pk));animation:grow 1s cubic-bezier(.2,.8,.2,1) both}
.rb i.lo{background:linear-gradient(90deg,#4ade80,var(--li));box-shadow:0 0 20px rgba(182,255,92,.5)}
.rb span{position:absolute;left:10px;top:0;height:100%;display:flex;align-items:center;font-weight:800;font-size:13px;text-shadow:0 1px 3px rgba(0,0,0,.5)}
.tag{display:inline-block;font-size:11px;font-weight:800;padding:3px 8px;border-radius:7px;margin-top:3px}
.tg{background:rgba(182,255,92,.16);color:var(--li)}.tb{background:rgba(53,242,255,.14);color:var(--cy)}.to{background:rgba(255,179,71,.16);color:var(--or)}.tr2{background:rgba(255,90,110,.14);color:var(--rd)}
.li{display:flex;align-items:center;gap:12px;margin:10px 0 0;padding:14px;animation:up .45s both}
.li .e{font-size:26px}.li div{flex:1;min-width:0}.li b{display:block;font-size:14px}.li span{font-size:12.5px;color:var(--s)}
.note{font-size:12px;color:var(--s);border:1px dashed var(--bd);border-radius:14px;padding:10px 12px;margin:18px 0;line-height:1.5}
.em2{text-align:center;color:var(--s);padding:34px 20px;font-size:13.5px}
nav{position:absolute;left:50%;transform:translateX(-50%);bottom:calc(14px + env(safe-area-inset-bottom));z-index:50;display:flex;gap:4px;padding:7px;border-radius:32px;background:rgba(18,18,48,.7);border:1px solid rgba(255,255,255,.16);backdrop-filter:blur(22px);box-shadow:0 16px 44px rgba(0,0,0,.55),0 0 34px rgba(139,92,255,.3)}
nav a{display:flex;align-items:center;gap:6px;height:46px;padding:0 13px;border-radius:24px;color:var(--s);font-weight:800;font-size:13px;transition:.5s cubic-bezier(.3,1.4,.5,1)}
nav a i{font-style:normal;font-size:21px}nav a span{max-width:0;overflow:hidden;opacity:0;white-space:nowrap;transition:.5s}
nav a.on{background:linear-gradient(135deg,var(--vi),var(--cy));color:#07071a;box-shadow:0 6px 22px rgba(53,242,255,.45)}nav a.on span{max-width:84px;opacity:1}
#toast{position:absolute;left:50%;bottom:100px;transform:translate(-50%,30px);background:rgba(25,25,70,.95);border:1px solid var(--bd);padding:11px 18px;border-radius:16px;font-size:13.5px;font-weight:600;z-index:120;opacity:0;pointer-events:none;transition:.3s;max-width:90%;text-align:center}#toast.on{opacity:1;transform:translate(-50%,0)}
.fld{margin-top:12px}.fld label{display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;color:var(--s)}
.fld input,.fld select,.fld textarea{width:100%;padding:12px;border:1px solid var(--bd);border-radius:14px;background:rgba(255,255,255,.07);outline:0}
.fld select option{color:#000}.fld input:focus,.fld textarea:focus{border-color:var(--cy)}
.fld textarea{resize:vertical;min-height:74px}
.flash{position:fixed;left:50%;top:18px;transform:translateX(-50%);z-index:200;padding:12px 18px;border-radius:14px;font-weight:700;font-size:13.5px;max-width:92%;box-shadow:0 8px 24px rgba(0,0,0,.5);animation:up .3s}
.flash.ok{background:rgba(182,255,92,.16);color:var(--li);border:1px solid rgba(182,255,92,.4)}
.flash.err{background:rgba(255,90,110,.16);color:var(--rd);border:1px solid rgba(255,90,110,.4)}
.tabs{display:flex;gap:6px;padding:5px;border-radius:16px;background:rgba(255,255,255,.06);margin-top:18px}
.tabs a{flex:1;text-align:center;padding:10px;border-radius:12px;font-weight:800;font-size:13px;color:var(--s)}
.tabs a.on{background:linear-gradient(135deg,var(--vi),var(--cy));color:#07071a}
.badge{display:inline-block;background:rgba(53,242,255,.14);color:var(--cy);font-size:11px;font-weight:800;padding:4px 9px;border-radius:8px}
.kv{display:flex;justify-content:space-between;gap:10px;padding:10px 0;border-bottom:1px dashed rgba(255,255,255,.08);font-size:13px}
.kv:last-child{border:0}.kv span{color:var(--s)}
.sect{margin-top:14px;padding:16px}
.ph{padding:0 0 4px}.ph h1{font-size:30px;letter-spacing:-1px}.ph p{color:var(--s);font-size:13px;margin-top:2px}

/* ==================== SPLASH ==================== */
.spl{
  position:absolute;inset:0;z-index:300;
  display:none;flex-direction:column;align-items:center;justify-content:center;
  overflow:hidden;background:#05050f;
  transition:transform 1s cubic-bezier(.7,0,.2,1), opacity 1s, filter 1s, visibility 0s 1s;
}
.spl.on{display:flex}
.spl.out{transform:scale(2.4);opacity:0;filter:blur(12px);visibility:hidden}
.spl::before{
  content:'';position:absolute;top:42%;left:50%;
  width:420px;height:420px;transform:translate(-50%,-50%);
  background:radial-gradient(circle, rgba(139,92,255,.35) 0%, rgba(53,242,255,.15) 40%, transparent 65%);
  filter:blur(45px);
  animation:glowPulse 3s ease-in-out infinite;
  pointer-events:none;
}
@keyframes glowPulse{
  0%,100%{opacity:.6;transform:translate(-50%,-50%) scale(1)}
  50%{opacity:1;transform:translate(-50%,-50%) scale(1.18)}
}
.spl canvas{position:absolute;inset:0;width:100%;height:100%}
.spl .logo-wrap{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center}

.spl .logo-box{
  position:relative;width:112px;height:112px;border-radius:36px;
  display:grid;place-items:center;
  font-size:58px;font-weight:800;color:#07071a;
  background:linear-gradient(135deg, var(--cy), var(--vi) 55%, var(--pk));
  box-shadow:
    0 0 80px rgba(53,242,255,.9),
    0 0 140px rgba(139,92,255,.6),
    inset 0 0 30px rgba(255,255,255,.35);
  opacity:0;transform:scale(0) rotate(-180deg);
  animation:logoPop .95s cubic-bezier(.2,1.6,.4,1) .3s forwards;
}
@keyframes logoPop{
  0%{opacity:0;transform:scale(0) rotate(-180deg)}
  65%{opacity:1;transform:scale(1.15) rotate(12deg)}
  100%{opacity:1;transform:scale(1) rotate(0deg)}
}
.spl .logo-box::before,
.spl .logo-box::after{
  content:'';position:absolute;inset:-4px;border-radius:36px;
  border:2px solid var(--cy);opacity:0;
  animation:ringPulse 2.2s 1.1s ease-out infinite;
  pointer-events:none;
}
.spl .logo-box::after{border-color:var(--pk);animation-delay:1.7s}
@keyframes ringPulse{
  0%{opacity:.9;transform:scale(1)}
  100%{opacity:0;transform:scale(2.2)}
}

.spl .brand{
  margin-top:30px;font-size:36px;font-weight:900;letter-spacing:-.5px;
  display:flex;gap:1px;
}
.spl .brand span{
  display:inline-block;opacity:0;filter:blur(10px);transform:translateY(24px);
  animation:letterIn .65s cubic-bezier(.2,.8,.2,1) forwards;
  background:linear-gradient(120deg,#fff,var(--cy));
  -webkit-background-clip:text;background-clip:text;color:transparent;
}
.spl .brand span:nth-child(2n){background:linear-gradient(120deg,var(--cy),var(--vi));-webkit-background-clip:text;background-clip:text;color:transparent}
@keyframes letterIn{to{opacity:1;filter:blur(0);transform:translateY(0)}}

.spl .tagline{
  margin-top:10px;font-size:13px;font-weight:600;letter-spacing:3.5px;
  text-transform:uppercase;color:var(--s);
  opacity:0;animation:fadeUp .8s 1.2s ease-out forwards;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

.spl .progress{
  position:absolute;left:60px;right:60px;bottom:68px;height:3px;
  border-radius:9px;background:rgba(255,255,255,.1);overflow:hidden;
}
.spl .progress i{
  display:block;height:100%;width:0;border-radius:9px;
  background:linear-gradient(90deg,var(--cy),var(--vi),var(--pk),var(--cy));
  background-size:200% 100%;
  animation:progressFill 2.2s .2s cubic-bezier(.4,0,.2,1) forwards,
            shimmer 1.2s linear infinite;
}
@keyframes progressFill{to{width:100%}}
@keyframes shimmer{to{background-position:200% 0}}

.spl .footer{
  position:absolute;bottom:32px;left:0;right:0;text-align:center;
  font-size:11px;letter-spacing:2px;text-transform:uppercase;color:var(--s);
  opacity:0;animation:fadeUp .8s 1.6s ease-out forwards;
}

@media (prefers-reduced-motion: reduce){
  .spl *, .spl .brand span, .spl .logo-box, .spl .progress i{
    animation-duration:.01s !important;transition:none !important;
  }
}
</style>
@stack('head')
</head>
<body>
<div id="phone">
<canvas id="bg"></canvas>

<!-- SPLASH -->
<div class="spl" id="spl">
  <canvas id="wp"></canvas>
  <div class="logo-wrap">
    <div class="logo-box">₮</div>
    <div class="brand" id="splBrand"></div>
    <div class="tagline">Invest · Refer · Earn</div>
  </div>
  <div class="progress"><i></i></div>
  <div class="footer">Prestige · v1.0</div>
</div>

<i class="aur a1"></i><i class="aur a2"></i><i class="aur a3"></i>
<div id="screen">
@yield('content')
</div>
<nav>
<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}"><i>🏠</i><span>Home</span></a>
<a href="{{ route('plans.index') }}" class="{{ request()->routeIs('plans.*') ? 'on' : '' }}"><i>📈</i><span>Plans</span></a>
<a href="{{ route('investments.index') }}" class="{{ request()->routeIs('investments.*') ? 'on' : '' }}"><i>💼</i><span>Invest</span></a>
<a href="{{ route('team.index') }}" class="{{ request()->routeIs('team.*') ? 'on' : '' }}"><i>👥</i><span>Team</span></a>
<a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'on' : '' }}"><i>👤</i><span>Me</span></a>
</nav>
</div>

@if(session('success'))
<div class="flash ok" id="flash">{{ session('success') }}</div>
@elseif(session('error'))
<div class="flash err" id="flash">{{ session('error') }}</div>
@endif
<div id="toast"></div>

<script>
window.toast = function (m) {
  const t = document.getElementById('toast');
  t.textContent = m; t.classList.add('on');
  clearTimeout(window.toast.t);
  window.toast.t = setTimeout(() => t.classList.remove('on'), 2600);
};
function copyText(s){ try{navigator.clipboard.writeText(s)}catch(e){}; window.toast('Copied'); }

/* ---------- SPLASH ---------- */
(function () {
  const KEY = 'splash_shown_v2';
  const spl = document.getElementById('spl');
  if (!spl) return;

  if (sessionStorage.getItem(KEY) === '1') { spl.remove(); return; }
  sessionStorage.setItem(KEY, '1');
  spl.classList.add('on');

  // Staggered brand letter reveal
  const brand = document.getElementById('splBrand');
  if (brand) {
    brand.innerHTML = 'Prestige'.split('').map((c, i) =>
      `<span style="animation-delay:${700 + i * 60}ms">${c}</span>`
    ).join('');
  }

  // Particle vortex canvas
  const c = document.getElementById('wp');
  const x = c.getContext('2d');
  let W, H;
  const resize = () => { W = c.width = c.offsetWidth; H = c.height = c.offsetHeight; };
  resize();
  addEventListener('resize', resize);

  const cx = W / 2, cy = H * 0.42;
  const particles = Array.from({ length: 140 }, () => ({
    angle: Math.random() * Math.PI * 2,
    radius: 20 + Math.random() * W * 0.45,
    speed: 0.004 + Math.random() * 0.01,
    hue: 190 + Math.random() * 120,
    size: 0.8 + Math.random() * 2.2,
    trail: 8 + Math.random() * 20,
  }));

  let bursting = false;
  let done = false;

  function frame() {
    if (done) return;
    x.fillStyle = 'rgba(5,5,15,0.14)';
    x.fillRect(0, 0, W, H);

    for (let i = 0; i < particles.length; i++) {
      const p = particles[i];
      p.angle += p.speed;

      if (bursting) {
        p.radius += W * 0.012;
        p.hue += 2;
      } else {
        p.radius -= 0.4;
        if (p.radius < 15) {
          p.radius = W * 0.35 + Math.random() * W * 0.15;
          p.angle = Math.random() * Math.PI * 2;
        }
      }

      const x1 = cx + Math.cos(p.angle) * p.radius;
      const y1 = cy + Math.sin(p.angle) * p.radius;
      const x2 = cx + Math.cos(p.angle) * Math.max(0, p.radius - p.trail);
      const y2 = cy + Math.sin(p.angle) * Math.max(0, p.radius - p.trail);

      const alpha = Math.min(1, p.radius / 180) * (bursting ? 0.85 : 1);

      const grad = x.createLinearGradient(x2, y2, x1, y1);
      grad.addColorStop(0, `hsla(${p.hue},100%,65%,0)`);
      grad.addColorStop(1, `hsla(${p.hue},100%,72%,${alpha})`);

      x.strokeStyle = grad;
      x.lineWidth = p.size;
      x.lineCap = 'round';
      x.beginPath();
      x.moveTo(x2, y2);
      x.lineTo(x1, y1);
      x.stroke();
    }
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);

  function dismiss() {
    if (done) return;
    done = true;
    bursting = true;
    spl.classList.add('out');
    setTimeout(() => spl.remove(), 1150);
  }

  // Reduce-motion users: skip faster
  const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  setTimeout(dismiss, reduced ? 500 : 2400);
  spl.addEventListener('click', dismiss);
})();

/* ---------- Background particles + ripple ---------- */
(function () {
  const f = document.getElementById('flash');
  if (f) setTimeout(() => f.style.opacity = 0, 3200);
  const c = document.getElementById('bg'); if (!c) return;
  const x = c.getContext('2d'); let W, H, px = -1e3, py = -1e3;
  const pts = [...Array(30)].map(() => ({x:Math.random()*390,y:Math.random()*800,vx:(Math.random()-.5)*.4,vy:(Math.random()-.5)*.4}));
  const rs = () => { W=c.width=c.offsetWidth; H=c.height=c.offsetHeight; }; rs();
  addEventListener('resize', rs);
  c.parentElement.addEventListener('pointermove', e => { const r=c.getBoundingClientRect(); px=e.clientX-r.left; py=e.clientY-r.top; });
  (function frame(){
    x.clearRect(0,0,W,H);
    pts.forEach(p=>{ p.x+=p.vx; p.y+=p.vy;
      if(p.x<0||p.x>W)p.vx*=-1; if(p.y<0||p.y>H)p.vy*=-1;
      const dx=px-p.x, dy=py-p.y; if(Math.hypot(dx,dy)<130){p.x+=dx*.012;p.y+=dy*.012;}
      x.fillStyle='rgba(120,230,255,.7)'; x.beginPath(); x.arc(p.x,p.y,1.6,0,7); x.fill();
    });
    for(let i=0;i<pts.length;i++)for(let j=i+1;j<pts.length;j++){
      const d=Math.hypot(pts[i].x-pts[j].x,pts[i].y-pts[j].y);
      if(d<95){x.strokeStyle=`rgba(139,92,255,${.35*(1-d/95)})`;x.beginPath();x.moveTo(pts[i].x,pts[i].y);x.lineTo(pts[j].x,pts[j].y);x.stroke();}
    }
    requestAnimationFrame(frame);
  })();
  document.addEventListener('pointerdown', e=>{
    const b=e.target.closest('.btn'); if(!b)return;
    const r=b.getBoundingClientRect(), z=Math.max(r.width,r.height)*2, d=document.createElement('span');
    d.className='rip'; d.style.cssText=`width:${z}px;height:${z}px;left:${e.clientX-r.left-z/2}px;top:${e.clientY-r.top-z/2}px`;
    b.appendChild(d); setTimeout(()=>d.remove(),650);
  });
})();
</script>
@stack('scripts')
</body>
</html>