<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">

  <title>@yield('title') · {{ config('app.name', 'Goevetime') }}</title>
  <link rel="icon" href="{{ asset('assets/icons/Logo.svg') }}" type="image/svg+xml">

  @fonts
  @vite(['resources/css/app.css', 'resources/css/pages/error.css'])
</head>
<body class="error-page">
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  <header class="site-header">
    <div class="container site-header__inner">
      <a class="site-header__brand" href="{{ url('/') }}">
        <span class="plate">
          <span class="plate__number">{{ config('app.name', 'Goevetime') }}</span>
          <span class="plate__expiry">SEWA · JBI</span>
        </span>
        <span class="visually-hidden">: beranda</span>
      </a>
    </div>
  </header>

  <main class="error" id="konten">
    <div class="container error__inner">
      <div class="error__post">
        @yield('icon')
        <p class="plate error__plate">
          <span class="visually-hidden">Kode error </span>
          <span class="plate__number">@yield('code')</span>
          <span class="plate__expiry" aria-hidden="true">KODE</span>
        </p>
      </div>

      <div class="error__body">
        <h1 class="error__title">@yield('heading')</h1>
        <p class="error__lead">@yield('message')</p>
        <div class="error__actions">
          @yield('actions')
        </div>
        <p class="error__help">
          Butuh bantuan? WhatsApp
          <a href="https://wa.me/6281274001234" target="_blank" rel="noopener">
            <span class="num">0812-7400-1234</span><span class="visually-hidden"> (tab baru)</span>
          </a>
          · Senin–Sabtu <span class="num">07.00–21.00</span>, Minggu &amp; libur <span class="num">08.00–18.00</span>
        </p>
      </div>
    </div>
  </main>
</body>
</html>