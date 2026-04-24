<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Pengetahuan — AI KMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
  --bg:       #080d17;
  --surface:  #0e1626;
  --surface2: #14213a;
  --border:   rgba(99,160,255,0.1);
  --border2:  rgba(99,160,255,0.22);
  --text:     #e8f0ff;
  --muted:    rgba(180,210,255,0.45);
  --accent:   #3b82f6;
  --accent2:  #60a5fa;
  --cyan:     #22d3ee;
  --violet:   #818cf8;
  --success:  #34d399;
  --danger:   #f87171;
}

*,*::before,*::after { margin:0; padding:0; box-sizing:border-box; }
html,body { height:100%; }

body {
  background: var(--bg);
  font-family: 'Syne', sans-serif;
  color: var(--text);
  display: flex;
  overflow: hidden;
  height: 100vh;
}

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 4px; }

/* ── SIDEBAR ── */
.sidebar {
  width: 240px; min-width: 240px;
  background: var(--surface);
  border-right: 1px solid var(--border);
  display: flex; flex-direction: column;
  padding: 28px 16px;
  position: relative; overflow: hidden;
}
.sidebar::before {
  content: ''; position: absolute; top: -60px; left: -60px;
  width: 200px; height: 200px;
  background: radial-gradient(circle, rgba(59,130,246,0.12), transparent 70%);
  pointer-events: none;
}
.brand { display: flex; align-items: center; gap: 10px; padding: 0 8px; margin-bottom: 36px; }
.brand-icon {
  width: 36px; height: 36px;
  background: linear-gradient(135deg, var(--accent), var(--violet));
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; flex-shrink: 0;
  animation: iconPulse 3s ease-in-out infinite;
}
@keyframes iconPulse {
  0%,100% { box-shadow: 0 0 0 0 rgba(59,130,246,0.4); }
  50%      { box-shadow: 0 0 0 8px rgba(59,130,246,0); }
}
.brand-name { font-size: 15px; font-weight: 700; letter-spacing: -0.3px; line-height: 1.1; }
.brand-sub { font-family: 'JetBrains Mono', monospace; font-size: 9px; color: var(--cyan); opacity: 0.7; letter-spacing: 1.5px; text-transform: uppercase; }
.nav-label { font-family: 'JetBrains Mono', monospace; font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); padding: 0 12px; margin-bottom: 8px; }
.nav-item {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px; border-radius: 10px;
  color: var(--muted); text-decoration: none;
  font-size: 13.5px; font-weight: 500;
  transition: all 0.2s; margin-bottom: 2px; position: relative;
}
.nav-item:hover { background: rgba(59,130,246,0.08); color: var(--text); }
.nav-item.active { background: rgba(59,130,246,0.12); color: var(--accent2); }
.nav-item.active::before {
  content: ''; position: absolute; left: 0; top: 20%; bottom: 20%;
  width: 3px; background: var(--accent); border-radius: 0 3px 3px 0;
}
.nav-icon { font-size: 15px; width: 20px; text-align: center; }
.nav-spacer { flex: 1; }
.logout-btn {
  display: flex; align-items: center; gap: 10px; width: 100%;
  padding: 10px 12px; border-radius: 10px;
  border: 1px solid rgba(239,68,68,0.25);
  background: rgba(239,68,68,0.06); color: #f87171;
  font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 600;
  cursor: pointer; transition: all 0.2s;
}
.logout-btn:hover { background: rgba(239,68,68,0.14); border-color: rgba(239,68,68,0.4); }

/* ── MAIN ── */
.main { flex: 1; overflow-y: auto; padding: 32px 36px; position: relative; }
.main::before {
  content: ''; position: fixed; top: 0; right: 0;
  width: 500px; height: 500px;
  background: radial-gradient(ellipse at top right, rgba(59,130,246,0.06), transparent 60%);
  pointer-events: none; z-index: 0;
}

/* ── TOPBAR ── */
.topbar {
  margin-bottom: 28px; position: relative; z-index: 1;
  animation: fadeDown 0.5s ease both;
}
@keyframes fadeDown { from { opacity:0; transform: translateY(-12px); } to { opacity:1; transform: translateY(0); } }
.topbar h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
.topbar p  { font-size: 12px; color: var(--muted); margin-top: 3px; font-family: 'JetBrains Mono', monospace; }

@keyframes fadeUp { from { opacity:0; transform: translateY(16px); } to { opacity:1; transform: translateY(0); } }

/* ── ALERT ── */
.alert {
  display: none; align-items: center; gap: 10px;
  padding: 13px 18px; border-radius: 12px; margin-bottom: 20px;
  font-size: 13px; position: relative; z-index: 1;
  animation: fadeUp 0.4s ease both;
}
.alert.show { display: flex; }
.alert-success { background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25); color: var(--success); }
.alert-danger  { background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.25); color: var(--danger); }

/* ── LAYOUT ── */
.content-wrap {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 20px;
  position: relative; z-index: 1;
  animation: fadeUp 0.5s 0.1s ease both;
}

/* ── FORM CARD ── */
.form-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 28px 30px;
}

