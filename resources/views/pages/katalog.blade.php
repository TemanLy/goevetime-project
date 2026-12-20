<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Katalog Kendaraan · Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Daftar mobil dan motor yang tersedia untuk disewa di Kota Jambi. Filter berdasarkan jenis, transmisi, harga, dan kapasitas.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/katalog.css">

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
          <li><a class="site-nav__link" href="katalog.html" aria-current="page">Katalog</a></li>
          <li><a class="site-nav__link" href="index.html#cara-sewa">Cara sewa</a></li>
          <li><a class="site-nav__link" href="index.html#syarat">Syarat</a></li>
          <li><a class="site-nav__link" href="pesanan.html">Pesanan saya</a></li>
        </ul>
        {{-- @guest --}}
        <div class="site-nav__actions">
          <a class="btn btn--ghost btn--sm" href="login.html">Masuk</a>
          <a class="btn btn--secondary btn--sm" href="register.html">Daftar</a>
        </div>
        {{-- @endguest --}}
      </nav>
    </div>
  </header>
  {{-- /PARTIAL --}}

  <main id="konten">
    <header class="page-head">
      <div class="container page-head__inner">
        <p class="page-head__eyebrow eyebrow">Katalog · langkah 1 dari 4</p>
        <h1 class="page-head__title">Kendaraan tersedia</h1>
        {{-- DATA: request('pickup_date'), request('return_date'), durasi, $location->name --}}
        <p class="page-head__lead">
          Untuk <span class="num">30 Nov – 03 Des 2026</span> (<span class="num">3 hari</span>),
          ambil di Kantor Lajur, Telanaipura.
        </p>
      </div>
    </header>

    <div class="container catalog" x-data="{ filterOpen: false }">

      {{-- ================================================================ --}}
      {{-- FILTER: satu form GET; sort di toolbar ikut form ini lewat form= --}}
      {{-- Laravel: action="{{ route('vehicles.index') }}", value dari request() --}}
      {{-- ================================================================ --}}
      {{-- Mobile: buka/tutup panel filter. Tanpa JS tombol tersembunyi & panel selalu tampil --}}
      <button class="btn btn--secondary btn--sm catalog__filter-toggle" type="button"
              aria-controls="catalog-filters" :aria-expanded="filterOpen.toString()"
              @click="filterOpen = !filterOpen" hidden :hidden="false">
        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
        Filter
        {{-- DATA: jumlah filter aktif --}}
        <span class="catalog__filter-count num">1</span>
      </button>

      <aside class="catalog__filters" id="catalog-filters" aria-labelledby="filters-title"
             :data-panel="filterOpen ? 'open' : 'closed'">
        <form class="filters" id="catalog-filter" method="GET" action="/katalog">
          <div class="filters__head">
            <h2 class="filters__title" id="filters-title">Filter</h2>
            <a class="filters__reset" href="katalog.html">Reset</a>
          </div>

          <fieldset class="filters__group">
            <legend class="filters__legend">Jadwal sewa</legend>
            <div class="field">
              <label class="field__label" for="pickup_location">Lokasi ambil</label>
              <div class="field__select">
                <select class="field__input" id="pickup_location" name="pickup_location" required>
                  {{-- LOOP: $locations as $location --}}
                  {{-- DATA: $location->slug, $location->name; selected kalau = request('pickup_location') --}}
                  <option value="kantor-telanaipura" selected>Kantor Lajur, Telanaipura</option>
                  <option value="bandara-sultan-thaha">Bandara Sultan Thaha</option>
                  <option value="terminal-alam-barajo">Terminal Alam Barajo</option>
                  {{-- /LOOP --}}
                </select>
              </div>
              {{-- @error('pickup_location') --}}
              <p class="field__error" id="pickup_location-error" hidden>Pilih lokasi pengambilan.</p>
            </div>
            <div class="filters__pair filters__pair--dates" x-data="{ pickup: '2026-11-30' }">
              <div class="field">
                <label class="field__label" for="pickup_date">Ambil</label>
                {{-- DATA: min = now()->toDateString(), value = request('pickup_date') --}}
                <input class="field__input" type="date" id="pickup_date" name="pickup_date"
                       min="2026-11-29" value="2026-11-30" x-model="pickup" required>
                {{-- @error('pickup_date') --}}
                <p class="field__error" id="pickup_date-error" hidden>Tanggal ambil tidak boleh sebelum hari ini.</p>
              </div>
              <div class="field">
                <label class="field__label" for="return_date">Kembali</label>
                {{-- DATA: value = request('return_date') --}}
                <input class="field__input" type="date" id="return_date" name="return_date"
                       min="2026-11-30" value="2026-12-03" :min="pickup" required>
                {{-- @error('return_date') --}}
                <p class="field__error" id="return_date-error" hidden>Tanggal kembali harus setelah tanggal ambil.</p>
              </div>
            </div>
          </fieldset>

          <fieldset class="filters__group">
            <legend class="filters__legend">Jenis</legend>
            {{-- DATA: checked sesuai request('vehicle_type'); kosong = semua --}}
            <div class="segmented segmented--block">
              <input class="segmented__input visually-hidden" type="radio" id="filter-type-all" name="vehicle_type" value="" checked>
              <label class="segmented__option" for="filter-type-all">Semua</label>
              <input class="segmented__input visually-hidden" type="radio" id="filter-type-mobil" name="vehicle_type" value="mobil">
              <label class="segmented__option" for="filter-type-mobil">Mobil</label>
              <input class="segmented__input visually-hidden" type="radio" id="filter-type-motor" name="vehicle_type" value="motor">
              <label class="segmented__option" for="filter-type-motor">Motor</label>
            </div>
          </fieldset>

          <fieldset class="filters__group">
            <legend class="filters__legend">Transmisi</legend>
            {{-- DATA: checked kalau ada di request('transmission', []) --}}
            <label class="check">
              <input class="check__input" type="checkbox" name="transmission[]" value="manual">
              <span class="check__text">Manual</span>
            </label>
            <label class="check">
              <input class="check__input" type="checkbox" name="transmission[]" value="matic">
              <span class="check__text">Matic</span>
            </label>
          </fieldset>

          <fieldset class="filters__group">
            <legend class="filters__legend">Harga per hari</legend>
            <div class="filters__pair">
              <div class="field">
                <label class="field__label" for="min_price">Min. (Rp)</label>
                <input class="field__input" type="number" id="min_price" name="min_price"
                       inputmode="numeric" min="0" step="5000" placeholder="0">
                {{-- @error('min_price') --}}
                <p class="field__error" id="min_price-error" hidden>Harga minimum tidak valid.</p>
              </div>
              <div class="field">
                <label class="field__label" for="max_price">Maks. (Rp)</label>
                {{-- DATA: value = request('max_price') --}}
                <input class="field__input" type="number" id="max_price" name="max_price"
                       inputmode="numeric" min="0" step="5000" value="600000">
                {{-- @error('max_price') --}}
                <p class="field__error" id="max_price-error" hidden>Harga maksimum harus lebih besar dari minimum.</p>
              </div>
            </div>
          </fieldset>

          <fieldset class="filters__group">
            <legend class="filters__legend">Kapasitas</legend>
            {{-- Nilai = kapasitas minimum (where capacity >= nilai) --}}
            <label class="check">
              <input class="check__input" type="radio" name="capacity" value="" checked>
              <span class="check__text">Semua ukuran</span>
            </label>
            <label class="check">
              <input class="check__input" type="radio" name="capacity" value="5">
              <span class="check__text">Minimal 5 orang</span>
            </label>
            <label class="check">
              <input class="check__input" type="radio" name="capacity" value="7">
              <span class="check__text">Minimal 7 orang</span>
            </label>
          </fieldset>

          <div class="filters__actions">
            <button class="btn btn--primary btn--block" type="submit">Terapkan filter</button>
          </div>
        </form>
      </aside>

      {{-- ================================================================ --}}
      {{-- HASIL                                                            --}}
      {{-- ================================================================ --}}
      <section class="catalog__results" aria-labelledby="results-title">
        <h2 class="visually-hidden" id="results-title">Hasil pencarian</h2>

        <div class="catalog__toolbar">
          {{-- DATA: $vehicles->firstItem(), $vehicles->lastItem(), $vehicles->total() --}}
          <p class="catalog__count" aria-live="polite">
            Menampilkan <span class="num">1–9</span> dari <span class="num">24</span> kendaraan
          </p>

          <div class="catalog__tools">
            <div class="catalog__sort">
              <label class="field__label" for="sort">Urutkan</label>
              <div class="field__select">
                {{-- Tanpa JS: pilih lalu tekan "Terapkan filter". Dengan Alpine: langsung terkirim --}}
                <select class="field__input" id="sort" name="sort" form="catalog-filter"
                        @change="$el.form.requestSubmit()">
                  <option value="recommended" selected>Rekomendasi</option>
                  <option value="price_asc">Harga termurah</option>
                  <option value="price_desc">Harga termahal</option>
                  <option value="newest">Tahun terbaru</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        {{-- Filter aktif: tiap chip adalah link ke URL tanpa parameter tersebut --}}
        {{-- Laravel: request()->fullUrlWithoutQuery('max_price') --}}
        <ul class="chip-list" role="list" aria-label="Filter aktif">
          {{-- LOOP: $activeFilters as $filter --}}
          <li>
            <a class="chip" href="katalog.html?pickup_location=kantor-telanaipura&amp;pickup_date=2026-11-30&amp;return_date=2026-12-03">
              {{-- DATA: $filter->label --}}
              Maks. <span class="num">Rp 600.000</span>/hari
              <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
              <span class="visually-hidden">(hapus filter)</span>
            </a>
          </li>
          {{-- /LOOP --}}
          <li><a class="chip chip--plain" href="katalog.html">Hapus semua</a></li>
        </ul>

        <div class="vehicle-grid">
          {{-- @forelse ($vehicles as $vehicle) --}}
          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
                {{-- DATA: $vehicle->image_url, $vehicle->name --}}
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Toyota Avanza 2022" width="320" height="200" loading="lazy">
                {{-- DATA: $vehicle->status --}}
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
                {{-- DATA: $vehicle->type, $vehicle->category --}}
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                {{-- DATA: route('vehicles.show', $vehicle) + tanggal dari request(), $vehicle->name --}}
                <a href="detail.html">Toyota Avanza 2022</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                    {{-- DATA: $vehicle->transmission --}}
                  Manual
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                    {{-- DATA: $vehicle->capacity --}}
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                    {{-- DATA: $vehicle->fuel_type --}}
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                {{-- DATA: $vehicle->price_per_day (format Rupiah) --}}
                <span class="vehicle-card__amount num">Rp 350.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Honda Brio 2023" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · City car</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Honda Brio 2023</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  5 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 300.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Mitsubishi Xpander 2023" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Mitsubishi Xpander 2023</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 400.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Toyota Innova Reborn 2021" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Toyota Innova Reborn 2021</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Solar
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 550.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Daihatsu Sigra 2022" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Daihatsu Sigra 2022</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Manual
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 275.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-motor.svg" alt="Honda Beat 2023" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Motor · Skuter matic</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Honda Beat 2023</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  2 orang
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 75.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-motor.svg" alt="Yamaha NMAX 2023" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Motor · Skuter matic</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Yamaha NMAX 2023</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  2 orang
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 125.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-motor.svg" alt="Honda Vario 160 2024" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Motor · Skuter matic</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Honda Vario 160 2024</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  2 orang
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 100.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}

          {{-- PARTIAL: partials/vehicle-card.html --}}
          <article class="card vehicle-card">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-motor.svg" alt="Honda Scoopy 2024" width="320" height="200" loading="lazy">
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Motor · Skuter matic</p>
              <h3 class="card__title vehicle-card__name">
                <a href="detail.html">Honda Scoopy 2024</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  2 orang
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <span class="vehicle-card__amount num">Rp 85.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          {{-- /PARTIAL --}}
          {{-- @empty --}}
        </div>

        {{-- Tampil kalau $vehicles kosong (hapus atribut hidden lewat @empty) --}}
        <div class="empty-state" hidden>
          <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5M8.5 11h5"/></svg>
          <h3 class="empty-state__title">Tidak ada kendaraan yang cocok</h3>
          <p>Semua unit dengan filter ini sudah dipesan pada <span class="num">30 Nov – 03 Des 2026</span>. Coba geser tanggal atau longgarkan filter.</p>
          <a class="btn btn--secondary" href="katalog.html">Reset filter</a>
        </div>
        {{-- @endforelse --}}

        {{-- PARTIAL: partials/pagination.html --}}
        {{-- Laravel: {{ $vehicles->withQueryString()->links('partials.pagination') }} --}}
        <nav class="pagination" aria-label="Halaman hasil">
          <ul class="pagination__list" role="list">
            {{-- @if ($paginator->onFirstPage()) --}}
            <li>
              <span class="pagination__link pagination__link--step" aria-disabled="true">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                <span class="pagination__label">Sebelumnya</span>
              </span>
            </li>
            {{-- @endif --}}
            {{-- LOOP: $elements as $page => $url --}}
            <li><a class="pagination__link num" href="katalog.html?page=1" aria-current="page"><span class="visually-hidden">Halaman </span>1</a></li>
            <li><a class="pagination__link num" href="katalog.html?page=2"><span class="visually-hidden">Halaman </span>2</a></li>
            <li><a class="pagination__link num" href="katalog.html?page=3"><span class="visually-hidden">Halaman </span>3</a></li>
            {{-- /LOOP --}}
            <li>
              {{-- DATA: $paginator->nextPageUrl() --}}
              <a class="pagination__link pagination__link--step" href="katalog.html?page=2" rel="next">
                <span class="pagination__label">Berikutnya</span>
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </li>
          </ul>
        </nav>
        {{-- /PARTIAL --}}
      </section>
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
