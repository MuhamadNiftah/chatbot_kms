<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Knowledge Base — AI KMS</title>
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
  --warn:     #fbbf24;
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
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 28px; position: relative; z-index: 1;
  animation: fadeDown 0.5s ease both;
}
@keyframes fadeDown { from { opacity:0; transform: translateY(-12px); } to { opacity:1; transform: translateY(0); } }

.topbar h1 { font-size: 22px; font-weight: 800; letter-spacing: -0.5px; }
.topbar p  { font-size: 12px; color: var(--muted); margin-top: 3px; font-family: 'JetBrains Mono', monospace; }

/* ── TOOLBAR ── */
.toolbar {
  display: flex; align-items: center; gap: 12px;
  margin-bottom: 20px; position: relative; z-index: 1;
  animation: fadeUp 0.5s 0.1s ease both;
}
@keyframes fadeUp { from { opacity:0; transform: translateY(16px); } to { opacity:1; transform: translateY(0); } }

.search-wrap {
  flex: 1; position: relative;
}
.search-wrap input {
  width: 100%;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 10px 16px 10px 42px;
  font-family: 'Syne', sans-serif;
  font-size: 13.5px; color: var(--text);
  outline: none; transition: border-color 0.2s, box-shadow 0.2s;
}
.search-wrap input::placeholder { color: var(--muted); }
.search-wrap input:focus {
  border-color: rgba(59,130,246,0.4);
  box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.search-icon {
  position: absolute; left: 14px; top: 50%;
  transform: translateY(-50%);
  font-size: 15px; pointer-events: none;
}

.btn-add {
  display: flex; align-items: center; gap: 8px;
  padding: 10px 20px; border-radius: 12px;
  background: linear-gradient(135deg, var(--accent), var(--violet));
  border: none; color: white;
  font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
  cursor: pointer; white-space: nowrap;
  transition: all 0.2s;
  box-shadow: 0 4px 16px rgba(59,130,246,0.35);
}
.btn-add:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(59,130,246,0.45); }
.btn-add:active { transform: translateY(0); }

/* ── TABLE PANEL ── */
.panel {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  overflow: hidden;
  position: relative; z-index: 1;
  animation: fadeUp 0.5s 0.2s ease both;
}

.panel-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 16px 22px;
  border-bottom: 1px solid var(--border);
}

.panel-title { font-size: 13px; font-weight: 700; }
.panel-count {
  font-family: 'JetBrains Mono', monospace; font-size: 10px;
  padding: 3px 10px; border-radius: 20px;
  background: rgba(59,130,246,0.12); color: var(--accent2);
  border: 1px solid rgba(59,130,246,0.2);
}

/* ── TABLE ── */
.kb-table { width: 100%; border-collapse: collapse; }

.kb-table th {
  font-family: 'JetBrains Mono', monospace;
  font-size: 9px; letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--muted); text-align: left;
  padding: 12px 22px;
  background: rgba(255,255,255,0.02);
  border-bottom: 1px solid var(--border);
}

.kb-table td {
  padding: 14px 22px; font-size: 13.5px;
  border-bottom: 1px solid var(--border);
  transition: background 0.15s;
}

.kb-table tbody tr { animation: rowIn 0.4s ease both; }
.kb-table tbody tr:nth-child(1) { animation-delay: 0.25s; }
.kb-table tbody tr:nth-child(2) { animation-delay: 0.3s; }
.kb-table tbody tr:nth-child(3) { animation-delay: 0.35s; }
.kb-table tbody tr:nth-child(4) { animation-delay: 0.4s; }
@keyframes rowIn { from { opacity:0; transform: translateX(-8px); } to { opacity:1; transform: translateX(0); } }

.kb-table tbody tr:last-child td { border-bottom: none; }
.kb-table tbody tr:hover td { background: rgba(59,130,246,0.05); }

.row-num {
  font-family: 'JetBrains Mono', monospace;
  font-size: 11px; color: var(--muted);
  width: 40px;
}

.doc-title {
  display: flex; align-items: center; gap: 10px; font-weight: 600;
}
.doc-ico {
  width: 30px; height: 30px; border-radius: 8px;
  background: rgba(59,130,246,0.1);
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; flex-shrink: 0;
}

.badge {
  display: inline-block; padding: 3px 12px; border-radius: 20px;
  font-size: 11px; font-weight: 600; font-family: 'JetBrains Mono', monospace;
}
.badge-it     { background: rgba(59,130,246,0.12);  color: var(--accent2); border: 1px solid rgba(59,130,246,0.2); }
.badge-support{ background: rgba(52,211,153,0.12);  color: var(--success); border: 1px solid rgba(52,211,153,0.2); }
.badge-hr     { background: rgba(251,191,36,0.12);  color: var(--warn);    border: 1px solid rgba(251,191,36,0.2); }
.badge-ops    { background: rgba(129,140,248,0.12); color: var(--violet);  border: 1px solid rgba(129,140,248,0.2); }

.actions { display: flex; gap: 8px; justify-content: flex-end; }

