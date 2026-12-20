@extends('layouts.frontend')

@section('title', 'Toyota Avanza 2022')
@section('description', 'Sewa ' . $vehicle->name . ' di Jambi: ' . strtolower($vehicle->transmission) . ', ' .
    $vehicle->capacity . ' kursi, ' . strtolower($vehicle->fuel_type) . '. Rp ' . number_format($vehicle->price_per_day, 0,
    ',', '.') . ' per hari.')

    @push('styles')
        @vite('resources/css/pages/detail.css')
    @endpush

@section('content')
    @php
        $pickupDate = old('pickup_date', request('pickup_date', now()->toDateString()));
        $returnDate = old('return_date', request('return_date', now()->addDays(3)->toDateString()));
        $duration = max(1, \Carbon\Carbon::parse($pickupDate)->diffInDays(\Carbon\Carbon::parse($returnDate)));
        $fallbackImg =
            strtolower($vehicle->type) === 'motor'
                ? 'assets/img/placeholder-motor.svg'
                : 'assets/img/placeholder-mobil.svg';

        $firstImage = $vehicle->images->first();
        $defaultSrc = $firstImage ? asset($firstImage->url) : asset($vehicle->image_url ?? $fallbackImg);
        $defaultAlt = $firstImage?->alt ?? $vehicle->name;
    @endphp

    <header class="page-head">
        <div class="container page-head__inner">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb__list" role="list">
                    <li class="breadcrumb__item"><a href="{{ url('/') }}">Beranda</a></li>
                    <li class="breadcrumb__item">
                        <a
                            href="{{ str_contains(url()->previous(), '/katalog') ? url()->previous() : route('vehicles.index') }}">Katalog</a>
                    </li>
                    <li class="breadcrumb__item"><span aria-current="page">{{ $vehicle->name }}</span></li>
                </ol>
            </nav>
            <p class="page-head__eyebrow eyebrow">{{ ucfirst($vehicle->type) }} · {{ $vehicle->category }}</p>
            <h1 class="page-head__title">{{ $vehicle->name }}</h1>
            <div class="page-head__meta">
                <span class="plate">
                    <span class="plate__number">{{ $vehicle->plate_number }}</span>
                    <span class="plate__expiry">{{ $vehicle->plate_expiry }}</span>
                </span>
                <span class="badge badge--available">{{ $vehicle->status_label ?? 'Tersedia' }}</span>
            </div>
        </div>
    </header>

    <div class="container detail">

        <section class="detail__gallery gallery" aria-label="Foto kendaraan" x-data="{ active: 0, src: {{ \Illuminate\Support\Js::from($defaultSrc) }}, alt: {{ \Illuminate\Support\Js::from($defaultAlt) }} }">
            <figure class="gallery__main">
                <img class="gallery__image" src="{{ $defaultSrc }}" alt="{{ $defaultAlt }}" :src="src"
                    :alt="alt" width="640" height="400">
            </figure>

            @if ($vehicle->images->isNotEmpty())
                <ul class="gallery__thumbs" role="list">
                    @foreach ($vehicle->images as $i => $image)
                        @php $imgUrl = asset($image->url); @endphp
                        <li>
                            <a class="gallery__thumb" href="{{ $imgUrl }}"
                                data-alt="{{ $image->alt ?? $vehicle->name }}"
                                @if ($i === 0) aria-current="true" @endif
                                :aria-current="active === {{ $i }} ? 'true' : null"
                                @click.prevent="active = {{ $i }}; src = $el.getAttribute('href'); alt = $el.dataset.alt">
                                <img src="{{ $imgUrl }}" alt="Lihat {{ $image->alt ?? $vehicle->name }}"
                                    width="160" height="100" loading="lazy">
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <aside class="detail__panel" aria-labelledby="rent-title">
            <form class="rent-panel" method="GET" action="{{ route('bookings.create') }}" x-data="{
                price: {{ (int) $vehicle->price_per_day }},
                pickup: {{ \Illuminate\Support\Js::from($pickupDate) }},
                ret: {{ \Illuminate\Support\Js::from($returnDate) }},
                get days() { const d = (new Date(this.ret) - new Date(this.pickup)) / 86400000; return d > 0 ? d : 0 },
                get total() { return 'Rp ' + (this.price * this.days).toLocaleString('id-ID') }
            }">
                <h2 class="visually-hidden" id="rent-title">Sewa kendaraan ini</h2>

                @if (session('error'))
                    <div class="notice notice--warn" role="alert">
                        <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="8" />
                            <path d="M12 8v4.5M12 16v.01" />
                        </svg>
                        <div class="notice__body">
                            <p class="notice__title">Tanggal itu sudah tidak tersedia</p>
                            <p>
                                {{ session('error') }}
                                <a
                                    href="{{ route('vehicles.index', ['vehicle_type' => $vehicle->type, 'capacity' => $vehicle->capacity]) }}">Lihat
                                    unit lain</a>.
                            </p>
                        </div>
                    </div>
                @endif

                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                <div class="rent-panel__price">
                    <p class="eyebrow">Harga sewa</p>
                    <p>
                        <span class="rent-panel__amount num">Rp
                            {{ number_format($vehicle->price_per_day, 0, ',', '.') }}</span>
                        <span class="rent-panel__unit">/hari</span>
                    </p>
                </div>

                <div class="rent-panel__fields">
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

                    <div class="rent-panel__dates">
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
                                min="{{ $pickupDate }}" value="{{ $returnDate }}" x-model="ret"
                                :min="pickup" required>
                            @error('return_date')
                                <p class="field__error" id="return_date-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <dl class="rent-panel__summary" aria-live="polite">
                    <div class="rent-panel__row">
                        <dt><span class="num">Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}</span> ×
                            <span class="num" x-text="days">{{ $duration }}</span> hari</dt>
                        <dd class="num" x-text="total">Rp
                            {{ number_format($vehicle->price_per_day * $duration, 0, ',', '.') }}</dd>
                    </div>
                    <div class="rent-panel__row">
                        <dt>Deposit saat ambil <span class="rent-panel__note">(dikembalikan)</span></dt>
                        <dd class="num">Rp {{ number_format($vehicle->deposit_amount ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div class="rent-panel__row rent-panel__row--total">
                        <dt>Perkiraan biaya sewa</dt>
                        <dd class="num" x-text="total">Rp
                            {{ number_format($vehicle->price_per_day * $duration, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <p class="rent-panel__status">
                    <span class="badge {{ $isAvailable ?? true ? 'badge--available' : 'badge--cancelled' }}">
                        {{ $isAvailable ?? true ? 'Tersedia' : 'Tidak tersedia' }}
                    </span>
                    <span>pada <span class="num">{{ \Carbon\Carbon::parse($pickupDate)->translatedFormat('j M') }} –
                            {{ \Carbon\Carbon::parse($returnDate)->translatedFormat('j M Y') }}</span></span>
                </p>

                <button class="btn btn--primary btn--lg btn--block" type="submit" @disabled(!($isAvailable ?? true))>
                    Lanjut isi data
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
                <p class="rent-panel__hint">Belum ada pembayaran di langkah ini. Opsi sopir dan antar dipilih di halaman
                    berikutnya.</p>

                @guest
                    <p class="rent-panel__hint">
                        Anda akan diminta <a href="{{ route('login') }}">masuk</a> atau <a
                            href="{{ route('register') }}">daftar</a> dulu sebelum mengisi data.
                    </p>
                @endguest
            </form>
        </aside>

        <div class="detail__info">
            <section class="detail__block" aria-labelledby="tentang-title">
                <h2 class="detail__title" id="tentang-title">Tentang kendaraan ini</h2>
                <p>{{ $vehicle->description }}</p>
            </section>

            <section class="detail__block" aria-labelledby="spek-title">
                <h2 class="detail__title" id="spek-title">Spesifikasi</h2>
                <dl class="spec-list">
                    <div class="spec-list__item">
                        <dt>
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="6" cy="5" r="1.5" />
                                <circle cx="12" cy="5" r="1.5" />
                                <circle cx="18" cy="5" r="1.5" />
                                <circle cx="6" cy="19" r="1.5" />
                                <circle cx="12" cy="19" r="1.5" />
                                <path d="M6 6.5v11M12 6.5v11M18 6.5V12H6" />
                            </svg>
                            Transmisi
                        </dt>
                        <dd>{{ ucfirst($vehicle->transmission) }}</dd>
                    </div>
                    <div class="spec-list__item">
                        <dt>
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="9" cy="8" r="3" />
                                <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                            </svg>
                            Kapasitas
                        </dt>
                        <dd>{{ $vehicle->capacity }} {{ strtolower($vehicle->type) === 'motor' ? 'orang' : 'kursi' }}</dd>
                    </div>
                    <div class="spec-list__item">
                        <dt>
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path
                                    d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                            </svg>
                            Bahan bakar
                        </dt>
                        <dd>{{ ucfirst($vehicle->fuel_type) }}</dd>
                    </div>
                    <div class="spec-list__item">
                        <dt>Tahun</dt>
                        <dd class="num">{{ $vehicle->year }}</dd>
                    </div>
                    <div class="spec-list__item">
                        <dt>Mesin</dt>
                        <dd><span class="num">{{ number_format($vehicle->engine_cc, 0, ',', '.') }}</span> cc</dd>
                    </div>
                    <div class="spec-list__item">
                        <dt>Warna</dt>
                        <dd>{{ $vehicle->color }}</dd>
                    </div>
                    @if ($vehicle->luggage)
                        <div class="spec-list__item">
                            <dt>Bagasi</dt>
                            <dd>{{ $vehicle->luggage }}</dd>
                        </div>
                    @endif
                    <div class="spec-list__item">
                        <dt>Pelat</dt>
                        <dd class="num">{{ $vehicle->plate_number }}</dd>
                    </div>
                </dl>
            </section>

            <section class="detail__block" aria-labelledby="termasuk-title">
                <h2 class="detail__title" id="termasuk-title">Yang termasuk dalam harga</h2>
                <div class="includes">
                    <div class="includes__group">
                        <h3 class="includes__title eyebrow">Termasuk</h3>
                        <ul class="includes__list" role="list">
                            @foreach ($vehicle->inclusions ?? [] as $inclusion)
                                <li class="includes__item">
                                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12l5 5 9-10" />
                                    </svg>
                                    <span>{{ $inclusion }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="includes__group">
                        <h3 class="includes__title eyebrow">Tidak termasuk</h3>
                        <ul class="includes__list includes__list--excluded" role="list">
                            <li class="includes__item">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 6l12 12M18 6L6 18" />
                                </svg>
                                <span>Bahan bakar</span>
                            </li>
                            <li class="includes__item">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 6l12 12M18 6L6 18" />
                                </svg>
                                <span>Tol, parkir, dan penyeberangan</span>
                            </li>
                            <li class="includes__item">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M6 6l12 12M18 6L6 18" />
                                </svg>
                                <span>Sopir (<span class="num">+Rp 150.000/hari</span>, pilih di form booking)</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="detail__block" aria-labelledby="jadwal-title">
                <div class="detail__block-head">
                    <h2 class="detail__title" id="jadwal-title">Ketersediaan</h2>
                    <nav class="month-nav" aria-label="Pilih bulan">
                        @php
                            $prevMonth = $month->copy()->subMonth();
                            $nextMonth = $month->copy()->addMonth();
                        @endphp
                        <a class="month-nav__link"
                            href="{{ route('vehicles.show', array_merge(['vehicle' => $vehicle, 'month' => $prevMonth->format('Y-m')], request()->only(['pickup_location', 'pickup_date', 'return_date']))) }}">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 12H5M11 6l-6 6 6 6" />
                            </svg>
                            <span class="visually-hidden">Bulan sebelumnya,
                                {{ $prevMonth->translatedFormat('F Y') }}</span>
                        </a>
                        <a class="month-nav__link"
                            href="{{ route('vehicles.show', array_merge(['vehicle' => $vehicle, 'month' => $nextMonth->format('Y-m')], request()->only(['pickup_location', 'pickup_date', 'return_date']))) }}">
                            <span class="visually-hidden">Bulan berikutnya,
                                {{ $nextMonth->translatedFormat('F Y') }}</span>
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </nav>
                </div>

                <div class="calendar-wrap">
                    <table class="calendar">
                        <caption class="calendar__caption">{{ $month->translatedFormat('F') }} <span
                                class="num">{{ $month->format('Y') }}</span></caption>
                        <thead>
                            <tr>
                                <th scope="col"><abbr title="Senin">Sen</abbr></th>
                                <th scope="col"><abbr title="Selasa">Sel</abbr></th>
                                <th scope="col"><abbr title="Rabu">Rab</abbr></th>
                                <th scope="col"><abbr title="Kamis">Kam</abbr></th>
                                <th scope="col"><abbr title="Jumat">Jum</abbr></th>
                                <th scope="col"><abbr title="Sabtu">Sab</abbr></th>
                                <th scope="col"><abbr title="Minggu">Min</abbr></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($weeks as $week)
                                <tr>
                                    @foreach ($week as $day)
                                        @php
                                            $dayClasses = ['calendar__day'];
                                            if (!empty($day['outside'])) {
                                                $dayClasses[] = 'calendar__day--outside';
                                            }
                                            if (($day['status'] ?? '') === 'booked') {
                                                $dayClasses[] = 'calendar__day--booked';
                                            }
                                            if (($day['status'] ?? '') === 'selected') {
                                                $dayClasses[] = 'calendar__day--selected';
                                            }
                                        @endphp
                                        <td class="{{ implode(' ', $dayClasses) }}">
                                            <span class="calendar__date num">{{ $day['number'] }}</span>
                                            @if (($day['status'] ?? '') === 'booked')
                                                <span class="visually-hidden">, disewa</span>
                                            @elseif (($day['status'] ?? '') === 'selected')
                                                <span class="visually-hidden">, pilihan Anda</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <ul class="calendar-legend" role="list">
                    <li class="calendar-legend__item"><span class="calendar-legend__swatch"
                            aria-hidden="true"></span>Tersedia</li>
                    <li class="calendar-legend__item"><span
                            class="calendar-legend__swatch calendar-legend__swatch--booked"
                            aria-hidden="true"></span>Sudah disewa</li>
                    <li class="calendar-legend__item"><span
                            class="calendar-legend__swatch calendar-legend__swatch--selected"
                            aria-hidden="true"></span>Tanggal pilihan Anda</li>
                </ul>
            </section>
        </div>
    </div>

    @if ($similarVehicles->isNotEmpty())
        <section class="section section--sunken" aria-labelledby="serupa-title">
            <div class="container">
                <header class="section-head">
                    <div>
                        <p class="eyebrow">Sama-sama {{ $vehicle->capacity }}
                            {{ strtolower($vehicle->type) === 'motor' ? 'orang' : 'kursi' }}</p>
                        <h2 id="serupa-title">Kendaraan serupa</h2>
                    </div>
                    <a class="btn btn--ghost"
                        href="{{ route('vehicles.index', ['vehicle_type' => $vehicle->type, 'capacity' => $vehicle->capacity]) }}">
                        Lihat semua
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                </header>

                <div class="vehicle-grid">
                    @foreach ($similarVehicles as $similar)
                        @php
                            $similarFallback =
                                strtolower($similar->type) === 'motor'
                                    ? 'assets/img/placeholder-motor.svg'
                                    : 'assets/img/placeholder-mobil.svg';
                        @endphp
                        <article class="card vehicle-card">
                            <div class="card__media">
                                <img class="vehicle-card__image"
                                    src="{{ $similar->image_url ? asset($similar->image_url) : asset($similarFallback) }}"
                                    alt="{{ $similar->name }}" width="320" height="200" loading="lazy">
                                <span
                                    class="badge badge--available vehicle-card__status">{{ $similar->status_label ?? 'Tersedia' }}</span>
                            </div>
                            <div class="card__body">
                                <p class="eyebrow">{{ ucfirst($similar->type) }} · {{ $similar->category }}</p>
                                <h3 class="card__title vehicle-card__name">
                                    <a href="{{ route('vehicles.show', $similar) }}">{{ $similar->name }}</a>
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
                                        {{ ucfirst($similar->transmission) }}
                                    </li>
                                    <li class="vehicle-card__spec">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle cx="9" cy="8" r="3" />
                                            <path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                            <path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5" />
                                        </svg>
                                        <span class="visually-hidden">Kapasitas:</span>
                                        {{ $similar->capacity }}
                                        {{ strtolower($similar->type) === 'motor' ? 'orang' : 'kursi' }}
                                    </li>
                                    <li class="vehicle-card__spec">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3" />
                                        </svg>
                                        <span class="visually-hidden">Bahan bakar:</span>
                                        {{ ucfirst($similar->fuel_type) }}
                                    </li>
                                </ul>
                            </div>
                            <div class="card__footer">
                                <p class="vehicle-card__price">
                                    <span class="vehicle-card__amount num">Rp
                                        {{ number_format($similar->price_per_day, 0, ',', '.') }}</span>
                                    <span class="vehicle-card__unit">/hari</span>
                                </p>
                                <a class="btn btn--primary btn--sm"
                                    href="{{ route('vehicles.show', $similar) }}">Sewa</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
