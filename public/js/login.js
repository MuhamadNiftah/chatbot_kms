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
  setTimeout(() => { btn.disabled=true; }, 50);
}