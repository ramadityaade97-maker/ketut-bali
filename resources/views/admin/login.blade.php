<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Login : Ketut Bali</title>
  @vite(['resources/css/app.css'])
  <style>
    body{font-family:Inter,system-ui,sans-serif;background:#0F172A;color:#0F172A;min-height:100vh;display:grid;place-items:center;padding:24px}
    .gate{width:100%;max-width:420px;background:#fff;border-radius:24px;padding:34px 30px;box-shadow:0 18px 40px rgba(0,0,0,.24)}
    .gate-logo{width:56px;height:56px;border-radius:16px;background:#0369A1;color:#fff;display:grid;place-items:center;font-size:24px;margin:0 auto 16px;box-shadow:none}
    .gate h1{font-family:Montserrat,sans-serif;font-size:22px;text-align:center;letter-spacing:-.02em}
    .gate p.sub{color:#64748B;font-size:13.5px;text-align:center;margin-top:8px;line-height:1.6}
    label{display:block;font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;margin:22px 0 8px}
    .row{position:relative;display:flex;align-items:center}
    input[type=password]{width:100%;padding:14px 54px 14px 15px;border-radius:14px;border:1.5px solid #E2E8F0;font-size:15px;font-family:inherit;transition:all .2s}
    input[type=password]:focus{outline:3px solid #0369A1;outline-offset:2px;border-color:#0369A1;box-shadow:0 0 0 4px rgba(3,105,161,.15)}
    .toggle{position:absolute;right:4px;width:44px;height:44px;border-radius:9px;border:1px solid #E2E8F0;background:#F8FAFC;cursor:pointer;font-size:15px;display:grid;place-items:center;color:#475569}
    .toggle:hover{background:#0F172A;color:#fff;border-color:#0F172A}
    button.submit{width:100%;margin-top:20px;padding:15px;border-radius:14px;border:0;background:#0369A1;color:#fff;font-size:15px;font-weight:800;letter-spacing:.02em;cursor:pointer;box-shadow:none;transition:transform .15s,box-shadow .2s}
    button.submit:hover{transform:translateY(-2px);box-shadow:none}
    .alert{padding:12px 14px;border-radius:13px;font-size:13px;margin-top:18px;line-height:1.5}
    .alert-err{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B}
    .alert-ok{background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46}
    .hint{margin-top:22px;padding-top:18px;border-top:1px dashed #E2E8F0;text-align:center;font-size:12px;color:#94A3B8;line-height:1.6}
    .hint a{color:#0EA5E9;font-weight:700;text-decoration:none}
  </style>
</head>
<body>
  <main class="gate">
    <div class="gate-logo">🔒</div>
    <h1>Admin Area</h1>
    <p class="sub">Masukkan password untuk melihat data booking &amp; review. Area ini tidak untuk umum.</p>

    @if(session('success'))
      <div class="alert alert-ok" role="status" aria-live="polite">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-err" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.attempt') }}" autocomplete="off">
      @csrf
      <label for="password">Password</label>
      <div class="row">
        <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required autofocus>
        <button type="button" class="toggle" id="togglePw" title="Tampilkan password" aria-label="Tampilkan password">👁</button>
      </div>
      <button type="submit" class="submit">Unlock →</button>
    </form>

    <div class="hint">Halaman ini dilindungi. 5 percobaan gagal = kunci 1 menit.<br><a href="{{ route('home') }}#booking">← Kembali ke website</a></div>
  </main>

  <script>
    (() => {
      const btn = document.getElementById('togglePw');
      const input = document.getElementById('password');
      btn?.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.textContent = show ? '🙈' : '👁';
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        input.focus();
      });
    })();
  </script>
</body>
</html>
