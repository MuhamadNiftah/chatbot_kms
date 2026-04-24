<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KMS Assistant</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #060d1a;
  --card: rgba(8,16,32,0.92);
  --surface: rgba(255,255,255,0.04);
  --surface2: rgba(255,255,255,0.07);
  --border: rgba(255,255,255,0.07);
  --border2: rgba(0,200,255,0.15);
  --accent: #00c8ff;
  --accent2: #7c5cfc;
  --green: #22d3a5;
  --text: #e8f1ff;
  --muted: rgba(180,210,255,0.45);
  --bot-bg: rgba(12,24,50,0.95);
  --user-a: #0ea5e9;
  --user-b: #6366f1;
  --radius: 20px;
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

body {
  background: var(--bg);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Plus Jakarta Sans', sans-serif;
  overflow: hidden;
}

/* ambient bg */
.bg-ambient {
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 0;
  overflow: hidden;
}
.bg-ambient::before {
  content: '';
  position: absolute;
  width: 600px; height: 600px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(0,200,255,0.06) 0%, transparent 70%);
  top: -100px; left: -150px;
  animation: drift1 18s ease-in-out infinite alternate;
}
.bg-ambient::after {
  content: '';
  position: absolute;
  width: 500px; height: 500px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(124,92,252,0.07) 0%, transparent 70%);
  bottom: -80px; right: -100px;
  animation: drift2 22s ease-in-out infinite alternate;
}
@keyframes drift1 { from{transform:translate(0,0)} to{transform:translate(60px,40px)} }
@keyframes drift2 { from{transform:translate(0,0)} to{transform:translate(-50px,-30px)} }

/* grid */
.bg-grid {
  position: fixed;
  inset: 0;
  background-image: linear-gradient(rgba(0,200,255,0.025) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(0,200,255,0.025) 1px, transparent 1px);
  background-size: 44px 44px;
  pointer-events: none;
  z-index: 0;
}

/* wrapper */
.wrap {
  position: relative;
  z-index: 1;
  width: 600px;
  height: 90vh;
  max-height: 720px;
  animation: appear 0.7s cubic-bezier(0.22,1,0.36,1) both;
}
@keyframes appear {
  from{opacity:0;transform:translateY(32px) scale(0.97)}
  to{opacity:1;transform:translateY(0) scale(1)}
}

