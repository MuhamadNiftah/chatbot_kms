{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — AI KMS Didimax</title>
<link href="https://fonts.googleapis.com/css2?family=Cabinet+Grotesk:wght@400;500;700;800;900&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<canvas id="bg"></canvas>

<div class="wrapper">
  <div class="card">

    <div class="logo-wrap" style="align-items: center; text-align: center; gap: 8px; margin-bottom: 32px; display: flex; flex-direction: column;">
      <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0, 136, 255, 0.4); margin-bottom: 12px; background: transparent;">
        <img src="/icon.png" alt="Didimax Icon" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
      <div class="logo-title" style="font-size: 26px; font-weight: 900; color: white;">AI KMS Login</div>
      <div class="logo-sub" style="font-size: 11px; letter-spacing: 2px; color: #00e5ff; text-transform: uppercase;">Didimax Berjangka</div>
    </div>

    {{-- Error --}}
    @if(session('error'))
    <div class="alert alert-err">
      <span class="alert-icon">⚠️</span>
      <span>{{ session('error') }}</span>
    </div>
    @endif

    {{-- Success --}}
    @if(session('status'))
    <div class="alert alert-ok">
      <span class="alert-icon">✅</span>
      <span>{{ session('status') }}</span>
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" onsubmit="handleSubmit(event)" novalidate>
      @csrf

      <div class="field">
        <label>Email</label>
        <input
          type="email"
          name="email"
          placeholder="nama@perusahaan.com"
          value="{{ old('email') }}"
          autocomplete="email"
          required
          class="{{ $errors->has('email') ? 'error' : '' }}"
        >
      </div>

      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <input
            type="password"
            name="password"
            id="passwordField"
            placeholder="••••••••"
            autocomplete="current-password"
            required
            class="{{ $errors->has('password') ? 'error' : '' }}"
          >
          <button type="button" class="eye-btn" onclick="togglePwd()" id="eyeBtn" title="Tampilkan password">
            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit" id="submitBtn">
        <span id="btnText">Masuk</span>
        <div class="spinner" id="spinner"></div>
      </button>
    </form>

    <div class="card-footer">© 2026 · AI Chatbot KMS · v2.0</div>
  </div>
</div>

<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>