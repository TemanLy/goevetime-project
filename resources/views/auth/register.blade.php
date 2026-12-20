<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Buat akun Lajur untuk menyimpan tiket, riwayat sewa, dan data penyewa.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/auth.css">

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
          <a class="btn btn--secondary btn--sm" href="register.html" aria-current="page">Daftar</a>
        </div>
        {{-- @endguest --}}
      </nav>
    </div>
  </header>
  {{-- /PARTIAL --}}

  <main id="konten" class="auth">
    <div class="container auth__inner">

      {{-- ================================================================ --}}
      {{-- FORM DAFTAR                                                      --}}
      {{-- ================================================================ --}}
      <section class="auth__card" aria-labelledby="auth-title">
        <header class="auth__head">
          <p class="eyebrow">Akun penyewa</p>
          <h1 class="auth__title" id="auth-title">Daftar</h1>
          <p class="auth__lead">Cukup sekali. KTP dan SIM tetap diunggah saat booking, bukan sekarang.</p>
        </header>

        {{-- Laravel: action="{{ route('register') }}", value dari old() --}}
        <form class="auth__form" method="POST" action="/register">
          {{-- @csrf --}}

          <div class="field">
            <label class="field__label" for="name">Nama lengkap <span class="field__required" aria-hidden="true">*</span></label>
            <input class="field__input" type="text" id="name" name="name"
                   autocomplete="name" placeholder="Sesuai KTP" required autofocus>
            {{-- @error('name') --}}
            <p class="field__error" id="name-error" hidden>Nama lengkap wajib diisi.</p>
          </div>

          <div class="field">
            <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required" aria-hidden="true">*</span></label>
            <input class="field__input" type="tel" id="phone" name="phone"
                   autocomplete="tel" inputmode="tel" placeholder="0812xxxxxxxx"
                   aria-describedby="phone-hint" required>
            <p class="field__hint" id="phone-hint">Tiket dan pengingat jadwal dikirim ke nomor ini.</p>
            {{-- @error('phone') --}}
            <p class="field__error" id="phone-error" hidden>Nomor HP harus diawali 08 dan berisi 10–13 digit.</p>
          </div>

          <div class="field">
            <label class="field__label" for="email">Email <span class="field__required" aria-hidden="true">*</span></label>
            <input class="field__input" type="email" id="email" name="email"
                   autocomplete="email" placeholder="nama@contoh.com" required>
            {{-- @error('email') --}}
            <p class="field__error" id="email-error" hidden>Email sudah terdaftar. Coba masuk.</p>
          </div>

          <div class="field" x-data="{ show: false }">
            <label class="field__label" for="password">Password <span class="field__required" aria-hidden="true">*</span></label>
            <div class="field__group">
              <input class="field__input" type="password" id="password" name="password"
                     autocomplete="new-password" minlength="8" aria-describedby="password-hint"
                     required :type="show ? 'text' : 'password'">
              <button class="field__reveal" type="button" hidden :hidden="false"
                      :aria-pressed="show.toString()" aria-controls="password" @click="show = !show">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                <span class="visually-hidden">password</span>
              </button>
            </div>
            <p class="field__hint" id="password-hint">Minimal <span class="num">8</span> karakter, campur huruf dan angka.</p>
            {{-- @error('password') --}}
            <p class="field__error" id="password-error" hidden>Password minimal 8 karakter.</p>
          </div>

          <div class="field" x-data="{ show: false }">
            <label class="field__label" for="password_confirmation">Ulangi password <span class="field__required" aria-hidden="true">*</span></label>
            <div class="field__group">
              <input class="field__input" type="password" id="password_confirmation" name="password_confirmation"
                     autocomplete="new-password" minlength="8" required :type="show ? 'text' : 'password'">
              <button class="field__reveal" type="button" hidden :hidden="false"
                      :aria-pressed="show.toString()" aria-controls="password_confirmation" @click="show = !show">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                <span class="visually-hidden">password</span>
              </button>
            </div>
            {{-- @error('password_confirmation') — Laravel: aturan 'confirmed' di field password --}}
            <p class="field__error" id="password_confirmation-error" hidden>Password tidak sama.</p>
          </div>

          <div class="field">
            <label class="check">
              <input class="check__input" type="checkbox" name="agree_terms" value="1" required>
              <span class="check__text">
                <span>Saya setuju dengan <a href="index.html#syarat">syarat sewa</a> dan data saya dipakai untuk keperluan pemesanan.</span>
              </span>
            </label>
            {{-- @error('agree_terms') --}}
            <p class="field__error" id="agree_terms-error" hidden>Centang persetujuan untuk mendaftar.</p>
          </div>

          <button class="btn btn--primary btn--lg btn--block" type="submit">Buat akun</button>
        </form>
      </section>

      {{-- ================================================================ --}}
      {{-- PANEL SAMPING                                                    --}}
      {{-- ================================================================ --}}
      <aside class="auth__aside" aria-labelledby="aside-title">
        <h2 class="auth__aside-title" id="aside-title">Sudah punya akun?</h2>
        <p>Masuk untuk melihat pesanan dan tiket Anda.</p>
        {{-- Laravel: route('login') --}}
        <a class="btn btn--primary btn--block" href="login.html">Masuk</a>

        <h2 class="auth__aside-title auth__aside-title--sub">Data Anda dipakai untuk</h2>
        <ul class="auth__benefits" role="list">
          <li class="auth__benefit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span>Mengisi form booking otomatis</span>
          </li>
          <li class="auth__benefit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span>Mengirim tiket, pengingat bayar, dan jadwal kembali</span>
          </li>
          <li class="auth__benefit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span>Tidak dibagikan ke pihak lain dan tidak dipakai untuk promosi</span>
          </li>
        </ul>
        <p class="auth__aside-note">Akun dibutuhkan untuk memesan, supaya tiket, pembayaran, dan riwayat sewa tersimpan di satu tempat.</p>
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
