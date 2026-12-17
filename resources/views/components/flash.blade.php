{{-- ==========================================================================
     partials/flash.html — Pesan flash setelah redirect (sisi penyewa)
     Laravel: resources/views/partials/flash.blade.php, dipanggil @include('partials.flash')
     di bagian atas isi halaman. Controller mengisi:
       ->with('status', '...')  -> notice hijau (berhasil)
       ->with('error', '...')   -> notice merah (gagal / ditolak sistem)
     Komponen: .notice (components.css). Tidak perlu CSS tambahan.
     Contoh pemakaian: pesanan.html (batal / lewat batas bayar)
     ========================================================================== --}}

@if (session('status'))
  <div class="notice notice--ok" role="status">
    <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
    <div class="notice__body">
      <p>{{ session('status') }}</p>
    </div>
  </div>
@endif

@if (session('error'))
  <div class="notice notice--warn" role="alert">
    <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
    <div class="notice__body">
      <p>{{ session('error') }}</p>
    </div>
  </div>
@endif
