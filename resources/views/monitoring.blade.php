<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitoring — AI KMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="{{ asset('css/monitoring.css') }}">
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
  text-align: left;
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

  <a href="/dashboard" class="nav-item"><span class="nav-icon">⚡</span> Dashboard</a>
  <a href="/knowledge" class="nav-item"><span class="nav-icon">📚</span> Knowledge Base</a>
  <a href="/monitoring" class="nav-item active"><span class="nav-icon">📊</span> Monitoring</a>

  <div class="nav-spacer"></div>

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
      <div class="user-menu-container">
        <button class="avatar-btn" onclick="toggleUserMenu(event)">
          <div class="avatar">A</div>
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

  <!-- CHARTS -->
  <div class="charts-grid">
    <!-- GRAFIK HARIAN -->
    <div class="panel chart-panel">
      <div class="panel-header">
        <span class="panel-title">Aktivitas Chat (7 Hari Terakhir)</span>
        <span class="panel-badge">Trend</span>
      </div>
      <div class="chart-container">
        <canvas id="chartHarian"></canvas>
      </div>
    </div>

    <!-- DISTRIBUSI KATEGORI -->
    <div class="panel chart-panel">
      <div class="panel-header">
        <span class="panel-title">Kategori Pengetahuan</span>
        <span class="panel-badge">Knowledge</span>
      </div>
      <div class="chart-container" style="display: flex; align-items: center; justify-content: center;">
        <canvas id="chartKategori"></canvas>
        <div class="donut-center">
          <span class="donut-val">{{ $stats['totalKnowledge'] }}</span>
          <span class="donut-lab">Total</span>
        </div>
      </div>
    </div>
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
          <th>Model</th>
          <th>Pertanyaan User</th>
          <th>Jawaban AI</th>
          <th>Waktu</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentActivities as $index => $chat)
        <tr>
          <td style="color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: 11px;">
            {{ $index + 1 }}
          </td>
          <td>
            <span class="badge badge-info">{{ $chat->model ?? 'deepseek' }}</span>
          </td>
          {{-- ✅ FIX: pakai kolom pertanyaan dari chat_history --}}
          <td style="max-width: 220px;">
            {{ Str::limit($chat->pertanyaan, 70) }}
          </td>
          {{-- ✅ FIX: pakai kolom jawaban dari chat_history --}}
          <td style="max-width: 220px; color: var(--muted);">
            {{ Str::limit($chat->jawaban, 70) }}
          </td>
          {{-- ✅ FIX: pakai kolom created_at dari chat_history --}}
          <td style="color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: 11px; white-space: nowrap;">
            {{ \Carbon\Carbon::parse($chat->created_at)->format('d M Y H:i') }}
          </td>
          <td>
            <button class="btn-view" 
                    data-question="{{ htmlspecialchars($chat->pertanyaan) }}" 
                    data-answer="{{ htmlspecialchars($chat->jawaban) }}"
                    onclick="openModal(this)">
              Lihat
            </button>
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

<!-- MODAL CHAT DETAIL -->
<div class="modal-overlay" id="chatModal" onclick="closeModal(event)">
  <div class="modal-content" onclick="event.stopPropagation()">
    <div class="modal-header">
      <h3 class="modal-title">Detail Chat</h3>
      <button class="modal-close" onclick="closeModal(event)">&times;</button>
    </div>
    <div class="modal-body">
      <div class="modal-section">
        <div class="modal-label">Pertanyaan User</div>
        <div class="modal-text" id="modalQuestion"></div>
      </div>
      <div class="modal-section">
        <div class="modal-label">Jawaban AI</div>
        <div class="modal-text" id="modalAnswer"></div>
      </div>
    </div>
  </div>
</div>

<script>
  window.chartLabels = @json($chartLabels ?? []);
  window.chartData = @json($chartData ?? []);
  window.catLabels = @json($knowledgeByCategory->pluck('kategori') ?? []);
  window.catData = @json($knowledgeByCategory->pluck('count') ?? []);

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
<script src="{{ asset('js/monitoring.js') }}"></script>

</body>
</html>