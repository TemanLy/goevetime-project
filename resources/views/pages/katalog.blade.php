@extends('layouts.frontend')

@section('title', 'Katalog Kendaraan')
@section('description', 'Daftar mobil dan motor yang tersedia untuk disewa di Kota Jambi. Filter berdasarkan jenis,
    transmisi, harga, dan kapasitas.')

    @push('styles')
        @vite('resources/css/pages/katalog.css')
    @endpush

@section('content')
    @php
        $pickupDate = old('pickup_date', request('pickup_date', now()->toDateString()));
        $returnDate = old('return_date', request('return_date', now()->addDays(3)->toDateString()));
        $duration = max(1, \Carbon\Carbon::parse($pickupDate)->diffInDays(\Carbon\Carbon::parse($returnDate)));
        $selectedLoc = $locations->firstWhere('slug', request('pickup_location')) ?? $locations->first();
        $transmissions = (array) request('transmission', []);
        $dateParams = request()->only(['pickup_location', 'pickup_date', 'return_date']);
    @endphp

    <header class="page-head">
        <div class="container page-head__inner">
            <p class="page-head__eyebrow eyebrow">Katalog · langkah 1 dari 4</p>
            <h1 class="page-head__title">Kendaraan tersedia</h1>
            <p class="page-head__lead">
                Untuk <span class="num">{{ \Carbon\Carbon::parse($pickupDate)->translatedFormat('j M') }} –
                    {{ \Carbon\Carbon::parse($returnDate)->translatedFormat('j M Y') }}</span>
                (<span class="num">{{ $duration }} hari</span>)@if ($selectedLoc)
                    , ambil di {{ $selectedLoc->name }}
                @endif.
            </p>
        </div>
    </header>

    <div class="container catalog" x-data="{ filterOpen: false }">

        <button class="btn btn--secondary btn--sm catalog__filter-toggle" type="button" aria-controls="catalog-filters"
            :aria-expanded="filterOpen.toString()" @click="filterOpen = !filterOpen" hidden :hidden="false">
            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 6h16M7 12h10M10 18h4" />
            </svg>
            Filter
            @if (!empty($activeFilters))
                <span class="catalog__filter-count num">{{ count($activeFilters) }}</span>
            @endif
        </button>

        <aside class="catalog__filters" id="catalog-filters" aria-labelledby="filters-title"
            :data-panel="filterOpen ? 'open' : 'closed'">
            <form class="filters" id="catalog-filter" method="GET" action="{{ route('vehicles.index') }}">
                <div class="filters__head">
                    <h2 class="filters__title" id="filters-title">Filter</h2>
                    <a class="filters__reset" href="{{ route('vehicles.index') }}">Reset</a>
                </div>

                <fieldset class="filters__group">
                    <legend class="filters__legend">Jadwal sewa</legend>
                    <div class="field">
                        <label class="field__label" for="pickup_location">Lokasi ambil</label>
                        <div class="field__select">
                            <select class="field__input" id="pickup_location" name="pickup_location" required>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->slug }}" @selected(old('pickup_location', request('pickup_location')) === $location->slug)>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('pickup_location')
                            <p class="field__error" id="pickup_location-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="filters__pair filters__pair--dates" x-data="{ pickup: {{ \Illuminate\Support\Js::from($pickupDate) }} }">
                        <div class="field">
                            <label class="field__label" for="pickup_date">Ambil</label>
                            <input class="field__input" type="date" id="pickup_date" name="pickup_date"
                                min="{{ now()->toDateString() }}" value="{{ $pickupDate }}" x-model="pickup" required>
                            @error('pickup_date')
                                <p class="field__error" id="pickup_date-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label class="field__label" for="return_date">Kembali</label>
                            <input class="field__input" type="date" id="return_date" name="return_date"
                                min="{{ $pickupDate }}" value="{{ $returnDate }}" :min="pickup" required>
                            @error('return_date')
                                <p class="field__error" id="return_date-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset class="filters__group">
                    <legend class="filters__legend">Jenis</legend>
                    <div class="segmented segmented--block">
                        <input class="segmented__input visually-hidden" type="radio" id="filter-type-all"
                            name="vehicle_type" value="" @checked(request('vehicle_type', '') === '')>
                        <label class="segmented__option" for="filter-type-all">Semua</label>
                        <input class="segmented__input visually-hidden" type="radio" id="filter-type-mobil"
                            name="vehicle_type" value="mobil" @checked(request('vehicle_type') === 'mobil')>
                        <label class="segmented__option" for="filter-type-mobil">Mobil</label>
                        <input class="segmented__input visually-hidden" type="radio" id="filter-type-motor"
                            name="vehicle_type" value="motor" @checked(request('vehicle_type') === 'motor')>
                        <label class="segmented__option" for="filter-type-motor">Motor</label>
                    </div>
                </fieldset>

                <fieldset class="filters__group">
                    <legend class="filters__legend">Transmisi</legend>
                    <label class="check">
                        <input class="check__input" type="checkbox" name="transmission[]" value="manual"
                            @checked(in_array('manual', $transmissions, true))>
                        <span class="check__text">Manual</span>
                    </label>
                    <label class="check">
                        <input class="check__input" type="checkbox" name="transmission[]" value="matic"
                            @checked(in_array('matic', $transmissions, true))>
                        <span class="check__text">Matic</span>
                    </label>
                </fieldset>

                <fieldset class="filters__group">
                    <legend class="filters__legend">Harga per hari</legend>
                    <div class="filters__pair">
                        <div class="field">
                            <label class="field__label" for="min_price">Min. (Rp)</label>
                            <input class="field__input" type="number" id="min_price" name="min_price"
                                inputmode="numeric" min="0" step="5000" placeholder="0"
                                value="{{ old('min_price', request('min_price')) }}">
                            @error('min_price')
                                <p class="field__error" id="min_price-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="field">
                            <label class="field__label" for="max_price">Maks. (Rp)</label>
                            <input class="field__input" type="number" id="max_price" name="max_price"
                                inputmode="numeric" min="0" step="5000"
                                value="{{ old('max_price', request('max_price')) }}">
                            @error('max_price')
                                <p class="field__error" id="max_price-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset class="filters__group">
                    <legend class="filters__legend">Kapasitas</legend>
                    <label class="check">
                        <input class="check__input" type="radio" name="capacity" value=""
                            @checked((string) request('capacity', '') === '')>
                        <span class="check__text">Semua ukuran</span>
                    </label>
                    <label class="check">
                        <input class="check__input" type="radio" name="capacity" value="5"
                            @checked((string) request('capacity') === '5')>
                        <span class="check__text">Minimal 5 orang</span>
                    </label>
                    <label class="check">
                        <input class="check__input" type="radio" name="capacity" value="7"
                            @checked((string) request('capacity') === '7')>
                        <span class="check__text">Minimal 7 orang</span>
                    </label>
                </fieldset>

                <div class="filters__actions">
                    <button class="btn btn--primary btn--block" type="submit">Terapkan filter</button>
                </div>
            </form>
        </aside>

        <section class="catalog__results" aria-labelledby="results-title">
            <h2 class="visually-hidden" id="results-title">Hasil pencarian</h2>

            <div class="catalog__toolbar">
                <p class="catalog__count" aria-live="polite">
                    Menampilkan <span
                        class="num">{{ $vehicles->firstItem() ?? 0 }}–{{ $vehicles->lastItem() ?? 0 }}</span> dari
                    <span class="num">{{ $vehicles->total() }}</span> kendaraan
                </p>

                <div class="catalog__tools">
                    <div class="catalog__sort">
                        <label class="field__label" for="sort">Urutkan</label>
                        <div class="field__select">
                            <select class="field__input" id="sort" name="sort" form="catalog-filter"
                                @change="$el.form.requestSubmit()">
                                <option value="recommended" @selected(request('sort', 'recommended') === 'recommended')>Rekomendasi</option>
                                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga termurah</option>
                                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga termahal</option>
                                <option value="newest" @selected(request('sort') === 'newest')>Tahun terbaru</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            @if (!empty($activeFilters))
                <ul class="chip-list" role="list" aria-label="Filter aktif">
                    @foreach ($activeFilters as $filter)
                        <li>
                            <a class="chip" href="{{ request()->fullUrlWithoutQuery($filter['param']) }}">
                                {{ $filter['label'] }}
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 6l12 12M18 6L6 18" />
                                </svg>
                                <span class="visually-hidden">(hapus filter)</span>
                            </a>
                        </li>
                    @endforeach
                    <li><a class="chip chip--plain" href="{{ route('vehicles.index') }}">Hapus semua</a></li>
                </ul>
            @endif

            @if ($vehicles->isNotEmpty())
                <div class="vehicle-grid">
                    @foreach ($vehicles as $vehicle)
                        @php
                            $showUrl = route('vehicles.show', array_merge(['vehicle' => $vehicle], $dateParams));
                            $fallbackImg =
                                strtolower($vehicle->type) === 'motor'
                                    ? 'assets/img/placeholder-motor.svg'
                                    : 'assets/img/placeholder-mobil.svg';
                        @endphp
                        <article class="card vehicle-card">
                            <div class="card__media">
                                <img class="vehicle-card__image"
                                    src="{{ $vehicle->image_url ? asset($vehicle->image_url) : asset($fallbackImg) }}"
                                    alt="{{ $vehicle->name }}" width="320" height="200" loading="lazy">
                                <span
                                    class="badge badge--available vehicle-card__status">{{ $vehicle->status_label ?? 'Tersedia' }}</span>
                            </div>
                            <div class="card__body">
                                <p class="eyebrow">{{ ucfirst($vehicle->type) }} · {{ $vehicle->category }}</p>
                                <h3 class="card__title vehicle-card__name">
                                    <a href="{{ $showUrl }}">{{ $vehicle->name }}</a>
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
                                        {{ ucfirst($vehicle->transmission) }}
                                    </li>
                                    <li class="vehicle-card__spec">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle cx="9" cy="8" r="3" />
                                            <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                            <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                        </svg>
                                        <span class="visually-hidden">Kapasitas:</span>
                                        {{ $vehicle->capacity }}
                                        {{ strtolower($vehicle->type) === 'motor' ? 'orang' : 'kursi' }}
                                    </li>
                                    <li class="vehicle-card__spec">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                        </svg>
                                        <span class="visually-hidden">Bahan bakar:</span>
                                        {{ ucfirst($vehicle->fuel_type) }}
                                    </li>
                                </ul>
                            </div>
                            <div class="card__footer">
                                <p class="vehicle-card__price">
                                    <span class="vehicle-card__amount num">Rp
                                        {{ number_format($vehicle->price_per_day, 0, ',', '.') }}</span>
                                    <span class="vehicle-card__unit">/hari</span>
                                </p>
                                <a class="btn btn--primary btn--sm" href="{{ $showUrl }}">Sewa</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="6" />
                        <path d="M20 20l-4.5-4.5M8.5 11h5" />
                    </svg>
                    <h3 class="empty-state__title">Tidak ada kendaraan yang cocok</h3>
                    <p>
                        Semua unit dengan filter ini sudah dipesan pada
                        <span class="num">{{ \Carbon\Carbon::parse($pickupDate)->translatedFormat('j M') }} –
                            {{ \Carbon\Carbon::parse($returnDate)->translatedFormat('j M Y') }}</span>.
                        Coba geser tanggal atau longgarkan filter.
                    </p>
                    <a class="btn btn--secondary" href="{{ route('vehicles.index') }}">Reset filter</a>
                </div>
            @endif

            {{ $vehicles->withQueryString()->links('vendor.pagination.pagination') }}
        </section>
    </div>
@endsection
