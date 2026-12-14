@extends('admin.layout')

@section('title', 'Daftar Booking')

@push('styles')
<style>
  .bk-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid #F1F5F9;background:#FCFDFE}
  .bk-tabs{display:flex;gap:6px;flex-wrap:wrap}
  .bk-tab{
    padding:7px 12px;border-radius:999px;font-size:12px;font-weight:700;text-decoration:none;
    color:#475569;background:#fff;border:1px solid #E2E8F0;transition:.16s;
  }
  .bk-tab:hover{border-color:#94A3B8;color:#0F172A}
  .bk-tab.active{background:#0F172A;color:#fff;border-color:#0F172A}
  .bk-search{display:flex;gap:8px;align-items:center;flex:1;justify-content:flex-end;min-width:220px}
  .bk-search input{
    width:min(100%,280px);padding:9px 13px;border-radius:10px;border:1.5px solid #CBD5E1;
    background:#fff;font-size:13px;font-family:inherit;
  }
  .bk-search input:focus{outline:none;border-color:#0369A1;box-shadow:0 0 0 3px rgba(3,105,161,.14)}
  @media (max-width:720px){
    .bk-toolbar{padding:14px}
    .bk-search{width:100%;justify-content:stretch}
    .bk-search input{width:100%;flex:1;font-size:16px}
  }
</style>
@endpush

@section('content')
  <div class="adm-head">
    <div>
      <div class="adm-kicker">Manajemen Booking</div>
      <h1 class="adm-title">Daftar Booking</h1>
      <p class="adm-sub">Kelola seluruh permintaan dari website maupun booking yang diinput langsung oleh admin.</p>
    </div>
    <div class="adm-head-actions">
      <a href="{{ route('admin.bookings.create') }}" class="adm-btn adm-btn--primary">＋ Buat Booking Baru</a>
    </div>
  </div>

  <div class="adm-stats">
    <div class="adm-stat"><small>Total Booking</small><b>{{ $stats['total'] }}</b></div>
    <div class="adm-stat"><small>Pending</small><b style="color:#D97706">{{ $stats['pending'] }}</b></div>
    <div class="adm-stat"><small>Confirmed</small><b style="color:#059669">{{ $stats['confirmed'] }}</b></div>
    <div class="adm-stat"><small>Cancelled</small><b style="color:#DC2626">{{ $stats['cancelled'] ?? 0 }}</b></div>
  </div>

  <div class="adm-card">
    <div class="bk-toolbar">
      <div class="bk-tabs" role="navigation" aria-label="Filter status booking">
        <a href="{{ route('bookings.index', array_filter(['q' => $search])) }}" class="bk-tab {{ $status === null ? 'active' : '' }}">Semua ({{ $stats['total'] }})</a>
        <a href="{{ route('bookings.index', array_filter(['status' => 'pending', 'q' => $search])) }}" class="bk-tab {{ $status === 'pending' ? 'active' : '' }}">Pending ({{ $stats['pending'] }})</a>
        <a href="{{ route('bookings.index', array_filter(['status' => 'confirmed', 'q' => $search])) }}" class="bk-tab {{ $status === 'confirmed' ? 'active' : '' }}">Confirmed ({{ $stats['confirmed'] }})</a>
        <a href="{{ route('bookings.index', array_filter(['status' => 'cancelled', 'q' => $search])) }}" class="bk-tab {{ $status === 'cancelled' ? 'active' : '' }}">Cancelled ({{ $stats['cancelled'] ?? 0 }})</a>
      </div>

      <form method="GET" action="{{ route('bookings.index') }}" class="bk-search">
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, WA, negara, rute...">
        <button type="submit" class="adm-btn adm-btn--dark" style="padding:9px 14px">Cari</button>
        @if($search !== '')
          <a href="{{ route('bookings.index', array_filter(['status' => $status])) }}" class="adm-btn adm-btn--ghost" style="padding:9px 12px">Reset</a>
        @endif
      </form>
    </div>

    @if($bookings->count() === 0)
      <div class="adm-empty">
        <div style="font-size:32px">📭</div>
        <p style="margin-top:8px;font-weight:700;color:#0F172A">Belum ada booking yang cocok</p>
        <p style="font-size:13px;margin-top:4px">Anda bisa membuat booking baru langsung dari tombol di bawah ini.</p>
        <a href="{{ route('admin.bookings.create') }}" class="adm-btn adm-btn--primary" style="margin-top:14px">＋ Buat Booking Baru</a>
      </div>
    @else
      <div class="adm-table-wrap">
        <table class="adm-table">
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
                <td>
                  <strong>#{{ $b->id }}</strong>
                  <div style="color:#94A3B8;font-size:11px;margin-top:2px">{{ $b->created_at->format('d M Y H:i') }}</div>
                </td>
                <td>
                  <div style="font-weight:700">{{ $b->full_name }}</div>
                  <div style="color:#64748B;font-size:12px">{{ $b->country }} • {{ $b->guests }}</div>
                </td>
                <td>
                  <div style="font-size:12px;overflow-wrap:anywhere">{{ $b->email }}</div>
                  <div style="color:#0369A1;font-weight:600;font-size:12px;margin-top:2px">{{ $b->whatsapp }}</div>
                </td>
                <td>
                  <div style="font-weight:700">{{ $b->vehicle }}</div>
                  <div style="color:#64748B;font-size:12px">{{ $b->tour_date->format('d M Y') }} • {{ $b->duration }}</div>
                  @if($b->tour_type)
                    <div style="margin-top:5px"><span class="adm-badge adm-badge--info">{{ $b->tour_type }}</span></div>
                  @endif
                </td>
                <td style="max-width:280px">
                  <div style="white-space:pre-wrap;line-height:1.5">{{ \Illuminate\Support\Str::limit($b->tour_plan, 150) }}</div>
                  @if($b->special_request)
                    <div style="color:#64748B;font-size:11.5px;margin-top:6px;border-left:2px solid #CBD5E1;padding-left:8px">{{ \Illuminate\Support\Str::limit($b->special_request, 110) }}</div>
                  @endif
                </td>
                <td><span class="adm-badge adm-badge--{{ $b->status }}">{{ $b->status }}</span></td>
                <td>
                  <div class="adm-actions">
                    @php $waDigits = preg_replace('/\D+/', '', (string) $b->whatsapp); @endphp
                    @if($waDigits)
                      <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="adm-chip-btn adm-chip-btn--wa">WhatsApp</a>
                    @endif
                    @if($b->status !== 'confirmed')
                      <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="confirmed"><button class="adm-chip-btn adm-chip-btn--ok" type="submit">Confirm</button></form>
                    @endif
                    @if($b->status !== 'pending')
                      <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="pending"><button class="adm-chip-btn" type="submit">Pending</button></form>
                    @endif
                    @if($b->status !== 'cancelled')
                      <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button class="adm-chip-btn" type="submit">Cancel</button></form>
                    @endif
                    <form method="POST" action="{{ route('bookings.destroy', $b) }}" onsubmit="return confirm('Hapus booking #{{ $b->id }} atas nama {{ addslashes($b->full_name) }}?')">@csrf @method('DELETE')<button class="adm-chip-btn adm-chip-btn--danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="adm-pag">{{ $bookings->links() }}</div>
    @endif
  </div>
@endsection
