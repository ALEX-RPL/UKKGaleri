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
  --c-bg:    #0F0F11;
  --c-s1:    #18181B;
  --c-s2:    #222226;
  --c-bdr:   #2E2E33;
  --c-bdr2:  #3A3A40;
  --c-txt:   #FAFAFA;
  --c-txt2:  #A0A0AA;
  --c-txt3:  #62626E;
  --c-acc:   #6366F1;
  --c-acc-h: #4F46E5;
  --c-acc-l: rgba(99,102,241,.12);
  --c-red:   #EF4444;
  --c-grn:   #22C55E;
  --c-grn-l: rgba(34,197,94,.1);
  --c-ylw:   #F59E0B;
  --r:       12px;
  --r2:      8px;
  --sh:      0 4px 24px rgba(0,0,0,.4);
  --sh2:     0 12px 48px rgba(0,0,0,.6);
  --ff:      'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
  --ff2:     'Instrument Serif', Georgia, serif;
}

body{background:var(--c-bg);color:var(--c-txt);font-family:var(--ff);font-size:15px;line-height:1.6;min-height:100vh}

/* ── scrollbar ─────────────────────────── */
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--c-bg)}
::-webkit-scrollbar-thumb{background:var(--c-bdr2);border-radius:99px}

/* ── NAV ──────────────────────────────── */
.nav{
  position:sticky;top:0;z-index:200;
  height:58px;
  display:flex;align-items:center;gap:4px;
  padding:0 20px;
  background:rgba(15,15,17,.88);
  backdrop-filter:blur(20px);
  border-bottom:1px solid var(--c-bdr);
}
.nav-logo{
  font-family:var(--ff2);font-size:1.4rem;font-style:italic;
  color:var(--c-txt);text-decoration:none;margin-right:8px;
  letter-spacing:-.01em;
}
.nav-logo span{color:var(--c-acc)}
.nav-a{
  font-size:.81rem;font-weight:500;
  color:var(--c-txt2);text-decoration:none;
  padding:.35rem .75rem;border-radius:var(--r2);
  transition:all .15s;white-space:nowrap;
}
.nav-a:hover{color:var(--c-txt);background:var(--c-s2)}
.nav-a.on{color:var(--c-txt);background:var(--c-s2)}
.nav-gap{flex:1}
.nav-ava{
  width:28px;height:28px;border-radius:50%;
  background:linear-gradient(135deg,var(--c-acc),#8B5CF6);
  display:inline-flex;align-items:center;justify-content:center;
  font-size:.72rem;font-weight:700;color:#fff;flex-shrink:0;
}
.nav-name{font-size:.8rem;color:var(--c-txt2);font-weight:500}

/* ── BUTTONS ─────────────────────────── */
.btn{
  display:inline-flex;align-items:center;gap:6px;
  font-family:var(--ff);font-size:.8rem;font-weight:600;
  padding:.48rem 1rem;border-radius:var(--r2);
  border:none;cursor:pointer;text-decoration:none;
  transition:all .18s;white-space:nowrap;line-height:1;
}
.btn-pri{background:var(--c-acc);color:#fff}
.btn-pri:hover{background:var(--c-acc-h);transform:translateY(-1px);box-shadow:0 4px 16px rgba(99,102,241,.4)}
.btn-sec{background:var(--c-s2);border:1px solid var(--c-bdr2);color:var(--c-txt2)}
.btn-sec:hover{border-color:var(--c-txt2);color:var(--c-txt)}
.btn-ghost{background:transparent;color:var(--c-txt3)}
.btn-ghost:hover{background:var(--c-s1);color:var(--c-txt2)}
.btn-danger{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:var(--c-red)}
.btn-danger:hover{background:rgba(239,68,68,.2)}
.btn-full{width:100%;justify-content:center}
.btn-sm{font-size:.76rem;padding:.36rem .85rem}
.btn-xs{font-size:.72rem;padding:.28rem .65rem}

/* ── FLASH ─────────────────────────────── */
.flash{
  display:flex;align-items:center;gap:10px;
  padding:.85rem 1.1rem;border-radius:var(--r2);
  font-size:.84rem;font-weight:500;
  margin-bottom:1.5rem;
  animation:slideDown .28s ease;
}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
.flash-ok{background:var(--c-grn-l);border:1px solid rgba(34,197,94,.25);color:var(--c-grn)}
.flash-err{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);color:var(--c-red)}

/* ── PAGE WRAPPER ──────────────────────── */
.page{max-width:1320px;margin:0 auto;padding:2rem 1.5rem 4rem}
.page-sm{max-width:520px;margin:0 auto;padding:3rem 1.5rem 4rem}
.page-md{max-width:700px;margin:0 auto;padding:2rem 1.5rem 4rem}

/* ── PAGE HEADER ──────────────────────── */
.ph{display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;margin-bottom:2rem}
.ph-l h1{font-family:var(--ff2);font-size:2rem;font-style:italic;font-weight:400;line-height:1.1;letter-spacing:-.01em}
.ph-l h1 span{color:var(--c-acc);font-style:italic}
.ph-l p{color:var(--c-txt2);font-size:.84rem;margin-top:.3rem}

/* ── BREADCRUMB ──────────────────────── */
.bc{display:flex;align-items:center;gap:.3rem;font-size:.78rem;color:var(--c-txt3);margin-bottom:1.25rem;flex-wrap:wrap}
.bc a{color:var(--c-txt2);text-decoration:none;font-weight:500}
.bc a:hover{color:var(--c-acc)}

/* ── BADGE ────────────────────────────── */
.tag{
  display:inline-flex;align-items:center;gap:.2rem;
  font-size:.68rem;font-weight:700;letter-spacing:.02em;
  padding:.2rem .6rem;border-radius:99px;
}
.tag-pub{background:rgba(34,197,94,.12);color:var(--c-grn);border:1px solid rgba(34,197,94,.2)}
.tag-prv{background:var(--c-s2);color:var(--c-txt3);border:1px solid var(--c-bdr)}
.tag-alb{background:rgba(99,102,241,.12);color:#A5B4FC;border:1px solid rgba(99,102,241,.2)}

/* ── FORM ─────────────────────────────── */
.card{background:var(--c-s1);border:1px solid var(--c-bdr);border-radius:var(--r);padding:2rem;box-shadow:var(--sh)}
.card-title{font-family:var(--ff2);font-size:1.6rem;font-style:italic;color:var(--c-txt);margin-bottom:.2rem}
.card-sub{color:var(--c-txt2);font-size:.84rem;margin-bottom:1.75rem}
.divider{height:1px;background:var(--c-bdr);margin:1.25rem 0}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.fg{margin-bottom:1.1rem}
label{display:block;font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--c-txt3);margin-bottom:.4rem}
input[type=text],input[type=email],input[type=password],textarea,select{
  width:100%;background:var(--c-s2);border:1px solid var(--c-bdr);
  border-radius:var(--r2);color:var(--c-txt);font-family:var(--ff);font-size:.88rem;
  padding:.65rem .9rem;outline:none;transition:border-color .15s,box-shadow .15s;
}
input:focus,textarea:focus,select:focus{border-color:var(--c-acc);box-shadow:0 0 0 3px rgba(99,102,241,.15)}
select option{background:var(--c-s2)}
textarea{resize:vertical;min-height:88px;line-height:1.6}
.ferr{font-size:.74rem;color:var(--c-red);margin-top:.3rem;font-weight:500}
.ffoot{text-align:center;margin-top:1.25rem;font-size:.83rem;color:var(--c-txt2)}
.ffoot a{color:var(--c-acc);text-decoration:none;font-weight:600}

/* Toggle */
.tog-row{display:flex;align-items:center;gap:.75rem}
.tog{position:relative;display:inline-block;width:40px;height:22px;flex-shrink:0}
.tog input{opacity:0;width:0;height:0}
.tog-t{position:absolute;cursor:pointer;inset:0;background:var(--c-bdr2);border-radius:99px;transition:background .2s}
.tog-t::before{content:'';position:absolute;width:16px;height:16px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:transform .2s;box-shadow:0 1px 3px rgba(0,0,0,.3)}
input:checked~.tog-t{background:var(--c-grn)}
input:checked~.tog-t::before{transform:translateX(18px)}
.tog-lbl{font-size:.84rem;color:var(--c-txt2)}
.tog-lbl strong{color:var(--c-txt)}

/* ── SEARCH ───────────────────────────── */
.srow{display:flex;gap:.5rem;margin-bottom:1.5rem}
.sbox{position:relative;flex:1}
.sbox svg{position:absolute;left:.8rem;top:50%;transform:translateY(-50%);color:var(--c-txt3);pointer-events:none;width:14px;height:14px}
.sbox input{padding-left:2.3rem}

/* ── CHIPS ─────────────────────────────── */
.chips{display:flex;gap:.4rem;flex-wrap:wrap;margin-bottom:1.25rem}
.chip{
  display:inline-flex;align-items:center;gap:.3rem;
  font-size:.74rem;font-weight:600;
  padding:.3rem .75rem;border-radius:99px;
  border:1px solid var(--c-bdr);background:var(--c-s1);
  color:var(--c-txt2);text-decoration:none;transition:all .15s;cursor:pointer;
}
.chip:hover,.chip.on{border-color:var(--c-acc);color:var(--c-acc);background:var(--c-acc-l)}

/* ── PHOTO GRID ───────────────────────── */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:.85rem}

