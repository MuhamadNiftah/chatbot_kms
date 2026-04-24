<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — AI KMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root {
  --bg:       #080d17;
  --surface:  #0e1626;
  --surface2: #14213a;
  --border:   rgba(99,160,255,0.1);
  --border2:  rgba(99,160,255,0.2);
  --text:     #e8f0ff;
  --muted:    rgba(180,210,255,0.45);
  --accent:   #3b82f6;
  --accent2:  #60a5fa;
  --cyan:     #22d3ee;
  --violet:   #818cf8;
  --success:  #34d399;
  --warn:     #fbbf24;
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

.sidebar {
  width: 240px; min-width: 240px;
  background: var(--surface);
  border-right: 1px solid var(--border);
  display: flex; flex-direction: column;
  padding: 28px 16px;
  position: relative; overflow: hidden;
}
.sidebar::before {
  content: '';
  position: absolute; top: -60px; left: -60px;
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
  content: ''; position: absolute;
  left: 0; top: 20%; bottom: 20%;
  width: 3px; background: var(--accent); border-radius: 0 3px 3px 0;
}
.nav-icon { font-size: 15px; width: 20px; text-align: center; }
.nav-spacer { flex: 1; }

.main { flex: 1; overflow-y: auto; padding: 32px 36px; position: relative; }
.main::before {
  content: ''; position: fixed; top: 0; right: 0;
  width: 500px; height: 500px;
  background: radial-gradient(ellipse at top right, rgba(59,130,246,0.06), transparent 60%);
  pointer-events: none; z-index: 0;
}

.topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 36px; position: relative; z-index: 1; }
.topbar-left h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
.topbar-left p { font-size: 13px; color: var(--muted); margin-top: 3px; font-family: 'JetBrains Mono', monospace; }
.topbar-right { display: flex; align-items: center; gap: 12px; }

.status-dot { width: 8px; height: 8px; background: var(--success); border-radius: 50%; animation: blink 2s ease-in-out infinite; }
@keyframes blink { 0%,100% { opacity:1; } 50% { opacity:0.3; } }

.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; position: relative; z-index: 1; }
.stat-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 16px; padding: 20px;
  position: relative; overflow: hidden;
  animation: fadeUp 0.5s ease both;
  transition: border-color 0.2s, transform 0.2s;
}
.stat-card:hover { border-color: var(--border2); transform: translateY(-2px); }
.stat-card:nth-child(1) { animation-delay: 0.05s; }
.stat-card:nth-child(2) { animation-delay: 0.1s; }
.stat-card:nth-child(3) { animation-delay: 0.15s; }
.stat-card:nth-child(4) { animation-delay: 0.2s; }
@keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
.stat-card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 1px; }
.stat-card.blue::after   { background: linear-gradient(90deg, transparent, var(--accent), transparent); }
.stat-card.cyan::after   { background: linear-gradient(90deg, transparent, var(--cyan), transparent); }
.stat-card.violet::after { background: linear-gradient(90deg, transparent, var(--violet), transparent); }
.stat-card.green::after  { background: linear-gradient(90deg, transparent, var(--success), transparent); }
.stat-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 14px; }
.stat-card.blue   .stat-icon { background: rgba(59,130,246,0.12); }
.stat-card.cyan   .stat-icon { background: rgba(34,211,238,0.12); }
.stat-card.violet .stat-icon { background: rgba(129,140,248,0.12); }
.stat-card.green  .stat-icon { background: rgba(52,211,153,0.12); }
.stat-label { font-family: 'JetBrains Mono', monospace; font-size: 10px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; }
.stat-value { font-size: 28px; font-weight: 800; letter-spacing: -1px; line-height: 1; }
.stat-card.blue   .stat-value { color: var(--accent2); }
.stat-card.cyan   .stat-value { color: var(--cyan); }
.stat-card.violet .stat-value { color: var(--violet); }
.stat-card.green  .stat-value { color: var(--success); }
.stat-change { font-size: 11px; color: var(--success); margin-top: 6px; font-family: 'JetBrains Mono', monospace; }

