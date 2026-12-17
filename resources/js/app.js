/* ==========================================================================
   app.js — Logika Alpine yang lebih dari ~10 baris
   Dimuat SEBELUM script Alpine (keduanya `defer`), supaya `alpine:init`
   sudah didengarkan saat Alpine mulai.
   Hanya untuk tampilan: harga final dan validasi utama tetap di server (Laravel).
   Laravel: pindah ke resources/js/app.js (Vite).
   ========================================================================== */
import Alpine from "alpinejs";

window.Alpine=Alpine;

document.addEventListener('alpine:init', () => {
  /* ---- Format tampilan ------------------------------------------------- */
  const rupiah = (amount) => 'Rp ' + amount.toLocaleString('id-ID');

  // "2026-11-30" -> "Sen, 30 Nov 2026" (zona waktu lokal, bukan UTC)
  const tanggal = (iso) => {
    if (!iso) return '—';
    return new Date(iso + 'T00:00:00').toLocaleDateString('id-ID', {
      weekday: 'short', day: 'numeric', month: 'short', year: 'numeric',
    });
  };

  // "09:00" -> "09.00"
  const jam = (time) => (time || '').replace(':', '.');

  /* ---- booking.html: ringkasan & perkiraan biaya ----------------------- */
  // Pakai: x-data="bookingForm({ price: 350000, driverFee: 150000, ... })"
  // Laravel: x-data="bookingForm(@js($bookingDefaults))"
  Alpine.data('bookingForm', (initial) => ({
    price: initial.price,
    driverFee: initial.driverFee,
    deliveryFee: initial.deliveryFee,
    pickup: initial.pickup,
    ret: initial.ret,
    time: initial.time,
    locationName: initial.locationName,
    delivery: 'pickup',
    withDriver: false,

    get days() {
      const diff = (new Date(this.ret) - new Date(this.pickup)) / 86400000;
      return diff > 0 ? diff : 0;
    },
    get rentCost() { return this.price * this.days; },
    get driverCost() { return this.withDriver ? this.driverFee * this.days : 0; },
    get deliveryCost() { return this.delivery === 'delivery' ? this.deliveryFee : 0; },
    get total() { return this.rentCost + this.driverCost + this.deliveryCost; },

    rupiah,
    tanggal,
    jam,
  }));
});
Alpine.start();