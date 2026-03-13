<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Lensify') — Lensify</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root{
  --bg:    #0F0F11;
  --s1:    #18181B;
  --s2:    #222226;
  --bdr:   #2E2E33;
  --bdr2:  #3A3A40;
  --txt:   #FAFAFA;
  --txt2:  #A0A0AA;
  --txt3:  #62626E;
  --acc:   #6366F1;
  --acch:  #4F46E5;
  --accl:  rgba(99,102,241,.12);
  --red:   #EF4444;
  --grn:   #22C55E;
  --grnl:  rgba(34,197,94,.1);
  --r:     12px;
  --r2:    8px;
  --sh:    0 4px 24px rgba(0,0,0,.4);
  --sh2:   0 12px 48px rgba(0,0,0,.6);
  --ff:    'Plus Jakarta Sans', system-ui, sans-serif;
  --ff2:   'Instrument Serif', Georgia, serif;
}

body{background:var(--bg);color:var(--txt);font-family:var(--ff);font-size:15px;line-height:1.6;min-height:100vh}
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--bg)}
::-webkit-scrollbar-thumb{background:var(--bdr2);border-radius:99px}

/* ── NAV ── */
.nav{
  position:sticky;top:0;z-index:200;height:56px;
  display:flex;align-items:center;gap:2px;padding:0 16px;
  background:rgba(15,15,17,.9);backdrop-filter:blur(20px);
  border-bottom:1px solid var(--bdr);
}
.nav-logo{
  font-family:var(--ff2);font-size:1.35rem;font-style:italic;
  color:var(--txt);text-decoration:none;margin-right:6px;flex-shrink:0;
}
.nav-logo span{color:var(--acc)}
.nav-a{
  font-size:.8rem;font-weight:500;color:var(--txt2);
  text-decoration:none;padding:.32rem .65rem;border-radius:var(--r2);
  transition:all .15s;white-space:nowrap;
}
.nav-a:hover{color:var(--txt);background:var(--s2)}
.nav-a.on{color:var(--txt);background:var(--s2)}
.nav-gap{flex:1;min-width:0}
.nav-ava{
  width:28px;height:28px;border-radius:50%;
  background:linear-gradient(135deg,var(--acc),#8B5CF6);
  display:inline-flex;align-items:center;justify-content:center;
  font-size:.7rem;font-weight:700;color:#fff;flex-shrink:0;
}
.nav-name{font-size:.79rem;color:var(--txt2);font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:120px}

/* ── BTN ── */
.btn{
  display:inline-flex;align-items:center;gap:5px;
  font-family:var(--ff);font-size:.79rem;font-weight:600;
  padding:.44rem .9rem;border-radius:var(--r2);
  border:none;cursor:pointer;text-decoration:none;
  transition:all .18s;white-space:nowrap;line-height:1;flex-shrink:0;
}
.btn-pri{background:var(--acc);color:#fff}
.btn-pri:hover{background:var(--acch);transform:translateY(-1px);box-shadow:0 4px 16px rgba(99,102,241,.4)}
.btn-sec{background:var(--s2);border:1px solid var(--bdr2);color:var(--txt2)}
.btn-sec:hover{border-color:var(--txt2);color:var(--txt)}
.btn-ghost{background:transparent;color:var(--txt3)}
.btn-ghost:hover{background:var(--s1);color:var(--txt2)}
.btn-danger{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:var(--red)}
.btn-danger:hover{background:rgba(239,68,68,.2)}
.btn-full{width:100%;justify-content:center}
.btn-sm{font-size:.74rem;padding:.34rem .75rem}

/* ── FLASH ── */
.flash{
  display:flex;align-items:center;gap:10px;
  padding:.8rem 1rem;border-radius:var(--r2);
  font-size:.84rem;font-weight:500;margin-bottom:1.25rem;
  animation:sld .25s ease;
}
@keyframes sld{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
.flash-ok{background:var(--grnl);border:1px solid rgba(34,197,94,.25);color:var(--grn)}
.flash-err{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);color:var(--red)}

/* ── LAYOUT ── */
.page{max-width:1320px;margin:0 auto;padding:1.5rem 1rem 4rem}
.page-sm{max-width:480px;margin:0 auto;padding:2.5rem 1rem 4rem}
.page-md{max-width:660px;margin:0 auto;padding:1.5rem 1rem 4rem}

/* ── PAGE HEADER ── */
.ph{display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;margin-bottom:1.75rem;flex-wrap:wrap}
.ph-l h1{font-family:var(--ff2);font-size:1.85rem;font-style:italic;font-weight:400;line-height:1.1;letter-spacing:-.01em}
.ph-l h1 span{color:var(--acc)}
.ph-l p{color:var(--txt2);font-size:.83rem;margin-top:.2rem}

/* ── BREADCRUMB ── */
.bc{display:flex;align-items:center;gap:.3rem;font-size:.78rem;color:var(--txt3);margin-bottom:1rem;flex-wrap:wrap}
.bc a{color:var(--txt2);text-decoration:none;font-weight:500}
.bc a:hover{color:var(--acc)}

/* ── BADGE ── */
.tag{
  display:inline-flex;align-items:center;gap:.15rem;
  font-size:.67rem;font-weight:700;letter-spacing:.02em;
  padding:.18rem .52rem;border-radius:99px;
}
.tag-pub{background:rgba(34,197,94,.12);color:var(--grn);border:1px solid rgba(34,197,94,.2)}
.tag-prv{background:var(--s2);color:var(--txt3);border:1px solid var(--bdr)}
.tag-alb{background:rgba(99,102,241,.12);color:#A5B4FC;border:1px solid rgba(99,102,241,.2)}

/* ── CARD / FORM ── */
.card{background:var(--s1);border:1px solid var(--bdr);border-radius:var(--r);padding:1.75rem;box-shadow:var(--sh)}
.card-title{font-family:var(--ff2);font-size:1.55rem;font-style:italic;color:var(--txt);margin-bottom:.2rem}
.card-sub{color:var(--txt2);font-size:.83rem;margin-bottom:1.5rem}
.divider{height:1px;background:var(--bdr);margin:1.1rem 0}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
.fg{margin-bottom:.95rem}
label{display:block;font-size:.7rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--txt3);margin-bottom:.35rem}
input[type=text],input[type=email],input[type=password],textarea,select{
  width:100%;background:var(--s2);border:1px solid var(--bdr);
  border-radius:var(--r2);color:var(--txt);font-family:var(--ff);font-size:.87rem;
  padding:.6rem .85rem;outline:none;transition:border-color .15s,box-shadow .15s;
}
input:focus,textarea:focus,select:focus{border-color:var(--acc);box-shadow:0 0 0 3px rgba(99,102,241,.15)}
select option{background:var(--s2)}
textarea{resize:vertical;min-height:82px;line-height:1.6}
.ferr{font-size:.73rem;color:var(--red);margin-top:.28rem;font-weight:500}
.ffoot{text-align:center;margin-top:1.1rem;font-size:.82rem;color:var(--txt2)}
.ffoot a{color:var(--acc);text-decoration:none;font-weight:600}

/* Toggle */
.tog-row{display:flex;align-items:center;gap:.7rem}
.tog{position:relative;display:inline-block;width:38px;height:21px;flex-shrink:0}
.tog input{opacity:0;width:0;height:0}
.tog-t{position:absolute;cursor:pointer;inset:0;background:var(--bdr2);border-radius:99px;transition:background .2s}
.tog-t::before{content:'';position:absolute;width:15px;height:15px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:transform .2s;box-shadow:0 1px 3px rgba(0,0,0,.3)}
input:checked~.tog-t{background:var(--grn)}
input:checked~.tog-t::before{transform:translateX(17px)}
.tog-lbl{font-size:.83rem;color:var(--txt2)}
.tog-lbl strong{color:var(--txt)}

/* ── SEARCH ── */
.srow{display:flex;gap:.45rem;margin-bottom:1.25rem;flex-wrap:wrap}
.sbox{position:relative;flex:1;min-width:0}
.sbox svg{position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:var(--txt3);pointer-events:none;width:14px;height:14px}
.sbox input{padding-left:2.1rem}

/* ── CHIPS ── */
.chips{display:flex;gap:.35rem;flex-wrap:wrap;margin-bottom:1.1rem}
.chip{
  display:inline-flex;align-items:center;gap:.28rem;
  font-size:.73rem;font-weight:600;
  padding:.28rem .7rem;border-radius:99px;
  border:1px solid var(--bdr);background:var(--s1);
  color:var(--txt2);text-decoration:none;transition:all .15s;cursor:pointer;
}
.chip:hover,.chip.on{border-color:var(--acc);color:var(--acc);background:var(--accl)}

/* ── PHOTO GRID ── */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(200px,1fr));
  gap:.75rem;
}
.pcard{
  background:var(--s1);border:1px solid var(--bdr);border-radius:var(--r);overflow:hidden;
  box-shadow:var(--sh);transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s,border-color .22s;
}
.pcard:hover{transform:translateY(-5px);box-shadow:var(--sh2);border-color:var(--bdr2)}
.pthumb{position:relative;aspect-ratio:4/3;overflow:hidden;background:var(--s2)}
.pthumb img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease}
.pcard:hover .pthumb img{transform:scale(1.06)}

