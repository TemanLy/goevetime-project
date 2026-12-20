<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pesanan Saya · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Riwayat dan status pesanan sewa kendaraan Anda di Lajur.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/pesanan.css">

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body>
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  {{-- PARTIAL: partials/header.html --}}
  <header class="site-header" x-data="{ open: false }" @keydown.escape="open = false">
    <div class="container site-header__inner">
      <a class="site-header__brand" href="index.html">
        {{-- DATA: config('app.name') --}}
        <span class="plate"><span class="plate__number">Lajur</span><span class="plate__expiry">SEWA · JBI</span></span>
        <span class="visually-hidden">: beranda</span>
      </a>

      <button class="btn btn--secondary btn--sm site-header__toggle" type="button"
              aria-controls="site-nav" :aria-expanded="open.toString()"
              @click="open = !open" hidden :hidden="false">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        Menu
      </button>

      <nav class="site-nav" id="site-nav" aria-label="Navigasi utama" :data-menu="open ? 'open' : 'closed'">
        <ul class="site-nav__list" role="list">
          <li><a class="site-nav__link" href="index.html">Beranda</a></li>
          <li><a class="site-nav__link" href="katalog.html">Katalog</a></li>
          <li><a class="site-nav__link" href="index.html#cara-sewa">Cara sewa</a></li>
          <li><a class="site-nav__link" href="index.html#syarat">Syarat</a></li>
          <li><a class="site-nav__link" href="pesanan.html" aria-current="page">Pesanan saya</a></li>
        </ul>
        {{-- @auth (versi login; lihat partials/header.html untuk @guest) --}}
        <div class="site-nav__actions">
          {{-- Laravel: route('profile.edit') --}}
          <a class="site-nav__user" href="akun.html">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>
            {{-- DATA: auth()->user()->name --}}
            Rizky Pratama
          </a>
          {{-- Laravel: action="{{ route('logout') }}" --}}
          <form method="POST" action="/logout">
            {{-- @csrf --}}
            <button class="btn btn--ghost btn--sm" type="submit">Keluar</button>
          </form>
        </div>
        {{-- @endauth --}}
      </nav>
    </div>
  </header>
  {{-- /PARTIAL --}}

  <main id="konten">
    <header class="page-head">
      <div class="container page-head__inner">
        {{-- DATA: auth()->user()->name --}}
        <p class="page-head__eyebrow eyebrow">Akun · Rizky Pratama</p>
        <h1 class="page-head__title">Pesanan saya</h1>
        <p class="page-head__lead">Status pesanan diperbarui otomatis. Tiket bisa dibuka dan dicetak dari sini kapan saja.</p>
      </div>
    </header>

    <div class="container orders">

      {{-- PARTIAL: partials/flash.html --}}
      <!-- @if (session('status')) — mis. setelah POST /booking/{code}/cancel
           (hidden di template: tiket 0051 di bawah masih contoh "Menunggu bayar") -->
      <div class="notice notice--ok" role="status" hidden>
        <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
        <div class="notice__body">
          {{-- DATA: session('status') --}}
          <p>Pesanan <span class="num">LJR-2611-0051</span> dibatalkan. Unit dilepas untuk penyewa lain.</p>
        </div>
      </div>
      {{-- @endif --}}
      {{-- @if (session('error')) — mis. membuka checkout padahal batas bayar sudah lewat --}}
      <div class="notice notice--warn" role="alert" hidden>
        <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
        <div class="notice__body">
          {{-- DATA: session('error') --}}
          <p>Batas bayar <span class="num">LJR-2611-0051</span> sudah lewat, jadi pesanan dibatalkan otomatis. Silakan pesan ulang.</p>
        </div>
      </div>
      {{-- @endif --}}
      {{-- /PARTIAL --}}

      {{-- ================================================================ --}}
      {{-- TOOLBAR: tab status (link GET) + cari kode booking               --}}
      {{-- ================================================================ --}}
      <div class="orders__toolbar">
        {{-- Laravel: href="{{ route('bookings.index', ['status' => ...]) }}", aria-current sesuai request('status') --}}
        <nav class="tabs" aria-label="Filter status pesanan">
          <ul class="tabs__list" role="list">
            {{-- DATA: jumlah per status dari $statusCounts --}}
            <li><a class="tabs__link" href="pesanan.html" aria-current="page">Semua <span class="tabs__count num">7</span></a></li>
            <li><a class="tabs__link" href="pesanan.html?status=pending">Menunggu bayar <span class="tabs__count num">3</span></a></li>
            <li><a class="tabs__link" href="pesanan.html?status=paid">Dibayar <span class="tabs__count num">1</span></a></li>
            <li><a class="tabs__link" href="pesanan.html?status=active">Berjalan <span class="tabs__count num">1</span></a></li>
            <li><a class="tabs__link" href="pesanan.html?status=done">Selesai <span class="tabs__count num">1</span></a></li>
            <li><a class="tabs__link" href="pesanan.html?status=cancelled">Batal <span class="tabs__count num">1</span></a></li>
          </ul>
        </nav>

        <form class="orders__search" method="GET" action="/pesanan" role="search">
          <label class="visually-hidden" for="q">Cari kode booking</label>
          {{-- DATA: value = request('q') --}}
          <input class="field__input orders__search-input num" type="search" id="q" name="q"
                 placeholder="LJR-2611-0042" autocomplete="off">
          <button class="btn btn--secondary" type="submit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>
            Cari
          </button>
        </form>
      </div>

      {{-- ================================================================ --}}
      {{-- DAFTAR PESANAN: tiap pesanan = tiket ringkas (.ticket--compact)  --}}
      {{-- ================================================================ --}}
      <section class="orders__list" aria-labelledby="orders-title">
        <h2 class="visually-hidden" id="orders-title">Daftar pesanan</h2>
        {{-- DATA: $bookings->total() --}}
        <p class="orders__count" aria-live="polite"><span class="num">7</span> pesanan, terbaru di atas</p>

        {{-- @forelse ($bookings as $booking) --}}
        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <!-- Keadaan: pembayaran ditolak admin (status = pending, payment_status = rejected).
             Batas bayar TIDAK diperpanjang; penyewa unggah ulang bukti di checkout. -->
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2611-0054">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                {{-- DATA: $booking->vehicle->type, $booking->duration_days, $booking->with_driver --}}
                <p class="eyebrow">Mobil · 2 hari</p>
                {{-- DATA: $booking->status / $booking->payment_status (class badge--pending|paid|active|done|cancelled) --}}
                <span class="badge badge--pending">Pembayaran ditolak</span>
              </header>
              {{-- DATA: $booking->vehicle->name --}}
              <h3 class="ticket__vehicle">Honda Brio 2023</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  {{-- DATA: $booking->pickup_date, $booking->pickup_time --}}
                  <dd class="ticket__value num">Rab, 2 Des 2026 · 10.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  {{-- DATA: $booking->return_date --}}
                  <dd class="ticket__value num">Jum, 4 Des 2026 · 10.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  {{-- DATA: $booking->location->name --}}
                  <dd class="ticket__value">Bandara Sultan Thaha</dd>
                </div>
              </dl>
              {{-- @if ($booking->payment_status === 'rejected') --}}
              <!-- DATA: label $booking->payment->rejection_reason (amount_mismatch = Nominal tidak sesuai,
                   not_received = Dana belum masuk, unreadable = Bukti tidak terbaca, other = Lainnya),
                   $booking->payment->rejection_note, $booking->payment_deadline -->
              <p class="ticket__note ticket__note--warn">
                <strong>Bukti bayar ditolak: bukti tidak terbaca.</strong>
                Catatan petugas: “Foto buram, nominal dan tanggal transfer tidak terlihat.”
                Unggah ulang sebelum <span class="num">Min, 29 Nov 2026 · 17.40</span>.
              </p>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                {{-- DATA: $booking->code --}}
                <p class="ticket__code num" id="code-LJR-2611-0054">LJR-2611-0054</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total bayar</p>
                {{-- DATA: $booking->total_with_unique_code (format Rupiah) --}}
                <p class="ticket__total num">Rp 600.054</p>
              </div>
              <div class="ticket__actions">
                {{-- DATA: tombol sesuai status --}}
                {{-- DATA: route('bookings.payment', $booking) --}}
                <a class="btn btn--primary btn--sm btn--block" href="checkout.html">Unggah ulang bukti</a>
                {{-- Laravel: action="{{ route('bookings.cancel', $booking) }}" --}}
                <form method="POST" action="/booking/LJR-2611-0054/cancel"
                      x-data @submit="if (!confirm('Batalkan pesanan LJR-2611-0054?')) $event.preventDefault()">
                  {{-- @csrf --}}
                  <button class="btn btn--ghost btn--sm btn--block" type="submit">Batalkan</button>
                </form>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2611-0051">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                {{-- DATA: $booking->vehicle->type, $booking->duration_days, $booking->with_driver --}}
                <p class="eyebrow">Motor · 2 hari</p>
                {{-- DATA: $booking->status / $booking->payment_status (class badge--pending|paid|active|done|cancelled) --}}
                <span class="badge badge--pending">Menunggu bayar</span>
              </header>
              {{-- DATA: $booking->vehicle->name --}}
              <h3 class="ticket__vehicle">Honda Beat 2023</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  {{-- DATA: $booking->pickup_date, $booking->pickup_time --}}
                  <dd class="ticket__value num">Sab, 5 Des 2026 · 08.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  {{-- DATA: $booking->return_date --}}
                  <dd class="ticket__value num">Sen, 7 Des 2026 · 08.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  {{-- DATA: $booking->location->name --}}
                  <dd class="ticket__value">Kantor Lajur, Telanaipura</dd>
                </div>
              </dl>
              {{-- DATA: pesan sesuai status (batas bayar, jadwal kembali, alasan batal) --}}
              <p class="ticket__note ticket__note--pending">Bayar sebelum <span class="num">Min, 29 Nov 2026 · 18.05</span> atau pesanan dibatalkan otomatis.</p>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                {{-- DATA: $booking->code --}}
                <p class="ticket__code num" id="code-LJR-2611-0051">LJR-2611-0051</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total bayar</p>
                {{-- DATA: $booking->total_with_unique_code (format Rupiah) --}}
                <p class="ticket__total num">Rp 150.051</p>
              </div>
              <div class="ticket__actions">
                {{-- DATA: tombol sesuai status --}}
                {{-- DATA: route('bookings.payment', $booking) --}}
                <a class="btn btn--primary btn--sm btn--block" href="checkout.html">Bayar sekarang</a>
                {{-- Laravel: action="{{ route('bookings.cancel', $booking) }}" --}}
                <form method="POST" action="/booking/LJR-2611-0051/cancel"
                      x-data @submit="if (!confirm('Batalkan pesanan LJR-2611-0051?')) $event.preventDefault()">
                  {{-- @csrf --}}
                  <button class="btn btn--ghost btn--sm btn--block" type="submit">Batalkan</button>
                </form>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2611-0042">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                <p class="eyebrow">Mobil · 3 hari</p>
                <span class="badge badge--pending">Menunggu verifikasi</span>
              </header>
              <h3 class="ticket__vehicle">Toyota Avanza 2022</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  <dd class="ticket__value num">Sen, 30 Nov 2026 · 09.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  <dd class="ticket__value num">Kam, 3 Des 2026 · 09.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  <dd class="ticket__value">Kantor Lajur, Telanaipura</dd>
                </div>
              </dl>
              <p class="ticket__note">Bukti bayar terkirim <span class="num">29 Nov · 14.31</span>, sedang dicek petugas.</p>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                <p class="ticket__code num" id="code-LJR-2611-0042">LJR-2611-0042</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total dibayar</p>
                <p class="ticket__total num">Rp 1.050.042</p>
              </div>
              <div class="ticket__actions">
                <a class="btn btn--secondary btn--sm btn--block" href="konfirmasi.html">Lihat tiket</a>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2611-0038">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                <p class="eyebrow">Motor · 3 hari</p>
                <span class="badge badge--active">Berjalan</span>
              </header>
              <h3 class="ticket__vehicle">Honda Vario 160 2024</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  <dd class="ticket__value num">Jum, 27 Nov 2026 · 10.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  <dd class="ticket__value num">Sen, 30 Nov 2026 · 10.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  <dd class="ticket__value">Terminal Alam Barajo</dd>
                </div>
              </dl>
              <p class="ticket__note ticket__note--pending">Kembalikan <span class="num">Sen, 30 Nov 2026 · 10.00</span>. Terlambat dikenai <span class="num">Rp 10.000/jam</span>.</p>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                <p class="ticket__code num" id="code-LJR-2611-0038">LJR-2611-0038</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total dibayar</p>
                <p class="ticket__total num">Rp 300.038</p>
              </div>
              <div class="ticket__actions">
                <a class="btn btn--primary btn--sm btn--block" href="https://wa.me/6281274001234?text=Perpanjang%20sewa%20LJR-2611-0038" rel="noopener">Perpanjang sewa</a>
                <a class="btn btn--ghost btn--sm btn--block" href="konfirmasi.html">Lihat tiket</a>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2611-0029">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                <p class="eyebrow">Mobil · 2 hari · dengan sopir</p>
                <span class="badge badge--paid">Dibayar</span>
              </header>
              <h3 class="ticket__vehicle">Toyota Innova Reborn 2021</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  <dd class="ticket__value num">Min, 20 Des 2026 · 07.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  <dd class="ticket__value num">Sel, 22 Des 2026 · 07.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  <dd class="ticket__value">Bandara Sultan Thaha</dd>
                </div>
              </dl>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                <p class="ticket__code num" id="code-LJR-2611-0029">LJR-2611-0029</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total dibayar</p>
                <p class="ticket__total num">Rp 1.400.029</p>
              </div>
              <div class="ticket__actions">
                <a class="btn btn--secondary btn--sm btn--block" href="konfirmasi.html">Lihat tiket</a>
                <a class="btn btn--ghost btn--sm btn--block" href="https://wa.me/6281274001234?text=Ubah%20jadwal%20LJR-2611-0029" rel="noopener">Ubah jadwal</a>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2610-0117">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                <p class="eyebrow">Mobil · 2 hari</p>
                <span class="badge badge--done">Selesai</span>
              </header>
              <h3 class="ticket__vehicle">Honda Brio 2023</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  <dd class="ticket__value num">Sen, 12 Okt 2026 · 09.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  <dd class="ticket__value num">Rab, 14 Okt 2026 · 09.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  <dd class="ticket__value">Kantor Lajur, Telanaipura</dd>
                </div>
              </dl>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                <p class="ticket__code num" id="code-LJR-2610-0117">LJR-2610-0117</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total dibayar</p>
                <p class="ticket__total num">Rp 600.117</p>
              </div>
              <div class="ticket__actions">
                <a class="btn btn--secondary btn--sm btn--block" href="detail.html">Sewa lagi</a>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        {{-- PARTIAL: partials/booking-ticket.html (varian ringkas: .ticket--compact) --}}
        <article class="ticket ticket--compact" aria-labelledby="code-LJR-2609-0093">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                <p class="eyebrow">Motor · 1 hari</p>
                <span class="badge badge--cancelled">Dibatalkan</span>
              </header>
              <h3 class="ticket__vehicle">Yamaha NMAX 2023</h3>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  <dd class="ticket__value num">Sen, 21 Sep 2026 · 13.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  <dd class="ticket__value num">Sel, 22 Sep 2026 · 13.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  <dd class="ticket__value">Kantor Lajur, Telanaipura</dd>
                </div>
              </dl>
              <p class="ticket__note ticket__note--warn">Dibatalkan otomatis: tidak dibayar sampai batas waktu.</p>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                <p class="ticket__code num" id="code-LJR-2609-0093">LJR-2609-0093</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total</p>
                <p class="ticket__total num">Rp 125.093</p>
              </div>
              <div class="ticket__actions">
                <a class="btn btn--secondary btn--sm btn--block" href="detail.html">Sewa lagi</a>
              </div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}
        {{-- @empty --}}
        {{-- Tampil kalau tidak ada pesanan (hapus atribut hidden lewat @empty) --}}
        <div class="empty-state" hidden>
          <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z"/><path d="M14 7v12" stroke-dasharray="2 2"/></svg>
          <h3 class="empty-state__title">Belum ada pesanan</h3>
          <p>Pesanan yang Anda buat akan muncul di sini lengkap dengan tiket dan statusnya.</p>
          <a class="btn btn--primary" href="katalog.html">Cari kendaraan</a>
        </div>
        {{-- @endforelse --}}

        {{-- Laravel: {{ $bookings->withQueryString()->links('partials.pagination') }} (10 per halaman) --}}
      </section>
    </div>
  </main>

  {{-- PARTIAL: partials/footer.html --}}
  <footer class="site-footer">
    <div class="container site-footer__inner">
      <div class="site-footer__brand">
        {{-- DATA: config('app.name') --}}
        <span class="plate"><span class="plate__number">Lajur</span><span class="plate__expiry">SEWA · JBI</span></span>
        <p>Sewa mobil dan motor harian di Kota Jambi. Lepas kunci atau dengan sopir.</p>
      </div>

      <section class="site-footer__group" aria-labelledby="footer-kontak">
        <h2 class="site-footer__title" id="footer-kontak">Kontak</h2>
        {{-- DATA: config('lajur.address'), config('lajur.phone'), config('lajur.email') --}}
        <address class="site-footer__list">
          <span>Jl. Kapten Pattimura No. 12, Telanaipura, Kota Jambi 36124</span>
          <a href="https://wa.me/6281274001234">WhatsApp <span class="num">0812-7400-1234</span></a>
          <a href="mailto:halo@lajur.example">halo@lajur.example</a>
        </address>
      </section>

      <section class="site-footer__group" aria-labelledby="footer-jam">
        <h2 class="site-footer__title" id="footer-jam">Jam operasional</h2>
        <dl class="site-footer__hours">
          <div><dt>Senin–Sabtu</dt><dd class="num">07.00–21.00</dd></div>
          <div><dt>Minggu &amp; libur</dt><dd class="num">08.00–18.00</dd></div>
        </dl>
      </section>

      <nav class="site-footer__group" aria-labelledby="footer-tautan">
        <h2 class="site-footer__title" id="footer-tautan">Tautan</h2>
        <ul class="site-footer__list" role="list">
          <li><a href="katalog.html">Katalog kendaraan</a></li>
          <li><a href="index.html#syarat">Syarat sewa</a></li>
          <li><a href="pesanan.html">Cek pesanan</a></li>
        </ul>
      </nav>
    </div>

    <div class="container site-footer__bottom">
      {{-- DATA: date('Y'), config('app.name') --}}
      <p class="num">© 2026 Lajur</p>
      <p>Harga dapat berubah saat musim libur. Harga final tampil di halaman pembayaran.</p>
    </div>
  </footer>
  {{-- /PARTIAL --}}
</body>
</html>
