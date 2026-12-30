<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ __('Công ty TNHH Thương mại PRNEST') }}</title>
<meta property="og:title" content="{{ __('Công ty TNHH Thương mại PRNEST') }}">
<meta name="claude:search" content="{{ __('Trang hồ sơ năng lực của Công ty TNHH Thương mại PRNEST, cầu nối thương mại giữa Việt Nam và Bắc Âu (Thụy Điển). Có thông tin pháp lý, năng lực xuất nhập khẩu, phân phối, đội ngũ đại diện và cách liên hệ. Giao diện xanh navy với hiệu ứng tuyến đường động. Tương tự company profile hoặc landing page doanh nghiệp.') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Newsreader:opsz,wght@6..72,500;6..72,600&display=swap" rel="stylesheet">
<script>document.documentElement.classList.add('js');window.addEventListener('error',function(){document.documentElement.classList.add('motion-failed')},{once:true})</script>
<style>
:root{
  box-sizing:border-box;
  padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px);
  --navy:#29475e;--navy2:#193247;--blue:#3c7895;--amber:#d0ae61;--sky:#8eb9cb;
  --bg:#f5f8f8;--surface:#fff;--ink:#203448;--muted:#637786;--line:#dbe5e7;--soft:#eaf1f3;
  --serif:'Newsreader',Georgia,serif;--sans:'Be Vietnam Pro',system-ui,-apple-system,'Segoe UI',sans-serif;
  color-scheme:light;
}
@media (prefers-color-scheme:dark){
  :root:not([data-theme="light"]){--bg:#0b2034;--surface:#122d45;--ink:#eaf6ff;--muted:#aac2d3;--line:#28455d;--soft:#19364d;--blue:#69c4eb;--amber:#f0c84b;color-scheme:dark}
}
:root[data-theme="dark"]{--bg:#0b2034;--surface:#122d45;--ink:#eaf6ff;--muted:#aac2d3;--line:#28455d;--soft:#19364d;--blue:#69c4eb;--amber:#f0c84b;color-scheme:dark}
html{scroll-behavior:smooth;scroll-padding-top:16px;-webkit-text-size-adjust:100%;overflow-x:clip}
*,*::before,*::after{box-sizing:inherit}
body{margin:0;background:var(--bg);color:var(--ink);font:400 16px/1.65 var(--sans);-webkit-font-smoothing:antialiased;overflow-x:clip}
::selection{background:rgba(68,174,220,.2);color:var(--navy2)}
a,button{-webkit-tap-highlight-color:rgba(68,174,220,.14)}
a{color:inherit}
h1,h2,h3{font-family:var(--serif);font-weight:600;line-height:1.15;margin:0;text-wrap:balance}
p{margin:0;text-wrap:pretty}
.wrap{width:min(1120px,calc(100% - 40px - env(safe-area-inset-left,0px) - env(safe-area-inset-right,0px)));margin-inline:auto}
.ic{width:1.15em;height:1.15em;flex:none;fill:none;stroke:currentColor;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
.ico .ic{width:1.3em;height:1.3em}
:focus-visible{outline:3px solid var(--amber);outline-offset:3px;border-radius:6px}

/* hero */
.hero{background-color:#d8e8f8;color:var(--navy2);position:relative;overflow:hidden}
.hero-photo{position:absolute;inset:0;z-index:0;pointer-events:none;background-color:#d8e8f8;background-image:radial-gradient(720px 460px at 84% 32%,rgba(125,180,240,.12) 0%,transparent 72%),linear-gradient(90deg,rgba(246,249,255,.88) 0%,rgba(240,246,255,.7) 36%,rgba(225,238,253,.38) 70%,rgba(214,232,251,.2) 100%),linear-gradient(180deg,rgba(244,248,255,.04) 0%,rgba(224,238,253,.08) 58%,rgba(216,232,250,.32) 100%),url("{{ asset('images/stockholm-waterfront.jpg') }}");background-position:center,center,center,center 46%;background-size:cover,cover,cover,cover;background-repeat:no-repeat}
.world-dots{position:absolute;inset:0;width:100%;height:100%;opacity:.15;transform:translate(12%,5%) scale(.9);transform-origin:center;pointer-events:none;z-index:0;mask-image:linear-gradient(90deg,transparent 0%,rgba(0,0,0,.25) 35%,#000 58%);animation:world-map-drift 48s ease-in-out infinite alternate}
.hero>.wrap{position:relative;z-index:1}
.hero::before{content:"";position:absolute;right:10%;top:50%;width:min(48vw,720px);aspect-ratio:1;border-radius:50%;transform:translateY(-50%);background:radial-gradient(circle,rgba(255,255,255,.08) 0%,rgba(105,196,235,.06) 42%,rgba(246,204,83,.045) 58%,transparent 74%);pointer-events:none;animation:hero-halo-breathe 18s ease-in-out infinite}
.hero-orbits{position:absolute;right:10%;top:50%;width:min(48vw,720px);aspect-ratio:1;transform:translateY(-50%);pointer-events:none;z-index:0}
.hero-orbits span{position:absolute;inset:5%;border:1px solid rgba(78,126,180,.2);border-radius:50%;animation:orbit-ripple 10s ease-out infinite}
.hero-orbits span:nth-child(2){animation-delay:-3.3s}
.hero-orbits span:nth-child(3){animation-delay:-6.6s}
.nav{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:22px 0}
.hero::after{content:"";position:absolute;left:0;right:0;bottom:0;height:220px;pointer-events:none;background:linear-gradient(to bottom,transparent 0%,color-mix(in srgb,var(--bg) 8%,transparent) 35%,color-mix(in srgb,var(--bg) 24%,transparent) 68%,color-mix(in srgb,var(--bg) 58%,transparent) 88%,var(--bg) 100%)}
.brand{display:flex;align-items:center;gap:12px;font-weight:600;text-decoration:none;min-width:0}
.bname{text-transform:uppercase;letter-spacing:.06em;font-size:14px;line-height:1.3}
.brand img.logo{height:34px;width:auto;display:block;flex:none;object-fit:contain}
.nav ul{display:flex;gap:6px;list-style:none;margin:0;padding:0}
.nav ul a{display:block;padding:8px 14px;border-radius:99px;text-decoration:none;font-size:15.5px;color:var(--navy);transition:background .2s,color .2s}
.nav ul a:hover{background:rgba(48,145,190,.1);color:var(--navy2)}
.lang-switch{display:flex;align-items:center;gap:2px;padding:3px;border:1px solid rgba(48,117,158,.22);border-radius:999px;background:rgba(255,255,255,.55);backdrop-filter:blur(8px);flex:none}
.lang-switch a{padding:5px 9px;border-radius:999px;color:#355c78;text-decoration:none;font-size:.72rem;font-weight:600;letter-spacing:.04em;line-height:1.2;transition:background .2s,color .2s}
.lang-switch a:hover:not([aria-current="page"]){background:rgba(48,145,190,.1);color:var(--navy2)}
.lang-switch a[aria-current="page"]{background:var(--navy);color:#fff}
.hero-grid{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:32px;align-items:center;padding:36px 0 120px}
.hero h1{font-size:clamp(2.1rem,4.4vw,3.7rem);letter-spacing:-.01em}
.hero h1 span{display:block;white-space:normal;text-wrap:balance}
.hero h1 span:nth-child(2){display:table;padding-bottom:.08em;border-bottom:2px solid var(--amber);color:var(--blue)}
.hero .lead{margin-top:22px;color:#355c78;font-size:1.1rem;max-width:46ch}
.hero .tag{display:inline-flex;align-items:center;gap:8px;margin-bottom:18px;padding:6px 14px;border:1px solid rgba(48,117,158,.24);border-radius:99px;background:rgba(255,255,255,.32);font-size:13.5px;color:#355c78}
.cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
.btn{display:inline-flex;align-items:center;gap:8px;padding:13px 22px;border-radius:12px;font-weight:500;text-decoration:none;transition:transform .2s,background .2s,box-shadow .2s}
.btn.primary{background:var(--blue);color:#fff;border:1px solid rgba(18,41,79,.12);box-shadow:0 10px 24px -14px rgba(18,41,79,.4)}
.btn.primary:hover{background:var(--navy);border-color:var(--navy);transform:translateY(-2px);box-shadow:0 12px 26px -12px rgba(18,41,79,.38)}
.btn.ghost{border:1px solid rgba(71,85,105,.34);background:rgba(100,116,139,.12);color:#18263d;box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 8px 22px rgba(30,41,59,.1);backdrop-filter:blur(9px) saturate(125%);-webkit-backdrop-filter:blur(9px) saturate(125%)}
.btn.ghost:hover{background:rgba(100,116,139,.2);border-color:rgba(51,65,85,.46)}
.globe{position:relative;width:min(100%,540px);aspect-ratio:1;margin-inline:auto;cursor:grab;touch-action:pan-y}
.globe:active{cursor:grabbing}
.globe canvas{display:block;width:100%;height:100%}
.facts{background:rgba(255,255,255,.38);border-top:1px solid rgba(18,41,79,.12)}
.facts ul{list-style:none;margin:0;padding:18px 0;display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px 24px;font-size:14.5px;color:#344b70}
.facts li{display:flex;gap:10px;align-items:flex-start}
.facts i,.facts svg{color:var(--amber);margin-top:3px}

/* sections */
main{position:relative;overflow:hidden;background-color:var(--bg);background-image:radial-gradient(rgba(71,121,145,.07) 1px,transparent 1px),radial-gradient(900px 520px at 90% 12%,rgba(195,219,228,.4) 0%,transparent 74%),radial-gradient(760px 520px at 8% 46%,rgba(255,255,255,.82) 0%,transparent 76%),radial-gradient(1000px 480px at 80% 78%,rgba(205,221,225,.34) 0%,transparent 74%);background-size:32px 32px,100% 100%,100% 100%,100% 100%}
main::before{content:"";position:absolute;inset:0 0 auto;height:220px;z-index:0;pointer-events:none;background:linear-gradient(to bottom,var(--bg) 0%,transparent 100%)}
main>section{position:relative;z-index:1}
.main-bg{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0}
section{padding:84px 0}
#phap-nhan{position:relative;isolation:isolate;overflow:hidden;background:transparent}
#phap-nhan .wrap{position:relative;z-index:1}
.head{max-width:660px;margin-bottom:44px}
.alt .head{max-width:880px}
.eyebrow{display:inline-flex;align-items:center;gap:9px;margin-bottom:14px;color:#247ca8;font-size:.76rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase}
.eyebrow::before{content:"";width:24px;height:2px;border-radius:99px;background:var(--amber)}
.head h2{font-size:clamp(1.8rem,3.6vw,2.7rem)}
.alt .head h2{font-size:clamp(1.9rem,3.2vw,2.45rem)}
.head p{margin-top:12px;color:var(--muted);font-size:1.05rem}
.split{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.15fr);gap:28px}
.panel{position:relative;overflow:hidden;background:linear-gradient(150deg,rgba(255,255,255,.94),rgba(244,248,255,.9));backdrop-filter:blur(8px);border:1px solid rgba(126,158,204,.28);border-radius:22px;padding:32px;box-shadow:0 22px 55px -42px rgba(18,41,79,.42);transition:transform .3s,box-shadow .3s}
.panel::before{content:"";position:absolute;top:0;left:32px;width:62px;height:4px;border-radius:0 0 99px 99px;background:linear-gradient(90deg,var(--blue),#89b5f1)}
.panel:hover{transform:translateY(-3px);box-shadow:0 26px 58px -38px rgba(18,41,79,.38)}
.panel h3{font-size:1.4rem;margin-bottom:20px}
.legal{display:grid;gap:0}
.legal div{display:flex;gap:14px;align-items:flex-start;padding:13px 10px;border-bottom:1px solid rgba(126,158,204,.18);border-radius:12px;transition:background .2s}
.legal div:last-child{border-bottom-color:transparent}
.legal div:hover{background:rgba(232,240,252,.72)}
.ico{display:grid;place-items:center;width:42px;height:42px;border-radius:12px;background:var(--soft);color:var(--blue);flex:none;transition:transform .3s,background .3s,color .3s}
.legal div>span:last-child{min-width:0}
.legal dt{font-size:13px;color:var(--muted)}
.legal dd{margin:0;font-weight:500;overflow-wrap:anywhere}
.adv{display:grid;gap:6px}
.adv article{display:flex;gap:16px;padding:16px 12px;border:1px solid transparent;border-radius:15px;background:rgba(236,243,253,.52);transition:background .25s,border-color .25s,transform .25s}
.adv article>div{min-width:0}
.adv article:hover{background:#edf4ff;border-color:rgba(91,139,202,.2);transform:translateX(3px)}
.adv article:hover .ico{background:var(--blue);color:#fff;transform:rotate(-6deg) scale(1.06)}
.adv h4{margin:0 0 2px;font-size:1.02rem}
.adv p{color:var(--muted);font-size:.95rem}
.alt{background:transparent}
.alt .panel{background:var(--surface)}
#doi-ngu .head{max-width:none}
#doi-ngu .head h2{font-size:clamp(1.8rem,3.1vw,2.45rem);white-space:nowrap}
.cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.card{position:relative;background:linear-gradient(150deg,rgba(255,255,255,.96) 0%,rgba(247,250,255,.92) 100%);backdrop-filter:blur(8px);border:1px solid rgba(126,158,204,.34);border-top:4px solid var(--blue);border-radius:18px;padding:30px;display:flex;flex-direction:column;gap:14px;box-shadow:0 16px 36px -30px rgba(18,41,79,.55);transition:transform .3s,box-shadow .3s,border-color .3s}
.card:nth-child(1){--card-color:var(--blue)}
.card:nth-child(2){border-top-color:var(--amber);--card-color:#99700b}
.card:nth-child(3){border-top-color:var(--sky);--card-color:#147eae}
.card-index{position:absolute;top:24px;right:28px;color:var(--card-color);font-size:.78rem;font-weight:600;letter-spacing:.12em}
.card:hover{transform:translateY(-6px);border-color:rgba(91,139,202,.38);box-shadow:0 22px 42px -22px rgba(18,41,79,.38)}
.card:hover .ico{transform:scale(1.1) rotate(-6deg)}
.card h3{font-size:1.35rem}
.card>p{color:var(--muted)}
.checks{list-style:none;margin:auto 0 0;padding:16px 0 0;border-top:1px solid var(--line);display:grid;gap:10px;font-size:.95rem}
.checks li{display:flex;gap:10px;align-items:flex-start}
.checks i,.checks svg{color:var(--blue);margin-top:4px}
.team{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
.person{position:relative;min-height:380px;isolation:isolate;overflow:hidden;border:0;border-radius:0;background:#dce6f3;box-shadow:none}
.person-photo{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 38%;z-index:-2;transition:transform .75s cubic-bezier(.2,.7,.2,1)}
.person:after{content:"";position:absolute;inset:35% 0 0;z-index:-1;background:linear-gradient(180deg,transparent 0%,rgba(8,24,50,.18) 30%,rgba(8,24,50,.76) 100%)}
.person:hover .person-photo,.person:focus-within .person-photo{transform:scale(1.035)}
.person .top{position:absolute;left:20px;right:auto;top:18px;bottom:auto;max-width:calc(100% - 40px);padding:10px 15px;border:1px solid rgba(255,255,255,.35);border-radius:999px;background:rgba(12,31,62,.78);backdrop-filter:blur(14px);color:#fff;transition:opacity .3s;z-index:2}
.person.two .top{background:rgba(105,60,9,.84)}
.person .top h3{font:600 .86rem 'Be Vietnam Pro',sans-serif;letter-spacing:.01em}
.person .top p{display:none}
.person-reveal{position:absolute;inset:auto 0 0;z-index:3;padding:18px 22px 22px;color:var(--ink);background:rgba(248,251,255,.72);border:0;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-radius:0;box-shadow:0 -12px 35px rgba(8,24,50,.12);transform:translateY(calc(100% - 124px));transition:transform .45s cubic-bezier(.2,.75,.25,1)}
.person:hover .person-reveal,.person:focus-within .person-reveal,.person-reveal.is-open{transform:translateY(0)}
.person-trigger{width:100%;display:flex;align-items:center;gap:12px;min-height:38px;padding:0;border:0;background:transparent;color:var(--ink);text-align:left;cursor:pointer;font:600 1rem 'Be Vietnam Pro',sans-serif}
.person-trigger:after{content:none}
.person-reveal>p{margin:8px 0 0;font-size:.9rem;line-height:1.5;color:#394b67}
.person-reveal>.checks{opacity:0;visibility:hidden;transition:opacity .22s ease,visibility .22s ease}
.person:hover .person-reveal>.checks,.person:focus-within .person-reveal>.checks,.person-reveal.is-open>.checks{opacity:1;visibility:visible}
.person-reveal .checks{margin-top:14px;padding-top:14px}
.person-reveal .checks i,.person-reveal .checks svg{color:var(--blue)}
.team-gallery{margin-top:24px;padding:18px 20px 20px;border:1px solid rgba(126,158,204,.24);border-radius:18px;background:linear-gradient(135deg,rgba(255,255,255,.68),rgba(239,246,255,.56))}
.team-gallery-heading{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:14px}
.team-gallery-heading h3{margin:0;color:var(--ink);font:600 1.2rem Newsreader,serif}
.team-gallery-heading p{margin:4px 0 0;color:var(--muted);font-size:.84rem}
.team-gallery-controls{display:flex;gap:8px;flex:none}
.team-gallery-controls button{display:grid;place-items:center;width:38px;height:38px;border:1px solid rgba(126,158,204,.36);border-radius:50%;background:#fff;color:#18345e;cursor:pointer;transition:background .2s,transform .2s}
.team-gallery-controls button:hover{background:#eaf1ff;transform:translateY(-1px)}
.team-gallery-controls button span{font-size:1.2rem;line-height:1}
.team-gallery-viewport{display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;overscroll-behavior-inline:contain}
.team-gallery-viewport::-webkit-scrollbar{display:none}
.team-gallery-viewport figure{position:relative;flex:0 0 calc((100% - 28px)/3);min-width:0;aspect-ratio:16/9;margin:0;overflow:hidden;border-radius:13px;background:#dce5ef;scroll-snap-align:start}
.team-gallery img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .45s ease}
.team-gallery figure:hover img{transform:scale(1.035)}
.team-gallery figcaption{position:absolute;inset:auto 0 0;padding:30px 13px 11px;background:linear-gradient(transparent,rgba(9,24,47,.78));color:#fff;font-size:.82rem;font-weight:600}
.partners{padding-top:38px}
.partners-head{display:flex;align-items:center;justify-content:center;gap:18px;margin-bottom:8px;color:var(--ink)}
.partners-head:before,.partners-head:after{content:"";height:1px;flex:1;max-width:220px;background:linear-gradient(90deg,transparent,var(--line),transparent)}
.partners-title{font:500 1.4rem Newsreader,serif;white-space:nowrap}
.partners-subtitle{margin:0 0 18px;text-align:center;color:#596b88;font-size:.9rem}
.partner-marquee{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 2%,#000 98%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 2%,#000 98%,transparent)}
.partner-marquee+.partner-marquee{margin-top:14px}
.partner-track{display:flex;width:max-content;gap:14px;animation:partner-left 42s linear infinite}
.partner-marquee.reverse .partner-track{animation-name:partner-right;animation-duration:38s}
.partner-marquee:hover .partner-track{animation-play-state:paused}
.partner-card{position:relative;width:270px;min-height:100px;display:flex;align-items:center;gap:15px;padding:17px 18px;overflow:hidden;border:1px solid rgba(126,158,204,.34);border-radius:16px;background:linear-gradient(145deg,#fff 0%,#f7faff 100%);box-shadow:0 14px 30px -24px rgba(18,41,79,.65);transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease}
.partner-card:before{content:"";position:absolute;inset:0 0 auto;height:4px;background:linear-gradient(90deg,var(--blue),var(--sky) 58%,var(--amber))}
.partner-marquee:hover .partner-card{border-color:rgba(20,126,174,.42);box-shadow:0 18px 34px -24px rgba(18,41,79,.75)}
.partner-mark{display:grid;place-items:center;flex:0 0 54px;height:54px;overflow:hidden;border-radius:15px;background:#fff;color:#174fc4;font-size:.98rem;font-weight:700;letter-spacing:.025em;box-shadow:inset 0 0 0 1px rgba(48,95,186,.12)}
.partner-mark img{display:block;width:100%;height:100%;padding:5px;object-fit:contain}
.partner-mark.logo-apoteket img{padding:0;object-fit:cover;object-position:left center;transform:scale(1.28);transform-origin:left center}
.partner-mark.logo-willys img{padding:8px}
.partner-mark.logo-hm img{padding:6px}
.partner-card:nth-child(4n+2) .partner-mark:not(:has(img)){background:linear-gradient(145deg,#fff7dc,#ffe8a5);color:#956b09}
.partner-card strong{display:block;color:#142544;font-size:.92rem;line-height:1.35}
.partner-card small{display:block;margin-top:5px;color:#5d6f8d;font-size:.78rem;line-height:1.4}
#doi-ngu .person .top{background:rgba(72,125,150,.94);border-color:rgba(255,255,255,.68);box-shadow:0 8px 24px rgba(35,70,88,.16)}
#doi-ngu .person.two .top{background:rgba(224,198,128,.96);color:#3d3a30;border-color:rgba(255,255,255,.78);box-shadow:0 8px 24px rgba(108,89,43,.14)}
#doi-ngu .person-reveal{background:rgba(230,240,242,.84);box-shadow:0 -12px 35px rgba(35,70,88,.11)}
#doi-ngu .person.two .person-reveal{background:rgba(247,242,226,.86);box-shadow:0 -12px 35px rgba(108,89,43,.1)}
#doi-ngu .person-reveal .checks{border-top-color:rgba(63,151,202,.24)}
#doi-ngu .person-reveal .checks i,#doi-ngu .person-reveal .checks svg{color:#258fc7}
#doi-ngu .person.two .person-reveal .checks{border-top-color:rgba(202,151,44,.28)}
#doi-ngu .person.two .person-reveal .checks i,#doi-ngu .person.two .person-reveal .checks svg{color:#c78b17}
#doi-ngu .team-gallery{border-color:rgba(113,155,174,.28);background:linear-gradient(135deg,rgba(234,243,245,.82),rgba(249,245,233,.72))}
#doi-ngu .team-gallery-controls button{border-color:rgba(113,155,174,.32);color:#416f86}
#doi-ngu .team-gallery-controls button:hover{background:#edf4f4}
#doi-ngu .partners-head:before,#doi-ngu .partners-head:after{background:linear-gradient(90deg,transparent,rgba(73,169,218,.52),rgba(242,187,63,.62),transparent)}
#doi-ngu .partner-card{border-color:rgba(85,158,205,.38)}
#doi-ngu .partner-card:before{background:linear-gradient(90deg,var(--blue) 0%,var(--sky) 56%,var(--amber) 100%)}
@keyframes partner-left{to{transform:translateX(-50%)}}
@keyframes partner-right{from{transform:translateX(-50%)}to{transform:translateX(0)}}
.contact{display:flex;flex-wrap:wrap;gap:10px}
.chip{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border:1px solid var(--line);border-radius:10px;text-decoration:none;font-size:.92rem;transition:background .2s,border-color .2s}
.chip:hover{background:var(--soft);border-color:var(--blue)}
.chip i,.chip svg{color:var(--blue)}

/* closing */
.closing{background:transparent;color:var(--ink);text-align:center}
#lien-he.closing{position:relative;isolation:isolate;overflow:hidden;background:transparent}
.closing-bg{position:absolute;inset:0;z-index:0;pointer-events:none;background-image:linear-gradient(180deg,rgba(246,249,255,.48),rgba(241,246,253,.42) 52%,rgba(246,249,255,.58)),url("{{ asset('images/ben-nha-rong-user.png') }}");background-position:center,center 52%;background-size:cover,cover;background-repeat:no-repeat;mask-image:linear-gradient(to bottom,transparent 0,#000 135px);-webkit-mask-image:linear-gradient(to bottom,transparent 0,#000 135px)}
#lien-he .wrap{position:relative;z-index:1}
#doi-ngu{padding-bottom:32px}
.closing{padding-top:52px}
.closing h2{font-size:clamp(1.8rem,3.8vw,2.8rem);max-width:22ch;margin-inline:auto}
.closing .lead{margin:16px auto 0;max-width:56ch;color:var(--muted)}
.cgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:20px;margin:42px auto 0;max-width:960px;text-align:left}
.cbox{position:relative;overflow:hidden;border:1px solid var(--line);border-radius:18px;padding:26px;background:linear-gradient(145deg,var(--surface),rgba(255,255,255,.82));display:grid;align-content:start;gap:12px;font-size:.95rem;color:var(--muted);box-shadow:0 16px 36px -28px rgba(18,41,79,.32);transition:background .25s,border-color .25s,transform .25s,box-shadow .25s}
.cbox::before{content:"";position:absolute;top:0;left:26px;width:56px;height:3px;border-radius:0 0 8px 8px;background:var(--amber)}
.cbox:hover{border-color:rgba(208,174,97,.56);background:var(--surface);transform:translateY(-3px);box-shadow:0 20px 38px -26px rgba(18,41,79,.4)}
.cbox strong{display:flex;gap:11px;align-items:center;color:var(--ink);font-size:1.05rem;font-weight:600;margin-bottom:2px}
.cbox strong i,.cbox strong svg{box-sizing:content-box;width:18px;height:18px;padding:9px;border-radius:11px;color:#8b7134;background:rgba(208,174,97,.18);flex:none}
.cbox>span{color:var(--muted);line-height:1.5}
.cbox a{text-decoration:none;display:flex;gap:9px;align-items:center;width:fit-content;max-width:100%;padding:8px 10px;border-radius:9px;color:var(--ink);transition:background .2s,color .2s}
.cbox a i,.cbox a svg{width:17px;height:17px;color:var(--blue);flex:none}
.cbox a:hover{background:var(--soft);color:var(--blue)}
/* footer */
.pf{background:linear-gradient(180deg,transparent 0%,color-mix(in srgb,var(--soft) 55%,transparent) 40%,color-mix(in srgb,var(--soft) 85%,transparent) 100%);border-top:1px solid var(--line);color:var(--ink);font-size:.95rem;line-height:1.6}
.pf-main{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(150px,.55fr) minmax(0,1.4fr);gap:36px;padding:56px 0 42px;align-items:start}
.pf-brand .brand{color:var(--ink);margin-bottom:14px}
.pf-desc{margin:0 0 22px;max-width:38ch;color:var(--muted);font-size:.94rem}
.pf-cta{padding:11px 20px;font-size:.94rem}
.pf-col-title{font-family:var(--sans);font-size:.76rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);margin:6px 0 16px}
.pf-nav{list-style:none;margin:0;padding:0;display:grid;gap:8px}
.pf-nav a{display:inline-flex;align-items:center;gap:6px;padding:4px 0;color:var(--muted);text-decoration:none;font-size:.94rem;transition:color .2s,transform .2s}
.pf-nav a:hover{color:var(--blue);transform:translateX(3px)}
.pf-list{margin:0;font-style:normal;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.pf-row{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:14px;background:color-mix(in srgb,var(--surface) 78%,transparent);border:1px solid var(--line);color:var(--ink);text-decoration:none;transition:background .2s,border-color .2s,transform .2s,box-shadow .2s}
.pf-row:hover{background:var(--surface);border-color:color-mix(in srgb,var(--blue) 45%,var(--line));transform:translateY(-1px);box-shadow:0 10px 24px -18px rgba(18,41,79,.45)}
.pf-row .ico{width:34px;height:34px;border-radius:10px;background:var(--soft);color:var(--blue)}
.pf-row:hover .ico{background:var(--blue);color:#fff}
.pf-row-text{display:grid;gap:1px;min-width:0}
.pf-label{font-size:12px;color:var(--muted);line-height:1.3}
.pf-val{font-weight:500;font-size:.88rem;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pf-map{grid-column:1/-1;border-radius:14px;overflow:hidden;border:1px solid var(--line);background:color-mix(in srgb,var(--surface) 88%,transparent);box-shadow:0 14px 30px -24px rgba(18,41,79,.45)}
.pf-map iframe{display:block;width:100%;height:175px;min-width:0;border:0}
.pf-map-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 12px;border-top:1px solid var(--line);font-size:.84rem;color:var(--muted)}
.pf-map-addr{display:flex;align-items:center;gap:7px;min-width:0;flex:1 1 180px}
.pf-map-addr svg{color:var(--blue);flex:none}
.pf-map-addr span{white-space:normal;overflow:visible;text-overflow:clip;overflow-wrap:anywhere}
.pf-map-link{flex:none;color:var(--blue);font-weight:500;text-decoration:none;white-space:nowrap}
.pf-map-link:hover{text-decoration:underline}
.pf-bottom{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;padding:20px 0 26px;border-top:1px solid var(--line);font-size:.875rem;color:var(--muted)}
@media(max-width:900px){.pf-main{grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:28px;padding:44px 0 34px}.pf-main>div:last-child{grid-column:1/-1}}
@media(max-width:560px){.pf-list{grid-template-columns:1fr}}
@media(max-width:600px){.pf-nav{grid-template-columns:repeat(2,minmax(0,1fr));column-gap:14px;row-gap:4px}.pf-nav a{padding:6px 0}}

/* motion */
@keyframes loader-logo-in{from{opacity:0;transform:scale(.9)}to{opacity:1;transform:scale(1)}}
@keyframes loader-overlay-out{to{opacity:0;visibility:hidden}}
@keyframes world-map-drift{from{transform:translate(10%,3%) scale(.9)}to{transform:translate(14%,7%) scale(.94)}}
@keyframes hero-halo-breathe{0%,100%{opacity:.68;transform:translateY(-50%) scale(.985)}50%{opacity:1;transform:translateY(-50%) scale(1.035)}}
@keyframes orbit-ripple{0%{transform:scale(.76);opacity:0}16%{opacity:.42}72%{opacity:.2}100%{transform:scale(1.32);opacity:0}}
.js .rv{opacity:0;transform:translateY(22px);transition:opacity .7s ease,transform .7s ease,clip-path .8s cubic-bezier(.2,.7,.2,1);transition-delay:var(--d,0s)}
.js .rv.in{opacity:1;transform:none}
.js .hero .rv{transform:translateY(28px) scale(.975);transition-duration:.9s}
.js #phap-nhan .rv{transform:translateX(-30px)}
.js #phap-nhan .split>.panel:nth-child(2){transform:translateX(30px)}
.js #phap-nhan .split>.panel:nth-child(2).rv.in{transform:none}
.js #nang-luc .rv{transform:perspective(900px) rotateX(8deg) translateY(28px);transform-origin:center bottom}
.js #nang-luc .card:nth-of-type(2){transform:perspective(900px) rotateX(8deg) translateY(36px) scale(.97)}
.js #nang-luc .card:nth-of-type(3){transform:perspective(900px) rotateX(8deg) translateY(44px) scale(.95)}
.js #doi-ngu .rv{clip-path:inset(8% 0 12% 0 round 20px);transform:scale(.965) translateY(16px);transition-timing-function:cubic-bezier(.2,.75,.25,1)}
.js #lien-he .rv{transform:translateX(34px) scale(.98);transition-duration:.8s}
.js .pf .rv{transform:translateY(24px) rotateX(4deg);transform-origin:center top}
.js #doi-ngu .rv.in{clip-path:inset(0 round 20px)}
.js #phap-nhan .rv.in,.js #nang-luc .rv.in,.js #doi-ngu .rv.in,.js #lien-he .rv.in,.js .pf .rv.in{transform:none}
.js .pf{opacity:0;transform:translateY(26px);clip-path:inset(8% 0 0);transition:opacity .8s ease,transform .8s cubic-bezier(.2,.7,.2,1),clip-path .8s ease}
.js .pf.in{opacity:1;transform:none;clip-path:inset(0)}
.page-loader{display:none}
.js .page-loader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;background:var(--bg);opacity:1;visibility:visible;transition:opacity .28s ease,visibility .28s ease}
.js .page-loader{animation:loader-overlay-out .24s ease .52s forwards}
.page-loader img{display:block;width:clamp(72px,9vw,104px);height:auto;filter:drop-shadow(0 10px 24px rgba(18,41,79,.16));animation:loader-logo-in .42s cubic-bezier(.2,.75,.25,1) both}
.js .page-loader.is-leaving{opacity:0;visibility:hidden}
.js .hero-photo{opacity:0;transform:scale(1.05);transition:opacity .9s ease,transform 1s cubic-bezier(.2,.7,.25,1)}
.js .hero-photo.in{opacity:1;transform:scale(1)}
.js .closing-bg{opacity:0;transition:opacity 1s ease}
.js .closing-bg.in{opacity:1}
.motion-failed .rv,.motion-failed .pf{opacity:1!important;transform:none!important;clip-path:none!important}
.motion-failed .bg-reveal{opacity:1!important;transform:none!important}
.motion-failed .page-loader{opacity:0!important;visibility:hidden!important}
@media (hover:none){
  .panel:hover,.card:hover,.person:hover,.cbox:hover,.pf-row:hover,.btn.primary:hover{transform:none}
}
@media (max-width:1080px){
  .cards{grid-template-columns:repeat(2,minmax(0,1fr))}
  .cards .card:last-child:nth-child(odd){grid-column:1/-1;width:min(100%,calc((100% - 22px)/2));justify-self:center}
  .pf-main{grid-template-columns:1fr 1fr;gap:32px}
  .pf-main>div:last-child{grid-column:1/-1}
}
@media (max-width:900px){
  .hero-grid,.split,.team{grid-template-columns:1fr}
  .cards{grid-template-columns:repeat(2,minmax(0,1fr))}
  .hero-grid{padding:20px 0 72px}
  #doi-ngu .head h2{white-space:normal}
  .globe{width:min(100%,420px)}
  .nav ul{display:none}
  section{padding:60px 0}
}
@media(max-width:700px){.cards{grid-template-columns:minmax(0,1fr)}.cards .card:last-child:nth-child(odd){grid-column:auto;width:auto;justify-self:stretch}}
@media(max-width:700px){.person{min-height:390px}.person .top{left:14px;right:auto;top:14px;bottom:auto;padding:10px 14px}.person-reveal{padding:17px 16px 20px}.person-reveal.is-open{transform:translateY(0)}.partners{padding-top:22px}.partners-title{font-size:1.2rem}.partner-card{width:244px;min-height:92px;padding:14px}.partner-mark{flex-basis:48px;height:48px;font-size:.9rem}.partner-track{animation-duration:42s}.partner-marquee.reverse .partner-track{animation-duration:46s}}
@media(max-width:900px){.team-gallery-viewport figure{flex-basis:calc((100% - 14px)/2)}}
@media(max-width:520px){.team-gallery{padding:14px 12px;border-radius:14px}.team-gallery-heading{margin-bottom:10px}.team-gallery-heading h3{font-size:1.08rem}.team-gallery-heading p{font-size:.76rem}.team-gallery-controls button{width:34px;height:34px}.team-gallery-viewport{gap:10px}.team-gallery-viewport figure{flex-basis:84%;aspect-ratio:4/3}.team-gallery figcaption{font-size:.8rem;padding:28px 12px 10px}}
@media(prefers-reduced-motion:reduce){.partner-track{animation:none!important;transform:none!important}.person-photo,.person-reveal,.person .top,.team-gallery img{transition:none!important}.team-gallery-viewport{scroll-behavior:auto!important}}
@media (max-width:600px){
  /* Keep reveal animations inside the mobile viewport; horizontal offsets
     can push the second legal panel beyond the screen before it is revealed. */
  .js #phap-nhan .rv,
  .js #phap-nhan .split>.panel:nth-child(2),
  .js #lien-he .rv{transform:translateY(22px)}
  .wrap{width:min(1120px,calc(100% - 28px - env(safe-area-inset-left,0px) - env(safe-area-inset-right,0px)))}
  section{padding:48px 0}
  .head{margin-bottom:28px}
  .head h2,.alt .head h2,#doi-ngu .head h2{font-size:clamp(1.7rem,7vw,2.1rem);line-height:1.18;white-space:normal}
  .head p{font-size:.98rem}
  .split{gap:16px}
  .panel{padding:24px 18px;border-radius:18px}
  .panel h3{font-size:1.25rem;margin-bottom:14px}
  .legal div{gap:11px;padding:11px 6px}
  .ico{width:38px;height:38px;border-radius:11px}
  .adv{gap:8px}
  .adv article{gap:11px;padding:13px 10px}
  .adv h4{font-size:.97rem}
  .adv p{font-size:.9rem;line-height:1.55}
  .cards{gap:16px}
  .card{padding:24px 20px;border-radius:16px}
  .card-index{top:20px;right:20px}
  .team{gap:16px}
  .person .top{padding:20px 18px}
  .person .body{padding:20px 18px}
  .cgrid{grid-template-columns:minmax(0,1fr);gap:14px;margin-top:28px}
  .cbox{padding:22px 18px}
  .pf-main{grid-template-columns:minmax(0,1fr);gap:24px;padding:34px 0 24px}
  .pf-main>div:last-child{grid-column:auto}
  .pf-map iframe{height:170px}
  .pf-map-bar{flex-wrap:wrap;align-items:flex-start;padding:10px}
  .pf-map-addr{flex-basis:100%;align-items:flex-start}
  .pf-map-addr span{white-space:normal;overflow-wrap:anywhere}
  .pf-map-link{margin-left:24px}
  .nav{padding:16px 0;gap:10px}
  .brand{gap:8px}
  .brand img.logo{height:28px}
  .bname{font-size:12px;letter-spacing:.04em}
  .hero h1 span{white-space:normal}
  .cta .btn{flex:1 1 100%;justify-content:center;min-height:46px}
  .person{grid-template-columns:1fr;grid-template-rows:auto auto}
  .person .top{grid-column:1;grid-row:1;padding:20px 18px}
  .person .body{grid-column:1;grid-row:2;padding:20px 18px}
  .pf-bottom{justify-content:center;text-align:center}
}
@media(max-width:380px){
  .wrap{width:calc(100% - 24px - env(safe-area-inset-left,0px) - env(safe-area-inset-right,0px))}
  .nav{gap:6px}
  .bname{font-size:10.5px;letter-spacing:.025em}
  .lang-switch a{padding:5px 7px}
  .hero-grid{gap:20px;padding-bottom:56px}
  .hero .lead{font-size:1rem}
  .panel{padding:22px 14px}
}
@media (prefers-reduced-motion:reduce){
  *{animation:none!important;transition:none!important;scroll-behavior:auto!important}
  .js .page-loader{display:none}
  .js .rv,.js .pf{opacity:1;transform:none;clip-path:none}
  .js .hero-photo,.js .closing-bg{opacity:1;transform:none}
}
</style>
</head>
<body>
<div class="page-loader" aria-hidden="true"><img src="{{ asset('images/logo-prnest.png') }}" alt=""></div>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><symbol id="i-network" viewBox="0 0 24 24"><rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="9" y="2" width="6" height="6" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"/><path d="M12 12V8"/></symbol><symbol id="i-file-text" viewBox="0 0 24 24"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></symbol><symbol id="i-send" viewBox="0 0 24 24"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"/><path d="m21.854 2.147-10.94 10.939"/></symbol><symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></symbol><symbol id="i-hash" viewBox="0 0 24 24"><path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/></symbol><symbol id="i-phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></symbol><symbol id="i-mail" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></symbol><symbol id="i-map-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></symbol><symbol id="i-building-2" viewBox="0 0 24 24"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4M10 10h4M10 14h4M10 18h4"/></symbol><symbol id="i-arrow-left-right" viewBox="0 0 24 24"><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></symbol><symbol id="i-store" viewBox="0 0 24 24"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20v3a3 3 0 0 1-5.33 1.9 3 3 0 0 1-4.67 0 3 3 0 0 1-4.67 0A3 3 0 0 1 2 10Z"/></symbol><symbol id="i-container" viewBox="0 0 24 24"><path d="M22 7.7c0-.6-.4-1.2-.8-1.5l-6.3-3.9a1.72 1.72 0 0 0-1.7 0l-10.3 6c-.5.2-.9.8-.9 1.4v6.6c0 .5.4 1.2.8 1.5l6.3 3.9a1.72 1.72 0 0 0 1.7 0l10.3-6c.5-.3.9-1 .9-1.5Z"/><path d="M10 21.9V14L2.1 9.1"/><path d="m10 14 11.9-6.9"/><path d="M14 19.8v-8.1"/><path d="M18 17.5V9.4"/></symbol><symbol id="i-handshake" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol><symbol id="i-megaphone" viewBox="0 0 24 24"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></symbol><symbol id="i-badge-check" viewBox="0 0 24 24"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></symbol><symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol><symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></symbol><symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol></defs></svg>
<header class="hero" id="top">
  <div class="hero-photo bg-reveal" aria-hidden="true"></div>
  <svg class="world-dots" viewBox="0 0 1200 620" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <defs><pattern id="world-dot-pattern" width="10" height="10" patternUnits="userSpaceOnUse"><circle cx="2.2" cy="2.2" r="1" fill="#386d9c"/></pattern></defs>
    <g fill="url(#world-dot-pattern)">
      <path d="M78 135 104 103 139 91 168 71 205 77 224 98 253 103 271 127 298 137 286 158 269 167 260 190 239 197 229 222 208 232 194 257 172 254 164 230 147 218 139 192 121 183 116 160 94 153Z"/>
      <path d="M286 274 307 264 330 274 344 293 354 317 348 340 338 361 330 391 317 415 308 448 294 477 283 454 278 426 264 401 258 372 248 348 255 322 269 306Z"/>
      <path d="M310 77 328 64 350 67 361 83 355 101 339 109 321 100Z"/>
      <path d="M469 135 491 117 522 109 544 117 564 105 591 111 611 100 640 108 665 99 687 110 711 104 738 117 763 112 783 127 812 123 831 137 859 132 882 147 908 151 925 170 911 189 889 193 876 211 854 208 839 224 815 220 800 238 780 227 763 237 744 225 731 205 707 208 694 194 674 199 656 185 636 191 617 177 594 182 579 166 558 171 545 153 520 162 506 150 485 157Z"/>
      <path d="M521 205 547 194 571 201 592 215 610 237 607 263 598 285 591 309 577 332 565 360 551 344 543 316 529 294 521 268 509 248 512 226Z"/>
      <path d="M617 190 633 184 645 195 640 211 626 215Z"/>
      <path d="M659 221 677 214 690 222 686 239 671 242Z"/>
      <path d="M847 365 870 353 895 356 916 370 922 390 906 406 881 411 859 402 847 385Z"/>
      <path d="M963 231 973 225 981 232 977 245 968 248Z"/>
    </g>
  </svg>
  <div class="hero-orbits" aria-hidden="true"><span></span><span></span><span></span></div>
  <div class="wrap">
    <nav class="nav" aria-label="{{ __('Điều hướng chính') }}">
      <a class="brand" href="#top"><img class="logo" src="{{ asset('images/logo-prnest.png') }}" alt="PRNEST"><span class="bname">Công ty TNHH Thương mại PRNEST</span></a>
      <ul>
        <li><a href="#phap-nhan">{{ __('Pháp nhân') }}</a></li>
        <li><a href="#nang-luc">{{ __('Năng lực') }}</a></li>
        <li><a href="#doi-ngu">{{ __('Đội ngũ') }}</a></li>
        <li><a href="#lien-he">{{ __('Liên hệ') }}</a></li>
      </ul>
      <div class="lang-switch" role="group" aria-label="{{ __('Chọn ngôn ngữ') }}">
        <a href="{{ url('/?lang=vi') }}" lang="vi" @if(app()->isLocale('vi')) aria-current="page" @endif>VI</a>
        <a href="{{ url('/?lang=en') }}" lang="en" @if(app()->isLocale('en')) aria-current="page" @endif>EN</a>
      </div>
    </nav>
    <div class="hero-grid">
      <div>
        <span class="tag rv"><i data-lucide="file-text"></i>{{ __('Hồ sơ năng lực & thư ngỏ hợp tác 2026') }}</span>
        <h1 class="rv" style="--d:.08s"><span>{{ __('Cầu nối thương mại') }}</span><span>{{ __('Việt Nam – Bắc Âu') }}</span></h1>
        <p class="lead rv" style="--d:.16s">{{ __('Xúc tiến giao thương hai chiều giữa Việt Nam và Thụy Điển, từ kết nối đối tác đến phân phối và thông quan.') }}</p>
        <div class="cta rv" style="--d:.24s">
          <a class="btn primary" href="#lien-he"><i data-lucide="send"></i>{{ __('Trao đổi hợp tác') }}</a>
          <a class="btn ghost" href="#nang-luc"><i data-lucide="arrow-down"></i>{{ __('Xem năng lực') }}</a>
        </div>
      </div>
      <div class="globe" role="img" aria-label="{{ __('Địa cầu 3D với đường bay từ Việt Nam đến Thụy Điển') }}"><canvas></canvas></div>
    </div>
  </div>
</header>

<main>
<svg class="main-bg" viewBox="0 0 1440 2200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
  <defs>
    <linearGradient id="route-grad-1" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#3c7895" stop-opacity=".12"/>
      <stop offset="55%" stop-color="#8eb9cb" stop-opacity=".1"/>
      <stop offset="100%" stop-color="#d0ae61" stop-opacity=".16"/>
    </linearGradient>
    <linearGradient id="route-grad-2" x1="100%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#d0ae61" stop-opacity=".12"/>
      <stop offset="50%" stop-color="#3c7895" stop-opacity=".09"/>
      <stop offset="100%" stop-color="#e7b92f" stop-opacity=".14"/>
    </linearGradient>
  </defs>
  <!-- Top right orbital rings (Section 01) -->
  <g fill="none" stroke="rgba(22,126,174,.09)">
    <circle cx="1320" cy="210" r="180" stroke-width="1"/>
    <circle cx="1320" cy="210" r="270" stroke-width="1" stroke-dasharray="6 8"/>
    <circle cx="1320" cy="210" r="360" stroke-width=".9"/>
  </g>
  <!-- Left geometric grid accent (Section 01-02) -->
  <g fill="none" stroke="rgba(22,126,174,.08)" stroke-width="1">
    <circle cx="95" cy="760" r="140" stroke-dasharray="5 7"/>
    <circle cx="95" cy="760" r="220"/>
    <path d="M-40 620 H220 M95 520 V980" stroke-opacity=".55"/>
  </g>
  <!-- Sweeping trade route curves -->
  <path d="M-80 340 C 340 180, 920 480, 1520 260" fill="none" stroke="url(#route-grad-1)" stroke-width="1.6" stroke-dasharray="8 8"/>
  <path d="M-60 980 C 420 1160, 1020 820, 1500 1040" fill="none" stroke="url(#route-grad-2)" stroke-width="1.6" stroke-dasharray="7 9"/>
  <path d="M-60 1580 C 380 1400, 960 1720, 1520 1500" fill="none" stroke="url(#route-grad-1)" stroke-width="1.5" stroke-dasharray="6 8"/>
  <!-- Bottom compass & meridian arcs (Section 03 - Closing) -->
  <g fill="none" stroke="rgba(22,126,174,.08)">
    <circle cx="1340" cy="1760" r="210" stroke-width="1"/>
    <circle cx="1340" cy="1760" r="310" stroke-width="1" stroke-dasharray="5 9"/>
    <circle cx="110" cy="1980" r="170" stroke-width="1" stroke-dasharray="4 7"/>
  </g>
  <!-- Subtle route nodes -->
  <g>
    <circle cx="240" cy="265" r="4" fill="#3c7895" fill-opacity=".18"/>
    <circle cx="1220" cy="330" r="4.5" fill="#d0ae61" fill-opacity=".24"/>
    <circle cx="180" cy="1030" r="4.5" fill="#d0ae61" fill-opacity=".22"/>
    <circle cx="1260" cy="965" r="4" fill="#8eb9cb" fill-opacity=".2"/>
    <circle cx="270" cy="1510" r="4" fill="#3c7895" fill-opacity=".18"/>
    <circle cx="1190" cy="1590" r="4.5" fill="#d0ae61" fill-opacity=".22"/>
  </g>
</svg>
<section id="phap-nhan">
  <div class="wrap">
    <div class="head rv">
      <span class="eyebrow">{{ __('01 · Hồ sơ doanh nghiệp') }}</span>
      <h2>{{ __('Giới thiệu pháp nhân PRNEST') }}</h2>
      <p>{{ __('Đối tác xúc tiến thương mại và phân phối uy tín tại Việt Nam.') }}</p>
    </div>
    <div class="split">
      <div class="panel rv">
        <h3>{{ __('Thông tin pháp lý') }}</h3>
        <dl class="legal" style="margin:0">
          <div><span class="ico"><i data-lucide="building-2"></i></span><span><dt>{{ __('Tên doanh nghiệp') }}</dt><dd>Công ty TNHH Thương mại PRNEST</dd></span></div>
          <div><span class="ico"><i data-lucide="hash"></i></span><span><dt>{{ __('Mã số doanh nghiệp') }}</dt><dd>0317266785</dd></span></div>
          <div><span class="ico"><i data-lucide="map-pin"></i></span><span><dt>{{ __('Trụ sở chính') }}</dt><dd>{{ __('610/60 Lê Đức Thọ, Phường An Hội Đông, TP. Hồ Chí Minh, Việt Nam') }}</dd></span></div>
          <div><span class="ico"><i data-lucide="phone"></i></span><span><dt>{{ __('Điện thoại liên hệ') }}</dt><dd>0934 389 416</dd></span></div>
          <div><span class="ico"><i data-lucide="mail"></i></span><span><dt>{{ __('Email chính thức') }}</dt><dd>TMPRNEST@gmail.com</dd></span></div>
        </dl>
      </div>
      <div class="panel rv" style="--d:.12s">
        <h3>{{ __('Lợi thế chiến lược') }}</h3>
        <div class="adv">
          <article><span class="ico"><i data-lucide="arrow-left-right"></i></span><div><h4>{{ __('Xuất nhập khẩu hai chiều') }}</h4><p>{{ __('Chuyên xúc tiến giao thương hai chiều giữa Việt Nam và Bắc Âu (Thụy Điển).') }}</p></div></article>
          <article><span class="ico"><i data-lucide="store"></i></span><div><h4>{{ __('Mạng lưới phân phối') }}</h4><p>{{ __('Hệ thống phân phối rộng khắp, tiếp cận đa dạng phân khúc khách hàng.') }}</p></div></article>
          <article><span class="ico"><i data-lucide="container"></i></span><div><h4>{{ __('Logistics trọn gói') }}</h4><p>{{ __('Xử lý trọn gói thủ tục nhập khẩu, thông quan và vận tải quốc tế.') }}</p></div></article>
          <article><span class="ico"><i data-lucide="handshake"></i></span><div><h4>{{ __('Kinh nghiệm B2B') }}</h4><p>{{ __('Giàu kinh nghiệm đàm phán B2B quốc tế và phát triển đối tác chiến lược dài hạn.') }}</p></div></article>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="nang-luc" class="alt">
  <div class="wrap">
    <div class="head rv">
      <span class="eyebrow">{{ __('02 · Năng lực hợp tác') }}</span>
      <h2>{{ __('Năng lực cốt lõi và cam kết hợp tác') }}</h2>
      <p>{{ __('Giải pháp toàn diện giúp đối tác quốc tế mở rộng thị trường Việt Nam.') }}</p>
    </div>
    <div class="cards">
      <article class="card rv">
        <span class="card-index">01</span>
        <span class="ico"><i data-lucide="arrow-left-right"></i></span>
        <h3>{{ __('Xuất nhập khẩu hai chiều') }}</h3>
        <p>{{ __('Kết nối giao thương xuyên biên giới thông suốt giữa Việt Nam và Bắc Âu.') }}</p>
        <ul class="checks">
          <li><i data-lucide="check"></i>{{ __('Kết nối Buyer quốc tế với nhà cung cấp uy tín tại Việt Nam') }}</li>
          <li><i data-lucide="check"></i>{{ __('Xử lý trọn gói thủ tục nhập khẩu và thông quan hải quan') }}</li>
          <li><i data-lucide="check"></i>{{ __('Quản lý chuỗi cung ứng và logistics đầu cuối') }}</li>
        </ul>
      </article>
      <article class="card rv" style="--d:.1s">
        <span class="card-index">02</span>
        <span class="ico" style="background:#fbeed9;color:#b8690a"><i data-lucide="megaphone"></i></span>
        <h3>{{ __('Phát triển kênh phân phối') }}</h3>
        <p>{{ __('Đẩy nhanh tốc độ thâm nhập và phủ sóng sản phẩm tại Việt Nam.') }}</p>
        <ul class="checks">
          <li><i data-lucide="check"></i>{{ __('Chủ động giới thiệu, tiếp thị sản phẩm của đối tác') }}</li>
          <li><i data-lucide="check"></i>{{ __('Tiếp cận chính xác nhóm khách hàng mục tiêu tiềm năng') }}</li>
          <li><i data-lucide="check"></i>{{ __('Mở rộng hệ thống đại lý và kênh phân phối toàn quốc') }}</li>
        </ul>
      </article>
      <article class="card rv" style="--d:.2s">
        <span class="card-index">03</span>
        <span class="ico" style="background:#e3f5fc;color:#147eae"><i data-lucide="badge-check"></i></span>
        <h3>{{ __('Đại diện thương hiệu chính thức') }}</h3>
        <p>{{ __('Đảm nhận vai trò Đại diện thương mại hoặc Nhà phân phối chính thức.') }}</p>
        <ul class="checks">
          <li><i data-lucide="check"></i>{{ __('Đại diện thương hiệu chuyên nghiệp, minh bạch') }}</li>
          <li><i data-lucide="check"></i>{{ __('Chăm sóc đối tác chiến lược tận tâm') }}</li>
          <li><i data-lucide="check"></i>{{ __('Hướng tới tăng trưởng doanh số bền vững, lâu dài') }}</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<section id="doi-ngu">
  <div class="wrap">
    <div class="head rv">
      <span class="eyebrow">{{ __('03 · Đội ngũ đại diện') }}</span>
      <h2>{{ __('Đội ngũ kết nối thương mại quốc tế') }}</h2>
      <p>{{ __('Đội ngũ tại Việt Nam và đại diện tại Thụy Điển cùng kết nối đối tác, phát triển phân phối và hỗ trợ hợp tác hai chiều.') }}</p>
    </div>
    <div class="team">
      <article class="person rv">
        <img class="person-photo" src="{{ asset('images/team-gathering.jpg') }}" alt="{{ __('Ảnh tập thể đội ngũ tại Việt Nam') }}" loading="lazy">
        <div class="top"><h3>{{ __('Đội ngũ Việt Nam') }}</h3><p>{{ __('Nhân sự và đại diện thương mại tại Việt Nam') }}</p></div>
        <div class="person-reveal">
          <button class="person-trigger" type="button" aria-expanded="false"><span>{{ __('Ông Filip Tin Pham') }}</span></button>
          <p>{{ __('Giám đốc Thương mại (Thụy Điển & khu vực Bắc Âu)') }}</p>
          <ul class="checks">
            <li><i data-lucide="check"></i>{{ __('Kết nối đối tác Thụy Điển và Bắc Âu với cơ hội tại Việt Nam') }}</li>
            <li><i data-lucide="check"></i>{{ __('Kinh nghiệm đàm phán B2B và phát triển kênh phân phối') }}</li>
            <li><i data-lucide="check"></i>{{ __('Đồng hành xúc tiến giao thương và kết nối xuất nhập khẩu') }}</li>
          </ul>
        </div>
      </article>
      <article class="person two rv" style="--d:.12s">
        <img class="person-photo" src="{{ asset('images/team-meeting-international.jpg') }}" alt="{{ __('Ảnh tập thể có thành viên quốc tế') }}" loading="lazy">
        <div class="top"><h3>{{ __('Đại diện tại Thụy Điển') }}</h3><p>{{ __('Nhân sự và đại diện thương mại tại Bắc Âu') }}</p></div>
        <div class="person-reveal">
          <button class="person-trigger" type="button" aria-expanded="false"><span>{{ __('Bà Sally Thi Jacobsen') }}</span></button>
          <p>{{ __('Giám đốc Chiến lược Thị trường & Chăm sóc Khách hàng Cấp cao (Toàn cầu)') }}</p>
          <ul class="checks">
            <li><i data-lucide="check"></i>{{ __('Điều phối hoạt động và quan hệ đối tác quốc tế') }}</li>
            <li><i data-lucide="check"></i>{{ __('Định hướng chiến lược tiếp cận và phát triển thị trường') }}</li>
            <li><i data-lucide="check"></i>{{ __('Chăm sóc khách hàng cấp cao và đối tác dài hạn') }}</li>
          </ul>
        </div>
      </article>
    </div>
    <div class="team-gallery rv" aria-label="{{ __('Hình ảnh tập thể đội ngũ') }}">
      <div class="team-gallery-heading">
        <div><h3>{{ __('Khoảnh khắc kết nối đội ngũ') }}</h3><p>{{ __('Đội ngũ Việt Nam và các thành viên quốc tế') }}</p></div>
        <div class="team-gallery-controls"><button type="button" data-gallery-step="-1" aria-label="{{ __('Xem ảnh trước') }}"><span aria-hidden="true">←</span></button><button type="button" data-gallery-step="1" aria-label="{{ __('Xem ảnh tiếp theo') }}"><span aria-hidden="true">→</span></button></div>
      </div>
      <div class="team-gallery-viewport">
        <figure><img src="{{ asset('images/team-celebration.jpg') }}" alt="{{ __('Ảnh tập thể đội ngũ trong buổi gặp mặt') }}" loading="lazy"><figcaption>{{ __('Gặp gỡ và kết nối đội ngũ') }}</figcaption></figure>
        <figure><img src="{{ asset('images/team-outdoor.jpg') }}" alt="{{ __('Ảnh tập thể đội ngũ tại sự kiện') }}" loading="lazy"><figcaption>{{ __('Đội ngũ tại sự kiện') }}</figcaption></figure>
        <figure><img src="{{ asset('images/team-dinner.jpg') }}" alt="{{ __('Ảnh tập thể đội ngũ trong buổi gặp mặt') }}" loading="lazy"><figcaption>{{ __('Gắn kết đội ngũ') }}</figcaption></figure>
        <figure><img src="{{ asset('images/team-international-event.jpg') }}" alt="{{ __('Ảnh tập thể đội ngũ Việt Nam và thành viên quốc tế tại sự kiện') }}" loading="lazy"><figcaption>{{ __('Đội ngũ Việt Nam và thành viên quốc tế') }}</figcaption></figure>
      </div>
    </div>
    <div class="partners rv" aria-label="{{ __('Doanh nghiệp PRNEST đã phân phối') }}">
      <div class="partners-head"><span class="partners-title">{{ __('Doanh nghiệp PRNEST đã phân phối') }}</span></div>
      <p class="partners-subtitle">{{ __('PRNEST bán hàng và phân phối cho các doanh nghiệp') }}</p>
      @php
        $partnerRows = [
          [
            ['A', 'Apoteket', __('Bán hàng & phân phối'), 'images/logo-apoteket.png'],
            ['SEVN', 'SEVN', __('Bán hàng & phân phối'), null],
            ['HM', 'HM', __('Bán hàng & phân phối'), 'images/logo-hm.png'],
            ['W', 'Willys', __('Bán hàng & phân phối'), 'images/logo-willys.png'],
          ],
          [
            ['W', 'Willys', __('Bán hàng & phân phối'), 'images/logo-willys.png'],
            ['HM', 'HM', __('Bán hàng & phân phối'), 'images/logo-hm.png'],
            ['SEVN', 'SEVN', __('Bán hàng & phân phối'), null],
            ['A', 'Apoteket', __('Bán hàng & phân phối'), 'images/logo-apoteket.png'],
          ],
        ];
      @endphp
      @foreach ($partnerRows as $rowIndex => $partnerItems)
        @php
          $reverse = $rowIndex === 1;
        @endphp
        <div class="partner-marquee {{ $reverse ? 'reverse' : '' }}" role="region" aria-label="{{ $reverse ? __('Hàng doanh nghiệp thứ hai') : __('Hàng doanh nghiệp thứ nhất') }}">
          <div class="partner-track">
            @foreach (array_merge($partnerItems, $partnerItems) as $partner)
              <article class="partner-card"><span class="partner-mark {{ $partner[3] ? 'logo-' . strtolower($partner[1]) : '' }}">@if ($partner[3])<img src="{{ asset($partner[3]) }}" alt="Logo {{ $partner[1] }}" loading="lazy">@else{{ $partner[0] }}@endif</span><span><strong>{{ $partner[1] }}</strong><small>{{ $partner[2] }}</small></span></article>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section id="lien-he" class="closing">
  <div class="closing-bg bg-reveal" aria-hidden="true"></div>
  <div class="wrap">
    <h2 class="rv">{{ __('Cùng mở rộng cơ hội hợp tác') }}</h2>
    <p class="lead rv" style="--d:.08s">{{ __('PRNEST sẵn sàng trao đổi về thị trường, kênh phân phối và phương án hợp tác phù hợp với mục tiêu của Quý đối tác.') }}</p>
    <div class="cgrid">
      <div class="cbox rv">
        <strong><i data-lucide="globe"></i>{{ __('Kết nối Việt Nam – Bắc Âu') }}</strong>
        <span>{{ __('Ông Filip Tin Pham – Giám đốc Thương mại') }}</span>
        <a href="tel:+84903145708"><i data-lucide="phone"></i>0903 145 708</a>
        <a href="mailto:filip.9694@gmail.com"><i data-lucide="mail"></i>filip.9694@gmail.com</a>
      </div>
      <div class="cbox rv" style="--d:.1s">
        <strong><i data-lucide="target"></i>{{ __('Chiến lược thị trường quốc tế') }}</strong>
        <span>{{ __('Bà Sally Thi Jacobsen – Giám đốc Chiến lược Thị trường') }}</span>
        <a href="tel:+46790144144"><i data-lucide="phone"></i>+46 790 144 144</a>
        <a href="mailto:sally.directcontact@gmail.com"><i data-lucide="mail"></i>sally.directcontact@gmail.com</a>
      </div>
    </div>
  </div>
</section>
</main>
@php
    $company = 'Công ty TNHH Thương mại PRNEST';
    $phone   = '0934 389 416';
    $email   = 'TMPRNEST@gmail.com';
    $address = '610/60 Lê Đức Thọ, P. An Hội Đông, TP. Hồ Chí Minh';
    $taxCode = '0317266785';
@endphp
<footer class="pf">
  <div class="wrap">
    <div class="pf-main">
      <div class="pf-brand rv">
        <a class="brand" href="#top"><img class="logo" src="{{ asset('images/logo-prnest.png') }}" alt="PRNEST"><span class="bname">{{ $company }}</span></a>
        <p class="pf-desc">{{ __('Cầu nối xúc tiến thương mại hai chiều Việt Nam – Bắc Âu, đồng hành từ kết nối đối tác đến phân phối và thông quan.') }}</p>
        <a class="btn primary pf-cta" href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to={{ $email }}&amp;su={{ urlencode(__('Đề xuất hợp tác thương mại cùng PRNEST')) }}" target="_blank" rel="noopener"><i data-lucide="send"></i>{{ __('Gửi email hợp tác') }}</a>
      </div>
      <div class="rv" style="--d:.1s">
        <h3 class="pf-col-title">{{ __('Điều hướng') }}</h3>
        <ul class="pf-nav">
          <li><a href="#phap-nhan">{{ __('Pháp nhân') }}</a></li>
          <li><a href="#nang-luc">{{ __('Năng lực') }}</a></li>
          <li><a href="#doi-ngu">{{ __('Đội ngũ') }}</a></li>
          <li><a href="#lien-he">{{ __('Liên hệ') }}</a></li>
        </ul>
      </div>
      <div class="rv" style="--d:.18s">
        <h3 class="pf-col-title">{{ __('Địa chỉ') }}</h3>
        <address class="pf-list">
          <div class="pf-map">
            <iframe
              title="{{ __('Bản đồ') }} {{ $company }}"
              src="https://maps.google.com/maps?output=embed&amp;q={{ urlencode($address) }}&amp;z=16"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen>
            </iframe>
            <div class="pf-map-bar">
      <span class="pf-map-addr" title="{{ __($address) }}"><i data-lucide="map-pin"></i><span>{{ __($address) }}</span></span>
              <a class="pf-map-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($address) }}" target="_blank" rel="noopener">{{ __('Mở bản đồ') }}</a>
            </div>
          </div>
        </address>
      </div>
    </div>
    <div class="pf-bottom rv" style="--d:.24s">
      <span>© {{ date('Y') }} {{ $company }}</span>
    </div>
  </div>
</footer>

<script>
(function(){var loader=document.querySelector('.page-loader');function dismiss(){if(loader)loader.classList.add('is-leaving')}window.addEventListener('load',function(){setTimeout(dismiss,180)},{once:true});setTimeout(dismiss,500)})();
document.querySelectorAll('.person-trigger').forEach(function(button){button.addEventListener('click',function(){var panel=button.closest('.person-reveal');var opened=panel.classList.toggle('is-open');button.setAttribute('aria-expanded',String(opened));});});
document.querySelectorAll('.team-gallery').forEach(function(gallery){var viewport=gallery.querySelector('.team-gallery-viewport');var reduce=matchMedia('(prefers-reduced-motion:reduce)').matches;var timer=null;function amount(){var card=viewport.querySelector('figure');return card?card.getBoundingClientRect().width+(parseFloat(getComputedStyle(viewport).gap)||0):viewport.clientWidth*.8;}function step(){var atEnd=viewport.scrollLeft+viewport.clientWidth>=viewport.scrollWidth-3;viewport.scrollTo({left:atEnd?0:viewport.scrollLeft+amount(),behavior:'smooth'});}function stop(){if(timer){clearInterval(timer);timer=null;}}function start(){if(!reduce&&!timer&&!document.hidden)timer=setInterval(step,4200);}gallery.addEventListener('mouseenter',stop);gallery.addEventListener('mouseleave',start);gallery.addEventListener('focusin',stop);gallery.addEventListener('focusout',function(e){if(!gallery.contains(e.relatedTarget))start();});gallery.addEventListener('pointerdown',stop);gallery.addEventListener('pointerup',start);document.addEventListener('visibilitychange',function(){document.hidden?stop():start();});gallery.querySelectorAll('[data-gallery-step]').forEach(function(button){button.addEventListener('click',function(){viewport.scrollBy({left:amount()*Number(button.dataset.galleryStep),behavior:reduce?'auto':'smooth'});stop();start();});});start();});
document.querySelectorAll('i[data-lucide]').forEach(function(e){var s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.setAttribute('class','ic');s.setAttribute('aria-hidden','true');s.innerHTML='<use href="#i-'+e.getAttribute('data-lucide')+'"/>';e.replaceWith(s);});
(function(){
var rad=Math.PI/180;
var wrap=document.querySelector('.globe'),cv=wrap.querySelector('canvas'),ctx=cv.getContext('2d');
var reduce=matchMedia('(prefers-reduced-motion:reduce)').matches,W=0,dpr=1,off={lon:0,lat:0},drag=null;
var A={lat:16.0,lon:108.0},B={lat:59.3,lon:18.1};
var countryLabels={vietnam:@json(__('Việt Nam')),sweden:@json(__('Thụy Điển'))};
function vec(la,lo,r){la*=rad;lo*=rad;return[r*Math.cos(la)*Math.sin(lo),r*Math.sin(la),r*Math.cos(la)*Math.cos(lo)]}
var rings=("68,20,6,-1,-8,-2,-b,5,7,-2,3,3,3,-3;6r,26,1,-2,-6,0,5,2;i3,2q,6,0,-1,-4,-4,-1,-3,5,2,0;jm,2q,2,-1,-3,-4,1,-1,-3,0,-2,-4,-2,-1,-6,1,1,2,7,4,3,4,2,0;jp,30,5,-4,3,1,-1,-3,-2,0,-4,-5,-1,0,1,3,-2,1,1,4,-4,6,4,-2,0,-1;ja,3s,-3,1,-3,3,6,-4;0,43,jx,-1,2,1,-jz,1,0,-1;cs,49,1,-4,-2,0,-5,-j,-3,-1,-3,1,-1,6,2,4,-1,5,1,3,6,3,3,5,2,-3;hz,48,1,-1,1,1,2,-2,2,-8,5,-3,1,-4,2,0,5,-7,1,-4,-1,-6,-5,-9,-1,-4,-7,-3,-3,1,0,1,-3,-2,-6,2,-2,4,-3,1,0,2,-2,-2,2,5,-4,-4,-3,5,-6,2,-b,-1,-4,-2,-1,-2,-7,0,-4,-2,-6,2,1,5,-4,b,1,-1,-1,2,1,-2,-1,4,1,5,0,-1,5,4,9,2,4,6,2,-1,-1,1,4,5,3,0,5,-2,2,5,4,1,-1,1,1,1,6,-2,2,0,1,-1,-3,-5,9,-5,3,5,1,8,2,0,1,-6;gx,4g,-2,0,1,1,7,2,-6,-3;gk,4k,2,-1,-5,-1,3,2;gu,4k,0,-1,-6,-1,6,2;g1,4m,5,1,9,-4,-2,-1,-c,2,-6,2,1,2,5,-2;ig,4p,-4,-2,-3,2,3,1,2,-1,1,3,2,-1,-1,-2;h9,4u,1,-2,-6,1,0,1,5,0;ii,4r,-5,4,3,-1,2,-3;hg,4y,1,-4,2,-1,2,2,4,2,c,-5,3,-3,3,-1,-1,-3,7,-6,-5,1,-4,4,-3,1,-4,-4,-7,3,-3,-1,2,2,-1,4,-9,4,-1,-1,-2,2,3,2,-3,0,-3,2,4,1,3,-1;gy,53,-3,-3,-7,0,2,-3,5,2,-4,-3,3,-7,-2,0,1,2,-2,0,-1,4,-1,-1,0,-5,-2,0,0,4,-1,1,2,7,2,2,4,-1,4,1;h5,52,-1,-4,-1,6,1,0,1,-2;fw,4o,-3,0,-4,4,-e,j,4,-1,6,-6,2,0,5,-4,-1,-1,5,-5,0,-6;gk,54,2,-2,-2,0,-4,-a,-c,2,-2,5,1,5,3,0,1,1,3,1,7,8,5,-3,-3,-5,1,-2;h1,5h,0,-3,-1,-1,0,2,-1,-1,0,-3,-3,1,-1,4,-3,-2,3,3,1,-1,3,2,0,2,2,-3;ei,5c,-1,0,-1,2,0,6,4,-5,-2,-3;gw,5l,-2,-3,-1,1,1,3,1,0,0,-1,1,1,0,-1;gl,5j,-3,-2,5,6,0,-2,-2,-2;gz,5o,1,-2,-2,1,0,-3,-1,5,2,-1;gr,61,1,0,1,-3,-2,-2,0,-3,5,-1,0,-3,-2,2,-5,1,1,1,-2,1,0,3,1,-1,0,5,2,0;5z,64,5,-1,3,-2,-4,0,-2,-2,-5,1,-1,1,4,0,-2,2,2,1;g5,61,-4,0,0,2,5,1,-1,-3;5l,6a,b,-5,-8,-1,2,1,-3,2,-7,2,-6,-1,5,2,6,0;gq,6a,-1,-2,-1,3,3,4,1,-1,-2,-4;hh,6w,-1,-2,-3,0,1,2,3,0;bx,6z,-3,-2,-1,1,4,1;bb,6z,6,0,-4,-1,-2,1,0,0;av,74,-1,-3,-5,2,0,1,6,0;ai,7a,1,-4,-1,0,-2,4,2,0;hu,72,-1,-4,-7,-1,-2,-2,-2,2,-8,-1,2,-2,-1,-3,-3,0,1,2,-2,2,6,4,6,0,2,4,2,-1,4,2,2,6,2,1,1,-3,-2,-6;i0,7g,3,1,0,-2,-3,-1,-2,-2,-3,1,-1,-2,-2,0,0,2,3,2,1,4,4,-3;6h,7l,3,0,-2,-1,-1,1;35,7p,-4,1,-5,2,-1,2,5,-1,5,-4;6w,7t,-2,-1,7,-2,-1,-1,2,0,1,-2,-1,-2,-2,1,0,2,-3,-2,-1,0,1,1,-2,0,-6,0,1,2,3,4,3,2,1,0,-1,-2;hz,7t,2,-3,-3,1,-1,-3,2,-4,-2,1,-1,-1,-1,f,2,2,2,-8;9m,7x,-6,-1,2,2,-1,2,6,2,2,-1,-3,-4;1i,86,-2,-1,-1,2,4,1,1,-1,-2,-1;9u,89,-2,-2,4,0,-2,-3,2,0,5,-6,2,-1,-1,-1,1,-1,-d,-3,-2,0,5,3,-4,1,3,1,-1,2,3,0,0,1,-4,2,0,2,-1,-1,-1,3,2,3,4,0;5a,8n,a,-4,-6,1,-5,-2,-1,1,-2,0,1,1,1,3,2,0;97,8p,0,-1,2,-2,-a,-3,-9,1,2,1,-4,1,4,1,-5,0,5,2,3,-2,c,2;0,8u,a,-4,1,-1,0,1,5,0,4,-2,-5,-1,-1,-2,-b,2,0,1,-3,0,1,-1,-1,-1,k0,0,-5,-1,4,-3,-1,-1,-b,-2,-6,-3,-3,1,-b,-1,-3,-4,2,-1,0,-3,-2,0,-1,-1,1,-1,-3,-1,-1,-3,-3,0,-1,-2,-2,-2,-3,9,1,3,2,2,3,0,a,6,2,3,-9,-4,-1,3,-6,-1,-5,-3,2,-2,-7,0,0,1,-3,0,-g,-1,-e,-9,6,-1,4,0,3,-2,0,-2,-3,-7,-4,-4,-6,-6,-3,-1,-2,1,-a,-7,4,-6,-1,-4,-5,-1,-1,4,2,1,-5,2,2,3,-2,1,-7,-2,2,3,-1,1,-7,-4,-1,-1,3,-2,7,0,0,-1,-3,-1,-4,-3,2,-1,4,-6,-1,-2,1,-1,-1,-4,-6,-7,-5,-3,-a,-3,-1,-2,-1,0,0,2,-3,0,-5,-3,-1,-2,7,-7,1,-4,-1,-4,-8,-6,0,3,-3,1,-2,3,-3,1,0,2,-2,0,-2,-9,8,-7,2,-8,-5,3,-3,7,-3,4,0,-1,1,7,-4,b,-3,-3,-3,1,1,4,-6,a,-2,0,0,-2,-7,-1,-1,-3,-9,-7,-3,-1,-1,-b,-5,-5,-8,g,-2,b,-4,-1,-3,2,1,2,-6,5,-a,-1,-8,1,-2,3,-4,-1,-6,3,-3,4,-4,0,6,-a,0,2,1,0,1,-4,4,0,5,5,1,-5,3,-1,3,-2,-4,-5,-1,-2,-4,-4,-6,-1,-1,-2,-7,-3,-a,-3,-2,9,-7,9,-1,4,-8,9,1,3,-2,-4,-3,5,6,-c,0,-2,3,-2,1,-7,4,-5,8,-7,-2,-2,4,-2,d,3,0,-3,-7,-d,-e,-d,-3,-4,0,-4,1,-1,-1,-3,3,-5,1,-7,-3,-4,-9,-7,1,-8,-6,-3,-1,-7,-8,-8,-4,-2,-7,0,-6,-2,-3,2,0,5,-6,9,-1,a,-5,8,0,4,3,b,-3,b,-6,8,2,8,-1,1,-2,3,-5,-1,-3,4,-5,-1,-8,-3,-5,1,-6,-1,-3,1,-7,5,-5,7,-3,2,-2,5,2,3,1,4,-2,8,5,9,a,7,0,5,5,3,2,4,8,-2,7,3,g,2,3,-1,-1,-6,h,-7,2,1,0,2,3,2,f,-4,4,1,6,-1,4,7,0,4,-7,-1,-a,1,-2,3,1,2,-2,1,3,2,3,0,0,1,4,0,5,2,a,-2,4,0,2,2,-a,6,5,5,-8,-2,3,-3,-5,-1,-3,2,2,1,-6,1,-3,-3,-3,-5,3,-3,-5,-2,-3,2,-3,-1,2,-1,-1,0,-3,1,3,-6,-2,1,0,-3,-1,0,-6,8,0,2,-d,8,-1,0,0,-3,c,-8,-3,1,-1,-1,1,-2,-2,-2,-1,4,-d,9,-5,-3,-7,0,0,-2,-4,-2,-3,-3,1,-2,-4,-4,-5,0,-2,-1,-2,2,-5,0,0,3,-1,0,1,5,-1,4,3,1,c,0,1,1,1,4,-7,4,0,1,6,0,-1,3,2,-1,5,1,0,2,5,1,1,3,7,1,2,1,-2,3,1,3,4,1,0,-1,1,-1,-3,-2,3,-3,3,1,3,-1,7,2,4,-1,4,1,0,5,2,1,3,-2,1,3,-2,1,b,2,-2,1,-a,-1,-3,1,0,5,8,4,-3,2,-4,-1,-2,-1,1,-1,-7,-4,-2,-2,4,-3,-4,-3,-2,-5,-6,-1,-5,8,-4,-2,-6,0,-1,7,2,1,9,4,9,7,8,4,8,0,3,2,7,0,7,-1,-3,-1,2,-1,2,1,h,-4,1,-2,-2,-1,-e,0,4,-1,0,-3,4,-1,-1,2,1,0,5,-1,2,1,-1,1,4,2,4,-1,1,2,-2,3,6,-1,1,-1,-3,0,0,-1,2,-1,e,5,2,0,-2,-2,b,2,2,-1,2,1,-2,1,1,1,g,-4,1,1,-4,2,-1,3,5,4,7,0,-1,-3,2,-2,-1,-3,2,-1,-4,-4,2,-1,5,4,-1,1,1,1,-3,1,2,2,-3,2,4,1,-1,2,2,-1,0,-2,2,-1,-1,2,3,1,8,-2,-2,4,d,1,-2,1,2,1,s,3,7,2,5,-2,8,0,6,-1,-9,-4,7,0,1,-1,4,1,f,-2,1,1,7,0,3,-1,1,-1,-1,-1,6,-2,2,2,f,-1,-2,2,3,1,i,-2,7,-2,c,0,2,-1,-1,-2,3,0,e,0,3,-2,3,1,-2,1,1,1,g,-1,-jx,-1;cq,7b,3,-2,-2,-1,-1,-2,0,-3,4,-1,6,0,0,4,-3,2,1,2,3,0,-2,2,-1,-2,-1,4,-2,0,-2,3,5,2,0,3,-8,-1,-5,-4,5,-6;4p,8u,-9,1,4,1,5,-2;0,8z,5,0,-5,-1,0,1;4z,8v,0,-2,3,2,2,-2,-1,-1,2,-2,4,4,0,2,6,-1,2,-1,-1,-2,1,-1,-4,-2,-5,0,-3,-3,-b,-6,-2,-2,-1,-4,3,0,1,-4,3,1,c,-4,5,-1,1,-3,4,-5,3,3,-3,4,7,4,-4,5,2,2,-1,5,8,0,5,-3,4,0,0,-4,4,-2,6,5,6,-7,-1,-1,9,-4,3,-2,1,-3,-9,-4,-d,0,-9,-6,5,3,7,1,2,-1,-2,-1,1,-4,6,0,2,2,1,-2,-b,-5,-1,0,0,2,3,2,-5,-1,-7,-4,1,-3,-7,-1,3,0,-4,0,-2,-4,-1,1,1,-2,-2,-3,-1,4,0,-2,-1,0,1,0,2,-5,-c,-8,3,-9,-1,-4,-2,2,-3,6,-2,2,-2,-1,-3,2,-5,0,0,-2,-2,-1,-8,1,-5,-2,-2,-2,-1,-a,3,-6,4,-3,5,1,2,2,1,3,7,1,-4,-b,8,0,3,-1,-1,-9,5,-4,4,1,5,-2,4,5,3,0,3,3,2,-1,-2,-1,1,-5,1,2,-1,2,3,1,0,1,4,-3,6,-1,6,1,-1,0,0,-1,3,-1,1,-2,3,-1,4,-4,6,0,5,-4,3,-5,-1,-3,4,0,0,-2,1,1,6,-2,1,-2,9,-1,6,-4,3,0,2,-5,-1,-3,-7,-8,-2,-a,-3,-8,-2,-2,-5,-1,-6,-3,-2,-2,-1,-5,-a,-c,-4,-1,-5,2,3,-6,-1,-2,-3,-1,-7,-1,1,-3,-1,-1,-5,0,0,-2,3,-1,-3,-2,-1,-3,-4,-1,0,-2,4,-1,-1,-2,-6,-5,2,-4,-6,-1,0,-2,-8,3,-1,8,3,3,-3,1,2,1,0,4,3,-1,1,4,-2,1,0,-3,-2,1,3,7,-1,5,4,9,3,p,-1,3,-2,2,-9,6,-8,f,-3,2,0,3,3,4,-2,1,0,2,2,4,2,1,4,5,-2,9,-3,1,-2,-2,1,-1,-2,-1,0,2,-5,1,-3,3,0,-1,-1,1,0,2,-4,5,-7,1,-7,4,-4,-1,-e,6,-4,3,0,3,-1,3,-7,5,0,2,-5,5,-4,5,-2,1,1,-4,a,-d,-1,-1,-4,3,-1,3,-5,3,2,2,-3,2,-4,7,-6,3,-8,c,1,a,-1,5,3,0,1,-2,-1,4,-9,4,-1,3,-2,1,-a,a,-q,6,-2,-1,0,-1,-7,-2,2,5,-7,-4,1,-1,-1,-2,-9,-4,-d,-3,f,6,1,3,-a,-1,0,2,-4,1,-4,3,3,3,7,2,-1,1,1,1,-8,-1,-6,2,7,2,6,-1,-b,5,a,4,b,2,14,-5,d,2,2,0,2,1,4,-2,3,1,0,-1,6,1,d,-2,2,-1,-3,-1,b,0,2,-1,2,1,-2,1,2,0,4,1,9,-3,6,1,0,1,2,0,3,-1,0,-1,4,3,-5,2,0,2,3,2,4,-1,3,-3,-2,-1,4,0;3o,92,-1,-1,7,0,2,1,4,-3,1,1,-2,2,4,0,2,-1,2,-3,7,-2,-3,-1,1,-1,-1,0,-7,0,-f,-1,-5,1,-3,2,a,1,-b,0,-1,1,5,1,-7,0,3,2,8,1;47,93,-2,-1,-3,1,5,0;5r,92,-6,-1,-3,2,6,0,3,-1;57,92,1,-1,2,2,5,1,4,-3,-1,-1,6,2,8,-3,4,0,8,-3,2,-2,-4,-1,e,-3,-4,-4,-5,3,-3,0,0,-2,5,-2,2,-2,-1,-2,-8,2,6,-3,-a,2,-8,3,-5,-1,-2,1,1,2,8,0,2,4,-c,5,-5,-1,-e,2,-2,1,2,0,-3,0,0,2,3,3,5,1,-1,-2;4f,94,6,0,-1,-2,3,-1,0,-2,-6,0,-6,2,4,0,-2,2,2,1;hz,92,-7,1,4,1,3,-2;4u,92,-5,-2,-1,3,3,1,8,0,-5,-2;3b,8z,-5,-1,-6,2,4,3,-2,2,f,-1,4,-1,-7,-2,-3,-2;4t,96,-7,0,4,1,3,-1;i2,97,-1,-1,-b,-1,-4,2,4,1,c,-1;4j,99,2,0,-1,-3,-9,1,0,2,8,0;40,98,4,0,-1,-2,-e,-1,3,1,-b,0,4,3,d,-2,-3,2,2,1,3,-2;d7,8x,-c,2,2,3,4,1,-2,1,5,1,-1,1,l,4,6,-1,-l,-4,-6,-4,0,-2,4,-2;4r,9a,6,0,5,-3,g,0,2,-1,-g,-1,-9,1,-3,3,-6,1,5,0;3k,9b,-2,-2,-c,-1,8,3,6,0;bd,9c,-8,-1,2,1,-1,1,4,0,3,-1;4o,9c,-4,0,-1,2,5,-2;4g,9d,-a,0,2,0,-3,2,b,-2;fu,9d,-b,-1,5,3,7,-2,-1,0;b1,9f,6,-1,-5,-1,-4,-3,-2,0,-4,1,1,0,-8,4,g,0;bf,9h,4,-1,-9,-1,-b,2,g,0;cu,9h,-7,-1,-5,1,c,0;fk,9e,-a,0,-8,3,a,2,8,-3,0,-2;56,9f,2,0,-a,-3,-4,1,-2,1,2,1,-7,1,4,2,4,1,b,-4;67,9m,d,-1,-b,-2,4,0,-b,-3,-c,-1,3,-1,-1,0,1,-1,-9,-3,4,0,-5,-2,-i,1,0,1,3,0,-1,2,7,-1,-6,2,6,2,-4,2,a,0,-b,0,-8,3,o,2,m,0;8i,9n,c,-2,-l,-1,h,0,2,-1,-2,-1,e,2,8,-1,-g,-3,5,0,-4,-2,0,-3,2,-1,-6,-1,3,-1,1,-2,-2,0,2,-1,-4,-1,2,0,-1,-1,-5,0,2,-3,-5,1,6,-2,0,-2,-3,0,-4,2,1,-1,-3,-2,8,0,-a,-3,-9,-1,-4,-3,-c,-2,-2,-4,-4,-2,1,-1,-2,-4,-a,2,-6,5,-5,7,2,3,3,0,1,3,-7,-1,0,3,6,-1,-9,2,3,2,-8,6,-k,1,-6,2,9,1,-d,1,g,3,0,1,-5,0,c,3,-1,1,o,1,c,-2,-5,2,7,1,x,1").split(';').map(function(s){var v=s.split(',').map(function(n){return parseInt(n,36)}),x=0,y=0,o=[],i,f;
 for(i=0;i<v.length;i+=2){x+=v[i];y+=v[i+1];o.push([x/2-180,y/2-90])}
 f=[o[0]];for(i=1;i<o.length;i++){var a=o[i-1],b=o[i],n=Math.abs(b[0]-a[0])>180?1:Math.ceil(Math.max(Math.abs(b[0]-a[0]),Math.abs(b[1]-a[1]))/2);for(var k=1;k<=n;k++)f.push([a[0]+(b[0]-a[0])*k/n,a[1]+(b[1]-a[1])*k/n])}
 return f.map(function(p){return vec(p[1],p[0],1)})});
var va=vec(A.lat,A.lon,1),vb=vec(B.lat,B.lon,1),om=Math.acos(va[0]*vb[0]+va[1]*vb[1]+va[2]*vb[2]),arc=[];
for(var k=0;k<=90;k++){var t=k/90,a=Math.sin((1-t)*om)/Math.sin(om),b=Math.sin(t*om)/Math.sin(om),h=1+.32*Math.sin(Math.PI*t);
 var p=[a*va[0]+b*vb[0],a*va[1]+b*vb[1],a*va[2]+b*vb[2]],n=Math.hypot(p[0],p[1],p[2]);arc.push([p[0]/n*h,p[1]/n*h,p[2]/n*h])}
var lo0=0,la0=0,R=0,C=0;
function pr(p){var cl=Math.cos(lo0*rad),sl=Math.sin(lo0*rad),x=p[0]*cl-p[2]*sl,z1=p[0]*sl+p[2]*cl,ca=Math.cos(la0*rad),sa=Math.sin(la0*rad),y=p[1]*ca-z1*sa,z=p[1]*sa+z1*ca;return[C+R*x,C-R*y,z,x,y]}
function vis(q){return q[2]>0||q[3]*q[3]+q[4]*q[4]>1}
function size(){dpr=Math.min(devicePixelRatio||1,2);W=wrap.clientWidth;cv.width=cv.height=Math.round(W*dpr);C=cv.width/2;R=C*.74;if(reduce)draw(6)}
function line(f,w,col){ctx.lineWidth=w*dpr;ctx.strokeStyle=col;ctx.beginPath();var on=false;f(function(q,ok){if(ok){on?ctx.lineTo(q[0],q[1]):ctx.moveTo(q[0],q[1]);on=true}else on=false});ctx.stroke()}
function horizon(a,b){var t=a[2]/(a[2]-b[2]),x=a[3]+(b[3]-a[3])*t,y=a[4]+(b[4]-a[4])*t,m=Math.hypot(x,y)||1;x/=m;y/=m;return[C+R*x,C-R*y,0,x,y]}
function limbArc(path,from,to){var a=Math.atan2(from[1]-C,from[0]-C),b=Math.atan2(to[1]-C,to[0]-C),delta=Math.atan2(Math.sin(b-a),Math.cos(b-a)),steps=Math.max(2,Math.ceil(Math.abs(delta)*R/5));for(var k=1;k<=steps;k++){var angle=a+delta*k/steps;path.push([C+R*Math.cos(angle),C+R*Math.sin(angle)])}}
function landRing(rg){var points=rg.map(pr),n=points.length,front=0,start=-1;for(var j=0;j<n;j++){if(points[j][2]>=0)front++;else if(start<0)start=j}if(!front)return;if(front===n){ctx.moveTo(points[0][0],points[0][1]);for(var j=1;j<n;j++)ctx.lineTo(points[j][0],points[j][1]);ctx.closePath();return}var path=null,entry=null;for(var j=1;j<=n;j++){var a=points[(start+j-1)%n],b=points[(start+j)%n];if(a[2]<0&&b[2]>=0){entry=horizon(a,b);path=[[entry[0],entry[1]],[b[0],b[1]]] }else if(a[2]>=0&&b[2]>=0){if(path)path.push([b[0],b[1]])}else if(a[2]>=0&&b[2]<0&&path){var exit=horizon(a,b);path.push([exit[0],exit[1]]);limbArc(path,exit,entry);ctx.moveTo(path[0][0],path[0][1]);for(var k=1;k<path.length;k++)ctx.lineTo(path[k][0],path[k][1]);ctx.closePath();path=null;entry=null}}}
function draw(T){
 lo0=62+(reduce?0:22*Math.sin(T*.3))+off.lon;la0=30+off.lat;
 ctx.clearRect(0,0,cv.width,cv.height);
 var g;
 ctx.save();ctx.beginPath();ctx.arc(C,C,R,0,7);ctx.clip();var q;
 g=ctx.createRadialGradient(C-R*.18,C-R*.22,R*.08,C,C,R);g.addColorStop(0,'rgba(145,190,232,.025)');g.addColorStop(.56,'rgba(111,162,213,.07)');g.addColorStop(.88,'rgba(57,105,169,.17)');g.addColorStop(1,'rgba(15,38,79,.3)');
 ctx.fillStyle=g;ctx.fillRect(0,0,cv.width,cv.height);

 ctx.beginPath();rings.forEach(landRing);
 g=ctx.createLinearGradient(C-R,C-R,C+R,C+R);g.addColorStop(0,'#c5def2');g.addColorStop(.5,'#83afd0');g.addColorStop(1,'#4d789e');
 ctx.fillStyle=g;ctx.fill('evenodd');ctx.strokeStyle='rgba(235,247,255,.5)';ctx.lineWidth=.8*dpr;ctx.stroke();
 ctx.save();ctx.beginPath();rings.forEach(landRing);ctx.clip('evenodd');
 for(var lat=-30;lat<=60;lat+=30)line(function(e){for(var lon=-180;lon<=180;lon+=3){q=pr(vec(lat,lon,1));e(q,q[2]>0)}},.7,'rgba(246,250,255,.24)');
 for(var lonLine=-120;lonLine<=120;lonLine+=60)line(function(e){for(var latLine=-90;latLine<=90;latLine+=3){q=pr(vec(latLine,lonLine,1));e(q,q[2]>0)}},.7,'rgba(246,250,255,.24)');
 ctx.restore();
 ctx.restore();
 var u=reduce?1:(T*.16)%1.3,tp=Math.min(u,1),ix=Math.round(tp*90);
 line(function(e){arc.forEach(function(p){q=pr(p);e(q,vis(q))})},1.2,'rgba(255,255,255,.28)');
 line(function(e){for(var k=0;k<=ix;k++){q=pr(arc[k]);e(q,vis(q))}},2.8,'#d0ae61');
 [[A,countryLabels.vietnam,22],[B,countryLabels.sweden,-16]].forEach(function(c,n){q=pr(vec(c[0].lat,c[0].lon,1));if(q[2]<=0)return;
  var ph=reduce?0:((T*.9+n*.5)%1.6)/1.6;ctx.strokeStyle='rgba(208,174,97,'+(.7*(1-ph))+')';ctx.lineWidth=2*dpr;ctx.beginPath();ctx.arc(q[0],q[1],(5+16*ph)*dpr,0,7);ctx.stroke();
  ctx.fillStyle='#d0ae61';ctx.strokeStyle='#fff';ctx.lineWidth=2*dpr;ctx.beginPath();ctx.arc(q[0],q[1],5*dpr,0,7);ctx.fill();ctx.stroke();
  ctx.font='600 '+13*dpr+'px "Be Vietnam Pro",sans-serif';ctx.textAlign='center';ctx.lineWidth=4*dpr;ctx.strokeStyle='rgba(8,20,48,.85)';ctx.strokeText(c[1],q[0],q[1]+c[2]*dpr);ctx.fillStyle='#fff';ctx.fillText(c[1],q[0],q[1]+c[2]*dpr)});
 if(!reduce&&u<1){var p0=pr(arc[Math.max(ix-1,0)]),p1=pr(arc[Math.min(ix+1,90)]),pp=pr(arc[ix]);
  if(vis(pp)){var ang=Math.atan2(p1[1]-p0[1],p1[0]-p0[0]);ctx.save();ctx.translate(pp[0],pp[1]);ctx.rotate(ang);ctx.scale(dpr*1.7,dpr*1.7);
   ctx.shadowColor='#d0ae61';ctx.shadowBlur=12*dpr;ctx.fillStyle='#fff';var H=[[12,0],[10,1.3],[5,1.7],[-1,9.8],[-4,9.8],[-3,2],[-8,1.5],[-10.5,4.9],[-12.5,4.9],[-11.5,0]],j;ctx.beginPath();H.forEach(function(p,j){j?ctx.lineTo(p[0],p[1]):ctx.moveTo(p[0],p[1])});for(j=H.length-2;j>0;j--)ctx.lineTo(H[j][0],-H[j][1]);ctx.closePath();ctx.fill();ctx.restore()}}
}
var prev=0;function frame(ts){var T=ts/1000;if(!drag){off.lon*=.985;off.lat*=.985}draw(T);requestAnimationFrame(frame)}
size();addEventListener('resize',size);
wrap.addEventListener('pointerdown',function(e){drag={x:e.clientX,y:e.clientY};wrap.setPointerCapture(e.pointerId)});
wrap.addEventListener('pointermove',function(e){if(!drag)return;off.lon-=(e.clientX-drag.x)*.4;off.lat=Math.max(-35,Math.min(35,off.lat+(e.clientY-drag.y)*.3));drag={x:e.clientX,y:e.clientY};if(reduce)draw(6)});
['pointerup','pointercancel'].forEach(function(n){wrap.addEventListener(n,function(){drag=null})});
if(!reduce)requestAnimationFrame(frame);
})();
(function(){
  var els=document.querySelectorAll('.rv, .pf, .bg-reveal');
  if(!('IntersectionObserver' in window)){els.forEach(function(e){e.classList.add('in')});return;}
  var io=new IntersectionObserver(function(en){
    en.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}});
  },{threshold:.15,rootMargin:'0px 0px -40px 0px'});
  els.forEach(function(e){io.observe(e)});
})();
</script>
</body>
</html>
