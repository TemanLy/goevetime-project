<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Sewa Kendaraan') · {{ config('app.name', 'Goevetime') }}</title>
  <meta name="description" content="@yield('description', 'Sewa mobil dan motor harian. Cek unit tersedia, pilih tanggal, lalu bayar dengan mudah.')">
  <link rel="icon" href="{{ asset('assets/icons/Logo.svg') }}" type="image/svg+xml">

  @fonts
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body class="@yield('body_class')">
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  <x-header />

  <main id="konten">
    @yield('content')
  </main>

  <x-footer />

  @stack('scripts')
</body>
</html>