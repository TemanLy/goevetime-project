@extends('layouts.admin')
@section('title', 'Pesanan')

@push('styles')
    @vite('resources/css/pages/admin-pesanan.css')
@endpush

@section('content')
    <header class="admin-head">
        <x-flash />
        <div class="admin-head__text">
            {{-- DATA: now()->translatedFormat('l, j F Y') --}}
            <p class="eyebrow num">Minggu, 29 November 2026</p>
            <h1 class="admin-head__title">Pesanan</h1>
        </div>
    </header>

    {{-- @if (session('status')) --}}
    {{-- DATA: session('status'), mis. hasil verifikasi / ubah status --}}
    <div class="notice notice--ok" role="status" hidden>
        <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M5 12l5 5 9-10" />
        </svg>
        <div class="notice__body">
            <p class="notice__title">Pembayaran diterima</p>
            <p>Pesanan <span class="num">LJR-2611-0042</span> sekarang berstatus Dibayar. Tiket sudah dikirim ke WhatsApp
                penyewa.</p>
        </div>
    </div>
    {{-- @endif --}}

    {{-- ================================================================== --}}
    {{-- VERIFIKASI PEMBAYARAN                                              --}}
    {{-- Urut dari yang paling lama menunggu. Target verifikasi 15 menit    --}}
    {{-- (dijanjikan ke penyewa di konfirmasi.html).                        --}}
    {{-- id kartu = kode booking -> tombol "Verifikasi" di dasbor & tabel.  --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" id="verifikasi" aria-labelledby="verify-title">
        <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="verify-title">Perlu verifikasi pembayaran</h2>
            {{-- DATA: $waitingVerification->count() --}}
            <p class="admin-panel__note"><span class="num">3</span> bukti bayar · target <span class="num">15
                    menit</span> per bukti</p>
        </header>

        {{-- @forelse ($waitingVerification as $booking) --}}
        <ol class="verify-list" role="list">
            {{-- LOOP: $waitingVerification as $booking --}}
            {{-- Tambahkan .verify--late kalau menunggu > 15 menit --}}
            <li>
                <article class="verify verify--late" id="LJR-2611-0042" aria-labelledby="verify-0042-title">
                    <header class="verify__head">
                        {{-- DATA: $booking->code --}}
                        <h3 class="verify__code num" id="verify-0042-title"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0042</a></h3>
                        <span class="badge badge--pending">Menunggu verifikasi</span>
                        {{-- DATA: $booking->payment->submitted_at->diffForHumans() --}}
                        <p class="verify__wait verify__wait--late">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="8" />
                                <path d="M12 8v4l3 2" />
                            </svg>
                            <span>Menunggu <span class="num">24 menit</span>, lewat target</span>
                        </p>
                    </header>

                    <div class="verify__body">
                        {{-- DATA: route('admin.bookings.proof', $booking) — file disimpan private, bukan di public/ --}}
                        <a class="verify__proof" href="../assets/img/placeholder-bukti.svg" target="_blank" rel="noopener">
                            <img class="verify__proof-image" src="{{ asset('assets/img/placeholder-bukti.svg') }}"
                                alt="Bukti bayar LJR-2611-0042" width="160" height="200" loading="lazy">
                            <span class="verify__proof-label">Buka bukti<span class="visually-hidden"> LJR-2611-0042 di tab
                                    baru</span></span>
                            {{-- DATA: $booking->payment->proof_mime, proof_size --}}
                            <span class="verify__proof-meta num">JPG · 412 KB</span>
                        </a>

                        <dl class="verify__facts">
                            <div class="verify__fact">
                                <dt class="eyebrow">Penyewa</dt>
                                {{-- DATA: $booking->customer_name, $booking->phone --}}
                                <dd>Rizky Pratama <span class="verify__sub num">0812-5590-5678</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Kendaraan</dt>
                                {{-- DATA: $booking->vehicle->name, plate_number --}}
                                <dd>Toyota Avanza 2022 <span class="verify__sub num">BH 1234 AB</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Jadwal ambil</dt>
                                {{-- DATA: $booking->pickup_date, $booking->pickup_time --}}
                                <dd><span class="num">Sen, 30 Nov</span><span class="verify__sub">Jam <span
                                            class="num">09.00</span></span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Metode</dt>
                                {{-- DATA: $booking->payment->method, bank / e-wallet --}}
                                <dd>Transfer BCA</dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Nama pengirim</dt>
                                {{-- DATA: $booking->payment->payer_name --}}
                                <dd>Rizky Pratama</dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Harus diterima</dt>
                                {{-- DATA: $booking->total_with_unique_code; 3 digit terakhir = $booking->unique_code --}}
                                <dd class="verify__amount num">Rp 1.050.<mark class="verify__unique">042</mark><span
                                        class="visually-hidden"> (kode unik 042)</span></dd>
                            </div>
                        </dl>

                        <div class="verify__actions">
                            {{-- Laravel: action="{{ route('admin.bookings.payment.approve', $booking) }}" --}}
                            <form class="verify__approve" method="POST"
                                action="/admin/bookings/LJR-2611-0042/payment/approve">
                                @csrf
                                <label class="check">
                                    <input class="check__input" type="checkbox" name="amount_matched" value="1"
                                        required>
                                    <span class="check__text"><span>Nominal dan kode unik <span class="num">042</span>
                                            cocok dengan mutasi BCA</span></span>
                                </label>
                                <button class="btn btn--primary btn--block" type="submit">Terima pembayaran</button>
                            </form>

                            {{-- Tolak: <details> supaya tetap bisa dibuka tanpa JS --}}
                            <details class="verify__reject">
                                <summary class="btn btn--ghost btn--sm btn--block">Tolak pembayaran</summary>
                                {{-- Laravel: action="{{ route('admin.bookings.payment.reject', $booking) }}" --}}
                                <form class="verify__reject-form" method="POST"
                                    action="/admin/bookings/LJR-2611-0042/payment/reject">
                                    @csrf
                                    <div class="field">
                                        <label class="field__label" for="reason-0042">Alasan <span class="field__required"
                                                aria-hidden="true">*</span></label>
                                        <div class="field__select">
                                            <select class="field__input" id="reason-0042" name="rejection_reason" required>
                                                <option value="" selected disabled>Pilih alasan</option>
                                                <option value="amount_mismatch">Nominal tidak sesuai</option>
                                                <option value="not_received">Dana belum masuk</option>
                                                <option value="unreadable">Bukti tidak terbaca</option>
                                                <option value="other">Lainnya</option>
                                            </select>
                                        </div>
                                        {{-- @error('rejection_reason') --}}
                                        <p class="field__error" id="reason-0042-error" hidden>Pilih alasan penolakan.</p>
                                    </div>
                                    <div class="field">
                                        <label class="field__label" for="note-0042">Pesan untuk penyewa</label>
                                        <textarea class="field__input field__input--textarea" id="note-0042" name="rejection_note" rows="2"
                                            maxlength="200" aria-describedby="note-0042-hint"></textarea>
                                        <p class="field__hint" id="note-0042-hint">Dikirim lewat WhatsApp. Penyewa bisa
                                            unggah ulang sebelum batas bayar.</p>
                                        {{-- @error('rejection_note') --}}
                                        <p class="field__error" id="note-0042-error" hidden>Pesan maksimal 200 karakter.
                                        </p>
                                    </div>
                                    <button class="btn btn--secondary btn--sm" type="submit">Kirim penolakan</button>
                                </form>
                            </details>
                        </div>
                    </div>
                </article>
            </li>

            <li>
                <article class="verify" id="LJR-2611-0050" aria-labelledby="verify-0050-title">
                    <header class="verify__head">
                        <h3 class="verify__code num" id="verify-0050-title"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0050</a></h3>
                        <span class="badge badge--pending">Menunggu verifikasi</span>
                        <p class="verify__wait">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="8" />
                                <path d="M12 8v4l3 2" />
                            </svg>
                            <span>Menunggu <span class="num">12 menit</span></span>
                        </p>
                    </header>

                    <div class="verify__body">
                        <a class="verify__proof" href="../assets/img/placeholder-bukti.svg" target="_blank"
                            rel="noopener">
                            <img class="verify__proof-image" src="{{ asset('assets/img/placeholder-bukti.svg') }}"
                                alt="Bukti bayar LJR-2611-0050" width="160" height="200" loading="lazy">
                            <span class="verify__proof-label">Buka bukti<span class="visually-hidden"> LJR-2611-0050 di
                                    tab baru</span></span>
                            <span class="verify__proof-meta num">PNG · 286 KB</span>
                        </a>

                        <dl class="verify__facts">
                            <div class="verify__fact">
                                <dt class="eyebrow">Penyewa</dt>
                                <dd>Siti Rahmawati <span class="verify__sub num">0852-6610-3348</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Kendaraan</dt>
                                <dd>Mitsubishi Xpander 2023 <span class="verify__sub num">BH 1409 CF</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Jadwal ambil</dt>
                                <dd><span class="num">Sen, 30 Nov</span><span class="verify__sub">Jam <span
                                            class="num">08.00</span></span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Metode</dt>
                                <dd>QRIS</dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Nama pengirim</dt>
                                <dd>Siti Rahmawati</dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Harus diterima</dt>
                                <dd class="verify__amount num">Rp 800.<mark class="verify__unique">050</mark><span
                                        class="visually-hidden"> (kode unik 050)</span></dd>
                            </div>
                        </dl>

                        <div class="verify__actions">
                            <form class="verify__approve" method="POST"
                                action="/admin/bookings/LJR-2611-0050/payment/approve">
                                @csrf
                                <label class="check">
                                    <input class="check__input" type="checkbox" name="amount_matched" value="1"
                                        required>
                                    <span class="check__text"><span>Nominal dan kode unik <span class="num">050</span>
                                            cocok dengan laporan QRIS</span></span>
                                </label>
                                <button class="btn btn--primary btn--block" type="submit">Terima pembayaran</button>
                            </form>

                            <details class="verify__reject">
                                <summary class="btn btn--ghost btn--sm btn--block">Tolak pembayaran</summary>
                                <form class="verify__reject-form" method="POST"
                                    action="/admin/bookings/LJR-2611-0050/payment/reject">
                                    @csrf
                                    <div class="field">
                                        <label class="field__label" for="reason-0050">Alasan <span
                                                class="field__required" aria-hidden="true">*</span></label>
                                        <div class="field__select">
                                            <select class="field__input" id="reason-0050" name="rejection_reason"
                                                required>
                                                <option value="" selected disabled>Pilih alasan</option>
                                                <option value="amount_mismatch">Nominal tidak sesuai</option>
                                                <option value="not_received">Dana belum masuk</option>
                                                <option value="unreadable">Bukti tidak terbaca</option>
                                                <option value="other">Lainnya</option>
                                            </select>
                                        </div>
                                        {{-- @error('rejection_reason') --}}
                                        <p class="field__error" id="reason-0050-error" hidden>Pilih alasan penolakan.</p>
                                    </div>
                                    <div class="field">
                                        <label class="field__label" for="note-0050">Pesan untuk penyewa</label>
                                        <textarea class="field__input field__input--textarea" id="note-0050" name="rejection_note" rows="2"
                                            maxlength="200" aria-describedby="note-0050-hint"></textarea>
                                        <p class="field__hint" id="note-0050-hint">Dikirim lewat WhatsApp. Penyewa bisa
                                            unggah ulang sebelum batas bayar.</p>
                                        {{-- @error('rejection_note') --}}
                                        <p class="field__error" id="note-0050-error" hidden>Pesan maksimal 200 karakter.
                                        </p>
                                    </div>
                                    <button class="btn btn--secondary btn--sm" type="submit">Kirim penolakan</button>
                                </form>
                            </details>
                        </div>
                    </div>
                </article>
            </li>

            <li>
                <article class="verify" id="LJR-2611-0052" aria-labelledby="verify-0052-title">
                    <header class="verify__head">
                        <h3 class="verify__code num" id="verify-0052-title"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0052</a></h3>
                        <span class="badge badge--pending">Menunggu verifikasi</span>
                        <p class="verify__wait">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="8" />
                                <path d="M12 8v4l3 2" />
                            </svg>
                            <span>Menunggu <span class="num">5 menit</span></span>
                        </p>
                    </header>

                    <div class="verify__body">
                        <a class="verify__proof" href="../assets/img/placeholder-bukti.svg" target="_blank"
                            rel="noopener">
                            <img class="verify__proof-image" src="{{ asset('assets/img/placeholder-bukti.svg') }}"
                                alt="Bukti bayar LJR-2611-0052" width="160" height="200" loading="lazy">
                            <span class="verify__proof-label">Buka bukti<span class="visually-hidden"> LJR-2611-0052 di
                                    tab baru</span></span>
                            <span class="verify__proof-meta num">JPG · 198 KB</span>
                        </a>

                        <dl class="verify__facts">
                            <div class="verify__fact">
                                <dt class="eyebrow">Penyewa</dt>
                                <dd>Andi Saputra <span class="verify__sub num">0821-7733-1902</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Kendaraan</dt>
                                <dd>Yamaha NMAX 2023 <span class="verify__sub num">BH 3388 ZL</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Jadwal ambil</dt>
                                <dd><span class="num">Sen, 30 Nov</span><span class="verify__sub">Jam <span
                                            class="num">10.00</span></span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Metode</dt>
                                <dd>E-wallet · DANA</dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Nama pengirim</dt>
                                {{-- DATA: tampilkan catatan kalau payer_name berbeda dari customer_name --}}
                                <dd>Rina Saputra <span class="verify__sub">Beda dengan nama penyewa</span></dd>
                            </div>
                            <div class="verify__fact">
                                <dt class="eyebrow">Harus diterima</dt>
                                <dd class="verify__amount num">Rp 125.<mark class="verify__unique">052</mark><span
                                        class="visually-hidden"> (kode unik 052)</span></dd>
                            </div>
                        </dl>

                        <div class="verify__actions">
                            <form class="verify__approve" method="POST"
                                action="/admin/bookings/LJR-2611-0052/payment/approve">
                                @csrf
                                <label class="check">
                                    <input class="check__input" type="checkbox" name="amount_matched" value="1"
                                        required>
                                    <span class="check__text"><span>Nominal dan kode unik <span class="num">052</span>
                                            cocok dengan riwayat DANA</span></span>
                                </label>
                                <button class="btn btn--primary btn--block" type="submit">Terima pembayaran</button>
                            </form>

                            <details class="verify__reject">
                                <summary class="btn btn--ghost btn--sm btn--block">Tolak pembayaran</summary>
                                <form class="verify__reject-form" method="POST"
                                    action="/admin/bookings/LJR-2611-0052/payment/reject">
                                    @csrf
                                    <div class="field">
                                        <label class="field__label" for="reason-0052">Alasan <span
                                                class="field__required" aria-hidden="true">*</span></label>
                                        <div class="field__select">
                                            <select class="field__input" id="reason-0052" name="rejection_reason"
                                                required>
                                                <option value="" selected disabled>Pilih alasan</option>
                                                <option value="amount_mismatch">Nominal tidak sesuai</option>
                                                <option value="not_received">Dana belum masuk</option>
                                                <option value="unreadable">Bukti tidak terbaca</option>
                                                <option value="other">Lainnya</option>
                                            </select>
                                        </div>
                                        {{-- @error('rejection_reason') --}}
                                        <p class="field__error" id="reason-0052-error" hidden>Pilih alasan penolakan.</p>
                                    </div>
                                    <div class="field">
                                        <label class="field__label" for="note-0052">Pesan untuk penyewa</label>
                                        <textarea class="field__input field__input--textarea" id="note-0052" name="rejection_note" rows="2"
                                            maxlength="200" aria-describedby="note-0052-hint"></textarea>
                                        <p class="field__hint" id="note-0052-hint">Dikirim lewat WhatsApp. Penyewa bisa
                                            unggah ulang sebelum batas bayar.</p>
                                        {{-- @error('rejection_note') --}}
                                        <p class="field__error" id="note-0052-error" hidden>Pesan maksimal 200 karakter.
                                        </p>
                                    </div>
                                    <button class="btn btn--secondary btn--sm" type="submit">Kirim penolakan</button>
                                </form>
                            </details>
                        </div>
                    </div>
                </article>
            </li>
            {{-- /LOOP --}}
        </ol>
        {{-- @empty --}}
        <div class="empty-state" hidden>
            <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12l5 5 9-10" />
            </svg>
            <p class="empty-state__title">Semua pembayaran sudah diperiksa</p>
            <p>Bukti bayar baru akan muncul di sini begitu penyewa mengunggahnya.</p>
        </div>
        {{-- @endforelse --}}

        <p class="admin-panel__foot">
            Diterima: status jadi <strong>Dibayar</strong> dan tiket dikirim ke WhatsApp penyewa.
            Ditolak: penyewa diberi tahu dan bisa unggah ulang sebelum batas bayar <span class="num">2 jam</span>.
        </p>
    </section>

    {{-- ================================================================== --}}
    {{-- SEMUA PESANAN                                                      --}}
    {{-- Aksi per baris = langkah status berikutnya yang sah:               --}}
    {{--   pending (belum bayar) -> Batalkan        (cancelled)             --}}
    {{--   pending + waiting_verification -> Verifikasi (ke kartu di atas)  --}}
    {{--   paid   -> Serah terima: link ke detail #serah-terima (checklist) --}}
    {{--   active -> Selesaikan   (done)                                    --}}
    {{--   done / cancelled -> tanpa aksi                                   --}}
    {{--   Kode booking = link ke halaman detail (admin.bookings.show)      --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" aria-labelledby="orders-title">
        <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="orders-title">Semua pesanan</h2>
            {{-- DATA: $stats->bookings_this_month --}}
            <p class="admin-panel__note"><span class="num">61</span> pesanan bulan ini</p>
        </header>

        <div class="admin-toolbar admin-toolbar--stack">
            {{-- Laravel: href="{{ route('admin.bookings.index', [...]) }}", aria-current sesuai request('status') / request('payment_status') --}}
            <nav class="tabs" aria-label="Filter status pesanan">
                <ul class="tabs__list" role="list">
                    {{-- DATA: jumlah per status dari $statusCounts --}}
                    <li><a class="tabs__link" href="{{ url('/admin/bookings') }}" aria-current="page">Semua <span
                                class="tabs__count num">128</span></a></li>
                    <li><a class="tabs__link"
                            href="{{ url('/admin/bookings') }}?payment_status=waiting_verification">Perlu verifikasi <span
                                class="tabs__count num">3</span></a></li>
                    <li><a class="tabs__link" href="{{ url('/admin/bookings') }}?status=pending">Menunggu bayar <span
                                class="tabs__count num">5</span></a></li>
                    <li><a class="tabs__link" href="{{ url('/admin/bookings') }}?status=paid">Dibayar <span
                                class="tabs__count num">4</span></a></li>
                    <li><a class="tabs__link" href="{{ url('/admin/bookings') }}?status=active">Berjalan <span
                                class="tabs__count num">11</span></a></li>
                    <li><a class="tabs__link" href="{{ url('/admin/bookings') }}?status=done">Selesai <span
                                class="tabs__count num">98</span></a></li>
                    <li><a class="tabs__link" href="{{ url('/admin/bookings') }}?status=cancelled">Batal <span
                                class="tabs__count num">10</span></a></li>
                </ul>
            </nav>

            {{-- Laravel: action="{{ route('admin.bookings.index') }}" --}}
            <form class="admin-search" method="GET" action="/admin/bookings" role="search">
                {{-- DATA: value = request('status'); kosongkan kalau tab "Semua" --}}
                <input type="hidden" name="status" value="">

                <div class="field__select admin-search__filter">
                    <label class="visually-hidden" for="schedule">Jadwal</label>
                    {{-- DATA: selected sesuai request('schedule') --}}
                    <select class="field__input" id="schedule" name="schedule">
                        <option value="" selected>Semua jadwal</option>
                        <option value="today_pickup">Ambil hari ini</option>
                        <option value="today_return">Kembali hari ini</option>
                        <option value="tomorrow_pickup">Ambil besok</option>
                    </select>
                </div>

                <label class="visually-hidden" for="q">Cari kode booking, nama, atau nomor HP</label>
                {{-- DATA: value = request('q') --}}
                <input class="field__input admin-search__input" type="search" id="q" name="q"
                    placeholder="Kode, nama, atau no. HP" autocomplete="off">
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
        <div class="table-wrap" tabindex="0" role="region" aria-labelledby="orders-title">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Penyewa</th>
                        <th scope="col">Kendaraan</th>
                        <th scope="col">Jadwal</th>
                        <th scope="col" class="table__num">Total</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @forelse ($bookings as $booking) --}}
                    {{-- LOOP: $bookings as $booking --}}
                    {{-- id = kode booking (target link "Lihat" dari dasbor). Pesanan yang
                 menunggu verifikasi tidak diberi id: id-nya dipakai kartu di atas --}}
                    <tr id="LJR-2611-0053">
                        {{-- DATA: $booking->code; link ke route('admin.bookings.show', $booking) --}}
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0053</a></td>
                        {{-- DATA: $booking->customer_name, $booking->phone --}}
                        <td>Dewi Lestari<span class="table__sub num">0813-6602-4471</span></td>
                        {{-- DATA: $booking->vehicle->name, plate_number --}}
                        <td>Honda Brio 2023<span class="table__sub num">BH 1688 CE</span></td>
                        {{-- DATA: $booking->pickup_date, $booking->return_date, $booking->pickup_time --}}
                        <td class="num">1–2 Des<span class="table__sub">Ambil 09.00</span></td>
                        {{-- DATA: $booking->total_with_unique_code --}}
                        <td class="table__num num">Rp 300.053</td>
                        {{-- DATA: $booking->status / payment_status (class badge--pending|paid|active|done|cancelled) --}}
                        {{-- DATA: baris kecil = metode bayar (bank / e-wallet) · batas bayar / jam bukti / tanggal verifikasi --}}
                        <td><span class="badge badge--pending">Menunggu bayar</span><span class="table__sub">Belum bayar ·
                                batas <span class="num">13.10</span></span></td>
                        <td class="table__action">
                            {{-- Laravel: action="{{ route('admin.bookings.status', $booking) }}" --}}
                            <form method="POST" action="/admin/bookings/LJR-2611-0053/status" x-data
                                @submit="if (!confirm('Batalkan LJR-2611-0053? Unit dilepas ke penyewa lain.')) $event.preventDefault()">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button class="btn btn--ghost btn--sm" type="submit">Batalkan<span
                                        class="visually-hidden"> LJR-2611-0053</span></button>
                            </form>
                        </td>
                    </tr>
                    <tr class="table__row--attention">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0052</a></td>
                        <td>Andi Saputra<span class="table__sub num">0821-7733-1902</span></td>
                        <td>Yamaha NMAX 2023<span class="table__sub num">BH 3388 ZL</span></td>
                        <td class="num">30 Nov–1 Des<span class="table__sub">Ambil 10.00</span></td>
                        <td class="table__num num">Rp 125.052</td>
                        <td><span class="badge badge--pending">Menunggu verifikasi</span><span class="table__sub">DANA ·
                                bukti <span class="num">11.37</span></span></td>
                        <td class="table__action"><a class="btn btn--primary btn--sm"
                                href="#LJR-2611-0052">Verifikasi<span class="visually-hidden"> LJR-2611-0052</span></a>
                        </td>
                    </tr>
                    <tr id="LJR-2611-0051">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0051</a></td>
                        <td>Rizky Pratama<span class="table__sub num">0812-5590-5678</span></td>
                        <td>Honda Beat 2023<span class="table__sub num">BH 2046 ZJ</span></td>
                        <td class="num">5–7 Des<span class="table__sub">Ambil 09.00</span></td>
                        <td class="table__num num">Rp 150.051</td>
                        <td><span class="badge badge--pending">Menunggu bayar</span><span class="table__sub">Belum bayar ·
                                batas <span class="num">12.55</span></span></td>
                        <td class="table__action">
                            <form method="POST" action="/admin/bookings/LJR-2611-0051/status" x-data
                                @submit="if (!confirm('Batalkan LJR-2611-0051? Unit dilepas ke penyewa lain.')) $event.preventDefault()">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button class="btn btn--ghost btn--sm" type="submit">Batalkan<span
                                        class="visually-hidden"> LJR-2611-0051</span></button>
                            </form>
                        </td>
                    </tr>
                    <tr class="table__row--attention">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0050</a></td>
                        <td>Siti Rahmawati<span class="table__sub num">0852-6610-3348</span></td>
                        <td>Mitsubishi Xpander 2023<span class="table__sub num">BH 1409 CF</span></td>
                        <td class="num">30 Nov–2 Des<span class="table__sub">Ambil 08.00</span></td>
                        <td class="table__num num">Rp 800.050</td>
                        <td><span class="badge badge--pending">Menunggu verifikasi</span><span class="table__sub">QRIS ·
                                bukti <span class="num">11.30</span></span></td>
                        <td class="table__action"><a class="btn btn--primary btn--sm"
                                href="#LJR-2611-0050">Verifikasi<span class="visually-hidden"> LJR-2611-0050</span></a>
                        </td>
                    </tr>
                    <tr id="LJR-2611-0049">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0049</a></td>
                        <td>Andi Saputra<span class="table__sub num">0821-7733-1902</span></td>
                        <td>Honda Beat 2023<span class="table__sub num">BH 2045 ZJ</span></td>
                        <td class="num">30 Nov–1 Des<span class="table__sub">Ambil 08.00</span></td>
                        <td class="table__num num">Rp 75.049</td>
                        <td><span class="badge badge--cancelled">Dibatalkan</span><span class="table__sub">Belum bayar ·
                                lewat batas bayar</span></td>
                        {{-- Selesai / batal: tidak ada aksi --}}
                        <td class="table__action"></td>
                    </tr>
                    <tr id="LJR-2611-0047">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0047</a></td>
                        <td>Dewi Lestari<span class="table__sub num">0813-6602-4471</span></td>
                        <td>Daihatsu Sigra 2022<span class="table__sub num">BH 1502 AF</span></td>
                        <td class="num">29 Nov–1 Des<span class="table__sub">Ambil hari ini 17.00</span></td>
                        <td class="table__num num">Rp 550.047</td>
                        <td><span class="badge badge--paid">Dibayar</span><span class="table__sub">Mandiri · diverifikasi
                                <span class="num">28 Nov</span></span></td>
                        <td class="table__action">
                            {{-- Serah terima wajib lewat checklist KTP/SIM/deposit di halaman detail --}}
                            {{-- Laravel: href="{{ route('admin.bookings.show', $booking) }}#serah-terima" --}}
                            <a class="btn btn--secondary btn--sm"
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}#serah-terima">Serah terima<span
                                    class="visually-hidden"> LJR-2611-0047</span></a>
                        </td>
                    </tr>
                    <tr class="table__row--attention">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0042</a></td>
                        <td>Rizky Pratama<span class="table__sub num">0812-5590-5678</span></td>
                        <td>Toyota Avanza 2022<span class="table__sub num">BH 1234 AB</span></td>
                        <td class="num">30 Nov–3 Des<span class="table__sub">Ambil 09.00</span></td>
                        <td class="table__num num">Rp 1.050.042</td>
                        <td><span class="badge badge--pending">Menunggu verifikasi</span><span class="table__sub">BCA ·
                                bukti <span class="num">11.18</span></span></td>
                        <td class="table__action"><a class="btn btn--primary btn--sm"
                                href="#LJR-2611-0042">Verifikasi<span class="visually-hidden"> LJR-2611-0042</span></a>
                        </td>
                    </tr>
                    <tr id="LJR-2611-0038">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0038</a></td>
                        <td>Rizky Pratama<span class="table__sub num">0812-5590-5678</span></td>
                        <td>Honda Vario 160 2024<span class="table__sub num">BH 4471 JK</span></td>
                        <td class="num">27–30 Nov<span class="table__sub">Kembali besok 10.00</span></td>
                        <td class="table__num num">Rp 300.038</td>
                        <td><span class="badge badge--active">Berjalan</span><span class="table__sub">BRI · diverifikasi
                                <span class="num">26 Nov</span></span></td>
                        <td class="table__action">
                            <form method="POST" action="/admin/bookings/LJR-2611-0038/status" x-data
                                @submit="if (!confirm('Selesaikan LJR-2611-0038? Pastikan kendaraan sudah diperiksa dan deposit dikembalikan.')) $event.preventDefault()">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="done">
                                <button class="btn btn--secondary btn--sm" type="submit">Selesaikan<span
                                        class="visually-hidden"> LJR-2611-0038</span></button>
                            </form>
                        </td>
                    </tr>
                    <tr id="LJR-2611-0035">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0035</a></td>
                        <td>Siti Rahmawati<span class="table__sub num">0852-6610-3348</span></td>
                        <td>Honda Brio 2023<span class="table__sub num">BH 1688 CE</span></td>
                        <td class="num">26–29 Nov<span class="table__sub">Kembali hari ini 15.00</span></td>
                        <td class="table__num num">Rp 900.035</td>
                        <td><span class="badge badge--active">Berjalan</span><span class="table__sub">QRIS · diverifikasi
                                <span class="num">25 Nov</span></span></td>
                        <td class="table__action">
                            <form method="POST" action="/admin/bookings/LJR-2611-0035/status" x-data
                                @submit="if (!confirm('Selesaikan LJR-2611-0035? Pastikan kendaraan sudah diperiksa dan deposit dikembalikan.')) $event.preventDefault()">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="done">
                                <button class="btn btn--secondary btn--sm" type="submit">Selesaikan<span
                                        class="visually-hidden"> LJR-2611-0035</span></button>
                            </form>
                        </td>
                    </tr>
                    <tr id="LJR-2611-0031">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0031</a></td>
                        <td>Andi Saputra<span class="table__sub num">0821-7733-1902</span></td>
                        <td>Yamaha NMAX 2023<span class="table__sub num">BH 3120 ZK</span></td>
                        <td class="num">27–29 Nov<span class="table__sub">Kembali hari ini 19.30</span></td>
                        <td class="table__num num">Rp 250.031</td>
                        <td><span class="badge badge--active">Berjalan</span><span class="table__sub">OVO · diverifikasi
                                <span class="num">26 Nov</span></span></td>
                        <td class="table__action">
                            <form method="POST" action="/admin/bookings/LJR-2611-0031/status" x-data
                                @submit="if (!confirm('Selesaikan LJR-2611-0031? Pastikan kendaraan sudah diperiksa dan deposit dikembalikan.')) $event.preventDefault()">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="done">
                                <button class="btn btn--secondary btn--sm" type="submit">Selesaikan<span
                                        class="visually-hidden"> LJR-2611-0031</span></button>
                            </form>
                        </td>
                    </tr>
                    <tr id="LJR-2611-0029">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0029</a></td>
                        <td>Dewi Lestari<span class="table__sub num">0813-6602-4471</span></td>
                        <td>Toyota Innova Reborn 2021<span class="table__sub num">BH 1777 AC</span></td>
                        <td class="num">22–25 Nov<span class="table__sub">Kembali 25 Nov</span></td>
                        <td class="table__num num">Rp 1.650.029</td>
                        <td><span class="badge badge--done">Selesai</span><span class="table__sub">BCA · diverifikasi
                                <span class="num">21 Nov</span></span></td>
                        <td class="table__action"></td>
                    </tr>
                    <tr id="LJR-2611-0027">
                        <td class="table__code num"><a
                                href="{{ url('/admin/bookings/LJR-2611-0047') }}">LJR-2611-0027</a></td>
                        <td>Andi Saputra<span class="table__sub num">0821-7733-1902</span></td>
                        <td>Honda Vario 160 2024<span class="table__sub num">BH 4471 JK</span></td>
                        <td class="num">20–21 Nov<span class="table__sub">Kembali 21 Nov</span></td>
                        <td class="table__num num">Rp 100.027</td>
                        <td><span class="badge badge--done">Selesai</span><span class="table__sub">GoPay · diverifikasi
                                <span class="num">19 Nov</span></span></td>
                        <td class="table__action"></td>
                    </tr>
                    {{-- /LOOP --}}
                    {{-- @empty --}}
                    {{-- Tampilkan baris ini (hapus hidden) kalau hasil filter/cari kosong --}}
                    <tr hidden>
                        <td colspan="7">
                            <div class="empty-state">
                                <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="11" cy="11" r="6" />
                                    <path d="M20 20l-4.5-4.5" />
                                </svg>
                                <p class="empty-state__title">Tidak ada pesanan yang cocok</p>
                                <p>Periksa lagi kode booking atau nomor HP, atau pilih tab <a
                                        href="{{ url('/admin/bookings') }}">Semua</a>.</p>
                            </div>
                        </td>
                    </tr>
                    {{-- @endforelse --}}
                </tbody>
            </table>
        </div>

        <div class="admin-pager">
            {{-- DATA: $bookings->firstItem(), $bookings->lastItem(), $bookings->total() --}}
            <p class="admin-pager__count">Menampilkan <span class="num">1–12</span> dari <span
                    class="num">128</span> pesanan</p>

            {{-- PARTIAL: partials/pagination.html --}}
            {{-- Pakai: {{ $bookings->withQueryString()->links('partials.pagination') }} --}}
            <nav class="pagination" aria-label="Halaman hasil">
                <ul class="pagination__list" role="list">
                    <li>
                        <span class="pagination__link pagination__link--step" aria-disabled="true">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19 12H5M11 6l-6 6 6 6" />
                            </svg>
                            <span class="pagination__label">Sebelumnya</span>
                        </span>
                    </li>
                    {{-- LOOP: $elements as $element --}}
                    <li><a class="pagination__link num" href="{{ url('/admin/bookings') }}?page=1"
                            aria-current="page"><span class="visually-hidden">Halaman </span>1</a></li>
                    <li><a class="pagination__link num" href="{{ url('/admin/bookings') }}?page=2"><span
                                class="visually-hidden">Halaman </span>2</a></li>
                    <li><span class="pagination__gap" aria-hidden="true">…</span></li>
                    <li><a class="pagination__link num" href="{{ url('/admin/bookings') }}?page=11"><span
                                class="visually-hidden">Halaman </span>11</a></li>
                    {{-- /LOOP --}}
                    <li>
                        <a class="pagination__link pagination__link--step" href="{{ url('/admin/bookings') }}?page=2"
                            rel="next">
                            <span class="pagination__label">Berikutnya</span>
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </li>
                </ul>
            </nav>
            {{-- /PARTIAL --}}
        </div>
    </section>
@endsection
