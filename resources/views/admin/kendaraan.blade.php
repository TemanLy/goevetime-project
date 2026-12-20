<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kendaraan · Admin Lajur</title>
  <link rel="icon" href="../assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="robots" content="noindex">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="../css/tokens.css">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/pages/admin-kendaraan.css">

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="admin">
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  {{-- PARTIAL: partials/admin-sidebar.html --}}
  <header class="admin-bar" x-data="{ open: false }" @keydown.escape="open = false">
    <div class="admin-bar__top">
      <a class="admin-bar__brand" href="dashboard.html">
        {{-- DATA: config('app.name') --}}
        <span class="plate"><span class="plate__number">Lajur</span><span class="plate__expiry">ADMIN</span></span>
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
          <a class="admin-nav__link" href="dashboard.html">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v4h-7zM13 10h7v10h-7zM4 13h7v7H4z"/></svg>
            Ringkasan
          </a>
        </li>
        <li>
          <a class="admin-nav__link" href="kendaraan.html" aria-current="page">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16v-3.5l2-4.5h10l3 4.5h2.5a.5.5 0 0 1 .5.5V16M3 16h2M9 16h6M19 16h2"/><circle cx="7" cy="16.5" r="1.75"/><circle cx="17" cy="16.5" r="1.75"/></svg>
            Kendaraan
          </a>
        </li>
        <li>
          <a class="admin-nav__link" href="pesanan.html">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z"/><path d="M14 7v12" stroke-dasharray="2 2"/></svg>
            Pesanan
            {{-- DATA: $pendingVerificationCount --}}
            <span class="admin-nav__count num">3</span>
            <span class="visually-hidden">perlu verifikasi</span>
          </a>
        </li>
      </ul>

      <div class="admin-nav__foot">
        <a class="admin-nav__site" href="../index.html">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 5h5v5M19 5l-8 8M17 14v5H5V7h5"/></svg>
          Lihat situs
        </a>
        <p class="admin-nav__user">
          {{-- DATA: auth()->user()->name, auth()->user()->role --}}
          <span class="admin-nav__name">Yuni Kartika</span>
          <span class="admin-nav__role">Petugas</span>
        </p>
        {{-- Laravel: action="{{ route('logout') }}" --}}
        <form method="POST" action="/logout">
          {{-- @csrf --}}
          <button class="btn btn--secondary btn--sm btn--block admin-nav__logout" type="submit">Keluar</button>
        </form>
      </div>
    </nav>
  </header>
  {{-- /PARTIAL --}}

  <main class="admin-main" id="konten">
    <header class="admin-head">
      <div class="admin-head__text">
        {{-- DATA: $stats->total_units --}}
        <p class="eyebrow">Armada · <span class="num">52</span> unit</p>
        <h1 class="admin-head__title">Kendaraan</h1>
      </div>
      <div class="admin-head__actions">
        {{-- Laravel: route('admin.vehicles.create') --}}
        <a class="btn btn--primary btn--sm" href="#form-kendaraan">
          <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
          Tambah kendaraan
        </a>
      </div>
    </header>

    {{-- @if (session('status')) --}}
    {{-- DATA: session('status'), mis. "Honda Scoopy 2024 (BH 4512 JL) tersimpan." --}}
    <div class="notice notice--ok" role="status" hidden>
      <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
      <div class="notice__body">
        <p class="notice__title">Kendaraan tersimpan</p>
        <p>Honda Scoopy 2024 <span class="num">BH 4512 JL</span> sudah tampil di katalog.</p>
      </div>
    </div>
    {{-- @endif --}}

    {{-- ================================================================== --}}
    {{-- DAFTAR UNIT: satu baris = satu unit fisik (punya pelat sendiri)    --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" aria-labelledby="units-title">
      <header class="admin-panel__head">
        <h2 class="admin-panel__title" id="units-title">Daftar unit</h2>
        {{-- DATA: $stats->cars, $stats->motorcycles --}}
        <p class="admin-panel__note"><span class="num">18</span> mobil · <span class="num">34</span> motor</p>
      </header>

      <div class="admin-toolbar">
        {{-- Laravel: href="{{ route('admin.vehicles.index', ['status' => ...]) }}", aria-current sesuai request('status') --}}
        <nav class="tabs" aria-label="Filter status kendaraan">
          <ul class="tabs__list" role="list">
            {{-- DATA: jumlah per status dari $statusCounts --}}
            <li><a class="tabs__link" href="kendaraan.html" aria-current="page">Semua <span class="tabs__count num">52</span></a></li>
            <li><a class="tabs__link" href="kendaraan.html?status=available">Tersedia <span class="tabs__count num">39</span></a></li>
            <li><a class="tabs__link" href="kendaraan.html?status=rented">Disewa <span class="tabs__count num">11</span></a></li>
            <li><a class="tabs__link" href="kendaraan.html?status=service">Servis <span class="tabs__count num">2</span></a></li>
          </ul>
        </nav>

        {{-- Laravel: action="{{ route('admin.vehicles.index') }}" --}}
        <form class="admin-search" method="GET" action="/admin/vehicles" role="search">
          {{-- DATA: value = request('status'); kosongkan kalau tab "Semua" --}}
          <input type="hidden" name="status" value="">

          <div class="field__select admin-search__filter">
            <label class="visually-hidden" for="filter-type">Jenis kendaraan</label>
            {{-- DATA: selected sesuai request('type') --}}
            <select class="field__input" id="filter-type" name="type">
              <option value="" selected>Semua jenis</option>
              <option value="mobil">Mobil</option>
              <option value="motor">Motor</option>
            </select>
          </div>

          <label class="visually-hidden" for="q">Cari nama atau pelat</label>
          {{-- DATA: value = request('q') --}}
          <input class="field__input admin-search__input" type="search" id="q" name="q"
                 placeholder="Avanza atau BH 1234" autocomplete="off">
          <button class="btn btn--secondary" type="submit">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>
            Cari
          </button>
        </form>
      </div>

      {{-- Tabel bisa digeser ke samping di layar sempit --}}
      <div class="table-wrap" tabindex="0" role="region" aria-labelledby="units-title">
        <table class="table">
          <thead>
            <tr>
              <th scope="col">Unit</th>
              <th scope="col">Pelat · pajak</th>
              <th scope="col">Spesifikasi</th>
              <th scope="col" class="table__num">Harga/hari</th>
              <th scope="col">Status</th>
              <th scope="col"><span class="visually-hidden">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            {{-- @forelse ($vehicles as $vehicle) --}}
            {{-- LOOP: $vehicles as $vehicle --}}
            <tr>
              <td>
                <div class="unit">
                  {{-- DATA: $vehicle->image_url (alt kosong: nama sudah tertulis di sebelahnya) --}}
                  <img class="unit__image" src="../assets/img/placeholder-mobil.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    {{-- DATA: $vehicle->name --}}
                    <p class="unit__name">Toyota Avanza 2022</p>
                    {{-- DATA: $vehicle->type, $vehicle->category --}}
                    <span class="table__sub">Mobil · MPV</span>
                  </div>
                </div>
              </td>
              <td>
                {{-- DATA: $vehicle->plate_number, $vehicle->plate_expiry --}}
                <span class="plate plate--sm"><span class="plate__number">BH 1234 AB</span><span class="plate__expiry">09.27</span></span>
              </td>
              {{-- DATA: $vehicle->transmission, $vehicle->capacity, $vehicle->fuel_type --}}
              <td>Manual · <span class="num">7</span> kursi · Bensin</td>
              {{-- DATA: $vehicle->price_per_day --}}
              <td class="table__num num">Rp 350.000</td>
              {{-- DATA: $vehicle->status: available|rented|service -> badge--available|rented|service --}}
              {{-- DATA: keterangan status (jadwal berikutnya / catatan servis) --}}
              <td>
                <span class="badge badge--available">Tersedia</span>
                <span class="table__sub">Diambil besok <span class="num">09.00</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  {{-- Laravel: route('admin.vehicles.edit', $vehicle) --}}
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=1#form-kendaraan">Ubah<span class="visually-hidden"> BH 1234 AB</span></a>
                  {{-- Laravel: action="{{ route('admin.vehicles.destroy', $vehicle) }}"; server menolak kalau masih ada pesanan aktif --}}
                  <form method="POST" action="/admin/vehicles/1"
                        x-data @submit="if (!confirm('Hapus Toyota Avanza 2022 (BH 1234 AB)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 1234 AB</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-mobil.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Honda Brio 2023</p>
                    <span class="table__sub">Mobil · City car</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 1688 CE</span><span class="plate__expiry">04.28</span></span></td>
              <td>Matic · <span class="num">5</span> kursi · Bensin</td>
              <td class="table__num num">Rp 300.000</td>
              <td>
                <span class="badge badge--rented">Disewa</span>
                <span class="table__sub">Kembali hari ini <span class="num">15.00</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=2#form-kendaraan">Ubah<span class="visually-hidden"> BH 1688 CE</span></a>
                  <form method="POST" action="/admin/vehicles/2"
                        x-data @submit="if (!confirm('Hapus Honda Brio 2023 (BH 1688 CE)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 1688 CE</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-mobil.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Mitsubishi Xpander 2023</p>
                    <span class="table__sub">Mobil · MPV</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 1409 CF</span><span class="plate__expiry">06.28</span></span></td>
              <td>Matic · <span class="num">7</span> kursi · Bensin</td>
              <td class="table__num num">Rp 400.000</td>
              <td>
                <span class="badge badge--available">Tersedia</span>
                <span class="table__sub">Diambil <span class="num">30 Nov</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=3#form-kendaraan">Ubah<span class="visually-hidden"> BH 1409 CF</span></a>
                  <form method="POST" action="/admin/vehicles/3"
                        x-data @submit="if (!confirm('Hapus Mitsubishi Xpander 2023 (BH 1409 CF)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 1409 CF</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-mobil.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Toyota Innova Reborn 2021</p>
                    <span class="table__sub">Mobil · MPV</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 1777 AC</span><span class="plate__expiry">11.26</span></span></td>
              <td>Manual · <span class="num">8</span> kursi · Solar</td>
              <td class="table__num num">Rp 550.000</td>
              <td>
                <span class="badge badge--service">Servis</span>
                {{-- DATA: $vehicle->service_note --}}
                <span class="table__sub">Ganti kampas rem, siap <span class="num">1 Des</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=4#form-kendaraan">Ubah<span class="visually-hidden"> BH 1777 AC</span></a>
                  <form method="POST" action="/admin/vehicles/4"
                        x-data @submit="if (!confirm('Hapus Toyota Innova Reborn 2021 (BH 1777 AC)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 1777 AC</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-mobil.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Daihatsu Sigra 2022</p>
                    <span class="table__sub">Mobil · MPV</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 1502 AF</span><span class="plate__expiry">02.27</span></span></td>
              <td>Manual · <span class="num">7</span> kursi · Bensin</td>
              <td class="table__num num">Rp 275.000</td>
              <td>
                <span class="badge badge--available">Tersedia</span>
                <span class="table__sub">Diambil hari ini <span class="num">17.00</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=5#form-kendaraan">Ubah<span class="visually-hidden"> BH 1502 AF</span></a>
                  <form method="POST" action="/admin/vehicles/5"
                        x-data @submit="if (!confirm('Hapus Daihatsu Sigra 2022 (BH 1502 AF)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 1502 AF</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-motor.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Honda Beat 2023</p>
                    <span class="table__sub">Motor · Skuter matic</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 2045 ZJ</span><span class="plate__expiry">08.28</span></span></td>
              <td>Matic · <span class="num">2</span> orang · Bensin</td>
              <td class="table__num num">Rp 75.000</td>
              <td>
                <span class="badge badge--service">Servis</span>
                <span class="table__sub">Ganti oli, siap hari ini</span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=6#form-kendaraan">Ubah<span class="visually-hidden"> BH 2045 ZJ</span></a>
                  <form method="POST" action="/admin/vehicles/6"
                        x-data @submit="if (!confirm('Hapus Honda Beat 2023 (BH 2045 ZJ)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 2045 ZJ</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-motor.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Honda Beat 2023</p>
                    <span class="table__sub">Motor · Skuter matic</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 2046 ZJ</span><span class="plate__expiry">08.28</span></span></td>
              <td>Matic · <span class="num">2</span> orang · Bensin</td>
              <td class="table__num num">Rp 75.000</td>
              <td>
                <span class="badge badge--available">Tersedia</span>
                <span class="table__sub">Belum ada jadwal</span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=7#form-kendaraan">Ubah<span class="visually-hidden"> BH 2046 ZJ</span></a>
                  <form method="POST" action="/admin/vehicles/7"
                        x-data @submit="if (!confirm('Hapus Honda Beat 2023 (BH 2046 ZJ)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 2046 ZJ</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-motor.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Yamaha NMAX 2023</p>
                    <span class="table__sub">Motor · Skuter matic</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 3120 ZK</span><span class="plate__expiry">05.28</span></span></td>
              <td>Matic · <span class="num">2</span> orang · Bensin</td>
              <td class="table__num num">Rp 125.000</td>
              <td>
                <span class="badge badge--rented">Disewa</span>
                <span class="table__sub">Kembali hari ini <span class="num">19.30</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=8#form-kendaraan">Ubah<span class="visually-hidden"> BH 3120 ZK</span></a>
                  <form method="POST" action="/admin/vehicles/8"
                        x-data @submit="if (!confirm('Hapus Yamaha NMAX 2023 (BH 3120 ZK)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 3120 ZK</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-motor.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Yamaha NMAX 2023</p>
                    <span class="table__sub">Motor · Skuter matic</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 3388 ZL</span><span class="plate__expiry">05.28</span></span></td>
              <td>Matic · <span class="num">2</span> orang · Bensin</td>
              <td class="table__num num">Rp 125.000</td>
              <td>
                <span class="badge badge--available">Tersedia</span>
                <span class="table__sub">Diambil besok <span class="num">10.00</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=9#form-kendaraan">Ubah<span class="visually-hidden"> BH 3388 ZL</span></a>
                  <form method="POST" action="/admin/vehicles/9"
                        x-data @submit="if (!confirm('Hapus Yamaha NMAX 2023 (BH 3388 ZL)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 3388 ZL</span></button>
                  </form>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="unit">
                  <img class="unit__image" src="../assets/img/placeholder-motor.svg" alt="" width="64" height="40" loading="lazy">
                  <div>
                    <p class="unit__name">Honda Vario 160 2024</p>
                    <span class="table__sub">Motor · Skuter matic</span>
                  </div>
                </div>
              </td>
              <td><span class="plate plate--sm"><span class="plate__number">BH 4471 JK</span><span class="plate__expiry">01.29</span></span></td>
              <td>Matic · <span class="num">2</span> orang · Bensin</td>
              <td class="table__num num">Rp 100.000</td>
              <td>
                <span class="badge badge--rented">Disewa</span>
                <span class="table__sub">Kembali besok <span class="num">10.00</span></span>
              </td>
              <td class="table__action">
                <div class="table__actions">
                  <a class="btn btn--secondary btn--sm" href="kendaraan.html?edit=10#form-kendaraan">Ubah<span class="visually-hidden"> BH 4471 JK</span></a>
                  <form method="POST" action="/admin/vehicles/10"
                        x-data @submit="if (!confirm('Hapus Honda Vario 160 2024 (BH 4471 JK)? Riwayat pesanannya tetap tersimpan.')) $event.preventDefault()">
                    {{-- @csrf --}}
                    {{-- @method('DELETE') --}}
                    <button class="btn btn--ghost btn--sm" type="submit">Hapus<span class="visually-hidden"> BH 4471 JK</span></button>
                  </form>
                </div>
              </td>
            </tr>
            {{-- /LOOP --}}
            {{-- @empty --}}
            {{-- Tampilkan baris ini (hapus hidden) kalau hasil filter/cari kosong --}}
            <tr hidden>
              <td colspan="6">
                <div class="empty-state">
                  <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>
                  <p class="empty-state__title">Tidak ada unit yang cocok</p>
                  <p>Coba kata kunci lain, atau pilih tab <a href="kendaraan.html">Semua</a>.</p>
                </div>
              </td>
            </tr>
            {{-- @endforelse --}}
          </tbody>
        </table>
      </div>

      <div class="admin-pager">
        {{-- DATA: $vehicles->firstItem(), $vehicles->lastItem(), $vehicles->total() --}}
        <p class="admin-pager__count">Menampilkan <span class="num">1–10</span> dari <span class="num">52</span> unit</p>

        {{-- PARTIAL: partials/pagination.html --}}
        {{-- Pakai: {{ $vehicles->withQueryString()->links('partials.pagination') }} --}}
        <nav class="pagination" aria-label="Halaman hasil">
          <ul class="pagination__list" role="list">
            <li>
              <span class="pagination__link pagination__link--step" aria-disabled="true">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                <span class="pagination__label">Sebelumnya</span>
              </span>
            </li>
            {{-- LOOP: $elements as $element --}}
            <li><a class="pagination__link num" href="kendaraan.html?page=1" aria-current="page"><span class="visually-hidden">Halaman </span>1</a></li>
            <li><a class="pagination__link num" href="kendaraan.html?page=2"><span class="visually-hidden">Halaman </span>2</a></li>
            <li><span class="pagination__gap" aria-hidden="true">…</span></li>
            <li><a class="pagination__link num" href="kendaraan.html?page=6"><span class="visually-hidden">Halaman </span>6</a></li>
            {{-- /LOOP --}}
            <li>
              <a class="pagination__link pagination__link--step" href="kendaraan.html?page=2" rel="next">
                <span class="pagination__label">Berikutnya</span>
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </li>
          </ul>
        </nav>
        {{-- /PARTIAL --}}
      </div>
    </section>

    {{-- ================================================================== --}}
    {{-- FORM TAMBAH / UBAH KENDARAAN                                       --}}
    {{-- Tampil dalam mode "tambah". Mode "ubah" (route admin.vehicles.edit): --}}
    {{--   - judul "Ubah kendaraan", tombol "Simpan perubahan"              --}}
    {{--   - action="/admin/vehicles/{id}" + @method('PUT')                 --}}
    {{--   - value = old('field', $vehicle->field), foto lama ditampilkan    --}}
    {{-- Laravel: bisa dipecah jadi create.blade.php & edit.blade.php yang  --}}
    {{-- sama-sama @include('admin.vehicles._form')                         --}}
    {{-- ================================================================== --}}
    <section class="vehicle-form" id="form-kendaraan" aria-labelledby="form-title">
      <header class="admin-panel__head">
        <h2 class="admin-panel__title" id="form-title">Tambah kendaraan</h2>
        <p class="admin-panel__note">Isian bertanda <span class="field__required" aria-hidden="true">*</span> wajib diisi.</p>
      </header>

      {{-- Laravel: action="{{ route('admin.vehicles.store') }}" --}}
      <form class="vehicle-form__layout" id="vehicle-form" method="POST" action="/admin/vehicles"
            enctype="multipart/form-data" x-data="{ status: 'available' }">
        {{-- @csrf --}}
        {{-- Mode ubah: @method('PUT') --}}

        <div class="vehicle-form__main">
          {{-- ---- 01 Identitas -------------------------------------------- --}}
          <section class="form-section" aria-labelledby="sec-identitas">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">01</span>
              <h3 class="form-section__title" id="sec-identitas">Identitas kendaraan</h3>
              <p class="form-section__desc">Nama dan pelat tampil di katalog serta di tiket penyewa.</p>
            </header>

            <div class="form-grid">
              <fieldset class="fieldset">
                <legend class="field__label fieldset__legend">Jenis <span class="field__required" aria-hidden="true">*</span></legend>
                {{-- DATA: checked = old('type', $vehicle->type) --}}
                <div class="segmented segmented--block">
                  <input class="segmented__input visually-hidden" type="radio" id="type-mobil" name="type" value="mobil" checked required>
                  <label class="segmented__option" for="type-mobil">Mobil</label>
                  <input class="segmented__input visually-hidden" type="radio" id="type-motor" name="type" value="motor">
                  <label class="segmented__option" for="type-motor">Motor</label>
                </div>
                {{-- @error('type') --}}
                <p class="field__error" id="type-error" hidden>Pilih jenis kendaraan.</p>
              </fieldset>

              <div class="field">
                <label class="field__label" for="category">Kategori <span class="field__required" aria-hidden="true">*</span></label>
                <div class="field__select">
                  <select class="field__input" id="category" name="category" required>
                    <option value="" selected disabled>Pilih kategori</option>
                    {{-- LOOP: $categories as $category (dikelompokkan per jenis) --}}
                    <optgroup label="Mobil">
                      <option value="mpv">MPV</option>
                      <option value="city-car">City car</option>
                      <option value="suv">SUV</option>
                    </optgroup>
                    <optgroup label="Motor">
                      <option value="skuter-matic">Skuter matic</option>
                      <option value="bebek">Bebek</option>
                      <option value="sport">Sport</option>
                    </optgroup>
                    {{-- /LOOP --}}
                  </select>
                </div>
                {{-- @error('category') --}}
                <p class="field__error" id="category-error" hidden>Kategori tidak cocok dengan jenis kendaraan.</p>
              </div>

              <div class="field form-grid__full">
                <label class="field__label" for="name">Nama kendaraan <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input" type="text" id="name" name="name" maxlength="80"
                       placeholder="Toyota Avanza 2022" aria-describedby="name-hint" required>
                <p class="field__hint" id="name-hint">Merek, model, dan tahun, seperti yang tampil di katalog.</p>
                {{-- @error('name') --}}
                <p class="field__error" id="name-error" hidden>Nama kendaraan wajib diisi.</p>
              </div>

              <div class="field">
                <label class="field__label" for="year">Tahun <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input" type="number" id="year" name="year"
                       min="2010" max="2027" placeholder="2022" required>
                {{-- @error('year') --}}
                <p class="field__error" id="year-error" hidden>Tahun antara 2010 dan 2027.</p>
              </div>

              <div class="field">
                <label class="field__label" for="color">Warna</label>
                <input class="field__input" type="text" id="color" name="color" maxlength="40"
                       placeholder="Silver metalik">
                {{-- @error('color') --}}
                <p class="field__error" id="color-error" hidden>Warna maksimal 40 karakter.</p>
              </div>

              <div class="field">
                <label class="field__label" for="plate_number">Nomor pelat <span class="field__required" aria-hidden="true">*</span></label>
                {{-- Server menormalkan ke huruf kapital & spasi tunggal; harus unik --}}
                <input class="field__input num" type="text" id="plate_number" name="plate_number"
                       maxlength="12" pattern="[A-Za-z]{1,2} ?[0-9]{1,4} ?[A-Za-z]{0,3}"
                       placeholder="BH 1234 AB" autocapitalize="characters" autocomplete="off"
                       aria-describedby="plate_number-hint" required>
                <p class="field__hint" id="plate_number-hint">Kode wilayah, angka, lalu huruf akhir.</p>
                {{-- @error('plate_number') --}}
                <p class="field__error" id="plate_number-error" hidden>Nomor pelat sudah dipakai unit lain.</p>
              </div>

              <div class="field">
                <label class="field__label" for="plate_expiry">Masa berlaku pelat <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input num" type="text" id="plate_expiry" name="plate_expiry"
                       maxlength="5" pattern="(0[1-9]|1[0-2])\.[0-9]{2}" inputmode="decimal"
                       placeholder="09.27" aria-describedby="plate_expiry-hint" required>
                <p class="field__hint" id="plate_expiry-hint">Bulan.tahun seperti tertulis di bawah pelat.</p>
                {{-- @error('plate_expiry') --}}
                <p class="field__error" id="plate_expiry-error" hidden>Tulis dengan format bulan.tahun, mis. 09.27.</p>
              </div>
            </div>
          </section>

          {{-- ---- 02 Spesifikasi ------------------------------------------ --}}
          <section class="form-section" aria-labelledby="sec-spek">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">02</span>
              <h3 class="form-section__title" id="sec-spek">Spesifikasi</h3>
              <p class="form-section__desc">Transmisi, kapasitas, dan bahan bakar dipakai untuk filter katalog.</p>
            </header>

            <div class="form-grid">
              <fieldset class="fieldset">
                <legend class="field__label fieldset__legend">Transmisi <span class="field__required" aria-hidden="true">*</span></legend>
                <div class="segmented segmented--block">
                  <input class="segmented__input visually-hidden" type="radio" id="transmission-manual" name="transmission" value="manual" checked required>
                  <label class="segmented__option" for="transmission-manual">Manual</label>
                  <input class="segmented__input visually-hidden" type="radio" id="transmission-matic" name="transmission" value="matic">
                  <label class="segmented__option" for="transmission-matic">Matic</label>
                </div>
                {{-- @error('transmission') --}}
                <p class="field__error" id="transmission-error" hidden>Pilih jenis transmisi.</p>
              </fieldset>

              <div class="field">
                <label class="field__label" for="capacity">Kapasitas <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input" type="number" id="capacity" name="capacity"
                       min="1" max="20" placeholder="7" aria-describedby="capacity-hint" required>
                <p class="field__hint" id="capacity-hint">Jumlah orang termasuk pengemudi. Motor: <span class="num">2</span>.</p>
                {{-- @error('capacity') --}}
                <p class="field__error" id="capacity-error" hidden>Kapasitas antara 1 dan 20 orang.</p>
              </div>

              <div class="field">
                <label class="field__label" for="fuel_type">Bahan bakar <span class="field__required" aria-hidden="true">*</span></label>
                <div class="field__select">
                  <select class="field__input" id="fuel_type" name="fuel_type" required>
                    <option value="bensin" selected>Bensin</option>
                    <option value="solar">Solar</option>
                    <option value="listrik">Listrik</option>
                  </select>
                </div>
                {{-- @error('fuel_type') --}}
                <p class="field__error" id="fuel_type-error" hidden>Pilih bahan bakar.</p>
              </div>

              <div class="field">
                <label class="field__label" for="engine_cc">Isi mesin (cc)</label>
                <input class="field__input" type="number" id="engine_cc" name="engine_cc"
                       min="50" max="5000" placeholder="1329">
                {{-- @error('engine_cc') --}}
                <p class="field__error" id="engine_cc-error" hidden>Isi mesin antara 50 dan 5.000 cc.</p>
              </div>

              <div class="field form-grid__full">
                <label class="field__label" for="luggage">Bagasi</label>
                <input class="field__input" type="text" id="luggage" name="luggage" maxlength="80"
                       placeholder="3 koper sedang (kursi baris 3 dilipat)">
                {{-- @error('luggage') --}}
                <p class="field__error" id="luggage-error" hidden>Keterangan bagasi maksimal 80 karakter.</p>
              </div>

              <div class="field form-grid__full">
                <label class="field__label" for="description">Deskripsi</label>
                <textarea class="field__input field__input--textarea" id="description" name="description"
                          rows="4" maxlength="600" aria-describedby="description-hint"
                          placeholder="Tiga baris kursi, AC dua blower, kabin dibersihkan setiap selesai sewa."></textarea>
                <p class="field__hint" id="description-hint">Tampil di halaman detail. Maks. <span class="num">600</span> karakter.</p>
                {{-- @error('description') --}}
                <p class="field__error" id="description-error" hidden>Deskripsi maksimal 600 karakter.</p>
              </div>
            </div>
          </section>

          {{-- ---- 03 Harga & foto ----------------------------------------- --}}
          <section class="form-section" aria-labelledby="sec-harga">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">03</span>
              <h3 class="form-section__title" id="sec-harga">Harga &amp; foto</h3>
              <p class="form-section__desc">Harga berlaku untuk pesanan baru. Pesanan yang sudah dibuat tetap memakai harga lama.</p>
            </header>

            <div class="form-grid">
              <div class="field">
                <label class="field__label" for="price_per_day">Harga sewa per hari (Rp) <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input" type="number" id="price_per_day" name="price_per_day"
                       min="0" step="5000" placeholder="350000" aria-describedby="price_per_day-hint" required>
                <p class="field__hint" id="price_per_day-hint">Tanpa titik. Kelipatan <span class="num">Rp 5.000</span>.</p>
                {{-- @error('price_per_day') --}}
                <p class="field__error" id="price_per_day-error" hidden>Harga sewa wajib diisi.</p>
              </div>

              <div class="field">
                <label class="field__label" for="deposit_amount">Deposit (Rp) <span class="field__required" aria-hidden="true">*</span></label>
                <input class="field__input" type="number" id="deposit_amount" name="deposit_amount"
                       min="0" step="50000" placeholder="500000" aria-describedby="deposit_amount-hint" required>
                <p class="field__hint" id="deposit_amount-hint">Dikembalikan saat serah terima. Tidak ditagih kalau penyewa memakai sopir.</p>
                {{-- @error('deposit_amount') --}}
                <p class="field__error" id="deposit_amount-error" hidden>Deposit wajib diisi, isi 0 kalau tidak ada.</p>
              </div>

              <div class="field form-grid__full">
                <label class="field__label" for="images">Foto kendaraan <span class="field__required" aria-hidden="true">*</span></label>
                {{-- Mode ubah: tampilkan foto lama + checkbox remove_images[]; input ini tidak wajib --}}
                <input class="field__input field__input--file" type="file" id="images" name="images[]"
                       accept="image/jpeg,image/png,image/webp" multiple
                       aria-describedby="images-hint" required>
                <p class="field__hint" id="images-hint">JPG, PNG, atau WebP. Maks. <span class="num">6</span> foto, <span class="num">2 MB</span> per foto. Foto pertama jadi foto utama di katalog.</p>
                {{-- @error('images') / @error('images.*') --}}
                <p class="field__error" id="images-error" hidden>Unggah minimal satu foto.</p>
              </div>
            </div>
          </section>
        </div>

        {{-- ---- 04 Status & aksi (menempel di samping pada desktop) ------- --}}
        <aside class="vehicle-form__aside" aria-labelledby="sec-status">
          <section class="form-section">
            <header class="form-section__head">
              <span class="form-section__num num" aria-hidden="true">04</span>
              <h3 class="form-section__title" id="sec-status">Status &amp; tampil</h3>
            </header>

            <fieldset class="fieldset">
              <legend class="field__label fieldset__legend">Status unit <span class="field__required" aria-hidden="true">*</span></legend>
              {{-- DATA: checked = old('status', $vehicle->status) --}}
              <label class="check">
                <input class="check__input" type="radio" name="status" value="available" x-model="status" checked required>
                <span class="check__text">Tersedia <span class="check__meta">Bisa dipesan di katalog</span></span>
              </label>
              <label class="check">
                <input class="check__input" type="radio" name="status" value="service" x-model="status">
                <span class="check__text">Servis <span class="check__meta">Tidak bisa dipesan sampai diubah lagi</span></span>
              </label>
              <p class="field__hint">Status <strong>Disewa</strong> diatur otomatis dari pesanan yang sedang berjalan.</p>
              {{-- @error('status') --}}
              <p class="field__error" id="status-error" hidden>Unit masih disewa, status tidak bisa diubah.</p>
            </fieldset>

            {{-- Tanpa JS selalu tampil; dengan Alpine hanya saat status = servis --}}
            <div class="field" x-show="status === 'service'">
              <label class="field__label" for="service_note">Catatan servis</label>
              <textarea class="field__input field__input--textarea" id="service_note" name="service_note"
                        rows="3" maxlength="160" aria-describedby="service_note-hint"
                        placeholder="Ganti kampas rem, siap 1 Des"></textarea>
              <p class="field__hint" id="service_note-hint">Tampil di ringkasan admin. Diisi kalau status servis.</p>
              {{-- @error('service_note') --}}
              <p class="field__error" id="service_note-error" hidden>Catatan maksimal 160 karakter.</p>
            </div>

            {{-- Laravel: $request->boolean('is_published') (checkbox kosong = false) --}}
            <label class="check">
              <input class="check__input" type="checkbox" name="is_published" value="1" checked>
              <span class="check__text">Tampilkan di katalog <span class="check__meta">Kalau tidak dicentang, unit tersimpan tapi tidak bisa dicari penyewa.</span></span>
            </label>
          </section>

          <div class="vehicle-form__actions">
            <button class="btn btn--primary btn--block" type="submit">Simpan kendaraan</button>
            {{-- Laravel: route('admin.vehicles.index') --}}
            <a class="btn btn--ghost btn--block" href="kendaraan.html">Batal</a>
          </div>
        </aside>
      </form>
    </section>
  </main>
</body>
</html>