.content-grid { display: grid; grid-template-columns: 1fr 340px; gap: 20px; position: relative; z-index: 1; }
.panel { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 22px; animation: fadeUp 0.5s 0.25s ease both; }
.panel-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
.panel-title { font-size: 14px; font-weight: 700; letter-spacing: -0.2px; }
.panel-badge { font-family: 'JetBrains Mono', monospace; font-size: 10px; padding: 3px 8px; border-radius: 20px; background: rgba(59,130,246,0.12); color: var(--accent2); border: 1px solid rgba(59,130,246,0.2); }

.activity-table { width: 100%; border-collapse: collapse; }
.activity-table th { font-family: 'JetBrains Mono', monospace; font-size: 9px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); text-align: left; padding: 0 0 12px 0; border-bottom: 1px solid var(--border); }
.activity-table td { padding: 12px 0; font-size: 13px; border-bottom: 1px solid var(--border); color: var(--text); }
.activity-table tr:last-child td { border-bottom: none; }
.activity-table tr:hover td { background: rgba(59,130,246,0.04); }
.doc-name { display: flex; align-items: center; gap: 8px; }
.doc-icon { width: 28px; height: 28px; border-radius: 7px; background: rgba(59,130,246,0.1); display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }
.badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; font-family: 'JetBrains Mono', monospace; }
.badge-success { background: rgba(52,211,153,0.12); color: var(--success); border: 1px solid rgba(52,211,153,0.2); }
.badge-warn    { background: rgba(251,191,36,0.12); color: var(--warn); border: 1px solid rgba(251,191,36,0.2); }
.badge-info    { background: rgba(59,130,246,0.12); color: var(--accent2); border: 1px solid rgba(59,130,246,0.2); }

.quick-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
.quick-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; padding: 16px 10px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface2); color: var(--muted); text-decoration: none; font-size: 12px; font-weight: 600; text-align: center; transition: all 0.2s; cursor: pointer; }
.quick-btn:hover { border-color: var(--border2); color: var(--text); background: rgba(59,130,246,0.08); transform: translateY(-2px); }
.quick-btn span { font-size: 22px; }

