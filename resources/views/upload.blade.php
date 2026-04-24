<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Dokumen — AI KMS</title>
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

/* ── ALERTS ── */
.alert {
  padding: 12px 18px; border-radius: 12px; margin-bottom: 16px;
  font-size: 13px; position: relative; z-index: 1;
  animation: fadeUp 0.4s ease both;
}
.alert-success { background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25); color: var(--success); }
.alert-danger  { background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.25); color: var(--danger); }

@keyframes fadeUp { from { opacity:0; transform: translateY(16px); } to { opacity:1; transform: translateY(0); } }

/* ── UPLOAD CARD ── */
.upload-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 32px;
  max-width: 580px;
  position: relative; z-index: 1;
  animation: fadeUp 0.5s 0.1s ease both;
}

/* ── FIELD ── */
.field { margin-bottom: 22px; }
.field label {
  display: block;
  font-family: 'JetBrains Mono', monospace;
  font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--muted); margin-bottom: 8px;
}
.field input[type=text] {
  width: 100%; background: var(--surface2);
  border: 1px solid var(--border); border-radius: 12px;
  padding: 11px 16px; font-family: 'Syne', sans-serif;
  font-size: 13.5px; color: var(--text); outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.field input[type=text]::placeholder { color: var(--muted); }
.field input[type=text]:focus {
  border-color: rgba(59,130,246,0.45);
  box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}

/* ── DROP ZONE ── */
.drop-zone {
  border: 2px dashed rgba(59,130,246,0.3);
  border-radius: 16px;
  padding: 40px 24px;
  text-align: center;
  cursor: pointer;
  transition: all 0.25s;
  background: rgba(59,130,246,0.03);
  position: relative;
}
.drop-zone:hover, .drop-zone.dragover {
  border-color: var(--accent);
  background: rgba(59,130,246,0.08);
}
.drop-zone.has-file {
  border-color: rgba(52,211,153,0.4);
  background: rgba(52,211,153,0.05);
}

.drop-icon {
  font-size: 36px; margin-bottom: 12px;
  display: block;
  transition: transform 0.3s;
}
.drop-zone:hover .drop-icon { transform: translateY(-4px); }

.drop-title { font-size: 14px; font-weight: 700; margin-bottom: 5px; }
.drop-sub { font-size: 12px; color: var(--muted); font-family: 'JetBrains Mono', monospace; }

/* ── FILE PREVIEW ── */
.file-preview {
  display: none;
  align-items: center; gap: 12px;
  background: var(--surface2);
  border: 1px solid rgba(52,211,153,0.2);
  border-radius: 12px;
  padding: 12px 16px;
  margin-top: 14px;
}
.file-preview.show { display: flex; }
.file-ico {
  width: 38px; height: 38px; border-radius: 9px;
  background: rgba(59,130,246,0.1);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; flex-shrink: 0;
}
.file-info { flex: 1; }
.file-name { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 320px; }
.file-size { font-size: 11px; color: var(--muted); font-family: 'JetBrains Mono', monospace; margin-top: 2px; }
.file-remove {
  background: none; border: none; color: var(--muted);
  cursor: pointer; font-size: 16px; padding: 4px;
  transition: color 0.2s;
}
.file-remove:hover { color: var(--danger); }

/* ── PROGRESS ── */
.progress-wrap { margin-bottom: 22px; display: none; }
.progress-wrap.show { display: block; }
.progress-label {
  display: flex; justify-content: space-between;
  font-family: 'JetBrains Mono', monospace;
  font-size: 10px; color: var(--muted); margin-bottom: 7px;
}
.progress-track {
  height: 6px; border-radius: 99px;
  background: rgba(255,255,255,0.05);
  overflow: hidden;
}
.progress-bar {
  height: 100%; border-radius: 99px; width: 0%;
  background: linear-gradient(90deg, var(--accent), var(--cyan));
  transition: width 0.15s ease;
  position: relative; overflow: hidden;
}
.progress-bar::after {
  content: '';
  position: absolute; top: 0; left: -100%; right: 0; bottom: 0;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
  animation: shimmer 1.5s infinite;
}
@keyframes shimmer { to { left: 200%; } }

/* ── SUBMIT ── */
.btn-submit {
  width: 100%; padding: 14px;
  border-radius: 14px; border: none;
  background: linear-gradient(135deg, var(--accent), var(--violet));
  color: white; font-family: 'Syne', sans-serif;
  font-size: 14px; font-weight: 800;
  cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
  transition: all 0.25s;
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
  animation: spin 0.7s linear infinite;
  display: none;
}
@keyframes spin { to { transform: rotate(360deg); } }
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
  <a href="/upload"     class="nav-item active"><span class="nav-icon">📄</span> Upload Dokumen</a>
  <a href="/update"     class="nav-item"><span class="nav-icon">✏️</span> Update Pengetahuan</a>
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
    <h1>📄 Upload Dokumen</h1>
    <p>Upload PDF untuk diproses dan divektorkan</p>
  </div>

  {{-- Pesan sukses --}}
  @if(session('success'))
  <div class="alert alert-success">✅ {{ session('success') }}</div>
  @endif

  {{-- Pesan error --}}
  @if(session('error'))
  <div class="alert alert-danger">⚠️ {{ session('error') }}</div>
  @endif

  {{-- Validasi error --}}
  @if($errors->any())
  <div class="alert alert-danger">
    @foreach($errors->all() as $error)
      <div>⚠️ {{ $error }}</div>
    @endforeach
  </div>
  @endif

  <div class="upload-card">
    <form method="POST" action="/upload" enctype="multipart/form-data" onsubmit="handleSubmit(event)">
      @csrf

      <!-- Nama Dokumen -->
      <div class="field">
        <label>Nama Dokumen</label>
        <input type="text" name="nama_dokumen" placeholder="Contoh: SOP IT Support 2024" value="{{ old('nama_dokumen') }}" required>
      </div>

      <!-- Drop Zone -->
      <div class="field">
        <label>File PDF</label>
        <div class="drop-zone" id="dropZone"
          onclick="document.getElementById('fileInput').click()"
          ondragover="onDragOver(event)"
          ondragleave="onDragLeave(event)"
          ondrop="onDrop(event)">
          <span class="drop-icon" id="dropIcon">📂</span>
          <div class="drop-title" id="dropTitle">Klik atau drag file ke sini</div>
          <div class="drop-sub">Format PDF · Maksimal 2MB</div>
        </div>

        <input type="file" id="fileInput" name="file" accept=".pdf" style="display:none;" onchange="onFileChange(this)" required>

        <!-- File Preview -->
        <div class="file-preview" id="filePreview">
          <div class="file-ico">📄</div>
          <div class="file-info">
            <div class="file-name" id="fileName">—</div>
            <div class="file-size" id="fileSize">—</div>
          </div>
          <button type="button" class="file-remove" onclick="removeFile()" title="Hapus file">✕</button>
        </div>
      </div>

      <!-- Progress -->
      <div class="progress-wrap" id="progressWrap">
        <div class="progress-label">
          <span>Mengupload...</span>
          <span id="progressPct">0%</span>
        </div>
        <div class="progress-track">
          <div class="progress-bar" id="progressBar"></div>
        </div>
      </div>

      <!-- Submit -->
      <button type="submit" class="btn-submit" id="submitBtn">
        <span id="btnText">🚀 Upload Dokumen</span>
        <div class="spinner" id="spinner"></div>
      </button>
    </form>
  </div>

</main>

<script>
function formatSize(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / 1048576).toFixed(1) + ' MB';
}