.btn-edit, .btn-del {
  display: flex; align-items: center; gap: 5px;
  padding: 6px 14px; border-radius: 8px;
  font-family: 'Syne', sans-serif; font-size: 12px; font-weight: 600;
  cursor: pointer; border: 1px solid; transition: all 0.2s;
}
.btn-edit {
  background: rgba(251,191,36,0.08); color: var(--warn);
  border-color: rgba(251,191,36,0.25);
}
.btn-edit:hover { background: rgba(251,191,36,0.18); transform: translateY(-1px); }

.btn-del {
  background: rgba(248,113,113,0.08); color: var(--danger);
  border-color: rgba(248,113,113,0.25);
}
.btn-del:hover { background: rgba(248,113,113,0.18); transform: translateY(-1px); }

/* ── MODAL ── */
.modal-overlay {
  position: fixed; inset: 0; z-index: 100;
  background: rgba(4,8,20,0.85);
  backdrop-filter: blur(6px);
  display: none; align-items: center; justify-content: center;
  animation: fadeIn 0.2s ease;
}
@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
.modal-overlay.open { display: flex; }

.modal-box {
  background: var(--surface);
  border: 1px solid var(--border2);
  border-radius: 20px;
  padding: 32px;
  width: 100%; max-width: 460px;
  animation: modalPop 0.3s cubic-bezier(.34,1.56,.64,1) both;
  position: relative;
}
@keyframes modalPop { from { opacity:0; transform: scale(0.9) translateY(20px); } to { opacity:1; transform: scale(1) translateY(0); } }

.modal-title { font-size: 17px; font-weight: 800; margin-bottom: 6px; }
.modal-sub { font-size: 12px; color: var(--muted); margin-bottom: 24px; font-family: 'JetBrains Mono', monospace; }

