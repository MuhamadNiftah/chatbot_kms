{{-- resources/views/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password — AI KMS Didimax</title>
<link href="https://fonts.googleapis.com/css2?family=Cabinet+Grotesk:wght@400;500;700;800;900&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/forgot-password.css') }}">
</head>
<body>

<canvas id="bg"></canvas>

<div class="wrapper">
  <div class="card">

    <a href="{{ route('login') }}" class="back-link">
      <span class="back-arrow">←</span> Kembali Login
    </a>

    {{-- SUCCESS STATE --}}
    <div class="success-box" id="successBox">
      <div class="success-icon">📬</div>
      <div class="success-title">Email Terkirim!</div>
      <div class="success-desc">Link reset password telah dikirim ke</div>
      <div class="success-email" id="sentEmail"></div>
      <div class="success-desc" style="font-size:13px;margin-top:4px">Periksa inbox atau folder spam Anda. Link berlaku selama <strong style="color:var(--white)">60 menit</strong>.</div>
    </div>

    {{-- FORM STATE --}}
    <div class="form-box" id="formBox">
      <div class="icon-area">
        <div class="icon-circle">🔑</div>
        <div class="icon-title">Lupa Password?</div>
        <div class="icon-desc">Masukkan email terdaftar Anda. Kami akan kirimkan link untuk membuat password baru.</div>
      </div>

      @if(session('status'))
      <div style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.12);border:1px solid rgba(34,197,94,0.3);color:#86efac;font-size:13.5px;font-weight:500;margin-bottom:20px">
        ✅ <span>{{ session('status') }}</span>
      </div>
      @endif

      @if($errors->any())
      <div style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:12px;background:rgba(255,77,109,0.12);border:1px solid rgba(255,77,109,0.3);color:#ffb3c1;font-size:13.5px;font-weight:500;margin-bottom:20px">
        ⚠️ <span>{{ $errors->first() }}</span>
      </div>
      @endif

      <form method="POST" action="{{ route('password.email') }}" onsubmit="handleSubmit(event)" id="forgotForm">
        @csrf
        <label>Alamat Email</label>
        <input
          type="email"
          name="email"
          id="emailInput"
          placeholder="nama@perusahaan.com"
          value="{{ old('email') }}"
          autocomplete="email"
          required
        >

        <button type="submit" class="btn-submit" id="submitBtn">
          <span id="btnText">Kirim Link Reset</span>
          <div class="spinner" id="spinner"></div>
        </button>
      </form>
    </div>

    <div class="help-text">© 2026 · AI KMS · Didimax Berjangka</div>
  </div>
</div>

<script src="{{ asset('js/forgot-password.js') }}"></script>
</body>
</html>