.pcard{
  background:var(--c-s1);border:1px solid var(--c-bdr);
  border-radius:var(--r);overflow:hidden;
  box-shadow:var(--sh);
  transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s,border-color .22s;
}
.pcard:hover{transform:translateY(-6px);box-shadow:var(--sh2);border-color:var(--c-bdr2)}
.pthumb{position:relative;aspect-ratio:4/3;overflow:hidden;background:var(--c-s2)}
.pthumb img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease}
.pcard:hover .pthumb img{transform:scale(1.06)}

/* Overlay */
.pov{
  position:absolute;inset:0;
  background:linear-gradient(to top,rgba(0,0,0,.7) 0%,transparent 50%);
  opacity:0;transition:opacity .2s;
  display:flex;align-items:flex-end;padding:.7rem;gap:.3rem;
}
.pcard:hover .pov{opacity:1}
.pov a,.pov button{
  flex:1;text-align:center;
  font-size:.7rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;
  padding:.38rem;border-radius:6px;
  background:rgba(255,255,255,.14);backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.18);color:#fff;
  text-decoration:none;cursor:pointer;transition:background .15s;
  font-family:var(--ff);
}
.pov a:hover{background:rgba(255,255,255,.28)}
.pov button.del:hover{background:rgba(239,68,68,.5)}

