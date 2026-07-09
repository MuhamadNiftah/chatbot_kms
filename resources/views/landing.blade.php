<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Didimax AI KMS — Knowledge Intelligence Platform</title>
<link href="https://fonts.googleapis.com/css2?family=Clash+Display:wght@400;500;600;700&family=Cabinet+Grotesk:wght@400;500;700;800;900&family=Instrument+Serif:ital@0;1&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<!-- Custom cursor -->
<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curRing"></div>

<!-- Orb canvas -->
<canvas id="orb-canvas"></canvas>

<div class="page">

<!-- ══════════════════ NAV ══════════════════ -->
<nav id="navbar">
  <div class="nav-logo" style="display: flex; align-items: center; justify-content: center;">
    <img src="/logo.png" alt="Didimax Logo" style="height: 36px; width: auto; max-width: 100%;">
  </div>
  <div class="nav-links">
    <a href="#features" class="nav-link">Fitur</a>
    <a href="#about" class="nav-link">Tentang</a>
    <a href="/login" class="btn btn-outline" style="font-size:13.5px;padding:9px 20px">Login</a>
    <a href="/chatbot" class="btn btn-fill" style="font-size:13.5px;padding:9px 22px">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
      Chatbot
    </a>
  </div>
</nav>

<!-- ══════════════════ HERO ══════════════════ -->
<section class="hero" style="max-width:100%;padding-left:56px;padding-right:56px">
  <div>

    <h1 class="hero-h1">
      Informasi Tepat<br>
      <span class="line-italic">Seketika,</span><br>
      Berbasis AI
    </h1>

    <p class="hero-p">
      Platform Knowledge Management berbasis kecerdasan buatan untuk seluruh divisi perusahaan. Jawaban akurat dari dokumen resmi, tersedia 24 jam nonstop.
    </p>

    <div class="hero-actions">
      <a href="/chatbot" class="btn btn-fill btn-hero">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        Mulai Chat Sekarang
      </a>
      <a href="/login" class="btn btn-outline btn-hero">
        Masuk ke Akun
      </a>
    </div>

    <div class="hero-metrics">
      <div class="metric">
        <div class="metric-val">99.2%</div>
        <div class="metric-key">Akurasi</div>
      </div>
      <div class="metric">
        <div class="metric-val">&lt;0.8s</div>
        <div class="metric-key">Respons</div>
      </div>
      <div class="metric">
        <div class="metric-val">24/7</div>
        <div class="metric-key">Aktif</div>
      </div>
      <div class="metric">
        <div class="metric-val">5+</div>
        <div class="metric-key">Divisi</div>
      </div>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="hero-right">
    <!-- Chat card -->
    <div class="chat-card">
      <div class="cc-header">
        <div class="cc-dot-row">
          <div class="cc-dot"></div>
          <div class="cc-dot"></div>
          <div class="cc-dot"></div>
        </div>
        <div class="cc-av ai" style="font-size:13px">🤖</div>
        <div>
          <div class="cc-title">AI Assistant</div>
          <div class="cc-sub">Didimax KMS · v2.0</div>
        </div>
        <div class="cc-live">
          <div class="live-dot"></div>
          LIVE
        </div>
      </div>

      <div class="cc-body">
        <div class="cc-msg b">
          <div class="cc-av ai">🤖</div>
          <div class="cc-bub">Halo! 👋 Saya siap membantu. Apa yang ingin Anda ketahui hari ini?</div>
        </div>
        <div class="cc-msg u">
          <div class="cc-av hu">👤</div>
          <div class="cc-bub">Apa prosedur pengajuan cuti tahunan?</div>
        </div>
        <div class="cc-msg b">
          <div class="cc-av ai">🤖</div>
          <div class="cc-bub">Berdasarkan dokumen HRD, pengajuan cuti dilakukan minimal <strong>3 hari kerja</strong> sebelumnya melalui sistem HRIS. Disetujui oleh atasan langsung.</div>
        </div>
        <div class="cc-msg b">
          <div class="cc-av ai">🤖</div>
          <div class="cc-typing">
            <span></span><span></span><span></span>
          </div>
        </div>
      </div>

      <div class="cc-chips">
        <span class="cc-chip">📋 HRD</span>
        <span class="cc-chip">⚖️ Legal</span>
        <span class="cc-chip">💻 IT</span>
        <span class="cc-chip">🛡️ CSO</span>
        <span class="cc-chip">🏢 Profil</span>
      </div>

      <div class="cc-input-row">
        <span>Tulis pertanyaan Anda...</span>
        <div class="cc-send-btn">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="white"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </div>
      </div>
    </div>

    <!-- mini cards -->
    <div class="mini-cards">
      <div class="mini-card">
        <div class="mini-card-icon">⚡</div>
        <div class="mini-card-val c1">0.8s</div>
        <div class="mini-card-lbl">Avg. Response</div>
        <div class="mini-card-bar"></div>
      </div>
      <div class="mini-card">
        <div class="mini-card-icon">📂</div>
        <div class="mini-card-val c2">500+</div>
        <div class="mini-card-lbl">Dokumen Terindeks</div>
      </div>
      <div class="mini-card">
        <div class="mini-card-icon">🧠</div>
        <div class="mini-card-val c3">GPT-4</div>
        <div class="mini-card-lbl">AI Engine</div>
      </div>
      <div class="mini-card">
        <div class="mini-card-icon">🔒</div>
        <div class="mini-card-val c4">AES</div>
        <div class="mini-card-lbl">Enkripsi Data</div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════ MARQUEE ══════════════════ -->
