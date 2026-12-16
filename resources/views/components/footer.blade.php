<!-- PARTIAL: partials/footer.html -->
<!-- Laravel: resources/views/partials/footer.blade.php -> @include('partials.footer') -->
<footer class="site-footer">
  <div class="container site-footer__inner">
    <div class="site-footer__brand">
      <!-- DATA: config('app.name') -->
      <span class="plate"><span class="plate__number">Lajur</span><span class="plate__expiry">SEWA · JBI</span></span>
      <p>Sewa mobil dan motor harian di Kota Jambi. Lepas kunci atau dengan sopir.</p>
    </div>

    <section class="site-footer__group" aria-labelledby="footer-kontak">
      <h2 class="site-footer__title" id="footer-kontak">Kontak</h2>
      <!-- DATA: config('lajur.address'), config('lajur.phone'), config('lajur.email') -->
      <address class="site-footer__list">
        <span>Jl. Kapten Pattimura No. 12, Telanaipura, Kota Jambi 36124</span>
        <a href="https://wa.me/6281274001234">WhatsApp <span class="num">0812-7400-1234</span></a>
        <a href="mailto:halo@lajur.example">halo@lajur.example</a>
      </address>
    </section>

    <section class="site-footer__group" aria-labelledby="footer-jam">
      <h2 class="site-footer__title" id="footer-jam">Jam operasional</h2>
      <dl class="site-footer__hours">
        <div><dt>Senin–Sabtu</dt><dd class="num">07.00–21.00</dd></div>
        <div><dt>Minggu &amp; libur</dt><dd class="num">08.00–18.00</dd></div>
      </dl>
    </section>

    <nav class="site-footer__group" aria-labelledby="footer-tautan">
      <h2 class="site-footer__title" id="footer-tautan">Tautan</h2>
      <ul class="site-footer__list" role="list">
        <li><a href="katalog.html">Katalog kendaraan</a></li>
        <li><a href="index.html#syarat">Syarat sewa</a></li>
        <li><a href="pesanan.html">Cek pesanan</a></li>
      </ul>
    </nav>
  </div>

  <div class="container site-footer__bottom">
    <!-- DATA: date('Y'), config('app.name') -->
    <p class="num">© 2026 Lajur</p>
    <p>Harga dapat berubah saat musim libur. Harga final tampil di halaman pembayaran.</p>
  </div>
</footer>
<!-- /PARTIAL -->