.status-item { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 13px; }
.status-item:last-child { border-bottom: none; }
.status-left { display: flex; align-items: center; gap: 8px; color: var(--muted); }
.s-dot { width: 7px; height: 7px; border-radius: 50%; }
.s-dot.on   { background: var(--success); box-shadow: 0 0 6px rgba(52,211,153,0.5); }
.s-dot.off  { background: #ef4444; }
.s-dot.idle { background: var(--warn); }
.status-val { font-family: 'JetBrains Mono', monospace; font-size: 11px; color: var(--text); }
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

  <a href="/dashboard" class="nav-item active">
    <span class="nav-icon">⚡</span> Dashboard
  </a>
  <a href="/knowledge" class="nav-item">
    <span class="nav-icon">📚</span> Knowledge Base
  </a>
  <a href="/upload" class="nav-item">
    <span class="nav-icon">📄</span> Upload Dokumen
  </a>
  <a href="/update" class="nav-item">
    <span class="nav-icon">✏️</span> Update Pengetahuan
  </a>
  <a href="/monitoring" class="nav-item">
    <span class="nav-icon">📊</span> Monitoring
  </a>

  <div class="nav-spacer"></div>
</aside>

<!-- MAIN -->
<main class="main">

  <!-- TOP BAR -->
  <div class="topbar">
    <div class="topbar-left">
      <h1>Dashboard Admin</h1>
      <p>{{ now()->format('l, d F Y') }}</p>
    </div>
    <div class="topbar-right">
      <div class="status-dot"></div>
      <form method="POST" action="/logout" style="margin:0;">
        @csrf
        <button type="submit" style="
          display:flex; align-items:center; gap:8px;
          background:rgba(59,130,246,0.08);
          border:1px solid var(--border2);
          border-radius:20px;
          padding:4px 14px 4px 4px;
          color:var(--text);
          font-family:'Syne',sans-serif;
          font-size:13px; font-weight:600;
          cursor:pointer; transition:all 0.2s;
        "
        onmouseover="this.style.background='rgba(239,68,68,0.1)';this.style.borderColor='rgba(239,68,68,0.3)';this.style.color='#f87171'"
        onmouseout="this.style.background='rgba(59,130,246,0.08)';this.style.borderColor='var(--border2)';this.style.color='var(--text)'">
          <div style="
            width:28px; height:28px; border-radius:50%;
            background:linear-gradient(135deg,var(--accent),var(--violet));
            display:flex; align-items:center; justify-content:center;
            font-size:12px; font-weight:700;
          ">A</div>
          Logout
        </button>
      </form>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="stat-icon">📄</div>
      <div class="stat-label">Total Dokumen</div>
      <div class="stat-value">{{ $totalDocuments }}</div>
      <div class="stat-change">↑ {{ max(0, $totalDocuments - 3) }} minggu ini</div>
    </div>
    <div class="stat-card cyan">
      <div class="stat-icon">📚</div>
      <div class="stat-label">Knowledge Base</div>
      <div class="stat-value">{{ $totalKnowledge }}</div>
      <div class="stat-change">↑ {{ max(0, $totalKnowledge - 1) }} hari ini</div>
    </div>
    <div class="stat-card violet">
      <div class="stat-icon">💬</div>
      <div class="stat-label">Chat Hari Ini</div>
      <div class="stat-value">{{ $chatToday }}</div>
      <div class="stat-change">{{ $chatToday > 0 ? '↑ active' : 'belum ada' }}</div>
    </div>
    <div class="stat-card green">
      <div class="stat-icon">✅</div>
      <div class="stat-label">Akurasi Bot</div>
      <div class="stat-value">{{ $botAccuracy }}%</div>
      <div class="stat-change">↑ stabil</div>
    </div>
  </div>

  <!-- CONTENT GRID -->
  <div class="content-grid">

    <!-- RECENT DOCS -->
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Dokumen Terbaru</span>
        <a href="/upload" class="panel-badge">+ Upload</a>
      </div>
      <table class="activity-table">
        <thead>
          <tr>
            <th>Nama Dokumen</th>
            <th>Tanggal</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentDocuments as $doc)
          <tr>
            <td>
              <div class="doc-name">
                <div class="doc-icon">📄</div>
                {{ $doc->nama_dokumen }}
              </div>
            </td>
            <td style="color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: 11px;">
              {{ \Carbon\Carbon::parse($doc->created_at)->format('d M Y') }}
            </td>
            <td><span class="badge badge-success">Tersimpan</span></td>
          </tr>
          @empty
          <tr>
            <td colspan="3" style="text-align:center; padding:20px; color:var(--muted);">
              📭 Belum ada dokumen              ?? Belum ada dokumen
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- RIGHT PANEL -->
    <div style="display:flex; flex-direction:column; gap:20px;">

      <!-- QUICK ACCESS -->
      <div class="panel">
        <div class="panel-header">
          <span class="panel-title">Aksi Cepat</span>
        </div>
        <div class="quick-grid">
          <a href="/upload" class="quick-btn"><span>??</span> Upload PDF</a>
          <a href="/knowledge" class="quick-btn"><span>?</span> Tambah Knowledge</a>
          <a href="/monitoring" class="quick-btn"><span>??</span> Monitoring</a>
          <a href="/update" class="quick-btn"><span>??</span> Update Data</a>
        </div>
      </div>

      <!-- SYSTEM STATUS -->
      <div class="panel">
        <div class="panel-header">
          <span class="panel-title">Status Sistem</span>
          <span class="panel-badge">Live</span>
        </div>
        <div class="status-item">
          <div class="status-left"><div class="s-dot on"></div> AI Chatbot</div>
          <span class="status-val">Online</span>
        </div>
        <div class="status-item">
          <div class="status-left"><div class="s-dot on"></div> Vector DB</div>
          <span class="status-val">Terhubung</span>
        </div>
        <div class="status-item">
          <div class="status-left"><div class="s-dot idle"></div> Proses Vektor</div>
          <span class="status-val">1 Antrian</span>
        </div>
        <div class="status-item">
          <div class="status-left"><div class="s-dot on"></div> Database</div>
          <span class="status-val">Normal</span>
        </div>
      </div>

    </div>
  </div>

</main>

</body>
</html>
