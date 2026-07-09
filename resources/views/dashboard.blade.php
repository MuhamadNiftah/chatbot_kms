<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — AI KMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<style>
/* User Menu Dropdown Styles */
.user-menu-container {
  position: relative;
  display: inline-block;
}
.avatar-btn {
  background: none;
  border: none;
  padding: 0;
  cursor: pointer;
  outline: none;
  display: flex;
  align-items: center;
}
.avatar {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent, #3b82f6), var(--violet, #818cf8));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  font-weight: 700;
  color: #fff;
  transition: transform 0.2s, box-shadow 0.2s;
  border: 1px solid rgba(255, 255, 255, 0.1);
}
.avatar-btn:hover .avatar {
  transform: scale(1.05);
  box-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
}
.user-menu-dropdown {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  width: 160px;
  background: #0f172a;
  border: 1px solid rgba(99, 102, 241, 0.2);
  border-radius: 12px;
  padding: 6px 0;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
  display: none;
  z-index: 100;
}
.user-menu-dropdown.show {
  display: block;
  animation: dropdownFadeIn 0.2s ease forwards;
}
@keyframes dropdownFadeIn {
  from { opacity: 0; transform: translateY(-8px); }
  to { opacity: 1; transform: translateY(0); }
}
.user-menu-header {
  padding: 6px 14px;
  display: flex;
  flex-direction: column;
}
.user-menu-name {
  font-family: 'Syne', sans-serif;
  font-size: 12px;
  font-weight: 700;
  color: #e2e8f0;
}
.user-menu-role {
  font-family: 'JetBrains Mono', monospace;
  font-size: 9px;
  color: #64748b;
  margin-top: 1px;
}
.user-menu-divider {
  height: 1px;
  background: rgba(99, 102, 241, 0.15);
  margin: 6px 0;
}
.user-menu-item {
  width: 100%;
  text-align: left;
  background: none;
  border: none;
  padding: 8px 14px;
  font-family: 'Syne', sans-serif;
  font-size: 12px;
  font-weight: 600;
  color: #94a3b8;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: all 0.2s;
  box-sizing: border-box;
}
.user-menu-item:hover {
  background: rgba(99, 102, 241, 0.08);
  color: #f8fafc;
}
.user-menu-item.logout:hover {
  background: rgba(239, 68, 68, 0.08);
  color: #f87171;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="brand" style="margin-bottom: 30px; display: flex; align-items: center; justify-content: center; padding: 0 4px;">
    <img src="/logo.png" alt="Didimax Logo" style="height: 34px; width: auto; max-width: 100%;">
  </div>
  <div class="nav-label">Menu</div>
  <a href="/dashboard" class="nav-item active"><span class="nav-icon">⚡</span> Dashboard</a>
  <a href="/knowledge" class="nav-item"><span class="nav-icon">📚</span> Knowledge Base</a>
  <a href="/monitoring" class="nav-item"><span class="nav-icon">📊</span> Monitoring</a>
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
      <div class="user-menu-container">
        <button class="avatar-btn" onclick="toggleUserMenu(event)">
          <div class="avatar" style="background:linear-gradient(135deg,var(--accent),var(--violet));">A</div>
        </button>
        <div class="user-menu-dropdown" id="userMenuDropdown">
          <div class="user-menu-header">
            <span class="user-menu-name">Admin KMS</span>
            <span class="user-menu-role">Administrator</span>
          </div>
          <div class="user-menu-divider"></div>
          <form method="POST" action="/logout" style="margin: 0; width: 100%;">
            @csrf
            <button type="submit" class="user-menu-item logout">
              <span>🚪</span> Logout
            </button>
          </form>
        </div>
      </div>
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
        <a href="/knowledge" class="panel-badge">+ Upload</a>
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
                @php
                  $ext = pathinfo($doc->file_path, PATHINFO_EXTENSION);
                  $icon = '📄';
                  if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'bmp'])) $icon = '🖼️';
                  elseif (in_array(strtolower($ext), ['xlsx', 'xls', 'csv'])) $icon = '📊';
                  elseif (in_array(strtolower($ext), ['docx', 'doc'])) $icon = '📝';
                  elseif (strtolower($ext) === 'pdf') $icon = '📕';
                @endphp
                <div class="doc-icon">{{ $icon }}</div>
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
              📭 Belum ada dokumen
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
          <a href="/knowledge" class="quick-btn"><span>📄</span> Upload Dokumen</a>
          <a href="/knowledge" class="quick-btn"><span>➕</span> Tambah Knowledge</a>
          <a href="/monitoring" class="quick-btn"><span>📊</span> Monitoring</a>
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

<script>
  function toggleUserMenu(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('userMenuDropdown');
    dropdown.classList.toggle('show');
  }

  document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userMenuDropdown');
    if (dropdown && dropdown.classList.contains('show')) {
      dropdown.classList.remove('show');
    }
  });
</script>

</body>
</html>
