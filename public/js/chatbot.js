const API_URL = "/proxy/chat";
const SAVE_CHAT_URL = "/api/save-chat";

// 1 session = 1 conversation_id, dibuat sekali saat halaman dibuka
const SESSION_ID = Math.random().toString(36).substring(2, 10);

async function loadModels() {
  try {
    const res = await fetch("/proxy/llm");
    const data = await res.json();
    if (data.models && data.models.length > 0) {
      const sel = document.getElementById("llmModel");
      sel.innerHTML = "";
      data.models.forEach(m => {
        const opt = document.createElement("option");
        opt.value = m.model_name;
        opt.textContent = m.model_name;
        sel.appendChild(opt);
      });
    }
  } catch (e) { console.error("Load models error:", e); }
}
loadModels();

let userName = "";
let userDivision = "";
let greeted = false;
let introStep = 1; // 1: Ask Name, 2: Ask Division, 0: Normal Chat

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
    if (data.status === "ok" || data.status === "success") {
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
    greeted = true;
    introStep = 1;
  }, 400);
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

  if (introStep === 1) {
    userName = msg;
    input.value = "";
    addMsg(msg, "user");
    
    setTimeout(() => {
      addMsg(`Salam kenal, ${userName}! 😊 Selanjutnya, dari divisi mana Anda berasal?`, "bot");
      introStep = 2;
    }, 600);
    return;
  }

  if (introStep === 2) {
    userDivision = msg;
    input.value = "";
    addMsg(msg, "user");
    
    setTimeout(() => {
      const botReply = `Terima kasih, ${userName} dari Divisi ${userDivision}! \n\nSaya siap membantu Anda. Berikut adalah beberapa topik yang bisa Anda tanyakan:`;
      addMsg(botReply, "bot");
      saveChatToDb("Perkenalan", `User: ${userName}, Divisi: ${userDivision}`);
      showMainMenu(400);
      introStep = 0; 
    }, 700);
    return;
  }

  addMsg(msg, "user");
  input.value = "";
  showTyping();

  try {
    const model = document.getElementById("llmModel").value;
    const res = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message: msg, conversation_id: SESSION_ID, model: model })
    });
    if (!res.ok) throw new Error(`API Error: ${res.status} ${res.statusText}`);
    const data = await res.json();
    removeTyping();
    if (!data.reply) throw new Error("No reply from API");

    const reply = data.reply.replace(/\*+/g,"").replace(/•/g,"–").trim();
    typeEffect(reply);
    // Chat sudah otomatis tersimpan di FastAPI saat /chat, backup via saveChatToDb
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
    const model = document.getElementById("llmModel").value;
    const res = await fetch(API_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message: question, conversation_id: SESSION_ID, model: model })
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
    { label: "🏢 Profil",              query: "Jelaskan profil perusahaan" },
    { label: "🎯 Visi & Misi",         query: "Sebutkan visi dan misi perusahaan" },
    { label: "📖 Sejarah",             query: "Ceritakan sejarah perusahaan" },
    { label: "🗂️ Struktur Organisasi", query: "Bagaimana struktur organisasi perusahaan?" },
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