<?php
/* Template Name: Lensa Rev (landing) */
if (!defined('ABSPATH')) exit;
$lr_base = plugin_dir_url(__FILE__);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,600..900&family=Instrument+Serif:ital@0;1&family=DM+Mono&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{color-scheme:dark;--bg:#0a0a0b;--panel:#141416;--line:#26262a;--ink:#f3f1ed;--mute:#a4a4aa;--red:#e3141f;--red2:#ff3b44;--hd:Archivo,'Arial Black',sans-serif}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:72px}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 Inter,system-ui,sans-serif;overflow-x:clip}
img{display:block;max-width:100%}
a{color:inherit}
h1,h2,h3{font-family:var(--hd);font-weight:800;font-stretch:125%;line-height:1.04;margin:0;letter-spacing:-.01em}
h2{font-size:clamp(40px,6vw,88px);font-weight:900;text-transform:uppercase;line-height:.92}
h2 em,.se{font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-weight:400;font-stretch:100%;text-transform:none;letter-spacing:0}
h2 em{color:var(--red)}
.mo,.kick{font-family:'DM Mono',ui-monospace,monospace;text-transform:uppercase;letter-spacing:.2em;font-size:13px}
.kick{color:var(--red2);margin:0 0 16px}
h3{font-size:24px}
.wrap{max-width:1320px;margin:0 auto;padding:0 24px}
@media(max-width:480px){.wrap{padding:0 20px}}
section{padding:96px 0}
.lede{color:var(--mute);max-width:60ch;margin:14px 0 0}
button{font:inherit;color:inherit;cursor:pointer}
:focus-visible{outline:2px solid var(--red2);outline-offset:3px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:48px;padding:0 24px;border-radius:999px;border:1px solid var(--line);background:transparent;text-decoration:none;font-weight:600}
.btn.red{background:var(--red);border-color:var(--red);color:#fff}
.btn.red:hover{background:var(--red2)}
.btn:not(.red):hover{border-color:var(--ink)}

/* header */
header{position:fixed;inset:0 0 auto;z-index:20;transition:background .3s}
header.solid{background:rgba(10,10,11,.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
.nav{display:flex;align-items:center;gap:28px;height:68px}
.logo{display:flex;align-items:center;text-decoration:none}
.logo img{height:36px;width:auto}
@media(max-width:480px){.logo img{height:24px}}
.nav nav{display:flex;gap:26px;margin-left:auto}
.nav nav a{text-decoration:none;color:#c9c7c2;font:13px 'DM Mono',ui-monospace,monospace;text-transform:uppercase;letter-spacing:.2em}
.nav nav a:hover{color:var(--ink)}
.nav .btn{min-height:42px;padding:0 18px;white-space:nowrap}
@media(max-width:480px){.nav .btn{padding:0 14px;font-size:14px}}
@media(max-width:760px){.nav nav{display:none}.nav .btn{margin-left:auto}}

/* hero */
.hero{position:relative;min-height:100svh;display:flex;align-items:flex-end;padding:120px 0 64px;overflow:hidden}
@media(max-width:560px){.hero{padding:104px 0 48px}}
.slides{position:absolute;inset:0}
.slides img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:var(--op,50% 50%);opacity:0;transition:opacity 1.4s ease}
.slides img.on{opacity:1;animation:zoom 6.5s ease-out both}
@keyframes zoom{from{transform:scale(1.08)}to{transform:scale(1)}}
.herobar{display:flex;justify-content:space-between;align-items:flex-end;gap:24px 40px;flex-wrap:wrap}
.sctl{display:flex;flex-direction:column;align-items:flex-end;gap:10px;min-width:220px}
.sctl .cap{font:12px 'DM Mono',ui-monospace,monospace;text-transform:uppercase;color:#d9d7d2;letter-spacing:.16em;white-space:nowrap}
.sctl .cap b{color:var(--red);font-weight:600;margin-right:8px}
.sdots{display:flex;gap:6px}
.sdots button{width:44px;height:30px;padding:0;background:none;border:0;cursor:pointer;position:relative}
.sdots button::before,.sdots button::after{content:"";position:absolute;left:0;top:13px;height:3px;border-radius:0}
.sdots button::before{right:0;background:rgba(255,255,255,.28)}
.sdots button::after{width:0;background:#fff}
.sdots button.done::after{width:100%;background:rgba(255,255,255,.6)}
.sdots button.on::after{background:var(--red);animation:fill var(--dur,6s) linear forwards}
.sdots button:focus-visible{outline:2px solid var(--red);outline-offset:2px}
.hero.paused .sdots button.on::after{animation-play-state:paused}
@keyframes fill{from{width:0}to{width:100%}}
@media(max-width:560px){.sctl{align-items:flex-start;min-width:0}}
.hero::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,10,11,.6) 0%,rgba(10,10,11,.1) 30%,rgba(10,10,11,.35) 55%,var(--bg) 100%),linear-gradient(90deg,rgba(10,10,11,.85),rgba(10,10,11,.15) 65%),rgba(10,10,11,.18)}
@media(max-width:560px){.hero::after{background:linear-gradient(180deg,rgba(10,10,11,.62) 0%,rgba(10,10,11,.62) 40%,rgba(10,10,11,.8) 72%,var(--bg) 100%)}}
.hero .wrap{position:relative;z-index:1;width:100%}
.hero h1{font-size:clamp(36px,6.4vw,96px);line-height:.92;font-weight:900;text-transform:uppercase;max-width:none;text-shadow:0 4px 40px rgba(0,0,0,.5)}
.hero h1 b,.hero h1 span{display:block;font-weight:inherit}
.hero h1 span{color:var(--red)}
.hero p{font-family:'Instrument Serif',Georgia,serif;font-style:italic;font-size:clamp(22px,2.2vw,30px);line-height:1.3;max-width:34ch;color:#e6e4df;margin:26px 0 30px}
.hero .rec{font-family:'DM Mono',ui-monospace,monospace;font-style:normal;font-size:13px;letter-spacing:.2em;text-transform:uppercase;color:#d9d7d2;margin:0 0 22px;display:flex;align-items:center;gap:12px;max-width:none;line-height:1.4}
.rec .dot{flex:none;width:10px;height:10px;border-radius:50%;background:var(--red);box-shadow:0 0 14px var(--red);animation:blink 1.6s steps(1) infinite}
@keyframes blink{50%{opacity:.25}}
@media(max-width:560px){.rec .hs{display:none}}
.vf{position:absolute;inset:96px 24px 28px;z-index:1;pointer-events:none}
.vf i{position:absolute;width:34px;height:34px;border:2px solid rgba(243,241,237,.65)}
.vf i:nth-child(1){left:0;top:0;border-right:0;border-bottom:0}.vf i:nth-child(2){right:0;top:0;border-left:0;border-bottom:0}.vf i:nth-child(3){left:0;bottom:0;border-right:0;border-top:0}.vf i:nth-child(4){right:0;bottom:0;border-left:0;border-top:0}
@media(max-width:760px){.vf{display:none}}
.srow{display:flex;align-items:baseline;gap:18px}
.sno{font-family:var(--hd);font-stretch:125%;font-weight:900;font-size:30px;white-space:nowrap}.sno i{font-style:normal;color:rgba(243,241,237,.5)}
.cta{display:flex;flex-wrap:wrap;gap:12px}
.rates{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));margin-top:48px;border-top:1px solid rgba(255,255,255,.18)}
.rates div{padding:16px 16px 0 0}
.rates small{display:block;color:var(--mute);font-size:14px}
.rates strong{font-family:var(--hd);font-stretch:125%;font-size:clamp(22px,2.8vw,32px);font-weight:800}
.rates strong i{font-style:normal;font-size:.55em;color:var(--mute);margin-right:4px}
@media(max-width:860px){.rates{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.rates{grid-template-columns:1fr}.rates div{display:flex;justify-content:space-between;align-items:baseline;padding:10px 0;border-bottom:1px solid rgba(255,255,255,.1)}}

/* ticker */
.tkw{overflow:hidden;margin-top:-44px;padding:22px 0;position:relative;z-index:2}
.ticker{background:var(--red);transform:rotate(-1.6deg);margin:0 -40px;padding:18px 0;overflow:hidden;white-space:nowrap;position:relative;z-index:2}
.tk{display:inline-flex;animation:tk 38s linear infinite;font-family:var(--hd);font-stretch:125%;font-weight:900;text-transform:uppercase;font-size:clamp(24px,2.8vw,38px);color:#0a0a0b;line-height:1.1}
.tk span{padding-right:14px}
.ticker:hover .tk{animation-play-state:paused}
@keyframes tk{from{transform:translateX(0)}to{transform:translateX(-50%)}}
/* approach */
.appr .wrap{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.4fr);gap:64px;align-items:center}
.aps{position:relative;aspect-ratio:4/5;border-radius:4px;overflow:hidden;background:#111}
.aps img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transform:scale(1.07);transition:opacity 1.1s ease,transform 6.5s ease-out}
.aps img.on{opacity:1;transform:scale(1)}
.aps::after{content:"";position:absolute;inset:auto 0 0;height:38%;background:linear-gradient(transparent,rgba(0,0,0,.75));pointer-events:none}
.apc{position:absolute;left:18px;right:18px;bottom:30px;z-index:2;display:flex;justify-content:space-between;align-items:baseline;font-size:11px;letter-spacing:.18em;color:#d7d5d0}
.apc .apn b{color:#fff;font-weight:400}
.apd{position:absolute;left:18px;right:18px;bottom:14px;z-index:2;display:flex;gap:6px}
.apd button{all:unset;cursor:pointer;flex:1;height:3px;background:rgba(255,255,255,.28);position:relative;padding:8px 0;background-clip:content-box}
.apd button[aria-selected=true]{background-color:var(--red)}
.apd button:focus-visible{outline:2px solid var(--red2)}
@media(prefers-reduced-motion:reduce){.aps img{transition:opacity .3s;transform:none}}
.appr .big{font-size:clamp(30px,3.6vw,54px);line-height:1.12;margin:0}
.usp{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:24px;margin-top:44px;padding-top:28px;border-top:1px solid var(--line)}
.usp h3{font-size:20px;font-weight:900;text-transform:uppercase}
.usp p{margin:8px 0 0;color:var(--mute);font-size:15px}
@media(max-width:800px){.appr .wrap{grid-template-columns:1fr;gap:36px}}
/* process */
.steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));margin-top:52px;border-top:1px solid var(--line)}
.steps div{padding:30px 28px 0 0}
.steps b{display:block;font-family:var(--hd);font-stretch:125%;font-weight:900;font-size:72px;line-height:1;color:transparent;-webkit-text-stroke:1.5px var(--red)}
.steps h3{font-family:Inter,sans-serif;font-stretch:100%;font-size:20px;font-weight:600;margin-top:16px}
.steps p{margin:8px 0 0;color:var(--mute);font-size:15px}
/* cta */
.jom{position:relative;overflow:hidden;padding:160px 0 90px}
.jom>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.4}
.jom::before{content:"";position:absolute;inset:0;background:linear-gradient(0deg,var(--bg) 8%,rgba(10,10,11,.35) 70%,var(--bg))}
.jom .wrap{position:relative}
.jom h2{font-size:clamp(56px,9.5vw,150px);line-height:.86}
.jom h2 span{color:var(--red)}
.jrow{display:flex;flex-wrap:wrap;gap:40px;align-items:flex-end;justify-content:space-between;margin-top:48px}
.jrow dl{display:flex;flex-wrap:wrap;gap:24px 48px;margin:0}
.jrow dt{font:12px 'DM Mono',ui-monospace,monospace;letter-spacing:.2em;text-transform:uppercase;color:var(--mute)}
.jrow dd{margin:8px 0 0;font-size:clamp(20px,2vw,28px);font-weight:600}
.jrow dd a{text-decoration:none}.jrow dd a:hover{color:var(--red2)}
.btn.xl{min-height:64px;padding:0 36px;font-size:18px}

/* portfolio */
.klien{padding:96px 0 0}
.khead{display:flex;justify-content:space-between;align-items:end;gap:16px 40px;flex-wrap:wrap;margin-bottom:28px}
.khead h2{font-size:clamp(26px,3.2vw,36px)}
.khead h2 sup{font-family:Inter,sans-serif;font-stretch:100%;font-size:13px;font-weight:600;color:var(--red);vertical-align:top;margin-left:6px;letter-spacing:.04em}
.khead .lede{margin:0;max-width:44ch}
.logos{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:1px;background:var(--line);border:1px solid var(--line);border-radius:14px;overflow:hidden}
.logos li{background:var(--bg);display:grid;place-items:center;height:168px;padding:26px 22px;position:relative;transition:background .3s}
.logos li::after{content:"";position:absolute;left:0;right:0;bottom:0;height:2px;background:var(--red);transform:scaleX(0);transition:transform .35s}
.logos img{width:100%;height:100%;max-width:220px;object-fit:contain;transition:transform .35s}
.logos li:hover{background:var(--panel)}
.logos li:hover::after{transform:scaleX(1)}
.logos li:hover img{transform:scale(1.05)}
.logos .lg{all:unset;box-sizing:border-box;position:absolute;inset:0;display:grid;place-items:center;padding:26px 22px;cursor:pointer}
.logos .lg:focus-visible{outline:2px solid var(--red2);outline-offset:-4px}
.logos .tag{position:absolute;top:12px;right:12px;font-size:11px;font-weight:600;letter-spacing:.02em;color:var(--red2);background:rgba(227,20,31,.1);border:1px solid rgba(227,20,31,.35);padding:4px 9px;border-radius:999px;transition:.3s}
.logos li:hover .tag,.logos .lg:focus-visible .tag{background:var(--red);border-color:var(--red);color:#fff}
@media(max-width:1100px){.logos{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:900px){.logos{grid-template-columns:repeat(2,minmax(0,1fr))}.logos li{height:140px;padding:22px 18px}.logos .lg{padding:22px 18px}.logos .tag{top:8px;right:8px;font-size:10px;padding:3px 8px}}
.pf{padding-bottom:110px}
.pfhead{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px;align-items:end;margin-bottom:34px}
.pfhead .lede{margin:0;justify-self:end;max-width:44ch}
@media(max-width:760px){.pfhead{grid-template-columns:1fr}.pfhead .lede{justify-self:start}}
.tabs{display:flex;flex-wrap:wrap;gap:10px;padding:18px 0;border-block:1px solid var(--line);margin-bottom:28px}
.tabs button{flex:none;background:none;border:1.5px solid #3a3a40;border-radius:999px;padding:0 18px;min-height:44px;font:13px 'DM Mono',ui-monospace,monospace;text-transform:uppercase;letter-spacing:.16em;color:#d9d7d2}
.tabs button sup{font-size:11px;margin-left:4px;color:#6d6d74;font-weight:600}
.tabs button:hover{color:var(--ink);border-color:var(--ink)}
.tabs button[aria-selected=true]{color:#fff;border-color:var(--red);background:var(--red)}
.tabs button[aria-selected=true] sup{color:#fff}
.clbar{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:-8px 0 22px;padding:14px 18px;border:1px solid var(--line);border-left:3px solid var(--red);border-radius:12px;background:var(--panel)}
.clbar p{margin:0;color:var(--mute);font-size:15px}.clbar b{color:var(--ink)}
.clbar button{background:none;border:1px solid var(--line);color:var(--ink);border-radius:999px;padding:9px 16px;min-height:40px;font-weight:600;font-size:14px}
.clbar button:hover{border-color:var(--red)}
.more{display:flex;justify-content:center;margin-top:34px}
.clbar[hidden],.more[hidden]{display:none}
.more button{display:inline-flex;align-items:center;gap:12px;background:none;border:1px solid #3a3a40;color:var(--ink);border-radius:999px;padding:15px 28px;min-height:52px;font-weight:600;font-size:15px;transition:border-color .3s,background .3s}
.more button:hover{border-color:var(--red);background:rgba(227,20,31,.08)}
.more button span{color:var(--mute);font-weight:500}
.more button i{font-style:normal;color:var(--red2);transition:transform .3s}
.more button[aria-expanded=true] i{transform:rotate(180deg)}
.tile.in{animation:tileIn .6s cubic-bezier(.2,.7,.2,1) both}
@keyframes tileIn{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}
@media(prefers-reduced-motion:reduce){.tile.in{animation:none}}
.tile{border-radius:4px}
.proj{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));grid-auto-rows:clamp(170px,17vw,215px);gap:14px}
.tile{position:relative;overflow:hidden;background:var(--panel);cursor:pointer;border:0;padding:0;text-align:left;grid-row:span 2;isolation:isolate}
.tile img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1.1s cubic-bezier(.2,.7,.2,1),filter .6s;filter:brightness(.82) saturate(.9)}
.tile::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 45%,rgba(0,0,0,.85));z-index:1}
.tile .info{position:absolute;left:0;right:0;bottom:0;z-index:2;padding:22px 24px 24px;display:grid;gap:6px}
.tile .cat{justify-self:start;font:11px 'DM Mono',ui-monospace,monospace;text-transform:uppercase;letter-spacing:.18em;color:#fff;background:var(--red);padding:5px 9px}
.tile h3{font-size:clamp(20px,2.1vw,28px)}
.tile .meta{display:flex;flex-wrap:wrap;gap:6px 16px;color:#c9c7c2;font-size:14px}
.tile .meta span+span::before{content:"";display:inline-block;width:4px;height:4px;border-radius:50%;background:#6d6d74;margin-right:16px;vertical-align:middle}
.tile .go{position:absolute;top:18px;right:18px;z-index:2;display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(10,10,11,.7);backdrop-filter:blur(6px);font-size:13px;font-weight:600;opacity:0;transform:translateY(-6px);transition:.35s}
.tile .bar{position:absolute;left:0;bottom:0;height:3px;width:0;background:var(--red);z-index:3;transition:width .6s cubic-bezier(.2,.7,.2,1)}
.tile:hover img,.tile:focus-visible img{transform:scale(1.04);filter:brightness(.95) saturate(1.05)}
.tile:hover .go,.tile:focus-visible .go{opacity:1;transform:none}
.tile:hover .bar,.tile:focus-visible .bar{width:100%}
@media(hover:none){.tile .go{opacity:1;transform:none}}
@media(max-width:760px){.proj{grid-template-columns:1fr;grid-auto-rows:auto}.tile{grid-column:auto!important;grid-row:auto;aspect-ratio:4/5}.tile.wide{aspect-ratio:4/3}}

/* lightbox */
dialog{border:0;padding:0;margin:0;inset:0;background:#060607;max-width:100vw;max-height:100dvh;width:100vw;height:100dvh;color:var(--ink);overflow:hidden}
dialog::backdrop{background:rgba(6,6,7,.97)}
.lb{width:100%;height:100dvh;display:grid;grid-template-rows:auto minmax(0,1fr) auto;gap:14px;padding:16px 20px 18px}
.lbtop{display:flex;align-items:center;gap:16px}
.lbtop div{flex:1}
.lbtop small{color:var(--red2);font-weight:600;font-size:13px}
.lbtop h3{font-size:20px}
.lbtop span{color:var(--mute);font-size:14px;font-variant-numeric:tabular-nums}
.stage{position:relative;display:grid;place-items:center;min-height:0}
.stage img{max-width:100%;max-height:calc(100dvh - 190px);object-fit:contain}
.lb button{width:48px;height:48px;border-radius:50%;border:1px solid #333;background:rgba(20,20,22,.85);font-size:22px;line-height:1;flex:none}
.stage .p,.stage .n{position:absolute;top:50%;margin-top:-24px}.stage .p{left:0}.stage .n{right:0}
.thumbs{display:flex;gap:8px;justify-content:center;overflow-x:auto;scroll-snap-type:x mandatory}
.thumbs{min-height:62px}.thumbs[hidden]{display:none}
.thumbs button{position:relative;width:84px;height:58px;border-radius:0;padding:0;overflow:hidden;opacity:.45;border:2px solid transparent;scroll-snap-align:center;background:none}
.thumbs button img{width:100%;height:100%;object-fit:cover}
.thumbs button[aria-current=true]{opacity:1;border-color:var(--red)}

/* services */
.svc{background:#111113;border-block:1px solid var(--line)}
.cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
@media(max-width:1100px){.cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.cards{grid-template-columns:1fr}}
.card{position:relative;background:var(--bg);border:1px solid var(--line);border-radius:4px;padding:22px;display:flex;flex-direction:column;gap:14px}
.card.hot{border-color:var(--red);box-shadow:0 0 0 1px var(--red) inset,0 18px 40px -24px rgba(227,20,31,.6)}
.card .badge{position:absolute;top:-11px;left:22px;background:var(--red);color:#fff;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:4px 10px;border-radius:999px}
.card .grp{font:11px 'DM Mono',ui-monospace,monospace;letter-spacing:.2em;text-transform:uppercase;color:var(--red2)}
.card h3{font-size:22px;margin-top:-6px;font-weight:900;text-transform:uppercase}
.card .price{font-family:var(--hd);font-stretch:125%;font-size:40px;font-weight:800;line-height:1}
.card .slot{display:flex;gap:8px;align-items:baseline;font-size:14px;color:var(--mute);padding:10px 12px;border-radius:8px;background:var(--panel)}
.card .slot b{color:var(--ink);font-weight:600}
.card ul{margin:0;padding:0;list-style:none;font-size:15px}
.card li{padding:7px 0 7px 24px;border-top:1px solid var(--line);position:relative}
.card li::before{content:"";position:absolute;left:2px;top:13px;width:10px;height:5px;border-left:2px solid var(--red2);border-bottom:2px solid var(--red2);transform:rotate(-45deg)}
.card .add{font-size:14px;font-weight:600;color:var(--ink);border:1px dashed #3a3a40;border-radius:8px;padding:8px 12px}
.card .add span{color:var(--mute);font-weight:500}
.card .inc{font-size:13px;color:var(--mute);margin:0}
.card p{margin:0}
.card .btn{margin-top:auto;align-self:stretch}
.svc .cards{margin-top:32px}
.card.custom{background:linear-gradient(160deg,#1c0d0f,var(--bg) 70%);border-style:dashed;justify-content:center}
.card.custom h3{font-size:26px;margin:0}
.card.custom p{color:var(--mute)}

/* price list */
.svwrap{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.6fr);gap:56px;align-items:start}
@media(max-width:900px){.svwrap{grid-template-columns:1fr;gap:28px}}
.svhead h2{font-size:clamp(40px,5vw,76px)}
.svhead .dep{color:#d7d5d0;font-size:15px;margin:18px 0 0;padding-top:18px;border-top:1px solid var(--line)}
.svhead .dep b{color:var(--red2)}.svhead .dep span{color:var(--mute)}
.svc .cards{display:block;margin:0}
.pk{border-bottom:1px solid var(--line)}
.pk:first-child{border-top:1px solid var(--line)}
.pkh{all:unset;box-sizing:border-box;cursor:pointer;width:100%;display:flex;align-items:baseline;gap:12px;padding:22px 4px;min-height:44px}
.pkh:focus-visible{outline:2px solid var(--red2);outline-offset:2px}
.pkn{font-family:var(--hd);font-stretch:125%;font-weight:900;text-transform:uppercase;font-size:clamp(17px,2vw,26px);line-height:1.1;transition:color .25s}
.pks{font:11px 'DM Mono',ui-monospace,monospace;letter-spacing:.18em;text-transform:uppercase;color:var(--mute);white-space:nowrap}
.pkh .lead{flex:1;min-width:16px;border-bottom:1px dotted #4a4a52;transform:translateY(-5px)}
.pkp{font-family:var(--hd);font-stretch:125%;font-weight:800;color:var(--red2);font-size:clamp(18px,1.9vw,26px);white-space:nowrap}
.pkh i{font-style:normal;flex:none;width:30px;height:30px;border-radius:50%;border:1px solid #3a3a40;display:grid;place-items:center;font-size:18px;line-height:1;align-self:center;transition:transform .3s,background .3s,border-color .3s}
.pkh:hover .pkn{color:var(--red2)}
.pkh[aria-expanded=true] i{transform:rotate(45deg);background:var(--red);border-color:var(--red)}
.pkhot{font:10px 'DM Mono',ui-monospace,monospace;letter-spacing:.14em;text-transform:uppercase;background:var(--red);color:#fff;padding:4px 8px;white-space:nowrap;align-self:center}
.pkb{padding:4px 4px 28px;display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:20px 40px;animation:pkIn .35s ease both}
.pkb[hidden]{display:none}
@keyframes pkIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
.pkb ul{margin:0;padding:0;list-style:none;columns:2;column-gap:24px;font-size:15px}
.pkb li{padding:6px 0 6px 22px;position:relative;break-inside:avoid}
.pkb li::before{content:"";position:absolute;left:2px;top:12px;width:10px;height:5px;border-left:2px solid var(--red2);border-bottom:2px solid var(--red2);transform:rotate(-45deg)}
.pkb .side{display:grid;gap:12px;align-content:start}
.pkb .meta{display:flex;flex-wrap:wrap;gap:8px}
.pkb .meta span{font:11px 'DM Mono',ui-monospace,monospace;letter-spacing:.14em;text-transform:uppercase;border:1px solid #3a3a40;padding:7px 10px;color:#d7d5d0}
.pkb .meta b{color:var(--ink);font-weight:400}
.pkb .inc{font-size:13px;color:var(--mute);margin:0}
.pkb .btn{justify-self:start}
@media(max-width:640px){.pkh{display:grid;grid-template-columns:minmax(0,1fr) auto auto;column-gap:12px;row-gap:6px;align-items:center}.pkh .pkn{grid-area:1/1;font-size:16px}.pkh .pkp{grid-area:1/2}.pkh i{grid-area:1/3}.pkh .lead{display:none}.pkh .pkhot{grid-area:2/1;justify-self:start}.pkh .pks{grid-column:1/-1}.pkb{grid-template-columns:1fr}.pkb ul{columns:1}}
.pkcustom{margin-top:22px;padding:18px 20px;border:1px dashed #3a3a40;display:flex;flex-wrap:wrap;gap:12px 24px;align-items:center;justify-content:space-between;color:var(--mute);font-size:15px}
.pkcustom b{color:var(--ink)}

/* booking */
.book{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);gap:22px;align-items:start}
@media(max-width:900px){.book{grid-template-columns:1fr}}
.pane{background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:22px}
.step{font-size:14px;color:var(--mute);font-weight:600;margin:0 0 10px}
.step b{color:var(--red2)}
.types{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:8px;margin-bottom:24px}
.types button{min-height:64px;border-radius:8px;border:1px solid var(--line);background:var(--bg);text-align:left;padding:10px 12px;line-height:1.25}
.types button span{display:block;font-size:13px;color:var(--mute)}
.types button[aria-pressed=true]{border-color:var(--red);box-shadow:inset 0 0 0 1px var(--red);background:#1c0d0f}
@media(max-width:480px){.types{grid-template-columns:1fr}}
.mhead{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
.mhead h3{font-size:22px}
.mhead button{width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:var(--bg);font-size:18px}
.mhead button:disabled{opacity:.3;cursor:default}
.cal{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:5px}
.cal .dw{font-size:12px;color:var(--mute);text-align:center;padding:4px 0;font-weight:600}
.cal button{aspect-ratio:1;min-height:40px;border-radius:8px;border:1px solid var(--line);background:var(--bg);font-weight:600;font-size:15px;position:relative;padding:0}
.cal button:hover:not(:disabled){border-color:var(--ink)}
.cal button:disabled{cursor:not-allowed;color:#4a4a50;background:transparent;border-color:transparent}
.cal button.full{color:#6b6b72;text-decoration:line-through;text-decoration-color:var(--red)}
.cal button.half::after{content:"";position:absolute;left:50%;bottom:5px;width:5px;height:5px;margin-left:-2.5px;border-radius:50%;background:#f0a020}
.cal button.today{border-color:#555}
.cal button.sel{background:var(--red);border-color:var(--red);color:#fff}
.legend{display:flex;flex-wrap:wrap;gap:16px;font-size:13px;color:var(--mute);margin-top:14px}
.legend i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px;vertical-align:-1px}
.slots{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:8px;margin-top:18px}
.slots button{min-height:56px;padding:8px 10px;border-radius:8px;border:1px solid var(--line);background:var(--bg);font-weight:600}
.slots button span{display:block;font-size:12px;color:var(--mute);font-weight:500}
.slots button[aria-pressed=true]{border-color:var(--red);box-shadow:inset 0 0 0 1px var(--red);background:#1c0d0f}
.slots button:disabled{opacity:.35;cursor:not-allowed;text-decoration:line-through}
form{display:grid;gap:14px}
label{display:grid;gap:6px;font-size:14px;font-weight:600;color:#d7d5d0}
input,select,textarea{font:16px/1.4 Inter,sans-serif;color:var(--ink);background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:12px;min-height:48px;width:100%}
textarea{min-height:84px;resize:vertical}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--red2)}
.sum{border:1px dashed #3a3a40;border-radius:10px;padding:14px 16px;display:grid;gap:4px;font-size:15px}
.sum div{display:flex;justify-content:space-between;gap:10px}
.sum span{color:var(--mute)}
.warn{background:#2a1a08;border:1px solid #5a3a10;color:#f3c98a;border-radius:8px;padding:10px 12px;font-size:14px}
.err{color:var(--red2);font-size:14px;min-height:1em;margin:0}
.trip{display:grid;gap:12px;border:1px solid #5a3a10;background:linear-gradient(180deg,#1f1408,var(--bg));border-radius:10px;padding:14px}
.trip[hidden]{display:none}
.trip .warn{margin:0}
.kmq{display:flex;flex-wrap:wrap;gap:6px}
.kmq button{min-height:36px;padding:0 12px;border-radius:999px;border:1px solid var(--line);background:var(--bg);font-size:13px;font-weight:600;color:var(--mute)}
.kmq button:hover{color:var(--ink);border-color:#555}
.kmq button[aria-pressed=true]{color:#fff;border-color:var(--red);background:#1c0d0f}
.calc{display:grid;gap:6px;font-size:15px}
.calc div{display:flex;justify-content:space-between;gap:10px}
.calc span{color:var(--mute)}
.calc .tot{border-top:1px solid var(--line);padding-top:10px;margin-top:4px;align-items:baseline}
.calc .tot b{font-family:var(--hd);font-stretch:125%;font-size:clamp(20px,6.4vw,28px);white-space:nowrap;font-weight:800;color:var(--red2)}
.calc .hint{color:var(--mute);font-size:14px}
.trip .note{margin:0;font-size:13px}
.done{text-align:center;padding:28px 10px}
.done .tick{width:64px;height:64px;border-radius:50%;background:var(--red);display:grid;place-items:center;margin:0 auto 16px;font-size:30px;color:#fff}
.done code{font-family:var(--hd);font-stretch:125%;font-size:28px;color:var(--red2);display:block;margin:8px 0}
.note{font-size:13px;color:var(--mute);margin:14px 0 0}

/* area */
.area{position:relative;overflow:hidden}
.area>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.28}
.area::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,var(--bg) 25%,rgba(10,10,11,.4))}
.area .wrap{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:40px;align-items:center}
@media(max-width:800px){.area .wrap{grid-template-columns:1fr}}
.zones{display:grid;gap:12px}
.zones div{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:18px 20px;border-radius:10px;background:rgba(20,20,22,.85);border:1px solid var(--line)}
.zones strong{font-family:var(--hd);font-stretch:125%;font-size:22px;font-weight:900;text-transform:uppercase}
.zones span{color:var(--mute);font-size:14px;text-align:right}
.zones .on{border-color:var(--red)}
.zones .on span{color:var(--red2);font-weight:600}

footer{border-top:1px solid var(--line);padding:40px 0;color:var(--mute);font-size:14px}
footer .wrap{display:flex;flex-wrap:wrap;justify-content:space-between;gap:20px;align-items:center}
footer .soc{display:flex;flex-wrap:wrap;gap:10px 22px}
footer .soc a{color:var(--ink);font-weight:600;text-decoration:none;border-bottom:1px solid var(--red)}
footer .soc a:hover{color:var(--red2)}
@media(prefers-reduced-motion:reduce){.tk{transform:none}*{animation:none!important;transition:none!important}html{scroll-behavior:auto}}

/* wordpress */
html{margin-top:0!important}
.admin-bar header#top{top:32px}
@media(max-width:782px){.admin-bar header#top{top:46px}}
.amelia-box{min-height:420px}
.amelia-box.amelia-pop{min-height:0}
/* Amelia form: dark + red. Amelia sets these colours inline on many elements; !important wins over inline. */
.amelia-box,.amelia-box *,.am-dialog-popup,.am-dialog-popup *,.el-popper,.el-popper *{--am-c-primary:#e3141f!important;--am-c-primary-op10:rgba(227,20,31,.14)!important;--am-c-success:#2fbf71!important;--am-c-success-op10:rgba(47,191,113,.12)!important;--am-c-success-op20:rgba(47,191,113,.2)!important;--am-c-error:#ff5a63!important;--am-c-warning:#f0a020!important;--am-c-main-bgr:#141416!important;--am-c-main-heading-text:#f3f1ed!important;--am-c-main-heading-text-op15:rgba(243,241,237,.1)!important;--am-c-main-text:#d7d5d0!important;--am-c-main-text-op15:rgba(243,241,237,.1)!important;--am-c-sb-bgr:#0a0a0b!important;--am-c-sb-text:#f3f1ed!important;--am-c-sb-text-op5:rgba(243,241,237,.05)!important;--am-c-sb-text-op10:rgba(243,241,237,.1)!important;--am-c-sb-text-op60:rgba(243,241,237,.6)!important;--am-c-inp-bgr:#0a0a0b!important;--am-c-inp-border:#34343a!important;--am-c-inp-text:#f3f1ed!important;--am-c-inp-placeholder:#8a8a92!important;--am-c-drop-bgr:#1b1b1e!important;--am-c-drop-text:#f3f1ed!important;--am-c-select-bgr:#0a0a0b!important;--am-c-select-border:#34343a!important;--am-c-select-placeholder:#8a8a92!important;--am-c-select-shadow:transparent!important;--am-c-select-text:#f3f1ed!important;--am-c-select-text-op03:rgba(243,241,237,.03)!important;--am-c-select-text-op06:rgba(243,241,237,.06)!important;--am-c-select-text-op40:rgba(243,241,237,.4)!important;--am-c-select-text-op50:rgba(243,241,237,.5)!important;--am-c-select-text-op60:rgba(243,241,237,.6)!important;--am-c-option-bgr:#1b1b1e!important;--am-c-option-border:#1b1b1e!important;--am-c-option-hover:rgba(243,241,237,.08)!important;--am-c-option-selected:#ff3b44!important;--am-c-option-selected-op10:rgba(227,20,31,.16)!important;--am-c-option-text:#f3f1ed!important;--am-c-option-text-op15:rgba(243,241,237,.15)!important;--am-c-option-text-op50:rgba(243,241,237,.5)!important;--am-c-option-text-op65:rgba(243,241,237,.65)!important;--am-c-option-img-bgr:#e3141f!important;--am-c-option-img-text:#fff!important;--am-c-cal-selected:#e3141f!important;--am-c-cal-selected-op80:rgba(227,20,31,.8)!important;--am-c-cal-selected-text:#fff!important;--am-c-cal-disabled:rgba(243,241,237,.02)!important;--am-c-cal-disabled-op10:rgba(243,241,237,.05)!important;--am-c-cal-disabled-op60:rgba(243,241,237,.25)!important;--am-c-cal-disabled-text:#55555c!important;--am-c-cal-waiting:rgba(243,241,237,.04)!important;--am-c-cal-waiting-op40:rgba(243,241,237,.4)!important;--am-c-cal-waiting-text:#d7d5d0!important;--am-c-advsc-bgr-op10:rgba(243,241,237,.08)!important;--am-c-advsc-switch-active-bgr:#2a2a2f!important;--am-c-advsc-switch-bgr:rgba(243,241,237,.06)!important;--am-c-ps-text:#d7d5d0!important;--am-c-ps-text-op06:rgba(243,241,237,.06)!important;--am-c-ps-text-op20:rgba(243,241,237,.2)!important;--am-c-ps-text-op60:rgba(243,241,237,.6)!important;--am-c-spb-bgr:#1b1b1e!important;--am-c-spb-text:#f3f1ed!important;--am-c-spb-text-op10:rgba(243,241,237,.1)!important;--am-c-skeleton-op20:rgba(243,241,237,.08)!important;--am-c-skeleton-op60:rgba(243,241,237,.2)!important;--am-c-skeleton-sb-op20:rgba(243,241,237,.08)!important;--am-c-skeleton-sb-op60:rgba(243,241,237,.2)!important;--am-c-btn-prim:#e3141f!important;--am-c-btn-prim-text:#fff!important;--am-c-btn-sec:#2a2a2f!important;--am-c-btn-sec-text:#fff!important;--am-c-cal-init:#e3141f!important;--am-c-cal-init-text:#ff6b72!important;--am-c-cal-init-op10:rgba(227,20,31,0.1)!important;--am-c-cal-init-op20:rgba(227,20,31,0.18)!important;--am-c-cal-init-op30:rgba(227,20,31,0.3)!important;--am-c-cal-init-op60:rgba(227,20,31,0.6)!important;--am-c-cal-init-op80:rgba(227,20,31,0.8)!important;--am-c-cal-low:#e3141f!important;--am-c-cal-low-text:#ff6b72!important;--am-c-cal-low-op10:rgba(227,20,31,0.1)!important;--am-c-cal-low-op20:rgba(227,20,31,0.18)!important;--am-c-cal-low-op30:rgba(227,20,31,0.3)!important;--am-c-cal-low-op60:rgba(227,20,31,0.6)!important;--am-c-cal-low-op80:rgba(227,20,31,0.8)!important;--am-c-cal-high:#e3141f!important;--am-c-cal-high-text:#ff6b72!important;--am-c-cal-high-op10:rgba(227,20,31,0.1)!important;--am-c-cal-high-op20:rgba(227,20,31,0.18)!important;--am-c-cal-high-op30:rgba(227,20,31,0.3)!important;--am-c-cal-high-op60:rgba(227,20,31,0.6)!important;--am-c-cal-high-op80:rgba(227,20,31,0.8)!important}
.amelia-box .am-fs__wrapper,.am-dialog-popup .am-fs__wrapper{--am-font-family:Inter,system-ui,sans-serif!important;--am-mw-main:880px!important;border:1px solid var(--line);box-shadow:none!important}
.amelia-box .am-fs__main,.amelia-box .am-fs__ps,.am-dialog-popup .am-fs__main,.am-dialog-popup .am-fs__ps{--am-c-scroll-op30:rgba(227,20,31,.35)!important;--am-c-scroll-op10:rgba(227,20,31,.1)!important}
.amelia-box .am-button,.am-dialog-popup .am-button{--am-c-btn-first:#e3141f!important;--am-c-btn-first-op20:rgba(227,20,31,.15)!important;--am-c-btn-first-op30:rgba(227,20,31,.3)!important;--am-c-btn-first-op80:rgba(227,20,31,.8)!important;--am-c-btn-second:#fff!important}
.amelia-box .am-button--secondary,.am-dialog-popup .am-button--secondary{--am-c-btn-first:#3a3a40!important;--am-c-btn-first-op20:rgba(243,241,237,.08)!important;--am-c-btn-first-op30:rgba(243,241,237,.2)!important;--am-c-btn-first-op80:rgba(243,241,237,.5)!important}
.amelia-box .am-fs-sb,.am-dialog-popup .am-fs-sb{border-right:1px solid var(--line)}
.amelia-box,.amelia-box *,.am-dialog-popup,.am-dialog-popup *,.el-popper,.el-popper *{--am-c-pay-text:#d7d5d0!important;--am-c-pay-primary:#e3141f!important;--am-c-pay-success:#2fbf71!important;--am-c-pay-border:#34343a!important;--am-c-pay-text-op03:rgba(243,241,237,.03)!important;--am-c-pay-text-op05:rgba(243,241,237,.05)!important;--am-c-pay-text-op20:rgba(243,241,237,.20)!important;--am-c-pay-text-op30:rgba(243,241,237,.30)!important;--am-c-pay-text-op60:rgba(243,241,237,.60)!important;--am-c-pay-text-op70:rgba(243,241,237,.70)!important;--am-c-extras-text:#d7d5d0!important;--am-c-extras-text-op80:rgba(243,241,237,.8)!important;--am-c-ext-text-op60:rgba(243,241,237,.6)!important;--am-c-extras-price:#ff3b44!important;--am-c-extras-price-op10:rgba(227,20,31,.14)!important;--am-c-extras-primary:#e3141f!important;--am-c-checkbox-bgr:#0a0a0b!important;--am-c-checkbox-bgr-checked:#e3141f!important;--am-c-checkbox-border:#4a4a52!important;--am-c-checkbox-border-focused:#e3141f!important;--am-c-checkbox-border-disabled:#2a2a2e!important;--am-c-checkbox-text:#d7d5d0!important;--am-c-checkbox-text-op60:rgba(243,241,237,.6)!important;--am-c-checkbox-inp-text:#d7d5d0!important;--am-c-checkbox-label-disabled:rgba(243,241,237,.35)!important;--am-c-checkbox-btn-op60:rgba(227,20,31,.6)!important;--am-c-checkbox-btn-op80:rgba(227,20,31,.8)!important;--am-c-checkbox-btn-dsb-op60:rgba(243,241,237,.2)!important;--am-c-radio-bgr:#0a0a0b!important;--am-c-radio-border:#4a4a52!important;--am-c-radio-text:#d7d5d0!important;--am-c-radio-label:#d7d5d0!important;--am-c-radio-inp-text:#d7d5d0!important;--am-c-radio-hover-bgr:rgba(227,20,31,.1)!important;--am-c-inp-number-bgr:#0a0a0b!important;--am-c-inp-number-border:#34343a!important;--am-c-inp-number-text:#f3f1ed!important;--am-c-inp-number-placeholder:rgba(243,241,237,.4)!important;--am-c-collapse-border:#34343a!important;--am-c-collapse-text:#d7d5d0!important;--am-c-collapse-text-op10:rgba(243,241,237,.1)!important;--am-c-collapse-text-op80:rgba(243,241,237,.8)!important;--am-c-coupon-primary:#e3141f!important;--am-c-coupon-primary-op10:rgba(227,20,31,.12)!important;--am-c-coupon-primary-op40:rgba(227,20,31,.4)!important;--am-c-congrats-heading-text:#f3f1ed!important;--am-c-congrats-heading-text-op40:rgba(243,241,237,.4)!important;--am-c-congrats-primary:#e3141f!important;--am-c-congrats-text:#d7d5d0!important;--am-c-congrats-text-op30:rgba(243,241,237,.3)!important;--am-c-congrats-text-op40:rgba(243,241,237,.4)!important;--am-c-ss-item-name:#f3f1ed!important;--am-c-ss-item-price:#ff3b44!important;--am-c-phone-bgr:#0a0a0b!important;--am-c-phone-border:#34343a!important;--am-c-phone-text:#f3f1ed!important;--am-c-phone-input:#f3f1ed!important;--am-c-phone-hover:#1b1b1e!important;--am-c-phone-primary:#e3141f!important;--am-c-ph-inp-bgr:#0a0a0b!important;--am-c-ph-inp-border:#34343a!important;--am-c-ph-inp-text:#f3f1ed!important;--am-c-ph-inp-placeholder:rgba(243,241,237,.4)!important;--am-c-alert-text:#f3f1ed!important}
.amelia-box .am-fs__payments .am-amount,.amelia-box [class*="payments"] .am-amount,.am-dialog-popup .am-fs__payments .am-amount,.am-dialog-popup [class*="payments"] .am-amount{color:#f3f1ed!important}
.amelia-box [class*="deposit"] .am-amount,.amelia-box [class*="payments-app-info-deposit"] span:last-child,.am-dialog-popup [class*="deposit"] .am-amount,.am-dialog-popup [class*="payments-app-info-deposit"] span:last-child{color:#ff3b44!important}
.amelia-box [class*="payments"] p,.amelia-box [class*="payments"] span:not(.am-amount),.amelia-box [class*="payments"] li,.am-dialog-popup [class*="payments"] p,.am-dialog-popup [class*="payments"] span:not(.am-amount),.am-dialog-popup [class*="payments"] li{color:#d7d5d0}
.amelia-box [class*="payments"] [class*="heading"],.amelia-box [class*="payments"] [class*="title"],.am-dialog-popup [class*="payments"] [class*="heading"],.am-dialog-popup [class*="payments"] [class*="title"]{color:#f3f1ed!important}
.amelia-box [class*="payments-service"],.amelia-box [class*="payments-app-info"],.am-dialog-popup [class*="payments-service"],.am-dialog-popup [class*="payments-app-info"]{border-color:rgba(243,241,237,.12)!important}
.book-note{display:flex;flex-wrap:wrap;gap:10px 24px;margin:18px 0;padding:0;list-style:none;color:var(--mute);font-size:14px}
.book-note li::before{content:"✓ ";color:var(--red2);font-weight:700}
.area .tripbox{margin-top:16px}
.area .tripbox h3{font-size:20px;margin:0}
.am-dialog-popup .el-dialog{background:#141416!important;border:1px solid #2a2a2f;--el-dialog-bg-color:#141416}
.am-dialog-popup .am-fs__wrapper{--am-font-family:Inter,system-ui,sans-serif!important;box-shadow:none!important}
</style>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="top">
  <div class="wrap nav">
    <a class="logo" href="#home"><img src="<?php echo esc_url($lr_base); ?>img/logo.png" alt="Lensa Rev, moments in motion" width="252" height="36"></a>
    <nav>
      <a href="#portfolio">Portfolio</a>
      <a href="#servis">Servis</a>
      <a href="#proses">Cara tempah</a>
      <a href="#hubungi">Hubungi</a>
    </nav>
    <a class="btn red" href="#tempah">Tempah tarikh</a>
  </div>
</header>
<section class="hero" id="home">
  <div class="slides" id="slides">
    <img class="on" src="<?php echo esc_url($lr_base); ?>img/hero-merah.jpg" alt="Dua kereta sport merah memecut di litar waktu malam" data-cat="Event kereta" data-t="Club Parade" style="--op:60% 50%" fetchpriority="high">
    <img src="<?php echo esc_url($lr_base); ?>img/hs-sanding.jpg" alt="Pengantin berbaju kuning di pelamin putih bawah candelier" data-cat="Wedding" data-t="Sanding baju kuning" style="--op:62% 45%" decoding="async">
    <img src="<?php echo esc_url($lr_base); ?>img/hs-pinksaga.jpg" alt="Saga pink hood karbon di parking bertingkat" data-cat="Event kereta" data-t="Saga pink, sesi street" style="--op:38% 60%" decoding="async">
    <img src="<?php echo esc_url($lr_base); ?>img/hs-idham.jpg" alt="Pengantin berpusing bawah pokok" data-cat="Wedding" data-t="Wedding tepi tasik" decoding="async">
    <img src="<?php echo esc_url($lr_base); ?>img/hs-jazz.jpg" alt="Pemandangan atas car meet di litar" data-cat="Event kereta" data-t="Jazz x City Meet" decoding="async">
    <img src="<?php echo esc_url($lr_base); ?>img/hs-wanie.jpg" alt="Keluarga tersenyum melihat pengantin" data-cat="Wedding" data-t="Nikah serba putih" style="--op:50% 35%" decoding="async">
    <img src="<?php echo esc_url($lr_base); ?>img/hs-raya.jpg" alt="Geng berbaju Melayu buat pose senyap" data-cat="Raya" data-t="Potret Raya geng" style="--op:50% 30%" decoding="async">
  </div>
  <div class="vf" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
  <div class="wrap">
    <p class="rec"><span class="dot" aria-hidden="true"></span>REC · Cam A · FR <span id="sfr">01</span><span class="hs"> · Selangor &amp; KL</span></p>
    <h1><b>Enjin meraung.</b> <b>Topi dilontar.</b> <span>Akad dilafaz.</span></h1>
    <p>Dari ngauman ekzos di litar sampai air mata masa akad — setiap saat dirakam dengan rasa sinematik.</p>
    <div class="herobar">
      <div class="cta">
        <a class="btn red" href="#tempah">Semak tarikh kosong</a>
        <a class="btn" href="#portfolio">Tengok portfolio</a>
      </div>
      <div class="sctl" aria-label="Slide gambar latar">
        <div class="srow"><span class="sno" id="sno"><span>01</span><i> / 07</i></span><span class="cap" id="scap" aria-live="polite"><b>Event kereta</b>Club Parade</span></div>
        <div class="sdots" id="sdots"></div>
      </div>
    </div>
  </div>
</section>
<div class="tkw"><div class="ticker" aria-hidden="true"><div class="tk"><span>Event kereta ✦ Pre-convo ✦ Wedding ✦ Tunang ✦ Raya ✦ Car meet ✦ Nikah ✦ Event kereta ✦ Pre-convo ✦ Wedding ✦ Tunang ✦ Raya ✦ Car meet ✦ Nikah ✦ </span><span>Event kereta ✦ Pre-convo ✦ Wedding ✦ Tunang ✦ Raya ✦ Car meet ✦ Nikah ✦ Event kereta ✦ Pre-convo ✦ Wedding ✦ Tunang ✦ Raya ✦ Car meet ✦ Nikah ✦ </span></div></div></div>
<section class="klien" id="klien" aria-labelledby="klien-h">
  <div class="wrap">
    <div class="khead">
      <div><p class="kick">Dipercayai oleh event</p><h2 id="klien-h">Our Clients<sup>05</sup></h2></div>
      <p class="lede">Penganjur event kereta yang dah percayakan Lensa Rev untuk rakam hari besar mereka. Klik logo yang bertanda untuk tengok album dia.</p>
    </div>
    <ul class="logos">
      <li><button class="lg" type="button" data-cl="jazz" aria-label="Jazz x City: tengok album"><img src="<?php echo esc_url($lr_base); ?>img/klien/jazz-x-city.webp" alt="Jazz x City" width="640" height="261" loading="lazy"><span class="tag" data-n></span></button></li>
      <li><img src="<?php echo esc_url($lr_base); ?>img/klien/perodua-vs-proton.webp" alt="Perodua vs Proton Day Vol 4" width="640" height="300" loading="lazy"></li>
      <li><button class="lg" type="button" data-cl="saga" aria-label="Official Saga Day Vol 4: tengok album"><img src="<?php echo esc_url($lr_base); ?>img/klien/saga-day.webp" alt="Official Saga Day Vol 4" width="640" height="234" loading="lazy"><span class="tag" data-n></span></button></li>
      <li><button class="lg" type="button" data-cl="bezza" aria-label="Official Bezza Day 4.0: tengok album"><img src="<?php echo esc_url($lr_base); ?>img/klien/bezza-day.webp" alt="Official Bezza Day 4.0" width="640" height="304" loading="lazy"><span class="tag" data-n></span></button></li>
      <li><button class="lg" type="button" data-cl="ativa" aria-label="Ativa Day: tengok album"><img src="<?php echo esc_url($lr_base); ?>img/klien/ativa-day.webp" alt="Ativa Day" width="640" height="264" loading="lazy"><span class="tag" data-n></span></button></li>
      <li><button class="lg" type="button" data-cl="carsmix" aria-label="Carsmix: tengok album"><img src="<?php echo esc_url($lr_base); ?>img/klien/carsmix.webp" alt="Carsmix" width="640" height="127" loading="lazy"><span class="tag" data-n></span></button></li>
    </ul>
  </div>
</section>
<section id="portfolio" class="pf">
  <div class="wrap">
    <div class="pfhead">
      <div><p class="kick">Portfolio · 25 album</p><h2>Kerja <em>terpilih</em></h2></div>
      <p class="lede">Siri penuh dari setiap shoot. Pilih satu projek untuk tengok semua gambar dalam siri tu.</p>
    </div>
    <div class="tabs" id="chips" role="tablist" aria-label="Tapis kategori"></div>
    <div class="clbar" id="clbar" hidden></div>
    <div class="proj" id="grid"></div>
    <div class="more" id="more" hidden><button type="button" id="moreBtn" aria-controls="grid" aria-expanded="false"></button></div>
  </div>
</section>
<dialog id="lb" aria-label="Galeri projek">
  <div class="lb">
    <div class="lbtop">
      <div><small id="lbCat"></small><h3 id="lbTitle"></h3></div>
      <span id="lbCount"></span>
      <button id="lbX" aria-label="Tutup">✕</button>
    </div>
    <div class="stage">
      <img id="lbImg" alt="">
      <button class="p" id="lbP" aria-label="Gambar sebelum">‹</button>
      <button class="n" id="lbN" aria-label="Gambar seterusnya">›</button>
    </div>
    <div class="thumbs" id="thumbs"></div>
  </div>
</dialog>
<section class="appr" aria-labelledby="appr-h">
  <div class="wrap">
    <div class="aps" id="aps" aria-roledescription="carousel" aria-label="Gambar pilihan">
      <img src="<?php echo esc_url($lr_base); ?>img/rayagh-flare.jpg" alt="Wanita berbaju kurung berdiri tepi tasik waktu senja" data-cap="Raya · golden hour" class="on" loading="lazy">
      <img src="<?php echo esc_url($lr_base); ?>img/khai-hutan.jpg" alt="Pengantin berpimpin tangan di taman hijau" data-cap="Wedding · outdoor" loading="lazy">
      <img src="<?php echo esc_url($lr_base); ?>img/convo-topi.jpg" alt="Graduan sorok senyum di sebalik topi konvo" data-cap="Pre-convo" loading="lazy">
      <img src="<?php echo esc_url($lr_base); ?>img/carsmix-neon.jpg" alt="Kereta biru dengan lampu neon di event kereta" data-cap="Event kereta" loading="lazy">
      <img src="<?php echo esc_url($lr_base); ?>img/wedding-angkat.jpg" alt="Pengantin lelaki mengangkat pengantin perempuan" data-cap="Wedding · candid" loading="lazy">
      <img src="<?php echo esc_url($lr_base); ?>img/sagameet-garang.jpg" alt="Proton Saga pink dengan bonet hitam" data-cap="Car meet" loading="lazy">
      <div class="apc"><span class="mo" id="apcap">Raya · golden hour</span><span class="mo apn"><b id="apno">01</b> / 06</span></div>
      <div class="apd" role="tablist"><button type="button" role="tab" aria-label="Gambar 1" aria-selected="true"></button><button type="button" role="tab" aria-label="Gambar 2"></button><button type="button" role="tab" aria-label="Gambar 3"></button><button type="button" role="tab" aria-label="Gambar 4"></button><button type="button" role="tab" aria-label="Gambar 5"></button><button type="button" role="tab" aria-label="Gambar 6"></button></div>
    </div>
    <div>
      <p class="kick" id="appr-h">Pendekatan kami</p>
      <p class="se big">Kami tak kejar pose yang sempurna. Kami tunggu detik yang jujur — dan simpan ia selamanya.</p>
      <div class="usp">
        <div><h3>Unlimited</h3><p>Semua pakej dapat unlimited photos.</p></div>
        <div><h3>Full edit</h3><p>Setiap gambar di-grade dengan tona sinematik.</p></div>
        <div><h3>Harga tetap</h3><p>Tak ada caj tersembunyi.</p></div>
      </div>
    </div>
  </div>
</section>
<section class="svc" id="servis">
  <div class="wrap svwrap">
    <div class="svhead">
      <p class="kick">Servis &amp; pakej</p>
      <h2>Pilih babak <em>kau.</em></h2>
      <p class="lede">Harga pakej tetap, tak ada caj tersembunyi. Semua pakej dapat unlimited photos, semua gambar full edited. Luar Selangor &amp; KL, tambah RM100.</p>
      <p class="dep">Depo <b>RM150</b> untuk kunci tarikh <span>(Full Event Kereta RM500)</span>. Tekan pakej untuk tengok details &amp; terus tempah.</p>
    </div>
    <div class="cards" id="cards"></div>
  </div>
</section>
<section id="proses">
  <div class="wrap">
    <p class="kick">Cara tempah</p>
    <h2>Empat langkah. <em>Bawah seminit.</em></h2>
    <div class="steps">
      <div><b>01</b><h3>Pilih pakej</h3><p>Event kereta, pre-convo, nikah, tunang atau wedding.</p></div>
      <div><b>02</b><h3>Klik tarikh kosong</h3><p>Slot yang dah diambil tutup sendiri. Pre-convo 4 slot sehari.</p></div>
      <div><b>03</b><h3>Bayar depo</h3><p>Online, terus kunci tarikh. Baki dibayar kemudian.</p></div>
      <div><b>04</b><h3>Kami WhatsApp</h3><p>Sahkan detail shoot, lepas tu jumpa di lokasi.</p></div>
    </div>
  </div>
</section>
<section id="tempah">
  <div class="wrap">
    <div class="head">
      <div>
        <p class="kick">Tempahan</p>
        <h2>Tempah tarikh <em>shoot</em></h2>
        <p class="lede">Pilih pakej, klik tarikh yang kosong, isi maklumat dan bayar depo untuk kunci tarikh. Ambil tempahan setiap hari.</p>
      </div>
    </div>
    <ul class="book-note">
      <li>Pilih pakej &amp; tarikh yang kosong</li>
      <li>Slot yang dah diambil auto tutup</li>
      <li>Depo online (FPX / DuitNow) untuk kunci tarikh: RM150, Full Event Kereta RM500</li>
      <li>Lensa Rev WhatsApp untuk sahkan detail shoot</li>
    </ul>
    <div class="amelia-box"><?php echo do_shortcode('[ameliastepbooking]'); ?></div>
    <div class="amelia-box amelia-pop"><?php foreach ([1,2,3,4,5,6,7] as $lr_s) echo do_shortcode('[ameliastepbooking service='.$lr_s.' trigger=lr-book-'.$lr_s.' trigger_type=id in_dialog=1]'); ?></div>
    <p class="note">Shoot luar Selangor &amp; KL? Tick tambahan <b>"Shoot luar Selangor &amp; KL"</b> (+RM100) dalam borang. Nak tanya dulu? <a href="https://wa.me/60165561779?text=Hai%20Lensa%20Rev%2C%20saya%20nak%20tanya%20pasal%20photoshoot" target="_blank" rel="noopener" style="color:var(--red2)">WhatsApp 016-556 1779</a>.</p>
  </div>
</section>
<section class="area" id="kawasan">
  <img src="<?php echo esc_url($lr_base); ?>img/car-meet.jpg" alt="" aria-hidden="true">
  <div class="wrap">
    <div>
      <p class="kick">Selangor &amp; KL</p>
      <h2>Kawasan <em>liputan</em></h2>
      <p class="lede">Base kat Lembah Klang. Harga pakej dah termasuk kos perjalanan dalam Selangor &amp; KL. Negeri lain pun boleh, tambah RM100 je.</p>
    </div>
    <div class="zones">
      <div class="on"><strong>Kuala Lumpur</strong><span>Tiada caj tambahan</span></div>
      <div class="on"><strong>Selangor</strong><span>Tiada caj tambahan</span></div>
      <div><strong>Negeri lain</strong><span>Boleh, tambah RM100 (caj tetap)</span></div>
    </div>
  </div>
</section>
<section class="jom" id="hubungi">
  <img src="<?php echo esc_url($lr_base); ?>img/carsmix-neon.jpg" alt="" aria-hidden="true">
  <div class="wrap">
    <h2>Jom lock<br><span>tarikh.</span></h2>
    <div class="jrow">
      <dl>
        <div><dt>WhatsApp</dt><dd><a href="https://wa.me/60165561779?text=Hai%20Lensa%20Rev%2C%20saya%20nak%20tanya%20pasal%20photoshoot" target="_blank" rel="noopener">016-556 1779</a></dd></div>
        <div><dt>Instagram</dt><dd><a href="https://www.instagram.com/lensarev.co/" target="_blank" rel="noopener">@lensarev.co</a></dd></div>
        <div><dt>Kawasan</dt><dd>Selangor &amp; KL</dd></div>
      </dl>
      <a class="btn red xl" href="#tempah">Tempah tarikh sekarang →</a>
    </div>
  </div>
</section>
<footer>
  <div class="wrap">
    <a class="logo" href="#home"><img src="<?php echo esc_url($lr_base); ?>img/logo.png" alt="Lensa Rev" style="height:30px"></a>
    <span>Event kereta · Pre-convo · Wedding — Selangor &amp; Kuala Lumpur</span>
    <span class="soc"><a href="https://wa.me/60165561779?text=Hai%20Lensa%20Rev%2C%20saya%20nak%20tanya%20pasal%20photoshoot" target="_blank" rel="noopener">WhatsApp 016-556 1779</a><a href="https://www.instagram.com/lensarev.co/" target="_blank" rel="noopener">Instagram @lensarev.co</a></span>
  </div>
</footer>

<script>
{
const CAT={semua:'Semua',kereta:'Event kereta',convo:'Pre-convo',wedding:'Wedding',raya:'Raya',event:'Event & majlis'};
const KL={jazz:'Jazz x City',saga:'Official Saga Day Vol 4',bezza:'Official Bezza Day 4.0',ativa:'Ativa Day',carsmix:'Carsmix'};
const BASE=['1 Shooter','Unlimited photos','Full edited photos'];
const JP='Harga termasuk kos perjalanan dalam Selangor & KL',JPP='Harga termasuk kos perjalanan & penginapan dalam Selangor & KL';
const S=[
 {id:'kereta',g:'Event kereta',n:'Full Event Kereta',p:1500,slot:'Sehingga event selesai',full:1,f:BASE,add:['Add-on shooter','RM500'],inc:JPP},
 {id:'event',g:'Event',n:'Event',p:800,slot:'5 jam',f:BASE,add:['Add-on shooter','RM500'],inc:JP},
 {id:'convo',g:'Graduasi',n:'Pre-convo',p:350,slot:'Maks 2 jam',f:BASE,add:['Add-on','RM30 per pax'],inc:JP},
 {id:'tunang',g:'Pertunangan',n:'Tunang',p:650,slot:'4 jam',f:BASE,inc:JP},
 {id:'nikah',g:'Akad nikah',n:'Nikah',p:800,slot:'5 jam',f:['1 Shooter','Indoor & outdoor','Unlimited photos','Full edited photos'],inc:JP},
 {id:'wedB',g:'Wedding',n:'Wedding Pakej B',p:1500,slot:'Sehari penuh',full:1,f:['1 Photographer','1 Content creator','Indoor & outdoor','Unlimited photos','Full edited photos','3 Video highlight (portrait)'],inc:JPP},
 {id:'wedA',g:'Wedding',n:'Wedding Pakej A',p:3000,slot:'Sehari penuh',full:1,hot:'Paling lengkap',f:['1 Photographer','1 Videographer','1 Content creator','1 Video wedding','Indoor & outdoor','Unlimited photos','Full edited photos','3 Video highlight (portrait)'],inc:JPP}
];
const svcOf=id=>S.find(x=>x.id===id);
const $=s=>document.querySelector(s);
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const rm=n=>'RM'+n.toLocaleString('en-MY',{minimumFractionDigits:Number.isInteger(n)?0:2,maximumFractionDigits:2});
const IMG=<?php echo wp_json_encode($lr_base.'img/'); ?>;

/* header */
const hd=$('#top');
const onScroll=()=>hd.classList.toggle('solid',scrollY>40);
addEventListener('scroll',onScroll,{passive:true});onScroll();

/* portfolio */
(()=>{const hero=document.getElementById('home'),imgs=[...document.querySelectorAll('#slides img')],dots=document.getElementById('sdots'),cap=document.getElementById('scap'),DUR=6000,still=matchMedia('(prefers-reduced-motion: reduce)').matches;let i=0,t=null;
dots.innerHTML=imgs.map((m,k)=>`<button type="button" aria-label="Slide ${k+1}: ${m.dataset.t}"></button>`).join('');const bs=[...dots.children];
function go(n){imgs[i].classList.remove('on');i=(n+imgs.length)%imgs.length;imgs[i].classList.add('on');
 bs.forEach((b,k)=>{b.classList.remove('on','done');if(k<i)b.classList.add('done')});void dots.offsetWidth;bs[i].classList.add('on');bs[i].setAttribute('aria-current','true');bs.forEach((b,k)=>k!==i&&b.removeAttribute('aria-current'));
 cap.innerHTML=`<b>${imgs[i].dataset.cat}</b>${imgs[i].dataset.t}`;const nn=String(i+1).padStart(2,'0');document.querySelector('#sno span').textContent=nn;document.getElementById('sfr').textContent=nn;sched()}
function sched(){clearTimeout(t);if(still||document.hidden)return;t=setTimeout(()=>go(i+1),DUR)}
bs.forEach((b,k)=>b.addEventListener('click',()=>go(k)));
document.addEventListener('visibilitychange',()=>{hero.classList.toggle('paused',document.hidden);document.hidden?clearTimeout(t):go(i)});
dots.style.setProperty('--dur',DUR/1000+'s');go(0)})();
const PR=[
 {t:'Resepsi malam bunga api',c:'wedding',y:2025,cv:0,ph:[['naim-bungaapi','Bunga api, detik paling manis malam tu'],['naim-tarik','Tarik tali dengan geng pengapit'],['naim-bunga','Baling bunga tangan'],['naim-cemburu','Pengapit buat-buat cemburu'],['naim-geng','Gelak sakan dengan kawan-kawan'],['naim-lontarbunga','Baling bunga bawah bunga api'],['naim-pengapit','Pengantin bersama geng pengapit'],['naim-kerawang','Serah bunga, latar kerawang putih'],['naim-potret','Potret solo pengantin perempuan'],['naim-gaya','Gaya kelakar pengantin lelaki']]},
 {t:'Saga pink, sesi street',c:'kereta',y:2026,cv:0,ph:[['pinksaga-hadapan','Saga pink, hood karbon & LED pelangi'],['pinksaga-senja','Profil belakang bawah langit senja'],['pinksaga-lafamilia','Berdepan, bawah jejantas'],['pinksaga-jalan','Sudut rendah tepi jalan bandar'],['pinksaga-bengkel','Intai dari celah pintu bengkel'],['pinksaga-rim','Rim chrome, nat pelangi'],['pinksaga-sisi','Lengkung fender belakang'],['pinksaga-belakang','Spoiler & lampu belakang smoke'],['pinksaga-detail','Close-up rim & kaliper merah'],['pinksaga-depan','Front lip & LED pelangi menyala']]},
 {t:'Sanding baju kuning',c:'wedding',y:2025,cv:0,ph:[['sanding-candelier','Jalan berdua ke pelamin, bawah candelier'],['sanding-kanopi','Pegang tangan bawah kanopi bunga'],['sanding-senyum','Ketawa berdua, candid'],['sanding-lambai','Pengantin perempuan lambai inai'],['sanding-pose','Pose belakang-belakang'],['sanding-dewan','Jalan masuk dewan'],['sanding-senyumsolo','Senyuman pengantin perempuan'],['sanding-suap','Momen suap-menyuap'],['sanding-gerbang','Berdua bawah gerbang putih'],['sanding-kek','Potong kek bersama']]},
 {cl:'bezza',t:'Official Bezza Day 4.0',c:'kereta',y:2026,cv:0,ph:[['bezza-barisan','Barisan Bezza modified, langit biru'],['bezza-merah','Bezza merah masuk zon penilaian'],['bezza-jdm','Bezza hitam gaya JDM'],['bezza-trofi','Koleksi trofi depan kereta juara'],['bezza-pentas','Cabutan hadiah atas pentas'],['bezza-kumpulan','Gambar kumpulan peserta'],['bezza-pelangi','Bezza hitam, cermin pelangi'],['bezza-payung','Sesi gaya dengan payung'],['bezza-trofiduo','Trofi dan pameran kereta'],['bezza-putih','Barisan Bezza putih']]},
 {cl:'saga',t:'Official Saga Day Vol 4',c:'kereta',y:2026,cv:0,ph:[['saga-api','Semburan api ekzos, crowd terpaku'],['saga-juara','Saga merah juara, trofi tersusun'],['saga-trofi','Angkat trofi tinggi-tinggi'],['saga-geng','Gambar kenangan satu event'],['saga-crowd','Crowd berasak atas kereta'],['saga-barisan','Barisan Saga warna-warni & trofi'],['saga-ceper','Saga merah ceper, mata semua tertumpu'],['saga-pemenang','Pemenang naik pentas'],['saga-biru','Saga biru, langit biru'],['saga-pameran','Display penuh karakter & trofi']]},
 {t:'Meet geng Saga, padang & parking',c:'kereta',y:2026,cv:0,ph:[['sagameet-pink','Saga pink di parking biru'],['sagameet-barisan','Empat Saga sebaris atas padang'],['sagameet-trio','Trio Saga, cahaya pagi'],['sagameet-padang','Saga pink sendirian di padang'],['sagameet-atas','Pandangan atas, garisan parking'],['sagameet-rimhitam','Rim hitam & tayar semi-slick'],['sagameet-garang','Muka depan, LED pelangi'],['sagameet-merah','Saga merah hood karbon'],['sagameet-geng','Geng Saga, gaya formation'],['sagameet-ekor','Belakang, spoiler & lampu LED']]},
 {t:'Wedding tepi tasik',c:'wedding',y:2026,cv:1,ph:[['idham-tasik','Pasangan berjalan tepi tasik'],['idham-pusing','Pusing bawah pokok'],['idham-jalan','Ketawa sambil berjalan, veil terbang'],['idham-depan','Fokus pengantin perempuan'],['idham-tunjuk','Candid pengantin lelaki'],['idham-peluk','Peluk erat, senyum sampai mata'],['idham-adik','Pengantin bersama adik-beradik'],['idham-payung','Payung kertas bawah pokok'],['idham-tangan','Pegang tangan, redup petang'],['idham-malu','Potret pengantin malu-malu']]},
 {t:'Akad nikah serba putih',c:'wedding',y:2025,cv:0,ph:[['akad-cincin','Sarung cincin, senyum dua-dua'],['akad-pandang','Pegang tangan, pandang mata'],['akad-inai','Inai di dada suami'],['akad-doa','Doa bersama ibu'],['akad-gelang','Momen sarung gelang'],['akad-lafaz','Detik lafaz akad'],['akad-gerbang','Pegang tangan bawah gerbang bunga'],['akad-detail','Detail kasut dan cincin'],['akad-duduk','Berdua di pelamin putih'],['akad-berdiri','Potret penuh serba putih']]},
 {cl:'carsmix',t:'Carsmix 2025',c:'kereta',y:2025,cv:0,ph:[['carsmix-bmw','Sedan wrap chrome ungu, rim mesh'],['carsmix-bezza','Sedan hitam stance, lantai basah'],['carsmix-barisan','Barisan kereta modified bawah bumbung solar'],['carsmix-civic','Hatchback build di booth garaj'],['carsmix-sonata','Sedan putih masuk ke venue'],['carsmix-audi','Audi pink, livery penuh'],['carsmix-neon','Lampu neon biru bawah kereta'],['carsmix-senja','Dua SUV waktu senja'],['carsmix-mazda','Hatchback merah bernombor'],['carsmix-barisanwarna','Barisan kereta warna-warni']]},
 {cl:'ativa',t:'Ativa Day',c:'kereta',y:2026,cv:0,ph:[['ativa-ungu','Ativa ungu iridescent, garang depan'],['ativa-banner','Raize putih depan banner event'],['ativa-advan','Raize livery Advan, rim emas'],['ativa-lancer','Sedan ceper merah-ungu masuk venue'],['ativa-rim','Lap rim emas sebelum judging'],['ativa-biru','Ativa biru, rim merah, bonet terbuka'],['ativa-audio','Set audio penuh dalam but'],['ativa-pemilik','Pemilik bangga bersama Ativa biru'],['ativa-pentas','Sesi penyampaian hadiah atas pentas'],['ativa-crew','Crew penganjur, gaya bebas']]},
 {t:'Graduasi bersama keluarga',c:'convo',y:2026,cv:0,ph:[['convo-family','Bersama keluarga'],['convo-lontar','Lontar topi'],['convo-tangga','Potret di tangga'],['convo-potret','Potret solo'],['convo-atas','Potret dari atas'],['convo-topi','Sorok muka di sebalik topi'],['convo-yakin','Gaya peluk tubuh, penuh yakin'],['convo-rumput','Baring di rumput bersama jubah'],['convo-koridor','Koridor berkilat, simetri penuh'],['convo-jalan','Melangkah keluar, topi di tangan']]},
 {t:'Nikah & sesi outdoor serba hitam',c:'wedding',y:2025,cv:0,ph:[['aliff-bangku','Senyum berdua atas bangku'],['aliff-jambangan','Usik guna jambangan bunga'],['aliff-rumahkayu','Potret depan rumah kayu'],['aliff-usik','Sesi indoor, gurau senda'],['aliff-sawah','Potret solo tepi sawah'],['aliff-hulur','Hulur jambangan tengah sawah'],['aliff-detailtangan','Detail tangan dan lengan bersulam'],['aliff-buaian','Duduk berdua atas buaian kayu'],['aliff-senyum','Senyum malu pengantin lelaki'],['aliff-berdua','Berdiri berdua tepi sawah']]},
 {cl:'jazz',t:'Jazz x City Meet',c:'kereta',y:2026,loc:'Litar Sepang',cv:0,ph:[['jazz-padang','Pemandangan atas meet'],['car-meet','Barisan kereta di pit'],['jazz-oren','City oren, pintu terbuka'],['jazz-enjin','Ruang enjin Jazz'],['city-kuning','City kuning, sport rim merah'],['jazz-ungu','Sedan ungu metalik'],['jazz-livery','Hatchback oren livery racing'],['jazz-enjinwarna','Ruang enjin penuh warna'],['jazz-biru','Sedan biru langit di grid'],['jazz-pamer','Hatchback oren atas tikar pameran']]},
 {cl:'jazz',t:'Club Parade',c:'kereta',y:2026,loc:'Litar Sepang',cv:0,ph:[['hero-merah','Dua coupe merah di trek'],['kereta-konvoi','Konvoi warna-warni waktu malam'],['kereta-biru','Sedan biru di selekoh'],['kereta-putih','Hatchback putih, teknik panning'],['kereta-195','Night run di trek'],['parade-kejar','Biru dan kuning berkejaran'],['parade-kuning','Hatchback kuning di selekoh'],['parade-pink','Hatchback pink di bawah lampu'],['parade-teal','Teal dan oren seiring'],['parade-tribun','Tiga kereta depan tribun']]},
 {t:'Majlis & persembahan kanak-kanak',c:'event',y:2025,cv:0,ph:[['magik-tari','Persembahan tarian kanak-kanak'],['magik-cermin','Gaya cermin mata hitam'],['magik-gaya','Pose penuh yakin'],['magik-ucapan','Ucapan perasmian'],['magik-kenangan','Abadikan kenangan, cenderahati'],['magik-hati','Tarian tangan bentuk hati'],['magik-dewan','Suasana dewan penuh'],['magik-sijil','Terima sijil dan jambangan'],['magik-salam','Salam hormat ibu bapa'],['magik-hadiah','Penyampaian hadiah']]},
 {t:'Akad & sesi outdoor',c:'wedding',y:2025,cv:2,ph:[['khai-hutan','Pengantin di hutan simpan'],['khai-berdiri','Potret berdua, tona moody'],['khai-pengapit','Bersama pengapit'],['khai-akad','Detik akad ditandatangani'],['khai-saksi','Pendaftaran nikah bersama saksi'],['khai-payung','Payung lutsinar di hutan'],['khai-inai','Tangan berinai di bahu suami'],['khai-rapat','Rapat berdua, senyum manis'],['khai-fokus','Fokus pengantin perempuan'],['khai-veil','Geng angkat veil panjang']]},
 {t:'Potret Raya geng',c:'raya',y:2026,cv:0,ph:[['raya-shh','Geng "shh" bawah pokok kelapa'],['raya-duduk','Potret berkumpulan tepi kolam'],['raya-bangku','Senyum santai di bangku'],['raya-kerusi','Potret editorial'],['raya-geng','Geng baju Melayu'],['raya-bertiga','Tiga sekawan atas bangku'],['raya-thumbs','Gaya cermin mata hitam'],['raya-merah','Baju Melayu merah, kain songket'],['raya-gengcermin','Geng berkaca mata hitam'],['raya-bangkupotret','Potret santai atas bangku']]},
 {t:'Raya set retro tepi tasik',c:'raya',y:2026,cv:0,ph:[['arif-payung','Gaya bebas bawah payung kertas'],['arif-duitraya','Momen hulur duit raya'],['arif-tasik','Potret payung kertas tepi tasik'],['arif-bangku','Santai atas bangku kayu'],['arif-bertiga','Potret bertiga, set kampung retro'],['arif-payungdekat','Payung kertas, senyum lembut'],['arif-trio','Tiga beradik dengan payung'],['arif-mesra','Mesra adik-beradik atas bangku'],['arif-gaya','Gaya betulkan cermin mata'],['arif-santai','Santai bersila depan bangku']]},
 {t:'Raya golden hour tepi tasik',c:'raya',y:2026,cv:0,ph:[['rayagh-flare','Jalan menuju matahari terbenam'],['rayagh-mentari','Selendang disapa cahaya mentari'],['rayagh-melangkah','Melangkah santai, cahaya senja'],['rayagh-senyum','Senyum malu-malu atas rumput'],['rayagh-berjalan','Berjalan berdua, golden hour'],['rayagh-angin','Selendang ditiup angin senja'],['rayagh-payung','Payung kertas, tona pastel'],['rayagh-sorok','Belakang payung, gaya sorok-sorok'],['rayagh-berdua','Berdua dengan payung kertas'],['rayagh-payungbelakang','Payung kertas dari belakang, tepi tasik']]},
 {t:'Nikah serba putih',c:'wedding',y:2025,cv:0,ph:[['wanie-reaksi','Reaksi keluarga, candid'],['wanie-tingkap','Pengantin di jendela rumah kayu'],['wanie-rumput','Pelukan atas rumput'],['wanie-sahabat','Pengantin bersama sahabat'],['wanie-cincin','Inai & cincin'],['wanie-veil','Berdua di bawah veil'],['wanie-cincin2','Detail cincin dan inai'],['wanie-dukung','Dukung tinggi tengah sawah'],['wanie-inai','Inai penuh, senyum di balik jari'],['wanie-langsir','Pengantin di sebalik langsir']]},
 {t:'Resepsi & sesi outdoor',c:'wedding',y:2024,cv:0,ph:[['ainin-pelamin','Pasangan di pelamin'],['ainin-kasut','Detik kecil sebelum naik pelamin'],['ainin-tasik','Saling pandang tepi tasik'],['ainin-peluk','Pelukan penuh emosi'],['ainin-taman','Outdoor di taman tasik'],['ainin-bunga','Hulur bunga di taman'],['ainin-kek','Kejutan kek berdua'],['ainin-potret','Potret pengantin di taman'],['ainin-tunjuk','Tunjuk ke tasik, candid'],['ainin-langit','Berdua di bawah langit biru']]},
 {t:'Sidang media event kereta',c:'kereta',y:2026,cv:0,ph:[['sidang-skrin','Ucapan depan skrin event'],['sidang-media','Ucapan penaja utama'],['sidang-panel','Panel menjawab soalan'],['sidang-meja','Meja panel'],['sidang-dewan','Suasana dewan'],['sidang-bendera','Suasana penuh, bendera penaja berbaris'],['sidang-ekspresi','Ekspresi panel bila soalan masuk'],['sidang-ucapan','Ucapan rasmi depan slaid event'],['sidang-meja2','Senyum geng penganjur di meja bulat'],['sidang-panelrapat','Panel dari dekat, detik menjawab']]},
 {t:'Nikah, sesi indoor',c:'wedding',y:2024,cv:0,ph:[['yana-candid','Momen candid sambil pegang bunga'],['yana-senyum','Senyum bersama bunga'],['yana-henna','Tunjuk inai'],['yana-bunga','Detail bunga tangan'],['yana-inai','Inai di jari'],['yana-cincin','Tunjuk cincin ke kamera'],['yana-sorok','Sorok muka di balik bunga'],['yana-ketawa','Gelak di kafe'],['yana-sofa','Candid atas sofa'],['yana-jalan','Jalan santai tepi tasik']]},
 {t:'Pengantin, sesi outdoor',c:'wedding',y:2026,cv:0,ph:[['wedding-angkat','Momen pengantin'],['wedding-tawa','Senyum yang tak dibuat-buat'],['wedding-lebar','Sesi outdoor'],['wedding-tangga','Di tangga rumah tradisional'],['wedding-senyum','Candid pengantin perempuan'],['wedding-dahi','Dahi bertemu dahi'],['wedding-peluk','Peluk dan gelak bawah langit'],['wedding-dakap','Dakapan dari bawah'],['wedding-jambangan','Detail jambangan dan cincin'],['wedding-tanggakayu','Pengantin di tangga rumah kayu']]},
 {t:'Hari konvokesyen',c:'convo',y:2024,cv:0,ph:[['anas-peluk','Pelukan lepas majlis'],['anas-keluarga','Bersama mak ayah'],['anas-pentas','Bergambar depan pentas konvokesyen, satu keluarga'],['anas-jubah','Detail jubah dari belakang'],['anas-thumbs','Senyum lebar, ibu jari naik'],['anas-skrol','Skrol di tangan, hasil bertahun-tahun'],['anas-kampus','Satu keluarga depan bangunan kampus'],['anas-dakap','Dakapan ibu yang paling lama'],['anas-ayah','Ayah cuba jubah graduasi'],['anas-potret','Potret graduan bawah pokok']]}
];
let filt='semua',shown=[],opened=false;
const LIM=7,chips=$('#chips'),grid=$('#grid'),more=$('#more'),moreBtn=$('#moreBtn'),clbar=$('#clbar');
const pick=k=>PR.filter(p=>k==='semua'||p.c===k||p.cl&&k==='cl:'+p.cl);
function drawChips(){chips.innerHTML=Object.entries(CAT).map(([k,v])=>`<button role="tab" data-k="${k}" aria-selected="${k===filt}">${v}<sup>${pick(k).length}</sup></button>`).join('')}
function spans(n){const PAT=[8,4,4,4,4,4,8];const sp=Array.from({length:n},(_,i)=>PAT[i%7]);let row=0;sp.forEach(w=>{if(row+w>12)row=0;row+=w;if(row===12)row=0});if(row)sp[n-1]+=12-row;return sp}
function drawGrid(from){
  const all=pick(filt);shown=opened||all.length<=LIM+1?all:all.slice(0,LIM);
  const sp=spans(shown.length);
  grid.innerHTML=shown.map((p,i)=>{const c=p.ph[p.cv];return `<button class="tile${sp[i]>=8?' wide':''}${from!=null&&i>=from?' in':''}" style="grid-column:span ${sp[i]}${from!=null&&i>=from?`;animation-delay:${(i-from)*70}ms`:''}" data-i="${i}"><img src="<?php echo esc_url($lr_base); ?>img/${c[0]}.jpg" alt="${esc(c[1])}" loading="lazy"><span class="go">Lihat siri →</span><span class="info"><span class="cat">${CAT[p.c]}</span><h3>${esc(p.t)}</h3><span class="meta"><span>${p.ph.length} gambar</span>${p.loc?`<span>${esc(p.loc)}</span>`:''}<span>${p.y}</span></span></span><span class="bar"></span></button>`}).join('');
  const hid=all.length-LIM;more.hidden=all.length<=LIM+1;
  moreBtn.setAttribute('aria-expanded',opened);
  moreBtn.innerHTML=opened?'Tunjuk kurang <i aria-hidden="true">↑</i>':`Lihat Lagi <span>${hid} album lagi</span> <i aria-hidden="true">↓</i>`;
  const cl=filt.startsWith('cl:')&&filt.slice(3);clbar.hidden=!cl;
  if(cl)clbar.innerHTML=`<p>Album klien: <b>${esc(KL[cl])}</b> · ${all.length} siri</p><button type="button" id="clX">Tunjuk semua album ✕</button>`;
}
function setFilt(k){filt=k;opened=false;drawChips();drawGrid()}
chips.addEventListener('click',e=>{const b=e.target.closest('button');if(b)setFilt(b.dataset.k)});
clbar.addEventListener('click',e=>{if(e.target.closest('#clX'))setFilt('semua')});
moreBtn.addEventListener('click',()=>{
  if(opened){opened=false;drawGrid();$('#portfolio').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'auto':'smooth'});return}
  opened=true;drawGrid(LIM);const f=grid.children[LIM];if(f)f.focus({preventScroll:true});
});
document.querySelectorAll('.logos .lg').forEach(b=>{const n=PR.filter(p=>p.cl===b.dataset.cl).length;b.querySelector('.tag').textContent=n+' album →';
  b.addEventListener('click',()=>{setFilt('cl:'+b.dataset.cl);if(shown.length===1){openLb(0);return}$('#portfolio').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'auto':'smooth'})})});
drawChips();drawGrid();

/* lightbox */
const lb=$('#lb');let cur=null,li=0;
function showLb(i){const ph=cur.ph;li=(i+ph.length)%ph.length;$('#lbImg').src=`${IMG}${ph[li][0]}.jpg`;$('#lbImg').alt=ph[li][1];$('#lbCount').textContent=`${li+1} / ${ph.length}`;
  [...$('#thumbs').children].forEach((b,j)=>b.setAttribute('aria-current',j===li));
  const many=ph.length>1;$('#lbP').hidden=!many;$('#lbN').hidden=!many;$('#thumbs').hidden=!many}
function openLb(i){cur=shown[i];$('#lbCat').textContent=CAT[cur.c]+(cur.loc?' · '+cur.loc:'');$('#lbTitle').textContent=cur.t;
  $('#thumbs').innerHTML=cur.ph.map((x,j)=>`<button data-j="${j}" aria-label="Gambar ${j+1}"><img src="<?php echo esc_url($lr_base); ?>img/${x[0]}.jpg" alt=""></button>`).join('');
  showLb(cur.cv);if(lb.showModal)lb.showModal();else lb.setAttribute('open','')}
grid.addEventListener('click',e=>{const f=e.target.closest('.tile');if(f)openLb(+f.dataset.i)});
$('#thumbs').addEventListener('click',e=>{const b=e.target.closest('button');if(b)showLb(+b.dataset.j)});
$('#lbX').onclick=()=>lb.close();$('#lbP').onclick=()=>showLb(li-1);$('#lbN').onclick=()=>showLb(li+1);
lb.addEventListener('keydown',e=>{if(e.key==='ArrowLeft')showLb(li-1);if(e.key==='ArrowRight')showLb(li+1)});

/* services */
const AM={kereta:1,event:2,convo:3,tunang:4,nikah:5,wedB:6,wedA:7},ORD=['wedA','wedB','kereta','event','nikah','tunang','convo'];
$('#cards').innerHTML=ORD.map(svcOf).map(s=>`<div class="pk"><button type="button" class="pkh" aria-expanded="false" aria-controls="pk-${s.id}"><span class="pkn">${esc(s.n)}</span>${s.hot?`<span class="pkhot">${esc(s.hot)}</span>`:''}<span class="pks">${esc(s.slot)}</span><span class="lead" aria-hidden="true"></span><span class="pkp">${rm(s.p)}</span><i aria-hidden="true">+</i></button><div class="pkb" id="pk-${s.id}" hidden><ul>${s.f.map(x=>`<li>${esc(x)}</li>`).join('')}</ul><div class="side"><div class="meta"><span>${esc(s.g)}</span><span>Slot <b>${esc(s.slot)}</b></span>${s.add?`<span>${esc(s.add[0])} <b>${esc(s.add[1])}</b></span>`:''}</div><p class="inc">*${esc(s.inc)}</p><button type="button" class="btn red lr-book" id="lr-book-${AM[s.id]}" data-svc="${s.id}">Tempah ${esc(s.n)} →</button></div></div></div>`).join('')+`<p class="pkcustom"><span><b>Tak jumpa yang ngam?</b> Gabung tunang + nikah, event dua hari atau tambah shooter: tempah tarikh dulu, tulis dalam nota.</span><a class="btn" href="#tempah">Semak tarikh kosong →</a></p>`;
$('#cards').addEventListener('click',e=>{const h=e.target.closest('.pkh');if(h){const o=h.getAttribute('aria-expanded')!=='true';h.setAttribute('aria-expanded',o);document.getElementById(h.getAttribute('aria-controls')).hidden=!o;return}
  const b=e.target.closest('.lr-book');if(b&&!window.ameliaShortcodeData){document.getElementById('tempah').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'auto':'smooth'})}});


/* approach slideshow */
(()=>{const box=document.getElementById('aps');if(!box)return;const im=[...box.querySelectorAll('img')],db=[...box.querySelectorAll('.apd button')];let k=0,t;
const rm=matchMedia('(prefers-reduced-motion:reduce)').matches;
im.slice(1).forEach(x=>x.loading='eager');
const show=n=>{k=(n+im.length)%im.length;im.forEach((x,j)=>x.classList.toggle('on',j===k));db.forEach((x,j)=>x.setAttribute('aria-selected',j===k));
  document.getElementById('apcap').textContent=im[k].dataset.cap;document.getElementById('apno').textContent=String(k+1).padStart(2,'0')};
const run=()=>{clearInterval(t);if(!rm)t=setInterval(()=>show(k+1),4200)};
db.forEach((x,j)=>x.addEventListener('click',()=>{show(j);run()}));
box.addEventListener('mouseenter',()=>clearInterval(t));box.addEventListener('mouseleave',run);
new IntersectionObserver(es=>es.forEach(e=>e.isIntersecting?run():clearInterval(t))).observe(box);})();
}
</script>
<script>
/* Amelia has no Malay locale: rename month and day names inside its form. */
(()=>{const M={January:'Januari',February:'Februari',March:'Mac',May:'Mei',June:'Jun',July:'Julai',August:'Ogos',October:'Oktober',December:'Disember',
Monday:'Isnin',Tuesday:'Selasa',Wednesday:'Rabu',Thursday:'Khamis',Friday:'Jumaat',Saturday:'Sabtu',Sunday:'Ahad'},
D={Mon:'Isn',Tue:'Sel',Wed:'Rab',Thu:'Kha',Fri:'Jum',Sat:'Sab',Sun:'Ahd'},
re=new RegExp('\\b('+Object.keys(M).join('|')+')\\b','g'),
fix=n=>{const s=n.nodeValue,tr=s.trim();const o=D[tr]?s.replace(tr,D[tr]):s.replace(re,m=>M[m]);if(o!==s)n.nodeValue=o},
walk=r=>{if(r.nodeType===3)return fix(r);const w=document.createTreeWalker(r,NodeFilter.SHOW_TEXT);let n;while(n=w.nextNode())fix(n)},
inScope=n=>{const e=n.nodeType===1?n:n.parentElement;return e&&e.closest('.amelia-box,.el-popper')};
new MutationObserver(ms=>{for(const m of ms){if(m.type==='characterData'){if(inScope(m.target))fix(m.target)}else for(const n of m.addedNodes)if(inScope(n))walk(n)}})
.observe(document.body,{childList:true,subtree:true,characterData:true});
document.querySelectorAll('.amelia-box').forEach(walk);})();
</script>
<?php wp_footer(); ?>
</body>
</html>