/* container */
.container {
  width: 100%; height: 100%;
  background: var(--card);
  backdrop-filter: blur(32px) saturate(1.5);
  -webkit-backdrop-filter: blur(32px) saturate(1.5);
  border-radius: var(--radius);
  border: 1px solid var(--border);
  box-shadow:
    0 0 0 1px rgba(0,200,255,0.06),
    0 40px 100px rgba(0,0,0,0.75),
    inset 0 1px 0 rgba(255,255,255,0.06);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

/* header */
.header {
  padding: 18px 26px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: 14px;
  background: rgba(0,200,255,0.03);
  flex-shrink: 0;
}
.hicon {
  width: 44px; height: 44px;
  background: linear-gradient(135deg, #0ea5e9 0%, #7c5cfc 100%);
  border-radius: 13px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  box-shadow: 0 6px 20px rgba(14,165,233,0.3);
  flex-shrink: 0;
}
.htxt h1 {
  font-family: 'Space Grotesk', sans-serif;
  font-size: 16px; font-weight: 600;
  color: var(--text);
  letter-spacing: -0.2px;
}
.htxt p { font-size: 12px; color: var(--muted); margin-top: 1px; font-weight: 400; }
.hstatus {
  margin-left: auto;
  display: flex; align-items: center; gap: 7px;
  font-size: 12px; color: var(--muted);
}
.dot {
  width: 7px; height: 7px;
  background: var(--green);
  border-radius: 50%;
  box-shadow: 0 0 8px var(--green);
  animation: blink 2.5s infinite;
}
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

/* chat area */
.chatbox {
  flex: 1;
  overflow-y: auto;
  padding: 22px 22px 10px;
  display: flex;
  flex-direction: column;
  gap: 14px;
  scroll-behavior: smooth;
}
.chatbox::-webkit-scrollbar { width: 3px; }
.chatbox::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 3px; }

/* messages */
.msg {
  display: flex;
  align-items: flex-end;
  gap: 10px;
  animation: pop 0.3s cubic-bezier(0.22,1,0.36,1) both;
}
@keyframes pop {
  from{opacity:0;transform:translateY(10px)}
  to{opacity:1;transform:translateY(0)}
}
.msg.user { flex-direction: row-reverse; }

.av {
  width: 32px; height: 32px;
  border-radius: 10px;
  background: linear-gradient(135deg, #0ea5e9, #7c5cfc);
  display: flex; align-items: center; justify-content: center;
  font-size: 15px; flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(14,165,233,0.2);
}
.user .av { background: linear-gradient(135deg, #6366f1, #0ea5e9); }

.bubble {
  padding: 12px 17px;
  border-radius: 17px;
  max-width: 74%;
  font-size: 14px;
  line-height: 1.75;
  white-space: pre-line;
}
.bot .bubble {
  background: var(--bot-bg);
  border: 1px solid rgba(0,200,255,0.1);
  color: var(--text);
  border-bottom-left-radius: 4px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.3);
}
.user .bubble {
  background: linear-gradient(135deg, var(--user-a), var(--user-b));
  color: #fff;
  border-bottom-right-radius: 4px;
  box-shadow: 0 4px 18px rgba(99,102,241,0.35);
}

/* choices */
.choices-wrap {
  padding-left: 42px;
  animation: pop 0.35s 0.1s cubic-bezier(0.22,1,0.36,1) both;
}
.choices-label {
  font-size: 10.5px; font-weight: 600;
  letter-spacing: 1.3px;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 9px;
}
.choices {
  display: flex;
  flex-wrap: wrap;
  gap: 7px;
}
.cbtn {
  background: var(--surface);
  color: var(--text);
  border: 1px solid var(--border2);
  padding: 8px 15px;
  border-radius: 50px;
  font-size: 13px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.18s;
  display: flex; align-items: center; gap: 6px;
}
.cbtn:hover {
  background: rgba(0,200,255,0.1);
  border-color: rgba(0,200,255,0.4);
  color: #d0f5ff;
  transform: translateY(-2px);
  box-shadow: 0 5px 18px rgba(0,200,255,0.12);
}
.cbtn:active { transform: translateY(0); }

/* name input special */
.name-input-wrap {
  padding-left: 42px;
  animation: pop 0.35s 0.15s cubic-bezier(0.22,1,0.36,1) both;
  display: flex; gap: 8px; align-items: center;
}
.name-input {
  background: var(--surface2);
  border: 1px solid var(--border2);
  border-radius: 50px;
  padding: 10px 18px;
  font-size: 13.5px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  color: var(--text);
  outline: none;
  width: 220px;
  transition: all 0.18s;
}
.name-input::placeholder { color: var(--muted); }
.name-input:focus {
  border-color: rgba(0,200,255,0.45);
  background: rgba(0,200,255,0.07);
  box-shadow: 0 0 0 3px rgba(0,200,255,0.07);
}
.name-btn {
  background: linear-gradient(135deg, #0ea5e9, #7c5cfc);
  color: #fff;
  border: none;
  border-radius: 50px;
  padding: 10px 18px;
  font-size: 13px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.18s;
  box-shadow: 0 4px 14px rgba(14,165,233,0.3);
}
.name-btn:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(14,165,233,0.4); }

/* typing */
.typing {
  display: flex; gap: 5px; align-items: center;
  padding: 12px 17px;
  background: var(--bot-bg);
  border: 1px solid rgba(0,200,255,0.1);
  border-radius: 17px;
  border-bottom-left-radius: 4px;
  width: fit-content;
}
.typing span {
  width: 6px; height: 6px;
  background: var(--accent);
  border-radius: 50%;
  animation: bounce 1.2s infinite ease-in-out;
  opacity: 0.6;
}
.typing span:nth-child(2){animation-delay:.2s}
.typing span:nth-child(3){animation-delay:.4s}
@keyframes bounce{0%,80%,100%{transform:translateY(0)}40%{transform:translateY(-7px);opacity:1}}

/* divider */
.divider {
  text-align: center;
  font-size: 11px;
  color: var(--muted);
  position: relative;
  margin: 2px 0;
}
.divider::before, .divider::after {
  content: '';
  position: absolute;
  top: 50%; width: 28%; height: 1px;
  background: var(--border);
}
.divider::before{left:8%} .divider::after{right:8%}

/* input area */
.input-area {
  padding: 14px 18px 18px;
  border-top: 1px solid var(--border);
  background: rgba(0,0,0,0.18);
  flex-shrink: 0;
}
.input-row { display: flex; gap: 10px; align-items: center; }
.ifield {
  flex: 1;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(0,200,255,0.13);
  border-radius: 50px;
  padding: 12px 20px;
  font-size: 14px;
  font-family: 'Plus Jakarta Sans', sans-serif;
  color: var(--text);
  outline: none;
  transition: all 0.18s;
}
.ifield::placeholder { color: var(--muted); }
.ifield:focus {
  border-color: rgba(0,200,255,0.4);
  background: rgba(0,200,255,0.05);
  box-shadow: 0 0 0 3px rgba(0,200,255,0.06);
}
.sbtn {
  width: 44px; height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, #0ea5e9, #6366f1);
  border: none; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  transition: all 0.18s;
  box-shadow: 0 4px 16px rgba(14,165,233,0.35);
  flex-shrink: 0;
}
.sbtn:hover { transform: scale(1.08); box-shadow: 0 6px 22px rgba(14,165,233,0.5); }
.sbtn:active { transform: scale(0.94); }
.sbtn svg { width: 17px; height: 17px; fill: white; transform: translateX(1px); }
</style>
</head>
<body>

<div class="bg-ambient"></div>
<div class="bg-grid"></div>

<div class="wrap">
  <div class="container">

    <div class="header">
      <div class="hicon">🤖</div>
      <div class="htxt">
        <h1>KMS Assistant</h1>
        <p>Knowledge Management System</p>
      </div>
      <div class="hstatus"><div class="dot"></div> Online</div>
    </div>

    <div class="chatbox" id="chatBox"></div>

    <div class="input-area">
      <div class="input-row">
        <input type="text" id="message" class="ifield" placeholder="Tulis pertanyaan Anda..." onkeypress="handleKey(event)">
        <button class="sbtn" onclick="sendMessage()">
          <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
      </div>
    </div>

  </div>
</div>

<script>
const API_URL = "http://localhost:8002/chat";
const SAVE_CHAT_URL = "http://localhost:8000/api/save-chat";

// 1 session = 1 conversation_id, dibuat sekali saat halaman dibuka
const SESSION_ID = Math.random().toString(36).substring(2, 10);

let userName = "";
let greeted = false;

const chatBox = document.getElementById("chatBox");

function scroll() { chatBox.scrollTop = chatBox.scrollHeight; }

function addDivider(text) {
  const d = document.createElement("div");
  d.className = "divider";
  d.textContent = text;
  chatBox.appendChild(d);
  scroll();
}

function addMsg(text, type) {
  const wrap = document.createElement("div");
  wrap.className = `msg ${type}`;
  const av = document.createElement("div");
  av.className = "av";
  av.textContent = type === "bot" ? "🤖" : "👤";
  const bubble = document.createElement("div");
  bubble.className = "bubble";
  bubble.textContent = text;
  wrap.appendChild(av);
  wrap.appendChild(bubble);
  chatBox.appendChild(wrap);
  scroll();
  return bubble;
}

function showTyping() {
  const wrap = document.createElement("div");
  wrap.className = "msg bot";
  wrap.id = "typing";
  const av = document.createElement("div");
  av.className = "av";
  av.textContent = "🤖";
  const dots = document.createElement("div");
  dots.className = "typing";
  dots.innerHTML = "<span></span><span></span><span></span>";
  wrap.appendChild(av);
  wrap.appendChild(dots);
  chatBox.appendChild(wrap);
  scroll();
}

function removeTyping() {
  const el = document.getElementById("typing");
  if (el) el.remove();
}

function typeEffect(text, delay = 0) {
  setTimeout(() => {
    const wrap = document.createElement("div");
    wrap.className = "msg bot";
    const av = document.createElement("div");
    av.className = "av"; av.textContent = "🤖";
    const bubble = document.createElement("div");
    bubble.className = "bubble";
    wrap.appendChild(av); wrap.appendChild(bubble);
    chatBox.appendChild(wrap);
    let i = 0;
    function t() {
      if (i < text.length) { bubble.textContent += text[i++]; setTimeout(t, 11); }
      scroll();
    }
    t();
  }, delay);
}

// ── SAVE CHAT KE DATABASE ──
// Menyimpan ke tabel chat_history dengan kolom: conversation_id, question, answer
async function saveChatToDb(question, answer) {
  try {
    const res = await fetch(SAVE_CHAT_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        conversation_id: SESSION_ID,
        question: question,
        answer: answer
      })
    });
    const data = await res.json();
    if (data.status === "ok") {
      console.log("Chat saved — history_id:", data.history_id);
    } else {
      console.warn("Save chat gagal:", data.message);
    }
  } catch (e) {
    console.error("Save chat error:", e);
  }
}

