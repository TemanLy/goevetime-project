<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Terjadi gangguan di sistem kami · Lajur</title>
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
<!-- Laravel: resources/views/errors/500.blade.php
     (@extends('errors.layout'); kerangka sama untuk 404/403/419/500/503).
     Jangan memakai @auth, query database, atau helper yang bisa gagal di halaman ini.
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
        <!-- Palang perbaikan jalan -->
        <rect class="error__sign-paper" x="5" y="14" width="38" height="10" rx="1"/>
        <path class="error__sign-accent" d="M9 14h7l-6 10H5v-4zM23 14h7l-6 10h-7zM37 14h6v4l-4 6h-8z"/>
        <rect x="5" y="14" width="38" height="10" rx="1"/>
        <path d="M11 24v18M37 24v18M7 42h8M33 42h8"/>
        </svg>
        <p class="plate error__plate">
          <span class="visually-hidden">Kode error </span>
          <span class="plate__number">500</span>
          <span class="plate__expiry" aria-hidden="true">KODE</span>
        </p>
      </div>

      <div class="error__body">
        <h1 class="error__title">Terjadi gangguan di sistem kami</h1>
        <p class="error__lead">Ini bukan kesalahan Anda. Coba lagi dalam beberapa menit. <strong>Kalau sedang membayar, jangan transfer ulang</strong>: cek status di Pesanan saya, atau hubungi kami lewat WhatsApp.</p>
        <div class="error__actions">
            <!-- Laravel: href="{{ url()->current() }}" (href kosong = muat ulang halaman ini) -->
            <a class="btn btn--primary" href=""><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 8a8 8 0 1 0 1 6"/><path d="M20 4v4h-4"/></svg> Coba lagi</a>
            <a class="btn btn--secondary" href="https://wa.me/6281274001234?text=Halo%20Lajur%2C%20saya%20mendapat%20pesan%20gangguan%20sistem" target="_blank" rel="noopener"><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19l1.2-3.6A7.5 7.5 0 1 1 9 18.3z"/></svg> WhatsApp<span class="visually-hidden"> (tab baru)</span></a>
        </div>
        <!-- DATA: config('lajur.whatsapp'), jam operasional (nilai tetap, bukan query) -->
        <p class="error__help">Butuh bantuan? WhatsApp <a href="https://wa.me/6281274001234" target="_blank" rel="noopener"><span class="num">0812-7400-1234</span><span class="visually-hidden"> (tab baru)</span></a> · Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur <span class="num">08.00–18.00</span></p>
      </div>
    </div>
  </main>
</body>
</html>