.pov{
  position:absolute;inset:0;
  background:linear-gradient(to top,rgba(0,0,0,.72) 0%,transparent 55%);
  opacity:0;transition:opacity .2s;
  display:flex;align-items:flex-end;padding:.65rem;gap:.28rem;
}
.pcard:hover .pov{opacity:1}
.pov a,.pov button{
  flex:1;text-align:center;font-size:.68rem;font-weight:700;
  letter-spacing:.05em;text-transform:uppercase;padding:.34rem;border-radius:5px;
  background:rgba(255,255,255,.13);backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.16);color:#fff;
  text-decoration:none;cursor:pointer;transition:background .15s;font-family:var(--ff);
}
.pov a:hover{background:rgba(255,255,255,.26)}
.pov button.del:hover{background:rgba(239,68,68,.55)}

.pvis{position:absolute;top:.5rem;left:.5rem;z-index:1}

.lpill{
  position:absolute;top:.5rem;right:.5rem;z-index:1;
  background:rgba(15,15,17,.75);backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.1);border-radius:99px;
  padding:.22rem .55rem;
  display:flex;align-items:center;gap:.25rem;
  font-size:.72rem;font-weight:700;color:rgba(255,255,255,.65);
  cursor:pointer;transition:all .18s;font-family:var(--ff);text-decoration:none;
}
.lpill:hover{transform:scale(1.08)}
.lpill.liked{color:#F87171}
.lpill .h{display:inline-block;transition:transform .25s cubic-bezier(.34,1.56,.64,1);line-height:1}
.lpill.liked .h{transform:scale(1.3)}

.pbody{padding:.72rem .8rem}
.ptitle{font-weight:600;font-size:.86rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--txt);margin-bottom:.2rem}
.pmeta{font-size:.71rem;color:var(--txt3);display:flex;align-items:center;gap:.35rem;flex-wrap:wrap}

