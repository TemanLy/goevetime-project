<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- DATA: $booking->code --}}
  <title>Pesanan LJR-2611-0042 diterima · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Tiket booking dan langkah berikutnya untuk pesanan sewa kendaraan di Lajur.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/konfirmasi.css">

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
          <li><a class="site-nav__link" href="pesanan.html">Pesanan saya</a></li>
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
        <ol class="progress-steps" role="list" aria-label="Tahapan pemesanan">
          <li class="progress-steps__item progress-steps__item--done">
            <span class="progress-steps__num num" aria-hidden="true">1</span>
            <span class="progress-steps__label">Pilih kendaraan</span>
            <span class="visually-hidden">(selesai)</span>
          </li>
          <li class="progress-steps__item progress-steps__item--done">
            <span class="progress-steps__num num" aria-hidden="true">2</span>
            <span class="progress-steps__label">Data penyewa</span>
            <span class="visually-hidden">(selesai)</span>
          </li>
          <li class="progress-steps__item progress-steps__item--done">
            <span class="progress-steps__num num" aria-hidden="true">3</span>
            <span class="progress-steps__label">Pembayaran</span>
            <span class="visually-hidden">(selesai)</span>
          </li>
          <li class="progress-steps__item progress-steps__item--current" aria-current="step">
            <span class="progress-steps__num num" aria-hidden="true">4</span>
            <span class="progress-steps__label">Konfirmasi</span>
          </li>
        </ol>
        <h1 class="page-head__title">Pesanan diterima</h1>
        {{-- DATA: $booking->customer_name --}}
        <p class="page-head__lead">Terima kasih, Rizky. Simpan kode booking di bawah. Kode ini ditunjukkan saat serah terima kendaraan.</p>
      </div>
    </header>

    <div class="container confirm">

      {{-- ================================================================ --}}
      {{-- STATUS: pilih salah satu notice sesuai $booking->status           --}}
      {{-- ================================================================ --}}
      {{-- @if ($booking->payment_status === 'waiting_verification') --}}
      <div class="notice notice--ok confirm__notice" role="status">
        <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
        <div class="notice__body">
          <p class="notice__title">Bukti bayar sudah kami terima</p>
          {{-- DATA: $booking->phone (disamarkan), $booking->email --}}
          <p>Petugas memverifikasi dalam <span class="num">15 menit</span> di jam operasional. Setelah itu status berubah menjadi <strong>Dibayar</strong> dan tiket dikirim ke WhatsApp <span class="num">0812-xxxx-5678</span> dan email <span class="num">rizky.p@contoh.com</span>.</p>
        </div>
      </div>
      {{-- @else (status paid) --}}
      <div class="notice notice--ok confirm__notice" role="status" hidden>
        <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
        <div class="notice__body">
          <p class="notice__title">Pembayaran terverifikasi</p>
          <p>Kendaraan sudah dipesan atas nama Anda. Sampai jumpa saat serah terima.</p>
        </div>
      </div>
      {{-- @endif --}}

      {{-- ================================================================ --}}
      {{-- TIKET                                                            --}}
      {{-- ================================================================ --}}
      <section class="confirm__ticket" aria-labelledby="ticket-title">
        <h2 class="visually-hidden" id="ticket-title">Tiket booking</h2>
        {{-- PARTIAL: partials/booking-ticket.html --}}
        <article class="ticket" aria-labelledby="ticket-code">
          <div class="ticket__body">
            <div class="ticket__main">
              <header class="ticket__header">
                <p class="eyebrow">Tiket sewa · Lajur</p>
                {{-- DATA: $booking->status (class: badge--pending / --paid / --active / --done / --cancelled) --}}
                <span class="badge badge--pending">Menunggu verifikasi</span>
              </header>
              {{-- DATA: $booking->vehicle->name --}}
              <h3 class="ticket__vehicle">Toyota Avanza 2022</h3>
              {{-- DATA: $booking->vehicle->plate_number, $booking->vehicle->plate_expiry --}}
              <span class="plate">
                <span class="plate__number">BH 1234 AB</span>
                <span class="plate__expiry">09.27</span>
              </span>
              <dl class="ticket__details">
                <div class="ticket__item">
                  <dt class="eyebrow">Ambil</dt>
                  {{-- DATA: $booking->pickup_date --}}
                  <dd class="ticket__value num">Sen, 30 Nov 2026 · 09.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Kembali</dt>
                  {{-- DATA: $booking->return_date --}}
                  <dd class="ticket__value num">Kam, 3 Des 2026 · 09.00</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Lokasi</dt>
                  {{-- DATA: $booking->pickup_location --}}
                  <dd class="ticket__value">Kantor Lajur, Telanaipura</dd>
                </div>
                <div class="ticket__item">
                  <dt class="eyebrow">Durasi</dt>
                  {{-- DATA: $booking->duration_days --}}
                  <dd class="ticket__value num">3 hari</dd>
                </div>
              </dl>
            </div>
            <div class="ticket__tear" aria-hidden="true"></div>
            <div class="ticket__stub">
              <div class="ticket__stub-group">
                <p class="eyebrow">Kode booking</p>
                {{-- DATA: $booking->code --}}
                <p class="ticket__code num" id="ticket-code">LJR-2611-0042</p>
              </div>
              <div class="ticket__stub-group">
                <p class="eyebrow">Total dibayar</p>
                {{-- DATA: $booking->total_price (format Rupiah) --}}
                <p class="ticket__total num">Rp 1.050.042</p>
              </div>
              <div class="ticket__barcode" aria-hidden="true"></div>
            </div>
          </div>
        </article>
        {{-- /PARTIAL --}}

        <div class="confirm__actions">
          {{-- Tombol cetak hanya muncul kalau JS jalan --}}
          <button class="btn btn--primary" type="button" hidden :hidden="false" x-data @click="window.print()">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2M7 14h10v6H7z"/></svg>
            Cetak tiket
          </button>
          {{-- DATA: route('bookings.index') --}}
          <a class="btn btn--secondary" href="pesanan.html">Lihat pesanan saya</a>
          <a class="btn btn--ghost" href="index.html">Kembali ke beranda</a>
        </div>
      </section>

      {{-- ================================================================ --}}
      {{-- LANGKAH BERIKUTNYA                                               --}}
      {{-- Laravel: status tiap langkah dari $booking (created_at, paid_at, dst.) --}}
      {{-- ================================================================ --}}
      <section class="confirm__next" aria-labelledby="next-title">
        <h2 class="confirm__title" id="next-title">Langkah berikutnya</h2>

        <ol class="timeline" role="list">
          <li class="timeline__item timeline__item--done">
            <span class="timeline__marker" aria-hidden="true">
              <svg class="icon icon--sm" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg>
            </span>
            <div class="timeline__body">
              {{-- DATA: $booking->created_at --}}
              <p class="timeline__meta num">Min, 29 Nov 2026 · 14.20</p>
              <h3 class="timeline__title">Pesanan dibuat <span class="visually-hidden">(selesai)</span></h3>
            </div>
          </li>
          <li class="timeline__item timeline__item--done">
            <span class="timeline__marker" aria-hidden="true">
              <svg class="icon icon--sm" viewBox="0 0 24 24"><path d="M5 12l5 5 9-10"/></svg>
            </span>
            <div class="timeline__body">
              {{-- DATA: $booking->payment->submitted_at, $booking->payment->method --}}
              <p class="timeline__meta num">Min, 29 Nov 2026 · 14.31</p>
              <h3 class="timeline__title">Bukti bayar dikirim <span class="visually-hidden">(selesai)</span></h3>
              <p class="timeline__text">Transfer BCA sebesar <span class="num">Rp 1.050.042</span>.</p>
            </div>
          </li>
          <li class="timeline__item timeline__item--current" aria-current="step">
            <span class="timeline__marker" aria-hidden="true"></span>
            <div class="timeline__body">
              <p class="timeline__meta">Sekarang · maks. <span class="num">15 menit</span></p>
              <h3 class="timeline__title">Verifikasi pembayaran</h3>
              <p class="timeline__text">Petugas mencocokkan bukti bayar dengan mutasi rekening. Tidak perlu menghubungi kami kecuali lewat dari <span class="num">16.20</span>.</p>
            </div>
          </li>
          <li class="timeline__item">
            <span class="timeline__marker" aria-hidden="true"></span>
            <div class="timeline__body">
              <h3 class="timeline__title">Tiket dikirim</h3>
              <p class="timeline__text">Tiket dengan status <strong>Dibayar</strong> dikirim ke WhatsApp dan email, dan bisa dibuka kapan saja di Pesanan saya.</p>
            </div>
          </li>
          <li class="timeline__item">
            <span class="timeline__marker" aria-hidden="true"></span>
            <div class="timeline__body">
              <p class="timeline__meta">Paling lambat <span class="num">3 jam</span> sebelum jam ambil</p>
              <h3 class="timeline__title">Petugas menghubungi Anda</h3>
              <p class="timeline__text">Konfirmasi jam dan titik serah terima lewat WhatsApp.</p>
            </div>
          </li>
          <li class="timeline__item">
            <span class="timeline__marker" aria-hidden="true"></span>
            <div class="timeline__body">
              {{-- DATA: $booking->pickup_date, $booking->pickup_time, lokasi --}}
              <p class="timeline__meta num">Sen, 30 Nov 2026 · 09.00</p>
              <h3 class="timeline__title">Serah terima kendaraan</h3>
              <p class="timeline__text">Di Kantor Lajur, Telanaipura. Kendaraan dicek bersama petugas dan difoto sebelum dibawa.</p>
            </div>
          </li>
        </ol>
      </section>

      {{-- ================================================================ --}}
      {{-- ASIDE: yang perlu dibawa & bantuan                               --}}
      {{-- ================================================================ --}}
      <aside class="confirm__aside">
        <article class="card">
          <div class="card__body">
            <p class="eyebrow">Saat serah terima</p>
            <h2 class="card__title">Yang perlu dibawa</h2>
            {{-- DATA: daftar menyesuaikan $booking->with_driver dan jenis kendaraan --}}
            <ul class="bring-list" role="list">
              <li class="bring-list__item">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.5-1.5 1.6-2 3-2s2.5.5 3 2M14 10h4M14 13h3"/></svg>
                <span>KTP asli atas nama penyewa</span>
              </li>
              <li class="bring-list__item">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M7 10h6M7 13h10M7 16h4"/></svg>
                <span>SIM A asli yang masih berlaku</span>
              </li>
              <li class="bring-list__item">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="1"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9v.01M18 15v.01"/></svg>
                <span>Deposit tunai <span class="num">Rp 500.000</span>, dikembalikan saat kendaraan kembali</span>
              </li>
              <li class="bring-list__item">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z"/><path d="M14 7v12" stroke-dasharray="2 2"/></svg>
                <span>Kode booking <span class="num">LJR-2611-0042</span> (cetak atau tunjukkan dari HP)</span>
              </li>
            </ul>
          </div>
        </article>

        <article class="card">
          <div class="card__body">
            <p class="eyebrow">Lokasi ambil</p>
            {{-- DATA: $booking->location->name, address, map_url --}}
            <h2 class="card__title">Kantor Lajur, Telanaipura</h2>
            <address class="confirm__address">
              Jl. Kapten Pattimura No. 12, Telanaipura, Kota Jambi 36124<br>
              Buka <span class="num">07.00–21.00</span> setiap hari
            </address>
            <a href="https://maps.google.com/?q=Jl.+Kapten+Pattimura+No.+12+Jambi" rel="noopener" target="_blank">
              Buka di Google Maps<span class="visually-hidden"> (tab baru)</span>
            </a>
          </div>
          <div class="card__footer confirm__help">
            <p>Mau ubah jadwal atau batal? Gratis sampai <span class="num">H-1</span>.</p>
            <a class="btn btn--secondary btn--sm" href="https://wa.me/6281274001234?text=Halo%20Lajur%2C%20saya%20mau%20tanya%20pesanan%20LJR-2611-0042">
              Chat WhatsApp
            </a>
          </div>
        </article>
      </aside>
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
