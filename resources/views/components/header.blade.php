{{-- PARTIAL: partials/header.html --}}
{{-- Laravel: resources/views/partials/header.blade.php -> @include('partials.header') --}}
{{-- aria-current="page" dipasang lewat request()->routeIs(...) --}}
{{-- Menu mobile: tanpa JS menu selalu tampil; Alpine yang menyembunyikan & memunculkan tombolnya --}}
<header class="site-header" x-data="{ open: false }" @keydown.escape="open = false">
  <div class="container site-header__inner">
    <a class="site-header__brand" href="{{ url('/') }}">
      <span class="plate">
        <span class="plate__number">{{ config('app.name', 'Goevetime') }}</span>
        <span class="plate__expiry">SEWA · JBI</span>
      </span>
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
        <li>
          <a class="site-nav__link" href="{{ url('/') }}" @if (request()->is('/')) aria-current="page" @endif>
            Beranda
          </a>
        </li>
        <li>
          <a class="site-nav__link" href="{{ url('/katalog') }}" @if (request()->is('katalog*', 'kendaraan*')) aria-current="page" @endif>
            Katalog
          </a>
        </li>
        <li><a class="site-nav__link" href="{{ url('/#cara-sewa') }}">Cara sewa</a></li>
        <li><a class="site-nav__link" href="{{ url('/#syarat') }}">Syarat</a></li>
        <li>
          <a class="site-nav__link" href="{{ url('/pesanan') }}" @if (request()->is('pesanan*')) aria-current="page" @endif>
            Pesanan saya
          </a>
        </li>
      </ul>

      @guest
        <div class="site-nav__actions">
          <a class="btn btn--ghost btn--sm" href="{{ url('/login') }}" @if (request()->is('login')) aria-current="page" @endif>Masuk</a>
          <a class="btn btn--secondary btn--sm" href="{{ url('/register') }}" @if (request()->is('register')) aria-current="page" @endif>Daftar</a>
        </div>
      @else
        <div class="site-nav__actions">
          <a class="site-nav__user" href="{{ url('/profile') }}" @if (request()->is('profile*')) aria-current="page" @endif>
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>
            {{ auth()->user()->name }}
          </a>
          <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar?')">
            @csrf
            <button class="btn btn--ghost btn--sm" type="submit">Keluar</button>
          </form>
        </div>
      @endguest
    </nav>
  </div>
</header>