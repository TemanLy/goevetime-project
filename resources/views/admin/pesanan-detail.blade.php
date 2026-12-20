<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LJR-2611-0047 · Pesanan · Admin Lajur</title>
  <link rel="icon" href="../assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="robots" content="noindex">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="../css/tokens.css">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/pages/admin-pesanan-detail.css">

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="admin">
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  {{-- PARTIAL: partials/admin-sidebar.html --}}
  <header class="admin-bar" x-data="{ open: false }" @keydown.escape="open = false">
    <div class="admin-bar__top">
      <a class="admin-bar__brand" href="dashboard.html">
        {{-- DATA: config('app.name') --}}
        <span class="plate"><span class="plate__number">Lajur</span><span class="plate__expiry">ADMIN</span></span>
        <span class="visually-hidden">: ringkasan admin</span>
      </a>
      <button class="btn btn--secondary btn--sm admin-bar__toggle" type="button"
              aria-controls="admin-nav" :aria-expanded="open.toString()"
              @click="open = !open" hidden :hidden="false">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        Menu
      </button>
    </div>

    <nav class="admin-nav" id="admin-nav" aria-label="Navigasi admin" :data-menu="open ? 'open' : 'closed'">
      <ul class="admin-nav__list" role="list">
        <li>
          <a class="admin-nav__link" href="dashboard.html">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z"/></svg>
            Ringkasan
          </a>
        </li>
        <li>
          <a class="admin-nav__link" href="kendaraan.html">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16v-3.5l2-4.5h10l3 4.5h2.5a.5.5 0 0 1 .5.5V16M3 16h2M9 16h6M19 16h2"/><circle cx="7" cy="16.5" r="1.75"/><circle cx="17" cy="16.5" r="1.75"/></svg>
            Kendaraan
          </a>
        </li>
        <li>
          <a class="admin-nav__link" href="pesanan.html" aria-current="page">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z"/><path d="M14 7v12" stroke-dasharray="2 2"/></svg>
            Pesanan
            {{-- DATA: $pendingVerificationCount --}}
            <span class="admin-nav__count num">3</span>
            <span class="visually-hidden">perlu verifikasi</span>
          </a>
        </li>
      </ul>

      <div class="admin-nav__foot">
        <a class="admin-nav__site" href="../index.html">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5M19 5l-8 8M17 14v5H5V7h5"/></svg>
          Lihat situs
        </a>
        <p class="admin-nav__user">
          {{-- DATA: auth()->user()->name, auth()->user()->role --}}
          <span class="admin-nav__name">Yuni Kartika</span>
          <span class="admin-nav__role">Petugas</span>
        </p>
        {{-- Laravel: action="{{ route('logout') }}" --}}
        <form method="POST" action="/logout">
          {{-- @csrf --}}
          <button class="btn btn--secondary btn--sm btn--block admin-nav__logout" type="submit">Keluar</button>
        </form>
      </div>
    </nav>
  </header>
  {{-- /PARTIAL --}}

  {{-- Laravel: GET /admin/bookings/{code} -> route('admin.bookings.show', $booking) --}}
  <main class="admin-main" id="konten">
    <header class="admin-head">
      <div class="admin-head__text">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <ol class="breadcrumb__list">
            <li class="breadcrumb__item"><a href="pesanan.html">Pesanan</a></li>
            {{-- DATA: $booking->code --}}
            <li class="breadcrumb__item"><span class="num" aria-current="page">LJR-2611-0047</span></li>
          </ol>
        </nav>
        {{-- DATA: $booking->code --}}
        <h1 class="admin-head__title order-detail__code num">LJR-2611-0047</h1>
        <div class="order-detail__status">
          {{-- DATA: $booking->status / payment_status (class badge--pending|paid|active|done|cancelled) --}}
          <span class="badge badge--paid">Dibayar</span>
          {{-- DATA: metode bayar · tanggal verifikasi (sama dengan baris kecil di tabel pesanan) --}}
          <span class="order-detail__status-sub">Mandiri · diverifikasi <span class="num">Sab, 28 Nov 2026 · 09.48</span></span>
        </div>
      </div>
      <div class="admin-head__actions">
        {{-- DATA: $booking->phone (format wa.me/62...) --}}
        <a class="btn btn--secondary btn--sm" href="https://wa.me/6281366024471?text=Halo%20Kak%20Dewi%2C%20kami%20dari%20Lajur%20soal%20pesanan%20LJR-2611-0047" target="_blank" rel="noopener">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19l1.2-3.6A7.5 7.5 0 1 1 9 18.3z"/></svg>
          WhatsApp penyewa<span class="visually-hidden"> (tab baru)</span>
        </a>
        {{-- Tombol aksi sesuai status (lihat @switch di panel #serah-terima) --}}
        <a class="btn btn--primary btn--sm" href="#serah-terima">Serah terima</a>
      </div>
    </header>

    {{-- @if (session('status')) --}}
    {{-- DATA: session('status'), mis. setelah serah terima / selesai --}}
    <div class="notice notice--ok" role="status" hidden>
      <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
      <div class="notice__body">
        <p class="notice__title">Kendaraan diserahkan</p>
        <p>Pesanan <span class="num">LJR-2611-0047</span> sekarang berstatus Berjalan. Kembali <span class="num">Sel, 1 Des 2026 · 17.00</span>.</p>
      </div>
    </div>
    {{-- @endif --}}

    <div class="order-detail">

      {{-- ================================================================ --}}
      {{-- KOLOM UTAMA                                                      --}}
      {{-- ================================================================ --}}
      <div class="order-detail__main">

        {{-- ---- Jadwal & kendaraan --------------------------------------- --}}
        <section class="admin-panel" aria-labelledby="schedule-title">
          <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="schedule-title">Jadwal &amp; kendaraan</h2>
          </header>

          <div class="order-vehicle">
            {{-- DATA: $booking->vehicle->image_url --}}
            <img class="order-vehicle__image" src="../assets/img/placeholder-mobil.svg" alt="" width="160" height="100">
            <div class="order-vehicle__text">
              {{-- DATA: $booking->vehicle->type, category --}}
              <p class="eyebrow">Mobil · MPV</p>
              {{-- DATA: $booking->vehicle->name --}}
              <p class="order-vehicle__name">Daihatsu Sigra 2022</p>
              {{-- DATA: $booking->vehicle->plate_number, plate_expiry --}}
              <span class="plate plate--sm"><span class="plate__number">BH 1502 AF</span><span class="plate__expiry">02.27</span></span>
              {{-- DATA: $booking->vehicle->transmission, capacity, fuel_type --}}
              <p class="order-vehicle__specs">Manual · <span class="num">7</span> kursi · Bensin</p>
            </div>
          </div>

          <dl class="order-facts">
            <div class="order-facts__item">
              <dt class="eyebrow">Ambil</dt>
              {{-- DATA: $booking->pickup_date, $booking->pickup_time --}}
              <dd class="num">Min, 29 Nov 2026 · 17.00</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Kembali</dt>
              {{-- DATA: $booking->return_date, $booking->pickup_time --}}
              <dd class="num">Sel, 1 Des 2026 · 17.00</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Durasi</dt>
              {{-- DATA: $booking->duration_days --}}
              <dd class="num">2 hari</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Serah terima</dt>
              {{-- DATA: $booking->delivery_option: pickup = Ambil sendiri di $booking->location->name, delivery = Diantar --}}
              <dd>Ambil sendiri<span class="order-facts__sub">Kantor Lajur, Telanaipura</span></dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Sopir</dt>
              {{-- DATA: $booking->with_driver ? 'Pakai sopir' : 'Lepas kunci' --}}
              <dd>Lepas kunci</dd>
            </div>
            {{-- @if ($booking->delivery_option === 'delivery') --}}
            <div class="order-facts__item order-facts__item--wide" hidden>
              <dt class="eyebrow">Alamat antar</dt>
              {{-- DATA: $booking->delivery_address --}}
              <dd>Jl. Sultan Agung No. 27, Beringin, Pasar Jambi</dd>
            </div>
            {{-- @endif --}}
          </dl>
        </section>

        {{-- ---- Data penyewa --------------------------------------------- --}}
        <section class="admin-panel" aria-labelledby="customer-title">
          <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="customer-title">Data penyewa</h2>
            {{-- DATA: $booking->user->created_at, jumlah pesanan selesai --}}
            <p class="admin-panel__note">Akun sejak <span class="num">Sep 2026</span> · <span class="num">2</span> sewa selesai</p>
          </header>

          <dl class="order-facts">
            <div class="order-facts__item">
              <dt class="eyebrow">Nama (sesuai KTP)</dt>
              {{-- DATA: $booking->customer_name --}}
              <dd>Dewi Lestari</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">NIK</dt>
              {{-- DATA: $booking->id_card_number (tampil penuh hanya untuk admin) --}}
              <dd class="num">1571 0245 0895 0003</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Nomor HP / WhatsApp</dt>
              {{-- DATA: $booking->phone --}}
              <dd class="num"><a href="tel:+6281366024471">0813-6602-4471</a></dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Email</dt>
              {{-- DATA: $booking->email --}}
              <dd><a href="mailto:dewi.lestari@contoh.com">dewi.lestari@contoh.com</a></dd>
            </div>
            <div class="order-facts__item order-facts__item--wide">
              <dt class="eyebrow">Alamat domisili</dt>
              {{-- DATA: $booking->customer_address --}}
              <dd>Jl. Sultan Agung No. 27, RT 08, Kel. Beringin, Kec. Pasar Jambi, Kota Jambi</dd>
            </div>
            {{-- @if ($booking->notes) --}}
            <div class="order-facts__item order-facts__item--wide">
              <dt class="eyebrow">Catatan dari penyewa</dt>
              {{-- DATA: $booking->notes --}}
              <dd class="order-facts__note">“Langsung dari kantor, mungkin telat 10–15 menit dari jam ambil.”</dd>
            </div>
            {{-- @endif --}}
          </dl>
        </section>

        {{-- ---- Dokumen -------------------------------------------------- --}}
        <!-- File KTP/SIM disimpan private (storage/app/private), dibuka lewat
             route admin, bukan dari public/. -->
        <section class="admin-panel" aria-labelledby="docs-title">
          <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="docs-title">Dokumen</h2>
            <p class="admin-panel__note">Cocokkan dengan dokumen asli saat serah terima</p>
          </header>

          <ul class="doc-list" role="list">
            <li>
              {{-- Laravel: href="{{ route('admin.bookings.document', [$booking, 'id_card']) }}" --}}
              <a class="doc" href="../assets/img/placeholder-ktp.svg" target="_blank" rel="noopener">
                <img class="doc__image" src="../assets/img/placeholder-ktp.svg"
                     alt="Foto KTP Dewi Lestari" width="172" height="108" loading="lazy">
                <span class="doc__label">Foto KTP<span class="visually-hidden">, buka di tab baru</span></span>
                {{-- DATA: mime, ukuran file, waktu unggah --}}
                <span class="doc__meta"><span class="num">JPG · 538 KB</span> · diunggah <span class="num">28 Nov</span></span>
              </a>
            </li>
            <li>
              {{-- @if ($booking->with_driver) tampilkan "Tidak diperlukan (pakai sopir)" sebagai pengganti --}}
              {{-- Laravel: href="{{ route('admin.bookings.document', [$booking, 'driver_license']) }}" --}}
              <a class="doc" href="../assets/img/placeholder-sim.svg" target="_blank" rel="noopener">
                <img class="doc__image" src="../assets/img/placeholder-sim.svg"
                     alt="Foto SIM Dewi Lestari" width="172" height="108" loading="lazy">
                <span class="doc__label">Foto SIM<span class="visually-hidden">, buka di tab baru</span></span>
                <span class="doc__meta"><span class="num">JPG · 497 KB</span> · diunggah <span class="num">28 Nov</span></span>
              </a>
            </li>
          </ul>
        </section>

        {{-- ---- Serah terima / aksi status ------------------------------- --}}
        <!-- @switch ($booking->status)
               pending  -> tombol Batalkan (status=cancelled), atau link ke kartu
                           verifikasi kalau payment_status = waiting_verification
               paid     -> form serah terima di bawah (status=active)
               active   -> tombol Selesaikan (status=done) + konfirmasi Alpine
               done / cancelled -> panel ini tidak ditampilkan
             @endswitch -->
        <section class="admin-panel handover" id="serah-terima" aria-labelledby="handover-title">
          <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="handover-title">Serah terima</h2>
            {{-- DATA: $booking->pickup_date, pickup_time, location --}}
            <p class="admin-panel__note">Dijadwalkan <span class="num">Min, 29 Nov · 17.00</span> di Kantor Lajur, Telanaipura</p>
          </header>

          <!-- Laravel: action="{{ route('admin.bookings.status', $booking) }}"
               Server wajib memvalidasi ketiga centang (accepted) saat status -> active -->
          <form class="handover__form" method="POST" action="/admin/bookings/LJR-2611-0047/status">
            {{-- @csrf --}}
            {{-- @method('PATCH') --}}
            <input type="hidden" name="status" value="active">

            <fieldset class="fieldset">
              <legend class="fieldset__legend field__label">Cek sebelum kunci diserahkan <span class="field__required" aria-hidden="true">*</span></legend>
              <label class="check">
                <input class="check__input" type="checkbox" name="id_card_checked" value="1" required>
                <span class="check__text"><span>KTP asli atas nama <strong>Dewi Lestari</strong> cocok dengan foto KTP di atas</span></span>
              </label>
              <label class="check">
                <input class="check__input" type="checkbox" name="license_checked" value="1" required>
                <span class="check__text"><span>SIM A asli masih berlaku dan atas nama yang sama</span></span>
              </label>
              <label class="check">
                {{-- DATA: $booking->deposit_amount (sembunyikan centang ini kalau with_driver: tanpa deposit) --}}
                <input class="check__input" type="checkbox" name="deposit_received" value="1" required>
                <span class="check__text"><span>Deposit <strong class="num">Rp 500.000</strong> diterima tunai</span></span>
              </label>
              {{-- @error('id_card_checked') / @error('license_checked') / @error('deposit_received') --}}
              <p class="field__error" id="handover-error" hidden>Semua pengecekan wajib dicentang sebelum kendaraan diserahkan.</p>
            </fieldset>

            <button class="btn btn--primary" type="submit">
              Serahkan kendaraan
              <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
            <p class="handover__hint">Status berubah menjadi <strong>Berjalan</strong> dan unit tercatat disewa sampai dikembalikan.</p>
          </form>
        </section>
      </div>

      {{-- ================================================================ --}}
      {{-- KOLOM SAMPING                                                    --}}
      {{-- ================================================================ --}}
      <aside class="order-detail__aside" aria-label="Biaya, pembayaran, dan riwayat">

        {{-- ---- Rincian biaya (komponen .summary) ------------------------ --}}
        <section class="summary" aria-labelledby="cost-title">
          <h2 class="summary__title" id="cost-title">Rincian biaya</h2>
          <dl class="summary__list summary__list--costs">
            <div class="summary__row">
              {{-- DATA: $booking->price_per_day, $booking->duration_days --}}
              <dt>Sewa <span class="num">Rp 275.000</span> × <span class="num">2</span></dt>
              <dd>Rp 550.000</dd>
            </div>
            <div class="summary__row">
              <dt>Sopir</dt>
              {{-- DATA: $booking->driver_fee --}}
              <dd>—</dd>
            </div>
            <div class="summary__row">
              <dt>Antar ke alamat</dt>
              {{-- DATA: $booking->delivery_fee --}}
              <dd>—</dd>
            </div>
            <div class="summary__row">
              <dt>Kode unik</dt>
              {{-- DATA: $booking->unique_code --}}
              <dd>Rp 47</dd>
            </div>
            <div class="summary__row summary__row--total">
              <dt>Total dibayar</dt>
              {{-- DATA: $booking->total_with_unique_code --}}
              <dd>Rp 550.047</dd>
            </div>
          </dl>
          {{-- DATA: $booking->deposit_amount (tidak ada kalau with_driver) --}}
          <p class="summary__note">Deposit <strong class="num">Rp 500.000</strong> dibayar tunai saat ambil, dikembalikan setelah kendaraan kembali tanpa kerusakan.</p>
        </section>

        {{-- ---- Pembayaran ----------------------------------------------- --}}
        <section class="admin-panel" aria-labelledby="payment-title">
          <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="payment-title">Pembayaran</h2>
          </header>
          <dl class="order-facts order-facts--stack">
            <div class="order-facts__item">
              <dt class="eyebrow">Metode</dt>
              {{-- DATA: $booking->payment->method (+ bank / e-wallet) --}}
              <dd>Transfer bank · Mandiri</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Nama pengirim</dt>
              {{-- DATA: $booking->payment->payer_name --}}
              <dd>Dewi Lestari</dd>
            </div>
            <div class="order-facts__item">
              <dt class="eyebrow">Diverifikasi</dt>
              {{-- DATA: $booking->payment->verified_by->name, verified_at --}}
              <dd>Yuni Kartika<span class="order-facts__sub num">Sab, 28 Nov 2026 · 09.48</span></dd>
            </div>
          </dl>
          {{-- Laravel: href="{{ route('admin.bookings.payment.proof', $booking) }}" (private) --}}
          <a class="order-detail__proof" href="../assets/img/placeholder-bukti.svg" target="_blank" rel="noopener">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/></svg>
            Lihat bukti bayar<span class="visually-hidden"> LJR-2611-0047 di tab baru</span>
          </a>
        </section>

        {{-- ---- Riwayat status ------------------------------------------- --}}
        <section class="admin-panel" aria-labelledby="history-title">
          <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="history-title">Riwayat</h2>
          </header>
          {{-- LOOP: $booking->statusLogs as $log (urut waktu), lalu jadwal yang belum terjadi --}}
          <ol class="timeline" role="list">
            <li class="timeline__item timeline__item--done">
              {{-- DATA: $log->created_at --}}
              <p class="timeline__time num">Sab, 28 Nov · 09.12</p>
              {{-- DATA: $log->label, $log->actor --}}
              <p class="timeline__title">Pesanan dibuat</p>
              <p class="timeline__meta">oleh penyewa</p>
            </li>
            <li class="timeline__item timeline__item--done">
              <p class="timeline__time num">Sab, 28 Nov · 09.40</p>
              <p class="timeline__title">Bukti bayar dikirim</p>
              <p class="timeline__meta">Mandiri · <span class="num">Rp 550.047</span></p>
            </li>
            <li class="timeline__item timeline__item--done">
              <p class="timeline__time num">Sab, 28 Nov · 09.48</p>
              <p class="timeline__title">Pembayaran diterima</p>
              <p class="timeline__meta">oleh Yuni Kartika</p>
            </li>
            <li class="timeline__item timeline__item--next">
              <p class="timeline__time num">Min, 29 Nov · 17.00</p>
              <p class="timeline__title">Serah terima <span class="timeline__tag">berikutnya</span></p>
              <p class="timeline__meta">Kantor Lajur, Telanaipura</p>
            </li>
            <li class="timeline__item">
              <p class="timeline__time num">Sel, 1 Des · 17.00</p>
              <p class="timeline__title">Pengembalian <span class="timeline__tag">dijadwalkan</span></p>
              <p class="timeline__meta">Terlambat dikenai <span class="num">Rp 50.000/jam</span></p>
            </li>
          </ol>
        </section>
      </aside>
    </div>
  </main>
</body>
</html>
