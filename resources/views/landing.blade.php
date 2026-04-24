<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Didimax AI KMS — Knowledge Intelligence Platform</title>
<link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Cabinet+Grotesk:wght@400;500;700;800;900&family=Instrument+Serif:ital@0;1&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>

/* ═══════════════════════════════════
   TOKENS
═══════════════════════════════════ */
:root {
  --ink:       #04080f;
  --ink2:      #080f1e;
  --sky:       #e8f2ff;
  --white:     #ffffff;
  --mist:      rgba(180,210,255,0.45);
  --mist2:     rgba(180,210,255,0.18);
  --blue:      #1a6bff;
  --blue-dim:  rgba(26,107,255,0.15);
  --electric:  #00e5ff;
  --violet:    #7b5ea7;
  --gold:      #f5c842;
  --border:    rgba(255,255,255,0.06);
  --card-bg:   rgba(8,15,30,0.75);
  --r-sm: 12px;
  --r-md: 20px;
  --r-lg: 28px;
  --r-xl: 40px;
}

/* ═══════════════════════════════════
   RESET
═══════════════════════════════════ */
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;font-size:16px}
body{
  background:var(--ink);
  color:var(--white);
  font-family:'Cabinet Grotesk',sans-serif;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
a{text-decoration:none;color:inherit}
img{display:block;max-width:100%}

/* ═══════════════════════════════════
   SCROLLBAR
═══════════════════════════════════ */
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-track{background:var(--ink)}
::-webkit-scrollbar-thumb{background:rgba(26,107,255,0.4);border-radius:4px}

/* ═══════════════════════════════════
   CANVAS
═══════════════════════════════════ */
#orb-canvas{
  position:fixed;inset:0;
  z-index:0;pointer-events:none;
}

/* ═══════════════════════════════════
   CURSOR
═══════════════════════════════════ */
.cursor{
  position:fixed;
  width:10px;height:10px;
  background:var(--electric);
  border-radius:50%;
  pointer-events:none;
  z-index:9999;
  transform:translate(-50%,-50%);
  transition:transform 0.08s ease, width 0.3s, height 0.3s, opacity 0.3s;
  mix-blend-mode:screen;
}
.cursor-ring{
  position:fixed;
  width:36px;height:36px;
  border:1.5px solid rgba(0,229,255,0.4);
  border-radius:50%;
  pointer-events:none;
  z-index:9998;
  transform:translate(-50%,-50%);
  transition:transform 0.18s ease, width 0.3s, height 0.3s;
}

/* ═══════════════════════════════════
   LAYOUT WRAPPER
═══════════════════════════════════ */
.page{position:relative;z-index:2}

/* ═══════════════════════════════════
   NAV
═══════════════════════════════════ */
nav{
  position:fixed;top:0;left:0;right:0;
  z-index:200;
  height:72px;
  display:flex;align-items:center;
  padding:0 56px;
  transition:background 0.4s, border-color 0.4s;
}
nav.scrolled{
  background:rgba(4,8,15,0.85);
  backdrop-filter:blur(24px);
  border-bottom:1px solid var(--border);
}

.nav-logo{
  display:flex;align-items:center;gap:12px;
}

.logo-mark{
  position:relative;
  width:40px;height:40px;
}
.logo-mark svg{width:40px;height:40px}

.logo-text{
  display:flex;flex-direction:column;
  gap:1px;
}
.logo-name{
  font-family:'Cabinet Grotesk',sans-serif;
  font-weight:900;
  font-size:14px;
  letter-spacing:1.5px;
  text-transform:uppercase;
  color:var(--white);
  line-height:1;
}
.logo-tagline{
  font-family:'DM Mono',monospace;
  font-size:9px;
  letter-spacing:2px;
  text-transform:uppercase;
  color:rgba(0,229,255,0.6);
  line-height:1;
}

.nav-links{
  margin-left:auto;
  display:flex;align-items:center;
  gap:6px;
}

.nav-link{
  font-size:13.5px;
  font-weight:600;
  color:var(--mist);
  padding:8px 16px;
  border-radius:100px;
  transition:color 0.2s, background 0.2s;
  letter-spacing:0.2px;
}
.nav-link:hover{color:var(--white);background:rgba(255,255,255,0.05)}

.btn{
  display:inline-flex;align-items:center;gap:8px;
  font-family:'Cabinet Grotesk',sans-serif;
  font-weight:700;font-size:14px;
  padding:10px 24px;
  border-radius:100px;
  border:none;cursor:pointer;
  transition:all 0.25s cubic-bezier(.22,1,.36,1);
  letter-spacing:0.1px;
  position:relative;overflow:hidden;
}
.btn::after{
  content:'';
  position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(255,255,255,0.08),transparent);
  opacity:0;transition:opacity 0.2s;
}
.btn:hover::after{opacity:1}

.btn-outline{
  background:transparent;
  color:var(--white);
  border:1px solid rgba(255,255,255,0.15);
}
.btn-outline:hover{border-color:rgba(255,255,255,0.35);transform:translateY(-1px)}

