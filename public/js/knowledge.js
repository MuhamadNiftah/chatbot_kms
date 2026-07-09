const knowledgeData = window.knowledgeData || [];
const documentsData = window.documentsData || [];

// Tabs
let currentTab = 'teks';
function switchTab(tab) {
  currentTab = tab;
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
  event.target.classList.add('active');
  document.getElementById('tab-' + tab).classList.add('active');
  filterTable();
}

// Modals
function openTextModal() { document.getElementById('textModal').classList.add('open'); }
function closeTextModal() { document.getElementById('textModal').classList.remove('open'); }
function openEditModal() { document.getElementById('editModal').classList.add('open'); }
function closeEditModal() { document.getElementById('editModal').classList.remove('open'); }
function openUploadModal() { document.getElementById('uploadModal').classList.add('open'); }
function closeUploadModal() { document.getElementById('uploadModal').classList.remove('open'); }
function closeViewModal() { document.getElementById('viewModal').classList.remove('open'); }
function closeDeleteModal() { document.getElementById('deleteModal').classList.remove('open'); }

document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) {
      this.classList.remove('open');
    }
  });
});

// View Knowledge
function viewKnowledge(index) {
  const item = knowledgeData[index];
  document.getElementById('viewJudul').textContent = item.judul;
  document.getElementById('viewKategori').textContent = item.kategori;
  document.getElementById('viewTanggal').textContent = new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
  document.getElementById('viewIsi').textContent = item.isi;
  document.getElementById('viewSubtitle').textContent = 'Kategori: ' + item.kategori;
  document.getElementById('viewModal').classList.add('open');
}

// Edit Knowledge
function editKnowledge(index) {
  const item = knowledgeData[index];
  document.getElementById('editJudul').value = item.judul;
  document.getElementById('editKategori').value = item.kategori;
  document.getElementById('editIsi').value = item.isi;
  document.getElementById('editForm').action = '/knowledge/update/' + item.id;
  openEditModal();
}

// Delete
let deleteId = null;
let deleteType = null;
function deleteKnowledge(id, type) {
  deleteId = id;
  deleteType = type; // 'teks' or 'dokumen'
  document.getElementById('deleteModal').classList.add('open');
}

function confirmDelete() {
  if (deleteId) {
    // Currently only /knowledge/{id} route is defined in your web.php.
    // Assuming documents can also be deleted similarly, or adjust URL if needed.
    // For now we will call /knowledge/{id} regardless (ensure backend handles both or add route)
    const url = deleteType === 'teks' ? `/knowledge/${deleteId}` : `/documents/${deleteId}`; 
    fetch(url, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
        'Content-Type': 'application/json'
      }
    }).then(response => {
      if (response.ok) { window.location.reload(); }
      else { alert('Gagal menghapus data'); }
    }).catch(err => {
      console.error('Error:', err);
      alert('Terjadi kesalahan');
    });
  }
}

// Filter Table
function filterTable() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  const tableId = currentTab === 'teks' ? 'kbTable-teks' : 'kbTable-dokumen';
  const countId = currentTab === 'teks' ? 'count-teks' : 'count-dokumen';
  const rows = document.querySelectorAll(`#${tableId} tbody tr`);
  let visible = 0;
  
  rows.forEach(row => {
    // skip empty state rows
    if (row.cells.length === 1) return;
    const match = row.innerText.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  
  const countEl = document.getElementById(countId);
  if(countEl) countEl.textContent = visible + ' entri';
}

// Upload File Logic
const MAX_SIZE_MB = 10;
const MAX_SIZE_BYTES = MAX_SIZE_MB * 1024 * 1024;

function formatSize(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / 1048576).toFixed(1) + ' MB';
}

function showFile(fileOrFiles) {
  const isMultiple = fileOrFiles instanceof FileList || Array.isArray(fileOrFiles);
  const count = isMultiple ? fileOrFiles.length : 1;
  const firstFile = isMultiple ? fileOrFiles[0] : fileOrFiles;

  const ext = firstFile.name.split('.').pop().toLowerCase();
  let icon = '📄';
  if (['jpg', 'jpeg', 'png', 'bmp'].includes(ext)) icon = '🖼️';
  else if (['xlsx', 'xls', 'csv'].includes(ext)) icon = '📊';
  else if (['docx', 'doc'].includes(ext)) icon = '📝';
  else if (ext === 'pdf') icon = '📕';

  document.getElementById('dropZone').classList.add('has-file');
  document.getElementById('dropIcon').textContent = '✅';
  document.getElementById('dropTitle').textContent = count > 1 ? `${count} file dipilih` : 'File dipilih';
  document.getElementById('fileIco').textContent = count > 1 ? '📚' : icon;
  document.getElementById('fileName').textContent = count > 1 ? `${count} File terpilih` : firstFile.name;
  
  let totalSize = 0;
  if (isMultiple) {
    for (let f of fileOrFiles) totalSize += f.size;
  } else {
    totalSize = firstFile.size;
  }
  
  document.getElementById('fileSize').textContent = formatSize(totalSize);
  document.getElementById('filePreview').classList.add('show');
}

function removeFile() {
  document.getElementById('fileInput').value = '';
  document.getElementById('dropZone').classList.remove('has-file');
  document.getElementById('dropIcon').textContent = '📂';
  document.getElementById('dropTitle').textContent = 'Klik atau drag file ke sini';
  document.getElementById('filePreview').classList.remove('show');
}

function onDragOver(e) { e.preventDefault(); document.getElementById('dropZone').classList.add('dragover'); }
function onDragLeave(e) { document.getElementById('dropZone').classList.remove('dragover'); }
function onFileChange(input) {
  const files = input.files;
  if (files.length === 0) return;
  for (let file of files) {
    if (file.size > MAX_SIZE_BYTES) {
      alert(`⚠️ File "${file.name}" terlalu besar! Maksimal ${MAX_SIZE_MB}MB.`);
      input.value = '';
      removeFile();
      return;
    }
  }
  showFile(files);
}

function onDrop(e) {
  e.preventDefault();
  document.getElementById('dropZone').classList.remove('dragover');
  const files = e.dataTransfer.files;
  if (files.length === 0) return;

  const allowedExt = ['pdf', 'docx', 'doc', 'xlsx', 'xls', 'txt', 'csv', 'jpg', 'jpeg', 'png', 'bmp'];
  for (let file of files) {
    const ext = file.name.split('.').pop().toLowerCase();
    if (!allowedExt.includes(ext)) {
      alert(`⚠️ Format file "${file.name}" tidak didukung.`);
      return;
    }
    if (file.size > MAX_SIZE_BYTES) {
      alert(`⚠️ File "${file.name}" terlalu besar! Maksimal ${MAX_SIZE_MB}MB.`);
      return;
    }
  }

  document.getElementById('fileInput').files = files;
  showFile(files);
}

function handleUploadSubmit(e) {
  const fileInput = document.getElementById('fileInput');
  if (fileInput.files[0] && fileInput.files[0].size > MAX_SIZE_BYTES) {
    e.preventDefault();
    alert(`⚠️ Ukuran file melebihi ${MAX_SIZE_MB}MB!`);
    return;
  }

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