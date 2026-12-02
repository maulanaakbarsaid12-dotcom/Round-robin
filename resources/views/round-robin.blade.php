@php
    $palet = ['#7c83ff', '#22d3ee', '#f59e0b', '#10b981', '#f472b6', '#a78bfa', '#fb923c', '#2dd4bf', '#f43f5e', '#84cc16'];
    $rows = old('proses', $input['proses'] ?? [
        ['nama' => 'P1', 'at' => 0, 'bt' => 5],
        ['nama' => 'P2', 'at' => 1, 'bt' => 3],
        ['nama' => 'P3', 'at' => 2, 'bt' => 8],
    ]);
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Round Robin Scheduler</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<script>try{var t=localStorage.getItem('rr-theme');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}</script>
<style>
:root,html[data-theme="dark"]{
  color-scheme:dark;
  --bg:#070b17; --text:#eaf0ff; --muted:#8d9bbd;
  --line:rgba(148,163,255,.16); --line2:rgba(148,163,255,.30);
  --glass:rgba(16,24,48,.62); --glass2:rgba(8,14,32,.55); --field:rgba(7,12,28,.72); --disc:#0b1226;
  --accent:#7c83ff; --accent2:#22d3ee; --accent3:#f472b6;
  --shadow:0 20px 50px rgba(0,0,0,.38);
  --orb1:rgba(124,131,255,.34); --orb2:rgba(34,211,238,.24); --orb3:rgba(244,114,182,.20);
  --grid:rgba(148,163,255,.07);
}
html[data-theme="light"]{
  color-scheme:light;
  --bg:#eef2ff; --text:#141a33; --muted:#5b6a92;
  --line:rgba(70,80,160,.16); --line2:rgba(70,80,160,.32);
  --glass:rgba(255,255,255,.74); --glass2:rgba(255,255,255,.6); --field:rgba(255,255,255,.92); --disc:#ffffff;
  --accent:#5b61f0; --accent2:#0891b2; --accent3:#db2777;
  --shadow:0 18px 40px rgba(60,70,150,.16);
  --orb1:rgba(124,131,255,.36); --orb2:rgba(34,211,238,.28); --orb3:rgba(244,114,182,.26);
  --grid:rgba(70,80,160,.08);
}
*{box-sizing:border-box}
[hidden]{display:none!important}
body{margin:0;min-height:100vh;background:var(--bg);color:var(--text);line-height:1.55;
  font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;transition:background .3s,color .3s}
.mono{font-family:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}