.btn-fill{
  background:linear-gradient(135deg,#1a6bff,#5b3fd4);
  color:white;
  box-shadow:0 4px 24px rgba(26,107,255,0.45);
}
.btn-fill:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 36px rgba(26,107,255,0.6);
}

/* ═══════════════════════════════════
   HERO
═══════════════════════════════════ */
.hero{
  min-height:100vh;
  display:grid;
  grid-template-columns:1fr 480px;
  gap:48px;
  align-items:center;
  padding:120px 56px 80px;
  max-width:1320px;
  margin:0 auto;
}

/* eyebrow */
.eyebrow{
  display:inline-flex;align-items:center;gap:10px;
  margin-bottom:32px;
  animation:fadeUp .7s .1s both;
}
.eyebrow-track{
  display:flex;align-items:center;gap:8px;
  background:rgba(26,107,255,0.1);
  border:1px solid rgba(26,107,255,0.25);
  border-radius:100px;
  padding:6px 14px 6px 8px;
}
.eyebrow-badge{
  background:var(--blue);
  color:white;
  font-family:'DM Mono',monospace;
  font-size:9px;
  font-weight:500;
  letter-spacing:1.5px;
  text-transform:uppercase;
  padding:3px 8px;
  border-radius:100px;
}
.eyebrow-text{
  font-size:12px;
  color:rgba(180,210,255,0.7);
  font-weight:500;
  letter-spacing:0.3px;
}

.hero-h1{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:clamp(50px,5.5vw,82px);
  font-weight:900;
  line-height:0.96;
  letter-spacing:-3px;
  color:var(--white);
  margin-bottom:28px;
  animation:fadeUp .7s .2s both;
}