/* Top-left badge */
.pvis{position:absolute;top:.55rem;left:.55rem;z-index:1}

/* Like pill */
.lpill{
  position:absolute;top:.55rem;right:.55rem;z-index:1;
  background:rgba(15,15,17,.78);backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.12);
  border-radius:99px;padding:.25rem .6rem;
  display:flex;align-items:center;gap:.28rem;
  font-size:.74rem;font-weight:700;color:rgba(255,255,255,.7);
  cursor:pointer;transition:all .18s;
  font-family:var(--ff);
  text-decoration:none;
}
.lpill:hover{transform:scale(1.08);border-color:rgba(255,255,255,.25)}
.lpill.liked{color:#F87171}
.lpill .h{display:inline-block;transition:transform .25s cubic-bezier(.34,1.56,.64,1)}
.lpill.liked .h{transform:scale(1.35)}

.pbody{padding:.8rem .9rem}
.ptitle{font-weight:600;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--c-txt);margin-bottom:.25rem}
.pmeta{font-size:.73rem;color:var(--c-txt3);display:flex;align-items:center;gap:.4rem;flex-wrap:wrap}

/* ── PHOTO SHOW PAGE ─────────────────── */
.show-wrap{display:grid;grid-template-columns:1fr 310px;gap:1.5rem;align-items:start}
.show-img{width:100%;border-radius:var(--r);border:1px solid var(--c-bdr);box-shadow:var(--sh2);display:block}
.sb{background:var(--c-s1);border:1px solid var(--c-bdr);border-radius:var(--r);overflow:hidden;position:sticky;top:70px}
.sb-top{padding:1.1rem 1.3rem;border-bottom:1px solid var(--c-bdr)}
.sb-top h2{font-family:var(--ff2);font-size:1.2rem;font-style:italic;margin-bottom:.4rem}
.sb-body{padding:1.1rem 1.3rem}
.mrow{display:flex;justify-content:space-between;align-items:center;padding:.48rem 0;border-bottom:1px solid var(--c-bdr);font-size:.8rem}
.mrow:last-child{border:none}
.mk{color:var(--c-txt3)}
.mv{font-weight:600;color:var(--c-txt);text-align:right}
.sb-acts{padding:1rem 1.3rem;border-top:1px solid var(--c-bdr);display:flex;flex-direction:column;gap:.5rem}

