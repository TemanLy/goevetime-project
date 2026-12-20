<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- DATA: $vehicle->name --}}
  <title>Toyota Avanza 2022 · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Sewa Toyota Avanza 2022 di Jambi: manual, 7 kursi, bensin. Rp 350.000 per hari. Cek jadwal ketersediaan dan pesan online.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/detail.css">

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
        {{-- @guest --}}
        <div class="site-nav__actions">
          <a class="btn btn--ghost btn--sm" href="login.html">Masuk</a>
          <a class="btn btn--secondary btn--sm" href="register.html">Daftar</a>
        </div>
        {{-- @endguest --}}
      </nav>
    </div>
  </header>
  {{-- /PARTIAL --}}

  <main id="konten">
    <header class="page-head">
      <div class="container page-head__inner">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <ol class="breadcrumb__list" role="list">
            <li class="breadcrumb__item"><a href="index.html">Beranda</a></li>
            {{-- DATA: url()->previous() kalau datang dari katalog dengan filter --}}
            <li class="breadcrumb__item"><a href="katalog.html">Katalog</a></li>
            {{-- DATA: $vehicle->name --}}
            <li class="breadcrumb__item"><span aria-current="page">Toyota Avanza 2022</span></li>
          </ol>
        </nav>
        {{-- DATA: $vehicle->type, $vehicle->category --}}
        <p class="page-head__eyebrow eyebrow">Mobil · MPV</p>
        {{-- DATA: $vehicle->name --}}
        <h1 class="page-head__title">Toyota Avanza 2022</h1>
        <div class="page-head__meta">
          {{-- DATA: $vehicle->plate_number, $vehicle->plate_expiry --}}
          <span class="plate">
            <span class="plate__number">BH 1234 AB</span>
            <span class="plate__expiry">09.27</span>
          </span>
          {{-- DATA: $vehicle->status --}}
          <span class="badge badge--available">Tersedia</span>
        </div>
      </div>
    </header>

    <div class="container detail">

      {{-- ================================================================ --}}
      {{-- GALERI                                                           --}}
      {{-- Tanpa JS: thumbnail = link ke file foto. Dengan Alpine: ganti foto utama --}}
      {{-- ================================================================ --}}
      <section class="detail__gallery gallery" aria-label="Foto kendaraan"
               x-data="{ active: 0, src: 'assets/img/placeholder-mobil.svg', alt: 'Toyota Avanza 2022, tampak samping' }">
        <figure class="gallery__main">
          {{-- DATA: $vehicle->images->first()->url, alt --}}
          <img class="gallery__image" src="assets/img/placeholder-mobil.svg" alt="Toyota Avanza 2022, tampak samping"
               :src="src" :alt="alt" width="640" height="400">
        </figure>
        <ul class="gallery__thumbs" role="list">
          {{-- LOOP: $vehicle->images as $i => $image --}}
          {{-- PLACEHOLDER: semua foto memakai gambar yang sama sampai ada foto asli --}}
          <li>
            <a class="gallery__thumb" href="assets/img/placeholder-mobil.svg"
               data-alt="Toyota Avanza 2022, tampak samping"
               aria-current="true" :aria-current="active === 0 ? 'true' : null"
               @click.prevent="active = 0; src = $el.getAttribute('href'); alt = $el.dataset.alt">
              <img src="assets/img/placeholder-mobil.svg" alt="Lihat foto tampak samping" width="160" height="100" loading="lazy">
            </a>
          </li>
          <li>
            <a class="gallery__thumb" href="assets/img/placeholder-mobil.svg"
               data-alt="Toyota Avanza 2022, tampak depan"
               :aria-current="active === 1 ? 'true' : null"
               @click.prevent="active = 1; src = $el.getAttribute('href'); alt = $el.dataset.alt">
              <img src="assets/img/placeholder-mobil.svg" alt="Lihat foto tampak depan" width="160" height="100" loading="lazy">
            </a>
          </li>
          <li>
            <a class="gallery__thumb" href="assets/img/placeholder-mobil.svg"
               data-alt="Toyota Avanza 2022, kabin dan kursi baris kedua"
               :aria-current="active === 2 ? 'true' : null"
               @click.prevent="active = 2; src = $el.getAttribute('href'); alt = $el.dataset.alt">
              <img src="assets/img/placeholder-mobil.svg" alt="Lihat foto kabin" width="160" height="100" loading="lazy">
            </a>
          </li>
          <li>
            <a class="gallery__thumb" href="assets/img/placeholder-mobil.svg"
               data-alt="Toyota Avanza 2022, bagasi dengan kursi baris ketiga dilipat"
               :aria-current="active === 3 ? 'true' : null"
               @click.prevent="active = 3; src = $el.getAttribute('href'); alt = $el.dataset.alt">
              <img src="assets/img/placeholder-mobil.svg" alt="Lihat foto bagasi" width="160" height="100" loading="lazy">
            </a>
          </li>
          {{-- /LOOP --}}
        </ul>
      </section>

      {{-- ================================================================ --}}
      {{-- PANEL SEWA: lanjut ke form booking (GET, tanpa @csrf)            --}}
      {{-- Laravel: action="{{ route('bookings.create') }}"                 --}}
      {{-- ================================================================ --}}
      <aside class="detail__panel" aria-labelledby="rent-title">
        <form class="rent-panel" method="GET" action="/booking"
              x-data="{ price: 350000, pickup: '2026-11-30', ret: '2026-12-03',
                        get days() { const d = (new Date(this.ret) - new Date(this.pickup)) / 86400000; return d > 0 ? d : 0 },
                        get total() { return 'Rp ' + (this.price * this.days).toLocaleString('id-ID') } }">
          <h2 class="visually-hidden" id="rent-title">Sewa kendaraan ini</h2>

          <!-- @if (session('error')) — dari GET/POST /booking kalau unit sudah
               dipesan orang lain di tanggal itu (cek ulang ketersediaan di server) -->
          <div class="notice notice--warn" role="alert" hidden>
            <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
            <div class="notice__body">
              <p class="notice__title">Tanggal itu sudah tidak tersedia</p>
              {{-- DATA: session('error') --}}
              <p>Toyota Avanza 2022 sudah dipesan di <span class="num">30 Nov – 3 Des 2026</span>. Pilih tanggal lain di kalender, atau <a href="katalog.html?vehicle_type=mobil&amp;capacity=7">lihat unit lain</a>.</p>
            </div>
          </div>
          {{-- @endif --}}
          {{-- DATA: $vehicle->id --}}
          <input type="hidden" name="vehicle_id" value="1">

          <div class="rent-panel__price">
            <p class="eyebrow">Harga sewa</p>
            <p>
              {{-- DATA: $vehicle->price_per_day (format Rupiah) --}}
              <span class="rent-panel__amount num">Rp 350.000</span>
              <span class="rent-panel__unit">/hari</span>
            </p>
          </div>

          <div class="rent-panel__fields">
            <div class="field">
              <label class="field__label" for="pickup_location">Lokasi ambil</label>
              <div class="field__select">
                <select class="field__input" id="pickup_location" name="pickup_location" required>
                  {{-- LOOP: $locations as $location --}}
                  <option value="kantor-telanaipura" selected>Kantor Lajur, Telanaipura</option>
                  <option value="bandara-sultan-thaha">Bandara Sultan Thaha</option>
                  <option value="terminal-alam-barajo">Terminal Alam Barajo</option>
                  {{-- /LOOP --}}
                </select>
              </div>
              {{-- @error('pickup_location') --}}
              <p class="field__error" id="pickup_location-error" hidden>Pilih lokasi pengambilan.</p>
            </div>

            <div class="rent-panel__dates">
              <div class="field">
                <label class="field__label" for="pickup_date">Ambil</label>
                {{-- DATA: min = now()->toDateString(), value = request('pickup_date') --}}
                <input class="field__input" type="date" id="pickup_date" name="pickup_date"
                       min="2026-11-29" value="2026-11-30" x-model="pickup" required>
                {{-- @error('pickup_date') --}}
                <p class="field__error" id="pickup_date-error" hidden>Tanggal ambil tidak boleh sebelum hari ini.</p>
              </div>
              <div class="field">
                <label class="field__label" for="return_date">Kembali</label>
                <input class="field__input" type="date" id="return_date" name="return_date"
                       min="2026-11-30" value="2026-12-03" x-model="ret" :min="pickup" required>
                {{-- @error('return_date') --}}
                <p class="field__error" id="return_date-error" hidden>Tanggal kembali harus setelah tanggal ambil.</p>
              </div>
            </div>
          </div>

          {{-- Perkiraan tampilan saja; biaya final dihitung server di halaman pembayaran --}}
          <dl class="rent-panel__summary" aria-live="polite">
            <div class="rent-panel__row">
              <dt><span class="num">Rp 350.000</span> × <span class="num" x-text="days">3</span> hari</dt>
              <dd class="num" x-text="total">Rp 1.050.000</dd>
            </div>
            <div class="rent-panel__row">
              <dt>Deposit saat ambil <span class="rent-panel__note">(dikembalikan)</span></dt>
              {{-- DATA: $vehicle->deposit_amount --}}
              <dd class="num">Rp 500.000</dd>
            </div>
            <div class="rent-panel__row rent-panel__row--total">
              <dt>Perkiraan biaya sewa</dt>
              <dd class="num" x-text="total">Rp 1.050.000</dd>
            </div>
          </dl>

          {{-- DATA: hasil cek ketersediaan server untuk request('pickup_date') s.d. request('return_date') --}}
          <p class="rent-panel__status">
            <span class="badge badge--available">Tersedia</span>
            <span>pada <span class="num">30 Nov – 03 Des 2026</span></span>
          </p>

          <button class="btn btn--primary btn--lg btn--block" type="submit">
            Lanjut isi data
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
          <p class="rent-panel__hint">Belum ada pembayaran di langkah ini. Opsi sopir dan antar dipilih di halaman berikutnya.</p>
          {{-- @guest — route /booking memakai middleware `auth`; tamu diarahkan ke login lalu kembali ke booking --}}
          <p class="rent-panel__hint">Anda akan diminta <a href="login.html">masuk</a> atau <a href="register.html">daftar</a> dulu sebelum mengisi data.</p>
          {{-- @endguest --}}
        </form>
      </aside>

      {{-- ================================================================ --}}
      {{-- INFO: deskripsi, spesifikasi, termasuk                           --}}
      {{-- ================================================================ --}}
      <div class="detail__info">
        <section class="detail__block" aria-labelledby="tentang-title">
          <h2 class="detail__title" id="tentang-title">Tentang kendaraan ini</h2>
          {{-- DATA: $vehicle->description --}}
          <p>Avanza generasi terbaru dengan tiga baris kursi. Muat tujuh orang dewasa untuk perjalanan dalam kota, atau lima orang plus bagasi untuk ke luar kota. AC dua blower, kabin dibersihkan dan disemprot disinfektan setiap selesai sewa.</p>
        </section>

        <section class="detail__block" aria-labelledby="spek-title">
          <h2 class="detail__title" id="spek-title">Spesifikasi</h2>
          <dl class="spec-list">
            <div class="spec-list__item">
              <dt>
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                Transmisi
              </dt>
              {{-- DATA: $vehicle->transmission --}}
              <dd>Manual, 5 percepatan</dd>
            </div>
            <div class="spec-list__item">
              <dt>
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                Kapasitas
              </dt>
              {{-- DATA: $vehicle->capacity --}}
              <dd>7 kursi</dd>
            </div>
            <div class="spec-list__item">
              <dt>
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                Bahan bakar
              </dt>
              {{-- DATA: $vehicle->fuel_type --}}
              <dd>Bensin (Pertalite / Pertamax)</dd>
            </div>
            <div class="spec-list__item">
              <dt>Tahun</dt>
              {{-- DATA: $vehicle->year --}}
              <dd class="num">2022</dd>
            </div>
            <div class="spec-list__item">
              <dt>Mesin</dt>
              {{-- DATA: $vehicle->engine_cc --}}
              <dd><span class="num">1.329</span> cc</dd>
            </div>
            <div class="spec-list__item">
              <dt>Warna</dt>
              {{-- DATA: $vehicle->color --}}
              <dd>Silver metalik</dd>
            </div>
            <div class="spec-list__item">
              <dt>Bagasi</dt>
              {{-- DATA: $vehicle->luggage --}}
              <dd>3 koper sedang (kursi baris 3 dilipat)</dd>
            </div>
            <div class="spec-list__item">
              <dt>Pelat</dt>
              {{-- DATA: $vehicle->plate_number --}}
              <dd class="num">BH 1234 AB</dd>
            </div>
          </dl>
        </section>

        <section class="detail__block" aria-labelledby="termasuk-title">
          <h2 class="detail__title" id="termasuk-title">Yang termasuk dalam harga</h2>
          <div class="includes">
            <div class="includes__group">
              <h3 class="includes__title eyebrow">Termasuk</h3>
              {{-- DATA: $vehicle->inclusions --}}
              <ul class="includes__list" role="list">
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
                  <span>Asuransi kendaraan, risiko sendiri maks. <span class="num">Rp 1.000.000</span></span>
                </li>
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
                  <span>Ban serep, dongkrak, dan segitiga pengaman</span>
                </li>
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
                  <span>Charger USB dan holder HP</span>
                </li>
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
                  <span>Bantuan darurat 24 jam lewat WhatsApp</span>
                </li>
              </ul>
            </div>
            <div class="includes__group">
              <h3 class="includes__title eyebrow">Tidak termasuk</h3>
              <ul class="includes__list includes__list--excluded" role="list">
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                  <span>Bahan bakar</span>
                </li>
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                  <span>Tol, parkir, dan penyeberangan</span>
                </li>
                <li class="includes__item">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                  <span>Sopir (<span class="num">+Rp 150.000/hari</span>, pilih di form booking)</span>
                </li>
              </ul>
            </div>
          </div>
        </section>

        {{-- ============================================================== --}}
        {{-- KALENDER KETERSEDIAAN (tampilan saja, tidak bisa diklik)        --}}
        {{-- Laravel: bangun minggu & hari di controller, status dari tabel bookings --}}
        {{-- ============================================================== --}}
        <section class="detail__block" aria-labelledby="jadwal-title">
          <div class="detail__block-head">
            <h2 class="detail__title" id="jadwal-title">Ketersediaan</h2>
            <nav class="month-nav" aria-label="Pilih bulan">
              {{-- DATA: route('vehicles.show', [$vehicle, 'month' => '2026-11']) --}}
              <a class="month-nav__link" href="detail.html?month=2026-11">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                <span class="visually-hidden">Bulan sebelumnya, November 2026</span>
              </a>
              <a class="month-nav__link" href="detail.html?month=2027-01">
                <span class="visually-hidden">Bulan berikutnya, Januari 2027</span>
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </nav>
          </div>

          <div class="calendar-wrap">
          <table class="calendar">
            {{-- DATA: $month->translatedFormat('F Y') --}}
            <caption class="calendar__caption">Desember <span class="num">2026</span></caption>
            <thead>
              <tr>
                <th scope="col"><abbr title="Senin">Sen</abbr></th>
                <th scope="col"><abbr title="Selasa">Sel</abbr></th>
                <th scope="col"><abbr title="Rabu">Rab</abbr></th>
                <th scope="col"><abbr title="Kamis">Kam</abbr></th>
                <th scope="col"><abbr title="Jumat">Jum</abbr></th>
                <th scope="col"><abbr title="Sabtu">Sab</abbr></th>
                <th scope="col"><abbr title="Minggu">Min</abbr></th>
              </tr>
            </thead>
            <tbody>
              {{-- LOOP: $weeks as $week --}}
              {{-- LOOP: $week as $day -> class --outside / --booked / --selected sesuai $day->status --}}
              <tr>
                <td class="calendar__day calendar__day--outside calendar__day--selected"><span class="calendar__date num">30</span><span class="visually-hidden">, November, pilihan Anda</span></td>
                <td class="calendar__day calendar__day--selected"><span class="calendar__date num">1</span><span class="visually-hidden">, pilihan Anda</span></td>
                <td class="calendar__day calendar__day--selected"><span class="calendar__date num">2</span><span class="visually-hidden">, pilihan Anda</span></td>
                <td class="calendar__day calendar__day--selected"><span class="calendar__date num">3</span><span class="visually-hidden">, pilihan Anda</span></td>
                <td class="calendar__day"><span class="calendar__date num">4</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">5</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">6</span><span class="visually-hidden">, disewa</span></td>
              </tr>
              <tr>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">7</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day"><span class="calendar__date num">8</span></td>
                <td class="calendar__day"><span class="calendar__date num">9</span></td>
                <td class="calendar__day"><span class="calendar__date num">10</span></td>
                <td class="calendar__day"><span class="calendar__date num">11</span></td>
                <td class="calendar__day"><span class="calendar__date num">12</span></td>
                <td class="calendar__day"><span class="calendar__date num">13</span></td>
              </tr>
              <tr>
                <td class="calendar__day"><span class="calendar__date num">14</span></td>
                <td class="calendar__day"><span class="calendar__date num">15</span></td>
                <td class="calendar__day"><span class="calendar__date num">16</span></td>
                <td class="calendar__day"><span class="calendar__date num">17</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">18</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">19</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">20</span><span class="visually-hidden">, disewa</span></td>
              </tr>
              <tr>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">21</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day"><span class="calendar__date num">22</span></td>
                <td class="calendar__day"><span class="calendar__date num">23</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">24</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">25</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">26</span><span class="visually-hidden">, disewa</span></td>
                <td class="calendar__day calendar__day--booked"><span class="calendar__date num">27</span><span class="visually-hidden">, disewa</span></td>
              </tr>
              <tr>
                <td class="calendar__day"><span class="calendar__date num">28</span></td>
                <td class="calendar__day"><span class="calendar__date num">29</span></td>
                <td class="calendar__day"><span class="calendar__date num">30</span></td>
                <td class="calendar__day"><span class="calendar__date num">31</span></td>
                <td class="calendar__day calendar__day--outside"><span class="calendar__date num">1</span><span class="visually-hidden">, Januari</span></td>
                <td class="calendar__day calendar__day--outside"><span class="calendar__date num">2</span><span class="visually-hidden">, Januari</span></td>
                <td class="calendar__day calendar__day--outside"><span class="calendar__date num">3</span><span class="visually-hidden">, Januari</span></td>
              </tr>
              {{-- /LOOP --}}
              {{-- /LOOP --}}
            </tbody>
          </table>
          </div>

          <ul class="calendar-legend" role="list">
            <li class="calendar-legend__item"><span class="calendar-legend__swatch" aria-hidden="true"></span>Tersedia</li>
            <li class="calendar-legend__item"><span class="calendar-legend__swatch calendar-legend__swatch--booked" aria-hidden="true"></span>Sudah disewa</li>
            <li class="calendar-legend__item"><span class="calendar-legend__swatch calendar-legend__swatch--selected" aria-hidden="true"></span>Tanggal pilihan Anda</li>
          </ul>
        </section>
      </div>
    </div>

    {{-- ================================================================== --}}
    {{-- KENDARAAN SERUPA                                                   --}}
    {{-- ================================================================== --}}
    <section class="section section--sunken" aria-labelledby="serupa-title">
      <div class="container">
        <header class="section-head">
          <div>
            <p class="eyebrow">Sama-sama 7 kursi</p>
            <h2 id="serupa-title">Kendaraan serupa</h2>
          </div>
          <a class="btn btn--ghost" href="katalog.html?vehicle_type=mobil&amp;capacity=7">
            Lihat semua
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </header>

        <div class="vehicle-grid">
          {{-- LOOP: $similarVehicles as $vehicle --}}
          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Mitsubishi Xpander 2023" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Mitsubishi Xpander 2023</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 400.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Toyota Innova Reborn 2021" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Toyota Innova Reborn 2021</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Solar
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 550.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Daihatsu Sigra 2022" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Daihatsu Sigra 2022</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Manual
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 275.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}
          {{-- /LOOP --}}
        </div>
      </div>
    </section>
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
