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