<div class="marquee-wrap">
  <div class="marquee-track" id="marqueeTrack">
    <!-- JS clones for seamless loop -->
  </div>
</div>

<!-- ══════════════════ FEATURES ══════════════════ -->
<section class="section" id="features">
  <div class="section-pre reveal">// 001 — Capabilities</div>
  <h2 class="section-h reveal">Platform lengkap<br>untuk semua kebutuhan</h2>
  <p class="section-sub reveal">Dibangun di atas model AI generasi terbaru, KMS Didimax memberikan jawaban dari dokumen internal secara instan.</p>

  <div class="bento">

    <!-- cell 1: NLP -->
    <div class="bento-cell bc-1 reveal">
      <div class="bento-num">// 01</div>
      <div class="bento-icon">🧠</div>
      <div class="bento-title">Natural Language Understanding</div>
      <div class="bento-desc">Tanya dalam bahasa sehari-hari. AI memahami konteks, sinonim, dan maksud pertanyaan Anda — bukan sekadar keyword search.</div>
      <div class="bento-visual">
        <span class="hl">query</span>(<span class="hl3">"cuti tahunan prosedur"</span>)<br>
        → <span class="hl2">intent</span>: <span class="hl3">leave_policy</span><br>
        → <span class="hl2">dept</span>: <span class="hl3">HRD</span><br>
        → <span class="hl2">confidence</span>: <span class="hl">98.4%</span>
      </div>
    </div>

    <!-- cell 2: multi dept -->
    <div class="bento-cell bc-2 reveal">
      <div class="bento-num">// 02</div>
      <div class="bento-icon">🗂️</div>
      <div class="bento-title">Cakupan Seluruh Divisi</div>
      <div class="bento-desc">Satu platform untuk semua divisi perusahaan. Dokumen diindeks otomatis dan selalu diperbarui secara real-time.</div>
      <div class="dept-tags">
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#60a5fa"></span>HRD & Rekrutmen</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#a78bfa"></span>Legal & Kepatuhan</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#34d399"></span>IT & Infrastruktur</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#fb923c"></span>CSO & Keamanan</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#f472b6"></span>Profil Perusahaan</span>
        <span class="dept-tag"><span class="dept-tag-dot" style="background:#facc15"></span>Layanan & Produk</span>
      </div>
    </div>

    <!-- cell 3: speed -->
    <div class="bento-cell bc-3 reveal" style="display:flex;flex-direction:column;align-items:flex-start">
      <div class="bento-num">// 03</div>
      <div class="bento-icon">⚡</div>
      <div class="bento-title">Respons Kilat</div>
      <div class="bento-desc">Rata-rata kurang dari satu detik.</div>
      <div class="speed-ring" style="margin-top:auto">
        <svg viewBox="0 0 120 120" width="120" height="120">
          <circle cx="60" cy="60" r="50" fill="none" stroke="rgba(26,107,255,.12)" stroke-width="8"/>
          <circle cx="60" cy="60" r="50" fill="none" stroke="url(#speedGrad)" stroke-width="8"
            stroke-dasharray="314" stroke-dashoffset="78" stroke-linecap="round">
            <animate attributeName="stroke-dashoffset" from="314" to="78" dur="1.8s" fill="freeze" begin="0.5s"/>
          </circle>
          <defs>
            <linearGradient id="speedGrad" x1="0" y1="0" x2="1" y2="0">
              <stop stop-color="#1a6bff"/><stop offset="1" stop-color="#00e5ff"/>
            </linearGradient>
          </defs>
        </svg>
        <div class="speed-label">
          <span class="val">&lt;1s</span>
          <span class="unit">RESPONSE</span>
        </div>
      </div>
    </div>

    <!-- cell 4: security -->
    <div class="bento-cell bc-4 reveal">
      <div class="bento-num">// 04</div>
      <div class="bento-icon">🔐</div>
      <div class="bento-title">Keamanan Enterprise</div>
      <div class="bento-desc">Autentikasi multi-faktor, enkripsi AES-256, dan log akses lengkap untuk audit keamanan data perusahaan.</div>
    </div>

    <!-- cell 5: analytics -->
    <div class="bento-cell bc-5 reveal">
      <div class="bento-num">// 05</div>
      <div class="bento-icon">📊</div>
      <div class="bento-title">Analitik & Insight</div>
      <div class="bento-desc">Pantau pertanyaan paling sering, waktu respons, dan kebutuhan dokumen baru melalui dashboard admin.</div>
    </div>

  </div>
