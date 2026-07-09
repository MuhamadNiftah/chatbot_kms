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