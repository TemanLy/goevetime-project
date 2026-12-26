@extends('layouts.admin')
@section('title', 'Ringkasan')

@push('styles')
  @vite('resources/css/pages/admin-dashboard.css')
@endpush

@section('content')
    <header class="admin-head">
      <div class="admin-head__text">
        {{-- DATA: now()->translatedFormat('l, j F Y') --}}
        <p class="eyebrow num">Minggu, 29 November 2026</p>
        <h1 class="admin-head__title">Ringkasan</h1>
      </div>
      <div class="admin-head__actions">
        {{-- Laravel: route('admin.vehicles.create') --}}
        <a class="btn btn--primary btn--sm" href="{{ url('/admin/vehicles') }}#form-kendaraan">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
          Tambah kendaraan
        </a>
      </div>
    </header>
    <x-flash />

    {{-- ================================================================== --}}
    {{-- KPI: angka utama hari ini                                          --}}
    {{-- ================================================================== --}}
    <section aria-labelledby="kpi-title">
      <h2 class="visually-hidden" id="kpi-title">Angka utama</h2>
      <ul class="stat-row" role="list">
        <li class="stat stat--action">
          <p class="stat__label">Perlu verifikasi pembayaran</p>
          {{-- DATA: $stats->pending_verification --}}
          <p class="stat__value num">3</p>
          <p class="stat__meta">Terlama menunggu <span class="num">24 menit</span></p>
          {{-- Laravel: route('admin.bookings.index', ['payment_status' => 'waiting_verification']) --}}
          <a class="stat__link" href="{{ url('/admin/bookings') }}?payment_status=waiting_verification">
            Verifikasi sekarang
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </li>
        <li class="stat">
          <p class="stat__label">Jadwal 24 jam ke depan</p>
          {{-- DATA: $stats->handovers_next_24h --}}
          <p class="stat__value num">6</p>
          <p class="stat__meta"><span class="num">3</span> ambil · <span class="num">3</span> kembali</p>
        </li>
        <li class="stat">
          <p class="stat__label">Unit tersedia</p>
          {{-- DATA: $stats->available_units, $stats->total_units --}}
          <p class="stat__value num">39 <span class="stat__of">/ 52</span></p>
          <p class="stat__meta"><span class="num">11</span> disewa · <span class="num">2</span> servis</p>
        </li>
        <li class="stat">
          <p class="stat__label">Pendapatan November</p>
          {{-- DATA: $stats->revenue_this_month (ringkas: 48,4 jt; lengkap di meta) --}}
          <p class="stat__value num">Rp 48,4 jt</p>
          {{-- DATA: perubahan vs bulan lalu; naik = baik -> --up, turun -> --down --}}
          <p class="stat__delta stat__delta--up">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
            <span><span class="num">+12%</span> dari Oktober</span>
          </p>
          <p class="stat__meta"><span class="num">Rp 48.350.000</span> dari <span class="num">61</span> pesanan</p>
        </li>
      </ul>
    </section>

    {{-- ================================================================== --}}
    {{-- PESANAN TERBARU                                                    --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" aria-labelledby="recent-title">
      <header class="admin-panel__head">
        <h2 class="admin-panel__title" id="recent-title">Pesanan terbaru</h2>
        <a class="admin-panel__link" href="{{ url('/admin/bookings') }}">Semua pesanan</a>
      </header>

      {{-- Tabel bisa digeser ke samping di layar sempit --}}
      <div class="table-wrap" tabindex="0" role="region" aria-labelledby="recent-title">
        <table class="table">
          <thead>
            <tr>
              <th scope="col">Kode</th>
              <th scope="col">Penyewa</th>
              <th scope="col">Kendaraan</th>
              <th scope="col">Jadwal</th>
              <th scope="col" class="table__num">Total</th>
              <th scope="col">Status</th>
              <th scope="col"><span class="visually-hidden">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            {{-- LOOP: $recentBookings as $booking --}}
            <tr>
              {{-- DATA: $booking->code --}}
              <td class="table__code num">LJR-2611-0053</td>
              {{-- DATA: $booking->customer_name, $booking->phone --}}
              <td>Dewi Lestari<span class="table__sub num">0813-6602-4471</span></td>
              {{-- DATA: $booking->vehicle->name --}}
              <td>Honda Brio 2023</td>
              {{-- DATA: $booking->pickup_date, $booking->return_date --}}
              <td class="num">1–2 Des</td>
              {{-- DATA: $booking->total_with_unique_code --}}
              <td class="table__num num">Rp 300.053</td>
              {{-- DATA: $booking->status / payment_status --}}
              <td><span class="badge badge--pending">Menunggu bayar</span></td>
              {{-- DATA: route('admin.bookings.show', $booking) --}}
              <td class="table__action"><a href="{{ url('/admin/bookings/LJR-2611-0047') }}">Lihat<span class="visually-hidden"> LJR-2611-0053</span></a></td>
            </tr>
            <tr class="table__row--attention">
              <td class="table__code num">LJR-2611-0052</td>
              <td>Andi Saputra<span class="table__sub num">0821-7733-1902</span></td>
              <td>Yamaha NMAX 2023</td>
              <td class="num">30 Nov–1 Des</td>
              <td class="table__num num">Rp 125.052</td>
              <td><span class="badge badge--pending">Menunggu verifikasi</span></td>
              <td class="table__action"><a class="btn btn--primary btn--sm" href="{{ url('/admin/bookings') }}#LJR-2611-0052">Verifikasi<span class="visually-hidden"> LJR-2611-0052</span></a></td>
            </tr>
            <tr>
              <td class="table__code num">LJR-2611-0051</td>
              <td>Rizky Pratama<span class="table__sub num">0812-5590-5678</span></td>
              <td>Honda Beat 2023</td>
              <td class="num">5–7 Des</td>
              <td class="table__num num">Rp 150.051</td>
              <td><span class="badge badge--pending">Menunggu bayar</span></td>
              <td class="table__action"><a href="{{ url('/admin/bookings/LJR-2611-0047') }}">Lihat<span class="visually-hidden"> LJR-2611-0051</span></a></td>
            </tr>
            <tr class="table__row--attention">
              <td class="table__code num">LJR-2611-0050</td>
              <td>Siti Rahmawati<span class="table__sub num">0852-6610-3348</span></td>
              <td>Mitsubishi Xpander 2023</td>
              <td class="num">30 Nov–2 Des</td>
              <td class="table__num num">Rp 800.050</td>
              <td><span class="badge badge--pending">Menunggu verifikasi</span></td>
              <td class="table__action"><a class="btn btn--primary btn--sm" href="{{ url('/admin/bookings') }}#LJR-2611-0050">Verifikasi<span class="visually-hidden"> LJR-2611-0050</span></a></td>
            </tr>
            <tr class="table__row--attention">
              <td class="table__code num">LJR-2611-0042</td>
              <td>Rizky Pratama<span class="table__sub num">0812-5590-5678</span></td>
              <td>Toyota Avanza 2022</td>
              <td class="num">30 Nov–3 Des</td>
              <td class="table__num num">Rp 1.050.042</td>
              <td><span class="badge badge--pending">Menunggu verifikasi</span></td>
              <td class="table__action"><a class="btn btn--primary btn--sm" href="{{ url('/admin/bookings') }}#LJR-2611-0042">Verifikasi<span class="visually-hidden"> LJR-2611-0042</span></a></td>
            </tr>
            <tr>
              <td class="table__code num">LJR-2611-0038</td>
              <td>Rizky Pratama<span class="table__sub num">0812-5590-5678</span></td>
              <td>Honda Vario 160 2024</td>
              <td class="num">27–30 Nov</td>
              <td class="table__num num">Rp 300.038</td>
              <td><span class="badge badge--active">Berjalan</span></td>
              <td class="table__action"><a href="{{ url('/admin/bookings/LJR-2611-0047') }}">Lihat<span class="visually-hidden"> LJR-2611-0038</span></a></td>
            </tr>
            {{-- /LOOP --}}
          </tbody>
        </table>
      </div>
    </section>

    <div class="dash-grid">
      {{-- ================================================================ --}}
      {{-- JADWAL 24 JAM                                                    --}}
      {{-- ================================================================ --}}
      <section class="admin-panel" aria-labelledby="agenda-title">
        <header class="admin-panel__head">
          <h2 class="admin-panel__title" id="agenda-title">Jadwal 24 jam ke depan</h2>
        </header>

        <ol class="agenda" role="list">
          {{-- LOOP: $handovers as $handover (urut waktu) --}}
          <li class="agenda__item">
            {{-- DATA: $handover->time, $handover->date --}}
            <p class="agenda__time num">15.00<span class="agenda__day">Hari ini</span></p>
            <div class="agenda__body">
              {{-- DATA: $handover->type: pickup = Ambil, return = Kembali --}}
              <p class="agenda__type agenda__type--return">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                Kembali
              </p>
              {{-- DATA: $handover->booking->vehicle->name, plate_number --}}
              <p class="agenda__vehicle">Honda Brio 2023 <span class="num">BH 1688 CE</span></p>
              {{-- DATA: $handover->booking->code, location --}}
              <p class="agenda__meta"><span class="num">LJR-2611-0035</span> · Kantor Goevetime, Telanaipura</p>
            </div>
          </li>
          <li class="agenda__item">
            <p class="agenda__time num">17.00<span class="agenda__day">Hari ini</span></p>
            <div class="agenda__body">
              <p class="agenda__type agenda__type--pickup">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                Ambil
              </p>
              <p class="agenda__vehicle">Daihatsu Sigra 2022 <span class="num">BH 1502 AF</span></p>
              <p class="agenda__meta"><span class="num">LJR-2611-0047</span> · Kantor Goevetime, Telanaipura</p>
            </div>
          </li>
          <li class="agenda__item">
            <p class="agenda__time num">19.30<span class="agenda__day">Hari ini</span></p>
            <div class="agenda__body">
              <p class="agenda__type agenda__type--return">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                Kembali
              </p>
              <p class="agenda__vehicle">Yamaha NMAX 2023 <span class="num">BH 3120 ZK</span></p>
              <p class="agenda__meta"><span class="num">LJR-2611-0031</span> · Terminal Alam Barajo</p>
            </div>
          </li>
          <li class="agenda__item">
            <p class="agenda__time num">09.00<span class="agenda__day">Besok</span></p>
            <div class="agenda__body">
              <p class="agenda__type agenda__type--pickup">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                Ambil
              </p>
              <p class="agenda__vehicle">Toyota Avanza 2022 <span class="num">BH 1234 AB</span></p>
              <p class="agenda__meta"><span class="num">LJR-2611-0042</span> · Kantor Goevetime, Telanaipura · <strong>belum diverifikasi</strong></p>
            </div>
          </li>
          <li class="agenda__item">
            <p class="agenda__time num">10.00<span class="agenda__day">Besok</span></p>
            <div class="agenda__body">
              <p class="agenda__type agenda__type--return">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                Kembali
              </p>
              <p class="agenda__vehicle">Honda Vario 160 2024 <span class="num">BH 4471 JK</span></p>
              <p class="agenda__meta"><span class="num">LJR-2611-0038</span> · Terminal Alam Barajo</p>
            </div>
          </li>
          <li class="agenda__item">
            <p class="agenda__time num">10.00<span class="agenda__day">Besok</span></p>
            <div class="agenda__body">
              <p class="agenda__type agenda__type--pickup">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                Ambil
              </p>
              <p class="agenda__vehicle">Yamaha NMAX 2023 <span class="num">BH 3388 ZL</span></p>
              <p class="agenda__meta"><span class="num">LJR-2611-0052</span> · Bandara Sultan Thaha · <strong>belum diverifikasi</strong></p>
            </div>
          </li>
          {{-- /LOOP --}}
        </ol>
      </section>

      {{-- ================================================================ --}}
      {{-- STATUS ARMADA: thin segmented bar per jenis + satu legenda       --}}
      {{-- Angka di samping bar = tampilan tabel/teks; bar tanpa teks.      --}}
      {{-- Lebar bagian lewat atribut SVG (persen), bukan inline style.     --}}
      {{-- Urutan tetap: tersedia -> disewa -> servis (warna ikut status)   --}}
      {{-- ================================================================ --}}
      <section class="admin-panel" aria-labelledby="fleet-title">
        <header class="admin-panel__head">
          <h2 class="admin-panel__title" id="fleet-title">Status armada</h2>
          <p class="admin-panel__note"><span class="num">39</span> dari <span class="num">52</span> unit tersedia</p>
        </header>

        <ul class="fleet-legend" role="list" aria-label="Keterangan warna">
          <li class="fleet-legend__item"><span class="fleet-legend__swatch fleet-legend__swatch--available" aria-hidden="true"></span>Tersedia</li>
          <li class="fleet-legend__item"><span class="fleet-legend__swatch fleet-legend__swatch--rented" aria-hidden="true"></span>Disewa</li>
          <li class="fleet-legend__item"><span class="fleet-legend__swatch fleet-legend__swatch--service" aria-hidden="true"></span>Servis</li>
        </ul>

        <dl class="fleet">
          {{-- LOOP: $fleetByType as $type --}}
          <div class="fleet__row">
            <dt class="fleet__name">Mobil</dt>
            <dd class="fleet__figure">
              {{-- DATA: $type->available, $type->total --}}
              <span class="num">12</span> / <span class="num">18</span> tersedia
              <span class="fleet__detail"><span class="num">5</span> disewa · <span class="num">1</span> servis</span>
            </dd>
            <dd class="fleet__bar">
              {{-- DATA: x & width = persentase tiap status dari $type->total --}}
              <svg class="segbar" width="100%" height="8" role="img"
                   aria-label="Mobil: 12 tersedia, 5 disewa, 1 servis dari 18 unit">
                <rect class="segbar__part segbar__part--available" x="0%" y="0" width="66.667%" height="8" rx="4"/>
                <rect class="segbar__part segbar__part--rented" x="66.667%" y="0" width="27.778%" height="8" rx="4"/>
                <rect class="segbar__part segbar__part--service" x="94.444%" y="0" width="5.556%" height="8" rx="4"/>
              </svg>
            </dd>
          </div>
          <div class="fleet__row">
            <dt class="fleet__name">Motor</dt>
            <dd class="fleet__figure">
              <span class="num">27</span> / <span class="num">34</span> tersedia
              <span class="fleet__detail"><span class="num">6</span> disewa · <span class="num">1</span> servis</span>
            </dd>
            <dd class="fleet__bar">
              <svg class="segbar" width="100%" height="8" role="img"
                   aria-label="Motor: 27 tersedia, 6 disewa, 1 servis dari 34 unit">
                <rect class="segbar__part segbar__part--available" x="0%" y="0" width="79.412%" height="8" rx="4"/>
                <rect class="segbar__part segbar__part--rented" x="79.412%" y="0" width="17.647%" height="8" rx="4"/>
                <rect class="segbar__part segbar__part--service" x="97.059%" y="0" width="2.941%" height="8" rx="4"/>
              </svg>
            </dd>
          </div>
          {{-- /LOOP --}}
        </dl>

        {{-- DATA: kendaraan berstatus servis --}}
        <p class="admin-panel__foot">
          Servis: Toyota Innova Reborn <span class="num">BH 1777 AC</span> (ganti kampas rem, siap <span class="num">1 Des</span>) dan Honda Beat <span class="num">BH 2045 ZJ</span> (ganti oli).
          <a href="{{ url('/admin/vehicles') }}?status=service">Kelola</a>
        </p>
      </section>
    </div>
@endsection