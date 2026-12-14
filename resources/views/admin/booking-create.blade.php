@extends('admin.layout')

@section('title', 'Buat Booking Baru')

@push('styles')
<style>
  .bk-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
  .bk-field{display:grid;gap:6px}
  .bk-field.full{grid-column:1/-1}
  .bk-field label{font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#334155}
  .bk-input,.bk-select,.bk-textarea{
    width:100%;min-width:0;padding:12px 14px;border-radius:12px;border:1.5px solid #CBD5E1;
    background:#fff;font-size:14px;color:#0F172A;font-family:inherit;transition:.2s;
  }
  .bk-input:focus,.bk-select:focus,.bk-textarea:focus{
    outline:none;border-color:#0369A1;box-shadow:0 0 0 4px rgba(3,105,161,.14);
  }
  .bk-textarea{min-height:110px;resize:vertical}
  .bk-status-row{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}
  .bk-status-opt{position:relative}
  .bk-status-opt input{position:absolute;opacity:0;pointer-events:none}
  .bk-status-opt span{
    display:flex;align-items:center;justify-content:center;gap:8px;padding:11px 12px;
    border-radius:12px;border:1.5px solid #CBD5E1;background:#F8FAFC;font-size:13px;font-weight:700;cursor:pointer;transition:.18s;
  }
  .bk-status-opt input:checked + span{background:#0F172A;color:#fff;border-color:#0F172A}
  .bk-presets{display:flex;gap:8px;flex-wrap:wrap;margin-top:4px}
  .bk-preset{
    padding:6px 11px;border-radius:999px;border:1px solid #BAE6FD;background:#F0F9FF;
    color:#0369A1;font-size:11.5px;font-weight:700;cursor:pointer;
  }
  .bk-preset:hover{background:#0369A1;color:#fff;border-color:#0369A1}
  .bk-foot{display:flex;align-items:center;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-top:22px;padding-top:18px;border-top:1px solid #F1F5F9}
  @media (max-width:720px){
    .bk-form-grid{grid-template-columns:1fr}
    .bk-status-row{grid-template-columns:1fr}
    .bk-foot{flex-direction:column-reverse;align-items:stretch}
    .bk-foot .adm-btn{width:100%}
    .bk-input,.bk-select,.bk-textarea{font-size:16px}
  }
</style>
@endpush

@section('content')
  <div class="adm-head">
    <div>
      <div class="adm-kicker">Manajemen Booking</div>
      <h1 class="adm-title">Buat Booking Baru</h1>
      <p class="adm-sub">Catat pesanan baru dari WhatsApp, telepon, atau tamu langsung ke dalam database.</p>
    </div>
    <div class="adm-head-actions">
      <a href="{{ route('bookings.index') }}" class="adm-btn adm-btn--ghost">← Kembali ke Daftar Booking</a>
    </div>
  </div>

  <div class="adm-card">
    <div class="adm-card-head">
      <h2>Formulir Data Booking</h2>
      <span class="adm-badge adm-badge--info">Input Admin</span>
    </div>
    <div class="adm-card-body">
      <form method="POST" action="{{ route('admin.bookings.store') }}" novalidate>
        @csrf

        <div class="bk-form-grid">
          <div class="bk-field">
            <label for="admFullName">Nama Lengkap Tamu *</label>
            <input id="admFullName" name="full_name" class="bk-input" value="{{ old('full_name') }}" placeholder="Contoh: Sarah Miller" required>
          </div>

          <div class="bk-field">
            <label for="admEmail">Email Tamu *</label>
            <input id="admEmail" name="email" type="email" class="bk-input" value="{{ old('email') }}" placeholder="tamu@example.com" required>
          </div>

          <div class="bk-field">
            <label for="admWhatsapp">Nomor WhatsApp *</label>
            <input id="admWhatsapp" name="whatsapp" class="bk-input" value="{{ old('whatsapp') }}" placeholder="+62 812 3456 7890" required>
          </div>

          <div class="bk-field">
            <label for="admCountry">Negara Asal *</label>
            <input id="admCountry" name="country" class="bk-input" value="{{ old('country') }}" placeholder="Australia, Japan, Indonesia, dll." required>
          </div>

          <div class="bk-field">
            <label for="admGuests">Jumlah Tamu *</label>
            <select id="admGuests" name="guests" class="bk-select" required>
              <option value="">Pilih jumlah tamu</option>
              @foreach(['1 Guest', '2 Guests', '3 Guests', '4 Guests', '5 Guests', '6+ Guests'] as $guestOpt)
                <option value="{{ $guestOpt }}" @selected(old('guests') === $guestOpt)>{{ $guestOpt }}</option>
              @endforeach
            </select>
          </div>

          <div class="bk-field">
            <label for="admVehicle">Kendaraan *</label>
            <select id="admVehicle" name="vehicle" class="bk-select" required>
              <option value="">Pilih kendaraan</option>
              <option value="Mini Van" @selected(old('vehicle') === 'Mini Van')>Mini Van : Terios / APV (up to 7 pax)</option>
              <option value="Van" @selected(old('vehicle') === 'Van')>Van : Toyota Hiace (up to 14 pax)</option>
              <option value="Need recommendation" @selected(old('vehicle') === 'Need recommendation')>Need recommendation</option>
            </select>
          </div>

          <div class="bk-field">
            <label for="admTourDate">Tanggal Tour *</label>
            <input id="admTourDate" name="tour_date" type="date" class="bk-input" value="{{ old('tour_date', now(config('app.timezone'))->toDateString()) }}" required>
          </div>

          <div class="bk-field">
            <label for="admDuration">Durasi Tour *</label>
            <select id="admDuration" name="duration" class="bk-select" required>
              <option value="">Pilih durasi</option>
              <option value="Half Day Tour (5–6 hrs)" @selected(old('duration') === 'Half Day Tour (5–6 hrs)')>Half Day Tour (5 to 6 hrs)</option>
              <option value="Full Day Tour (10–12 hrs)" @selected(old('duration') === 'Full Day Tour (10–12 hrs)')>Full Day Tour (10 to 12 hrs)</option>
              <option value="Multi-Day Tour" @selected(old('duration') === 'Multi-Day Tour')>Multi Day Tour</option>
              <option value="Airport Transfer" @selected(old('duration') === 'Airport Transfer')>Airport Transfer</option>
            </select>
          </div>

          <div class="bk-field">
            <label for="admTourType">Tipe Tour</label>
            <select id="admTourType" name="tour_type" class="bk-select">
              <option value="">Opsional</option>
              @foreach(['Half Day Tour', 'Full Day Tour', 'Custom Tour', 'Airport Transfer'] as $typeOpt)
                <option value="{{ $typeOpt }}" @selected(old('tour_type', 'Custom Tour') === $typeOpt)>{{ $typeOpt }}</option>
              @endforeach
            </select>
          </div>

          <div class="bk-field">
            <label>Status Awal Booking *</label>
            <div class="bk-status-row">
              <label class="bk-status-opt">
                <input type="radio" name="status" value="confirmed" @checked(old('status', 'confirmed') === 'confirmed')>
                <span>✓ Confirmed</span>
              </label>
              <label class="bk-status-opt">
                <input type="radio" name="status" value="pending" @checked(old('status') === 'pending')>
                <span>◔ Pending</span>
              </label>
              <label class="bk-status-opt">
                <input type="radio" name="status" value="cancelled" @checked(old('status') === 'cancelled')>
                <span>✕ Cancelled</span>
              </label>
            </div>
          </div>

          <div class="bk-field full">
            <label for="admTourPlan">Destinasi / Rencana Perjalanan *</label>
            <textarea id="admTourPlan" name="tour_plan" class="bk-textarea" placeholder="Tuliskan rute, hotel penjemputan, dan daftar tempat tujuan..." required>{{ old('tour_plan') }}</textarea>
            <div class="bk-presets" aria-label="Template rute cepat">
              <button type="button" class="bk-preset" data-plan="Uluwatu Temple, Padang Padang Beach, Kecak Fire Dance, Jimbaran Sunset Dinner">Uluwatu Sunset</button>
              <button type="button" class="bk-preset" data-plan="Ubud Monkey Forest, Tegallalang Rice Terrace, Tirta Empul Temple, Coffee Plantation">Ubud &amp; Culture</button>
              <button type="button" class="bk-preset" data-plan="Jeep Sunrise Mount Batur, Black Lava Field, Kintamani Viewpoint, Hot Springs">Jeep Sunrise Batur</button>
              <button type="button" class="bk-preset" data-plan="Nusa Penida Day Trip via Sanur Harbor: Kelingking Beach, Broken Beach, Angel Billabong">Nusa Penida</button>
              <button type="button" class="bk-preset" data-plan="Private Airport Pickup / Drop off from Ngurah Rai International Airport">Airport Transfer</button>
            </div>
          </div>

          <div class="bk-field full">
            <label for="admSpecial">Catatan Khusus (Opsional)</label>
            <textarea id="admSpecial" name="special_request" class="bk-textarea" style="min-height:82px" placeholder="Jam jemput, nama hotel, child seat, kebutuhan khusus, harga yang disepakati, dll.">{{ old('special_request') }}</textarea>
          </div>
        </div>

        <div class="bk-foot">
          <a href="{{ route('bookings.index') }}" class="adm-btn adm-btn--ghost">Batal</a>
          <button type="submit" class="adm-btn adm-btn--primary">✓ Simpan Booking Baru</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (() => {
    const plan = document.getElementById('admTourPlan');
    document.querySelectorAll('.bk-preset').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!plan) return;
        plan.value = btn.dataset.plan || '';
        plan.focus();
      });
    });
  })();
</script>
@endpush
