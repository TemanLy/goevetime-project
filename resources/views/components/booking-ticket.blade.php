{{-- PARTIAL: partials/booking-ticket.html --}}
{{-- Laravel: resources/views/components/booking-ticket.blade.php --}}
{{-- Pakai: <x-booking-ticket :booking="$booking" /> --}}
<article class="ticket" aria-labelledby="ticket-code">
  <div class="ticket__body">
    <div class="ticket__main">
      <header class="ticket__header">
        <p class="eyebrow">Tiket sewa · Goevetime</p>
        {{-- DATA: $booking->status (class: badge--pending / --paid / --active / --done / --cancelled) --}}
        <span class="badge badge--paid">Dibayar</span>
      </header>
      {{-- DATA: $booking->vehicle->name --}}
      <h3 class="ticket__vehicle">Toyota Avanza 2022</h3>
      {{-- DATA: $booking->vehicle->plate_number, $booking->vehicle->plate_expiry --}}
      <span class="plate">
        <span class="plate__number">BH 1234 AB</span>
        <span class="plate__expiry">09.27</span>
      </span>
      <dl class="ticket__details">
        <div class="ticket__item">
          <dt class="eyebrow">Ambil</dt>
          {{-- DATA: $booking->pickup_date --}}
          <dd class="ticket__value num">Sen, 30 Nov 2026 · 09.00</dd>
        </div>
        <div class="ticket__item">
          <dt class="eyebrow">Kembali</dt>
          {{-- DATA: $booking->return_date --}}
          <dd class="ticket__value num">Kam, 3 Des 2026 · 09.00</dd>
        </div>
        <div class="ticket__item">
          <dt class="eyebrow">Lokasi</dt>
          {{-- DATA: $booking->pickup_location --}}
          <dd class="ticket__value">Kantor Goevetime, Telanaipura</dd>
        </div>
        <div class="ticket__item">
          <dt class="eyebrow">Durasi</dt>
          {{-- DATA: $booking->duration_days --}}
          <dd class="ticket__value num">3 hari</dd>
        </div>
      </dl>
    </div>
    <div class="ticket__tear" aria-hidden="true"></div>
    <div class="ticket__stub">
      <div class="ticket__stub-group">
        <p class="eyebrow">Kode booking</p>
        {{-- DATA: $booking->code --}}
        <p class="ticket__code num" id="ticket-code">LJR-2611-0042</p>
      </div>
      <div class="ticket__stub-group">
        <p class="eyebrow">Total dibayar</p>
        {{-- DATA: $booking->total_price (format Rupiah) --}}
        <p class="ticket__total num">Rp 1.050.000</p>
      </div>
      <div class="ticket__barcode" aria-hidden="true"></div>
    </div>
  </div>
</article>
{{-- /PARTIAL --}}
