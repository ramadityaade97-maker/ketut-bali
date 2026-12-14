@extends('admin.layout')

@section('title', 'Moderasi Review')

@section('content')
  <div class="adm-head">
    <div>
      <div class="adm-kicker">Manajemen Review</div>
      <h1 class="adm-title">Moderasi Review Tamu</h1>
      <p class="adm-sub">Kelola visibilitas testimoni tamu yang tampil di halaman utama dan hapus komentar spam.</p>
    </div>
    <div class="adm-head-actions">
      <a href="{{ route('admin.dashboard') }}" class="adm-btn adm-btn--ghost">← Dashboard</a>
    </div>
  </div>

  <div class="adm-stats" style="grid-template-columns:repeat(3,minmax(0,1fr))">
    <div class="adm-stat"><small>Total Review</small><b>{{ $stats['total'] }}</b></div>
    <div class="adm-stat"><small>Tampil di Website</small><b style="color:#059669">{{ $stats['visible'] }}</b></div>
    <div class="adm-stat"><small>Rata Rata Rating</small><b>{{ $stats['avg'] }} / 5 ★</b></div>
  </div>

  <div class="adm-card">
    @if($all->count() === 0)
      <div class="adm-empty">
        <div style="font-size:32px">💭</div>
        <p style="margin-top:8px;font-weight:700;color:#0F172A">Belum ada review</p>
        <p style="font-size:13px;margin-top:4px">Komentar dari bagian Guest Stories di website akan muncul di sini.</p>
      </div>
    @else
      <div class="adm-table-wrap">
        <table class="adm-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Tamu</th>
              <th>Rating</th>
              <th>Komentar</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($all as $r)
              <tr>
                <td>
                  <strong>#{{ $r->id }}</strong>
                  <div style="color:#94A3B8;font-size:11px;margin-top:2px">{{ $r->created_at->format('d M Y H:i') }}</div>
                </td>
                <td>
                  <div style="font-weight:700">{{ $r->name }}</div>
                  <div style="color:#64748B;font-size:12px">{{ $r->from_location ?? 'Guest' }}</div>
                </td>
                <td>
                  <span style="color:#D97706;font-weight:800">{{ str_repeat('★', $r->rating) }}</span><span style="color:#E2E8F0">{{ str_repeat('★', 5 - $r->rating) }}</span>
                  <div style="font-size:11px;color:#64748B">{{ $r->rating }}/5</div>
                </td>
                <td style="max-width:380px">
                  <div style="white-space:pre-wrap;line-height:1.55">{{ \Illuminate\Support\Str::limit($r->comment, 240) }}</div>
                </td>
                <td>
                  @if($r->is_visible)
                    <span class="adm-badge adm-badge--on">Tampil</span>
                  @else
                    <span class="adm-badge adm-badge--off">Tersembunyi</span>
                  @endif
                </td>
                <td>
                  <div class="adm-actions">
                    <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}">
                      @csrf @method('PATCH')
                      <button type="submit" class="adm-chip-btn {{ $r->is_visible ? '' : 'adm-chip-btn--ok' }}">{{ $r->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Hapus review #{{ $r->id }}?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="adm-chip-btn adm-chip-btn--danger">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="adm-pag">{{ $all->links() }}</div>
    @endif
  </div>
@endsection