/* ── PHOTO SHOW ── */
.show-wrap{display:grid;grid-template-columns:1fr 300px;gap:1.25rem;align-items:start}
.show-img{width:100%;border-radius:var(--r);border:1px solid var(--bdr);box-shadow:var(--sh2);display:block}
.sb{background:var(--s1);border:1px solid var(--bdr);border-radius:var(--r);overflow:hidden;position:sticky;top:68px}
.sb-top{padding:1rem 1.2rem;border-bottom:1px solid var(--bdr)}
.sb-top h2{font-family:var(--ff2);font-size:1.15rem;font-style:italic;margin-bottom:.35rem;line-height:1.3}
.sb-body{padding:1rem 1.2rem}
.mrow{display:flex;justify-content:space-between;align-items:center;padding:.42rem 0;border-bottom:1px solid var(--bdr);font-size:.79rem}
.mrow:last-child{border:none}
.mk{color:var(--txt3)}
.mv{font-weight:600;color:var(--txt);text-align:right}
.sb-acts{padding:.9rem 1.2rem;border-top:1px solid var(--bdr);display:flex;flex-direction:column;gap:.45rem}

.lbig{
  display:flex;align-items:center;justify-content:center;gap:.5rem;
  padding:.62rem 1rem;border-radius:var(--r2);
  border:1px solid var(--bdr2);background:var(--s1);
  font-family:var(--ff);font-size:.84rem;font-weight:600;
  color:var(--txt2);cursor:pointer;width:100%;transition:all .18s;
}
.lbig:hover{border-color:var(--acc);color:var(--acc);background:var(--accl)}
.lbig.liked{background:var(--accl);border-color:var(--acc);color:#A5B4FC}
.lbig .h{display:inline-block;transition:transform .25s cubic-bezier(.34,1.56,.64,1);line-height:1}
.lbig.liked .h{transform:scale(1.28)}

.vc{border:1px solid var(--bdr);border-radius:var(--r2);padding:.75rem .9rem;background:var(--s2)}
.vc.pub{border-color:rgba(34,197,94,.2);background:var(--grnl)}
.vc-hd{display:flex;align-items:center;gap:.38rem;font-weight:600;font-size:.82rem;margin-bottom:.28rem}
.vc p{font-size:.77rem;color:var(--txt2);line-height:1.5;margin-bottom:.65rem}

/* ── ALBUM GRID ── */
.agrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:.75rem}
.acard{
  background:var(--s1);border:1px solid var(--bdr);border-radius:var(--r);
  overflow:hidden;box-shadow:var(--sh);
  transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s;
  text-decoration:none;color:inherit;display:block;
}
.acard:hover{transform:translateY(-4px);box-shadow:var(--sh2)}
.acov{aspect-ratio:16/9;background:var(--s2);overflow:hidden;position:relative}
.acov img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s}
.acard:hover .acov img{transform:scale(1.06)}
.aempty{display:flex;align-items:center;justify-content:center;height:100%;color:var(--bdr2)}
.acnt{position:absolute;bottom:.45rem;right:.45rem;background:rgba(0,0,0,.65);color:rgba(255,255,255,.85);font-size:.67rem;font-weight:700;padding:.15rem .48rem;border-radius:99px;backdrop-filter:blur(4px)}
.abody{padding:.78rem .85rem}
.aname{font-weight:700;font-size:.86rem;color:var(--txt);margin-bottom:.15rem}
.adesc{font-size:.72rem;color:var(--txt3);overflow:hidden;white-space:nowrap;text-overflow:ellipsis}