.field { margin-bottom: 16px; }
.field label { display: block; font-family: 'JetBrains Mono', monospace; font-size: 10px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); margin-bottom: 7px; }
.field input, .field select, .field textarea {
  width: 100%; background: var(--surface2);
  border: 1px solid var(--border); border-radius: 10px;
  padding: 10px 14px; font-family: 'Syne', sans-serif;
  font-size: 13.5px; color: var(--text); outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.field textarea { resize: vertical; min-height: 90px; }
.field input::placeholder, .field textarea::placeholder { color: var(--muted); }
.field input:focus, .field select:focus, .field textarea:focus {
  border-color: rgba(59,130,246,0.45);
  box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
}
.field select option { background: #1e293b; }

.modal-actions { display: flex; gap: 10px; margin-top: 8px; }
.btn-cancel {
  flex: 1; padding: 11px; border-radius: 10px;
  background: transparent; border: 1px solid var(--border2);
  color: var(--muted); font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 600;
  cursor: pointer; transition: all 0.2s;
}
.btn-cancel:hover { background: rgba(255,255,255,0.05); color: var(--text); }
.btn-save {
  flex: 2; padding: 11px; border-radius: 10px;
  background: linear-gradient(135deg, var(--accent), var(--violet));
  border: none; color: white;
  font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
  cursor: pointer; transition: all 0.2s;
  box-shadow: 0 4px 16px rgba(59,130,246,0.3);
}
.btn-save:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(59,130,246,0.4); }

/* ── EMPTY ── */
.empty-state {
  text-align: center; padding: 60px 20px;
  color: var(--muted); font-size: 14px;
}
.empty-state .e-icon { font-size: 40px; margin-bottom: 12px; opacity: 0.4; }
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
  <a href="/dashboard" class="nav-item"><span class="nav-icon">⚡</span> Dashboard</a>
  <a href="/knowledge" class="nav-item active"><span class="nav-icon">📚</span> Knowledge Base</a>
  <a href="/upload" class="nav-item"><span class="nav-icon">📄</span> Upload Dokumen</a>
  <a href="/update" class="nav-item"><span class="nav-icon">✏️</span> Update Pengetahuan</a>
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
    <div>
      <h1>📚 Knowledge Base</h1>
      <p>Kelola semua pengetahuan dan dokumen AI</p>
    </div>
  </div>

  @if(session('success'))
  <div style="background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25); color: var(--success); padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 13px; position: relative; z-index:1;">
    ✅ {{ session('success') }}
  </div>
  @endif

  <!-- TOOLBAR -->
  <div class="toolbar">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" id="searchInput" placeholder="Cari knowledge..." onkeyup="filterTable()">
    </div>
    <button class="btn-add" onclick="openModal()">
      ＋ Tambah Knowledge
    </button>
  </div>

  <!-- TABLE -->
  <div class="panel">
    <div class="panel-header">
      <span class="panel-title">Semua Knowledge</span>
      <span class="panel-count" id="rowCount">{{ count($knowledge) }} entri</span>
    </div>

    <table class="kb-table" id="kbTable">
      <thead>
        <tr>
          <th style="width:50px;">No</th>
          <th>Judul</th>
          <th style="width:130px;">Kategori</th>
          <th style="width:160px; text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody id="kbBody">
        @forelse($knowledge as $index => $item)
        <tr>
          <td class="row-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
          <td><div class="doc-title"><div class="doc-ico">📋</div> {{ $item->judul }}</div></td>
          <td>
            @if($item->kategori === 'IT')
              <span class="badge badge-it">IT</span>
            @elseif($item->kategori === 'Support')
              <span class="badge badge-support">Support</span>
            @elseif($item->kategori === 'HR')
              <span class="badge badge-hr">HR</span>
            @else
              <span class="badge badge-ops">{{ $item->kategori }}</span>
            @endif
          </td>
          <td><div class="actions">
            <button class="btn-edit" onclick="viewKnowledge({{ $index }})">👁️ Lihat</button>
            <button class="btn-del" onclick="deleteKnowledge({{ $item->id }})">🗑️ Hapus</button>
          </div></td>
        </tr>
        @empty
        <tr>
          <td colspan="4" style="text-align: center; padding: 40px;">
            <div class="empty-state">
              <div class="e-icon">📭</div>
              <p>Belum ada knowledge. Tambahkan yang baru untuk memulai.</p>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

  </div>
</main>

<!-- MODAL TAMBAH KNOWLEDGE -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal-box">
    <div class="modal-title">➕ Tambah Knowledge</div>
    <div class="modal-sub">Isi data knowledge baru</div>

    <form method="POST" action="/knowledge/store">
      @csrf
      <div class="field">
        <label>Judul</label>
        <input type="text" name="judul" placeholder="Contoh: Panduan Reset Password" required>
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
      <div class="field">
        <label>Isi Knowledge</label>
        <textarea name="isi" placeholder="Tulis pengetahuan di sini..." required></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
        <button type="submit" class="btn-save">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL LIHAT KNOWLEDGE -->
<div class="modal-overlay" id="viewModal">
  <div class="modal-box">
    <div class="modal-title">📖 Detail Knowledge</div>
    <div class="modal-sub" id="viewSubtitle"></div>
    
    <div style="margin-bottom: 18px; line-height: 1.6; color: var(--text);">
      <p><strong>Judul:</strong> <span id="viewJudul"></span></p>
      <p><strong>Kategori:</strong> <span id="viewKategori"></span></p>
      <p><strong>Tanggal:</strong> <span id="viewTanggal"></span></p>
      <p style="margin-top: 16px;"><strong>Isi:</strong></p>
      <div style="background: var(--surface2); padding: 12px; border-radius: 8px; border: 1px solid var(--border); max-height: 300px; overflow-y: auto;" id="viewIsi"></div>
    </div>
    
    <div class="modal-actions">
      <button type="button" class="btn-cancel" onclick="closeViewModal()" style="flex: 1;">Tutup</button>
    </div>
  </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-title">⚠️ Konfirmasi Hapus</div>
    <div class="modal-sub">Apakah Anda yakin ingin menghapus knowledge ini?</div>
    
    <div class="modal-actions" style="margin-top: 24px;">
      <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
      <button type="button" class="btn-save" onclick="confirmDelete()" style="background: linear-gradient(135deg, #f87171, #ef4444);">Hapus</button>
    </div>
  </div>
</div>

<script>
// Data knowledge dari server
const knowledgeData = @json($knowledge);
let deleteId = null;

function openModal() {
  document.getElementById('modalOverlay').classList.add('open');
}
function closeModal() {
  document.getElementById('modalOverlay').classList.remove('open');
}
document.getElementById('modalOverlay').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

function viewKnowledge(index) {
  const item = knowledgeData[index];
  document.getElementById('viewJudul').textContent = item.judul;
  document.getElementById('viewKategori').textContent = item.kategori;
  document.getElementById('viewTanggal').textContent = new Date(item.created_at).toLocaleDateString('id-ID', { 
    day: 'numeric', month: 'long', year: 'numeric' 
  });
  document.getElementById('viewIsi').textContent = item.isi;
  document.getElementById('viewSubtitle').textContent = 'Kategori: ' + item.kategori;
  document.getElementById('viewModal').classList.add('open');
}

function closeViewModal() {
  document.getElementById('viewModal').classList.remove('open');
}

// Modal Lihat - close ketika klik overlay
document.getElementById('viewModal').addEventListener('click', function(e) {
  if (e.target === this) closeViewModal();
});

function deleteKnowledge(id) {
  deleteId = id;
  document.getElementById('deleteModal').classList.add('open');
}

function closeDeleteModal() {
  document.getElementById('deleteModal').classList.remove('open');
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
  if (e.target === this) closeDeleteModal();
});

function confirmDelete() {
  if (deleteId) {
    // Kirim delete request ke server
    fetch(`/knowledge/${deleteId}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || 
                       document.querySelector('input[name="_token"]')?.value,
        'Content-Type': 'application/json'
      }
    }).then(response => {
      if (response.ok) {
        window.location.reload();
      } else {
        alert('Gagal menghapus knowledge');
      }
    }).catch(err => {
      console.error('Error:', err);
      alert('Terjadi kesalahan');
    });
  }
}

function filterTable() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  const rows = document.querySelectorAll('#kbBody tr');
  let visible = 0;
  rows.forEach(row => {
    const match = row.innerText.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  document.getElementById('rowCount').textContent = visible + ' entri';
}
</script>

</body>
</html>