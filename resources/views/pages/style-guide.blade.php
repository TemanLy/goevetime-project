<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Style Guide — Lajur</title>
  <link rel="icon" href="assets/icons/favicon.svg" type="image/svg+xml">
  <meta name="description" content="Katalog design token dan komponen dasar template Lajur.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap">

  <link rel="stylesheet" href="css/tokens.css">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/pages/style-guide.css">
</head>
<body>
  <a class="skip-link" href="#konten">Langsung ke konten</a>

  <header class="sg-header">
    <div class="container sg-header__inner">
      <p class="sg-header__brand">Lajur</p>
      <h1>Style guide</h1>
      <p class="sg-header__lead">Design token dan komponen dasar untuk template sewa mobil &amp; motor. Periksa halaman ini dulu sebelum membuat halaman baru, lalu pakai ulang komponen yang sudah ada.</p>
      <p class="sg-header__meta num">v0.1 · 29 Nov 2026</p>
    </div>
  </header>

  <div class="container sg">
    <nav class="sg__nav" aria-label="Daftar isi style guide">
      <ol class="sg-toc" role="list">
        <li><a class="sg-toc__link" href="#warna"><span class="sg-toc__num num">01</span>Warna</a></li>
        <li><a class="sg-toc__link" href="#tipografi"><span class="sg-toc__num num">02</span>Tipografi</a></li>
        <li><a class="sg-toc__link" href="#spacing"><span class="sg-toc__num num">03</span>Spacing &amp; radius</a></li>
        <li><a class="sg-toc__link" href="#tombol"><span class="sg-toc__num num">04</span>Tombol</a></li>
        <li><a class="sg-toc__link" href="#form"><span class="sg-toc__num num">05</span>Form</a></li>
        <li><a class="sg-toc__link" href="#kartu"><span class="sg-toc__num num">06</span>Kartu &amp; tiket</a></li>
        <li><a class="sg-toc__link" href="#badge"><span class="sg-toc__num num">07</span>Badge &amp; pelat</a></li>
        <li><a class="sg-toc__link" href="#pemberitahuan"><span class="sg-toc__num num">08</span>Pemberitahuan</a></li>
      </ol>
    </nav>

    <main class="sg__main" id="konten">

      <!-- ================================================================ -->
      <!-- 01 WARNA                                                          -->
      <!-- ================================================================ -->
      <section class="sg-section" id="warna" aria-labelledby="warna-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">01</p>
          <h2 id="warna-title">Warna</h2>
          <p class="sg-section__lead">Semua warna ada di <code>css/tokens.css</code>. Kuning <code>--signal</code> dipakai sebagai latar atau aksen, tidak pernah sebagai warna teks di atas kertas.</p>
        </header>

        <div class="sg-block">
          <h3 class="sg-block__title">Inti</h3>
          <ul class="swatches" role="list">
            <li class="swatch"><span class="swatch__chip swatch__chip--ink"></span><p class="swatch__name num">--ink</p><p class="swatch__hex num">#1B1F1D</p><p class="swatch__use">Teks utama, tepi tegas</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--paper"></span><p class="swatch__name num">--paper</p><p class="swatch__hex num">#F4F1EA</p><p class="swatch__use">Latar halaman</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--signal"></span><p class="swatch__name num">--signal</p><p class="swatch__hex num">#E8A317</p><p class="swatch__use">CTA utama, fokus, marka</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--road"></span><p class="swatch__name num">--road</p><p class="swatch__hex num">#3D4A44</p><p class="swatch__use">Permukaan gelap</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--ok"></span><p class="swatch__name num">--ok</p><p class="swatch__hex num">#2F7D4F</p><p class="swatch__use">Indikator sukses</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--warn"></span><p class="swatch__name num">--warn</p><p class="swatch__hex num">#C2410C</p><p class="swatch__use">Indikator peringatan</p></li>
          </ul>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Turunan</h3>
          <ul class="swatches" role="list">
            <li class="swatch"><span class="swatch__chip swatch__chip--ink-muted"></span><p class="swatch__name num">--ink-muted</p><p class="swatch__hex num">#5A615C</p><p class="swatch__use">Teks sekunder</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--paper-raised"></span><p class="swatch__name num">--paper-raised</p><p class="swatch__hex num">#FBFAF6</p><p class="swatch__use">Kartu, input</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--paper-sunken"></span><p class="swatch__name num">--paper-sunken</p><p class="swatch__hex num">#EAE6DC</p><p class="swatch__use">Latar media, badge netral</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--line"></span><p class="swatch__name num">--line</p><p class="swatch__hex num">#D6D0C2</p><p class="swatch__use">Garis pemisah</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--line-strong"></span><p class="swatch__name num">--line-strong</p><p class="swatch__hex num">#8A8577</p><p class="swatch__use">Tepi input &amp; kartu</p></li>
            <li class="swatch"><span class="swatch__chip swatch__chip--signal-strong"></span><p class="swatch__name num">--signal-strong</p><p class="swatch__hex num">#C98A0C</p><p class="swatch__use">Hover tombol primary</p></li>
          </ul>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Kontras (WCAG AA: teks ≥ 4.5, non-teks ≥ 3)</h3>
          <div class="contrast">
            <div class="contrast__row"><span class="contrast__sample contrast__sample--ink-paper">Aa</span><span><code>--ink</code> di <code>--paper</code></span><span class="contrast__ratio num">14.77</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--ink-signal">Aa</span><span><code>--ink</code> di <code>--signal</code> (tombol primary)</span><span class="contrast__ratio num">7.68</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--paper-road">Aa</span><span><code>--paper</code> di <code>--road</code></span><span class="contrast__ratio num">8.23</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--muted-paper">Aa</span><span><code>--ink-muted</code> di <code>--paper</code></span><span class="contrast__ratio num">5.64</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--ok">Aa</span><span><code>--ok-strong</code> di <code>--ok-tint</code></span><span class="contrast__ratio num">6.14</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--pending">Aa</span><span><code>--pending-strong</code> di <code>--pending-tint</code></span><span class="contrast__ratio num">6.05</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--warn">Aa</span><span><code>--warn-strong</code> di <code>--warn-tint</code></span><span class="contrast__ratio num">5.84</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--ok-paper">Aa</span><span><code>--ok</code> di <code>--paper</code>: jangan untuk teks</span><span class="contrast__ratio contrast__ratio--fail num">4.47</span></div>
            <div class="contrast__row"><span class="contrast__sample contrast__sample--signal-paper">Aa</span><span><code>--signal</code> di <code>--paper</code>: jangan untuk teks</span><span class="contrast__ratio contrast__ratio--fail num">1.92</span></div>
          </div>
        </div>
      </section>

      <!-- ================================================================ -->
      <!-- 02 TIPOGRAFI                                                      -->
      <!-- ================================================================ -->
      <section class="sg-section" id="tipografi" aria-labelledby="tipografi-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">02</p>
          <h2 id="tipografi-title">Tipografi</h2>
          <p class="sg-section__lead">Tiga keluarga font, masing-masing dengan satu tugas: judul, bacaan, dan angka.</p>
        </header>

        <div class="type-specimen">
          <p class="eyebrow">Display · Barlow Condensed 600 · <code>--font-display</code></p>
          <p class="type-specimen__sample--display">Sewa mobil &amp; motor di Jambi</p>
        </div>
        <div class="type-specimen">
          <p class="eyebrow">Teks · IBM Plex Sans 400/600 · <code>--font-body</code></p>
          <p class="type-specimen__sample--body">Harga sudah termasuk asuransi dasar, dan untuk motor sudah termasuk dua helm. Ambil kendaraan di kantor Lajur, Telanaipura, atau minta diantar ke alamatmu dengan biaya tambahan <strong>Rp 50.000</strong>.</p>
        </div>
        <div class="type-specimen">
          <p class="eyebrow">Angka · IBM Plex Mono · <code>.num</code></p>
          <p class="type-specimen__sample--mono num">Rp 1.050.000 · 30 Nov 2026 · LJR-2611-0042</p>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Skala judul</h3>
          <div class="type-scale">
            <div class="type-scale__item"><p class="eyebrow">h1 / .h1 · 36 → 48px</p><p class="h1">Kendaraan populer</p></div>
            <div class="type-scale__item"><p class="eyebrow">h2 / .h2 · 28 → 36px</p><p class="h2">Cara sewa di Lajur</p></div>
            <div class="type-scale__item"><p class="eyebrow">h3 / .h3 · 22px</p><p class="h3">Toyota Innova Reborn</p></div>
            <div class="type-scale__item"><p class="eyebrow">h4 / .h4 · 18px</p><p class="h4">Syarat dokumen</p></div>
            <div class="type-scale__item"><p class="eyebrow">.eyebrow · Plex Mono 12px</p><p class="eyebrow">Kode booking</p></div>
          </div>
        </div>
      </section>

      <!-- ================================================================ -->
      <!-- 03 SPACING & RADIUS                                               -->
      <!-- ================================================================ -->
      <section class="sg-section" id="spacing" aria-labelledby="spacing-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">03</p>
          <h2 id="spacing-title">Spacing &amp; radius</h2>
          <p class="sg-section__lead">Skala berbasis 4px. Sudut tegas: hanya 2px dan 4px.</p>
        </header>

        <div class="space-scale">
          <div class="space-scale__item"><code>--space-1</code><span class="num">4</span><span class="space-scale__bar space-scale__bar--1"></span></div>
          <div class="space-scale__item"><code>--space-2</code><span class="num">8</span><span class="space-scale__bar space-scale__bar--2"></span></div>
          <div class="space-scale__item"><code>--space-3</code><span class="num">12</span><span class="space-scale__bar space-scale__bar--3"></span></div>
          <div class="space-scale__item"><code>--space-4</code><span class="num">16</span><span class="space-scale__bar space-scale__bar--4"></span></div>
          <div class="space-scale__item"><code>--space-5</code><span class="num">24</span><span class="space-scale__bar space-scale__bar--5"></span></div>
          <div class="space-scale__item"><code>--space-6</code><span class="num">32</span><span class="space-scale__bar space-scale__bar--6"></span></div>
          <div class="space-scale__item"><code>--space-7</code><span class="num">48</span><span class="space-scale__bar space-scale__bar--7"></span></div>
          <div class="space-scale__item"><code>--space-8</code><span class="num">64</span><span class="space-scale__bar space-scale__bar--8"></span></div>
        </div>

        <div class="sg-row">
          <div class="sg-demo"><span class="radius-sample radius-sample--sm num">2px</span><code class="sg-demo__caption">--radius-sm</code></div>
          <div class="sg-demo"><span class="radius-sample radius-sample--md num">4px</span><code class="sg-demo__caption">--radius</code></div>
        </div>
      </section>

      <!-- ================================================================ -->
      <!-- 04 TOMBOL                                                         -->
      <!-- ================================================================ -->
      <section class="sg-section" id="tombol" aria-labelledby="tombol-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">04</p>
          <h2 id="tombol-title">Tombol</h2>
          <p class="sg-section__lead">Pakai <code>&lt;button&gt;</code> untuk aksi dan <code>&lt;a class="btn"&gt;</code> untuk pindah halaman. Dalam satu area cukup ada satu tombol primary.</p>
        </header>

        <div class="sg-block">
          <h3 class="sg-block__title">Varian</h3>
          <div class="sg-row">
            <div class="sg-demo"><button class="btn btn--primary" type="button">Cari kendaraan</button><code class="sg-demo__caption">.btn--primary</code></div>
            <div class="sg-demo"><a class="btn btn--secondary" href="#tombol">Lihat detail</a><code class="sg-demo__caption">.btn--secondary</code></div>
            <div class="sg-demo"><button class="btn btn--dark" type="button">Bayar sekarang</button><code class="sg-demo__caption">.btn--dark</code></div>
            <div class="sg-demo"><button class="btn btn--ghost" type="button">Batalkan</button><code class="sg-demo__caption">.btn--ghost</code></div>
          </div>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Ukuran</h3>
          <div class="sg-row sg-row--start">
            <div class="sg-demo"><button class="btn btn--primary btn--sm" type="button">Sewa</button><code class="sg-demo__caption">.btn--sm · 36px</code></div>
            <div class="sg-demo"><button class="btn btn--primary" type="button">Sewa</button><code class="sg-demo__caption">default · 44px</code></div>
            <div class="sg-demo"><button class="btn btn--primary btn--lg" type="button">Sewa</button><code class="sg-demo__caption">.btn--lg · 52px</code></div>
          </div>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Dengan ikon &amp; keadaan</h3>
          <div class="sg-row">
            <div class="sg-demo">
              <button class="btn btn--primary" type="button">
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/></svg>
                Cari
              </button>
              <code class="sg-demo__caption">ikon di depan</code>
            </div>
            <div class="sg-demo">
              <a class="btn btn--secondary" href="#tombol">
                Lanjut ke pembayaran
                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <code class="sg-demo__caption">ikon di belakang</code>
            </div>
            <div class="sg-demo"><button class="btn btn--primary" type="button" disabled>Tidak tersedia</button><code class="sg-demo__caption">:disabled</code></div>
          </div>
          <div class="sg-demo">
            <button class="btn btn--primary btn--block" type="button">Konfirmasi booking</button>
            <code class="sg-demo__caption">.btn--block: dipakai di mobile dan ringkasan checkout</code>
          </div>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Di atas permukaan gelap</h3>
          <div class="sg-panel sg-panel--dark sg-row">
            <button class="btn btn--primary" type="button">Cari kendaraan</button>
          </div>
        </div>
      </section>

      <!-- ================================================================ -->
      <!-- 05 FORM                                                           -->
      <!-- ================================================================ -->
      <section class="sg-section" id="form" aria-labelledby="form-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">05</p>
          <h2 id="form-title">Form</h2>
          <p class="sg-section__lead">Setiap input punya <code>&lt;label&gt;</code> dan tempat error <code>.field__error</code>. Atribut <code>name</code> memakai snake_case, sama dengan nama kolom database.</p>
        </header>

        <div class="sg-block">
          <h3 class="sg-block__title">Pilihan jenis: <code>.segmented</code></h3>
          <fieldset class="segmented">
            <legend class="visually-hidden">Jenis kendaraan</legend>
            <input class="segmented__input visually-hidden" type="radio" id="sg-type-mobil" name="vehicle_type" value="mobil" checked>
            <label class="segmented__option" for="sg-type-mobil">Mobil</label>
            <input class="segmented__input visually-hidden" type="radio" id="sg-type-motor" name="vehicle_type" value="motor">
            <label class="segmented__option" for="sg-type-motor">Motor</label>
          </fieldset>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Contoh form lengkap</h3>
          <div class="sg-panel">
            <form method="POST" action="/booking" enctype="multipart/form-data">
              <!-- @csrf -->
              <!-- DATA: $vehicle->id -->
              <input type="hidden" name="vehicle_id" value="1">

              <div class="form-grid">
                <div class="field">
                  <label class="field__label" for="customer_name">Nama lengkap <span class="field__required" aria-hidden="true">*</span></label>
                  <input class="field__input" type="text" id="customer_name" name="customer_name" autocomplete="name" placeholder="Sesuai KTP" required>
                  <!-- @error('customer_name') -->
                  <p class="field__error" id="customer_name-error" hidden>Nama lengkap wajib diisi.</p>
                </div>

                <!-- Contoh keadaan error (di Laravel: class & pesan muncul lewat @error) -->
                <div class="field field--invalid">
                  <label class="field__label" for="phone">Nomor HP / WhatsApp <span class="field__required" aria-hidden="true">*</span></label>
                  <input class="field__input" type="tel" id="phone" name="phone" autocomplete="tel" value="0812" aria-invalid="true" aria-describedby="phone-error" required>
                  <!-- @error('phone') -->
                  <p class="field__error" id="phone-error">Nomor HP harus diawali 08 dan berisi 10–13 digit.</p>
                </div>

                <div class="field">
                  <label class="field__label" for="email">Email</label>
                  <input class="field__input" type="email" id="email" name="email" autocomplete="email" placeholder="nama@contoh.com">
                  <p class="field__hint">Bukti booking dikirim ke sini.</p>
                  <p class="field__error" id="email-error" hidden>Format email tidak valid.</p>
                </div>

                <div class="field">
                  <label class="field__label" for="pickup_location">Lokasi ambil <span class="field__required" aria-hidden="true">*</span></label>
                  <div class="field__select">
                    <select class="field__input" id="pickup_location" name="pickup_location" required>
                      <!-- LOOP: $locations as $location -->
                      <option value="kantor-telanaipura">Kantor Lajur, Telanaipura</option>
                      <option value="bandara-sultan-thaha">Bandara Sultan Thaha</option>
                      <option value="terminal-alam-barajo">Terminal Alam Barajo</option>
                      <!-- /LOOP -->
                    </select>
                  </div>
                  <p class="field__error" id="pickup_location-error" hidden>Pilih lokasi pengambilan.</p>
                </div>

                <div class="field">
                  <label class="field__label" for="pickup_date">Tanggal ambil <span class="field__required" aria-hidden="true">*</span></label>
                  <!-- DATA: min = now()->toDateString() -->
                  <input class="field__input" type="date" id="pickup_date" name="pickup_date" min="2026-11-29" value="2026-11-30" required>
                  <p class="field__error" id="pickup_date-error" hidden>Tanggal ambil tidak boleh sebelum hari ini.</p>
                </div>

                <div class="field">
                  <label class="field__label" for="return_date">Tanggal kembali <span class="field__required" aria-hidden="true">*</span></label>
                  <input class="field__input" type="date" id="return_date" name="return_date" min="2026-11-30" value="2026-12-03" required>
                  <p class="field__error" id="return_date-error" hidden>Tanggal kembali harus setelah tanggal ambil.</p>
                </div>

                <div class="field">
                  <label class="field__label" for="id_card_image">Foto KTP <span class="field__required" aria-hidden="true">*</span></label>
                  <input class="field__input field__input--file" type="file" id="id_card_image" name="id_card_image" accept="image/jpeg,image/png" required>
                  <p class="field__hint">JPG atau PNG, maks. 2 MB.</p>
                  <p class="field__error" id="id_card_image-error" hidden>Foto KTP wajib diunggah.</p>
                </div>

                <div class="field">
                  <label class="field__label" for="driver_license_image">Foto SIM A / SIM C <span class="field__required" aria-hidden="true">*</span></label>
                  <input class="field__input field__input--file" type="file" id="driver_license_image" name="driver_license_image" accept="image/jpeg,image/png" required>
                  <p class="field__hint">Tidak perlu kalau memakai sopir.</p>
                  <p class="field__error" id="driver_license_image-error" hidden>Foto SIM wajib diunggah.</p>
                </div>

                <fieldset class="fieldset">
                  <legend class="field__label fieldset__legend">Pengambilan</legend>
                  <label class="check">
                    <input class="check__input" type="radio" name="delivery_option" value="pickup" checked>
                    <span class="check__text">Ambil sendiri di lokasi <span class="check__meta">Gratis</span></span>
                  </label>
                  <label class="check">
                    <input class="check__input" type="radio" name="delivery_option" value="delivery">
                    <span class="check__text">Antar ke alamat <span class="check__meta num">+Rp 50.000</span></span>
                  </label>
                </fieldset>

                <fieldset class="fieldset">
                  <legend class="field__label fieldset__legend">Tambahan</legend>
                  <label class="check">
                    <input class="check__input" type="checkbox" name="with_driver" value="1">
                    <span class="check__text">Pakai sopir <span class="check__meta num">+Rp 150.000/hari</span></span>
                  </label>
                </fieldset>

                <div class="field form-grid__full">
                  <label class="field__label" for="notes">Catatan</label>
                  <textarea class="field__input field__input--textarea" id="notes" name="notes" placeholder="Contoh: jemput di Jl. Kapten Pattimura no. 12"></textarea>
                  <p class="field__error" id="notes-error" hidden>Catatan maksimal 500 karakter.</p>
                </div>

                <div class="form-actions form-grid__full">
                  <button class="btn btn--primary" type="submit">Lanjut ke pembayaran</button>
                  <a class="btn btn--ghost" href="#form">Kembali</a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </section>

      <!-- ================================================================ -->
      <!-- 06 KARTU & TIKET                                                  -->
      <!-- ================================================================ -->
      <section class="sg-section" id="kartu" aria-labelledby="kartu-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">06</p>
          <h2 id="kartu-title">Kartu &amp; tiket</h2>
          <p class="sg-section__lead">Kartu memakai garis tepi 1px, tanpa bayangan. <code>.vehicle-card</code> dipasang bersama <code>.card</code>, jadi tidak perlu menulis style baru.</p>
        </header>

        <div class="sg-grid sg-grid--3">
          <!-- Kartu dasar -->
          <article class="card">
            <div class="card__body">
              <p class="eyebrow">Syarat</p>
              <h3 class="card__title">Sewa mobil lepas kunci</h3>
              <ul class="card__list">
                <li>KTP asli domisili Jambi</li>
                <li>SIM A aktif</li>
                <li>Deposit <span class="num">Rp 500.000</span>, dikembalikan saat kendaraan kembali</li>
              </ul>
            </div>
            <div class="card__footer">
              <a href="#kartu">Baca syarat lengkap</a>
            </div>
          </article>

          <!-- LOOP: $vehicles as $vehicle -->
          <!-- PARTIAL: partials/vehicle-card.html -->
          <article class="card vehicle-card">
            <div class="card__media">
              <!-- DATA: $vehicle->image_url, $vehicle->name -->
              <img class="vehicle-card__image" src="assets/img/placeholder-mobil.svg" alt="Toyota Avanza 2022" width="320" height="200" loading="lazy">
              <!-- DATA: $vehicle->status -->
              <span class="badge badge--available vehicle-card__status">Tersedia</span>
            </div>
            <div class="card__body">
              <!-- DATA: $vehicle->type, $vehicle->category -->
              <p class="eyebrow">Mobil · MPV</p>
              <h3 class="card__title vehicle-card__name">
                <!-- DATA: route('vehicles.show', $vehicle), $vehicle->name -->
                <a href="detail.html">Toyota Avanza 2022</a>
              </h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  <!-- DATA: $vehicle->transmission -->
                  Manual
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  <!-- DATA: $vehicle->capacity -->
                  7 kursi
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
                  <span class="visually-hidden">Bahan bakar:</span>
                  <!-- DATA: $vehicle->fuel_type -->
                  Bensin
                </li>
              </ul>
            </div>
            <div class="card__footer">
              <p class="vehicle-card__price">
                <!-- DATA: $vehicle->price_per_day (format Rupiah) -->
                <span class="vehicle-card__amount num">Rp 350.000</span>
                <span class="vehicle-card__unit">/hari</span>
              </p>
              <a class="btn btn--primary btn--sm" href="detail.html">Sewa</a>
            </div>
          </article>
          <!-- /PARTIAL -->

          <!-- PARTIAL: partials/vehicle-card.html (keadaan: sedang disewa) -->
          <article class="card vehicle-card vehicle-card--unavailable">
            <div class="card__media">
              <img class="vehicle-card__image" src="assets/img/placeholder-motor.svg" alt="Honda Beat" width="320" height="200" loading="lazy">
              <span class="badge badge--rented vehicle-card__status">Disewa</span>
            </div>
            <div class="card__body">
              <p class="eyebrow">Motor · Matic</p>
              <h3 class="card__title vehicle-card__name"><a href="detail.html">Honda Beat</a></h3>
              <ul class="vehicle-card__specs" role="list">
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="5" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="18" cy="5" r="1.5"/><circle cx="6" cy="19" r="1.5"/><circle cx="12" cy="19" r="1.5"/><path d="M6 6.5v11M12 6.5v11M18 6.5V12H6"/></svg>
                  <span class="visually-hidden">Transmisi:</span>
                  Matic
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 19c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 5.5a3 3 0 0 1 0 5M18 13.5c1.8.8 3 2.8 3 5.5"/></svg>
                  <span class="visually-hidden">Kapasitas:</span>
                  2 orang
                </li>
                <li class="vehicle-card__spec">
                  <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v15M3 20h13M5 10h9M14 8l3 2v7a1.5 1.5 0 0 0 3 0V8l-3-3"/></svg>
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
              <a class="btn btn--secondary btn--sm" href="detail.html">Lihat jadwal</a>
            </div>
          </article>
          <!-- /PARTIAL -->
          <!-- /LOOP -->
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Tiket booking: <code>.ticket</code></h3>
          <!-- PARTIAL: partials/booking-ticket.html -->
          <article class="ticket" aria-labelledby="ticket-code">
            <div class="ticket__body">
              <div class="ticket__main">
                <header class="ticket__header">
                  <p class="eyebrow">Tiket sewa · Lajur</p>
                  <!-- DATA: $booking->status -->
                  <span class="badge badge--paid">Dibayar</span>
                </header>
                <!-- DATA: $booking->vehicle->name -->
                <h3 class="ticket__vehicle">Toyota Avanza 2022</h3>
                <!-- DATA: $booking->vehicle->plate_number, $booking->vehicle->plate_expiry -->
                <span class="plate">
                  <span class="plate__number">BH 1234 AB</span>
                  <span class="plate__expiry">09.27</span>
                </span>
                <dl class="ticket__details">
                  <div class="ticket__item">
                    <dt class="eyebrow">Ambil</dt>
                    <!-- DATA: $booking->pickup_date -->
                    <dd class="ticket__value num">Sen, 30 Nov 2026 · 09.00</dd>
                  </div>
                  <div class="ticket__item">
                    <dt class="eyebrow">Kembali</dt>
                    <!-- DATA: $booking->return_date -->
                    <dd class="ticket__value num">Kam, 3 Des 2026 · 09.00</dd>
                  </div>
                  <div class="ticket__item">
                    <dt class="eyebrow">Lokasi</dt>
                    <!-- DATA: $booking->pickup_location -->
                    <dd class="ticket__value">Kantor Lajur, Telanaipura</dd>
                  </div>
                  <div class="ticket__item">
                    <dt class="eyebrow">Durasi</dt>
                    <!-- DATA: $booking->duration_days -->
                    <dd class="ticket__value num">3 hari</dd>
                  </div>
                </dl>
              </div>
              <div class="ticket__tear" aria-hidden="true"></div>
              <div class="ticket__stub">
                <div class="ticket__stub-group">
                  <p class="eyebrow">Kode booking</p>
                  <!-- DATA: $booking->code -->
                  <p class="ticket__code num" id="ticket-code">LJR-2611-0042</p>
                </div>
                <div class="ticket__stub-group">
                  <p class="eyebrow">Total dibayar</p>
                  <!-- DATA: $booking->total_price (format Rupiah) -->
                  <p class="ticket__total num">Rp 1.050.000</p>
                </div>
                <div class="ticket__barcode" aria-hidden="true"></div>
              </div>
            </div>
          </article>
          <!-- /PARTIAL -->
        </div>
      </section>

      <!-- ================================================================ -->
      <!-- 07 BADGE & PELAT                                                  -->
      <!-- ================================================================ -->
      <section class="sg-section" id="badge" aria-labelledby="badge-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">07</p>
          <h2 id="badge-title">Badge &amp; pelat</h2>
          <p class="sg-section__lead">Status pesanan selalu memakai lima class yang sama, baik di halaman user maupun admin.</p>
        </header>

        <div class="sg-block">
          <h3 class="sg-block__title">Status pesanan</h3>
          <div class="sg-row sg-row--start">
            <div class="sg-demo"><span class="badge badge--pending">Menunggu bayar</span><code class="sg-demo__caption">.badge--pending</code></div>
            <div class="sg-demo"><span class="badge badge--paid">Dibayar</span><code class="sg-demo__caption">.badge--paid</code></div>
            <div class="sg-demo"><span class="badge badge--active">Berjalan</span><code class="sg-demo__caption">.badge--active</code></div>
            <div class="sg-demo"><span class="badge badge--done">Selesai</span><code class="sg-demo__caption">.badge--done</code></div>
            <div class="sg-demo"><span class="badge badge--cancelled">Dibatalkan</span><code class="sg-demo__caption">.badge--cancelled</code></div>
          </div>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Ketersediaan kendaraan</h3>
          <div class="sg-row sg-row--start">
            <div class="sg-demo"><span class="badge badge--available">Tersedia</span><code class="sg-demo__caption">.badge--available</code></div>
            <div class="sg-demo"><span class="badge badge--rented">Disewa</span><code class="sg-demo__caption">.badge--rented</code></div>
            <div class="sg-demo"><span class="badge badge--service">Servis</span><code class="sg-demo__caption">.badge--service</code></div>
          </div>
        </div>

        <div class="sg-block">
          <h3 class="sg-block__title">Pelat nomor: <code>.plate</code></h3>
          <div class="sg-row">
            <span class="plate"><span class="plate__number">BH 1234 AB</span><span class="plate__expiry">09.27</span></span>
            <span class="plate"><span class="plate__number">BH 5521 KC</span><span class="plate__expiry">03.29</span></span>
            <div class="sg-demo"><span class="plate plate--sm"><span class="plate__number">BH 1234 AB</span><span class="plate__expiry">09.27</span></span><code class="sg-demo__caption">.plate--sm (tabel admin)</code></div>
          </div>
        </div>
      <section class="sg-section" id="pemberitahuan" aria-labelledby="pemberitahuan-title">
        <header class="sg-section__header">
          <p class="sg-section__index num">08</p>
          <h2 id="pemberitahuan-title">Pemberitahuan</h2>
          <p class="sg-section__lead"><code>.notice</code> untuk pesan di dalam halaman, <code>.ticket__note</code> untuk pesan status di tiket ringkas. Warna selalu dibarengi ikon dan judul yang jelas.</p>
        </header>

        <div class="sg-block">
          <h3 class="sg-block__title">Notice: <code>.notice--pending</code>, <code>--ok</code>, <code>--warn</code></h3>
          <div class="sg-grid">
            <div class="notice notice--pending">
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l2.5 2.5"/></svg>
              <div class="notice__body">
                <p class="notice__title">Bayar sebelum <span class="num">Min, 29 Nov 2026 · 16.20 WIB</span></p>
                <p>Batas bayar di checkout.</p>
              </div>
            </div>
            <div class="notice notice--ok">
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
              <div class="notice__body">
                <p class="notice__title">Bukti bayar sudah kami terima</p>
                <p>Konfirmasi dan pesan flash berhasil.</p>
              </div>
            </div>
            <div class="notice notice--warn">
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
              <div class="notice__body">
                <p class="notice__title">Bukti bayar sebelumnya ditolak: bukti tidak terbaca</p>
                <p>Catatan petugas: “Foto buram, nominal dan tanggal transfer tidak terlihat.” Dipakai di checkout saat <code>payment_status = rejected</code>.</p>
              </div>
            </div>
            <div class="notice notice--warn">
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
              <div class="notice__body">
                <p class="notice__title">Ada <span class="num">2</span> isian yang perlu diperbaiki</p>
                <ul class="notice__list" role="list">
                  <li><a href="#pemberitahuan">NIK harus 16 digit angka.</a></li>
                  <li><a href="#pemberitahuan">Foto KTP wajib diunggah.</a></li>
                </ul>
                <p><code>.notice__list</code>: ringkasan error di atas form panjang (booking).</p>
              </div>
            </div>
          </div>
        </div>
        <div class="sg-block">
          <h3 class="sg-block__title">Pesan flash: <code>partials/flash.html</code></h3>
          <p><code>session('status')</code> memakai <code>.notice--ok</code>, <code>session('error')</code> memakai <code>.notice--warn</code>. Dipasang di bagian atas isi halaman (contoh di <code>pesanan.html</code>, ber-<code>hidden</code>).</p>
          <div class="sg-grid">
            <div class="notice notice--ok">
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>
              <div class="notice__body">
                <p>Pesanan <span class="num">LJR-2611-0051</span> dibatalkan. Unit dilepas untuk penyewa lain.</p>
              </div>
            </div>
            <div class="notice notice--warn">
              <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4.5M12 16v.01"/></svg>
              <div class="notice__body">
                <p>Batas bayar <span class="num">LJR-2611-0051</span> sudah lewat, jadi pesanan dibatalkan otomatis. Silakan pesan ulang.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>
  </div>

  <footer class="sg-footer">
    <div class="container">
      <p>Lajur · Template front-end. Halaman ini tidak ikut dipindahkan ke Laravel.</p>
    </div>
  </footer>
</body>
</html>
