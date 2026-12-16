<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sesi Anda sudah habis · Lajur</title>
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
<!-- Laravel: resources/views/errors/419.blade.php
     (@extends('errors.layout'); kerangka sama untuk 404/403/419/500/503).
     Token CSRF kedaluwarsa (TokenMismatchException). Lama sesi diatur SESSION_LIFETIME.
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
        <!-- Jam: waktu sesi habis -->
        <circle class="error__sign-paper" cx="24" cy="22" r="17"/>
        <path d="M24 12v10l7 4"/>
        <path class="error__sign-accent" d="M24 5a17 17 0 0 1 17 17H24z"/>
        <path d="M24 39v7"/>
        </svg>
        <p class="plate error__plate">
          <span class="visually-hidden">Kode error </span>
          <span class="plate__number">419</span>
          <span class="plate__expiry" aria-hidden="true">KODE</span>
        </p>
      </div>

      <div class="error__body">
        <h1 class="error__title">Sesi Anda sudah habis</h1>
        <p class="error__lead">Halaman terlalu lama dibiarkan terbuka, jadi isian Anda <strong>belum terkirim</strong>. Kembali, muat ulang halaman, lalu kirim lagi. File yang diunggah (foto KTP/SIM, bukti bayar) perlu dipilih ulang.</p>
        <div class="error__actions">
            <!-- Laravel: href="{{ url()->previous() }}" -->
            <a class="btn btn--primary" href="../index.html"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg> Kembali ke halaman sebelumnya</a>
            <!-- Laravel: route('login') -->
            <a class="btn btn--secondary" href="../login.html">Masuk lagi</a>
        </div>
        <!-- DATA: config('lajur.whatsapp'), jam operasional (nilai tetap, bukan query) -->
        <p class="error__help">Butuh bantuan? WhatsApp <a href="https://wa.me/6281274001234" target="_blank" rel="noopener"><span class="num">0812-7400-1234</span><span class="visually-hidden"> (tab baru)</span></a> · Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur <span class="num">08.00–18.00</span></p>
      </div>
    </div>
  </main>
</body>
</html>
