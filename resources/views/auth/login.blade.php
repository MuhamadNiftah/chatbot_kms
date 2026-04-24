{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — AI KMS Didimax</title>
<link href="https://fonts.googleapis.com/css2?family=Cabinet+Grotesk:wght@400;500;700;800;900&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>

:root {
  --ink:    #03070f;
  --card:   rgba(8,16,34,0.82);
  --blue:   #1a6bff;
  --cyan:   #00e5ff;
  --violet: #5b3fd4;
  --white:  #f0f6ff;
  --mist:   rgba(180,210,255,0.5);
  --border: rgba(255,255,255,0.08);
  --err:    #ff4d6d;
  --ok:     #22c55e;
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html,body{height:100%}

body{
  background:var(--ink);
  font-family:'Cabinet Grotesk',sans-serif;
  display:flex;align-items:center;justify-content:center;
  min-height:100vh;
  overflow:hidden;
  -webkit-font-smoothing:antialiased;
}

/* ── BG CANVAS ── */
#bg{position:fixed;inset:0;z-index:0;pointer-events:none}

/* ── GRID OVERLAY ── */
body::before{
  content:'';position:fixed;inset:0;
  background-image:
    linear-gradient(rgba(26,107,255,0.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(26,107,255,0.04) 1px,transparent 1px);
  background-size:44px 44px;
  z-index:1;pointer-events:none;
}

/* ── WRAPPER ── */
.wrapper{
  position:relative;z-index:2;
  width:100%;max-width:420px;
  padding:20px;
  animation:rise .7s cubic-bezier(.22,1,.36,1) both;
}
@keyframes rise{from{opacity:0;transform:translateY(32px)}to{opacity:1;transform:translateY(0)}}

/* ── CARD ── */
.card{
  background:var(--card);
  backdrop-filter:blur(28px) saturate(1.4);
  -webkit-backdrop-filter:blur(28px) saturate(1.4);
  border:1px solid var(--border);
  border-radius:28px;
  padding:40px 36px 36px;
  box-shadow:
    0 0 0 1px rgba(26,107,255,0.07),
    0 40px 80px rgba(0,0,0,0.65),
    0 0 80px rgba(26,107,255,0.06) inset;
  position:relative;overflow:hidden;
}
/* top glow line */
.card::before{
  content:'';position:absolute;top:0;left:10%;right:10%;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(0,229,255,0.55),transparent);
}

/* ── LOGO AREA ── */
.logo-wrap{
  display:flex;flex-direction:column;align-items:center;
  gap:14px;margin-bottom:32px;
}
.logo-icon{
  width:56px;height:56px;
  background:linear-gradient(135deg,var(--blue),var(--violet));
  border-radius:16px;
  display:flex;align-items:center;justify-content:center;
  font-size:26px;
  box-shadow:0 8px 28px rgba(26,107,255,0.45);
  animation:iconPop .5s .3s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes iconPop{from{opacity:0;transform:scale(.6)}to{opacity:1;transform:scale(1)}}

.logo-title{
  font-size:22px;font-weight:900;
  letter-spacing:-0.5px;
  color:var(--white);
  line-height:1;
}
.logo-sub{
  font-family:'DM Mono',monospace;
  font-size:10px;letter-spacing:2.5px;
  text-transform:uppercase;
  color:var(--cyan);
  opacity:.65;
  margin-top:2px;
}

/* ── ALERT ── */
.alert{
  display:flex;align-items:flex-start;gap:10px;
  padding:12px 16px;
  border-radius:12px;
  font-size:13.5px;
  font-weight:500;
  margin-bottom:20px;
  animation:shakeX .5s ease;
}
@keyframes shakeX{
  0%,100%{transform:translateX(0)}
  20%,60%{transform:translateX(-6px)}
  40%,80%{transform:translateX(6px)}
}
.alert-err{background:rgba(255,77,109,0.12);border:1px solid rgba(255,77,109,0.3);color:#ffb3c1}
.alert-ok{background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.3);color:#86efac}
.alert-icon{flex-shrink:0;margin-top:1px}

/* ── FORM ── */
.field{margin-bottom:18px;position:relative}

label{
  display:block;
  font-size:12px;font-weight:700;
  letter-spacing:.6px;text-transform:uppercase;
  color:var(--mist);
  margin-bottom:8px;
  font-family:'DM Mono',monospace;
}

.input-wrap{position:relative}

input[type=email],
input[type=password],
input[type=text]{
  width:100%;
  background:rgba(255,255,255,0.05);
  border:1px solid var(--border);
  border-radius:14px;
  padding:13px 18px;
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:15px;font-weight:500;
  color:var(--white);
  outline:none;
  transition:border-color .2s, box-shadow .2s, background .2s;
  -webkit-appearance:none;
}
input::placeholder{color:rgba(180,210,255,0.25)}
input:focus{
  border-color:rgba(26,107,255,0.55);
  background:rgba(26,107,255,0.07);
  box-shadow:0 0 0 4px rgba(26,107,255,0.1);
}
input.error{border-color:rgba(255,77,109,0.5);background:rgba(255,77,109,0.06)}

.eye-btn{
  position:absolute;right:14px;top:50%;
  transform:translateY(-50%);
  background:none;border:none;
  cursor:pointer;font-size:16px;
  color:rgba(180,210,255,0.35);
  transition:color .2s;padding:4px;
  display:flex;align-items:center;
}
.eye-btn:hover{color:var(--mist)}

/* ── SUBMIT BTN ── */
.btn-submit{
  width:100%;
  padding:14px;
  border:none;border-radius:14px;
  background:linear-gradient(135deg,var(--blue),var(--violet));
  color:white;
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:15px;font-weight:800;
  letter-spacing:.2px;
  cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:9px;
  transition:all .25s cubic-bezier(.22,1,.36,1);
  box-shadow:0 6px 24px rgba(26,107,255,0.4);
  position:relative;overflow:hidden;
  margin-top:8px;
}
.btn-submit::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(255,255,255,0.12),transparent);
  opacity:0;transition:opacity .2s;
}
.btn-submit:hover::after{opacity:1}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(26,107,255,0.55)}
.btn-submit:active{transform:translateY(0)}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none}

