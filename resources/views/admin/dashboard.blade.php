@extends('admin.layout')

@section('title', 'Dashboard Manajemen')

@push('styles')
<style>
  .dash-grid{display:grid;grid-template-columns:1.35fr .65fr;gap:18px;align-items:start}
  .dash-stack{display:grid;gap:18px}
  .dash-item{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:13px 0;border-top:1px solid #F1F5F9}
  .dash-item:first-child{border-top:0;padding-top:0}
  .dash-item:last-child{padding-bottom:0}
  .dash-date{
    min-width:52px;padding:7px 8px;border-radius:11px;background:#F0F9FF;border:1px solid #BAE6FD;
    text-align:center;color:#0369A1;flex-shrink:0;
  }
  .dash-date b{display:block;font-family:'Montserrat',sans-serif;font-size:16px;line-height:1}
  .dash-date span{display:block;font-size:10px;font-weight:700;text-transform:uppercase;margin-top:3px}
  .dash-quick{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:22px}
  .dash-quick-card{
    background:#fff;border:1px solid #E2E8F0;border-radius:16px;padding:16px;
    display:flex;align-items:center;gap:12px;text-decoration:none;color:#0F172A;transition:.18s ease;
  }
  .dash-quick-card:hover{border-color:#7DD3FC;transform:translateY(-2px);box-shadow:0 10px 24px rgba(15,23,42,.06)}
  .dash-quick-ico{width:42px;height:42px;border-radius:12px;background:#F0F9FF;color:#0369A1;display:grid;place-items:center;font-size:18px;flex-shrink:0}
  .dash-quick-card--primary{background:linear-gradient(135deg,#0F172A,#1E293B);color:#fff;border-color:#0F172A}
  .dash-quick-card--primary .dash-quick-ico{background:rgba(56,189,248,.2);color:#7DD3FC}
  .dash-quick-card--primary small{color:#94A3B8}
  .dash-quick-card strong{display:block;font-size:14px;line-height:1.2}
  .dash-quick-card small{display:block;font-size:12px;color:#64748B;margin-top:3px}
  @media (max-width:960px){
    .dash-grid{grid-template-columns:1fr}
    .dash-quick{grid-template-columns:1fr}
  }
</style>
@endpush

@section('content')
  <div class="adm-head">
    <div>
      <div class="adm-kicker">Panel Manajemen</div>
      <h1 class="adm-title">Dashboard Ketut Bali</h1>
      <p class="adm-sub">Ringkasan operasional booking, jadwal perjalanan mendatang, dan moderasi review tamu.</p>
    </div>
    <div class="adm-head-actions">
      <a href="{{ route('admin.bookings.create') }}" class="adm-btn adm-btn--primary">＋ Buat Booking Baru</a>
      <a href="{{ route('bookings.index') }}" class="adm-btn adm-btn--ghost">Semua Booking</a>
    </div>
  </div>

  <div class="adm-stats">
    <div class="adm-stat">
      <small>Total Booking</small>
      <b>{{ $bookingStats['total'] }}</b>
      <span>{{ $bookingStats['upcoming'] }} jadwal mendatang</span>
    </div>
    <div class="adm-stat">
      <small>Menunggu Konfirmasi</small>
      <b style="color:#D97706">{{ $bookingStats['pending'] }}</b>
      <span>Perlu tindak lanjut</span>
    </div>
    <div class="adm-stat">
      <small>Terkonfirmasi</small>
      <b style="color:#059669">{{ $bookingStats['confirmed'] }}</b>
      <span>{{ $bookingStats['cancelled'] }} dibatalkan</span>
    </div>
    <div class="adm-stat">
      <small>Review Tamu</small>
      <b>{{ $reviewStats['visible'] }} <span style="display:inline;font-size:14px;color:#64748B">/ {{ $reviewStats['total'] }}</span></b>
      <span>{{ $reviewStats['hidden'] }} menunggu moderasi • ★ {{ $reviewStats['avg'] }}</span>
    </div>
  </div>

  <div class="dash-quick">
    <a href="{{ route('admin.bookings.create') }}" class="dash-quick-card dash-quick-card--primary">
      <span class="dash-quick-ico">＋</span>
      <div>
        <strong>Catat Booking Baru</strong>
        <small>Input pesanan langsung dari WhatsApp atau telepon</small>
      </div>
    </a>
    <a href="{{ route('bookings.index', ['status' => 'pending']) }}" class="dash-quick-card">
      <span class="dash-quick-ico">📋</span>
      <div>
        <strong>Cek Booking Pending</strong>
        <small>{{ $bookingStats['pending'] }} permintaan menunggu konfirmasi</small>
      </div>
    </a>
    <a href="{{ route('admin.reviews') }}" class="dash-quick-card">
      <span class="dash-quick-ico">💬</span>
      <div>
        <strong>Moderasi Review</strong>
        <small>{{ $reviewStats['hidden'] }} komentar belum ditampilkan</small>
      </div>
    </a>
  </div>

  <div class="dash-grid">
    <section class="adm-card">
      <div class="adm-card-head">
        <h2>Booking Terbaru</h2>
        <a href="{{ route('bookings.index') }}" class="adm-chip-btn">Lihat semua →</a>
      </div>

      @if($recentBookings->isEmpty())
        <div class="adm-empty">
          <p style="font-weight:700;color:#0F172A">Belum ada data booking</p>
          <p style="font-size:13px;margin-top:6px">Tambahkan booking pertama Anda secara manual atau tunggu permintaan dari website.</p>
          <a href="{{ route('admin.bookings.create') }}" class="adm-btn adm-btn--primary" style="margin-top:14px">＋ Buat Booking Baru</a>
        </div>
      @else
        <div class="adm-table-wrap">
          <table class="adm-table" style="min-width:620px">
            <thead>
              <tr>
                <th>Tamu</th>
                <th>Jadwal &amp; Armada</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentBookings as $b)
                <tr>
                  <td>
                    <div style="font-weight:700">{{ $b->full_name }}</div>
                    <div style="font-size:12px;color:#64748B">{{ $b->country }} • {{ $b->guests }}</div>
                    <div style="font-size:11.5px;color:#0369A1;font-weight:600;margin-top:2px">{{ $b->whatsapp }}</div>
                  </td>
                  <td>
                    <div style="font-weight:700">{{ $b->tour_date->format('d M Y') }}</div>
                    <div style="font-size:12px;color:#64748B">{{ $b->vehicle }} • {{ $b->duration }}</div>
                    <div style="font-size:12px;color:#475569;margin-top:4px">{{ \Illuminate\Support\Str::limit($b->tour_plan, 72) }}</div>
                  </td>
                  <td><span class="adm-badge adm-badge--{{ $b->status }}">{{ $b->status }}</span></td>
                  <td>
                    <div class="adm-actions">
                      @if($b->status !== 'confirmed')
                        <form method="POST" action="{{ route('bookings.updateStatus', $b) }}">
                          @csrf @method('PATCH')
                          <input type="hidden" name="status" value="confirmed">
                          <button type="submit" class="adm-chip-btn adm-chip-btn--ok">Confirm</button>
                        </form>
                      @endif
                      @php $waDigits = preg_replace('/\D+/', '', (string) $b->whatsapp); @endphp
                      @if($waDigits)
                        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="adm-chip-btn adm-chip-btn--wa">WhatsApp</a>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    <div class="dash-stack">
      <section class="adm-card">
        <div class="adm-card-head">
          <h2>Jadwal Mendatang</h2>
          <span class="adm-badge adm-badge--info">{{ $bookingStats['upcoming'] }} trip</span>
        </div>
        <div class="adm-card-body">
          @if($upcomingBookings->isEmpty())
            <p style="color:#64748B;font-size:13px;text-align:center;padding:12px 0">Belum ada jadwal perjalanan mendatang.</p>
          @else
            @foreach($upcomingBookings as $u)
              <div class="dash-item">
                <div style="display:flex;gap:11px;min-width:0">
                  <div class="dash-date">
                    <b>{{ $u->tour_date->format('d') }}</b>
                    <span>{{ $u->tour_date->format('M') }}</span>
                  </div>
                  <div style="min-width:0">
                    <div style="font-weight:700;font-size:13.5px">{{ $u->full_name }}</div>
                    <div style="font-size:12px;color:#64748B">{{ $u->vehicle }} • {{ $u->guests }}</div>
                  </div>
                </div>
                <span class="adm-badge adm-badge--{{ $u->status }}">{{ $u->status }}</span>
              </div>
            @endforeach
          @endif
        </div>
      </section>

      <section class="adm-card">
        <div class="adm-card-head">
          <h2>Review Perlu Moderasi</h2>
          <a href="{{ route('admin.reviews') }}" class="adm-chip-btn">Kelola →</a>
        </div>
        <div class="adm-card-body">
          @if($pendingReviews->isEmpty())
            <p style="color:#64748B;font-size:13px;text-align:center;padding:12px 0">Semua review sudah dimoderasi.</p>
          @else
            @foreach($pendingReviews as $r)
              <div class="dash-item">
                <div style="min-width:0">
                  <div style="font-weight:700;font-size:13.5px">{{ $r->name }} <span style="color:#D97706;font-size:12px">★ {{ $r->rating }}/5</span></div>
                  <p style="font-size:12px;color:#475569;margin-top:4px;line-height:1.45">{{ \Illuminate\Support\Str::limit($r->comment, 90) }}</p>
                </div>
                <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}">
                  @csrf @method('PATCH')
                  <button type="submit" class="adm-chip-btn adm-chip-btn--ok">Tampilkan</button>
                </form>
              </div>
            @endforeach
          @endif
        </div>
      </section>
    </div>
  </div>
@endsection