.hero-h1 .line-italic{
  font-family:'Instrument Serif',serif;
  font-style:italic;
  font-weight:400;
  letter-spacing:-1px;
  background:linear-gradient(90deg,#00e5ff,#1a6bff,#a855f7);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}

.hero-p{
  font-size:17px;
  font-weight:400;
  line-height:1.8;
  color:var(--mist);
  max-width:480px;
  margin-bottom:44px;
  animation:fadeUp .7s .3s both;
}

.hero-actions{
  display:flex;gap:14px;align-items:center;
  animation:fadeUp .7s .4s both;
  flex-wrap:wrap;
}

.btn-hero{
  padding:15px 32px;
  font-size:15px;
  font-weight:800;
}

.action-label{
  font-size:13px;
  color:var(--mist2);
  font-weight:500;
}

/* stats row */
.hero-metrics{
  display:flex;gap:0;
  margin-top:56px;
  border:1px solid var(--border);
  border-radius:var(--r-md);
  overflow:hidden;
  animation:fadeUp .7s .5s both;
}
.metric{
  flex:1;
  padding:20px 24px;
  border-right:1px solid var(--border);
  position:relative;
}
.metric:last-child{border-right:none}
.metric::before{
  content:'';
  position:absolute;top:0;left:0;right:0;
  height:2px;
  background:linear-gradient(90deg,transparent,rgba(26,107,255,0.6),transparent);
  opacity:0;transition:opacity .3s;
}
.metric:hover::before{opacity:1}
.metric-val{
  font-size:30px;
  font-weight:900;
  letter-spacing:-1.5px;
  line-height:1;
  margin-bottom:4px;
  background:linear-gradient(135deg,#fff,rgba(180,210,255,.7));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}
.metric-key{
  font-size:11.5px;
  font-weight:500;
  color:var(--mist);
  letter-spacing:.4px;
  text-transform:uppercase;
  font-family:'DM Mono',monospace;
}

/* ─ RIGHT SIDE: CARD STACK ─ */
.hero-right{
  display:flex;
  flex-direction:column;
  gap:16px;
  animation:fadeUp .8s .4s both;
}

/* floating chat card */
.chat-card{
  background:var(--card-bg);
  backdrop-filter:blur(24px);
  border:1px solid var(--border);
  border-radius:var(--r-lg);
  overflow:hidden;
  box-shadow:
    0 0 0 1px rgba(26,107,255,.06),
    0 32px 64px rgba(0,0,0,.65),
    0 0 100px rgba(26,107,255,.06) inset;
  position:relative;
}
.chat-card::before{
  content:'';
  position:absolute;top:0;left:0;right:0;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(0,229,255,.5),transparent);
}

.cc-header{
  padding:16px 20px;
  display:flex;align-items:center;gap:12px;
  border-bottom:1px solid var(--border);
  background:rgba(26,107,255,.05);
}
.cc-dot-row{display:flex;gap:6px;margin-right:4px}
.cc-dot{
  width:10px;height:10px;border-radius:50%;
}
.cc-dot:nth-child(1){background:#ff5f57}
.cc-dot:nth-child(2){background:#febc2e}
.cc-dot:nth-child(3){background:#28c840}

.cc-title{
  font-size:13px;font-weight:700;
  margin-left:4px;
}
.cc-sub{font-size:11px;color:var(--mist);margin-top:1px}

.cc-live{
  margin-left:auto;
  display:flex;align-items:center;gap:6px;
  font-size:11px;font-weight:600;
  color:#22c55e;
  font-family:'DM Mono',monospace;
}
.live-dot{
  width:6px;height:6px;
  background:#22c55e;
  border-radius:50%;
  animation:blink 1.4s ease infinite;
  box-shadow:0 0 6px #22c55e;
}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}

.cc-body{
  padding:18px 18px 4px;
  display:flex;flex-direction:column;gap:12px;
}

.cc-msg{
  display:flex;gap:10px;align-items:flex-end;
}
.cc-msg.u{flex-direction:row-reverse}

.cc-av{
  width:30px;height:30px;
  border-radius:9px;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
  font-size:14px;
}
.cc-av.ai{background:linear-gradient(135deg,#1a6bff,#5b3fd4)}
.cc-av.hu{background:rgba(255,255,255,.08);border:1px solid var(--border)}

.cc-bub{
  padding:10px 14px;
  border-radius:14px;
  font-size:13px;
  line-height:1.65;
  max-width:80%;
}
.cc-msg.b .cc-bub{
  background:rgba(12,22,48,.95);
  border:1px solid rgba(26,107,255,.15);
  color:var(--white);
  border-bottom-left-radius:3px;
}
.cc-msg.u .cc-bub{
  background:linear-gradient(135deg,#1a6bff,#5b3fd4);
  color:white;
  border-bottom-right-radius:3px;
}

/* typing anim */
.cc-typing{
  display:flex;gap:4px;padding:12px 14px;
  background:rgba(12,22,48,.95);
  border:1px solid rgba(26,107,255,.15);
  border-radius:14px;border-bottom-left-radius:3px;
  width:fit-content;
}
.cc-typing span{
  width:5px;height:5px;
  background:var(--electric);
  border-radius:50%;
  animation:typingBounce 1.1s ease-in-out infinite;
  opacity:.6;
}
.cc-typing span:nth-child(2){animation-delay:.15s}
.cc-typing span:nth-child(3){animation-delay:.3s}
@keyframes typingBounce{0%,80%,100%{transform:translateY(0)}40%{transform:translateY(-5px);opacity:1}}

.cc-chips{
  display:flex;flex-wrap:wrap;gap:7px;
  padding:14px 18px;
}
.cc-chip{
  background:rgba(26,107,255,.1);
  border:1px solid rgba(26,107,255,.22);
  color:var(--electric);
  font-size:11.5px;font-weight:600;
  padding:5px 13px;border-radius:100px;
  font-family:'Cabinet Grotesk',sans-serif;
  letter-spacing:.2px;
  cursor:pointer;
  transition:all .2s;
}
.cc-chip:hover{
  background:rgba(26,107,255,.22);
  border-color:rgba(0,229,255,.45);
  transform:translateY(-1px);
}

.cc-input-row{
  margin:0 16px 16px;
  display:flex;gap:8px;align-items:center;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  border-radius:100px;
  padding:10px 10px 10px 18px;
}
.cc-input-row span{
  flex:1;font-size:12px;color:rgba(180,210,255,.25);
}
.cc-send-btn{
  width:30px;height:30px;
  background:linear-gradient(135deg,#1a6bff,#5b3fd4);
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;box-shadow:0 2px 10px rgba(26,107,255,.4);
}

/* mini stat card */
.mini-cards{
  display:grid;grid-template-columns:1fr 1fr;
  gap:12px;
}
.mini-card{
  background:var(--card-bg);
  border:1px solid var(--border);
  border-radius:var(--r-md);
  padding:18px 20px;
  position:relative;overflow:hidden;
  transition:border-color .3s, transform .3s;
}
.mini-card:hover{
  border-color:rgba(26,107,255,.35);
  transform:translateY(-2px);
}
.mini-card-icon{
  font-size:22px;margin-bottom:10px;
}
.mini-card-val{
  font-size:22px;font-weight:900;
  letter-spacing:-1px;line-height:1;
  margin-bottom:4px;
}
.mini-card-val.c1{color:var(--electric)}
.mini-card-val.c2{color:var(--gold)}
.mini-card-val.c3{color:#a78bfa}
.mini-card-val.c4{color:#4ade80}
.mini-card-lbl{
  font-size:11px;color:var(--mist);
  font-weight:500;letter-spacing:.3px;
}
.mini-card-bar{
  position:absolute;bottom:0;left:0;
  height:2px;
  background:linear-gradient(90deg,var(--blue),var(--electric));
  border-radius:0 0 0 var(--r-md);
  animation:barGrow 2s 1s both;
}
@keyframes barGrow{from{width:0}to{width:75%}}

/* ═══════════════════════════════════
   MARQUEE STRIP
═══════════════════════════════════ */
.marquee-wrap{
  width:100%;overflow:hidden;
  padding:18px 0;
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
  background:rgba(26,107,255,.03);
  position:relative;
}
.marquee-wrap::before,.marquee-wrap::after{
  content:'';
  position:absolute;top:0;bottom:0;width:120px;
  z-index:2;pointer-events:none;
}
.marquee-wrap::before{left:0;background:linear-gradient(90deg,var(--ink),transparent)}
.marquee-wrap::after{right:0;background:linear-gradient(-90deg,var(--ink),transparent)}

.marquee-track{
  display:flex;gap:0;
  animation:marquee 28s linear infinite;
  white-space:nowrap;
  width:max-content;
}
.marquee-item{
  display:inline-flex;align-items:center;gap:8px;
  padding:0 32px;
  font-size:12.5px;
  font-weight:600;
  color:var(--mist);
  letter-spacing:.5px;
  text-transform:uppercase;
  font-family:'DM Mono',monospace;
}
.marquee-sep{
  width:4px;height:4px;
  background:rgba(26,107,255,.6);
  border-radius:50%;
  flex-shrink:0;
}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

/* ═══════════════════════════════════
   FEATURES
═══════════════════════════════════ */
.section{
  padding:120px 56px;
  max-width:1320px;
  margin:0 auto;
}

.section-pre{
  font-family:'DM Mono',monospace;
  font-size:10px;
  letter-spacing:3px;
  text-transform:uppercase;
  color:var(--electric);
  margin-bottom:16px;
  opacity:.8;
}

.section-h{
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:clamp(32px,3.5vw,54px);
  font-weight:900;
  letter-spacing:-1.8px;
  line-height:1.05;
  margin-bottom:16px;
}

.section-sub{
  font-size:16px;
  color:var(--mist);
  line-height:1.8;
  max-width:520px;
  margin-bottom:64px;
  font-weight:400;
}

/* bento grid */
.bento{
  display:grid;
  grid-template-columns:repeat(12,1fr);
  grid-template-rows:auto auto;
  gap:16px;
}

.bento-cell{
  background:var(--card-bg);
  border:1px solid var(--border);
  border-radius:var(--r-lg);
  padding:36px;
  position:relative;
  overflow:hidden;
  transition:border-color .3s, transform .35s cubic-bezier(.22,1,.36,1);
}
.bento-cell:hover{
  border-color:rgba(26,107,255,.3);
  transform:translateY(-4px);
}

/* top highlight line */
.bento-cell::after{
  content:'';
  position:absolute;top:0;left:0;right:0;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(0,229,255,.5),transparent);
  opacity:0;transition:opacity .3s;
}
.bento-cell:hover::after{opacity:1}

.bc-1{grid-column:span 5}
.bc-2{grid-column:span 7}
.bc-3{grid-column:span 4}
.bc-4{grid-column:span 4}
.bc-5{grid-column:span 4}

.bento-icon{
  width:52px;height:52px;
  background:rgba(26,107,255,.1);
  border:1px solid rgba(26,107,255,.2);
  border-radius:15px;
  display:flex;align-items:center;justify-content:center;
  font-size:24px;
  margin-bottom:24px;
}

.bento-num{
  font-family:'DM Mono',monospace;
  font-size:10px;
  letter-spacing:2px;
  color:var(--electric);
  opacity:.6;
  margin-bottom:10px;
}

.bento-title{
  font-size:20px;
  font-weight:800;
  letter-spacing:-.4px;
  margin-bottom:10px;
  color:var(--white);
  line-height:1.2;
}

.bento-desc{
  font-size:14px;
  color:var(--mist);
  line-height:1.75;
  font-weight:400;
}

/* big cell special: visual embed */
.bento-visual{
  margin-top:28px;
  background:rgba(4,8,15,.6);
  border:1px solid var(--border);
  border-radius:var(--r-md);
  padding:20px;
  font-family:'DM Mono',monospace;
  font-size:12px;
  color:rgba(180,210,255,.5);
  line-height:2;
}
.bento-visual .hl{color:var(--electric)}
.bento-visual .hl2{color:#a78bfa}
.bento-visual .hl3{color:#4ade80}

/* speed ring */
.speed-ring{
  margin-top:24px;
  position:relative;
  width:120px;height:120px;
}
.speed-ring svg{transform:rotate(-90deg)}
.speed-label{
  position:absolute;
  top:50%;left:50%;
  transform:translate(-50%,-50%);
  text-align:center;
}
.speed-label .val{
  font-size:26px;font-weight:900;
  letter-spacing:-1px;color:var(--white);
  line-height:1;display:block;
}
.speed-label .unit{
  font-size:10px;color:var(--mist);
  font-family:'DM Mono',monospace;
  letter-spacing:1px;
}

/* dept tags */
.dept-tags{
  display:flex;flex-wrap:wrap;gap:8px;
  margin-top:24px;
}
.dept-tag{
  display:inline-flex;align-items:center;gap:8px;
  padding:8px 16px;
  border:1px solid rgba(255,255,255,.08);
  border-radius:100px;
  font-size:12.5px;font-weight:600;
  color:var(--mist);
  background:rgba(255,255,255,.03);
  transition:all .2s;
}
.dept-tag:hover{
  border-color:rgba(26,107,255,.4);
  color:var(--white);
  background:rgba(26,107,255,.08);
}
.dept-tag-dot{
  width:6px;height:6px;border-radius:50%;
}

/* ═══════════════════════════════════
   CTA SECTION
═══════════════════════════════════ */
.cta-section{
  margin:0 56px 100px;
  border-radius:var(--r-xl);
  overflow:hidden;
  position:relative;
}

.cta-inner{
  position:relative;z-index:1;
  padding:80px 72px;
  display:grid;
  grid-template-columns:1fr auto;
  align-items:center;
  gap:48px;
}

.cta-bg{
  position:absolute;inset:0;
  background:linear-gradient(135deg,#0a1628,#0d1f40,#110e2e);
  z-index:0;
}
.cta-bg::before{
  content:'';
  position:absolute;
  width:600px;height:600px;
  background:radial-gradient(circle,rgba(26,107,255,.18),transparent 65%);
  top:-200px;right:-100px;
}
.cta-bg::after{
  content:'';
  position:absolute;
  width:400px;height:400px;
  background:radial-gradient(circle,rgba(91,63,212,.14),transparent 65%);
  bottom:-100px;left:-50px;
}
.cta-border{
  position:absolute;inset:0;
  border-radius:var(--r-xl);
  border:1px solid rgba(26,107,255,.2);
  z-index:2;pointer-events:none;
}
.cta-border::before{
  content:'';
  position:absolute;top:0;left:10%;right:10%;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(0,229,255,.6),transparent);
}

.cta-h{
  font-size:clamp(28px,3vw,46px);
  font-weight:900;
  letter-spacing:-1.5px;
  line-height:1.08;
  margin-bottom:16px;
}
.cta-p{
  font-size:16px;color:var(--mist);
  line-height:1.7;max-width:440px;
}
.cta-actions{
  display:flex;gap:12px;align-items:center;
  flex-shrink:0;flex-direction:column;
}
.cta-actions .btn{width:100%;justify-content:center}

/* ═══════════════════════════════════
   FOOTER
═══════════════════════════════════ */
footer{
  border-top:1px solid var(--border);
  padding:28px 56px;
  display:flex;align-items:center;
  justify-content:space-between;
  font-size:13px;
  color:rgba(180,210,255,.3);
}
footer .footer-right{
  display:flex;gap:32px;
}
footer a{
  color:rgba(180,210,255,.3);
  transition:color .2s;
  font-weight:500;
}
footer a:hover{color:var(--mist)}

/* ═══════════════════════════════════
   ANIMATIONS
═══════════════════════════════════ */
@keyframes fadeUp{
  from{opacity:0;transform:translateY(28px)}
  to{opacity:1;transform:translateY(0)}
}
@keyframes fadeIn{
  from{opacity:0}to{opacity:1}
}

.reveal{
  opacity:0;transform:translateY(22px);
  transition:opacity .7s cubic-bezier(.22,1,.36,1), transform .7s cubic-bezier(.22,1,.36,1);
}
.reveal.on{opacity:1;transform:translateY(0)}

/* ═══════════════════════════════════
   RESPONSIVE
═══════════════════════════════════ */
@media(max-width:1100px){
  .hero{grid-template-columns:1fr;padding:100px 32px 60px}
  .hero-right{max-width:520px;margin:0 auto}
  .bento{grid-template-columns:1fr 1fr}
  .bc-1,.bc-2,.bc-3,.bc-4,.bc-5{grid-column:span 1}
  nav{padding:0 32px}
  .section{padding:80px 32px}
  .cta-section{margin:0 32px 80px}
  .cta-inner{grid-template-columns:1fr;padding:52px 40px}
  .cta-actions{flex-direction:row}
  footer{padding:24px 32px}
}
@media(max-width:640px){
  .hero-metrics{flex-direction:column}
  .metric{border-right:none;border-bottom:1px solid var(--border)}
  .metric:last-child{border-bottom:none}
  .bento{grid-template-columns:1fr}
  .mini-cards{grid-template-columns:1fr 1fr}
  .nav-links .nav-link{display:none}
  footer{flex-direction:column;gap:16px;text-align:center}
  footer .footer-right{flex-wrap:wrap;justify-content:center;gap:16px}
}

</style>
</head>
<body>

<!-- Custom cursor -->
<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curRing"></div>

<!-- Orb canvas -->
<canvas id="orb-canvas"></canvas>

<div class="page">

<!-- ══════════════════ NAV ══════════════════ -->
<nav id="navbar">
  <div class="nav-logo">
    <div class="logo-mark">
      <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="lg1" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">
            <stop stop-color="#1a6bff"/>
            <stop offset="1" stop-color="#5b3fd4"/>
          </linearGradient>
        </defs>
        <rect width="40" height="40" rx="10" fill="url(#lg1)"/>
        <path d="M12 14h16M12 20h10M12 26h13" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
        <circle cx="30" cy="26" r="5" fill="#00e5ff"/>
        <path d="M28 26l1.5 1.5L32 24" stroke="#080f1e" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
    <div class="logo-text">
      <div class="logo-name">Didimax Berjangka</div>
      <div class="logo-tagline">AI · KMS Platform</div>
    </div>
  </div>
  <div class="nav-links">
    <a href="#features" class="nav-link">Fitur</a>
    <a href="#about" class="nav-link">Tentang</a>
    <a href="/login" class="btn btn-outline" style="font-size:13.5px;padding:9px 20px">Login</a>
    <a href="/chatbot" class="btn btn-fill" style="font-size:13.5px;padding:9px 22px">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
      Chatbot
    </a>
  </div>
</nav>

<!-- ══════════════════ HERO ══════════════════ -->
<section class="hero" style="max-width:100%;padding-left:56px;padding-right:56px">
  <div>
    <!-- eyebrow -->
    <div class="eyebrow">
      <div class="eyebrow-track">
        <span class="eyebrow-badge">NEW</span>
        <span class="eyebrow-text">KMS Platform v2.0 — Sekarang Aktif</span>
      </div>
    </div>

    <h1 class="hero-h1">
      Informasi Tepat<br>
      <span class="line-italic">Seketika,</span><br>
      Berbasis AI
    </h1>

    <p class="hero-p">
      Platform Knowledge Management berbasis kecerdasan buatan untuk seluruh divisi perusahaan. Jawaban akurat dari dokumen resmi, tersedia 24 jam nonstop.
    </p>

    <div class="hero-actions">
      <a href="/chatbot" class="btn btn-fill btn-hero">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        Mulai Chat Sekarang
      </a>
      <a href="/login" class="btn btn-outline btn-hero">
        Masuk ke Akun
      </a>
    </div>

    <div class="hero-metrics">
      <div class="metric">
        <div class="metric-val">99.2%</div>
        <div class="metric-key">Akurasi</div>
      </div>
      <div class="metric">
        <div class="metric-val">&lt;0.8s</div>
        <div class="metric-key">Respons</div>
      </div>
      <div class="metric">
        <div class="metric-val">24/7</div>
        <div class="metric-key">Aktif</div>
      </div>
      <div class="metric">
        <div class="metric-val">5+</div>
        <div class="metric-key">Divisi</div>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="hero-right">
    <!-- Chat card -->
    <div class="chat-card">
      <div class="cc-header">
        <div class="cc-dot-row">
          <div class="cc-dot"></div>
          <div class="cc-dot"></div>
          <div class="cc-dot"></div>
        </div>
        <div class="cc-av ai" style="font-size:13px">🤖</div>
        <div>
          <div class="cc-title">AI Assistant</div>
          <div class="cc-sub">Didimax KMS · v2.0</div>
        </div>
        <div class="cc-live">
          <div class="live-dot"></div>
          LIVE
        </div>
      </div>

      <div class="cc-body">
        <div class="cc-msg b">
          <div class="cc-av ai">🤖</div>
          <div class="cc-bub">Halo! 👋 Saya siap membantu. Apa yang ingin Anda ketahui hari ini?</div>
        </div>
        <div class="cc-msg u">
          <div class="cc-av hu">👤</div>
          <div class="cc-bub">Apa prosedur pengajuan cuti tahunan?</div>
        </div>
        <div class="cc-msg b">
          <div class="cc-av ai">🤖</div>
          <div class="cc-bub">Berdasarkan dokumen HRD, pengajuan cuti dilakukan minimal <strong>3 hari kerja</strong> sebelumnya melalui sistem HRIS. Disetujui oleh atasan langsung.</div>
        </div>
        <div class="cc-msg b">
          <div class="cc-av ai">🤖</div>
          <div class="cc-typing">
            <span></span><span></span><span></span>
          </div>
        </div>
      </div>

      <div class="cc-chips">
        <span class="cc-chip">📋 HRD</span>
        <span class="cc-chip">⚖️ Legal</span>
        <span class="cc-chip">💻 IT</span>
        <span class="cc-chip">🛡️ CSO</span>
        <span class="cc-chip">🏢 Profil</span>
      </div>

      <div class="cc-input-row">
        <span>Tulis pertanyaan Anda...</span>
        <div class="cc-send-btn">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="white"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </div>
      </div>
    </div>

    <!-- mini cards -->
    <div class="mini-cards">
      <div class="mini-card">
        <div class="mini-card-icon">⚡</div>
        <div class="mini-card-val c1">0.8s</div>
        <div class="mini-card-lbl">Avg. Response</div>
        <div class="mini-card-bar"></div>
      </div>
      <div class="mini-card">
        <div class="mini-card-icon">📂</div>
        <div class="mini-card-val c2">500+</div>
        <div class="mini-card-lbl">Dokumen Terindeks</div>
      </div>
      <div class="mini-card">
        <div class="mini-card-icon">🧠</div>
        <div class="mini-card-val c3">GPT-4</div>
        <div class="mini-card-lbl">AI Engine</div>
      </div>
      <div class="mini-card">
        <div class="mini-card-icon">🔒</div>
        <div class="mini-card-val c4">AES</div>
        <div class="mini-card-lbl">Enkripsi Data</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ MARQUEE ══════════════════ -->
<div class="marquee-wrap">
  <div class="marquee-track" id="marqueeTrack">
    <!-- JS clones for seamless loop -->
  </div>
</div>

<!-- ══════════════════ FEATURES ══════════════════ -->
<section class="section" id="features">
  <div class="section-pre reveal">// 001 — Capabilities</div>
  <h2 class="section-h reveal">Platform lengkap<br>untuk semua kebutuhan</h2>
  <p class="section-sub reveal">Dibangun di atas model AI generasi terbaru, KMS Didimax memberikan jawaban dari dokumen internal secara instan.</p>

  <div class="bento">

    <!-- cell 1: NLP -->
    <div class="bento-cell bc-1 reveal">
      <div class="bento-num">// 01</div>
      <div class="bento-icon">🧠</div>
      <div class="bento-title">Natural Language Understanding</div>
      <div class="bento-desc">Tanya dalam bahasa sehari-hari. AI memahami konteks, sinonim, dan maksud pertanyaan Anda — bukan sekadar keyword search.</div>
      <div class="bento-visual">
        <span class="hl">query</span>(<span class="hl3">"cuti tahunan prosedur"</span>)<br>
        → <span class="hl2">intent</span>: <span class="hl3">leave_policy</span><br>
        → <span class="hl2">dept</span>: <span class="hl3">HRD</span><br>
        → <span class="hl2">confidence</span>: <span class="hl">98.4%</span>
      </div>
    </div>

    <!-- cell 2: multi dept -->
    <div class="bento-cell bc-2 reveal">
      <div class="bento-num">// 02</div>
      <div class="bento-icon">🗂️</div>
      <div class="bento-title">Cakupan Seluruh Divisi</div>
      <div class="bento-desc">Satu platform untuk semua divisi perusahaan. Dokumen diindeks otomatis dan selalu diperbarui secara real-time.</div>
      <div class="dept-tags">
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#60a5fa"></span>HRD & Rekrutmen</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#a78bfa"></span>Legal & Kepatuhan</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#34d399"></span>IT & Infrastruktur</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#fb923c"></span>CSO & Keamanan</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#f472b6"></span>Profil Perusahaan</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#facc15"></span>Layanan & Produk</span>
      </div>
    </div>

    <!-- cell 3: speed -->
    <div class="bento-cell bc-3 reveal" style="display:flex;flex-direction:column;align-items:flex-start">
      <div class="bento-num">// 03</div>
      <div class="bento-icon">⚡</div>
      <div class="bento-title">Respons Kilat</div>
      <div class="bento-desc">Rata-rata kurang dari satu detik.</div>
      <div class="speed-ring" style="margin-top:auto">
        <svg viewBox="0 0 120 120" width="120" height="120">
          <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(26,107,255,.12)" stroke-width="8"/>
          <circle cx="60" cy="60" r="50" fill="none" stroke="url(#speedGrad)" stroke-width="8"
            stroke-dasharray="314" stroke-dashoffset="78" stroke-linecap="round">
            <animate attributeName="stroke-dashoffset" from="314" to="78" dur="1.8s" fill="freeze" begin="0.5s"/>
          </circle>
          <defs>
            <linearGradient id="speedGrad" x1="0" y1="0" x2="1" y2="0">
              <stop stop-color="#1a6bff"/><stop offset="1" stop-color="#00e5ff"/>
            </linearGradient>
          </defs>
        </svg>
        <div class="speed-label">
          <span class="val">&lt;1s</span>
          <span class="unit">RESPONSE</span>
        </div>
      </div>
    </div>

    <!-- cell 4: security -->
    <div class="bento-cell bc-4 reveal">
      <div class="bento-num">// 04</div>
      <div class="bento-icon">🔐</div>
      <div class="bento-title">Keamanan Enterprise</div>
      <div class="bento-desc">Autentikasi multi-faktor, enkripsi AES-256, dan log akses lengkap untuk audit keamanan data perusahaan.</div>
    </div>

    <!-- cell 5: analytics -->
    <div class="bento-cell bc-5 reveal">
      <div class="bento-num">// 05</div>
      <div class="bento-icon">📊</div>
      <div class="bento-title">Analitik & Insight</div>
      <div class="bento-desc">Pantau pertanyaan paling sering, waktu respons, dan kebutuhan dokumen baru melalui dashboard admin.</div>
    </div>

  </div>
</section>

<!-- ══════════════════ CTA ══════════════════ -->
<div class="cta-section reveal" id="about">
  <div class="cta-bg"></div>
  <div class="cta-border"></div>
  <div class="cta-inner">
    <div>
      <div class="section-pre" style="margin-bottom:20px">// Mulai Sekarang</div>
      <h2 class="cta-h">
        Siap mengakses<br>
        <em style="font-family:'Instrument Serif',serif;font-style:italic;background:linear-gradient(90deg,#00e5ff,#1a6bff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">semua informasi</em><br>
        perusahaan?
      </h2>
      <p class="cta-p" style="margin-top:16px">Mulai chat sekarang dan temukan jawaban dari ribuan halaman dokumen internal dalam hitungan detik.</p>
    </div>
    <div class="cta-actions">
      <a href="/chatbot" class="btn btn-fill" style="padding:16px 36px;font-size:15px;font-weight:800;white-space:nowrap">
        🚀 &nbsp;Mulai Chat Gratis
      </a>
      <a href="/login" class="btn btn-outline" style="padding:15px 30px;font-size:14px;white-space:nowrap">
        Login ke Dashboard
      </a>
    </div>
  </div>
</div>

<!-- ══════════════════ FOOTER ══════════════════ -->
<footer>
  <div>
    <div style="font-weight:700;color:rgba(180,210,255,.5);margin-bottom:4px;font-size:13px">DIDIMAX BERJANGKA</div>
    <div>© 2025 AI Knowledge Management System</div>
  </div>
  <div class="footer-right">
    <a href="#">Kebijakan Privasi</a>
    <a href="#">Syarat Penggunaan</a>
    <a href="/chatbot">Chatbot</a>
    <a href="/login">Login</a>
  </div>
</footer>

</div><!-- /page -->

<!-- ══════════════════ SCRIPTS ══════════════════ -->
<script>

/* ── CURSOR ── */
const cur = document.getElementById('cur');
const curRing = document.getElementById('curRing');
let mx=0,my=0,rx=0,ry=0;

document.addEventListener('mousemove', e => {
  mx = e.clientX; my = e.clientY;
  cur.style.left = mx+'px'; cur.style.top = my+'px';
});

(function animCursor(){
  rx += (mx-rx)*0.12; ry += (my-ry)*0.12;
  curRing.style.left = rx+'px'; curRing.style.top = ry+'px';
  requestAnimationFrame(animCursor);
})();

document.querySelectorAll('a,button,.cc-chip,.dept-tag,.mini-card,.bento-cell').forEach(el=>{
  el.addEventListener('mouseenter',()=>{
    cur.style.width='16px'; cur.style.height='16px';
    curRing.style.width='52px'; curRing.style.height='52px';
  });
  el.addEventListener('mouseleave',()=>{
    cur.style.width='10px'; cur.style.height='10px';
    curRing.style.width='36px'; curRing.style.height='36px';
  });
});

/* ── ORB CANVAS ── */
const canvas = document.getElementById('orb-canvas');
const ctx = canvas.getContext('2d');
let W,H;

function setSize(){
  W = canvas.width = window.innerWidth;
  H = canvas.height = window.innerHeight;
}
setSize();
window.addEventListener('resize', setSize);

const orbs = [
  {x:.15,y:.2,r:.32,color:'rgba(26,107,255,0.1)',vx:.00008,vy:.00006},
  {x:.82,y:.75,r:.28,color:'rgba(91,63,212,0.12)',vx:-.00007,vy:.00005},
  {x:.5,y:.5,r:.22,color:'rgba(0,229,255,0.06)',vx:.00005,vy:-.00007},
];
let t=0;

function drawOrbs(){
  ctx.clearRect(0,0,W,H);
  t+=1;
  orbs.forEach(o=>{
    const x=(o.x + Math.sin(t*o.vx*1000)*0.06)*W;
    const y=(o.y + Math.cos(t*o.vy*1000)*0.05)*H;
    const r=o.r*Math.max(W,H);
    const g=ctx.createRadialGradient(x,y,0,x,y,r);
    g.addColorStop(0,o.color);
    g.addColorStop(1,'transparent');
    ctx.fillStyle=g;
    ctx.fillRect(0,0,W,H);
  });
  requestAnimationFrame(drawOrbs);
}
drawOrbs();

/* ── NAVBAR SCROLL ── */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll',()=>{
  navbar.classList.toggle('scrolled', window.scrollY > 30);
});

/* ── MARQUEE ── */
const items = [
  '🧠 Natural Language AI',
  '📂 Multi-Divisi',
  '⚡ Respons &lt;1 Detik',
  '🔐 Enkripsi AES-256',
  '🌐 Akses 24/7',
  '📊 Analytics Dashboard',
  '🤖 GPT-4 Powered',
  '🏢 Knowledge Base',
  '✅ 99% Akurasi',
];

const track = document.getElementById('marqueeTrack');
const html = items.map(i=>`<span class="marquee-item">${i}<span class="marquee-sep"></span></span>`).join('');
track.innerHTML = html + html; // duplicate for seamless

/* ── SCROLL REVEAL ── */
const obs = new IntersectionObserver(entries=>{
  entries.forEach((e,i)=>{
    if(e.isIntersecting){
      setTimeout(()=>e.target.classList.add('on'), i*60);
    }
  });
},{threshold:0.1});

document.querySelectorAll('.reveal').forEach((el,i)=>{
  el.style.transitionDelay = (i * 0.055)+'s';
  obs.observe(el);
});

</script>
</body>
</html>