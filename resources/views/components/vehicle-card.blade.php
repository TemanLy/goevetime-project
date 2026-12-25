{{-- PARTIAL: partials/vehicle-card.html --}}
{{-- Laravel: resources/views/components/vehicle-card.blade.php --}}
{{-- Pakai: @foreach ($vehicles as $vehicle) <x-vehicle-card :vehicle="$vehicle" /> @endforeach --}}
{{-- Tambahkan .vehicle-card--unavailable kalau status bukan "tersedia" --}}
<article class="card vehicle-card">
    <div class="card__media">
        {{-- DATA: $vehicle->image_url, $vehicle->name --}}
        <img class="vehicle-card__image" src="assets/img/toyota-avanza-2022.jpeg" alt="Toyota Avanza 2022" width="320"
            height="200" loading="lazy">
        {{-- DATA: $vehicle->status --}}
        <span class="badge badge--available vehicle-card__status">Tersedia</span>
    </div>
    <div class="card__body">
        {{-- DATA: $vehicle->type, $vehicle->category --}}
        <p class="eyebrow">Mobil · MPV</p>
        <h3 class="card__title vehicle-card__name">
            {{-- DATA: route('vehicles.show', $vehicle), $vehicle->name --}}
            <a href="detail.html">Toyota Avanza 2022</a>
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
        <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
    </div>
</article>
{{-- /PARTIAL --}}