.field { margin-bottom: 20px; }
.field label {
  display: block;
  font-family: 'JetBrains Mono', monospace;
  font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--muted); margin-bottom: 8px;
}

.field input,
.field textarea,
.field select {
  width: 100%; background: var(--surface2);
  border: 1px solid var(--border); border-radius: 12px;
  padding: 11px 16px; font-family: 'Syne', sans-serif;
  font-size: 13.5px; color: var(--text); outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.field textarea { resize: vertical; min-height: 130px; line-height: 1.7; }
.field input::placeholder,
.field textarea::placeholder { color: var(--muted); }
.field input:focus,
.field textarea:focus,
.field select:focus {
  border-color: rgba(59,130,246,0.45);
  box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.field select option { background: #1e293b; }

/* char counter */
.field-footer {
  display: flex; justify-content: flex-end;
  margin-top: 5px;
  font-family: 'JetBrains Mono', monospace;
  font-size: 10px; color: var(--muted);
}

/* status toggle */
.status-toggle {
  display: flex; gap: 10px;
}
.status-opt {
  flex: 1; padding: 10px;
  border-radius: 10px; border: 1px solid var(--border);
  background: transparent; color: var(--muted);
  font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 600;
  cursor: pointer; text-align: center; transition: all 0.2s;
}
.status-opt.active-opt {
  background: rgba(52,211,153,0.1);
  border-color: rgba(52,211,153,0.3);
  color: var(--success);
}
.status-opt.inactive-opt.selected {
  background: rgba(248,113,113,0.1);
  border-color: rgba(248,113,113,0.3);
  color: var(--danger);
}

/* ── SUBMIT ── */
.btn-submit {
  width: 100%; padding: 14px; border-radius: 14px; border: none;
  background: linear-gradient(135deg, var(--accent), var(--violet));
  color: white; font-family: 'Syne', sans-serif;
  font-size: 14px; font-weight: 800;
  cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: all 0.25s; margin-top: 8px;
  box-shadow: 0 6px 24px rgba(59,130,246,0.35);
  position: relative; overflow: hidden;
}
.btn-submit::after {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
  opacity: 0; transition: opacity 0.2s;
}
.btn-submit:hover::after { opacity: 1; }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(59,130,246,0.5); }
.btn-submit:active { transform: translateY(0); }
.btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

.spinner {
  width: 16px; height: 16px;
  border: 2px solid rgba(255,255,255,0.3);
  border-top-color: white; border-radius: 50%;
  animation: spin 0.7s linear infinite; display: none;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ── TIPS CARD ── */
.tips-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px; padding: 24px;
  height: fit-content;
}
.tips-title {
  font-size: 13px; font-weight: 700; margin-bottom: 18px;
  display: flex; align-items: center; gap: 8px;
}
.tip-item {
  display: flex; gap: 10px;
  padding: 12px 0; border-bottom: 1px solid var(--border);
  font-size: 12.5px; color: var(--muted); line-height: 1.6;
}
.tip-item:last-child { border-bottom: none; }
.tip-num {
  font-family: 'JetBrains Mono', monospace; font-size: 10px;
  background: rgba(59,130,246,0.12); color: var(--accent2);
  border: 1px solid rgba(59,130,246,0.2);
  border-radius: 6px; padding: 2px 7px;
  height: fit-content; flex-shrink: 0; margin-top: 2px;
}

/* ── RECENT PANEL ── */
.recent-panel {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 16px; overflow: hidden; margin-top: 20px;
  position: relative; z-index: 1;
  animation: fadeUp 0.5s 0.2s ease both;
}
.recent-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 14px 22px; border-bottom: 1px solid var(--border);
}
.recent-title { font-size: 13px; font-weight: 700; }
.recent-badge {
  font-family: 'JetBrains Mono', monospace; font-size: 10px;
  padding: 3px 10px; border-radius: 20px;
  background: rgba(59,130,246,0.12); color: var(--accent2);
  border: 1px solid rgba(59,130,246,0.2);
}
.recent-item {
  display: flex; align-items: center; justify-content: space-between;
  padding: 13px 22px; border-bottom: 1px solid var(--border);
  font-size: 13px; transition: background 0.15s;
}
.recent-item:last-child { border-bottom: none; }
.recent-item:hover { background: rgba(59,130,246,0.05); }
.recent-q { font-weight: 600; }
.recent-meta {
  font-family: 'JetBrains Mono', monospace; font-size: 10px;
  color: var(--muted); margin-top: 2px;
}
.cat-badge {
  font-family: 'JetBrains Mono', monospace; font-size: 10px;
  padding: 3px 10px; border-radius: 20px; flex-shrink: 0;
}
.cat-it      { background: rgba(59,130,246,0.12);  color: var(--accent2); border: 1px solid rgba(59,130,246,0.2); }
.cat-hr      { background: rgba(251,191,36,0.12);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
.cat-finance { background: rgba(52,211,153,0.12);  color: var(--success); border: 1px solid rgba(52,211,153,0.2); }
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="brand">
    <div class="brand-icon">🤖</div>
    <div>
      <div class="brand-name">AI KMS</div>
      <div class="brand-sub">Didimax v2.0</div>
    </div>
  </div>
  <div class="nav-label">Menu</div>
  <a href="/dashboard"  class="nav-item"><span class="nav-icon">⚡</span> Dashboard</a>
  <a href="/knowledge"  class="nav-item"><span class="nav-icon">📚</span> Knowledge Base</a>
  <a href="/upload"     class="nav-item"><span class="nav-icon">📄</span> Upload Dokumen</a>
  <a href="/update"     class="nav-item active"><span class="nav-icon">✏️</span> Update Pengetahuan</a>
  <a href="/monitoring" class="nav-item"><span class="nav-icon">📊</span> Monitoring</a>
  <div class="nav-spacer"></div>
  <form method="POST" action="/logout">
    @csrf
    <button type="submit" class="logout-btn"><span>🚪</span> Logout</button>
  </form>
</aside>

<!-- MAIN -->
<main class="main">

  <div class="topbar">
    <h1>✏️ Update Pengetahuan</h1>
    <p>Tambah atau perbarui pengetahuan untuk AI chatbot</p>
  </div>

  @if(session('success'))
  <div class="alert alert-success show">✅ {{ session('success') }}</div>
  @endif
  @if(session('error'))
  <div class="alert alert-danger show">⚠️ {{ session('error') }}</div>
  @endif
  @if($errors->any())
  <div class="alert alert-danger show">
    @foreach($errors->all() as $err) <div>⚠️ {{ $err }}</div> @endforeach
  </div>
  @endif

  <!-- JS Alert -->
  <div class="alert alert-success" id="jsAlert">✅ Pengetahuan berhasil disimpan!</div>

  <div class="content-wrap">

    <!-- FORM -->
    <div class="form-card">
      <form method="POST" action="/knowledge/store" onsubmit="handleSubmit(event)">
        @csrf

        <div class="field">
          <label>Judul / Pertanyaan</label>
          <input type="text" name="judul" id="judul" placeholder="Contoh: Bagaimana cara reset password?" required>
        </div>

        <div class="field">
          <label>Isi / Jawaban</label>
          <textarea name="isi" id="isi" placeholder="Tulis jawaban lengkap di sini..." required onkeyup="countChars()"></textarea>
          <div class="field-footer"><span id="charCount">0</span> karakter</div>
        </div>

        <div class="field">
          <label>Kategori</label>
          <select name="kategori">
            <option value="IT">IT</option>
            <option value="Support">Support</option>
            <option value="HR">HR</option>
            <option value="Operasional">Operasional</option>
          </select>
        </div>

        <button type="submit" class="btn-submit" id="submitBtn">
          <span id="btnText">💾 Simpan Pengetahuan</span>
          <div class="spinner" id="spinner"></div>
        </button>
      </form>
    </div>

    <!-- TIPS -->
    <div>
      <div class="tips-card">
        <div class="tips-title">💡 Tips Penulisan</div>
        <div class="tip-item">
          <span class="tip-num">01</span>
          <span>Tulis pertanyaan seperti cara user bertanya secara natural.</span>
        </div>
        <div class="tip-item">
          <span class="tip-num">02</span>
          <span>Jawaban yang singkat dan jelas lebih mudah dipahami AI.</span>
        </div>
        <div class="tip-item">
          <span class="tip-num">03</span>
          <span>Gunakan kategori yang tepat agar mudah difilter.</span>
        </div>
        <div class="tip-item">
          <span class="tip-num">04</span>
          <span>Set status Nonaktif jika pengetahuan belum siap digunakan.</span>
        </div>
      </div>
    </div>

  </div>

  <!-- RECENT -->
  <div class="recent-panel">
    <div class="recent-header">
      <span class="recent-title">Pengetahuan Terakhir Ditambah</span>
      <a href="/knowledge" style="font-family:'JetBrains Mono',monospace; font-size:10px; color:var(--accent2); text-decoration:none;">Lihat semua →</a>
    </div>
    <div class="recent-item">
      <div>
        <div class="recent-q">SOP IT Support 2024</div>
        <div class="recent-meta">Ditambah 06 Apr 2026 · Aktif</div>
      </div>
      <span class="cat-badge cat-it">IT Support</span>
    </div>
    <div class="recent-item">
      <div>
        <div class="recent-q">Panduan Reset Password Email</div>
        <div class="recent-meta">Ditambah 05 Apr 2026 · Aktif</div>
      </div>
      <span class="cat-badge cat-it">IT Support</span>
    </div>
    <div class="recent-item">
      <div>
        <div class="recent-q">Prosedur Cuti Karyawan</div>
        <div class="recent-meta">Ditambah 04 Apr 2026 · Aktif</div>
      </div>
      <span class="cat-badge cat-hr">HR</span>
    </div>
  </div>

</main>

<script>
function countChars() {
  document.getElementById('charCount').textContent =
    document.getElementById('isi').value.length;
}

function handleSubmit(e) {
  const btn = document.getElementById('submitBtn');
  const txt = document.getElementById('btnText');
  const sp  = document.getElementById('spinner');
  txt.style.display = 'none';
  sp.style.display  = 'block';
  btn.disabled = true;
}
</script>

</body>
</html>