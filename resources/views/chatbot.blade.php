<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KMS Assistant</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
</head>
<body>

<div class="bg-ambient"></div>
<div class="bg-grid"></div>

<div class="wrap">
  <div class="container">

    <div class="header">
      <div class="hicon">🤖</div>
      <div class="htxt">
        <h1>KMS Assistant</h1>
        <p>Knowledge Management System</p>
      </div>
      <div class="hstatus">
        <select id="llmModel" class="model-sel">
          <option value="deepseek-chat">DeepSeek Chat</option>
        </select>
        <div class="dot"></div> Online
      </div>
    </div>

    <div class="chatbox" id="chatBox"></div>

    <div class="input-area">
      <div class="input-row">
        <input type="text" id="message" class="ifield" placeholder="Tulis pertanyaan Anda..." onkeypress="handleKey(event)">
        <button class="sbtn" onclick="sendMessage()">
          <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
        </button>
      </div>
    </div>

  </div>
</div>

<script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>