<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Password · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Minta link untuk membuat password baru akun Lajur.">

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
          <a class="btn btn--secondary btn--sm" href="register.html">Daftar</a>
        </div>
        {{-- @endguest --}}
      </nav>
    </div>
  </header>
  {{-- /PARTIAL --}}

  {{-- Laravel: GET /forgot-password -> route('password.request') --}}
  <main id="konten" class="auth">
    <div class="container auth__inner">

      {{-- ================================================================ --}}
      {{-- FORM MINTA LINK RESET                                            --}}
      {{-- ================================================================ --}}
      <section class="auth__card" aria-labelledby="auth-title">
        <header class="auth__head">
          <p class="eyebrow">Akun penyewa</p>
          <h1 class="auth__title" id="auth-title">Lupa password</h1>
          <p class="auth__lead">Masukkan email akun Anda. Kami kirim link untuk membuat password baru.</p>
        </header>

        <!-- @if (session('status'))
             Pesan SAMA untuk email terdaftar maupun tidak, supaya tidak bisa dipakai
             mengecek email siapa yang punya akun. Laravel bawaan membedakan keduanya
             (passwords.user); di controller, kembalikan status ini untuk
             Password::RESET_LINK_SENT dan Password::INVALID_USER. -->
        <div class="notice notice--ok" role="status" hidden>
          <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
          <div class="notice__body">
            <p class="notice__title">Cek email Anda</p>
            {{-- DATA: session('status') --}}
            <p>Kalau email itu terdaftar, link untuk membuat password baru sudah kami kirim. Link berlaku <span class="num">60 menit</span>. Cek juga folder spam.</p>
          </div>
        </div>
        {{-- @endif --}}

        {{-- Laravel: action="{{ route('password.email') }}" --}}
        <form class="auth__form" method="POST" action="/forgot-password">
          {{-- @csrf --}}

          <div class="field">
            <label class="field__label" for="email">Email <span class="field__required" aria-hidden="true">*</span></label>
            {{-- DATA: value = old('email') --}}
            <input class="field__input" type="email" id="email" name="email"
                   autocomplete="email" placeholder="nama@contoh.com" required autofocus>
            {{-- @error('email') — format salah, atau terlalu sering (passwords.throttled) --}}
            <p class="field__error" id="email-error" hidden>Tunggu <span class="num">60</span> detik sebelum meminta link lagi.</p>
          </div>

          <button class="btn btn--primary btn--lg btn--block" type="submit">Kirim link reset</button>
        </form>

        {{-- Laravel: route('login') --}}
        <a class="auth__small-link auth__back" href="login.html">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
          Kembali ke halaman masuk
        </a>
      </section>

      {{-- ================================================================ --}}
      {{-- PANEL SAMPING                                                    --}}
      {{-- ================================================================ --}}
      <aside class="auth__aside" aria-labelledby="aside-title">
        <h2 class="auth__aside-title" id="aside-title">Tidak bisa membuka email?</h2>
        <p>Hubungi petugas lewat WhatsApp. Sebutkan nama dan nomor HP yang terdaftar di akun.</p>
        <ul class="auth__benefits" role="list">
          <li class="auth__benefit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span>Petugas mencocokkan identitas Anda dengan KTP</span>
          </li>
          <li class="auth__benefit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span>Email akun bisa diganti setelah identitas cocok</span>
          </li>
          <li class="auth__benefit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
            <span>Petugas tidak pernah meminta password Anda</span>
          </li>
        </ul>
        {{-- DATA: config('lajur.whatsapp') --}}
        <a class="btn btn--primary btn--block" href="https://wa.me/6281274001234?text=Halo%20Lajur%2C%20saya%20tidak%20bisa%20masuk%20ke%20akun" target="_blank" rel="noopener">WhatsApp <span class="num">0812-7400-1234</span><span class="visually-hidden"> (tab baru)</span></a>
        <p class="auth__aside-note">Jam operasional: Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur <span class="num">08.00–18.00</span>.</p>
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
