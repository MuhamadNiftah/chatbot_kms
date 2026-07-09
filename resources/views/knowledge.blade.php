<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Knowledge Base — AI KMS</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/knowledge.css') }}">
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
@keyframes blink { 0%,100% { opacity:1; } 50% { opacity:0.3; } }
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
  <a href="/knowledge" class="nav-item active"><span class="nav-icon">📚</span> Knowledge Base</a>
  <a href="/monitoring" class="nav-item"><span class="nav-icon">📊</span> Monitoring</a>
  <div class="nav-spacer"></div>
</aside>

<!-- MAIN -->
<main class="main">

  <div class="topbar" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 36px; position: relative; z-index: 99;">
    <div class="topbar-left">
      <h1>📚 Knowledge Base</h1>
      <p>Kelola semua pengetahuan teks dan dokumen AI</p>
    </div>
    <div class="topbar-right" style="display: flex; align-items: center; gap: 12px;">
      <div class="status-dot" style="width: 8px; height: 8px; background: var(--success); border-radius: 50%; animation: blink 2s ease-in-out infinite;"></div>
      <div class="user-menu-container">
        <button class="avatar-btn" onclick="toggleUserMenu(event)">
          <div class="avatar" style="background:linear-gradient(135deg,var(--accent),var(--violet)); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #fff; border: 1px solid rgba(255,255,255,0.1);">A</div>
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

  @if(session('success'))
  <div style="background: rgba(52,211,153,0.1); border: 1px solid rgba(52,211,153,0.25); color: var(--success); padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 13px; position: relative; z-index:1;">
    ✅ {{ session('success') }}
  </div>
  @endif

  @if(session('error'))
  <div style="background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.25); color: var(--danger); padding: 12px 18px; border-radius: 12px; margin-bottom: 18px; font-size: 13px; position: relative; z-index:1;">
    ⚠️ {{ session('error') }}
  </div>
  @endif

  <!-- TABS -->
  <div class="tabs">
    <button class="tab-btn active" onclick="switchTab('teks')">📝 Pengetahuan Teks</button>
    <button class="tab-btn" onclick="switchTab('dokumen')">📄 Dokumen Upload</button>
  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" id="searchInput" placeholder="Cari..." onkeyup="filterTable()">
    </div>
    <button class="btn-upload" onclick="openUploadModal()">📄 Upload Dokumen</button>
    <button class="btn-add" onclick="openTextModal()">➕ Tambah Teks</button>
  </div>

  <!-- TAB CONTENT: TEKS -->
  <div id="tab-teks" class="tab-content active">
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Pengetahuan Teks</span>
        <span class="panel-count" id="count-teks">{{ count($knowledge ?? []) }} entri</span>
      </div>

      <table class="kb-table" id="kbTable-teks">
        <thead>
          <tr>
            <th style="width:50px;">No</th>
            <th>Judul</th>
            <th style="width:130px;">Kategori</th>
            <th style="width:160px; text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($knowledge ?? [] as $index => $item)
          <tr>
            <td class="row-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
            <td><div class="doc-title"><div class="doc-ico">📝</div> {{ $item->judul }}</div></td>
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
              <button class="btn-edit" onclick="viewKnowledge({{ $index }})" style="background: rgba(59,130,246,0.08); color: var(--accent2); border-color: rgba(59,130,246,0.25);">👁️ Lihat</button>
              <button class="btn-edit" onclick="editKnowledge({{ $index }})">✏️ Edit</button>
              <button class="btn-del" onclick="deleteKnowledge({{ $item->id }}, 'teks')">🗑️</button>
            </div></td>
          </tr>
          @empty
          <tr>
            <td colspan="4">
              <div class="empty-state">
                <div class="e-icon">📭</div>
                <p>Belum ada pengetahuan teks.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB CONTENT: DOKUMEN -->
  <div id="tab-dokumen" class="tab-content">
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Dokumen Upload</span>
        <span class="panel-count" id="count-dokumen">{{ count($documents ?? []) }} entri</span>
      </div>

      <table class="kb-table" id="kbTable-dokumen">
        <thead>
          <tr>
            <th style="width:50px;">No</th>
            <th>Nama Dokumen</th>
            <th style="width:130px;">Tipe</th>
            <th style="width:160px; text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($documents ?? [] as $index => $doc)
          <tr>
            <td class="row-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
            <td><div class="doc-title"><div class="doc-ico">📄</div> {{ $doc->nama_dokumen }}</div></td>
            <td><span class="badge badge-doc">Dokumen</span></td>
            <td><div class="actions">
              <button class="btn-del" onclick="deleteKnowledge({{ $doc->id }}, 'dokumen')">🗑️ Hapus</button>
            </div></td>
          </tr>
          @empty
          <tr>
            <td colspan="4">
              <div class="empty-state">
                <div class="e-icon">📭</div>
                <p>Belum ada dokumen yang diupload.</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</main>

