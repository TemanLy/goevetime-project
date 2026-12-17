@extends('layouts.frontend')

@section('title', 'Sewa Mobil & Motor di Jambi')
@section('description', 'Sewa mobil dan motor harian di Kota Jambi. Cek unit yang tersedia, pilih tanggal, lalu bayar lewat transfer bank, QRIS, atau e-wallet.')

    @push('styles')
        @vite('resources/css/pages/index.css')
    @endpush

@section('content')

    {{-- ================================================================== --}}
    {{-- HERO + FORM CARI                                                   --}}
    {{-- ================================================================== --}}
    <section class="hero" aria-labelledby="hero-title">
        <div class="container hero__inner">
            <div class="hero__intro">
                <p class="hero__eyebrow eyebrow">Sewa harian · Kota Jambi</p>
                <h1 class="hero__title" id="hero-title">Sewa mobil &amp; motor, ambil kuncinya hari ini.</h1>
                <p class="hero__lead">Pilih tanggal dan lokasi ambil, lihat unit yang benar-benar kosong, lalu bayar
                    lewat transfer bank, QRIS, atau e-wallet. Mau lepas kunci atau pakai sopir, dua-duanya bisa.</p>
            </div>

            {{-- Pencarian memakai GET supaya hasilnya bisa dibagikan lewat URL --}}
            {{-- Laravel: action="{{ route('vehicles.index') }}", value dari request() / old() --}}
            <form class="search-panel" method="GET" action="{{ url('/katalog') }}" x-data="{ pickup: '2026-11-30', ret: '2026-12-03', get days() { const d = (new Date(this.ret) - new Date(this.pickup)) / 86400000; return d > 0 ? d : 0 } }">
                <div class="search-panel__head">
                    <h2 class="search-panel__title">Cari kendaraan</h2>
                    <p class="eyebrow">Langkah 1 dari 4</p>
                </div>

                <div class="form-grid">
                    <fieldset class="segmented segmented--block form-grid__full">
                        <legend class="visually-hidden">Jenis kendaraan</legend>
                        <input class="segmented__input visually-hidden" type="radio" id="search-type-mobil"
                            name="vehicle_type" value="mobil" checked>
                        <label class="segmented__option" for="search-type-mobil">Mobil</label>
                        <input class="segmented__input visually-hidden" type="radio" id="search-type-motor"
                            name="vehicle_type" value="motor">
                        <label class="segmented__option" for="search-type-motor">Motor</label>
                    </fieldset>

                    <div class="field form-grid__full">
                        <label class="field__label" for="pickup_location">Lokasi ambil</label>
                        <div class="field__select">
                            <select class="field__input" id="pickup_location" name="pickup_location" required>
                                {{-- LOOP: $locations as $location --}}
                                {{-- DATA: $location->slug, $location->name --}}
                                <option value="kantor-telanaipura">Kantor Lajur, Telanaipura</option>
                                <option value="bandara-sultan-thaha">Bandara Sultan Thaha</option>
                                <option value="terminal-alam-barajo">Terminal Alam Barajo</option>
                                {{-- /LOOP --}}
                            </select>
                        </div>
                        @error('pickup_location')
                            <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="pickup_date">Tanggal ambil</label>
                        {{-- DATA: min = now()->toDateString() --}}
                        <input class="field__input" type="date" id="pickup_date" name="pickup_date" min="2026-11-29"
                            value="2026-11-30" x-model="pickup" required>
                        @error('pickup_date')
                            <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="return_date">Tanggal kembali</label>
                        <input class="field__input" type="date" id="return_date" name="return_date" min="2026-11-30"
                            value="2026-12-03" x-model="ret" :min="pickup" required>
                        @error('return_date')
                            <p class="field__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Hanya perkiraan tampilan; durasi & harga final dihitung server --}}
                <p class="search-panel__duration" aria-live="polite">
                    <span class="eyebrow">Durasi sewa</span>
                    <span class="search-panel__days num" x-text="days > 0 ? days + ' hari' : 'Periksa tanggal'">3
                        hari</span>
                </p>

                <button class="btn btn--primary btn--lg btn--block" type="submit">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="6" />
                        <path d="M20 20l-4.5-4.5" />
                    </svg>
                    Cari kendaraan
                </button>
            </form>

            {{-- Papan informasi bergaya terminal --}}
            <section class="hero__board board" aria-labelledby="board-title">
                <h2 class="board__title eyebrow" id="board-title">
                    Unit siap hari ini
                    {{-- DATA: now()->translatedFormat('D, d M Y') --}}
                    <span class="num">· Min, 29 Nov 2026</span>
                </h2>
                <dl class="board__list">
                    <div class="board__item">
                        <dt>Mobil</dt>
                        {{-- DATA: $stats->cars_available --}}
                        <dd class="board__value num">12</dd>
                    </div>
                    <div class="board__item">
                        <dt>Motor</dt>
                        {{-- DATA: $stats->motorcycles_available --}}
                        <dd class="board__value num">27</dd>
                    </div>
                    <div class="board__item">
                        <dt>Titik ambil</dt>
                        {{-- DATA: $locations->count() --}}
                        <dd class="board__value num">3</dd>
                    </div>
                </dl>
            </section>
        </div>
    </section>

    {{-- ================================================================== --}}
    {{-- KATEGORI                                                           --}}
    {{-- ================================================================== --}}
    <section class="section" aria-labelledby="kategori-title">
        <div class="container">
            <header class="section-head">
                <div>
                    <p class="eyebrow">Pilih jenis</p>
                    <h2 id="kategori-title">Mobil atau motor?</h2>
                </div>
            </header>

            <div class="category-grid">
                {{-- LOOP: $categories as $category --}}
                <article class="card category-card">
                    <div class="card__media category-card__media">
                        {{-- DATA: $category->image_url, $category->name --}}
                        <img class="category-card__image" src="{{ asset('assets/img/placeholder-mobil.svg') }}"
                            alt="Ilustrasi mobil" width="320" height="200" loading="lazy">
                    </div>
                    <div class="card__body">
                        {{-- DATA: $category->available_count --}}
                        <p class="eyebrow"><span class="num">12</span> unit siap</p>
                        <h3 class="card__title category-card__title">Mobil</h3>
                        <p>MPV, city car, dan SUV. Cocok untuk keluarga, perjalanan dinas, atau ke luar kota sampai
                            Muara Bungo dan Kerinci.</p>
                    </div>
                    <div class="card__footer">
                        <p class="category-card__price">
                            <span class="category-card__from">Mulai</span>
                            {{-- DATA: $category->min_price_per_day (format Rupiah) --}}
                            <span class="category-card__amount num">Rp 300.000</span>
                            <span class="category-card__unit">/hari</span>
                        </p>
                        {{-- DATA: route('vehicles.index', ['vehicle_type' => $category->slug]) --}}
                        <a class="btn btn--secondary btn--sm" href="{{ url('/katalog') }}?vehicle_type=mobil">
                            Lihat mobil
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </article>

                <article class="card category-card">
                    <div class="card__media category-card__media">
                        <img class="category-card__image" src="{{ asset('assets/img//placeholder-motor.svg') }}"
                            alt="Ilustrasi motor" width="320" height="200" loading="lazy">
                    </div>
                    <div class="card__body">
                        <p class="eyebrow"><span class="num">27</span> unit siap</p>
                        <h3 class="card__title category-card__title">Motor</h3>
                        <p>Skuter matic untuk keliling kota. Helm dua buah dan jas hujan sudah termasuk di setiap sewa.
                        </p>
                    </div>
                    <div class="card__footer">
                        <p class="category-card__price">
                            <span class="category-card__from">Mulai</span>
                            <span class="category-card__amount num">Rp 75.000</span>
                            <span class="category-card__unit">/hari</span>
                        </p>
                        <a class="btn btn--secondary btn--sm" href="{{ url('/katalog') }}?vehicle_type=motor">
                            Lihat motor
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </article>
                {{-- /LOOP --}}
            </div>
        </div>
    </section>

    {{-- ================================================================== --}}
    {{-- KENDARAAN POPULER                                                  --}}
    {{-- ================================================================== --}}
    <section class="section section--sunken" aria-labelledby="populer-title">
        <div class="container">
            <header class="section-head">
                <div>
                    <p class="eyebrow">Paling sering disewa bulan ini</p>
                    <h2 id="populer-title">Kendaraan populer</h2>
                </div>
                <a class="btn btn--ghost" href="{{ url('/katalog') }}">
                    Lihat semua
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </header>

            <div class="vehicle-grid">
                {{-- LOOP: $popularVehicles as $vehicle --}}
                {{-- PARTIAL: partials/vehicle-card.html --}}
                <article class="card vehicle-card">
                    <div class="card__media">
                        {{-- DATA: $vehicle->image_url, $vehicle->name --}}
                        <img class="vehicle-card__image" src="{{ asset('assets/img//placeholder-mobil.svg') }}"
                            alt="Toyota Avanza 2022" width="320" height="200" loading="lazy">
                        {{-- DATA: $vehicle->status --}}
                        <span class="badge badge--available vehicle-card__status">Tersedia</span>
                    </div>
                    <div class="card__body">
                        {{-- DATA: $vehicle->type, $vehicle->category --}}
                        <p class="eyebrow">Mobil · MPV</p>
                        <h3 class="card__title vehicle-card__name">
                            {{-- DATA: route('vehicles.show', $vehicle), $vehicle->name --}}
                            <a href="{{ url('/kendaraan/1') }}">Toyota Avanza 2022</a>
                        </h3>
                        <ul class="vehicle-card__specs" role="list">
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="6" cy="5" r="1.5" />
                                    <circle cx="12" cy="5" r="1.5" />
                                    <circle cx="18" cy="5" r="1.5" />
                                    <circle cx="6" cy="19" r="1.5" />
                                    <circle cx="12" cy="19" r="1.5" />
                                    <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                                </svg>
                                <span class="visually-hidden">Transmisi:</span>
                                {{-- DATA: $vehicle->transmission --}}
                                Manual
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                    <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                </svg>
                                <span class="visually-hidden">Kapasitas:</span>
                                {{-- DATA: $vehicle->capacity --}}
                                7 kursi
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                </svg>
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
                        <a class="btn btn--primary btn--sm" href="{{ url('/kendaraan/1') }}">Sewa</a>
                    </div>
                </article>
                {{-- /PARTIAL --}}

                {{-- PARTIAL: partials/vehicle-card.html --}}
                <article class="card vehicle-card">
                    <div class="card__media">
                        <img class="vehicle-card__image"
                            src="{{ asset('assets/img//placeholder-mobil.svg" alt="Honda Brio 2023') }}" width="320"
                            height="200" loading="lazy">
                        <span class="badge badge--available vehicle-card__status">Tersedia</span>
                    </div>
                    <div class="card__body">
                        <p class="eyebrow">Mobil · City car</p>
                        <h3 class="card__title vehicle-card__name"><a href="{{ url('/kendaraan/1') }}">Honda Brio
                                2023</a></h3>
                        <ul class="vehicle-card__specs" role="list">
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="6" cy="5" r="1.5" />
                                    <circle cx="12" cy="5" r="1.5" />
                                    <circle cx="18" cy="5" r="1.5" />
                                    <circle cx="6" cy="19" r="1.5" />
                                    <circle cx="12" cy="19" r="1.5" />
                                    <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                                </svg>
                                <span class="visually-hidden">Transmisi:</span>
                                Matic
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                    <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                </svg>
                                <span class="visually-hidden">Kapasitas:</span>
                                5 kursi
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                </svg>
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
                        <a class="btn btn--primary btn--sm" href="{{ url('/kendaraan/1') }}">Sewa</a>
                    </div>
                </article>
                {{-- /PARTIAL --}}

                {{-- PARTIAL: partials/vehicle-card.html (keadaan: sedang disewa) --}}
                <article class="card vehicle-card vehicle-card--unavailable">
                    <div class="card__media">
                        <img class="vehicle-card__image" src="{{ asset('assets/img//placeholder-mobil.svg') }}"
                            alt="Toyota Innova Reborn 2021" width="320" height="200" loading="lazy">
                        <span class="badge badge--rented vehicle-card__status">Disewa</span>
                    </div>
                    <div class="card__body">
                        <p class="eyebrow">Mobil · MPV</p>
                        <h3 class="card__title vehicle-card__name"><a href="{{ url('/kendaraan/1') }}">Toyota Innova
                                Reborn 2021</a>
                        </h3>
                        <ul class="vehicle-card__specs" role="list">
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="6" cy="5" r="1.5" />
                                    <circle cx="12" cy="5" r="1.5" />
                                    <circle cx="18" cy="5" r="1.5" />
                                    <circle cx="6" cy="19" r="1.5" />
                                    <circle cx="12" cy="19" r="1.5" />
                                    <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                                </svg>
                                <span class="visually-hidden">Transmisi:</span>
                                Matic
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                    <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                </svg>
                                <span class="visually-hidden">Kapasitas:</span>
                                7 kursi
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                </svg>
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
                        <a class="btn btn--secondary btn--sm" href="{{ url('/kendaraan/1') }}">Lihat jadwal</a>
                    </div>
                </article>
                {{-- /PARTIAL --}}

                {{-- PARTIAL: partials/vehicle-card.html --}}
                <article class="card vehicle-card">
                    <div class="card__media">
                        <img class="vehicle-card__image"
                            src="{{ asset('assets/img//placeholder-motor.svg" alt="Honda Beat 2023') }}" width="320"
                            height="200" loading="lazy">
                        <span class="badge badge--available vehicle-card__status">Tersedia</span>
                    </div>
                    <div class="card__body">
                        <p class="eyebrow">Motor · Skuter matic</p>
                        <h3 class="card__title vehicle-card__name"><a href="{{ url('/kendaraan/1') }}">Honda Beat
                                2023</a></h3>
                        <ul class="vehicle-card__specs" role="list">
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="6" cy="5" r="1.5" />
                                    <circle cx="12" cy="5" r="1.5" />
                                    <circle cx="18" cy="5" r="1.5" />
                                    <circle cx="6" cy="19" r="1.5" />
                                    <circle cx="12" cy="19" r="1.5" />
                                    <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                                </svg>
                                <span class="visually-hidden">Transmisi:</span>
                                Matic
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                    <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                </svg>
                                <span class="visually-hidden">Kapasitas:</span>
                                2 orang
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                </svg>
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
                        <a class="btn btn--primary btn--sm" href="{{ url('/kendaraan/1') }}">Sewa</a>
                    </div>
                </article>
                {{-- /PARTIAL --}}

                {{-- PARTIAL: partials/vehicle-card.html --}}
                <article class="card vehicle-card">
                    <div class="card__media">
                        <img class="vehicle-card__image" src="{{ asset('assets/img//placeholder-motor.svg') }}"
                            alt="Yamaha NMAX 2023" width="320" height="200" loading="lazy">
                        <span class="badge badge--available vehicle-card__status">Tersedia</span>
                    </div>
                    <div class="card__body">
                        <p class="eyebrow">Motor · Skuter matic</p>
                        <h3 class="card__title vehicle-card__name"><a href="{{ url('/kendaraan/1') }}">Yamaha NMAX
                                2023</a></h3>
                        <ul class="vehicle-card__specs" role="list">
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="6" cy="5" r="1.5" />
                                    <circle cx="12" cy="5" r="1.5" />
                                    <circle cx="18" cy="5" r="1.5" />
                                    <circle cx="6" cy="19" r="1.5" />
                                    <circle cx="12" cy="19" r="1.5" />
                                    <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                                </svg>
                                <span class="visually-hidden">Transmisi:</span>
                                Matic
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                    <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                </svg>
                                <span class="visually-hidden">Kapasitas:</span>
                                2 orang
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                </svg>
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
                        <a class="btn btn--primary btn--sm" href="{{ url('/kendaraan/1') }}">Sewa</a>
                    </div>
                </article>
                {{-- /PARTIAL --}}

                {{-- PARTIAL: partials/vehicle-card.html --}}
                <article class="card vehicle-card">
                    <div class="card__media">
                        <img class="vehicle-card__image" src="{{ asset('assets/img//placeholder-motor.svg') }}"
                            alt="Honda Vario 160 2024" width="320" height="200" loading="lazy">
                        <span class="badge badge--available vehicle-card__status">Tersedia</span>
                    </div>
                    <div class="card__body">
                        <p class="eyebrow">Motor · Skuter matic</p>
                        <h3 class="card__title vehicle-card__name"><a href="{{ url('/kendaraan/1') }}">Honda Vario 160
                                2024</a></h3>
                        <ul class="vehicle-card__specs" role="list">
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="6" cy="5" r="1.5" />
                                    <circle cx="12" cy="5" r="1.5" />
                                    <circle cx="18" cy="5" r="1.5" />
                                    <circle cx="6" cy="19" r="1.5" />
                                    <circle cx="12" cy="19" r="1.5" />
                                    <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                                </svg>
                                <span class="visually-hidden">Transmisi:</span>
                                Matic
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" />
                                    <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                    <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                </svg>
                                <span class="visually-hidden">Kapasitas:</span>
                                2 orang
                            </li>
                            <li class="vehicle-card__spec">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                </svg>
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
                        <a class="btn btn--primary btn--sm" href="{{ url('/kendaraan/1') }}">Sewa</a>
                    </div>
                </article>
                {{-- /PARTIAL --}}
                {{-- /LOOP --}}
            </div>
        </div>
    </section>

    {{-- ================================================================== --}}
    {{-- CARA SEWA (konten statis)                                          --}}
    {{-- ================================================================== --}}
    <section class="section" id="cara-sewa" aria-labelledby="cara-sewa-title">
        <div class="container">
            <header class="section-head">
                <div>
                    <p class="eyebrow">Rute pemesanan</p>
                    <h2 id="cara-sewa-title">Cara sewa</h2>
                </div>
                <p class="section-head__lead">Rata-rata selesai dalam 10 menit. Kode booking dikirim lewat WhatsApp dan
                    email setelah pembayaran diverifikasi.</p>
            </header>

            <ol class="steps" role="list">
                <li class="steps__item">
                    <span class="steps__num num" aria-hidden="true">01</span>
                    <h3 class="steps__title">Cari &amp; pilih</h3>
                    <p class="steps__text">Isi tanggal ambil, tanggal kembali, dan lokasi. Katalog hanya menampilkan
                        unit yang kosong di tanggal itu.</p>
                </li>
                <li class="steps__item">
                    <span class="steps__num num" aria-hidden="true">02</span>
                    <h3 class="steps__title">Isi data penyewa</h3>
                    <p class="steps__text">Unggah foto KTP dan SIM, lalu pilih ambil sendiri atau diantar, dengan atau
                        tanpa sopir.</p>
                </li>
                <li class="steps__item">
                    <span class="steps__num num" aria-hidden="true">03</span>
                    <h3 class="steps__title">Bayar</h3>
                    <p class="steps__text">Transfer bank, QRIS, atau e-wallet. Selesaikan pembayaran dalam <span
                            class="num">2 jam</span> supaya unit tidak dilepas.</p>
                </li>
                <li class="steps__item">
                    <span class="steps__num num" aria-hidden="true">04</span>
                    <h3 class="steps__title">Ambil kunci</h3>
                    <p class="steps__text">Tunjukkan kode booking, misalnya <span class="num">LJR-2611-0042</span>,
                        dan KTP asli saat serah terima kendaraan.</p>
                </li>
            </ol>

            <div class="section__actions">
                <a class="btn btn--primary" href="{{ url('/katalog') }}">
                    Mulai cari kendaraan
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- ================================================================== --}}
    {{-- SYARAT                                                             --}}
    {{-- ================================================================== --}}
    <section class="section section--sunken" id="syarat" aria-labelledby="syarat-title">
        <div class="container">
            <header class="section-head">
                <div>
                    <p class="eyebrow">Sebelum datang</p>
                    <h2 id="syarat-title">Syarat sewa</h2>
                </div>
                <p class="section-head__lead">Dokumen asli dicek saat serah terima. Foto KTP dan SIM tetap diunggah
                    ketika mengisi form booking.</p>
            </header>

            <div class="terms-grid">
                <article class="card">
                    <div class="card__body">
                        <p class="eyebrow">Mobil lepas kunci</p>
                        <h3 class="card__title">Tanpa sopir</h3>
                        <ul class="card__list">
                            <li>KTP asli, domisili Provinsi Jambi</li>
                            <li>SIM A aktif atas nama penyewa</li>
                            <li>Deposit <span class="num">Rp 500.000</span>, dikembalikan saat mobil kembali</li>
                            <li>Satu dokumen pendukung: kartu pegawai, kartu mahasiswa, atau NPWP</li>
                        </ul>
                    </div>
                    <div class="card__footer">
                        <p>Dengan sopir cukup KTP, tanpa deposit. Biaya sopir <span class="num">+Rp
                                150.000/hari</span>.</p>
                    </div>
                </article>

                <article class="card">
                    <div class="card__body">
                        <p class="eyebrow">Motor</p>
                        <h3 class="card__title">Sewa harian</h3>
                        <ul class="card__list">
                            <li>KTP asli, boleh luar Jambi</li>
                            <li>SIM C aktif atas nama penyewa</li>
                            <li>Deposit <span class="num">Rp 200.000</span>, atau titip KTP asli</li>
                            <li>Termasuk dua helm dan satu jas hujan</li>
                        </ul>
                    </div>
                    <div class="card__footer">
                        <p>Antar ke hotel atau rumah di dalam kota <span class="num">+Rp 25.000</span>.</p>
                    </div>
                </article>

                <section class="terms-rules" aria-labelledby="ketentuan-title">
                    <h3 class="terms-rules__title" id="ketentuan-title">Ketentuan umum</h3>
                    <dl class="terms-rules__list">
                        <div class="terms-rules__item">
                            <dt>Hitungan sewa</dt>
                            <dd>Per <span class="num">24 jam</span> sejak jam ambil</dd>
                        </div>
                        <div class="terms-rules__item">
                            <dt>Terlambat kembali</dt>
                            <dd><span class="num">Rp 50.000/jam</span> mobil, <span class="num">Rp
                                    10.000/jam</span> motor</dd>
                        </div>
                        <div class="terms-rules__item">
                            <dt>Bahan bakar</dt>
                            <dd>Dikembalikan dengan jumlah sama seperti saat diambil</dd>
                        </div>
                        <div class="terms-rules__item">
                            <dt>Pembatalan</dt>
                            <dd>Gratis sampai <span class="num">H-1</span>; setelahnya dipotong <span
                                    class="num">50%</span></dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </section>

@endsection
