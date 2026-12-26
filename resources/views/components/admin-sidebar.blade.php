{{-- PARTIAL: partials/admin-sidebar.html --}}
{{-- Laravel: bagian dari resources/views/layouts/admin.blade.php --}}
{{-- aria-current="page" dipasang lewat request()->routeIs('admin.*') --}}
{{-- Desktop: sidebar aspal menempel di kiri. Mobile: bar atas + menu (Alpine data-menu) --}}
@props(['pendingVerificationCount' => 0])

<header class="admin-bar" x-data="{ open: false }" @keydown.escape="open = false">
  <div class="admin-bar__top">
    <a class="admin-bar__brand" href="{{ url('/admin') }}">
      <span class="plate">
        <span class="plate__number">{{ config('app.name', 'Goevetime') }}</span>
        <span class="plate__expiry">ADMIN</span>
      </span>
      <span class="visually-hidden">: ringkasan admin</span>
    </a>
    <button class="btn btn--secondary btn--sm admin-bar__toggle" type="button"
            aria-controls="admin-nav" :aria-expanded="open.toString()"
            @click="open = !open" hidden :hidden="false">
      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      Menu
    </button>
  </div>

  <nav class="admin-nav" id="admin-nav" aria-label="Navigasi admin" :data-menu="open ? 'open' : 'closed'">
    <ul class="admin-nav__list" role="list">
      <li>
        <a class="admin-nav__link" href="{{ url('/admin') }}" @if (request()->is('admin')) aria-current="page" @endif>
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z"/></svg>
          Ringkasan
        </a>
      </li>
      <li>
        <a class="admin-nav__link" href="{{ url('/admin/vehicles') }}" @if (request()->is('admin/vehicles*')) aria-current="page" @endif>
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16v-3.5l2-4.5h10l3 4.5h2.5a.5.5 0 0 1 .5.5V16M3 16h2M9 16h6M19 16h2"/><circle cx="7" cy="16.5" r="1.75"/><circle cx="17" cy="16.5" r="1.75"/></svg>
          Kendaraan
        </a>
      </li>
      <li>
        <a class="admin-nav__link" href="{{ url('/admin/bookings') }}" @if (request()->is('admin/bookings*')) aria-current="page" @endif>
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z"/><path d="M14 7v12" stroke-dasharray="2 2"/></svg>
          Pesanan
          @if ($pendingVerificationCount > 0)
            <span class="admin-nav__count num">{{ $pendingVerificationCount }}</span>
            <span class="visually-hidden">perlu verifikasi</span>
          @endif
        </a>
      </li>
    </ul>

    <div class="admin-nav__foot">
      <a class="admin-nav__site" href="{{ url('/') }}">
        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5M19 5l-8 8M17 14v5H5V7h5"/></svg>
        Lihat situs
      </a>
      <p class="admin-nav__user">
        <span class="admin-nav__name">{{ auth()->user()?->name ?? 'Admin' }}</span>
        <span class="admin-nav__role">Petugas</span>
      </p>
      <form method="POST" action="{{ url('/logout') }}">
        @csrf
        <button class="btn btn--secondary btn--sm btn--block admin-nav__logout" type="submit">Keluar</button>
      </form>
    </div>
  </nav>
</header>
{{-- /PARTIAL --}}
