<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Manajemen Admin') | Ketut Bali</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/ketut-logo.jpeg') }}">
  @vite(['resources/css/app.css'])
  <style>
    :root{
      --adm-bg:#F1F5F9;
      --adm-surface:#FFFFFF;
      --adm-ink:#0F172A;
      --adm-muted:#64748B;
      --adm-border:#E2E8F0;
      --adm-brand:#0369A1;
      --adm-brand-soft:#E0F2FE;
      --adm-sidebar:#0F172A;
    }
    *{box-sizing:border-box}
    body{font-family:'Inter',system-ui,sans-serif;background:var(--adm-bg);color:var(--adm-ink);margin:0;overflow-x:clip}
    .adm-shell{display:grid;grid-template-columns:256px minmax(0,1fr);min-height:100vh}
    .adm-sidebar{
      background:var(--adm-sidebar);color:#E2E8F0;padding:22px 16px;
      display:flex;flex-direction:column;gap:22px;position:sticky;top:0;height:100vh;
      border-right:1px solid rgba(255,255,255,.08);z-index:40;
    }
    .adm-brand{display:flex;align-items:center;gap:12px;padding:4px 6px}
    .adm-brand-logo{
      width:44px;height:44px;border-radius:11px;background:#000;border:1px solid rgba(255,255,255,.18);
      padding:2px;overflow:hidden;flex-shrink:0;display:grid;place-items:center;
    }
    .adm-brand-logo img{width:100%;height:100%;object-fit:contain;border-radius:9px}
    .adm-brand-name{font-family:'Montserrat',sans-serif;font-weight:800;font-size:16px;color:#fff;line-height:1.15}
    .adm-brand-sub{font-size:10.5px;letter-spacing:.1em;text-transform:uppercase;color:#94A3B8;margin-top:3px;font-weight:600}

    .adm-nav-label{font-size:10px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#64748B;padding:0 10px 6px}
    .adm-nav{display:grid;gap:4px}
    .adm-nav a{
      display:flex;align-items:center;gap:11px;padding:11px 12px;border-radius:11px;
      color:#CBD5E1;font-size:13.5px;font-weight:600;transition:.18s ease;
    }
    .adm-nav a:hover{background:rgba(255,255,255,.07);color:#fff}
    .adm-nav a.active{background:#0369A1;color:#fff;box-shadow:0 8px 20px rgba(3,105,161,.28)}
    .adm-nav-ico{width:20px;text-align:center;font-size:15px;flex-shrink:0}

    .adm-sidebar-foot{margin-top:auto;display:grid;gap:8px;padding-top:14px;border-top:1px solid rgba(255,255,255,.08)}
    .adm-side-btn{
      width:100%;display:flex;align-items:center;justify-content:center;gap:8px;
      padding:10px 12px;border-radius:11px;font-size:13px;font-weight:700;transition:.18s;border:1px solid transparent;
    }
    .adm-side-btn--ghost{background:rgba(255,255,255,.06);color:#E2E8F0;border-color:rgba(255,255,255,.1)}
    .adm-side-btn--ghost:hover{background:rgba(255,255,255,.12);color:#fff}
    .adm-side-btn--logout{background:rgba(239,68,68,.14);color:#FCA5A5;border-color:rgba(239,68,68,.24)}
    .adm-side-btn--logout:hover{background:#DC2626;color:#fff;border-color:#DC2626}

    .adm-topbar{
      display:none;position:sticky;top:0;z-index:35;background:rgba(15,23,42,.96);backdrop-filter:blur(10px);
      color:#fff;padding:12px 16px;align-items:center;justify-content:space-between;gap:12px;
      border-bottom:1px solid rgba(255,255,255,.08);
    }
    .adm-menu-btn{
      width:40px;height:40px;border-radius:10px;border:1px solid rgba(255,255,255,.2);
      background:rgba(255,255,255,.06);color:#fff;font-size:18px;display:grid;place-items:center;
    }
    .adm-backdrop{display:none;position:fixed;inset:0;background:rgba(15,23,42,.58);z-index:39}
    .adm-backdrop.open{display:block}

    .adm-main{min-width:0;padding:28px 30px 44px}
    .adm-container{max-width:1180px;margin:0 auto}
    .adm-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:24px}
    .adm-kicker{font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:var(--adm-brand)}
    .adm-title{font-family:'Montserrat',sans-serif;font-size:26px;font-weight:800;letter-spacing:-.02em;margin-top:4px;line-height:1.15}
    .adm-sub{color:var(--adm-muted);font-size:13.5px;margin-top:6px;line-height:1.55}
    .adm-head-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}

    .adm-btn{
      display:inline-flex;align-items:center;justify-content:center;gap:8px;
      padding:10px 16px;border-radius:11px;font-size:13px;font-weight:700;
      border:1px solid transparent;cursor:pointer;transition:.18s ease;white-space:nowrap;text-decoration:none;
    }
    .adm-btn--primary{background:var(--adm-brand);color:#fff;box-shadow:0 8px 18px rgba(3,105,161,.22)}
    .adm-btn--primary:hover{background:#0284C7;transform:translateY(-1px)}
    .adm-btn--dark{background:#0F172A;color:#fff}
    .adm-btn--dark:hover{background:#1E293B}
    .adm-btn--ghost{background:#fff;color:var(--adm-ink);border-color:var(--adm-border)}
    .adm-btn--ghost:hover{border-color:#94A3B8;background:#F8FAFC}
    .adm-btn--danger{background:#FEF2F2;color:#B91C1C;border-color:#FECACA}
    .adm-btn--danger:hover{background:#DC2626;color:#fff;border-color:#DC2626}

    .adm-alert{padding:13px 16px;border-radius:13px;margin-bottom:18px;font-size:13.5px;font-weight:600;line-height:1.5}
    .adm-alert--ok{background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46}
    .adm-alert--err{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B}

    .adm-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:22px}
    .adm-stat{background:var(--adm-surface);border:1px solid var(--adm-border);border-radius:16px;padding:16px 18px;box-shadow:0 4px 16px rgba(15,23,42,.04)}
    .adm-stat small{color:var(--adm-muted);font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:10.5px}
    .adm-stat b{font-family:'Montserrat',sans-serif;font-size:26px;display:block;margin-top:6px;line-height:1.1}
    .adm-stat span{display:block;font-size:12px;color:var(--adm-muted);margin-top:4px}

    .adm-card{background:var(--adm-surface);border:1px solid var(--adm-border);border-radius:18px;box-shadow:0 6px 24px rgba(15,23,42,.05);overflow:hidden}
    .adm-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 18px;border-bottom:1px solid #F1F5F9}
    .adm-card-head h2{font-family:'Montserrat',sans-serif;font-size:16px;font-weight:800;margin:0}
    .adm-card-body{padding:18px}

    .adm-table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
    .adm-table{width:100%;border-collapse:collapse;font-size:13.5px;min-width:740px}
    .adm-table th{text-align:left;padding:12px 14px;background:#F8FAFC;color:#475569;font-size:10.5px;letter-spacing:.09em;text-transform:uppercase;white-space:nowrap;border-bottom:1px solid #E2E8F0}
    .adm-table td{padding:13px 14px;border-top:1px solid #F1F5F9;vertical-align:top}
    .adm-table tr:hover td{background:#F8FAFC}

    .adm-badge{padding:4px 10px;border-radius:999px;font-size:10.5px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;display:inline-flex;align-items:center}
    .adm-badge--pending{background:#FEF3C7;color:#92400E}
    .adm-badge--confirmed{background:#DCFCE7;color:#166534}
    .adm-badge--cancelled{background:#FEE2E2;color:#991B1B}
    .adm-badge--info{background:#E0F2FE;color:#075985}
    .adm-badge--on{background:#DCFCE7;color:#166534}
    .adm-badge--off{background:#FEE2E2;color:#991B1B}

    .adm-actions{display:flex;gap:6px;flex-wrap:wrap}
    .adm-chip-btn{
      font-size:11px;padding:6px 10px;border-radius:999px;border:1px solid #E2E8F0;
      background:#fff;color:#0F172A;cursor:pointer;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px;
    }
    .adm-chip-btn:hover{border-color:#94A3B8;background:#F8FAFC}
    .adm-chip-btn--ok{background:#0369A1;color:#fff;border-color:#0369A1}
    .adm-chip-btn--ok:hover{background:#0284C7;border-color:#0284C7}
    .adm-chip-btn--wa{background:#ECFDF5;color:#166534;border-color:#A7F3D0}
    .adm-chip-btn--wa:hover{background:#166534;color:#fff;border-color:#166534}
    .adm-chip-btn--danger{color:#DC2626;border-color:#FECACA;background:#FEF2F2}
    .adm-chip-btn--danger:hover{background:#DC2626;color:#fff;border-color:#DC2626}

    .adm-empty{padding:42px 20px;text-align:center;color:var(--adm-muted)}
    .adm-pag{padding:14px;display:flex;justify-content:center}

    @media (max-width:960px){
      .adm-shell{grid-template-columns:1fr}
      .adm-topbar{display:flex}
      .adm-sidebar{
        position:fixed;left:0;top:0;bottom:0;width:272px;height:100dvh;
        transform:translateX(-105%);transition:transform .25s ease;
      }
      .adm-sidebar.open{transform:translateX(0)}
      .adm-main{padding:20px 16px 36px}
      .adm-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
    }
    @media (max-width:520px){
      .adm-title{font-size:22px}
      .adm-head-actions{width:100%}
      .adm-head-actions .adm-btn{flex:1}
      .adm-stats{gap:10px}
      .adm-stat{padding:14px}
      .adm-stat b{font-size:22px}
    }
  </style>
  @stack('styles')
</head>
<body>
  <header class="adm-topbar">
    <div style="display:flex;align-items:center;gap:10px;min-width:0">
      <span class="adm-brand-logo" style="width:36px;height:36px;border-radius:9px"><img src="{{ asset('images/ketut-logo.jpeg') }}" alt="Ketut Bali logo"></span>
      <div style="min-width:0">
        <div class="adm-brand-name" style="font-size:14.5px">Ketut Bali</div>
        <div class="adm-brand-sub" style="font-size:9.5px;margin-top:1px">Manajemen Admin</div>
      </div>
    </div>
    <button type="button" class="adm-menu-btn" id="admMenuBtn" aria-label="Buka menu admin" aria-expanded="false">☰</button>
  </header>

  <div class="adm-backdrop" id="admBackdrop"></div>

  <div class="adm-shell">
    <aside class="adm-sidebar" id="admSidebar" aria-label="Navigasi admin">
      <div class="adm-brand">
        <span class="adm-brand-logo"><img src="{{ asset('images/ketut-logo.jpeg') }}" alt="Ketut Bali logo"></span>
        <div>
          <div class="adm-brand-name">Ketut Bali</div>
          <div class="adm-brand-sub">Admin Portal</div>
        </div>
      </div>

      <div>
        <div class="adm-nav-label">Manajemen</div>
        <nav class="adm-nav">
          <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="adm-nav-ico">◈</span><span>Dashboard</span>
          </a>
          <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.index') ? 'active' : '' }}">
            <span class="adm-nav-ico">📋</span><span>Daftar Booking</span>
          </a>
          <a href="{{ route('admin.bookings.create') }}" class="{{ request()->routeIs('admin.bookings.create') ? 'active' : '' }}">
            <span class="adm-nav-ico">＋</span><span>Booking Baru</span>
          </a>
          <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews') ? 'active' : '' }}">
            <span class="adm-nav-ico">💬</span><span>Moderasi Review</span>
          </a>
        </nav>
      </div>

      <div class="adm-sidebar-foot">
        <a href="{{ route('home') }}" class="adm-side-btn adm-side-btn--ghost">← Lihat Website</a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="adm-side-btn adm-side-btn--logout">🔒 Logout Admin</button>
        </form>
      </div>
    </aside>

    <main class="adm-main">
      <div class="adm-container">
        @if(session('success'))
          <div class="adm-alert adm-alert--ok" role="status">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="adm-alert adm-alert--err" role="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin:6px 0 0 18px;list-style:disc;font-weight:500">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </div>
    </main>
  </div>

  <script>
    (() => {
      const btn = document.getElementById('admMenuBtn');
      const sidebar = document.getElementById('admSidebar');
      const backdrop = document.getElementById('admBackdrop');
      const setOpen = (open) => {
        sidebar?.classList.toggle('open', open);
        backdrop?.classList.toggle('open', open);
        btn?.setAttribute('aria-expanded', String(open));
      };
      btn?.addEventListener('click', () => setOpen(!sidebar?.classList.contains('open')));
      backdrop?.addEventListener('click', () => setOpen(false));
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    })();
  </script>
  @stack('scripts')
</body>
</html>
