<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoring — AI KMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

/* SIDEBAR */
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
.logout-btn {
  display: flex; align-items: center; gap: 10px;
  width: 100%; padding: 10px 12px; border-radius: 10px;
  border: 1px solid rgba(239,68,68,0.25);
  background: rgba(239,68,68,0.06);
  color: #f87171; font-family: 'Syne', sans-serif;
  font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s;
}
.logout-btn:hover { background: rgba(239,68,68,0.14); border-color: rgba(239,68,68,0.4); }

/* MAIN */
.main { flex: 1; overflow-y: auto; padding: 32px 36px; position: relative; }
.main::before {
  content: ''; position: fixed; top: 0; right: 0;
  width: 500px; height: 500px;
  background: radial-gradient(ellipse at top right, rgba(59,130,246,0.06), transparent 60%);
  pointer-events: none; z-index: 0;
}

/* TOPBAR */
.topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 36px; position: relative; z-index: 1; }
.topbar-left h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
.topbar-left p { font-size: 13px; color: var(--muted); margin-top: 3px; font-family: 'JetBrains Mono', monospace; }
.topbar-right { display: flex; align-items: center; gap: 12px; }
.avatar {
  width: 36px; height: 36px; border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), var(--violet));
  display: flex; align-items: center; justify-content: center;
  font-size: 13px; font-weight: 700;
}
.status-dot { width: 8px; height: 8px; background: var(--success); border-radius: 50%; animation: blink 2s ease-in-out infinite; }
@keyframes blink { 0%,100% { opacity:1; } 50% { opacity:0.3; } }

/* STAT CARDS */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; position: relative; z-index: 1; }
.stat-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: 16px; padding: 20px;
  position: relative; overflow: hidden;
  animation: fadeUp 0.5s ease both;
  transition: border-color 0.2s, transform 0.2s;
}
.stat-card:hover { border-color: var(--border2); transform: translateY(-2px); }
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
@keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }

/* PANEL */
.panel { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 22px; animation: fadeUp 0.5s 0.25s ease both; position: relative; z-index: 1; margin-bottom: 20px; }
.panel-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
.panel-title { font-size: 14px; font-weight: 700; letter-spacing: -0.2px; }
.panel-badge { font-family: 'JetBrains Mono', monospace; font-size: 10px; padding: 3px 8px; border-radius: 20px; background: rgba(59,130,246,0.12); color: var(--accent2); border: 1px solid rgba(59,130,246,0.2); }

/* TABLE */
.activity-table { width: 100%; border-collapse: collapse; }
.activity-table th { font-family: 'JetBrains Mono', monospace; font-size: 9px; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); text-align: left; padding: 0 0 12px 0; border-bottom: 1px solid var(--border); }
.activity-table td { padding: 12px 0; font-size: 13px; border-bottom: 1px solid var(--border); color: var(--text); vertical-align: middle; }
.activity-table tr:last-child td { border-bottom: none; }
.activity-table tr:hover td { background: rgba(59,130,246,0.04); }
.badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; font-family: 'JetBrains Mono', monospace; }
.badge-info { background: rgba(59,130,246,0.12); color: var(--accent2); border: 1px solid rgba(59,130,246,0.2); }
.badge-muted { background: rgba(180,210,255,0.08); color: var(--muted); border: 1px solid var(--border); }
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

  <a href="/dashboard" class="nav-item">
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
  <a href="/monitoring" class="nav-item active">
    <span class="nav-icon">📊</span> Monitoring
  </a>

  <div class="nav-spacer"></div>

  <form method="POST" action="/logout">
    @csrf
    <button type="submit" class="logout-btn">
      <span>🚪</span> Logout
    </button>
  </form>
</aside>

<!-- MAIN -->
<main class="main">

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="topbar-left">
      <h1>Monitoring</h1>
      <p>{{ now()->format('l, d F Y') }}</p>
    </div>
    <div class="topbar-right">
      <div class="status-dot"></div>
      <div class="avatar">A</div>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="stats-grid">
    <div class="stat-card blue">
      <div class="stat-icon">📚</div>
      <div class="stat-label">Total Knowledge</div>
      <div class="stat-value">{{ $stats['totalKnowledge'] }}</div>
    </div>
    <div class="stat-card cyan">
      <div class="stat-icon">📄</div>
      <div class="stat-label">Total Dokumen</div>
      <div class="stat-value">{{ $stats['totalDocuments'] }}</div>
    </div>
    <div class="stat-card violet">
      <div class="stat-icon">💬</div>
      <div class="stat-label">Total Chat</div>
      {{-- ✅ FIX: ambil dari chat_logs --}}
      <div class="stat-value">{{ $stats['totalChats'] }}</div>
    </div>
    <div class="stat-card green">
      <div class="stat-icon">📅</div>
      <div class="stat-label">Chat Hari Ini</div>
      <div class="stat-value">{{ $stats['todayChats'] }}</div>
    </div>
  </div>

  <!-- GRAFIK HARIAN -->
  <div class="panel">
    <div class="panel-header">
      <span class="panel-title">Chat Harian (7 Hari Terakhir)</span>
      <span class="panel-badge">Live</span>
    </div>
    <canvas id="chartHarian" height="60"></canvas>
  </div>

  <!-- TABEL RIWAYAT CHAT -->
  <div class="panel">
    <div class="panel-header">
      <span class="panel-title">Riwayat Chat Terbaru</span>
      <span class="panel-badge">{{ count($recentActivities) }} entri</span>
    </div>
    <table class="activity-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Pertanyaan User</th>
          <th>Jawaban AI</th>
          <th>Waktu</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentActivities as $index => $chat)
        <tr>
          <td style="color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: 11px;">
            {{ $index + 1 }}
          </td>
          {{-- ✅ FIX: pakai kolom user_message --}}
          <td style="max-width: 220px;">
            {{ Str::limit($chat->user_message, 70) }}
          </td>
          {{-- ✅ FIX: pakai kolom ai_reply --}}
          <td style="max-width: 220px; color: var(--muted);">
            {{ Str::limit($chat->ai_reply, 70) }}
          </td>
          {{-- ✅ FIX: pakai kolom created_at --}}
          <td style="color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: 11px; white-space: nowrap;">
            {{ \Carbon\Carbon::parse($chat->created_at)->format('d M Y H:i') }}
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" style="text-align: center; padding: 24px; color: var(--muted);">
            📭 Belum ada riwayat chat
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</main>

<script>
  const labels = @json(array_column($dailyStats, 'date'));
  const data   = @json(array_column($dailyStats, 'count'));

  new Chart(document.getElementById('chartHarian'), {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Jumlah Chat',
        data: data,
        backgroundColor: 'rgba(59,130,246,0.7)',
        borderColor: 'rgba(96,165,250,1)',
        borderWidth: 1,
        borderRadius: 6,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { color: 'rgba(180,210,255,0.45)', font: { family: 'JetBrains Mono', size: 10 } },
          grid: { color: 'rgba(99,160,255,0.08)' }
        },
        x: {
          ticks: { color: 'rgba(180,210,255,0.45)', font: { family: 'JetBrains Mono', size: 10 } },
          grid: { display: false }
        }
      }
    }
  });
</script>

</body>
</html>