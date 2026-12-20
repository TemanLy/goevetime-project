<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Pemesanan · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Isi data penyewa, jadwal, dan unggah KTP serta SIM untuk memesan kendaraan di Lajur.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/booking.css">

  {{-- app.js dimuat sebelum Alpine (keduanya defer) --}}
  <script defer src="js/app.js"></script>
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
          <li class="progress-steps__item progress-steps__item--current" aria-current="step">
            <span class="progress-steps__num num" aria-hidden="true">2</span>
            <span class="progress-steps__label">Data penyewa</span>
          </li>
          <li class="progress-steps__item">
            <span class="progress-steps__num num" aria-hidden="true">3</span>
            <span class="progress-steps__label">Pembayaran</span>
          </li>
          <li class="progress-steps__item">
            <span class="progress-steps__num num" aria-hidden="true">4</span>
            <span class="progress-steps__label">Konfirmasi</span>
          </li>
        </ol>
        <h1 class="page-head__title">Data pemesanan</h1>
        <p class="page-head__lead">Lengkapi jadwal dan data penyewa. Unit ditahan untuk Anda selama <span class="num">2 jam</span> setelah form ini dikirim.</p>
      </div>
    </header>

    {{-- Nilai awal dari GET detail -> booking. Laravel: bookingForm(@js($bookingDefaults)) --}}
    <div class="container booking"
         x-data="bookingForm({ price: 350000, driverFee: 150000, deliveryFee: 50000, pickup: '2026-11-30', ret: '2026-12-03', time: '09:00', locationName: 'Kantor Lajur, Telanaipura' })">

      {{-- ================================================================ --}}
      {{-- FORM BOOKING                                                     --}}
      {{-- Laravel: action="{{ route('bookings.store') }}", value dari old() --}}
      {{-- ================================================================ --}}
      <form class="booking__form" id="booking-form" method="POST" action="/booking" enctype="multipart/form-data">
        {{-- @csrf --}}
        {{-- DATA: $vehicle->id --}}
        <input type="hidden" name="vehicle_id" value="1">

        <!-- @if ($errors->any())
             Ringkasan error di atas form panjang. Tiap item = link ke isian
             bermasalah (#id isian sama dengan name). Pesan per isian tetap
             tampil di bawah isian masing-masing (.field__error). -->
        <div class="notice notice--warn" id="error-summary" role="alert" hidden>
          <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
          <div class="notice__body">
            {{-- DATA: $errors->count() --}}
            <p class="notice__title">Ada <span class="num">2</span> isian yang perlu diperbaiki</p>
            <ul class="notice__list" role="list">
              <!-- @foreach ($errors->keys() as $field)
                   <li><a href="#{{ $field }}">{{ $errors->first($field) }}</a></li> -->
              <li><a href="#id_card_number">NIK harus 16 digit angka.</a></li>
              <li><a href="#id_card_image">Foto KTP wajib diunggah.</a></li>
              {{-- @endforeach --}}
            </ul>
          </div>
        </div>
        {{-- @endif --}}

        <!-- Route booking memakai middleware `auth`: tamu diarahkan ke login dulu,
             lalu kembali ke sini lewat redirect()->intended() -->
        <p class="booking__account">
          {{-- DATA: auth()->user()->name --}}
          Memesan sebagai <strong>Rizky Pratama</strong>. Data penyewa di bawah diambil dari akun Anda; ubah kalau perlu.
        </p>

        {{-- ---- 01 Jadwal ------------------------------------------------ --}}
        <section class="form-section" aria-labelledby="sec-jadwal">
          <header class="form-section__head">
            <span class="form-section__num num" aria-hidden="true">01</span>
            <h2 class="form-section__title" id="sec-jadwal">Jadwal sewa</h2>
            <p class="form-section__desc">Sewa dihitung per <span class="num">24 jam</span> sejak jam ambil.</p>
          </header>

          <div class="form-grid">
            <div class="field form-grid__full">
              <label class="field__label" for="pickup_location">Lokasi ambil / kantor layanan <span class="field__required" aria-hidden="true">*</span></label>
              <div class="field__select">
                <select class="field__input" id="pickup_location" name="pickup_location" required
                        @change="locationName = $event.target.selectedOptions[0].text">
                  {{-- LOOP: $locations as $location --}}
                  {{-- DATA: selected kalau = old('pickup_location', request('pickup_location')) --}}
                  <option value="kantor-telanaipura" selected>Kantor Lajur, Telanaipura</option>
                  <option value="bandara-sultan-thaha">Bandara Sultan Thaha</option>
                  <option value="terminal-alam-barajo">Terminal Alam Barajo</option>
                  {{-- /LOOP --}}
                </select>
              </div>
              {{-- @error('pickup_location') --}}
              <p class="field__error" id="pickup_location-error" hidden>Pilih lokasi pengambilan.</p>
            </div>

            <div class="field">
              <label class="field__label" for="pickup_date">Tanggal ambil <span class="field__required" aria-hidden="true">*</span></label>
              {{-- DATA: min = now()->toDateString(), value = old('pickup_date', request('pickup_date')) --}}
              <input class="field__input" type="date" id="pickup_date" name="pickup_date"
                     min="2026-11-29" value="2026-11-30" x-model="pickup" required>
              {{-- @error('pickup_date') --}}
              <p class="field__error" id="pickup_date-error" hidden>Tanggal ambil tidak boleh sebelum hari ini.</p>
            </div>

            <div class="field">
              <label class="field__label" for="pickup_time">Jam ambil <span class="field__required" aria-hidden="true">*</span></label>
              <div class="field__select">
                <select class="field__input num" id="pickup_time" name="pickup_time" x-model="time" required>
                  {{-- Mengikuti jam operasional: 07.00–21.00 --}}
                  <option value="07:00">07.00</option>
                  <option value="08:00">08.00</option>
                  <option value="09:00" selected>09.00</option>
                  <option value="10:00">10.00</option>
                  <option value="11:00">11.00</option>
                  <option value="12:00">12.00</option>
                  <option value="13:00">13.00</option>
                  <option value="14:00">14.00</option>
                  <option value="15:00">15.00</option>
                  <option value="16:00">16.00</option>
                  <option value="17:00">17.00</option>
                  <option value="18:00">18.00</option>
                  <option value="19:00">19.00</option>
                  <option value="20:00">20.00</option>
                  <option value="21:00">21.00</option>
                </select>
              </div>
              {{-- @error('pickup_time') --}}
              <p class="field__error" id="pickup_time-error" hidden>Pilih jam ambil.</p>
            </div>

            <div class="field">
              <label class="field__label" for="return_date">Tanggal kembali <span class="field__required" aria-hidden="true">*</span></label>
              <input class="field__input" type="date" id="return_date" name="return_date"
                     min="2026-11-30" value="2026-12-03" x-model="ret" :min="pickup"
                     aria-describedby="return_date-hint" required>
              <p class="field__hint" id="return_date-hint">Kembalikan paling lambat di jam yang sama dengan jam ambil.</p>
              {{-- @error('return_date') --}}
              <p class="field__error" id="return_date-error" hidden>Tanggal kembali harus setelah tanggal ambil.</p>
            </div>
          </div>
        </section>

        {{-- ---- 02 Serah terima & tambahan ---------------------------------- --}}
        <section class="form-section" aria-labelledby="sec-serah">
          <header class="form-section__head">
            <span class="form-section__num num" aria-hidden="true">02</span>
            <h2 class="form-section__title" id="sec-serah">Serah terima &amp; tambahan</h2>
            <p class="form-section__desc">Pilih cara menerima kendaraan dan apakah perlu sopir.</p>
          </header>

          <fieldset class="fieldset">
            <legend class="field__label fieldset__legend">Cara menerima kendaraan <span class="field__required" aria-hidden="true">*</span></legend>
            <div class="choice-group">
              <label class="choice">
                <input class="check__input" type="radio" name="delivery_option" value="pickup" x-model="delivery" checked>
                <span class="choice__body">
                  <span class="choice__title">Ambil sendiri</span>
                  <span class="choice__meta">Di lokasi yang dipilih di atas</span>
                  <span class="choice__price num">Gratis</span>
                </span>
              </label>
              <label class="choice">
                <input class="check__input" type="radio" name="delivery_option" value="delivery" x-model="delivery">
                <span class="choice__body">
                  <span class="choice__title">Antar ke alamat</span>
                  <span class="choice__meta">Dalam Kota Jambi, diantar sesuai jam ambil</span>
                  {{-- DATA: config('lajur.delivery_fee') --}}
                  <span class="choice__price num">+Rp 50.000</span>
                </span>
              </label>
            </div>
            {{-- @error('delivery_option') --}}
            <p class="field__error" id="delivery_option-error" hidden>Pilih cara menerima kendaraan.</p>
          </fieldset>

          {{-- Tanpa JS selalu tampil; dengan Alpine hanya saat "Antar ke alamat" dipilih --}}
          <div class="field" x-show="delivery === 'delivery'">
            <label class="field__label" for="delivery_address">Alamat antar</label>
            <textarea class="field__input field__input--textarea" id="delivery_address" name="delivery_address"
                      placeholder="Contoh: Hotel Aston Jambi, Jl. Sultan Agung No. 99" aria-describedby="delivery_address-hint"
                      :required="delivery === 'delivery'"></textarea>
            <p class="field__hint" id="delivery_address-hint">Wajib diisi kalau memilih antar ke alamat.</p>
            {{-- @error('delivery_address') --}}
            <p class="field__error" id="delivery_address-error" hidden>Alamat antar wajib diisi.</p>
          </div>

          <fieldset class="fieldset">
            <legend class="field__label fieldset__legend">Tambahan</legend>
            <label class="choice">
              <input class="check__input" type="checkbox" name="with_driver" value="1" x-model="withDriver">
              <span class="choice__body">
                <span class="choice__title">Pakai sopir</span>
                <span class="choice__meta">Sopir berpengalaman, maks. 12 jam per hari. Tanpa deposit dan tanpa SIM penyewa.</span>
                {{-- DATA: config('lajur.driver_fee') --}}
                <span class="choice__price num">+Rp 150.000/hari</span>
              </span>
            </label>
          </fieldset>
        </section>

        {{-- ---- 03 Data penyewa --------------------------------------------- --}}
        <section class="form-section" aria-labelledby="sec-penyewa">
          <header class="form-section__head">
            <span class="form-section__num num" aria-hidden="true">03</span>
            <h2 class="form-section__title" id="sec-penyewa">Data penyewa</h2>
            <p class="form-section__desc">Harus sama dengan KTP. Kode booking dikirim ke nomor WhatsApp dan email ini.</p>
          </header>

          <div class="form-grid">
            <div class="field">
              <label class="field__label" for="customer_name">Nama lengkap <span class="field__required" aria-hidden="true">*</span></label>
              {{-- DATA: old('customer_name', auth()->user()->name) --}}
              <input class="field__input" type="text" id="customer_name" name="customer_name"
                     autocomplete="name" placeholder="Sesuai KTP" value="Rizky Pratama" required>
              {{-- @error('customer_name') --}}
              <p class="field__error" id="customer_name-error" hidden>Nama lengkap wajib diisi.</p>
            </div>

            <div class="field">
              <label class="field__label" for="id_card_number">NIK <span class="field__required" aria-hidden="true">*</span></label>
              <input class="field__input num" type="text" id="id_card_number" name="id_card_number"
                     inputmode="numeric" pattern="[0-9]{16}" maxlength="16" placeholder="16 digit"
                     aria-describedby="id_card_number-hint" required>
              <p class="field__hint" id="id_card_number-hint">16 digit angka, tertera di KTP.</p>
              {{-- @error('id_card_number') --}}
              <p class="field__error" id="id_card_number-error" hidden>NIK harus 16 digit angka.</p>
            </div>

            <div class="field">
              <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required" aria-hidden="true">*</span></label>
              {{-- DATA: old('phone', auth()->user()->phone) --}}
              <input class="field__input" type="tel" id="phone" name="phone"
                     autocomplete="tel" inputmode="tel" placeholder="0812xxxxxxxx" value="081255905678" required>
              {{-- @error('phone') --}}
              <p class="field__error" id="phone-error" hidden>Nomor HP harus diawali 08 dan berisi 10–13 digit.</p>
            </div>

            <div class="field">
              <label class="field__label" for="email">Email <span class="field__required" aria-hidden="true">*</span></label>
              {{-- DATA: old('email', auth()->user()->email) --}}
              <input class="field__input" type="email" id="email" name="email"
                     autocomplete="email" placeholder="nama@contoh.com" value="rizky.p@contoh.com" required>
              {{-- @error('email') --}}
              <p class="field__error" id="email-error" hidden>Format email tidak valid.</p>
            </div>

            <div class="field form-grid__full">
              <label class="field__label" for="customer_address">Alamat domisili <span class="field__required" aria-hidden="true">*</span></label>
              <textarea class="field__input field__input--textarea" id="customer_address" name="customer_address"
                        autocomplete="street-address" aria-describedby="customer_address-hint" required></textarea>
              <p class="field__hint" id="customer_address-hint">Sewa mobil lepas kunci hanya untuk domisili Provinsi Jambi.</p>
              {{-- @error('customer_address') --}}
              <p class="field__error" id="customer_address-error" hidden>Alamat domisili wajib diisi.</p>
            </div>
          </div>
        </section>

        {{-- ---- 04 Dokumen -------------------------------------------------- --}}
        <section class="form-section" aria-labelledby="sec-dokumen">
          <header class="form-section__head">
            <span class="form-section__num num" aria-hidden="true">04</span>
            <h2 class="form-section__title" id="sec-dokumen">Dokumen</h2>
            <p class="form-section__desc">Foto jelas, tidak buram, dan seluruh sisi kartu terlihat. Dokumen asli tetap dicek saat serah terima.</p>
          </header>

          <div class="form-grid">
            <div class="field">
              <label class="field__label" for="id_card_image">Foto KTP <span class="field__required" aria-hidden="true">*</span></label>
              <input class="field__input field__input--file" type="file" id="id_card_image" name="id_card_image"
                     accept="image/jpeg,image/png" aria-describedby="id_card_image-hint" required>
              <p class="field__hint" id="id_card_image-hint">JPG atau PNG, maks. <span class="num">2 MB</span>.</p>
              {{-- @error('id_card_image') --}}
              <p class="field__error" id="id_card_image-error" hidden>Foto KTP wajib diunggah.</p>
            </div>

            <div class="field">
              <label class="field__label" for="driver_license_image">
                Foto SIM A
                <span class="field__required" aria-hidden="true" x-show="!withDriver">*</span>
              </label>
              <input class="field__input field__input--file" type="file" id="driver_license_image" name="driver_license_image"
                     accept="image/jpeg,image/png" aria-describedby="driver_license_image-hint"
                     required :required="!withDriver">
              <p class="field__hint" id="driver_license_image-hint">
                <span x-show="!withDriver">JPG atau PNG, maks. <span class="num">2 MB</span>. </span>Tidak perlu kalau memakai sopir.
              </p>
              {{-- @error('driver_license_image') --}}
              <p class="field__error" id="driver_license_image-error" hidden>Foto SIM wajib diunggah untuk sewa lepas kunci.</p>
            </div>
          </div>
        </section>

        {{-- ---- 05 Catatan & persetujuan ------------------------------------ --}}
        <section class="form-section" aria-labelledby="sec-catatan">
          <header class="form-section__head">
            <span class="form-section__num num" aria-hidden="true">05</span>
            <h2 class="form-section__title" id="sec-catatan">Catatan &amp; persetujuan</h2>
          </header>

          <div class="field">
            <label class="field__label" for="notes">Catatan untuk petugas</label>
            <textarea class="field__input field__input--textarea" id="notes" name="notes" maxlength="500"
                      placeholder="Contoh: butuh kursi bayi, atau penerbangan tiba pukul 08.40"></textarea>
            {{-- @error('notes') --}}
            <p class="field__error" id="notes-error" hidden>Catatan maksimal 500 karakter.</p>
          </div>

          <div class="field">
            <label class="check">
              <input class="check__input" type="checkbox" name="agree_terms" value="1" required>
              {{-- .check__text memakai grid: kalimat berisi link dibungkus satu <span> --}}
              <span class="check__text">
                <span>Saya sudah membaca <a href="index.html#syarat">syarat sewa</a> dan menyetujui ketentuan deposit, keterlambatan, dan pembatalan.</span>
              </span>
            </label>
            {{-- @error('agree_terms') --}}
            <p class="field__error" id="agree_terms-error" hidden>Centang persetujuan untuk melanjutkan.</p>
          </div>
        </section>

        {{-- DATA: route('vehicles.show', $vehicle) --}}
        <a class="booking__back" href="detail.html">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
          Kembali ke detail kendaraan
        </a>
      </form>

      {{-- ================================================================ --}}
      {{-- RINGKASAN: tombol submit terhubung ke form lewat form="booking-form" --}}
      {{-- Nilai statis = tampilan tanpa JS; Alpine memperbarui saat form diubah --}}
      {{-- ================================================================ --}}
      <aside class="booking__summary">
        <section class="summary" aria-labelledby="summary-title">
          <h2 class="summary__title" id="summary-title">Ringkasan pesanan</h2>

          <div class="summary__vehicle">
            {{-- DATA: $vehicle->image_url, $vehicle->name --}}
            <img class="summary__thumb" src="assets/img/placeholder-mobil.svg" alt="" width="160" height="100">
            <div>
              {{-- DATA: $vehicle->type, $vehicle->category --}}
              <p class="eyebrow">Mobil · MPV</p>
              {{-- DATA: $vehicle->name, $vehicle->plate_number --}}
              <h3 class="summary__name">Toyota Avanza 2022</h3>
              <p class="summary__plate num">BH 1234 AB</p>
            </div>
          </div>

          <dl class="summary__list">
            <div class="summary__row">
              <dt>Ambil</dt>
              <dd class="num"><span x-text="tanggal(pickup)">Sen, 30 Nov 2026</span> · <span x-text="jam(time)">09.00</span></dd>
            </div>
            <div class="summary__row">
              <dt>Kembali</dt>
              <dd class="num"><span x-text="tanggal(ret)">Kam, 3 Des 2026</span> · <span x-text="jam(time)">09.00</span></dd>
            </div>
            <div class="summary__row">
              <dt>Serah terima</dt>
              <dd x-text="delivery === 'delivery' ? 'Diantar ke alamat' : locationName">Kantor Lajur, Telanaipura</dd>
            </div>
            <div class="summary__row">
              <dt>Durasi</dt>
              <dd class="num"><span x-text="days">3</span> hari</dd>
            </div>
          </dl>

          <dl class="summary__list summary__list--costs" aria-live="polite">
            <div class="summary__row">
              <dt>Sewa <span class="num">Rp 350.000</span> × <span class="num" x-text="days">3</span></dt>
              <dd x-text="rupiah(rentCost)">Rp 1.050.000</dd>
            </div>
            <div class="summary__row">
              <dt>Sopir</dt>
              <dd x-text="withDriver ? rupiah(driverCost) : '—'">—</dd>
            </div>
            <div class="summary__row">
              <dt>Antar ke alamat</dt>
              <dd x-text="delivery === 'delivery' ? rupiah(deliveryCost) : '—'">—</dd>
            </div>
            <div class="summary__row summary__row--total">
              <dt>Perkiraan total</dt>
              <dd x-text="rupiah(total)">Rp 1.050.000</dd>
            </div>
          </dl>

          {{-- DATA: $vehicle->deposit_amount --}}
          <p class="summary__note" x-show="!withDriver">
            Deposit <span class="num">Rp 500.000</span> dibayar tunai saat ambil kendaraan dan dikembalikan setelah kendaraan kembali.
          </p>

          <button class="btn btn--primary btn--lg btn--block" type="submit" form="booking-form">
            Lanjut ke pembayaran
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </button>
          <p class="summary__hint">Biaya final dihitung ulang oleh sistem dan tampil di halaman pembayaran.</p>
        </section>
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