function addChoices(label, btns, delay = 0) {
  setTimeout(() => {
    const wrap = document.createElement("div");
    wrap.className = "choices-wrap";
    const lbl = document.createElement("div");
    lbl.className = "choices-label"; lbl.textContent = label;
    const row = document.createElement("div");
    row.className = "choices";
    btns.forEach(b => {
      const btn = document.createElement("button");
      btn.className = "cbtn";
      btn.textContent = b.label;
      btn.onclick = () => {
        if (b.fn) b.fn();
        else if (b.query) quickAsk(b.query);
      };
      row.appendChild(btn);
    });
    wrap.appendChild(lbl); wrap.appendChild(row);
    chatBox.appendChild(wrap);
    scroll();
  }, delay);
}

// ── GREETING FLOW ──
function startGreeting() {
  addDivider("Sekarang");
  setTimeout(() => {
    addMsg("Halo! 👋 Selamat datang di KMS Assistant.\n\nSebelum kita mulai, boleh saya tahu nama Anda?", "bot");
    showNameInput();
  }, 400);
}

function showNameInput() {
  setTimeout(() => {
    const wrap = document.createElement("div");
    wrap.className = "name-input-wrap";
    wrap.id = "nameInputWrap";
    const inp = document.createElement("input");
    inp.type = "text"; inp.placeholder = "Nama Anda...";
    inp.className = "name-input"; inp.id = "nameInput";
    inp.addEventListener("keypress", e => { if (e.key === "Enter") submitName(); });
    const btn = document.createElement("button");
    btn.className = "name-btn"; btn.textContent = "Mulai →";
    btn.onclick = submitName;
    wrap.appendChild(inp); wrap.appendChild(btn);
    chatBox.appendChild(wrap);
    inp.focus();
    scroll();
  }, 300);
}