/* ── UPLOAD ZONE ── */
.uz{
  border:2px dashed var(--bdr2);border-radius:var(--r);
  padding:1.6rem;text-align:center;cursor:pointer;
  transition:all .2s;position:relative;background:var(--s2);
}
.uz:hover,.uz.drag{border-color:var(--acc);background:var(--accl)}
.uz input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.uz-ico{font-size:1.9rem;margin-bottom:.5rem;line-height:1}
.uz p{font-size:.81rem;color:var(--txt2)}
.uz p strong{color:var(--txt)}
.prev-wrap{margin-top:.7rem;border-radius:var(--r2);overflow:hidden;border:1px solid var(--bdr);display:none}
.prev-wrap img{width:100%;max-height:170px;object-fit:cover;display:block}

/* ── HERO ── */
.hero{
  position:relative;overflow:hidden;
  background:linear-gradient(145deg,#13131A 0%,#1A1A2E 60%,#16213E 100%);
  border:1px solid var(--bdr);border-radius:var(--r);
  padding:2.5rem 2rem;margin-bottom:1.75rem;
}
.hero::before{
  content:'';position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(ellipse at 75% 40%,rgba(99,102,241,.18) 0%,transparent 65%),
             radial-gradient(ellipse at 20% 80%,rgba(139,92,246,.1) 0%,transparent 50%);
}
.hero h1{font-family:var(--ff2);font-size:2.4rem;font-style:italic;color:var(--txt);line-height:1.1;margin-bottom:.45rem;position:relative;letter-spacing:-.02em}
.hero h1 span{color:#818CF8}
.hero p{color:var(--txt2);font-size:.88rem;position:relative;max-width:460px}

/* ── EMPTY ── */
.empty{
  text-align:center;padding:3rem 1.5rem;
  background:var(--s1);border:1px dashed var(--bdr2);border-radius:var(--r);
}
.empty-i{font-size:2.5rem;margin-bottom:.75rem;line-height:1}
.empty h3{font-family:var(--ff2);font-size:1.25rem;font-style:italic;color:var(--txt);margin-bottom:.35rem}
.empty p{color:var(--txt2);font-size:.83rem;margin-bottom:1.25rem;line-height:1.6}

/* ── PAGINATION ── */
.pager{display:flex;gap:.3rem;justify-content:center;margin-top:2rem;flex-wrap:wrap}
.pager a,.pager span{
  display:inline-flex;align-items:center;justify-content:center;
  min-width:32px;height:32px;padding:0 .38rem;
  font-size:.77rem;font-weight:600;border-radius:var(--r2);
  border:1px solid var(--bdr);text-decoration:none;color:var(--txt2);transition:all .15s;
}
.pager a:hover{border-color:var(--acc);color:var(--acc);background:var(--accl)}
.pager .cur{background:var(--acc);border-color:var(--acc);color:#fff}
.pager .off{opacity:.25;pointer-events:none}

/* ── INFO BOX ── */
.info-box{background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);border-radius:var(--r2);padding:.7rem .9rem;font-size:.81rem;color:#A5B4FC;margin-bottom:.95rem;line-height:1.5}
.info-box a{color:#818CF8;font-weight:600;text-decoration:none}

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .grid{grid-template-columns:repeat(auto-fill,minmax(180px,1fr))}
}
@media(max-width:860px){
  .show-wrap{grid-template-columns:1fr}
  .sb{position:static}
  .hero h1{font-size:2rem}
}
@media(max-width:640px){
  .nav{padding:0 10px;gap:1px}
  .nav-name{display:none}
  .nav-a{padding:.3rem .5rem;font-size:.75rem}
  .page{padding:1rem .85rem 3rem}
  .page-md{padding:1rem .85rem 3rem}
  .page-sm{padding:1.5rem .85rem 3rem}
  .ph{flex-direction:column;align-items:flex-start;gap:.6rem;margin-bottom:1.25rem}
  .ph-l h1{font-size:1.55rem}
  .frow{grid-template-columns:1fr}
  .card{padding:1.25rem}
  .hero{padding:1.6rem 1rem;margin-bottom:1.25rem}
  .hero h1{font-size:1.65rem}
  .grid{grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.55rem}
  .agrid{grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.55rem}
  .srow{flex-wrap:nowrap}
}
@media(max-width:400px){
  .grid{grid-template-columns:1fr 1fr}
  .agrid{grid-template-columns:1fr 1fr}
}
</style>
@stack('styles')
</head>
<body>

<nav class="nav">
  <a href="{{ route('explore.index') }}" class="nav-logo">Lens<span>ify</span></a>
  <a href="{{ route('explore.index') }}" class="nav-a {{ request()->routeIs('explore.*') ? 'on' : '' }}">Explore</a>
  @auth
  <a href="{{ route('photos.index') }}" class="nav-a {{ request()->routeIs('photos.*') ? 'on' : '' }}">Galeri</a>
  <a href="{{ route('albums.index') }}" class="nav-a {{ request()->routeIs('albums.*') ? 'on' : '' }}">Album</a>
  @endauth
  <div class="nav-gap"></div>
  @auth
    <span class="nav-name">{{ Auth::user()->name }}</span>
    <div class="nav-ava">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
    <a href="{{ route('photos.create') }}" class="btn btn-pri btn-sm" style="margin-left:4px">+ Unggah</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline;margin-left:2px">
      @csrf
      <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
    </form>
  @else
    <a href="{{ route('login') }}"    class="btn btn-sec btn-sm">Masuk</a>
    <a href="{{ route('register') }}" class="btn btn-pri btn-sm">Daftar</a>
  @endauth
</nav>

<div class="page">
  @if(session('success'))
    <div class="flash flash-ok">✓ {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="flash flash-err">✗ {{ session('error') }}</div>
  @endif
  @yield('content')
</div>

@stack('scripts')
</body>
</html>
