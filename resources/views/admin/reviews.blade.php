<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin : Reviews | Ketut Bali</title>
  @vite(['resources/css/app.css'])
  <style>
    body{font-family:Inter,system-ui,sans-serif;background:#F8FAFC;color:#0F172A}
    .admin-wrap{max-width:1160px;margin:0 auto;padding:28px 20px 40px}
    .top{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .top h1{font-size:28px;font-weight:800;letter-spacing:-.02em}
    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px}
    @media(max-width:640px){.stats{grid-template-columns:1fr}}
    .stat{background:#fff;border:1px solid #E2E8F0;border-radius:16px;padding:16px}
    .stat small{color:#64748B;font-weight:700;letter-spacing:.08em;text-transform:uppercase;font-size:11px}
    .stat b{font-size:26px;display:block;margin-top:4px}
    .table-wrap{background:#fff;border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(15,23,42,.06)}
    table{width:100%;border-collapse:collapse;font-size:13.5px}
    th{ text-align:left;padding:12px 14px;background:#F1F5F9;color:#475569;font-size:11px;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}
    td{padding:12px 14px;border-top:1px solid #F1F5F9;vertical-align:top}
    tr:hover td{background:#F8FAFC}
    .badge{padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;display:inline-block}
    .badge-on{background:#DCFCE7;color:#166534}
    .badge-off{background:#FEE2E2;color:#991B1B}
    .actions{display:flex;gap:6px;flex-wrap:wrap}
    .actions button{font-size:11px;padding:6px 10px;border-radius:999px;border:1px solid #E2E8F0;background:#fff;cursor:pointer;font-weight:700}
    .actions .ok{background:#0EA5E9;color:#fff;border-color:#0EA5E9}
    .actions .danger{color:#DC2626;border-color:#FECACA;background:#FEF2F2}
    .empty{padding:40px;text-align:center;color:#64748B}
    .pag{padding:14px;display:flex;justify-content:center}
  </style>
</head>
<body>
  <div class="admin-wrap">
    <div class="top">
      <div>
        <h1>💬 Reviews : Ketut Bali</h1>
        <p style="color:#64748B;margin-top:6px">Komentar tersinkron ke DB <code>reviews</code>. Kelola visibilitas & hapus spam.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('bookings.index') }}" style="padding:10px 16px;border-radius:999px;font-weight:700;text-decoration:none;background:#fff;border:1px solid #E2E8F0;color:#0F172A">📋 Bookings</a>
        <a href="{{ route('home') }}#testTrack" style="padding:10px 16px;border-radius:999px;font-weight:700;text-decoration:none;background:#0F172A;color:#fff">← Homepage</a>
        <form method="POST" action="{{ route('admin.logout') }}" style="display:inline">
          @csrf
          <button type="submit" style="padding:10px 16px;border-radius:999px;font-weight:700;cursor:pointer;background:#FEF2F2;border:1px solid #FECACA;color:#991B1B">🔓 Lock</button>
        </form>
      </div>
    </div>

    @if(session('success'))
      <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:12px 14px;border-radius:12px;margin-bottom:16px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div class="stats">
      <div class="stat"><small>Total Reviews</small><b>{{ $stats['total'] }}</b></div>
      <div class="stat"><small>Visible</small><b style="color:#059669">{{ $stats['visible'] }}</b></div>
      <div class="stat"><small>Avg Rating</small><b>{{ $stats['avg'] }} / 5 ★</b></div>
    </div>

    <div class="table-wrap">
      @if($all->count() === 0)
        <div class="empty">
          <div style="font-size:32px">💭</div>
          <p style="margin-top:8px;font-weight:700">Belum ada review</p>
          <p style="font-size:13px;margin-top:4px">Komentar dari Guest Stories akan muncul di sini setelah di-sync ke DB.</p>
        </div>
      @else
        <div style="overflow:auto">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Guest</th>
              <th>Rating</th>
              <th>Comment</th>
              <th>Visible</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($all as $r)
              <tr>
                <td><strong>#{{ $r->id }}</strong><div style="color:#94A3B8;font-size:11px">{{ $r->created_at->format('d M Y H:i') }}</div></td>
                <td>
                  <div style="font-weight:700">{{ $r->name }}</div>
                  <div style="color:#64748B;font-size:12px">{{ $r->from_location ?? ':' }}</div>
                </td>
                <td><span style="color:#F59E0B;font-weight:800">{{ str_repeat('★', $r->rating) }}</span><span style="color:#E2E8F0">{{ str_repeat('★', 5-$r->rating) }}</span><div style="font-size:11px;color:#64748B">{{ $r->rating }}/5</div></td>
                <td style="max-width:380px"><div style="white-space:pre-wrap;line-height:1.5">{{ \Illuminate\Support\Str::limit($r->comment, 220) }}</div></td>
                <td>@if($r->is_visible)<span class="badge badge-on">ON</span>@else<span class="badge badge-off">OFF</span>@endif</td>
                <td>
                  <div class="actions">
                    <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}">@csrf @method('PATCH')<button type="submit">{{ $r->is_visible ? 'Hide' : 'Show' }}</button></form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Hapus review #{{ $r->id }}?')">@csrf @method('DELETE')<button class="danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        </div>
        <div class="pag">{{ $all->links() }}</div>
      @endif
    </div>
    <p style="color:#94A3B8;font-size:12px;margin-top:14px;text-align:center">DB: <code>database/database.sqlite</code> • Table: <code>reviews</code></p>
  </div>
</body>
</html>
