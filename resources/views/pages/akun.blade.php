<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Akun Saya · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Ubah data diri dan password akun Lajur Anda.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/akun.css">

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
          <a class="site-nav__user" href="akun.html" aria-current="page">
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

  {{-- Laravel: GET /profile -> route('profile.edit'), middleware auth --}}
  <main id="konten">
    <header class="page-head">
      <div class="container page-head__inner">
        {{-- DATA: auth()->user()->name --}}
        <p class="page-head__eyebrow eyebrow">Akun · Rizky Pratama</p>
        <h1 class="page-head__title">Akun saya</h1>
        <p class="page-head__lead">Data ini dipakai untuk mengisi form booking dan mengirim tiket. Ubah kapan saja.</p>
      </div>
    </header>

    <div class="container account">

      <div class="account__main">

        {{-- ================================================================ --}}
        {{-- 01 DATA DIRI                                                     --}}
        {{-- Laravel: action="{{ route('profile.update') }}"                  --}}
        {{-- ================================================================ --}}
        <form class="account__form" method="POST" action="/profile">
          {{-- @csrf --}}
          {{-- @method('PATCH') --}}
          <section class="form-section" aria-labelledby="sec-profil">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">01</span>
              <h2 class="form-section__title" id="sec-profil">Data diri</h2>
              <p class="form-section__desc">Dipakai untuk pesanan berikutnya. Pesanan lama tetap memakai data saat dipesan.</p>
            </header>

            {{-- @if (session('status') === 'profile-updated') --}}
            <div class="notice notice--ok" role="status" hidden>
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
              <div class="notice__body">
                <p class="notice__title">Data diri tersimpan</p>
              </div>
            </div>
            {{-- @endif --}}

            <div class="field">
              <label class="field__label" for="name">Nama lengkap <span class="field__required" aria-hidden="true">*</span></label>
              {{-- DATA: old('name', $user->name) --}}
              <input class="field__input" type="text" id="name" name="name"
                     autocomplete="name" value="Rizky Pratama" aria-describedby="name-hint" required>
              <p class="field__hint" id="name-hint">Samakan dengan KTP supaya serah terima lebih cepat.</p>
              {{-- @error('name') --}}
              <p class="field__error" id="name-error" hidden>Nama lengkap wajib diisi.</p>
            </div>

            <div class="form-grid">
              <div class="field">
                <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required" aria-hidden="true">*</span></label>
                {{-- DATA: old('phone', $user->phone) --}}
                <input class="field__input num" type="tel" id="phone" name="phone"
                       autocomplete="tel" inputmode="tel" value="081255905678" aria-describedby="phone-hint" required>
                <p class="field__hint" id="phone-hint">Tiket dan pengingat jadwal dikirim ke nomor ini.</p>
                {{-- @error('phone') --}}
                <p class="field__error" id="phone-error" hidden>Nomor HP harus diawali 08 dan berisi 10–13 digit.</p>
              </div>

              <div class="field">
                <label class="field__label" for="email">Email <span class="field__required" aria-hidden="true">*</span></label>
                {{-- DATA: old('email', $user->email) --}}
                <input class="field__input" type="email" id="email" name="email"
                       autocomplete="email" value="rizky.p@contoh.com" aria-describedby="email-hint" required>
                <p class="field__hint" id="email-hint">Dipakai untuk masuk dan menerima link reset password.</p>
                {{-- @error('email') --}}
                <p class="field__error" id="email-error" hidden>Email sudah dipakai akun lain.</p>
              </div>
            </div>

            <button class="btn btn--primary account__submit" type="submit">Simpan perubahan</button>
          </section>
        </form>

        {{-- ================================================================ --}}
        {{-- 02 GANTI PASSWORD                                                --}}
        {{-- Laravel: action="{{ route('password.update') }}"; error memakai  --}}
        {{-- error bag 'updatePassword', mis. @error('current_password', 'updatePassword') --}}
        {{-- ================================================================ --}}
        <form class="account__form" method="POST" action="/password">
          {{-- @csrf --}}
          {{-- @method('PUT') --}}
          <section class="form-section" aria-labelledby="sec-password">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">02</span>
              <h2 class="form-section__title" id="sec-password">Ganti password</h2>
              <p class="form-section__desc">Masukkan password lama dulu untuk memastikan ini memang Anda.</p>
            </header>

            {{-- @if (session('status') === 'password-updated') --}}
            <div class="notice notice--ok" role="status" hidden>
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
              <div class="notice__body">
                <p class="notice__title">Password berhasil diganti</p>
              </div>
            </div>
            {{-- @endif --}}

            <div class="field" x-data="{ show: false }">
              <div class="account__label-row">
                <label class="field__label" for="current_password">Password lama <span class="field__required" aria-hidden="true">*</span></label>
                {{-- Laravel: route('password.request') --}}
                <a class="account__small-link" href="lupa-password.html">Lupa password lama?</a>
              </div>
              <div class="field__group">
                <input class="field__input" type="password" id="current_password" name="current_password"
                       autocomplete="current-password" required :type="show ? 'text' : 'password'">
                {{-- Tombol lihat password hanya muncul kalau JS jalan --}}
                <button class="field__reveal" type="button" hidden :hidden="false"
                        :aria-pressed="show.toString()" aria-controls="current_password" @click="show = !show">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.5"/></svg>
                  <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                  <span class="visually-hidden">password lama</span>
                </button>
              </div>
              {{-- @error('current_password', 'updatePassword') --}}
              <p class="field__error" id="current_password-error" hidden>Password lama salah.</p>
            </div>

            <div class="form-grid">
              <div class="field" x-data="{ show: false }">
                <label class="field__label" for="password">Password baru <span class="field__required" aria-hidden="true">*</span></label>
                <div class="field__group">
                  <input class="field__input" type="password" id="password" name="password"
                         autocomplete="new-password" minlength="8" aria-describedby="password-hint"
                         required :type="show ? 'text' : 'password'">
                  <button class="field__reveal" type="button" hidden :hidden="false"
                          :aria-pressed="show.toString()" aria-controls="password" @click="show = !show">
                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                    <span class="visually-hidden">password baru</span>
                  </button>
                </div>
                <p class="field__hint" id="password-hint">Minimal <span class="num">8</span> karakter, campur huruf dan angka.</p>
                {{-- @error('password', 'updatePassword') --}}
                <p class="field__error" id="password-error" hidden>Password minimal 8 karakter.</p>
              </div>

              <div class="field" x-data="{ show: false }">
                <label class="field__label" for="password_confirmation">Ulangi password baru <span class="field__required" aria-hidden="true">*</span></label>
                <div class="field__group">
                  <input class="field__input" type="password" id="password_confirmation" name="password_confirmation"
                         autocomplete="new-password" minlength="8" required :type="show ? 'text' : 'password'">
                  <button class="field__reveal" type="button" hidden :hidden="false"
                          :aria-pressed="show.toString()" aria-controls="password_confirmation" @click="show = !show">
                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    <span x-text="show ? 'Sembunyikan' : 'Lihat'">Lihat</span>
                    <span class="visually-hidden">ulangi password baru</span>
                  </button>
                </div>
                {{-- @error('password_confirmation', 'updatePassword') --}}
                <p class="field__error" id="password_confirmation-error" hidden>Password tidak sama.</p>
              </div>
            </div>

            <button class="btn btn--secondary account__submit" type="submit">Ganti password</button>
          </section>
        </form>
      </div>

      {{-- ================================================================ --}}
      {{-- RINGKASAN AKUN (komponen .summary)                               --}}
      {{-- ================================================================ --}}
      <aside class="account__aside" aria-label="Ringkasan akun">
        <section class="summary" aria-labelledby="account-summary-title">
          <h2 class="summary__title" id="account-summary-title">Ringkasan akun</h2>
          <dl class="summary__list">
            <div class="summary__row">
              <dt>Akun sejak</dt>
              {{-- DATA: $user->created_at->translatedFormat('M Y') --}}
              <dd class="num">Agu 2026</dd>
            </div>
            <div class="summary__row">
              <dt>Total pesanan</dt>
              {{-- DATA: $user->bookings()->count() --}}
              <dd class="num">7</dd>
            </div>
            <div class="summary__row">
              <dt>Sedang berjalan</dt>
              {{-- DATA: jumlah pesanan status active --}}
              <dd class="num">1</dd>
            </div>
            <div class="summary__row">
              <dt>Menunggu bayar</dt>
              {{-- DATA: jumlah pesanan status pending --}}
              <dd class="num">3</dd>
            </div>
          </dl>
          {{-- Laravel: route('bookings.index') --}}
          <a class="btn btn--secondary btn--block" href="pesanan.html">Lihat pesanan saya</a>
          <p class="summary__hint">NIK, alamat, dan foto KTP/SIM tidak disimpan di akun. Semuanya diisi per pesanan saat booking.</p>
          {{-- Hapus akun sengaja lewat petugas: pesanan & bukti bayar harus tetap tersimpan --}}
          <p class="summary__note">Ingin menghapus akun? Hubungi petugas lewat <a href="https://wa.me/6281274001234?text=Halo%20Lajur%2C%20saya%20ingin%20menghapus%20akun" target="_blank" rel="noopener">WhatsApp<span class="visually-hidden"> (tab baru)</span></a>. Riwayat pesanan tetap disimpan sebagai catatan transaksi.</p>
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