/* ===== Latar ===== */
.bg{position:fixed;inset:0;z-index:-1;overflow:hidden}
.bg::before{content:"";position:absolute;inset:0;
  background-image:linear-gradient(var(--grid) 1px,transparent 1px),linear-gradient(90deg,var(--grid) 1px,transparent 1px);
  background-size:44px 44px;
  -webkit-mask-image:radial-gradient(ellipse at 50% 15%,#000 25%,transparent 78%);
  mask-image:radial-gradient(ellipse at 50% 15%,#000 25%,transparent 78%)}
.orb{position:absolute;border-radius:50%;filter:blur(80px);animation:float 18s ease-in-out infinite}
.o1{width:540px;height:540px;background:var(--orb1);top:-180px;right:-100px}
.o2{width:460px;height:460px;background:var(--orb2);top:30%;left:-160px;animation-delay:-6s}
.o3{width:420px;height:420px;background:var(--orb3);bottom:-160px;right:20%;animation-delay:-12s}
@keyframes float{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(40px,34px) scale(1.08)}}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes fadeup{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes shine{to{background-position:200% center}}
@keyframes pop{from{opacity:0;transform:scale(.7)}to{opacity:1;transform:none}}
@keyframes slide{from{opacity:0;transform:translateX(-8px)}to{opacity:1;transform:none}}
@keyframes shim{from{transform:translateX(-100%)}to{transform:translateX(100%)}}
.rise{animation:fadeup .7s cubic-bezier(.2,.7,.2,1) both;animation-delay:var(--d,0s)}

/* ===== Topbar ===== */
.topbar{position:sticky;top:0;z-index:30;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);background:var(--glass2);border-bottom:1px solid var(--line)}
.topbar-in{max-width:1200px;margin:0 auto;padding:12px 22px;display:flex;align-items:center;justify-content:space-between;gap:12px}
.brand{display:flex;align-items:center;gap:12px}
.logo{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 8px 24px rgba(124,131,255,.5)}
.logo svg{animation:spin 8s linear infinite}
.brand h1{font-size:1.05rem;margin:0;font-weight:800;letter-spacing:.2px}
.brand p{margin:0;font-size:.76rem;color:var(--muted)}
.top-r{display:flex;align-items:center;gap:10px}
.pill{font-size:.7rem;padding:5px 11px;border-radius:999px;border:1px solid var(--line2);color:var(--muted)}
.theme{width:38px;height:38px;border-radius:11px;border:1px solid var(--line2);background:var(--field);color:var(--text);display:grid;place-items:center;cursor:pointer;transition:transform .15s,border-color .15s}
.theme:hover{transform:rotate(15deg);border-color:var(--accent)}
html[data-theme="dark"] .ico-sun{display:none}
html[data-theme="light"] .ico-moon{display:none}
@media (max-width:640px){.pill{display:none}}

.container{max-width:1200px;margin:0 auto;padding:26px 22px 54px}

/* ===== Hero ===== */
.hero{display:grid;grid-template-columns:minmax(0,1fr) 260px;gap:20px;align-items:center;padding:14px 4px 30px}
.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:.74rem;font-weight:600;letter-spacing:.6px;text-transform:uppercase;color:var(--accent2);padding:5px 12px;border:1px solid var(--line2);border-radius:999px;background:var(--glass2)}
.eyebrow i{width:7px;height:7px;border-radius:50%;background:var(--accent2);box-shadow:0 0 10px var(--accent2)}
.hero h2{font-size:clamp(1.7rem,4vw,2.7rem);line-height:1.15;margin:16px 0 12px;font-weight:800;letter-spacing:-.5px}
.grad{background:linear-gradient(90deg,var(--accent),var(--accent2),var(--accent3),var(--accent));background-size:200% auto;-webkit-background-clip:text;background-clip:text;color:transparent;animation:shine 6s linear infinite}
.hero p{color:var(--muted);max-width:560px;margin:0 0 18px}
.hero-chips{display:flex;flex-wrap:wrap;gap:8px}
.hero-chips span{font-size:.78rem;padding:6px 12px;border-radius:10px;background:var(--glass);border:1px solid var(--line)}
.hero-chips b{color:var(--accent2)}
.orbit{position:relative;width:210px;height:210px;margin:0 auto}
.ring{position:absolute;inset:0;border:1px dashed var(--line2);border-radius:50%;animation:spin 14s linear infinite}
.ring.r2{inset:34px;animation-duration:9s;animation-direction:reverse}
.ring i{position:absolute;width:16px;height:16px;border-radius:50%;background:var(--c);box-shadow:0 0 16px var(--c)}
.ring i:nth-child(1){top:-8px;left:calc(50% - 8px)}
.ring i:nth-child(2){bottom:18px;right:8px}
.ring i:nth-child(3){bottom:18px;left:8px}
.core-mini{position:absolute;inset:68px;border-radius:50%;display:grid;place-items:center;font-weight:800;font-size:.95rem;color:#fff;background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 0 40px rgba(124,131,255,.55)}
.hero.compact{grid-template-columns:1fr;padding:4px 4px 18px}
.hero.compact p,.hero.compact .hero-chips,.hero.compact .orbit{display:none}
.hero.compact h2{font-size:1.5rem;margin:12px 0 0}
@media (max-width:760px){.hero{grid-template-columns:1fr}.orbit{display:none}}

/* ===== Kartu ===== */
.layout{display:grid;grid-template-columns:380px minmax(0,1fr);gap:20px;align-items:start;margin-bottom:20px}
@media (max-width:1000px){.layout{grid-template-columns:1fr}}
.card{position:relative;background:var(--glass);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid var(--line);border-radius:22px;padding:22px;box-shadow:var(--shadow);margin-bottom:20px}
.card::before{content:"";position:absolute;inset:0;border-radius:inherit;padding:1px;pointer-events:none;opacity:.75;
  background:linear-gradient(135deg,rgba(124,131,255,.6),transparent 35%,transparent 65%,rgba(34,211,238,.5));
  -webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude}
.layout .card{margin-bottom:0}
.card-h{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:0 0 16px}
.card-h h2{margin:0;font-size:1rem;font-weight:700;display:flex;align-items:center;gap:9px}
.card-h h2 svg{color:var(--accent2)}
.sub{color:var(--muted);font-size:.78rem}

/* ===== Form ===== */
label.f{display:block;font-size:.76rem;font-weight:600;color:var(--muted);margin-bottom:6px;letter-spacing:.3px}
input{width:100%;padding:10px 12px;background:var(--field);border:1px solid var(--line2);border-radius:11px;color:var(--text);font:inherit;font-size:.9rem;outline:none;transition:border-color .15s,box-shadow .15s}
input:focus{border-color:var(--accent);box-shadow:0 0 0 4px rgba(124,131,255,.22)}
select{background:var(--field);color:var(--text);border:1px solid var(--line2);border-radius:11px;padding:9px 11px;font:inherit;font-size:.85rem;outline:none}
select:focus{border-color:var(--accent)}
.phead,.prow{display:grid;grid-template-columns:1.1fr 1fr 1fr 36px;gap:8px;align-items:center}
.phead{font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:.9px;margin:18px 0 8px;font-weight:600}
.prow{margin-bottom:8px;animation:slide .3s ease both}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:10px;align-items:end}
.hint{font-size:.74rem;color:var(--muted);margin-top:12px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;border-radius:12px;border:1px solid var(--line2);background:var(--field);color:var(--text);font:inherit;font-size:.86rem;font-weight:600;cursor:pointer;text-decoration:none;transition:transform .12s,border-color .15s,box-shadow .15s}
.btn:hover{border-color:var(--accent);transform:translateY(-1px);box-shadow:0 8px 20px rgba(124,131,255,.2)}
.btn:active{transform:translateY(0)}
.btn.primary{color:#fff;border-color:transparent;background:linear-gradient(135deg,var(--accent),#5b61f0 55%,var(--accent2));background-size:160% 100%;box-shadow:0 10px 26px rgba(124,131,255,.45)}
.btn.primary:hover{background-position:100% 0;box-shadow:0 12px 30px rgba(124,131,255,.6)}
.btn.icon{padding:9px 11px}
.btn.danger{color:#f87171}
.btn.danger:hover{border-color:#f87171;box-shadow:0 8px 20px rgba(248,113,113,.2)}
.btn.sm{padding:6px 11px;font-size:.78rem;border-radius:9px}
.btn.x{width:36px;height:36px;padding:0}
.actions{display:flex;gap:10px;margin-top:18px;flex-wrap:wrap}
.actions .primary{flex:1}
.alert{padding:11px 14px;border-radius:12px;margin-bottom:16px;font-size:.86rem}
.alert.err{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.4);color:#f87171}
.alert.ok{background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.4);color:#10b981}

/* ===== Panggung simulasi ===== */
.stage-top{display:grid;grid-template-columns:160px minmax(0,1fr);gap:22px;align-items:center}
@media (max-width:620px){.stage-top{grid-template-columns:1fr;justify-items:center}.stage-info{width:100%}}
.core{--p:0;--c:var(--accent);position:relative;width:150px;height:150px;border-radius:50%;display:grid;place-items:center;
  background:conic-gradient(var(--c) calc(var(--p) * 1%),var(--line) 0);transition:box-shadow .3s}
.core::before{content:"";position:absolute;inset:10px;border-radius:50%;background:var(--disc)}
.core::after{content:"";position:absolute;inset:-9px;border-radius:50%;border:1px dashed var(--line2);animation:spin 20s linear infinite}
.core.active{box-shadow:0 0 44px color-mix(in srgb,var(--c) 45%,transparent)}
.core-in{position:relative;z-index:1;text-align:center;max-width:100px}
.core-k{font-size:.62rem;letter-spacing:1.4px;color:var(--muted);font-weight:700}
.core-v{font-size:1.5rem;font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.tile{background:var(--glass2);border:1px solid var(--line);border-radius:14px;padding:11px 13px}
.tile .k{font-size:.64rem;color:var(--muted);text-transform:uppercase;letter-spacing:.9px;font-weight:600}
.tile .v{font-size:1.3rem;font-weight:700;margin-top:2px}
.sec{font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin:20px 0 9px;font-weight:700}
.stage-info .sec:first-of-type{margin-top:14px}
.chips{display:flex;flex-wrap:wrap;align-items:center;gap:6px;min-height:36px}
.chip{padding:5px 12px;border-radius:9px;background:color-mix(in srgb,var(--c) 22%,transparent);border:1px solid var(--c);font-weight:700;font-size:.82rem;animation:pop .25s ease both}
.arrow{color:var(--muted)}
.empty{color:var(--muted);font-size:.82rem;font-style:italic}
.dot{width:12px;height:12px;border-radius:50%;background:var(--c);box-shadow:0 0 10px var(--c);flex:none;display:inline-block}
.muted{color:var(--muted)}

.pb{display:grid;grid-template-columns:90px 1fr 74px 90px;gap:10px;align-items:center;padding:6px 0}
.pb .name{display:flex;align-items:center;gap:8px;font-weight:700;font-size:.86rem;overflow:hidden;white-space:nowrap}
.track{height:9px;background:var(--field);border-radius:99px;overflow:hidden;border:1px solid var(--line)}
.bar{position:relative;overflow:hidden;height:100%;width:100%;border-radius:99px;background:linear-gradient(90deg,var(--c),color-mix(in srgb,var(--c) 70%,#fff))}
.pb.running .bar::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.55),transparent);animation:shim 1s linear infinite}
.pb .num{font-size:.76rem;color:var(--muted);text-align:right}
.badge{font-size:.66rem;padding:3px 8px;border-radius:99px;text-align:center;font-weight:700;border:1px solid var(--line2);color:var(--muted)}
.badge.s-run{color:var(--accent);border-color:var(--accent);background:rgba(124,131,255,.16)}
.badge.s-ready{color:#f59e0b;border-color:rgba(245,158,11,.55);background:rgba(245,158,11,.1)}
.badge.s-done{color:#10b981;border-color:rgba(16,185,129,.55);background:rgba(16,185,129,.1)}

.gantt-track{position:relative;margin-top:12px}
.gantt{display:flex;height:58px;background:var(--field);border:1px solid var(--line);border-radius:14px;overflow:hidden}
.blok{position:relative;flex:none;display:grid;place-items:center;overflow:hidden;min-width:0;border-right:1px solid rgba(0,0,0,.25)}
.blok .fill{position:absolute;inset:0;background:var(--c);transform:scaleX(0);transform-origin:left}
.blok .fill::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(255,255,255,.3),transparent 55%)}
.blok.idle .fill{background:repeating-linear-gradient(45deg,#64748b 0 7px,#475569 7px 14px)}
.blok.show .fill{transform:scaleX(1);transition:transform var(--dur,400ms) linear}
.blok.instant .fill{transition:none!important}
.blok .label{position:relative;z-index:1;font-size:.8rem;font-weight:700;color:var(--muted);transition:color .2s}
.blok.show .label{color:#fff;text-shadow:0 1px 3px rgba(0,0,0,.5)}
.playhead{position:absolute;top:-8px;bottom:-8px;left:0;width:2px;background:var(--text);border-radius:2px;box-shadow:0 0 14px var(--accent2);pointer-events:none;z-index:5}
.playhead::after{content:"";position:absolute;top:-4px;left:-4px;width:10px;height:10px;border-radius:50%;background:var(--accent2);box-shadow:0 0 12px var(--accent2)}
.ticks{position:relative;height:22px;margin-top:10px}
.tick{position:absolute;top:0;transform:translateX(-50%);font-size:.7rem;color:var(--muted)}
.tick.first{transform:none}
.tick.last{transform:translateX(-100%)}
.progress{height:5px;background:var(--field);border-radius:99px;overflow:hidden;margin-top:14px}
.progress>div{height:100%;width:0;background:linear-gradient(90deg,var(--accent),var(--accent2),var(--accent3));transition:width .25s}
.controls{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:16px}
.controls .grow{flex:1}

/* ===== Log eksekusi (dengan rumus) ===== */
.log{list-style:none;margin:0;padding:8px 14px;max-height:340px;overflow:auto;background:var(--field);border:1px solid var(--line);border-radius:14px;font-size:.82rem}
.log:empty::before{content:"Log akan muncul saat simulasi berjalan…";color:var(--muted);font-style:italic;display:block;padding:6px 0}
.log li{display:flex;gap:10px;align-items:flex-start;padding:10px 0;border-bottom:1px dashed var(--line)}
.log li:last-child{border-bottom:0}
.log li.new{animation:slide .3s ease both}
.log li .dot{margin-top:4px}
.log .lt{color:var(--muted);font-size:.72rem;white-space:nowrap;min-width:64px;padding-top:2px}
.log .lb{flex:1;min-width:0}
.log .lh{font-weight:700;margin-bottom:2px}
.log .lf{display:block;font-family:"JetBrains Mono",ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.76rem;color:var(--muted);margin-top:3px;line-height:1.5}
.log .lf b{color:var(--accent2)}
.log .lf.ok{color:#10b981}
.log .lf.ok b{color:#10b981}
.log li.sum{background:rgba(124,131,255,.08);border-radius:10px;padding:10px;margin-top:6px;border-bottom:0}

/* ===== Hasil ===== */
#hasil:not([hidden]){animation:fadeup .6s ease both}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:14px}
@media (max-width:760px){.stats{grid-template-columns:repeat(2,1fr)}}
.stats .tile{position:relative;overflow:hidden}
.stats .tile::after{content:"";position:absolute;right:-20px;top:-20px;width:70px;height:70px;border-radius:50%;background:var(--c,var(--accent));opacity:.18;filter:blur(8px)}
.stats .v{font-size:1.7rem}
.insights{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:16px}
.insights span{font-size:.8rem;padding:7px 13px;border-radius:10px;background:var(--glass2);border:1px solid var(--line)}
.insights b{color:var(--accent2)}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:.88rem}
th{font-size:.68rem;text-transform:uppercase;letter-spacing:.9px;color:var(--muted);text-align:left;padding:10px 12px;border-bottom:1px solid var(--line2);white-space:nowrap}
td{padding:12px;border-bottom:1px solid var(--line);white-space:nowrap}
td.n,th.n{text-align:right;font-family:"JetBrains Mono",ui-monospace,Menlo,Consolas,monospace}
tbody tr{transition:background .15s}
tbody tr:hover{background:rgba(124,131,255,.08)}
tfoot td{font-weight:700;border-bottom:0;background:rgba(124,131,255,.1)}
tr.aktif{background:rgba(124,131,255,.14)}
.proc{display:inline-flex;align-items:center;gap:8px;font-weight:700}
.formula{font-size:.76rem;color:var(--muted);margin-top:14px}
.empty-state{text-align:center;padding:44px 16px;color:var(--muted);font-size:.9rem}
.empty-state svg{opacity:.5;margin-bottom:10px;animation:spin 16s linear infinite}
.row-actions{display:flex;gap:6px;justify-content:flex-end}
form.inline{display:inline;margin:0}
.qbadge{font-size:.72rem;padding:2px 8px;border-radius:99px;background:rgba(124,131,255,.16);color:var(--accent);font-weight:700}
footer{text-align:center;color:var(--muted);font-size:.76rem}
#confetti{position:fixed;inset:0;pointer-events:none;z-index:60}
@media (prefers-reduced-motion:reduce){*{animation:none!important}}
</style>
</head>
<body>

<div class="bg" aria-hidden="true"><i class="orb o1"></i><i class="orb o2"></i><i class="orb o3"></i></div>

<header class="topbar">
  <div class="topbar-in">
    <div class="brand">
      <div class="logo">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/></svg>
      </div>
      <div>
        <h1>Round Robin Scheduler</h1>
        <p>Simulator penjadwalan CPU</p>
      </div>
    </div>
    <div class="top-r">
      <span class="pill mono">preemptive · time quantum</span>
      <button type="button" class="theme" onclick="toggleTheme()" title="Ganti tema" aria-label="Ganti tema">
        <svg class="ico-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="ico-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
    </div>
  </div>
</header>

<main class="container">

  {{-- ====== HERO ====== --}}
  <section class="hero rise @isset($hasil) compact @endisset">
    <div>
      <span class="eyebrow"><i></i>Penjadwalan CPU</span>
      <h2>Lihat <span class="grad">Round Robin</span> bekerja, langkah demi langkah.</h2>
      <p>Masukkan proses dan time quantum, lalu saksikan CPU membagi waktu secara adil ke setiap proses lewat animasi interaktif lengkap dengan Gantt chart dan log eksekusi.</p>
      <div class="hero-chips">
        <span><b>01</b> Isi proses</span>
        <span><b>02</b> Atur quantum</span>
        <span><b>03</b> Tonton simulasinya</span>
      </div>
    </div>
    <div class="orbit" aria-hidden="true">
      <div class="ring"><i style="--c:#7c83ff"></i><i style="--c:#22d3ee"></i><i style="--c:#f472b6"></i></div>
      <div class="ring r2"></div>
      <div class="core-mini">CPU</div>
    </div>
  </section>

  @if (session('status'))
    <div class="alert ok">{{ session('status') }}</div>
  @endif

  <div class="layout">

    {{-- ====== KONFIGURASI ====== --}}
    <section class="card rise" style="--d:.08s">
      <div class="card-h">
        <h2>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/></svg>
          Konfigurasi
        </h2>
        <span class="sub">Atur proses &amp; quantum</span>
      </div>

      @if ($errors->any())
        <div class="alert err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
      @endif

      <form method="POST" action="{{ route('hitung') }}">
        @csrf
        <div class="row2">
          <div>
            <label class="f" for="quantum">Time Quantum</label>
            <input id="quantum" type="number" name="quantum" min="1" max="100" value="{{ old('quantum', $input['quantum'] ?? 3) }}" required>
          </div>
          <div>
            <label class="f" for="contoh">Contoh data</label>
            <select id="contoh" onchange="isiContoh(this.value); this.value='';">
              <option value="">Pilih…</option>
              <option value="dasar">Soal dasar (3 proses)</option>
              <option value="idle">Ada CPU idle</option>
              <option value="padat">5 proses padat</option>
            </select>
          </div>
        </div>

        <div class="phead"><span>Proses</span><span>Arrival</span><span>Burst</span><span></span></div>
        <div id="rows">
          @foreach ($rows as $i => $p)
            <div class="prow">
              <input name="proses[{{ $i }}][nama]" value="{{ $p['nama'] }}" maxlength="20" required>
              <input type="number" min="0" max="1000" name="proses[{{ $i }}][at]" value="{{ $p['at'] }}" required>
              <input type="number" min="1" max="200" name="proses[{{ $i }}][bt]" value="{{ $p['bt'] }}" required>
              <button type="button" class="btn danger x" title="Hapus" onclick="this.closest('.prow').remove()">&times;</button>
            </div>
          @endforeach
        </div>
        <div class="hint">Arrival = waktu kedatangan proses. Burst = lama waktu eksekusi yang dibutuhkan.</div>

        <div class="actions">
          <button type="button" class="btn" onclick="tambahProses()">+ Proses</button>
          <button type="submit" class="btn primary">
            <svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>
            Jalankan Simulasi
          </button>
        </div>
      </form>
    </section>

    {{-- ====== SIMULASI ====== --}}
    <section class="card rise" style="--d:.16s">
      @isset($hasil)
        <div class="card-h">
          <h2>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="3"/><path d="M9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4"/></svg>
            Simulasi Eksekusi
          </h2>
          <span class="sub">{{ count($hasil['baris']) }} proses · {{ count($hasil['gantt']) }} langkah</span>
        </div>

        <div class="stage-top">
          <div class="core" id="core" style="--p:0;--c:{{ $palet[0] }}">
            <div class="core-in"><div class="core-k">CPU</div><div class="core-v mono" id="st-cpu">—</div></div>
          </div>
          <div class="stage-info">
            <div class="tiles">
              <div class="tile"><div class="k">Waktu</div><div class="v mono"><span id="st-time">0</span><span class="muted" style="font-size:.8rem"> / {{ $hasil['total'] }}</span></div></div>
              <div class="tile"><div class="k">Langkah</div><div class="v mono" id="st-step">0 / {{ count($hasil['gantt']) }}</div></div>
              <div class="tile"><div class="k">Quantum</div><div class="v mono">{{ $input['quantum'] }}</div></div>
            </div>
            <div class="sec">Ready queue</div>
            <div class="chips mono" id="queue"></div>
          </div>
        </div>

        <div class="sec">Sisa burst time</div>
        @foreach ($hasil['baris'] as $i => $b)
          <div class="pb" id="pb-{{ $i }}" style="--c: {{ $palet[$i % count($palet)] }}">
            <div class="name"><span class="dot"></span>{{ $b['nama'] }}</div>
            <div class="track"><div class="bar"></div></div>
            <div class="num mono">{{ $b['bt'] }} / {{ $b['bt'] }}</div>
            <div class="badge">Menunggu</div>
          </div>
        @endforeach

        <div class="sec">Gantt chart</div>
        <div class="gantt-track">
          <div class="gantt" id="gantt">
            @foreach ($hasil['gantt'] as $g)
              <div class="blok {{ $g['idx'] === null ? 'idle' : '' }}" style="width: {{ round(($g['selesai'] - $g['mulai']) / $hasil['total'] * 100, 4) }}%; --c: {{ $g['idx'] === null ? '#475569' : $palet[$g['idx'] % count($palet)] }}">
                <div class="fill"></div><span class="label mono">{{ $g['nama'] }}</span>
              </div>
            @endforeach
          </div>
          <div class="playhead" id="playhead"></div>
        </div>
        <div class="ticks mono">
          @foreach ($hasil['gantt'] as $g)
            <span class="tick {{ $loop->first ? 'first' : '' }}" style="left: {{ round($g['mulai'] / $hasil['total'] * 100, 4) }}%">{{ $g['mulai'] }}</span>
          @endforeach
          <span class="tick last" style="left: 100%">{{ $hasil['total'] }}</span>
        </div>

        <div class="progress"><div id="progress-fill"></div></div>

        <div class="controls">
          <button type="button" class="btn icon" id="btn-reset" title="Ulang dari awal"><svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M12 5V1L7 6l5 5V7a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z"/></svg></button>
          <button type="button" class="btn icon" id="btn-prev" title="Langkah sebelumnya"><svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M6 6h2v12H6zm3.5 6 8.5 6V6z"/></svg></button>
          <button type="button" class="btn primary" id="btn-play"></button>
          <button type="button" class="btn icon" id="btn-next" title="Langkah berikutnya"><svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M16 6h2v12h-2zM6 18l8.5-6L6 6z"/></svg></button>
          <button type="button" class="btn icon" id="btn-end" title="Lewati ke hasil"><svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M4 18l8.5-6L4 6v12zm9-12v12l8.5-6L13 6z"/></svg></button>
          <span class="grow"></span>
          <label class="sub" for="speed">Kecepatan</label>
          <select id="speed">
            <option value="0.5">0.5&times;</option>
            <option value="1" selected>1&times;</option>
            <option value="2">2&times;</option>
            <option value="4">4&times;</option>
          </select>
        </div>

        <div class="sec">Log eksekusi</div>
        <ul class="log" id="log"></ul>
      @else
        <div class="empty-state">
          <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/></svg>
          <div>Atur proses dan quantum di panel kiri,<br>atau pilih <strong>Contoh data</strong>, lalu tekan <strong>Jalankan Simulasi</strong>.</div>
        </div>
      @endisset
    </section>
  </div>

  {{-- ====== HASIL ====== --}}
  @isset($hasil)
    @php
        $maxWt = collect($hasil['baris'])->sortByDesc('wt')->first();
        $minWt = collect($hasil['baris'])->sortBy('wt')->first();
    @endphp
    <section class="card" id="hasil" hidden>
      <div class="card-h"><h2>Hasil Perhitungan</h2><span class="sub">Simulasi selesai</span></div>

      <div class="stats">
        <div class="tile" style="--c:#7c83ff"><div class="k">Rata-rata TAT</div><div class="v mono"><span data-target="{{ $hasil['rata_tat'] }}" data-dec="2">{{ $hasil['rata_tat'] }}</span></div></div>
        <div class="tile" style="--c:#22d3ee"><div class="k">Rata-rata WT</div><div class="v mono"><span data-target="{{ $hasil['rata_wt'] }}" data-dec="2">{{ $hasil['rata_wt'] }}</span></div></div>
        <div class="tile" style="--c:#f59e0b"><div class="k">Total waktu</div><div class="v mono"><span data-target="{{ $hasil['total'] }}" data-dec="0">{{ $hasil['total'] }}</span></div></div>
        <div class="tile" style="--c:#f472b6"><div class="k">Langkah eksekusi</div><div class="v mono"><span data-target="{{ count($hasil['gantt']) }}" data-dec="0">{{ count($hasil['gantt']) }}</span></div></div>
      </div>

      <div class="insights">
        <span>Waktu tunggu terlama: <b>{{ $maxWt['nama'] }}</b> ({{ $maxWt['wt'] }})</span>
        <span>Waktu tunggu terpendek: <b>{{ $minWt['nama'] }}</b> ({{ $minWt['wt'] }})</span>
      </div>

      <div class="table-wrap">
        <table>
          <thead><tr><th>Proses</th><th class="n">AT</th><th class="n">BT</th><th class="n">CT</th><th class="n">TAT</th><th class="n">WT</th></tr></thead>
          <tbody>
            @foreach ($hasil['baris'] as $i => $b)
              <tr>
                <td><span class="proc" style="--c: {{ $palet[$i % count($palet)] }}"><span class="dot"></span>{{ $b['nama'] }}</span></td>
                <td class="n">{{ $b['at'] }}</td><td class="n">{{ $b['bt'] }}</td>
                <td class="n">{{ $b['ct'] }}</td><td class="n">{{ $b['tat'] }}</td><td class="n">{{ $b['wt'] }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr><td colspan="4">Rata-rata</td><td class="n">{{ $hasil['rata_tat'] }}</td><td class="n">{{ $hasil['rata_wt'] }}</td></tr>
          </tfoot>
        </table>
      </div>
      <div class="formula mono">TAT = CT − AT &nbsp;·&nbsp; WT = TAT − BT</div>
    </section>
  @endisset

  {{-- ====== RIWAYAT ====== --}}
  <section class="card rise" style="--d:.24s">
    <div class="card-h">
      <div>
        <h2>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          Riwayat Simulasi
        </h2>
        <span class="sub">10 simulasi terakhir</span>
      </div>
      @if ($riwayat->count())
        <form method="POST" action="{{ route('simulasi.hapus-semua') }}" class="inline" onsubmit="return confirm('Hapus semua riwayat simulasi?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn sm danger">Hapus semua</button>
        </form>
      @endif
    </div>

    @if ($riwayat->isEmpty())
      <div class="empty-state">Belum ada riwayat. Jalankan simulasi pertama Anda.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>ID</th><th>Waktu</th><th class="n">Quantum</th><th class="n">Proses</th><th class="n">Avg TAT</th><th class="n">Avg WT</th><th class="n">Total</th><th></th></tr>
          </thead>
          <tbody>
            @foreach ($riwayat as $r)
              <tr class="{{ isset($aktif) && $aktif->id === $r->id ? 'aktif' : '' }}">
                <td class="mono">#{{ $r->id }}</td>
                <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                <td class="n"><span class="qbadge">Q={{ $r->quantum }}</span></td>
                <td class="n">{{ count($r->proses) }}</td>
                <td class="n">{{ $r->rata_tat }}</td>
                <td class="n">{{ $r->rata_wt }}</td>
                <td class="n">{{ $r->total_waktu }}</td>
                <td>
                  <div class="row-actions">
                    <a class="btn sm" href="{{ route('simulasi.show', $r) }}">Lihat</a>
                    <form method="POST" action="{{ route('simulasi.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus riwayat ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn sm danger">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

  <footer>Round Robin Scheduler · dibuat dengan Laravel</footer>
</main>

@isset($hasil)<canvas id="confetti"></canvas>@endisset

<script>
  var rowN = {{ count($rows) }};

  function toggleTheme() {
    var h = document.documentElement;
    var t = h.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    h.setAttribute('data-theme', t);
    try { localStorage.setItem('rr-theme', t); } catch (e) {}
  }

  function tambahBaris(nama, at, bt) {
    var el = document.createElement('div');
    el.className = 'prow';
    el.innerHTML =
      '<input name="proses[' + rowN + '][nama]" value="' + nama + '" maxlength="20" required>' +
      '<input type="number" min="0" max="1000" name="proses[' + rowN + '][at]" value="' + at + '" required>' +
      '<input type="number" min="1" max="200" name="proses[' + rowN + '][bt]" value="' + bt + '" required>' +
      '<button type="button" class="btn danger x" title="Hapus" onclick="this.closest(\'.prow\').remove()">&times;</button>';
    document.getElementById('rows').appendChild(el);
    rowN++;
  }

  function tambahProses() {
    tambahBaris('P' + (document.querySelectorAll('.prow').length + 1), 0, 1);
  }

  var CONTOH = {
    dasar: { q: 3, p: [['P1', 0, 5], ['P2', 1, 3], ['P3', 2, 8]] },
    idle:  { q: 2, p: [['P1', 0, 2], ['P2', 10, 3], ['P3', 11, 4]] },
    padat: { q: 3, p: [['P1', 0, 8], ['P2', 1, 4], ['P3', 2, 9], ['P4', 3, 5], ['P5', 4, 2]] }
  };

  function isiContoh(key) {
    if (!key || !CONTOH[key]) return;
    document.getElementById('quantum').value = CONTOH[key].q;
    document.getElementById('rows').innerHTML = '';
    rowN = 0;
    CONTOH[key].p.forEach(function (r) { tambahBaris(r[0], r[1], r[2]); });
  }
</script>

@isset($hasil)
<script>
(function () {
  var DATA = @json($hasil);
  var PALET = @json($palet);
  var steps = DATA.gantt;
  var baris = DATA.baris;
  var QUANTUM = {{ (int) $input['quantum'] }};
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var blocks = Array.prototype.slice.call(document.querySelectorAll('#gantt .blok'));
  var el = {
    time: document.getElementById('st-time'),
    cpu: document.getElementById('st-cpu'),
    core: document.getElementById('core'),
    step: document.getElementById('st-step'),
    queue: document.getElementById('queue'),
    head: document.getElementById('playhead'),
    prog: document.getElementById('progress-fill'),
    hasil: document.getElementById('hasil'),
    play: document.getElementById('btn-play'),
    speed: document.getElementById('speed'),
    log: document.getElementById('log')
  };
  var ICON_PLAY = '<svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>';
  var ICON_PAUSE = '<svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M6 5h4v14H6zM14 5h4v14h-4z"/></svg>';
  var LABEL = { wait: 'Menunggu', ready: 'Antre', run: 'Berjalan', done: 'Selesai' };

  var n = 0, playing = false, timer = null, raf = null, revealed = false, logCount = 0;
  var initialQueue = [];
  baris.forEach(function (b, i) { if (b.at <= 0) initialQueue.push(i); });

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function warna(g) { return g.idx === null ? '#64748b' : PALET[g.idx % PALET.length]; }
  function durMs(i) {
    var unit = steps[i].selesai - steps[i].mulai;
    return Math.max(160, unit * 400 / Number(el.speed.value));
  }

  function sisaPada(k) {
    var s = baris.map(function (b) { return b.bt; });
    for (var i = 0; i < k; i++) {
      if (steps[i].idx !== null) s[steps[i].idx] -= steps[i].selesai - steps[i].mulai;
    }
    return s;
  }

  function setTime(t) {
    el.time.textContent = Math.round(t);
    el.head.style.left = (t / DATA.total * 100) + '%';
  }

  function setBar(i, sisa, key) {
    var row = document.getElementById('pb-' + i);
    var b = baris[i];
    var v = Math.max(0, sisa);
    row.querySelector('.bar').style.width = (v / b.bt * 100) + '%';
    row.querySelector('.num').textContent = Math.round(v) + ' / ' + b.bt;
    row.classList.toggle('running', key === 'run');
    var badge = row.querySelector('.badge');
    badge.textContent = LABEL[key];
    badge.className = 'badge s-' + key;
  }

  function drawQueue(list) {
    if (!list.length) { el.queue.innerHTML = '<span class="empty">kosong</span>'; return; }
    el.queue.innerHTML = list.map(function (i) {
      return '<span class="chip" style="--c:' + PALET[i % PALET.length] + '">' + esc(baris[i].nama) + '</span>';
    }).join('<span class="arrow">›</span>');
  }

  function cpuRun(g) {
    el.core.style.setProperty('--c', warna(g));
    el.core.classList.add('active');
    el.cpu.textContent = g.idx === null ? 'IDLE' : g.nama;
  }
  function cpuRest(k) {
    el.core.classList.remove('active');
    el.core.style.setProperty('--p', 0);
    el.cpu.textContent = k >= steps.length ? '✓' : '—';
  }

  // ----- Log eksekusi (dengan rumus pengerjaan) -----
  function logHtml(i, isNew) {
    var g = steps[i];
    var dur = g.selesai - g.mulai;
    var rentang = 't=' + g.mulai + '→' + g.selesai;
    var antre = g.queue.length
      ? g.queue.map(function (x) { return esc(baris[x].nama); }).join(' → ')
      : 'kosong';
    var isi;

    if (g.idx === null) {
      isi = '<div class="lh">CPU idle, menunggu proses berikutnya datang</div>' +
        '<span class="lf">Durasi idle = waktu selesai − waktu mulai = ' + g.selesai + ' − ' + g.mulai + ' = <b>' + dur + '</b></span>' +
        '<span class="lf">Antrean: ' + antre + '</span>';
    } else {
      var b = baris[g.idx];
      var sebelum = sisaPada(i)[g.idx];
      var sesudah = sebelum - dur;
      isi = '<div class="lh">' + esc(g.nama) + ' dijalankan</div>' +
        '<span class="lf">Durasi = min(Q, sisa) = min(' + QUANTUM + ', ' + sebelum + ') = <b>' + dur + '</b></span>' +
        '<span class="lf">Waktu selesai = mulai + durasi = ' + g.mulai + ' + ' + dur + ' = <b>' + g.selesai + '</b></span>' +
        '<span class="lf">Sisa burst = ' + sebelum + ' − ' + dur + ' = <b>' + sesudah + '</b>' +
        (sesudah > 0 ? ' → kembali ke antrean' : ' → selesai') + '</span>';
      if (sesudah <= 0) {
        isi += '<span class="lf ok">CT = ' + g.selesai + '</span>' +
          '<span class="lf ok">TAT = CT − AT = ' + g.selesai + ' − ' + b.at + ' = <b>' + b.tat + '</b></span>' +
          '<span class="lf ok">WT = TAT − BT = ' + b.tat + ' − ' + b.bt + ' = <b>' + b.wt + '</b></span>';
      }
      isi += '<span class="lf">Antrean: ' + antre + '</span>';
    }

    return '<li' + (isNew ? ' class="new"' : '') + '><span class="dot" style="--c:' + warna(g) + '"></span>' +
      '<span class="lt mono">' + rentang + '</span><div class="lb">' + isi + '</div></li>';
  }

  function ringkasanHtml() {
    var tat = baris.map(function (b) { return b.tat; });
    var wt = baris.map(function (b) { return b.wt; });
    return '<li class="sum new"><span class="dot" style="--c:#10b981"></span>' +
      '<span class="lt mono">selesai</span><div class="lb">' +
      '<div class="lh">Ringkasan hasil</div>' +
      '<span class="lf">Rata-rata TAT = (' + tat.join(' + ') + ') / ' + baris.length + ' = <b>' + DATA.rata_tat + '</b></span>' +
      '<span class="lf">Rata-rata WT = (' + wt.join(' + ') + ') / ' + baris.length + ' = <b>' + DATA.rata_wt + '</b></span>' +
      '</div></li>';
  }

  function syncLog(k) {
    if (k === logCount) return;
    if (k === logCount + 1) {
      var h1 = logHtml(k - 1, true);
      if (k >= steps.length) h1 += ringkasanHtml();
      el.log.insertAdjacentHTML('beforeend', h1);
    } else {
      var h = '';
      for (var i = 0; i < k; i++) h += logHtml(i, false);
      if (k >= steps.length) h += ringkasanHtml();
      el.log.innerHTML = h;
    }
    logCount = k;
    el.log.scrollTop = el.log.scrollHeight;
  }

  // ----- Angka naik & konfeti -----
  function countUp(node) {
    var target = parseFloat(node.dataset.target);
    var dec = parseInt(node.dataset.dec || '0', 10);
    if (reduced) { node.textContent = String(target); return; }
    var t0 = performance.now(), d = 900;
    function f(now) {
      var p = Math.min(1, (now - t0) / d);
      var e = 1 - Math.pow(1 - p, 3);
      node.textContent = p < 1 ? (target * e).toFixed(dec) : String(target);
      if (p < 1) requestAnimationFrame(f);
    }
    requestAnimationFrame(f);
  }

  function confetti() {
    if (reduced) return;
    var cv = document.getElementById('confetti');
    var cx = cv.getContext('2d');
    cv.width = window.innerWidth;
    cv.height = window.innerHeight;
    var parts = [];
    for (var i = 0; i < 140; i++) {
      parts.push({
        x: cv.width / 2 + (Math.random() - 0.5) * 240, y: cv.height * 0.38,
        vx: (Math.random() - 0.5) * 13, vy: -Math.random() * 12 - 4,
        g: 0.28 + Math.random() * 0.15, s: 5 + Math.random() * 6,
        r: Math.random() * 6.28, vr: (Math.random() - 0.5) * 0.4,
        c: PALET[Math.floor(Math.random() * PALET.length)]
      });
    }
    var t0 = performance.now(), total = 2600;
    function loop(now) {
      var life = now - t0;
      cx.clearRect(0, 0, cv.width, cv.height);
      parts.forEach(function (p) {
        p.vy += p.g; p.x += p.vx; p.y += p.vy; p.vx *= 0.99; p.r += p.vr;
        cx.save();
        cx.translate(p.x, p.y);
        cx.rotate(p.r);
        cx.globalAlpha = Math.max(0, 1 - life / total);
        cx.fillStyle = p.c;
        cx.fillRect(-p.s / 2, -p.s / 3, p.s, p.s * 0.6);
        cx.restore();
      });
      if (life < total) { requestAnimationFrame(loop); } else { cx.clearRect(0, 0, cv.width, cv.height); }
    }
    requestAnimationFrame(loop);
  }

  // ----- Render kondisi setelah k langkah (tanpa animasi) -----
  function render(k) {
    var t = k > 0 ? steps[k - 1].selesai : 0;
    blocks.forEach(function (b, i) {
      b.classList.add('instant');
      b.classList.toggle('show', i < k);
    });
    setTime(t);
    var s = sisaPada(k);
    baris.forEach(function (b, i) {
      setBar(i, s[i], s[i] <= 0 ? 'done' : (b.at > t ? 'wait' : 'ready'));
    });
    drawQueue(k > 0 ? steps[k - 1].queue : initialQueue);
    cpuRest(k);
    syncLog(k);
    el.step.textContent = k + ' / ' + steps.length;
    el.prog.style.width = (k / steps.length * 100) + '%';

    var selesai = k >= steps.length;
    el.hasil.hidden = !selesai;
    if (selesai && !revealed) {
      revealed = true;
      Array.prototype.forEach.call(document.querySelectorAll('[data-target]'), countUp);
    }
    if (!selesai) revealed = false;
  }

  // ----- Animasi satu langkah eksekusi -----
  function animateStep(i, done) {
    var g = steps[i], ms = durMs(i), b = blocks[i];
    var before = sisaPada(i);
    cpuRun(g);

    var q = (i > 0 ? steps[i - 1].queue : initialQueue).slice();
    if (g.idx !== null) q.shift();
    drawQueue(q);
    if (g.idx !== null) setBar(g.idx, before[g.idx], 'run');

    b.classList.remove('instant');
    void b.offsetWidth;
    b.style.setProperty('--dur', ms + 'ms');
    b.classList.add('show');

    var t0 = performance.now();
    function frame(now) {
      var p = Math.min(1, (now - t0) / ms);
      var t = g.mulai + (g.selesai - g.mulai) * p;
      setTime(t);
      el.core.style.setProperty('--p', (p * 100).toFixed(1));
      if (g.idx !== null) setBar(g.idx, before[g.idx] - (g.selesai - g.mulai) * p, 'run');
      if (p < 1) { raf = requestAnimationFrame(frame); } else { done(); }
    }
    raf = requestAnimationFrame(frame);
  }

  function updateBtn() {
    el.play.innerHTML = playing ? ICON_PAUSE + ' Jeda'
      : ICON_PLAY + (n >= steps.length ? ' Ulangi' : (n > 0 ? ' Lanjut' : ' Putar'));
  }

  function play() {
    if (playing) return;
    if (n >= steps.length) { n = 0; render(0); }
    playing = true;
    updateBtn();
    function run() {
      if (!playing) return;
      if (n >= steps.length) {
        playing = false;
        updateBtn();
        render(n);
        confetti();
        el.hasil.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        return;
      }
      animateStep(n, function () {
        if (!playing) return;
        n++;
        render(n);
        timer = setTimeout(run, 200);
      });
    }
    run();
  }

  function pause() {
    playing = false;
    clearTimeout(timer);
    cancelAnimationFrame(raf);
    render(n);
    updateBtn();
  }

  document.getElementById('btn-play').onclick = function () { playing ? pause() : play(); };
  document.getElementById('btn-reset').onclick = function () { pause(); n = 0; render(0); updateBtn(); };
  document.getElementById('btn-prev').onclick = function () { pause(); if (n > 0) { n--; render(n); } updateBtn(); };
  document.getElementById('btn-next').onclick = function () { pause(); if (n < steps.length) { n++; render(n); } updateBtn(); };
  document.getElementById('btn-end').onclick = function () { pause(); n = steps.length; render(n); updateBtn(); };

  render(0);
  updateBtn();
  if (reduced) {
    n = steps.length; render(n); updateBtn();
  } else {
    setTimeout(play, 600);
  }
})();
</script>
@endisset

</body>
</html>