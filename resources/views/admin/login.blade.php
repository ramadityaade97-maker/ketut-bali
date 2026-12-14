<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Login Admin | Ketut Bali</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/ketut-logo.jpeg') }}">
  @vite(['resources/css/app.css'])
  <style>
    body{
      font-family:'Inter',system-ui,sans-serif;
      background:radial-gradient(circle at top right, rgba(14,165,233,.2), transparent 45%), #0F172A;
      color:#0F172A;min-height:100vh;display:grid;place-items:center;padding:20px;margin:0;
    }
    .gate{
      width:100%;max-width:430px;background:#fff;border-radius:24px;padding:34px 30px;
      box-shadow:0 24px 60px rgba(0,0,0,.32);border:1px solid rgba(255,255,255,.12);
    }
    .gate-logo{
      width:68px;height:68px;border-radius:16px;background:#000;padding:3px;overflow:hidden;
      display:grid;place-items:center;margin:0 auto 14px;border:1px solid #1E293B;
      box-shadow:0 10px 24px rgba(15,23,42,.22);
    }
    .gate-logo img{width:100%;height:100%;object-fit:contain;border-radius:13px}
    .gate-kicker{text-align:center;font-size:10.5px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#0369A1}
    .gate h1{font-family:'Montserrat',sans-serif;font-size:23px;text-align:center;letter-spacing:-.02em;margin:6px 0 0;color:#0F172A}
    .gate p.sub{color:#64748B;font-size:13.5px;text-align:center;margin-top:8px;line-height:1.6}
    label{display:block;font-size:11.5px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#334155;margin:22px 0 8px}
    .row{position:relative;display:flex;align-items:center}
    input[type=password],input[type=text]{
      width:100%;padding:14px 54px 14px 15px;border-radius:14px;border:1.5px solid #CBD5E1;
      font-size:15px;font-family:inherit;transition:all .2s;background:#fff;
    }
    input:focus{outline:none;border-color:#0369A1;box-shadow:0 0 0 4px rgba(3,105,161,.15)}
    .toggle{
      position:absolute;right:5px;width:42px;height:42px;border-radius:10px;border:1px solid #E2E8F0;
      background:#F8FAFC;cursor:pointer;font-size:15px;display:grid;place-items:center;color:#475569;
    }
    .toggle:hover{background:#0F172A;color:#fff;border-color:#0F172A}
    button.submit{
      width:100%;margin-top:18px;padding:15px;border-radius:14px;border:0;
      background:#0369A1;color:#fff;font-size:14.5px;font-weight:800;letter-spacing:.02em;
      cursor:pointer;box-shadow:0 12px 24px rgba(3,105,161,.26);transition:transform .15s,background .2s;
    }
    button.submit:hover{background:#0284C7;transform:translateY(-1px)}
    .alert{padding:12px 14px;border-radius:13px;font-size:13px;margin-top:18px;line-height:1.5;font-weight:600}
    .alert-err{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B}
    .alert-ok{background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46}
    .hint{margin-top:22px;padding-top:18px;border-top:1px dashed #E2E8F0;text-align:center;font-size:12px;color:#64748B;line-height:1.6}
    .hint a{color:#0369A1;font-weight:700;text-decoration:none}
    .hint a:hover{text-decoration:underline}
    @media (max-width:480px){
      .gate{padding:26px 20px;border-radius:20px}
      input[type=password],input[type=text]{font-size:16px}
    }
  </style>
</head>
<body>
  <main class="gate">
    <div class="gate-logo">
      <img src="{{ asset('images/ketut-logo.jpeg') }}" alt="Ketut Bali logo">
    </div>
    <div class="gate-kicker">Ketut Bali Management</div>
    <h1>Login Sebagai Admin</h1>
    <p class="sub">Masuk untuk mengakses dashboard manajemen, membuat booking baru, serta mengelola pesanan dan review tamu.</p>

    @if(session('success'))
      <div class="alert alert-ok" role="status" aria-live="polite">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-err" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.attempt') }}" autocomplete="off">
      @csrf
      <label for="password">Password Admin</label>
      <div class="row">
        <input type="password" id="password" name="password" placeholder="Masukkan password admin" autocomplete="current-password" required autofocus>
        <button type="button" class="toggle" id="togglePw" title="Tampilkan password" aria-label="Tampilkan password">👁</button>
      </div>
      <button type="submit" class="submit">Masuk ke Dashboard Admin →</button>
    </form>

    <div class="hint">
      Halaman khusus pengelola. 5 percobaan gagal akan mengunci akses selama 1 menit.<br>
      <a href="{{ route('home') }}">← Kembali ke Website Utama</a>
    </div>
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
