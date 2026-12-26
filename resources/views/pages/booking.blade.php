@extends('layouts.frontend')

@section('title', 'Data Pemesanan')
@section('description', 'Isi data penyewa, jadwal, dan unggah KTP serta SIM untuk memesan kendaraan di Goevetime.')

@push('styles')
    @vite('resources/css/pages/booking.css')
@endpush

@section('content')
    @php
        $pickupDate = old('pickup_date', request('pickup_date', now()->toDateString()));
        $returnDate = old('return_date', request('return_date', now()->addDays(3)->toDateString()));
        $pickupTime = old('pickup_time', request('pickup_time', '09:00'));
        $selectedLocSlug = old('pickup_location', request('pickup_location'));
        $selectedLoc = $locations->firstWhere('slug', $selectedLocSlug) ?? $locations->first();

        $deliveryOption = old('delivery_option', 'pickup');
        $withDriver = (bool) old('with_driver', false);
        $driverFee = (int) config('goevetime.driver_fee', 150000);
        $deliveryFee = (int) config('goevetime.delivery_fee', 50000);

        $duration = max(1, \Carbon\Carbon::parse($pickupDate)->diffInDays(\Carbon\Carbon::parse($returnDate)));
        $rentCost = $vehicle->price_per_day * $duration;
        $driverCost = $withDriver ? $driverFee * $duration : 0;
        $deliveryCost = $deliveryOption === 'delivery' ? $deliveryFee : 0;
        $estimatedTotal = $rentCost + $driverCost + $deliveryCost;

        $isMotor = strtolower($vehicle->type ?? '') === 'motor';
        $fallbackImg = $isMotor ? 'assets/img/placeholder-motor.svg' : 'assets/img/placeholder-mobil.svg';

        $defaults = $bookingDefaults ?? [
            'price' => (int) $vehicle->price_per_day,
            'driverFee' => $driverFee,
            'deliveryFee' => $deliveryFee,
            'pickup' => $pickupDate,
            'ret' => $returnDate,
            'time' => $pickupTime,
            'delivery' => $deliveryOption,
            'withDriver' => $withDriver,
            'locationName' => $selectedLoc?->name ?? '',
        ];
    @endphp

    <header class="page-head">
        <div class="container page-head__inner">
            <ol class="progress-steps" role="list" aria-label="Tahapan pemesanan">
                <li class="progress-steps__item progress-steps__item--done">
                    <span class="progress-steps__num num" aria-hidden="true">1</span>
                    <span class="progress-steps__label">Pilih kendaraan</span>
                    <span class="visually-hidden">(selesai)</span>
                </li>
                <li class="progress-steps__item progress-steps__item--current" aria-current="step">
                    <span class="progress-steps__num num" aria-hidden="true">2</span>
                    <span class="progress-steps__label">Data penyewa</span>
                </li>
                <li class="progress-steps__item">
                    <span class="progress-steps__num num" aria-hidden="true">3</span>
                    <span class="progress-steps__label">Pembayaran</span>
                </li>
                <li class="progress-steps__item">
                    <span class="progress-steps__num num" aria-hidden="true">4</span>
                    <span class="progress-steps__label">Konfirmasi</span>
                </li>
            </ol>
            <h1 class="page-head__title">Data pemesanan</h1>
            <p class="page-head__lead">Lengkapi jadwal dan data penyewa. Unit ditahan untuk Anda selama <span
                    class="num">2 jam</span> setelah form ini dikirim.</p>
        </div>
    </header>

    <div class="container booking" x-data="bookingForm(@js($defaults))">

        <form class="booking__form" id="booking-form" method="POST" action="{{ route('bookings.store') }}"
            enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

            @if ($errors->any())
                <div class="notice notice--warn" id="error-summary" role="alert">
                    <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <path d="M12 8v4.5M12 16v.01" />
                    </svg>
                    <div class="notice__body">
                        <p class="notice__title">Ada <span class="num">{{ $errors->count() }}</span> isian yang perlu
                            diperbaiki</p>
                        <ul class="notice__list" role="list">
                            @foreach ($errors->keys() as $field)
                                <li><a href="#{{ $field }}">{{ $errors->first($field) }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <p class="booking__account">
                Memesan sebagai <strong>{{ auth()->user()->name }}</strong>. Data penyewa di bawah diambil dari akun Anda;
                ubah kalau perlu.
            </p>

            {{-- ---- 01 Jadwal ------------------------------------------------ --}}
            <section class="form-section" aria-labelledby="sec-jadwal">
                <header class="form-section__head">
                    <span class="form-section__num num" aria-hidden="true">01</span>
                    <h2 class="form-section__title" id="sec-jadwal">Jadwal sewa</h2>
                    <p class="form-section__desc">Sewa dihitung per <span class="num">24 jam</span> sejak jam ambil.</p>
                </header>

                <div class="form-grid">
                    <div class="field form-grid__full">
                        <label class="field__label" for="pickup_location">Lokasi ambil / kantor layanan <span
                                class="field__required" aria-hidden="true">*</span></label>
                        <div class="field__select">
                            <select class="field__input" id="pickup_location" name="pickup_location" required
                                @change="locationName = $event.target.selectedOptions[0].text">
                                @foreach ($locations as $location)
                                    <option value="{{ $location->slug }}" @selected($selectedLocSlug === $location->slug || (!$selectedLocSlug && $loop->first))>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('pickup_location')
                            <p class="field__error" id="pickup_location-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="pickup_date">Tanggal ambil <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input" type="date" id="pickup_date" name="pickup_date"
                            min="{{ now()->toDateString() }}" value="{{ $pickupDate }}" x-model="pickup" required>
                        @error('pickup_date')
                            <p class="field__error" id="pickup_date-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="pickup_time">Jam ambil <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <div class="field__select">
                            <select class="field__input num" id="pickup_time" name="pickup_time" x-model="time" required>
                                @for ($hour = 7; $hour <= 21; $hour++)
                                    @php
                                        $timeValue = sprintf('%02d:00', $hour);
                                        $timeLabel = sprintf('%02d.00', $hour);
                                    @endphp
                                    <option value="{{ $timeValue }}" @selected($pickupTime === $timeValue)>{{ $timeLabel }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        @error('pickup_time')
                            <p class="field__error" id="pickup_time-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="return_date">Tanggal kembali <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input" type="date" id="return_date" name="return_date"
                            min="{{ $pickupDate }}" value="{{ $returnDate }}" x-model="ret" :min="pickup"
                            aria-describedby="return_date-hint" required>
                        <p class="field__hint" id="return_date-hint">Kembalikan paling lambat di jam yang sama dengan jam
                            ambil.</p>
                        @error('return_date')
                            <p class="field__error" id="return_date-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- ---- 02 Serah terima & tambahan ---------------------------------- --}}
            <section class="form-section" aria-labelledby="sec-serah">
                <header class="form-section__head">
                    <span class="form-section__num num" aria-hidden="true">02</span>
                    <h2 class="form-section__title" id="sec-serah">Serah terima &amp; tambahan</h2>
                    <p class="form-section__desc">Pilih cara menerima kendaraan dan apakah perlu sopir.</p>
                </header>

                <fieldset class="fieldset">
                    <legend class="field__label fieldset__legend">Cara menerima kendaraan <span class="field__required"
                            aria-hidden="true">*</span></legend>
                    <div class="choice-group">
                        <label class="choice">
                            <input class="check__input" type="radio" name="delivery_option" value="pickup"
                                x-model="delivery" @checked($deliveryOption === 'pickup')>
                            <span class="choice__body">
                                <span class="choice__title">Ambil sendiri</span>
                                <span class="choice__meta">Di lokasi yang dipilih di atas</span>
                                <span class="choice__price num">Gratis</span>
                            </span>
                        </label>
                        <label class="choice">
                            <input class="check__input" type="radio" name="delivery_option" value="delivery"
                                x-model="delivery" @checked($deliveryOption === 'delivery')>
                            <span class="choice__body">
                                <span class="choice__title">Antar ke alamat</span>
                                <span class="choice__meta">Dalam Kota Jambi, diantar sesuai jam ambil</span>
                                <span class="choice__price num">+Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                            </span>
                        </label>
                    </div>
                    @error('delivery_option')
                        <p class="field__error" id="delivery_option-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="field" x-show="delivery === 'delivery'">
                    <label class="field__label" for="delivery_address">Alamat antar</label>
                    <textarea class="field__input field__input--textarea" id="delivery_address" name="delivery_address"
                        placeholder="Contoh: Hotel Aston Jambi, Jl. Sultan Agung No. 99" aria-describedby="delivery_address-hint"
                        :required="delivery === 'delivery'">{{ old('delivery_address') }}</textarea>
                    <p class="field__hint" id="delivery_address-hint">Wajib diisi kalau memilih antar ke alamat.</p>
                    @error('delivery_address')
                        <p class="field__error" id="delivery_address-error">{{ $message }}</p>
                    @enderror
                </div>

                <fieldset class="fieldset">
                    <legend class="field__label fieldset__legend">Tambahan</legend>
                    <label class="choice">
                        <input class="check__input" type="checkbox" name="with_driver" value="1"
                            x-model="withDriver" @checked($withDriver)>
                        <span class="choice__body">
                            <span class="choice__title">Pakai sopir</span>
                            <span class="choice__meta">Sopir berpengalaman, maks. 12 jam per hari. Tanpa deposit dan tanpa
                                SIM penyewa.</span>
                            <span class="choice__price num">+Rp {{ number_format($driverFee, 0, ',', '.') }}/hari</span>
                        </span>
                    </label>
                </fieldset>
            </section>

            {{-- ---- 03 Data penyewa --------------------------------------------- --}}
            <section class="form-section" aria-labelledby="sec-penyewa">
                <header class="form-section__head">
                    <span class="form-section__num num" aria-hidden="true">03</span>
                    <h2 class="form-section__title" id="sec-penyewa">Data penyewa</h2>
                    <p class="form-section__desc">Harus sama dengan KTP. Kode booking dikirim ke nomor WhatsApp dan email
                        ini.</p>
                </header>

                <div class="form-grid">
                    <div class="field">
                        <label class="field__label" for="customer_name">Nama lengkap <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input" type="text" id="customer_name" name="customer_name"
                            autocomplete="name" placeholder="Sesuai KTP"
                            value="{{ old('customer_name', auth()->user()->name) }}" required>
                        @error('customer_name')
                            <p class="field__error" id="customer_name-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="id_card_number">NIK <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input num" type="text" id="id_card_number" name="id_card_number"
                            inputmode="numeric" pattern="[0-9]{16}" maxlength="16" placeholder="16 digit"
                            value="{{ old('id_card_number', auth()->user()->id_card_number ?? '') }}"
                            aria-describedby="id_card_number-hint" required>
                        <p class="field__hint" id="id_card_number-hint">16 digit angka, tertera di KTP.</p>
                        @error('id_card_number')
                            <p class="field__error" id="id_card_number-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input" type="tel" id="phone" name="phone" autocomplete="tel"
                            inputmode="tel" placeholder="0812xxxxxxxx" value="{{ old('phone', auth()->user()->phone) }}"
                            required>
                        @error('phone')
                            <p class="field__error" id="phone-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="email">Email <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input" type="email" id="email" name="email" autocomplete="email"
                            placeholder="nama@contoh.com" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')
                            <p class="field__error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field form-grid__full">
                        <label class="field__label" for="customer_address">Alamat domisili <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <textarea class="field__input field__input--textarea" id="customer_address" name="customer_address"
                            autocomplete="street-address" aria-describedby="customer_address-hint" required>{{ old('customer_address', auth()->user()->address ?? '') }}</textarea>
                        <p class="field__hint" id="customer_address-hint">Sewa mobil lepas kunci hanya untuk domisili
                            Provinsi Jambi.</p>
                        @error('customer_address')
                            <p class="field__error" id="customer_address-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- ---- 04 Dokumen -------------------------------------------------- --}}
            <section class="form-section" aria-labelledby="sec-dokumen">
                <header class="form-section__head">
                    <span class="form-section__num num" aria-hidden="true">04</span>
                    <h2 class="form-section__title" id="sec-dokumen">Dokumen</h2>
                    <p class="form-section__desc">Foto jelas, tidak buram, dan seluruh sisi kartu terlihat. Dokumen asli
                        tetap dicek saat serah terima.</p>
                </header>

                <div class="form-grid">
                    <div class="field">
                        <label class="field__label" for="id_card_image">Foto KTP <span class="field__required"
                                aria-hidden="true">*</span></label>
                        <input class="field__input field__input--file" type="file" id="id_card_image"
                            name="id_card_image" accept="image/jpeg,image/png" aria-describedby="id_card_image-hint"
                            required>
                        <p class="field__hint" id="id_card_image-hint">JPG atau PNG, maks. <span class="num">2
                                MB</span>.</p>
                        @error('id_card_image')
                            <p class="field__error" id="id_card_image-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="driver_license_image">
                            Foto {{ $isMotor ? 'SIM C' : 'SIM A' }}
                            <span class="field__required" aria-hidden="true" x-show="!withDriver">*</span>
                        </label>
                        <input class="field__input field__input--file" type="file" id="driver_license_image"
                            name="driver_license_image" accept="image/jpeg,image/png"
                            aria-describedby="driver_license_image-hint" @required(!$withDriver) :required="!withDriver">
                        <p class="field__hint" id="driver_license_image-hint">
                            <span x-show="!withDriver">JPG atau PNG, maks. <span class="num">2 MB</span>. </span>Tidak
                            perlu kalau memakai sopir.
                        </p>
                        @error('driver_license_image')
                            <p class="field__error" id="driver_license_image-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- ---- 05 Catatan & persetujuan ------------------------------------ --}}
            <section class="form-section" aria-labelledby="sec-catatan">
                <header class="form-section__head">
                    <span class="form-section__num num" aria-hidden="true">05</span>
                    <h2 class="form-section__title" id="sec-catatan">Catatan &amp; persetujuan</h2>
                </header>

                <div class="field">
                    <label class="field__label" for="notes">Catatan untuk petugas</label>
                    <textarea class="field__input field__input--textarea" id="notes" name="notes" maxlength="500"
                        placeholder="Contoh: butuh kursi bayi, atau penerbangan tiba pukul 08.40">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="field__error" id="notes-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="check">
                        <input class="check__input" type="checkbox" name="agree_terms" value="1"
                            @checked(old('agree_terms')) required>
                        <span class="check__text">
                            <span>Saya sudah membaca <a href="{{ url('/#syarat') }}">syarat sewa</a> dan menyetujui
                                ketentuan deposit, keterlambatan, dan pembatalan.</span>
                        </span>
                    </label>
                    @error('agree_terms')
                        <p class="field__error" id="agree_terms-error">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <a class="booking__back" href="{{ route('vehicles.show', $vehicle) }}">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M19 12H5M11 6l-6 6 6 6" />
                </svg>
                Kembali ke detail kendaraan
            </a>
        </form>

        <aside class="booking__summary">
            <section class="summary" aria-labelledby="summary-title">
                <h2 class="summary__title" id="summary-title">Ringkasan pesanan</h2>

                <div class="summary__vehicle">
                    <img class="summary__thumb"
                        src="{{ $vehicle->image_url ? asset($vehicle->image_url) : asset($fallbackImg) }}"
                        alt="{{ $vehicle->name }}" width="160" height="100">
                    <div>
                        <p class="eyebrow">{{ ucfirst($vehicle->type) }} · {{ $vehicle->category }}</p>
                        <h3 class="summary__name">{{ $vehicle->name }}</h3>
                        <p class="summary__plate num">{{ $vehicle->plate_number }}</p>
                    </div>
                </div>

                <dl class="summary__list">
                    <div class="summary__row">
                        <dt>Ambil</dt>
                        <dd class="num">
                            <span
                                x-text="tanggal(pickup)">{{ \Carbon\Carbon::parse($pickupDate)->translatedFormat('D, j M Y') }}</span>
                            ·
                            <span x-text="jam(time)">{{ str_replace(':', '.', $pickupTime) }}</span>
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Kembali</dt>
                        <dd class="num">
                            <span
                                x-text="tanggal(ret)">{{ \Carbon\Carbon::parse($returnDate)->translatedFormat('D, j M Y') }}</span>
                            ·
                            <span x-text="jam(time)">{{ str_replace(':', '.', $pickupTime) }}</span>
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Serah terima</dt>
                        <dd x-text="delivery === 'delivery' ? 'Diantar ke alamat' : locationName">
                            {{ $deliveryOption === 'delivery' ? 'Diantar ke alamat' : $selectedLoc?->name ?? '' }}
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Durasi</dt>
                        <dd class="num"><span x-text="days">{{ $duration }}</span> hari</dd>
                    </div>
                </dl>

                <dl class="summary__list summary__list--costs" aria-live="polite">
                    <div class="summary__row">
                        <dt>Sewa <span class="num">Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}</span>
                            × <span class="num" x-text="days">{{ $duration }}</span></dt>
                        <dd x-text="rupiah(rentCost)">Rp {{ number_format($rentCost, 0, ',', '.') }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Sopir</dt>
                        <dd x-text="withDriver ? rupiah(driverCost) : '—'">
                            {{ $withDriver ? 'Rp ' . number_format($driverCost, 0, ',', '.') : '—' }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Antar ke alamat</dt>
                        <dd x-text="delivery === 'delivery' ? rupiah(deliveryCost) : '—'">
                            {{ $deliveryOption === 'delivery' ? 'Rp ' . number_format($deliveryCost, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div class="summary__row summary__row--total">
                        <dt>Perkiraan total</dt>
                        <dd x-text="rupiah(total)">Rp {{ number_format($estimatedTotal, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                @if (($vehicle->deposit_amount ?? 0) > 0)
                    <p class="summary__note" x-show="!withDriver">
                        Deposit <span class="num">Rp {{ number_format($vehicle->deposit_amount, 0, ',', '.') }}</span>
                        dibayar tunai saat ambil kendaraan dan dikembalikan setelah kendaraan kembali.
                    </p>
                @endif

                <button class="btn btn--primary btn--lg btn--block" type="submit" form="booking-form">
                    Lanjut ke pembayaran
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
                <p class="summary__hint">Biaya final dihitung ulang oleh sistem dan tampil di halaman pembayaran.</p>
            </section>
        </aside>
    </div>
@endsection
