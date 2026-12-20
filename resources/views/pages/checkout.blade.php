<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Pilih metode pembayaran dan kirim bukti bayar untuk pesanan sewa kendaraan di Lajur.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/checkout.css">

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
          <li class="progress-steps__item progress-steps__item--current" aria-current="step">
            <span class="progress-steps__num num" aria-hidden="true">3</span>
            <span class="progress-steps__label">Pembayaran</span>
          </li>
          <li class="progress-steps__item">
            <span class="progress-steps__num num" aria-hidden="true">4</span>
            <span class="progress-steps__label">Konfirmasi</span>
          </li>
        </ol>
        <h1 class="page-head__title">Pembayaran</h1>
        <div class="page-head__meta">
          <p class="page-head__eyebrow eyebrow">Kode booking</p>
          {{-- DATA: $booking->code --}}
          <p class="checkout__code num">LJR-2611-0042</p>
          {{-- DATA: $booking->status --}}
          <span class="badge badge--pending">Menunggu bayar</span>
        </div>
      </div>
    </header>

    {{-- Laravel: x-data="{ method: @js(old('payment_method', 'bank_transfer')), provider: @js(old('payment_provider', '')), copied: '' }" --}}
    <div class="container checkout" x-data="{ method: 'bank_transfer', provider: '', copied: '' }">

      <div class="checkout__main">
        <!-- @if ($booking->payment_status === 'rejected') — tampil saat penyewa membuka
             checkout lagi setelah bukti ditolak. Batas bayar TIDAK diperpanjang.
             Bukti baru menggantikan yang lama (riwayat tetap disimpan server),
             lalu payment_status kembali ke waiting_verification. -->
        {{-- DATA: label $booking->payment->rejection_reason, $booking->payment->rejection_note --}}
        <div class="notice notice--warn" role="alert" hidden>
          <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
          <div class="notice__body">
            <p class="notice__title">Bukti bayar sebelumnya ditolak: bukti tidak terbaca</p>
            <p>Catatan petugas: “Foto buram, nominal dan tanggal transfer tidak terlihat.”</p>
            <p>Unggah ulang bukti yang jelas di bawah. Kalau sudah transfer, tidak perlu transfer lagi; cukup kirim ulang buktinya.</p>
          </div>
        </div>
        {{-- @endif --}}

        {{-- DATA: $booking->payment_deadline --}}
        <div class="notice notice--pending" role="status">
          <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l2.5 2.5"/></svg>
          <div class="notice__body">
            <p class="notice__title">Bayar sebelum <span class="num">Min, 29 Nov 2026 · 16.20 WIB</span></p>
            <p>Unit ditahan untuk Anda selama <span class="num">2 jam</span>. Lewat dari itu, pesanan otomatis dibatalkan dan kendaraan dilepas ke penyewa lain.</p>
          </div>
        </div>

        {{-- ================================================================ --}}
        {{-- FORM PEMBAYARAN                                                  --}}
        {{-- Laravel: action="{{ route('bookings.payment.store', $booking) }}" --}}
        {{-- ================================================================ --}}
        <form class="checkout__form" id="payment-form" method="POST" action="/booking/LJR-2611-0042/payment" enctype="multipart/form-data">
          {{-- @csrf --}}

          {{-- ---- 01 Metode bayar ------------------------------------------- --}}
          <section class="form-section" aria-labelledby="sec-metode">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">01</span>
              <h2 class="form-section__title" id="sec-metode">Metode bayar</h2>
              <p class="form-section__desc">Semua metode dicek manual oleh petugas, biasanya kurang dari <span class="num">15 menit</span> di jam operasional.</p>
            </header>

            <fieldset class="fieldset">
              <legend class="visually-hidden">Pilih metode bayar</legend>
              <div class="choice-group choice-group--3">
                <label class="choice">
                  <input class="check__input" type="radio" name="payment_method" value="bank_transfer" x-model="method" @change="provider = ''" checked>
                  <span class="choice__body">
                    <span class="choice__title">
                      <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10l9-6 9 6M5 10v8M10 10v8M14 10v8M19 10v8M3 20h18"/></svg>
                      Transfer bank
                    </span>
                    <span class="choice__meta">BCA, Mandiri, BRI</span>
                  </span>
                </label>
                <label class="choice">
                  <input class="check__input" type="radio" name="payment_method" value="qris" x-model="method" @change="provider = ''">
                  <span class="choice__body">
                    <span class="choice__title">
                      <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 18h2v2h-2zM14 18h2M18 14h2"/></svg>
                      QRIS
                    </span>
                    <span class="choice__meta">Semua aplikasi bank &amp; e-wallet</span>
                  </span>
                </label>
                <label class="choice">
                  <input class="check__input" type="radio" name="payment_method" value="ewallet" x-model="method" @change="provider = ''">
                  <span class="choice__body">
                    <span class="choice__title">
                      <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7zM4 7l11-3v3M16 13.5h1"/></svg>
                      E-wallet
                    </span>
                    <span class="choice__meta">GoPay, OVO, DANA</span>
                  </span>
                </label>
              </div>
              {{-- @error('payment_method') --}}
              <p class="field__error" id="payment_method-error" hidden>Pilih metode bayar.</p>
            </fieldset>

            {{-- Instruksi per metode. Tanpa JS ketiganya tampil; dengan Alpine hanya yang dipilih --}}
            {{-- Jumlah transfer = total + kode unik supaya mudah dicocokkan petugas --}}
            <div class="pay-info" x-show="method === 'bank_transfer'">
              <h3 class="pay-info__title">Transfer bank</h3>
              <p>Transfer <strong>tepat</strong> sesuai jumlah di bawah. Tiga digit terakhir adalah kode unik pesanan Anda.</p>
              {{-- DATA: $booking->total_with_unique_code --}}
              <p class="pay-info__amount num">Rp 1.050.<mark class="pay-info__unique">042</mark></p>
              <ul class="pay-info__accounts" role="list">
                {{-- LOOP: config('lajur.bank_accounts') as $account --}}
                <li class="pay-info__account">
                  <div>
                    <p class="eyebrow">BCA</p>
                    <p class="pay-info__number num">055 123 4567</p>
                    <p class="pay-info__holder">a.n. PT Lajur Sewa Nusantara</p>
                  </div>
                  <button class="btn btn--secondary btn--sm" type="button" hidden :hidden="false"
                          @click="navigator.clipboard.writeText('0551234567'); copied = 'bca'">
                    <span x-text="copied === 'bca' ? 'Tersalin' : 'Salin'">Salin</span>
                    <span class="visually-hidden">nomor rekening BCA</span>
                  </button>
                </li>
                <li class="pay-info__account">
                  <div>
                    <p class="eyebrow">Mandiri</p>
                    <p class="pay-info__number num">110 001 234 5678</p>
                    <p class="pay-info__holder">a.n. PT Lajur Sewa Nusantara</p>
                  </div>
                  <button class="btn btn--secondary btn--sm" type="button" hidden :hidden="false"
                          @click="navigator.clipboard.writeText('1100012345678'); copied = 'mandiri'">
                    <span x-text="copied === 'mandiri' ? 'Tersalin' : 'Salin'">Salin</span>
                    <span class="visually-hidden">nomor rekening Mandiri</span>
                  </button>
                </li>
                <li class="pay-info__account">
                  <div>
                    <p class="eyebrow">BRI</p>
                    <p class="pay-info__number num">0345 01 000123 30 1</p>
                    <p class="pay-info__holder">a.n. PT Lajur Sewa Nusantara</p>
                  </div>
                  <button class="btn btn--secondary btn--sm" type="button" hidden :hidden="false"
                          @click="navigator.clipboard.writeText('034501000123301'); copied = 'bri'">
                    <span x-text="copied === 'bri' ? 'Tersalin' : 'Salin'">Salin</span>
                    <span class="visually-hidden">nomor rekening BRI</span>
                  </button>
                </li>
                {{-- /LOOP --}}
              </ul>
            </div>

            <div class="pay-info pay-info--qris" x-show="method === 'qris'">
              <h3 class="pay-info__title">QRIS</h3>
              {{-- DATA: $booking->qris_image_url --}}
              <img class="pay-info__qr" src="assets/img/placeholder-qris.svg" alt="Kode QRIS untuk membayar pesanan LJR-2611-0042" width="200" height="200">
              <ol class="pay-info__steps">
                <li>Buka aplikasi m-banking atau e-wallet, pilih <strong>Bayar / Scan QR</strong>.</li>
                <li>Pindai kode di samping. Nama merchant: <strong>Lajur Sewa Jambi</strong>.</li>
                <li>Masukkan jumlah <span class="num">Rp 1.050.042</span>, lalu simpan tangkapan layar bukti bayar.</li>
              </ol>
            </div>

            <div class="pay-info" x-show="method === 'ewallet'">
              <h3 class="pay-info__title">E-wallet</h3>
              <p>Kirim ke nomor di bawah lewat GoPay, OVO, atau DANA sebesar <span class="num">Rp 1.050.042</span>.</p>
              <ul class="pay-info__accounts" role="list">
                <li class="pay-info__account">
                  <div>
                    <p class="eyebrow">GoPay · OVO · DANA</p>
                    {{-- DATA: config('lajur.ewallet_number') --}}
                    <p class="pay-info__number num">0812 7400 1234</p>
                    <p class="pay-info__holder">a.n. Lajur Sewa Jambi</p>
                  </div>
                  <button class="btn btn--secondary btn--sm" type="button" hidden :hidden="false"
                          @click="navigator.clipboard.writeText('081274001234'); copied = 'ewallet'">
                    <span x-text="copied === 'ewallet' ? 'Tersalin' : 'Salin'">Salin</span>
                    <span class="visually-hidden">nomor e-wallet</span>
                  </button>
                </li>
              </ul>
            </div>
          </section>

          {{-- ---- 02 Bukti bayar -------------------------------------------- --}}
          <section class="form-section" aria-labelledby="sec-bukti">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">02</span>
              <h2 class="form-section__title" id="sec-bukti">Bukti bayar</h2>
              <p class="form-section__desc">Unggah setelah transfer berhasil. Bisa juga diunggah nanti dari halaman Pesanan saya.</p>
            </header>

            <div class="form-grid">
              <!-- Bank tujuan / e-wallet yang dipakai -> payments.provider.
                   Server: required_unless:payment_method,qris dan harus cocok dengan
                   metode (bank_transfer: bca|mandiri|bri, ewallet: gopay|ovo|dana).
                   Dengan Alpine: tersembunyi + nonaktif untuk QRIS, dan grup yang
                   tidak sesuai metode dinonaktifkan. Tanpa JS: semua pilihan tampil. -->
              <div class="field form-grid__full" x-show="method !== 'qris'">
                <label class="field__label" for="payment_provider">
                  <span x-text="method === 'ewallet' ? 'E-wallet yang dipakai' : 'Rekening tujuan'">Rekening tujuan / e-wallet yang dipakai</span>
                  <span class="field__required" aria-hidden="true">*</span>
                </label>
                <div class="field__select">
                  <select class="field__input" id="payment_provider" name="payment_provider"
                          aria-describedby="payment_provider-hint" x-model="provider"
                          :required="method !== 'qris'" :disabled="method === 'qris'">
                    {{-- DATA: selected kalau = old('payment_provider') --}}
                    <option value="" selected disabled>Pilih salah satu</option>
                    {{-- LOOP: config('lajur.bank_accounts') as $account --}}
                    <optgroup label="Transfer bank" :disabled="method !== 'bank_transfer'">
                      <option value="bca">BCA · 055 123 4567</option>
                      <option value="mandiri">Mandiri · 110 001 234 5678</option>
                      <option value="bri">BRI · 0345 01 000123 30 1</option>
                    </optgroup>
                    {{-- /LOOP --}}
                    <optgroup label="E-wallet" :disabled="method !== 'ewallet'">
                      <option value="gopay">GoPay</option>
                      <option value="ovo">OVO</option>
                      <option value="dana">DANA</option>
                    </optgroup>
                  </select>
                </div>
                <p class="field__hint" id="payment_provider-hint">Supaya petugas langsung mencocokkan ke mutasi yang benar. Tidak perlu diisi untuk QRIS.</p>
                {{-- @error('payment_provider') --}}
                <p class="field__error" id="payment_provider-error" hidden>Pilih rekening tujuan atau e-wallet yang dipakai.</p>
              </div>

              <div class="field">
                <label class="field__label" for="payer_name">Nama pengirim <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input" type="text" id="payer_name" name="payer_name"
                       autocomplete="name" aria-describedby="payer_name-hint" required>
                <p class="field__hint" id="payer_name-hint">Nama pemilik rekening atau akun e-wallet yang dipakai membayar.</p>
                {{-- @error('payer_name') --}}
                <p class="field__error" id="payer_name-error" hidden>Nama pengirim wajib diisi.</p>
              </div>

              <div class="field">
                <label class="field__label" for="payment_proof">Bukti bayar <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input field__input--file" type="file" id="payment_proof" name="payment_proof"
                       accept="image/jpeg,image/png,application/pdf" aria-describedby="payment_proof-hint" required>
                <p class="field__hint" id="payment_proof-hint">Tangkapan layar atau PDF, maks. <span class="num">2 MB</span>.</p>
                {{-- @error('payment_proof') --}}
                <p class="field__error" id="payment_proof-error" hidden>Bukti bayar wajib diunggah.</p>
              </div>
            </div>
          </section>

          {{-- ---- 03 Syarat & ketentuan ------------------------------------- --}}
          <section class="form-section" aria-labelledby="sec-syarat">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">03</span>
              <h2 class="form-section__title" id="sec-syarat">Syarat &amp; ketentuan</h2>
            </header>

            {{-- tabindex supaya kotak bergulir bisa di-scroll dengan keyboard --}}
            <div class="terms-box" tabindex="0" role="region" aria-labelledby="sec-syarat">
              <ol class="terms-box__list">
                <li><strong>Konfirmasi.</strong> Pesanan berstatus <em>Dibayar</em> setelah petugas mencocokkan bukti bayar. Kode booking dan tiket dikirim lewat WhatsApp dan email.</li>
                <li><strong>Pembatalan.</strong> Pembatalan sampai <span class="num">H-1</span> sebelum jam ambil: dana kembali <span class="num">100%</span>. Kurang dari <span class="num">24 jam</span>: dipotong <span class="num">50%</span>. Tidak datang tanpa kabar: tidak ada pengembalian.</li>
                <li><strong>Pengembalian dana.</strong> Diproses ke rekening pengirim dalam <span class="num">3 hari kerja</span>. Kode unik tidak ikut dikembalikan.</li>
                <li><strong>Perubahan jadwal.</strong> Bisa sekali tanpa biaya sampai <span class="num">H-1</span>, selama unit tersedia di tanggal baru. Selisih harga dibayar atau dikembalikan.</li>
                <li><strong>Deposit.</strong> Dibayar tunai saat serah terima (kecuali sewa dengan sopir) dan dikembalikan setelah kendaraan diperiksa, dikurangi denda kalau ada.</li>
                <li><strong>Keterlambatan.</strong> <span class="num">Rp 50.000/jam</span> untuk mobil dan <span class="num">Rp 10.000/jam</span> untuk motor. Lebih dari <span class="num">6 jam</span> dihitung satu hari penuh.</li>
                <li><strong>Kerusakan.</strong> Kerusakan karena kelalaian penyewa ditanggung penyewa sampai risiko sendiri asuransi <span class="num">Rp 1.000.000</span> per kejadian.</li>
              </ol>
            </div>

            <div class="field">
              <label class="check">
                <input class="check__input" type="checkbox" name="agree_terms" value="1" required>
                <span class="check__text">
                  <span>Saya setuju dengan syarat &amp; ketentuan pembayaran, pembatalan, dan pengembalian dana di atas.</span>
                </span>
              </label>
              {{-- @error('agree_terms') --}}
              <p class="field__error" id="agree_terms-error" hidden>Centang persetujuan untuk melanjutkan.</p>
            </div>
          </section>
        </form>
      </div>

      {{-- ================================================================ --}}
      {{-- RINGKASAN: angka final dari server, bukan perkiraan              --}}
      {{-- ================================================================ --}}
      <aside class="checkout__summary">
        <section class="summary" aria-labelledby="summary-title">
          <h2 class="summary__title" id="summary-title">Rincian biaya</h2>

          <div class="summary__vehicle">
            {{-- DATA: $booking->vehicle->image_url --}}
            <img class="summary__thumb" src="assets/img/placeholder-mobil.svg" alt="" width="160" height="100">
            <div>
              <p class="eyebrow">Mobil · MPV</p>
              {{-- DATA: $booking->vehicle->name, $booking->vehicle->plate_number --}}
              <h3 class="summary__name">Toyota Avanza 2022</h3>
              <p class="summary__plate num">BH 1234 AB</p>
            </div>
          </div>

          <dl class="summary__list">
            <div class="summary__row">
              <dt>Ambil</dt>
              {{-- DATA: $booking->pickup_date, $booking->pickup_time --}}
              <dd class="num">Sen, 30 Nov 2026 · 09.00</dd>
            </div>
            <div class="summary__row">
              <dt>Kembali</dt>
              {{-- DATA: $booking->return_date --}}
              <dd class="num">Kam, 3 Des 2026 · 09.00</dd>
            </div>
            <div class="summary__row">
              <dt>Serah terima</dt>
              {{-- DATA: $booking->delivery_option === 'delivery' ? 'Diantar ke alamat' : $booking->location->name --}}
              <dd>Kantor Lajur, Telanaipura</dd>
            </div>
            <div class="summary__row">
              <dt>Penyewa</dt>
              {{-- DATA: $booking->customer_name --}}
              <dd>Rizky Pratama</dd>
            </div>
          </dl>

          <dl class="summary__list summary__list--costs">
            <div class="summary__row">
              {{-- DATA: $booking->price_per_day, $booking->duration_days --}}
              <dt>Sewa <span class="num">Rp 350.000</span> × <span class="num">3</span></dt>
              <dd>Rp 1.050.000</dd>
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
              <dd>Rp 42</dd>
            </div>
            <div class="summary__row summary__row--total">
              <dt>Total bayar</dt>
              {{-- DATA: $booking->total_with_unique_code (format Rupiah) --}}
              <dd>Rp 1.050.042</dd>
            </div>
          </dl>

          {{-- DATA: tampil kalau !$booking->with_driver --}}
          <p class="summary__note">
            Deposit <span class="num">Rp 500.000</span> tidak termasuk di sini. Dibayar tunai saat ambil kendaraan dan dikembalikan setelah kendaraan kembali.
          </p>

          <button class="btn btn--primary btn--lg btn--block" type="submit" form="payment-form">
            Kirim bukti bayar
          </button>
          {{-- DATA: route('bookings.index') --}}
          <a class="btn btn--ghost btn--block" href="pesanan.html">Bayar nanti</a>
          <p class="summary__hint">Pesanan tetap tersimpan di Pesanan saya sampai batas waktu bayar.</p>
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