function submitName() {
  const inp = document.getElementById("nameInput");
  const name = inp.value.trim();
  if (!name) { inp.focus(); return; }
  userName = name;

  const wrap = document.getElementById("nameInputWrap");
  if (wrap) wrap.remove();

  addMsg(name, "user");

  setTimeout(() => {
    const botReply = `Halo, ${userName}! 😊 Senang berkenalan dengan Anda.\n\nSaya siap membantu Anda menemukan informasi dari dokumen perusahaan. Silakan pilih topik atau divisi yang ingin Anda tanyakan di bawah ini.`;
    addMsg(botReply, "bot");
    saveChatToDb("Nama saya " + name, botReply);
    showMainMenu();
    greeted = true;
  }, 700);
}

function showMainMenu(delay = 350) {
  addChoices("Pilih topik atau divisi", [
    { label: "🏢 Profil Perusahaan", fn: menuProfil },
    { label: "⚖️ Legal",             fn: () => menuDept("LEGAL") },
    { label: "👥 HRD",               fn: () => menuDept("HRD") },
    { label: "🛡️ CSO",               fn: () => menuDept("CSO") },
    { label: "💻 IT & Jaringan",     fn: menuJaringan },
    { label: "💼 Layanan",           query: "Apa saja layanan perusahaan" },
    { label: "📞 Kontak",            query: "Kontak perusahaan" },
  ], delay);
}

