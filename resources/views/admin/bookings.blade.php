<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin : Bookings | Ketut Bali</title>
  @vite(['resources/css/app.css'])
  <style>
    body{font-family:Inter,system-ui,sans-serif;background:#F8FAFC;color:#0F172A}
    .admin-wrap{max-width:1160px;margin:0 auto;padding:28px 20px 40px}
    .top{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .top h1{font-size:28px;font-weight:800;letter-spacing:-.02em}
    .top a.btn{padding:10px 16px;border-radius:999px;font-weight:700;text-decoration:none}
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
    .badge{padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;display:inline-block}
    .badge-pending{background:#FEF3C7;color:#92400E}
    .badge-confirmed{background:#DCFCE7;color:#166534}
    .badge-cancelled{background:#FEE2E2;color:#991B1B}
    .actions{display:flex;gap:6px;flex-wrap:wrap}
    .actions button,.actions a{font-size:11px;padding:6px 10px;border-radius:999px;border:1px solid #E2E8F0;background:#fff;cursor:pointer;font-weight:700}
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
        <h1>📋 Bookings : Ketut Bali</h1>
        <p style="color:#64748B;margin-top:6px">Data dari form <code>#booking</code> langsung tersimpan di tabel <code>bookings</code> (SQLite). Halaman ini membaca DB.</p>
      </div>
      <div style="display:flex;gap:10px">
        <a href="{{ route('home') }}#booking" class="btn" style="background:#fff;border:1px solid #E2E8F0;color:#0F172A">← Lihat Form</a>
        <a href="{{ route('home') }}" class="btn" style="background:#0F172A;color:#fff">Homepage</a>
        <form method="POST" action="{{ route('admin.logout') }}" style="display:inline">
          @csrf
          <button type="submit" class="btn" style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;cursor:pointer">🔓 Lock</button>
        </form>
      </div>
    </div>

    @if(session('success'))
      <div style="background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:12px 14px;border-radius:12px;margin-bottom:16px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div class="stats">
      <div class="stat"><small>Total Bookings</small><b>{{ $stats['total'] }}</b></div>
      <div class="stat"><small>Pending</small><b style="color:#D97706">{{ $stats['pending'] }}</b></div>
      <div class="stat"><small>Confirmed</small><b style="color:#059669">{{ $stats['confirmed'] }}</b></div>
    </div>

    <div class="table-wrap">
      @if($bookings->count() === 0)
        <div class="empty">
          <div style="font-size:32px">📭</div>
          <p style="margin-top:8px;font-weight:700">Belum ada booking</p>
          <p style="font-size:13px;margin-top:4px">Coba isi form di <a href="{{ url('/') }}#booking" style="color:#0EA5E9;font-weight:700">homepage → Booking</a> lalu refresh halaman ini.</p>
        </div>
      @else
        <div style="overflow:auto">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Tamu</th>
              <th>Kontak</th>
              <th>Tour</th>
              <th>Rencana</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($bookings as $b)
              <tr>
                <td><strong>#{{ $b->id }}</strong><div style="color:#94A3B8;font-size:11px">{{ $b->created_at->format('d M Y H:i') }}</div></td>
                <td>
                  <div style="font-weight:700">{{ $b->full_name }}</div>
                  <div style="color:#64748B;font-size:12px">{{ $b->country }} • {{ $b->guests }}</div>
                </td>
                <td>
                  <div style="font-size:12px">{{ $b->email }}</div>
                  <div style="color:#0EA5E9;font-weight:600;font-size:12px">{{ $b->whatsapp }}</div>
                </td>
                <td>
                  <div style="font-weight:600">{{ $b->vehicle }}</div>
                  <div style="color:#64748B;font-size:12px">{{ $b->tour_date->format('d M Y') }} • {{ $b->duration }}</div>
                  @if($b->tour_type)<div style="font-size:11px;margin-top:4px"><span class="badge" style="background:#E0F2FE;color:#0C4A6E">{{ $b->tour_type }}</span></div>@endif
                </td>
                <td style="max-width:280px">
                  <div style="white-space:pre-wrap;line-height:1.5">{{ \Illuminate\Support\Str::limit($b->tour_plan, 140) }}</div>
                  @if($b->special_request)<div style="color:#64748B;font-size:11px;margin-top:6px;border-left:2px solid #E2E8F0;padding-left:8px">{{ \Illuminate\Support\Str::limit($b->special_request, 100) }}</div>@endif
                </td>
                <td><span class="badge badge-{{ $b->status }}">{{ $b->status }}</span></td>
                <td>
                  <div class="actions">
                    @if($b->status !== 'confirmed')
                      <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="confirmed"><button class="ok" type="submit">Confirm</button></form>
                    @endif
                    @if($b->status !== 'cancelled')
                      <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button type="submit">Cancel</button></form>
                    @endif
                    @if($b->status !== 'pending')
                      <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="pending"><button type="submit">Pending</button></form>
                    @endif
                    <form method="POST" action="{{ route('bookings.destroy', $b) }}" onsubmit="return confirm('Hapus booking #{{ $b->id }}?')">@csrf @method('DELETE')<button class="danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        </div>
        <div class="pag">{{ $bookings->links() }}</div>
      @endif
    </div>

    <p style="color:#94A3B8;font-size:12px;margin-top:14px;text-align:center">DB: <code>database/database.sqlite</code> • Table: <code>bookings</code> • Cek via <code>php artisan tinker → App\Models\Booking::latest()->get()</code></p>
  </div>
</body>
</html>