</section>

<!-- ══════════════════ CTA ══════════════════ -->
<div class="cta-section reveal" id="about">
  <div class="cta-bg"></div>
  <div class="cta-border"></div>
  <div class="cta-inner">
    <div>
      <div class="section-pre" style="margin-bottom:20px">// Mulai Sekarang</div>
      <h2 class="cta-h">
        Siap mengakses<br>
        <em style="font-family:'Instrument Serif',serif;font-style:italic;background:linear-gradient(90deg,#00e5ff,#1a6bff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">semua informasi</em><br>
        perusahaan?
      </h2>
      <p class="cta-p" style="margin-top:16px">Mulai chat sekarang dan temukan jawaban dari ribuan halaman dokumen internal dalam hitungan detik.</p>
    </div>
    <div class="cta-actions">
      <a href="/chatbot" class="btn btn-fill" style="padding:16px 36px;font-size:15px;font-weight:800;white-space:nowrap">
        🚀 &nbsp;Mulai Chat Gratis
      </a>
      <a href="/login" class="btn btn-outline" style="padding:15px 30px;font-size:14px;white-space:nowrap">
        Login ke Dashboard
      </a>
    </div>
  </div>
</div>

<!-- ══════════════════ FOOTER ══════════════════ -->
<footer>
  <div>
    <div style="font-weight:700;color:rgba(180,210,255,.5);margin-bottom:4px;font-size:13px">DIDIMAX BERJANGKA</div>
    <div>© 2025 AI Knowledge Management System</div>
  </div>
  <div class="footer-right">
    <a href="#">Kebijakan Privasi</a>
    <a href="#">Syarat Penggunaan</a>
    <a href="/chatbot">Chatbot</a>
    <a href="/login">Login</a>
  </div>
</footer>

</div><!-- /page -->

<!-- ══════════════════ SCRIPTS ══════════════════ -->
<script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>