/* Big like */
.lbig{
  display:flex;align-items:center;justify-content:center;gap:.55rem;
  padding:.65rem 1rem;border-radius:var(--r2);
  border:1px solid var(--c-bdr2);background:var(--c-s1);
  font-family:var(--ff);font-size:.86rem;font-weight:600;
  color:var(--c-txt2);cursor:pointer;width:100%;transition:all .18s;
}
.lbig:hover{border-color:var(--c-acc);color:var(--c-acc);background:var(--c-acc-l)}
.lbig.liked{background:var(--c-acc-l);border-color:var(--c-acc);color:#A5B4FC}
.lbig .h{font-size:1rem;display:inline-block;transition:transform .25s cubic-bezier(.34,1.56,.64,1)}
.lbig.liked .h{transform:scale(1.3)}

/* Vis card */
.vc{border:1px solid var(--c-bdr);border-radius:var(--r2);padding:.8rem 1rem;background:var(--c-s2)}
.vc.pub{border-color:rgba(34,197,94,.2);background:var(--c-grn-l)}
.vc-hd{display:flex;align-items:center;gap:.4rem;font-weight:600;font-size:.84rem;margin-bottom:.3rem}
.vc p{font-size:.78rem;color:var(--c-txt2);line-height:1.5;margin-bottom:.7rem}

/* ── ALBUM GRID ──────────────────────── */
.agrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.85rem}
.acard{
  background:var(--c-s1);border:1px solid var(--c-bdr);border-radius:var(--r);
  overflow:hidden;box-shadow:var(--sh);
  transition:transform .22s cubic-bezier(.34,1.56,.64,1),box-shadow .22s;
  text-decoration:none;color:inherit;display:block;
}
.acard:hover{transform:translateY(-5px);box-shadow:var(--sh2)}
.acov{aspect-ratio:16/9;background:var(--c-s2);overflow:hidden;position:relative}
.acov img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s}
.acard:hover .acov img{transform:scale(1.06)}
.aempty{display:flex;align-items:center;justify-content:center;height:100%;color:var(--c-bdr2)}
.acnt{position:absolute;bottom:.5rem;right:.5rem;background:rgba(0,0,0,.65);color:rgba(255,255,255,.85);font-size:.69rem;font-weight:700;padding:.17rem .5rem;border-radius:99px;backdrop-filter:blur(4px)}
.abody{padding:.85rem .9rem}
.aname{font-weight:700;font-size:.88rem;color:var(--c-txt);margin-bottom:.18rem}
.adesc{font-size:.74rem;color:var(--c-txt3);overflow:hidden;white-space:nowrap;text-overflow:ellipsis}

