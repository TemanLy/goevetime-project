<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Anda tidak punya akses ke halaman ini · Lajur</title>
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
<!-- Laravel: resources/views/errors/403.blade.php
     (@extends('errors.layout'); kerangka sama untuk 404/403/419/500/503).
     Muncul dari Policy (pesanan milik user lain) dan middleware admin.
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
        <!-- Rambu dilarang masuk -->
        <circle class="error__sign-paper" cx="24" cy="22" r="17"/>
        <rect class="error__sign-accent" x="13" y="19" width="22" height="6" rx="1"/>
        <path d="M24 39v7"/>
        </svg>
        <p class="plate error__plate">
          <span class="visually-hidden">Kode error </span>
          <span class="plate__number">403</span>
          <span class="plate__expiry" aria-hidden="true">KODE</span>
        </p>
      </div>

      <div class="error__body">
        <h1 class="error__title">Anda tidak punya akses ke halaman ini</h1>
        <p class="error__lead">Halaman ini hanya untuk pemiliknya, misalnya pesanan milik akun lain atau halaman admin. Pastikan Anda masuk dengan akun yang benar.</p>
        <div class="error__actions">
            <!-- Laravel: route('bookings.index') -->
            <a class="btn btn--primary" href="../pesanan.html">Ke pesanan saya <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            <a class="btn btn--secondary" href="../index.html">Ke beranda</a>
        </div>
        <!-- DATA: config('lajur.whatsapp'), jam operasional (nilai tetap, bukan query) -->
        <p class="error__help">Butuh bantuan? WhatsApp <a href="https://wa.me/6281274001234" target="_blank" rel="noopener"><span class="num">0812-7400-1234</span><span class="visually-hidden"> (tab baru)</span></a> · Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur <span class="num">08.00–18.00</span></p>
      </div>
    </div>
  </main>
</body>
</html>
