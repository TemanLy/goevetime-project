<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex">

  <title>@yield('title', 'Akun') · {{ config('app.name', 'Goevetime') }}</title>
  <meta name="description" content="@yield('description', 'Masuk atau daftar akun untuk mengelola pesanan sewa kendaraan.')">
  <link rel="icon" href="{{ asset('assets/icons/Logo.svg') }}" type="image/svg+xml">

  @fonts
  @vite(['resources/css/app.css', 'resources/css/pages/auth.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body>
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  <x-header />

  <main id="konten" class="auth">
    <div class="container auth__inner">
      @yield('content')
    </div>
  </main>

  <x-footer />

  @stack('scripts')
</body>
</html>