/* ── UPLOAD ZONE ─────────────────────── */
.uz{
  border:2px dashed var(--c-bdr2);border-radius:var(--r);
  padding:1.75rem;text-align:center;cursor:pointer;
  transition:all .2s;position:relative;background:var(--c-s2);
}
.uz:hover,.uz.drag{border-color:var(--c-acc);background:var(--c-acc-l)}
.uz input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.uz-ico{font-size:2rem;margin-bottom:.6rem}
.uz p{font-size:.82rem;color:var(--c-txt2)}
.uz p strong{color:var(--c-txt)}
.prev-wrap{margin-top:.75rem;border-radius:var(--r2);overflow:hidden;border:1px solid var(--c-bdr);display:none}
.prev-wrap img{width:100%;max-height:180px;object-fit:cover;display:block}

/* ── EXPLORE HERO ──────────────────────── */
.hero{
  position:relative;overflow:hidden;
  background:linear-gradient(145deg,#13131A 0%,#1A1A2E 60%,#16213E 100%);
  border:1px solid var(--c-bdr);border-radius:var(--r);
  padding:3rem 2.5rem;margin-bottom:2rem;
}
.hero::before{
  content:'';position:absolute;inset:0;pointer-events:none;
  background:radial-gradient(ellipse at 75% 40%,rgba(99,102,241,.18) 0%,transparent 65%),
             radial-gradient(ellipse at 20% 80%,rgba(139,92,246,.1) 0%,transparent 50%);
}
.hero h1{font-family:var(--ff2);font-size:2.75rem;font-style:italic;color:var(--c-txt);line-height:1.1;margin-bottom:.5rem;position:relative;letter-spacing:-.02em}
.hero h1 span{color:#818CF8}
.hero p{color:var(--c-txt2);font-size:.9rem;position:relative;max-width:480px}

/* ── EMPTY STATE ─────────────────────── */
.empty{
  text-align:center;padding:3.5rem 2rem;
  background:var(--c-s1);border:1px dashed var(--c-bdr2);border-radius:var(--r);
}
.empty-i{font-size:2.75rem;margin-bottom:.85rem}
.empty h3{font-family:var(--ff2);font-size:1.35rem;font-style:italic;color:var(--c-txt);margin-bottom:.4rem}
.empty p{color:var(--c-txt2);font-size:.84rem;margin-bottom:1.4rem;line-height:1.6}

/* ── PAGINATION ──────────────────────── */
.pager{display:flex;gap:.35rem;justify-content:center;margin-top:2.5rem;flex-wrap:wrap}
.pager a,.pager span{
  display:inline-flex;align-items:center;justify-content:center;
  min-width:34px;height:34px;padding:0 .4rem;
  font-size:.79rem;font-weight:600;border-radius:var(--r2);
  border:1px solid var(--c-bdr);text-decoration:none;color:var(--c-txt2);
  transition:all .15s;
}
.pager a:hover{border-color:var(--c-acc);color:var(--c-acc);background:var(--c-acc-l)}
.pager .cur{background:var(--c-acc);border-color:var(--c-acc);color:#fff}
.pager .off{opacity:.25;pointer-events:none}

/* ── INFO BOX ────────────────────────── */
.info-box{background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);border-radius:var(--r2);padding:.75rem 1rem;font-size:.82rem;color:#A5B4FC;margin-bottom:1.1rem;line-height:1.5}
.info-box a{color:#818CF8;font-weight:600;text-decoration:none}

/* ── RESPONSIVE ──────────────────────── */
@media(max-width:860px){.show-wrap{grid-template-columns:1fr}.sb{position:static}}
@media(max-width:600px){
  .nav{padding:0 12px;gap:2px}
  .nav-name{display:none}
  .page,.page-md{padding:1.25rem 1rem 3rem}
  .page-sm{padding:2rem 1rem 3rem}
  .ph{flex-direction:column;align-items:flex-start}
  .frow{grid-template-columns:1fr}
  .hero{padding:2rem 1.25rem}
  .hero h1{font-size:2rem}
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
    <div class="flash flash-ok">&#10003; {{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="flash flash-err">&#10007; {{ session('error') }}</div>
  @endif

  @yield('content')
</div>

@stack('scripts')
</body>
</html>