async function sendMessage() {
  const input = document.getElementById("message");
  const msg = input.value.trim();
  if (!msg) return;

  if (!greeted) {
    userName = msg;
    input.value = "";
    addMsg(msg, "user");
    setTimeout(() => {
      const botReply = `Halo, ${userName}! 😊 Senang berkenalan dengan Anda.\n\nSilakan pilih topik atau ketik pertanyaan langsung.`;
      addMsg(botReply, "bot");
      saveChatToDb("Nama saya " + msg, botReply);
      showMainMenu();
      greeted = true;
    }, 600);
    return;
  }

  addMsg(msg, "user");
  input.value = "";
  showTyping();

  try {
    const res = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message: msg })
    });
    if (!res.ok) throw new Error(`API Error: ${res.status} ${res.statusText}`);
    const data = await res.json();
    removeTyping();
    if (!data.reply) throw new Error("No reply from API");

    const reply = data.reply.replace(/\*+/g,"").replace(/•/g,"–").trim();
    typeEffect(reply);
    setTimeout(() => saveChatToDb(msg, reply), 500);

  } catch (error) {
    removeTyping();
    console.error("Chat error:", error);
    const errorMsg = "Maaf, terjadi kesalahan: " + error.message;
    addMsg(errorMsg, "bot");
    saveChatToDb(msg, errorMsg);
  }
}

async function quickAsk(question) {
  if (!question) return;
  addMsg(question, "user");
  showTyping();

  try {
    const res = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message: question })
    });
    if (!res.ok) throw new Error(`API Error: ${res.status} ${res.statusText}`);
    const data = await res.json();
    removeTyping();
    if (!data.reply) throw new Error("No reply from API");

    const reply = data.reply.replace(/\*+/g,"").replace(/•/g,"–").trim();
    typeEffect(reply);
    setTimeout(() => saveChatToDb(question, reply), 500);

    setTimeout(() => {
      addMsg("Ada yang lain bisa saya bantu?", "bot");
      showMainMenu(300);
    }, reply.length * 12 + 800);

  } catch (error) {
    removeTyping();
    console.error("Quick ask error:", error);
    const errorMsg = "Maaf, terjadi kesalahan: " + error.message;
    addMsg(errorMsg, "bot");
    saveChatToDb(question, errorMsg);
  }
}

function handleKey(e) { if (e.key === "Enter") sendMessage(); }

function menuProfil() {
  addMsg("Pilih informasi profil perusahaan yang ingin Anda ketahui:", "bot");
  addChoices("Topik profil", [
    { label: "🏢 Profil",              query: "Profil perusahaan" },
    { label: "🎯 Visi & Misi",         query: "Visi dan misi perusahaan" },
    { label: "📖 Sejarah",             query: "Sejarah perusahaan" },
    { label: "🗂️ Struktur Organisasi", query: "Struktur organisasi perusahaan" },
  ], 200);
}

function menuDept(dept) {
  const maps = {
    LEGAL: [
      { label: "📜 Regulasi",   query: "Regulasi hukum Legal" },
      { label: "🤝 Kontrak",    query: "Kontrak perusahaan Legal" },
      { label: "⚖️ Kepatuhan",  query: "Kepatuhan hukum perusahaan" },
    ],
    HRD: [
      { label: "📋 Rekrutmen",           query: "Proses rekrutmen perusahaan" },
      { label: "📈 Pengembangan Karir",  query: "Pengembangan karir karyawan" },
      { label: "🗓️ Kebijakan Cuti",      query: "Kebijakan cuti karyawan" },
      { label: "💰 Benefit & Tunjangan", query: "Benefit dan tunjangan karyawan" },
    ],
    CSO: [
      { label: "🛡️ Kebijakan Keamanan", query: "Kebijakan keamanan perusahaan CSO" },
      { label: "📊 Laporan CSO",         query: "Laporan keamanan CSO" },
      { label: "🔒 Prosedur Keamanan",   query: "Prosedur keamanan CSO" },
    ]
  };
  const names = { LEGAL: "Legal", HRD: "HRD", CSO: "CSO" };
  addMsg(`Pilih topik divisi ${names[dept]} yang ingin Anda ketahui:`, "bot");
  addChoices(`Topik ${names[dept]}`, maps[dept] || [], 200);
}

function menuJaringan() {
  addMsg("Pilih topik IT & Jaringan yang ingin Anda ketahui:", "bot");
  addChoices("Topik IT & Jaringan", [
    { label: "🔗 Gangguan MPLS",    query: "Gangguan jaringan MPLS" },
    { label: "🌐 Gangguan Internet", query: "Gangguan jaringan internet" },
    { label: "🖧 Gangguan LAN",      query: "Gangguan jaringan LAN" },
    { label: "🔑 Gangguan VPN",      query: "Gangguan jaringan VPN" },
    { label: "✅ Cara Mengatasi",    query: "Cara mengatasi gangguan jaringan perusahaan" },
  ], 200);
}

// start
startGreeting();
</script>
</body>
</html>