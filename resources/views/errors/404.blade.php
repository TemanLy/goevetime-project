<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Halaman tidak ditemukan · Lajur</title>
  <link rel="icon" href="../assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="robots" content="noindex">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="../css/tokens.css">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/pages/error.css">
</head>
<!-- Laravel: resources/views/errors/404.blade.php
     (@extends('errors.layout'); kerangka sama untuk 404/403/419/500/503).
     Dipakai juga untuk kode booking yang tidak ada (abort(404) / route model binding).
     Tanpa Alpine/JS: halaman tetap jalan walau aset lain gagal. -->
<body class="error-page">
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  <!-- Header ringkas: logo saja (tanpa menu & @auth) supaya aman saat sistem bermasalah -->
  <header class="site-header">
    <div class="container site-header__inner">
      <!-- Laravel: url('/') -->
      <a class="site-header__brand" href="../index.html">
        <span class="plate"><span class="plate__number">Lajur</span><span class="plate__expiry">SEWA · JBI</span></span>
        <span class="visually-hidden">: beranda</span>
      </a>
    </div>
  </header>

  <main class="error" id="konten">
    <div class="container error__inner">
      <div class="error__post">
        <svg class="error__sign" viewBox="0 0 48 48" aria-hidden="true">
        <!-- Rambu jalan buntu -->
        <rect class="error__sign-paper" x="7" y="7" width="34" height="34" rx="3"/>
        <path d="M24 35V19"/>
        <rect class="error__sign-accent" x="15" y="14" width="18" height="5" rx="1"/>
        <path d="M24 41v5"/>
        </svg>
        <p class="plate error__plate">
          <span class="visually-hidden">Kode error </span>
          <span class="plate__number">404</span>
          <span class="plate__expiry" aria-hidden="true">KODE</span>
        </p>
      </div>

      <div class="error__body">
        <h1 class="error__title">Halaman tidak ditemukan</h1>
        <p class="error__lead">Link mungkin salah ketik, atau halamannya sudah dipindah. Kendaraan yang Anda cari mungkin masih ada di katalog.</p>
        <div class="error__actions">
            <!-- Laravel: route('home') -->
            <a class="btn btn--primary" href="../index.html">Ke beranda <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            <!-- Laravel: route('catalog') -->
            <a class="btn btn--secondary" href="../katalog.html"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg> Cari kendaraan</a>
        </div>
        <!-- DATA: config('lajur.whatsapp'), jam operasional (nilai tetap, bukan query) -->
        <p class="error__help">Butuh bantuan? WhatsApp <a href="https://wa.me/6281274001234" target="_blank" rel="noopener"><span class="num">0812-7400-1234</span><span class="visually-hidden"> (tab baru)</span></a> · Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur <span class="num">08.00–18.00</span></p>
      </div>
    </div>
  </main>
</body>
</html>
