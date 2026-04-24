{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password — AI KMS Didimax</title>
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
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html,body{height:100%}

body{
  background:var(--ink);
  font-family:'Cabinet Grotesk',sans-serif;
  display:flex;align-items:center;justify-content:center;
  min-height:100vh;overflow:hidden;
  -webkit-font-smoothing:antialiased;
}

#bg{position:fixed;inset:0;z-index:0;pointer-events:none}

body::before{
  content:'';position:fixed;inset:0;
  background-image:
    linear-gradient(rgba(26,107,255,0.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(26,107,255,0.04) 1px,transparent 1px);
  background-size:44px 44px;
  z-index:1;pointer-events:none;
}

.wrapper{
  position:relative;z-index:2;
  width:100%;max-width:420px;padding:20px;
  animation:rise .7s cubic-bezier(.22,1,.36,1) both;
}
@keyframes rise{from{opacity:0;transform:translateY(32px)}to{opacity:1;transform:translateY(0)}}

.card{
  background:var(--card);
  backdrop-filter:blur(28px) saturate(1.4);
  -webkit-backdrop-filter:blur(28px) saturate(1.4);
  border:1px solid var(--border);
  border-radius:28px;
  padding:40px 36px 36px;
  box-shadow:0 0 0 1px rgba(26,107,255,0.07),0 40px 80px rgba(0,0,0,0.65);
  position:relative;overflow:hidden;
}
.card::before{
  content:'';position:absolute;top:0;left:10%;right:10%;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(0,229,255,0.55),transparent);
}

/* back link */
.back-link{
  display:inline-flex;align-items:center;gap:6px;
  font-size:12.5px;font-weight:700;
  color:var(--mist);text-decoration:none;
  margin-bottom:28px;
  transition:color .2s;
  font-family:'DM Mono',monospace;
  letter-spacing:.3px;
  text-transform:uppercase;
}
.back-link:hover{color:var(--white)}
.back-arrow{transition:transform .2s}
.back-link:hover .back-arrow{transform:translateX(-3px)}

/* icon area */
.icon-area{
  display:flex;flex-direction:column;align-items:center;
  gap:14px;margin-bottom:28px;
}
.icon-circle{
  width:68px;height:68px;
  background:linear-gradient(135deg,rgba(26,107,255,0.2),rgba(91,63,212,0.2));
  border:1px solid rgba(26,107,255,0.3);
  border-radius:20px;
  display:flex;align-items:center;justify-content:center;
  font-size:32px;
  animation:iconPop .5s .3s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes iconPop{from{opacity:0;transform:scale(.6)}to{opacity:1;transform:scale(1)}}

.icon-title{
  font-size:22px;font-weight:900;letter-spacing:-.5px;
  color:var(--white);text-align:center;line-height:1;
}
.icon-desc{
  font-size:14px;color:var(--mist);
  text-align:center;line-height:1.7;max-width:300px;
  font-weight:400;
}

/* success state */
.success-box{
  display:none;
  flex-direction:column;align-items:center;
  gap:16px;text-align:center;padding:8px 0;
}
.success-box.show{display:flex}
.form-box.hide{display:none}

.success-icon{
  width:72px;height:72px;
  background:rgba(34,197,94,0.12);
  border:1px solid rgba(34,197,94,0.3);
  border-radius:20px;
  display:flex;align-items:center;justify-content:center;
  font-size:34px;
  animation:iconPop .5s ease both;
}
.success-title{font-size:20px;font-weight:900;color:var(--white)}
.success-desc{font-size:14px;color:var(--mist);line-height:1.7;max-width:290px}
.success-email{
  font-family:'DM Mono',monospace;
  font-size:13px;font-weight:500;
  color:var(--cyan);
  background:rgba(0,229,255,0.08);
  border:1px solid rgba(0,229,255,0.2);
  padding:8px 16px;border-radius:100px;
}

/* form */
label{
  display:block;font-size:12px;font-weight:700;
  letter-spacing:.6px;text-transform:uppercase;
  color:var(--mist);margin-bottom:8px;
  font-family:'DM Mono',monospace;
}

input[type=email]{
  width:100%;
  background:rgba(255,255,255,0.05);
  border:1px solid var(--border);
  border-radius:14px;padding:13px 18px;
  font-family:'Cabinet Grotesk',sans-serif;
  font-size:15px;font-weight:500;
  color:var(--white);outline:none;
  transition:border-color .2s,box-shadow .2s,background .2s;
  -webkit-appearance:none;margin-bottom:22px;
}
input::placeholder{color:rgba(180,210,255,0.25)}
input:focus{
  border-color:rgba(26,107,255,0.55);
  background:rgba(26,107,255,0.07);
  box-shadow:0 0 0 4px rgba(26,107,255,0.1);
}

.btn-submit{
  width:100%;padding:14px;border:none;border-radius:14px;
  background:linear-gradient(135deg,var(--blue),var(--violet));
  color:white;font-family:'Cabinet Grotesk',sans-serif;
  font-size:15px;font-weight:800;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:9px;
  transition:all .25s cubic-bezier(.22,1,.36,1);
  box-shadow:0 6px 24px rgba(26,107,255,0.4);
  position:relative;overflow:hidden;
}
.btn-submit::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(255,255,255,0.12),transparent);
  opacity:0;transition:opacity .2s;
}
.btn-submit:hover::after{opacity:1}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(26,107,255,0.55)}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none}

