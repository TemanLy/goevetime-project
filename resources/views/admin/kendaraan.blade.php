@extends('layouts.admin')
@section('title', 'Kendaraan')

@push('styles')
    @vite('resources/css/pages/admin-kendaraan.css')
@endpush

@section('content')
    <header class="admin-head">
        <div class="admin-head__text">
            <p class="eyebrow">Armada · <span class="num">{{ $statusCounts['all'] }}</span> unit</p>
            <h1 class="admin-head__title">Kendaraan</h1>
        </div>
        <div class="admin-head__actions">
            <a class="btn btn--primary btn--sm" href="{{ route('admin.vehicles.index') }}#form-kendaraan">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah kendaraan
            </a>
        </div>
    </header>

    <x-flash />

    {{-- ================================================================== --}}
    {{-- DAFTAR UNIT: satu baris = satu unit fisik (punya pelat sendiri)    --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" aria-labelledby="units-title">
        <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="units-title">Daftar unit</h2>
            <p class="admin-panel__note">
                <span class="num">{{ $typeCounts['mobil'] }}</span> mobil ·
                <span class="num">{{ $typeCounts['motor'] }}</span> motor
            </p>
        </header>

        <div class="admin-toolbar">
            @php
                $activeStatus = request('status');
                $baseQuery = array_filter([
                    'type' => request('type'),
                    'q' => request('q'),
                ]);
            @endphp
            <nav class="tabs" aria-label="Filter status kendaraan">
                <ul class="tabs__list" role="list">
                    <li>
                        <a class="tabs__link" href="{{ route('admin.vehicles.index', $baseQuery) }}"
                            @if (!$activeStatus) aria-current="page" @endif>
                            Semua <span class="tabs__count num">{{ $statusCounts['all'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="tabs__link"
                            href="{{ route('admin.vehicles.index', array_merge($baseQuery, ['status' => 'available'])) }}"
                            @if ($activeStatus === 'available') aria-current="page" @endif>
                            Tersedia <span class="tabs__count num">{{ $statusCounts['available'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="tabs__link"
                            href="{{ route('admin.vehicles.index', array_merge($baseQuery, ['status' => 'rented'])) }}"
                            @if ($activeStatus === 'rented') aria-current="page" @endif>
                            Disewa <span class="tabs__count num">{{ $statusCounts['rented'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="tabs__link"
                            href="{{ route('admin.vehicles.index', array_merge($baseQuery, ['status' => 'service'])) }}"
                            @if ($activeStatus === 'service') aria-current="page" @endif>
                            Servis <span class="tabs__count num">{{ $statusCounts['service'] }}</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <form class="admin-search" method="GET" action="{{ route('admin.vehicles.index') }}" role="search">
                @if ($activeStatus)
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                @endif

                <div class="field__select admin-search__filter">
                    <label class="visually-hidden" for="filter-type">Jenis kendaraan</label>
                    <select class="field__input" id="filter-type" name="type">
                        <option value="" @selected(!request('type'))>Semua jenis</option>
                        <option value="mobil" @selected(request('type') === 'mobil')>Mobil</option>
                        <option value="motor" @selected(request('type') === 'motor')>Motor</option>
                    </select>
                </div>

                <label class="visually-hidden" for="q">Cari nama atau pelat</label>
                <input class="field__input admin-search__input" type="search" id="q" name="q"
                    value="{{ request('q') }}" placeholder="Avanza atau BH 1234" autocomplete="off">
                <button class="btn btn--secondary" type="submit">
                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="6" />
                        <path d="M20 20l-4.5-4.5" />
                    </svg>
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
                    @forelse ($vehicles as $vehicle)
                        @php
                            $categoryLabel = match ($vehicle->category) {
                                'mpv' => 'MPV',
                                'city-car' => 'City car',
                                'suv' => 'SUV',
                                'skuter-matic' => 'Skuter matic',
                                'bebek' => 'Bebek',
                                'sport' => 'Sport',
                                default => ucfirst((string) $vehicle->category),
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="unit">
                                    <img class="unit__image" src="{{ $vehicle->image_url }}" alt="" width="64"
                                        height="40" loading="lazy">
                                    <div>
                                        <p class="unit__name">{{ $vehicle->name }}</p>
                                        <span class="table__sub">
                                            {{ ucfirst($vehicle->type) }} · {{ $categoryLabel }}
                                            @unless ($vehicle->is_published)
                                                · Disembunyikan
                                            @endunless
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="plate plate--sm">
                                    <span class="plate__number">{{ $vehicle->plate_number }}</span>
                                    <span class="plate__expiry">{{ $vehicle->plate_expiry }}</span>
                                </span>
                            </td>
                            <td>
                                {{ ucfirst($vehicle->transmission) }} ·
                                <span class="num">{{ $vehicle->capacity }}</span>
                                {{ $vehicle->type === 'motor' ? 'orang' : 'kursi' }} ·
                                {{ ucfirst($vehicle->fuel_type) }}
                            </td>
                            <td class="table__num num">
                                Rp {{ number_format($vehicle->price_per_day, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge badge--{{ $vehicle->status }}">{{ $vehicle->status_label }}</span>
                                @if ($vehicle->status === 'service' && $vehicle->service_note)
                                    <span class="table__sub">{{ $vehicle->service_note }}</span>
                                @endif
                            </td>
                            <td class="table__action">
                                <div class="table__actions">
                                    <a class="btn btn--secondary btn--sm"
                                        href="{{ route('admin.vehicles.index', array_merge(request()->query(), ['edit' => $vehicle->id])) }}#form-kendaraan">
                                        Ubah<span class="visually-hidden"> {{ $vehicle->plate_number }}</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" x-data
                                        @submit="if (!confirm(@js("Hapus {$vehicle->name} ({$vehicle->plate_number})? Riwayat pesanannya tetap tersimpan."))) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn--ghost btn--sm" type="submit">
                                            Hapus<span class="visually-hidden"> {{ $vehicle->plate_number }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table__sub">
                                Tidak ada kendaraan yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vehicles->total() > 0)
            <div class="admin-pager">
                <p class="admin-pager__count">
                    Menampilkan <span class="num">{{ $vehicles->firstItem() }}–{{ $vehicles->lastItem() }}</span>
                    dari <span class="num">{{ $vehicles->total() }}</span> unit
                </p>

                {{ $vehicles->withQueryString()->links('vendor.pagination.pagination') }}
            </div>
        @endif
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
        @php
            $isEdit = filled($editingVehicle);
            $selectedType = old('type', $editingVehicle?->type ?? 'mobil');
            $selectedCategory = old('category', $editingVehicle?->category ?? '');
            $selectedTransmission = old('transmission', $editingVehicle?->transmission ?? 'manual');
            $selectedFuel = old('fuel_type', $editingVehicle?->fuel_type ?? 'bensin');
            $selectedStatus = old('status', $editingVehicle?->status === 'service' ? 'service' : 'available');
            $isPublishedChecked = (bool) old('is_published', $isEdit ? $editingVehicle->is_published : true);
        @endphp

        <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="form-title">
                {{ $isEdit ? "Ubah kendaraan · {$editingVehicle->plate_number}" : 'Tambah kendaraan' }}
            </h2>
            <p class="admin-panel__note">Isian bertanda <span class="field__required" aria-hidden="true">*</span>
                wajib
                diisi.</p>
        </header>

        <form class="vehicle-form__layout" id="vehicle-form" method="POST"
            action="{{ $isEdit ? route('admin.vehicles.update', $editingVehicle) : route('admin.vehicles.store') }}"
            enctype="multipart/form-data" x-data="{ status: @js($selectedStatus) }">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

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
                            <legend class="field__label fieldset__legend">Jenis <span class="field__required"
                                    aria-hidden="true">*</span></legend>
                            <div class="segmented segmented--block">
                                <input class="segmented__input visually-hidden" type="radio" id="type-mobil"
                                    name="type" value="mobil" @checked($selectedType === 'mobil') required>
                                <label class="segmented__option" for="type-mobil">Mobil</label>
                                <input class="segmented__input visually-hidden" type="radio" id="type-motor"
                                    name="type" value="motor" @checked($selectedType === 'motor')>
                                <label class="segmented__option" for="type-motor">Motor</label>
                            </div>
                            @error('type')
                                <p class="field__error" id="type-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="field">
                            <label class="field__label" for="category">Kategori <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <div class="field__select">
                                <select class="field__input" id="category" name="category" required>
                                    <option value="" @selected($selectedCategory === '') disabled>Pilih kategori
                                    </option>
                                    <optgroup label="Mobil">
                                        <option value="mpv" @selected($selectedCategory === 'mpv')>MPV</option>
                                        <option value="city-car" @selected($selectedCategory === 'city-car')>City car</option>
                                        <option value="suv" @selected($selectedCategory === 'suv')>SUV</option>
                                    </optgroup>
                                    <optgroup label="Motor">
                                        <option value="skuter-matic" @selected($selectedCategory === 'skuter-matic')>Skuter matic
                                        </option>
                                        <option value="bebek" @selected($selectedCategory === 'bebek')>Bebek</option>
                                        <option value="sport" @selected($selectedCategory === 'sport')>Sport</option>
                                    </optgroup>
                                </select>
                            </div>
                            @error('category')
                                <p class="field__error" id="category-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field form-grid__full">
                            <label class="field__label" for="name">Nama kendaraan <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input" type="text" id="name" name="name" maxlength="80"
                                value="{{ old('name', $editingVehicle?->name) }}" placeholder="Toyota Avanza 2022"
                                aria-describedby="name-hint" required>
                            <p class="field__hint" id="name-hint">Merek, model, dan tahun, seperti yang tampil di
                                katalog.
                            </p>
                            @error('name')
                                <p class="field__error" id="name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="year">Tahun <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input" type="number" id="year" name="year" min="2010"
                                max="{{ now()->year + 1 }}" value="{{ old('year', $editingVehicle?->year) }}"
                                placeholder="2022" required>
                            @error('year')
                                <p class="field__error" id="year-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="color">Warna</label>
                            <input class="field__input" type="text" id="color" name="color" maxlength="40"
                                value="{{ old('color', $editingVehicle?->color) }}" placeholder="Silver metalik">
                            @error('color')
                                <p class="field__error" id="color-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="plate_number">Nomor pelat <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input num" type="text" id="plate_number" name="plate_number"
                                maxlength="15" pattern="[A-Za-z]{1,2} ?[0-9]{1,4} ?[A-Za-z]{0,3}"
                                value="{{ old('plate_number', $editingVehicle?->plate_number) }}"
                                placeholder="BH 1234 AB" autocapitalize="characters" autocomplete="off"
                                aria-describedby="plate_number-hint" required>
                            <p class="field__hint" id="plate_number-hint">Kode wilayah, angka, lalu huruf akhir.</p>
                            @error('plate_number')
                                <p class="field__error" id="plate_number-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="plate_expiry">Masa berlaku pelat <span
                                    class="field__required" aria-hidden="true">*</span></label>
                            <input class="field__input num" type="text" id="plate_expiry" name="plate_expiry"
                                maxlength="5" pattern="(0[1-9]|1[0-2])\.[0-9]{2}" inputmode="decimal"
                                value="{{ old('plate_expiry', $editingVehicle?->plate_expiry) }}" placeholder="09.27"
                                aria-describedby="plate_expiry-hint" required>
                            <p class="field__hint" id="plate_expiry-hint">Bulan.tahun seperti tertulis di bawah pelat.
                            </p>
                            @error('plate_expiry')
                                <p class="field__error" id="plate_expiry-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ---- 02 Spesifikasi ------------------------------------------ --}}
                <section class="form-section" aria-labelledby="sec-spek">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">02</span>
                        <h3 class="form-section__title" id="sec-spek">Spesifikasi</h3>
                        <p class="form-section__desc">Transmisi, kapasitas, dan bahan bakar dipakai untuk filter
                            katalog.
                        </p>
                    </header>

                    <div class="form-grid">
                        <fieldset class="fieldset">
                            <legend class="field__label fieldset__legend">Transmisi <span class="field__required"
                                    aria-hidden="true">*</span></legend>
                            <div class="segmented segmented--block">
                                <input class="segmented__input visually-hidden" type="radio" id="transmission-manual"
                                    name="transmission" value="manual" @checked($selectedTransmission === 'manual') required>
                                <label class="segmented__option" for="transmission-manual">Manual</label>
                                <input class="segmented__input visually-hidden" type="radio" id="transmission-matic"
                                    name="transmission" value="matic" @checked($selectedTransmission === 'matic')>
                                <label class="segmented__option" for="transmission-matic">Matic</label>
                            </div>
                            @error('transmission')
                                <p class="field__error" id="transmission-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="field">
                            <label class="field__label" for="capacity">Kapasitas <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input" type="number" id="capacity" name="capacity" min="1"
                                max="20" value="{{ old('capacity', $editingVehicle?->capacity) }}" placeholder="7"
                                aria-describedby="capacity-hint" required>
                            <p class="field__hint" id="capacity-hint">Jumlah orang termasuk pengemudi. Motor: <span
                                    class="num">2</span>.</p>
                            @error('capacity')
                                <p class="field__error" id="capacity-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="fuel_type">Bahan bakar <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <div class="field__select">
                                <select class="field__input" id="fuel_type" name="fuel_type" required>
                                    <option value="bensin" @selected($selectedFuel === 'bensin')>Bensin</option>
                                    <option value="solar" @selected($selectedFuel === 'solar')>Solar</option>
                                    <option value="listrik" @selected($selectedFuel === 'listrik')>Listrik</option>
                                </select>
                            </div>
                            @error('fuel_type')
                                <p class="field__error" id="fuel_type-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="engine_cc">Isi mesin (cc)</label>
                            <input class="field__input" type="number" id="engine_cc" name="engine_cc" min="50"
                                max="5000" value="{{ old('engine_cc', $editingVehicle?->engine_cc) }}"
                                placeholder="1329">
                            @error('engine_cc')
                                <p class="field__error" id="engine_cc-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field form-grid__full">
                            <label class="field__label" for="luggage">Bagasi</label>
                            <input class="field__input" type="text" id="luggage" name="luggage" maxlength="80"
                                value="{{ old('luggage', $editingVehicle?->luggage) }}"
                                placeholder="3 koper sedang (kursi baris 3 dilipat)">
                            @error('luggage')
                                <p class="field__error" id="luggage-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field form-grid__full">
                            <label class="field__label" for="description">Deskripsi</label>
                            <textarea class="field__input field__input--textarea" id="description" name="description" rows="4"
                                maxlength="600" aria-describedby="description-hint"
                                placeholder="Tiga baris kursi, AC dua blower, kabin dibersihkan setiap selesai sewa.">{{ old('description', $editingVehicle?->description) }}</textarea>
                            <p class="field__hint" id="description-hint">Tampil di halaman detail. Maks. <span
                                    class="num">600</span> karakter.</p>
                            @error('description')
                                <p class="field__error" id="description-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ---- 03 Harga & foto ----------------------------------------- --}}
                <section class="form-section" aria-labelledby="sec-harga">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">03</span>
                        <h3 class="form-section__title" id="sec-harga">Harga &amp; foto</h3>
                        <p class="form-section__desc">Harga berlaku untuk pesanan baru. Pesanan yang sudah dibuat tetap
                            memakai harga lama.</p>
                    </header>

                    <div class="form-grid">
                        <div class="field">
                            <label class="field__label" for="price_per_day">Harga sewa per hari (Rp) <span
                                    class="field__required" aria-hidden="true">*</span></label>
                            <input class="field__input" type="number" id="price_per_day" name="price_per_day"
                                min="10000" step="5000"
                                value="{{ old('price_per_day', $editingVehicle?->price_per_day) }}" placeholder="350000"
                                aria-describedby="price_per_day-hint" required>
                            <p class="field__hint" id="price_per_day-hint">Tanpa titik. Kelipatan <span class="num">Rp
                                    5.000</span>.</p>
                            @error('price_per_day')
                                <p class="field__error" id="price_per_day-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="deposit_amount">Deposit (Rp) <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input" type="number" id="deposit_amount" name="deposit_amount"
                                min="0" step="50000"
                                value="{{ old('deposit_amount', $editingVehicle?->deposit_amount) }}"
                                placeholder="500000" aria-describedby="deposit_amount-hint" required>
                            <p class="field__hint" id="deposit_amount-hint">Dikembalikan saat serah terima. Tidak
                                ditagih
                                kalau penyewa memakai sopir.</p>
                            @error('deposit_amount')
                                <p class="field__error" id="deposit_amount-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field form-grid__full">
                            <label class="field__label" for="images">
                                {{ $isEdit ? 'Tambah foto kendaraan (opsional)' : 'Foto kendaraan' }}
                                @unless ($isEdit)
                                    <span class="field__required" aria-hidden="true">*</span>
                                @endunless
                            </label>
                            <input class="field__input field__input--file" type="file" id="images" name="images[]"
                                accept="image/jpeg,image/png,image/webp" multiple aria-describedby="images-hint"
                                @required(!$isEdit)>
                            <p class="field__hint" id="images-hint">
                                @if ($isEdit && $editingVehicle->images->isNotEmpty())
                                    Saat ini ada <span class="num">{{ $editingVehicle->images->count() }}</span>
                                    foto
                                    tersimpan. Unggah lagi hanya jika ingin menambah foto (maks. total <span
                                        class="num">6</span> foto, <span class="num">2 MB</span>/foto).
                                @else
                                    JPG, PNG, atau WebP. Maks. <span class="num">6</span> foto, <span class="num">2
                                        MB</span> per foto. Foto pertama jadi foto utama di katalog.
                                @endif
                            </p>
                            @error('images')
                                <p class="field__error" id="images-error">{{ $message }}</p>
                            @enderror
                            @error('images.*')
                                <p class="field__error" id="images-item-error">{{ $message }}</p>
                            @enderror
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

                    @if ($isEdit && $editingVehicle->status === 'rented')
                        <p class="field__hint">
                            Unit ini sedang <strong>Disewa</strong>. Perubahan status di bawah tidak akan mengubah
                            status
                            sewa yang sedang berjalan.
                        </p>
                    @endif

                    <fieldset class="fieldset">
                        <legend class="field__label fieldset__legend">Status unit <span class="field__required"
                                aria-hidden="true">*</span></legend>
                        <label class="check">
                            <input class="check__input" type="radio" name="status" value="available"
                                x-model="status" @checked($selectedStatus === 'available') required>
                            <span class="check__text">Tersedia <span class="check__meta">Bisa dipesan di
                                    katalog</span></span>
                        </label>
                        <label class="check">
                            <input class="check__input" type="radio" name="status" value="service" x-model="status"
                                @checked($selectedStatus === 'service')>
                            <span class="check__text">Servis <span class="check__meta">Tidak bisa dipesan sampai
                                    diubah
                                    lagi</span></span>
                        </label>
                        <p class="field__hint">Status <strong>Disewa</strong> diatur otomatis dari pesanan yang sedang
                            berjalan.</p>
                        @error('status')
                            <p class="field__error" id="status-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="field" x-show="status === 'service'">
                        <label class="field__label" for="service_note">Catatan servis</label>
                        <textarea class="field__input field__input--textarea" id="service_note" name="service_note" rows="3"
                            maxlength="160" aria-describedby="service_note-hint" placeholder="Ganti kampas rem, siap 1 Des">{{ old('service_note', $editingVehicle?->service_note) }}</textarea>
                        <p class="field__hint" id="service_note-hint">Tampil di ringkasan admin. Diisi kalau status
                            servis.</p>
                        @error('service_note')
                            <p class="field__error" id="service_note-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <input type="hidden" name="is_published" value="0">
                    <label class="check">
                        <input class="check__input" type="checkbox" name="is_published" value="1"
                            @checked($isPublishedChecked)>
                        <span class="check__text">Tampilkan di katalog <span class="check__meta">Kalau tidak
                                dicentang,
                                unit tersimpan tapi tidak bisa dicari penyewa.</span></span>
                    </label>
                </section>

                <div class="vehicle-form__actions">
                    <button class="btn btn--primary btn--block" type="submit">
                        {{ $isEdit ? 'Simpan perubahan' : 'Simpan kendaraan' }}
                    </button>
                    <a class="btn btn--ghost btn--block" href="{{ route('admin.vehicles.index') }}">Batal</a>
                </div>
            </aside>
        </form>
    </section>
@endsection