<!-- MODAL TAMBAH KNOWLEDGE TEKS -->
<div class="modal-overlay" id="textModal">
  <div class="modal-box">
    <div class="modal-title">➕ Tambah Pengetahuan Teks</div>
    <div class="modal-sub">Isi data pengetahuan teks baru</div>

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
        <label>Isi Pengetahuan</label>
        <textarea name="isi" placeholder="Tulis pengetahuan di sini..." required></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeTextModal()">Batal</button>
        <button type="submit" class="btn-save">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT KNOWLEDGE TEKS -->
<div class="modal-overlay" id="editModal">
  <div class="modal-box">
    <div class="modal-title">✏️ Edit Pengetahuan Teks</div>
    <div class="modal-sub">Ubah data pengetahuan teks</div>

    <form method="POST" id="editForm">
      @csrf
      <div class="field">
        <label>Judul</label>
        <input type="text" name="judul" id="editJudul" required>
      </div>
      <div class="field">
        <label>Kategori</label>
        <select name="kategori" id="editKategori">
          <option value="IT">IT</option>
          <option value="Support">Support</option>
          <option value="HR">HR</option>
          <option value="Operasional">Operasional</option>
        </select>
      </div>
      <div class="field">
        <label>Isi Pengetahuan</label>
        <textarea name="isi" id="editIsi" required></textarea>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
        <button type="submit" class="btn-save">💾 Update</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL UPLOAD DOKUMEN -->
<div class="modal-overlay" id="uploadModal">
  <div class="modal-box large">
    <div class="modal-title">📄 Upload Dokumen</div>
    <div class="modal-sub">Upload satu atau banyak file sekaligus</div>

    <form method="POST" action="/upload" enctype="multipart/form-data" onsubmit="handleUploadSubmit(event)">
      @csrf
      <div class="field">
        <label>Nama Dokumen</label>
        <input type="text" name="nama_dokumen" placeholder="Contoh: SOP IT Support 2024" required>
      </div>
      
      <!-- Drop Zone -->
      <div class="field">
        <label>File Dokumen</label>
        <div class="drop-zone" id="dropZone"
          onclick="document.getElementById('fileInput').click()"
          ondragover="onDragOver(event)"
          ondragleave="onDragLeave(event)"
          ondrop="onDrop(event)">
          <span class="drop-icon" id="dropIcon">📂</span>
          <div class="drop-title" id="dropTitle">Klik atau drag file ke sini</div>
          <div class="drop-sub">Bisa pilih banyak file sekaligus · Maksimal 10MB per file</div>
        </div>

        <input type="file" id="fileInput" name="files[]" accept=".pdf,.docx,.doc,.xlsx,.xls,.txt,.csv,.jpg,.jpeg,.png,.bmp" style="display:none;" onchange="onFileChange(this)" multiple required>

        <!-- File Preview -->
        <div class="file-preview" id="filePreview">
          <div class="file-ico" id="fileIco">📄</div>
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

      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeUploadModal()">Batal</button>
        <button type="submit" class="btn-save" id="submitBtn">
          <span id="btnText">🚀 Upload</span>
          <div class="spinner" id="spinner" style="display:none; margin: 0 auto;"></div>
        </button>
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
    <div class="modal-sub">Apakah Anda yakin ingin menghapus data ini?</div>
    
    <div class="modal-actions" style="margin-top: 24px;">
      <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
      <button type="button" class="btn-save" onclick="confirmDelete()" style="background: linear-gradient(135deg, #f87171, #ef4444);">Hapus</button>
    </div>
  </div>
</div>

<script>
  window.knowledgeData = @json($knowledge ?? []);
  window.documentsData = @json($documents ?? []);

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
<script src="{{ asset('js/knowledge.js') }}"></script>

</body>
</html>