.spinner{
  width:17px;height:17px;
  border:2.5px solid rgba(255,255,255,0.3);
  border-top-color:white;
  border-radius:50%;
  animation:spin .7s linear infinite;
  display:none;
}
@keyframes spin{to{transform:rotate(360deg)}}

.help-text{
  font-size:12px;color:rgba(180,210,255,0.25);
  text-align:center;margin-top:18px;
  font-family:'DM Mono',monospace;letter-spacing:.3px;
}

</style>
</head>
<body>

<canvas id="bg"></canvas>

<div class="wrapper">
  <div class="card">

    <a href="{{ route('login') }}" class="back-link">
      <span class="back-arrow">←</span> Kembali Login
    </a>

    {{-- SUCCESS STATE --}}
    <div class="success-box" id="successBox">
      <div class="success-icon">📬</div>
      <div class="success-title">Email Terkirim!</div>
      <div class="success-desc">Link reset password telah dikirim ke</div>
      <div class="success-email" id="sentEmail"></div>
      <div class="success-desc" style="font-size:13px;margin-top:4px">Periksa inbox atau folder spam Anda. Link berlaku selama <strong style="color:var(--white)">60 menit</strong>.</div>
    </div>

    {{-- FORM STATE --}}
    <div class="form-box" id="formBox">
      <div class="icon-area">
        <div class="icon-circle">🔑</div>
        <div class="icon-title">Lupa Password?</div>
        <div class="icon-desc">Masukkan email terdaftar Anda. Kami akan kirimkan link untuk membuat password baru.</div>
      </div>

      @if(session('status'))
      <div style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.3);color:#86efac;font-size:13.5px;font-weight:500;margin-bottom:20px">
        ✅ <span>{{ session('status') }}</span>
      </div>
      @endif

      @if($errors->any())
      <div style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:12px;background:rgba(255,77,109,0.12);border:1px solid rgba(255,77,109,0.3);color:#ffb3c1;font-size:13.5px;font-weight:500;margin-bottom:20px">
        ⚠️ <span>{{ $errors->first() }}</span>
      </div>
      @endif

      <form method="POST" action="{{ route('password.email') }}" onsubmit="handleSubmit(event)" id="forgotForm">
        @csrf
        <label>Alamat Email</label>
        <input
          type="email"
          name="email"
          id="emailInput"
          placeholder="nama@perusahaan.com"
          value="{{ old('email') }}"
          autocomplete="email"
          required
        >

        <button type="submit" class="btn-submit" id="submitBtn">
          <span id="btnText">Kirim Link Reset</span>
          <div class="spinner" id="spinner"></div>
        </button>
      </form>
    </div>

    <div class="help-text">© 2026 · AI KMS · Didimax Berjangka</div>
  </div>
</div>

<script>
/* BG */
const canvas=document.getElementById('bg'),ctx=canvas.getContext('2d');
let W,H;
function sz(){W=canvas.width=innerWidth;H=canvas.height=innerHeight}
sz();addEventListener('resize',sz);
const orbs=[{x:.2,y:.3,r:.35,c:'rgba(26,107,255,0.11)',t:0,s:.0003},{x:.8,y:.7,r:.3,c:'rgba(91,63,212,0.13)',t:1.5,s:.0004}];
(function d(){ctx.clearRect(0,0,W,H);orbs.forEach(o=>{o.t+=o.s;const x=(o.x+Math.sin(o.t)*.07)*W,y=(o.y+Math.cos(o.t)*.06)*H,r=o.r*Math.max(W,H),g=ctx.createRadialGradient(x,y,0,x,y,r);g.addColorStop(0,o.c);g.addColorStop(1,'transparent');ctx.fillStyle=g;ctx.fillRect(0,0,W,H)});requestAnimationFrame(d)})();

function handleSubmit(e){
  const btn=document.getElementById('submitBtn');
  const txt=document.getElementById('btnText');
  const sp=document.getElementById('spinner');
  txt.textContent='Mengirim...';
  sp.style.display='block';
  btn.disabled=true;
}
</script>
</body>
</html>