.spinner{
  width:17px;height:17px;
  border:2.5px solid rgba(255,255,255,0.3);
  border-top-color:white;
  border-radius:50%;
  animation:spin .7s linear infinite;
  display:none;flex-shrink:0;
}
@keyframes spin{to{transform:rotate(360deg)}}

/* ── FOOTER ── */
.card-footer{
  margin-top:24px;
  text-align:center;
  font-size:12px;
  color:rgba(180,210,255,0.25);
  font-family:'DM Mono',monospace;
  letter-spacing:.5px;
}

</style>
</head>
<body>

<canvas id="bg"></canvas>

<div class="wrapper">
  <div class="card">

    <div class="logo-wrap">
      <div class="logo-icon">🤖</div>
      <div>
        <div class="logo-title">AI KMS Login</div>
        <div class="logo-sub">Didimax Berjangka</div>
      </div>
    </div>

    {{-- Error --}}
    @if(session('error'))
    <div class="alert alert-err">
      <span class="alert-icon">⚠️</span>
      <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Success --}}
    @if(session('status'))
    <div class="alert alert-ok">
      <span class="alert-icon">✅</span>
      <span>{{ session('status') }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" onsubmit="handleSubmit(event)" novalidate>
      @csrf

      <div class="field">
        <label>Email</label>
        <input
          type="email"
          name="email"
          placeholder="nama@perusahaan.com"
          value="{{ old('email') }}"
          autocomplete="email"
          required
          class="{{ $errors->has('email') ? 'error' : '' }}"
        >
      </div>

      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <input
            type="password"
            name="password"
            id="passwordField"
            placeholder="••••••••"
            autocomplete="current-password"
            required
            class="{{ $errors->has('password') ? 'error' : '' }}"
          >
          <button type="button" class="eye-btn" onclick="togglePwd()" id="eyeBtn" title="Tampilkan password">
            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit" id="submitBtn">
        <span id="btnText">Masuk</span>
        <div class="spinner" id="spinner"></div>
      </button>
    </form>

    <div class="card-footer">© 2026 · AI Chatbot KMS · v2.0</div>
  </div>
</div>

<script>
/* BG ORBS */
const canvas=document.getElementById('bg'),ctx=canvas.getContext('2d');
let W,H;
function sz(){W=canvas.width=window.innerWidth;H=canvas.height=window.innerHeight}
sz();window.addEventListener('resize',sz);
const orbs=[
  {x:.15,y:.25,r:.38,c:'rgba(26,107,255,0.13)',t:0,st:.0004},
  {x:.85,y:.7,r:.32,c:'rgba(91,63,212,0.14)',t:2,st:.0003},
];
(function draw(){
  ctx.clearRect(0,0,W,H);
  orbs.forEach(o=>{
    o.t+=o.st;
    const x=(o.x+Math.sin(o.t)*.07)*W, y=(o.y+Math.cos(o.t)*.06)*H, r=o.r*Math.max(W,H);
    const g=ctx.createRadialGradient(x,y,0,x,y,r);
    g.addColorStop(0,o.c);g.addColorStop(1,'transparent');
    ctx.fillStyle=g;ctx.fillRect(0,0,W,H);
  });
  requestAnimationFrame(draw);
})();

/* TOGGLE PASSWORD */
function togglePwd(){
  const f=document.getElementById('passwordField');
  const isText=f.type==='text';
  f.type=isText?'password':'text';
  document.getElementById('eyeIcon').innerHTML=isText
    ?'<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
    :'<line x1="1" y1="1" x2="23" y2="23"/><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24M10.73 5.08A10 10 0 0 1 12 5c7 0 11 7 11 7a13.16 13.16 0 0 1-1.67 2.68M6.61 6.61A13.526 13.526 0 0 0 1 12s4 7 11 7a9.74 9.74 0 0 0 5.39-1.61"/>';
}

/* LOADING */
function handleSubmit(e){
  const btn=document.getElementById('submitBtn');
  const txt=document.getElementById('btnText');
  const sp=document.getElementById('spinner');
  txt.textContent='Memverifikasi...';
  sp.style.display='block';
  btn.disabled=true;
}
</script>
</body>
</html>