function onFileChange(input) {
  const file = input.files[0];
  if (!file) return;
  showFile(file);
}

function showFile(file) {
  document.getElementById('dropZone').classList.add('has-file');
  document.getElementById('dropIcon').textContent = '✅';
  document.getElementById('dropTitle').textContent = 'File dipilih';
  document.getElementById('fileName').textContent = file.name;
  document.getElementById('fileSize').textContent = formatSize(file.size);
  document.getElementById('filePreview').classList.add('show');
}

function removeFile() {
  document.getElementById('fileInput').value = '';
  document.getElementById('dropZone').classList.remove('has-file');
  document.getElementById('dropIcon').textContent = '📂';
  document.getElementById('dropTitle').textContent = 'Klik atau drag file ke sini';
  document.getElementById('filePreview').classList.remove('show');
}

function onDragOver(e) {
  e.preventDefault();
  document.getElementById('dropZone').classList.add('dragover');
}
function onDragLeave(e) {
  document.getElementById('dropZone').classList.remove('dragover');
}
function onDrop(e) {
  e.preventDefault();
  document.getElementById('dropZone').classList.remove('dragover');
  const file = e.dataTransfer.files[0];
  if (file && file.type === 'application/pdf') {
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('fileInput').files = dt.files;
    showFile(file);
  }
}

function handleSubmit(e) {
  const btn = document.getElementById('submitBtn');
  const txt = document.getElementById('btnText');
  const sp  = document.getElementById('spinner');
  const pw  = document.getElementById('progressWrap');
  const pb  = document.getElementById('progressBar');
  const pct = document.getElementById('progressPct');

  txt.style.display = 'none';
  sp.style.display  = 'block';
  btn.disabled = true;
  pw.classList.add('show');

  let w = 0;
  const iv = setInterval(() => {
    if (w >= 90) { clearInterval(iv); return; }
    w += Math.random() * 12;
    if (w > 90) w = 90;
    pb.style.width = w.toFixed(0) + '%';
    pct.textContent = w.toFixed(0) + '%';
  }, 200);
}
</script>

</body>
</html>