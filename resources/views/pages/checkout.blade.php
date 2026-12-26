@extends('layouts.frontend')

@section('title', 'Pembayaran')
@section('description', 'Pilih metode pembayaran dan kirim bukti bayar untuk pesanan sewa kendaraan di Goevetime.')

@push('styles')
    @vite('resources/css/pages/checkout.css')
@endpush

@section('content')
    @php
        $totalWithUnique =
            $booking->total_with_unique_code ?? ($booking->total_price ?? 0) + ($booking->unique_code ?? 0);
        $formattedTotal = number_format($totalWithUnique, 0, ',', '.');
        $amountPrefix = substr($formattedTotal, 0, -3);
        $amountUnique = substr($formattedTotal, -3);

        $rejectionLabels = [
            'amount_mismatch' => 'nominal tidak sesuai',
            'not_received' => 'dana belum masuk',
            'unreadable' => 'bukti tidak terbaca',
            'other' => 'lainnya',
        ];

        $badgeLabel = $booking->payment_status === 'rejected' ? 'Pembayaran ditolak' : 'Menunggu bayar';

        $bankAccounts = config('goevetime.bank_accounts', [
            ['code' => 'bca', 'bank' => 'BCA', 'number' => '055 123 4567', 'holder' => 'PT Goevetime Sewa Nusantara'],
            [
                'code' => 'mandiri',
                'bank' => 'Mandiri',
                'number' => '110 001 234 5678',
                'holder' => 'PT Goevetime Sewa Nusantara',
            ],
            [
                'code' => 'bri',
                'bank' => 'BRI',
                'number' => '0345 01 000123 30 1',
                'holder' => 'PT Goevetime Sewa Nusantara',
            ],
        ]);

        $ewalletNumber = config('goevetime.ewallet_number', '0812 7400 1234');
        $ewalletHolder = config('goevetime.ewallet_holder', 'Goevetime Sewa Jambi');
        $ewalletClean = preg_replace('/\D/', '', $ewalletNumber);

        $fallbackImg =
            strtolower($booking->vehicle->type ?? '') === 'motor'
                ? 'assets/img/placeholder-motor.svg'
                : 'assets/img/placeholder-mobil.svg';
    @endphp

    <header class="page-head">
        <div class="container page-head__inner">
            <ol class="progress-steps" role="list" aria-label="Tahapan pemesanan">
                <li class="progress-steps__item progress-steps__item--done">
                    <span class="progress-steps__num num" aria-hidden="true">1</span>
                    <span class="progress-steps__label">Pilih kendaraan</span>
                    <span class="visually-hidden">(selesai)</span>
                </li>
                <li class="progress-steps__item progress-steps__item--done">
                    <span class="progress-steps__num num" aria-hidden="true">2</span>
                    <span class="progress-steps__label">Data penyewa</span>
                    <span class="visually-hidden">(selesai)</span>
                </li>
                <li class="progress-steps__item progress-steps__item--current" aria-current="step">
                    <span class="progress-steps__num num" aria-hidden="true">3</span>
                    <span class="progress-steps__label">Pembayaran</span>
                </li>
                <li class="progress-steps__item">
                    <span class="progress-steps__num num" aria-hidden="true">4</span>
                    <span class="progress-steps__label">Konfirmasi</span>
                </li>
            </ol>
            <h1 class="page-head__title">Pembayaran</h1>
            <div class="page-head__meta">
                <p class="page-head__eyebrow eyebrow">Kode booking</p>
                <p class="checkout__code num">{{ $booking->code }}</p>
                <span class="badge badge--pending">{{ $badgeLabel }}</span>
            </div>
        </div>
    </header>

    <div class="container checkout" x-data="{ method: @js(old('payment_method', 'bank_transfer')), provider: @js(old('payment_provider', '')), copied: '' }">

        <div class="checkout__main">
            @if ($booking->payment_status === 'rejected')
                <div class="notice notice--warn" role="alert">
                    <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <path d="M12 8v4.5M12 16v.01" />
                    </svg>
                    <div class="notice__body">
                        <p class="notice__title">
                            Bukti bayar sebelumnya ditolak:
                            {{ $rejectionLabels[$booking->payment?->rejection_reason] ?? 'lainnya' }}
                        </p>
                        @if ($booking->payment?->rejection_note)
                            <p>Catatan petugas: “{{ $booking->payment->rejection_note }}”</p>
                        @endif
                        <p>Unggah ulang bukti yang jelas di bawah. Kalau sudah transfer, tidak perlu transfer lagi; cukup
                            kirim ulang buktinya.</p>
                    </div>
                </div>
            @endif

            @if ($booking->payment_deadline)
                <div class="notice notice--pending" role="status">
                    <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <path d="M12 8v4l2.5 2.5" />
                    </svg>
                    <div class="notice__body">
                        <p class="notice__title">
                            Bayar sebelum <span
                                class="num">{{ \Carbon\Carbon::parse($booking->payment_deadline)->translatedFormat('D, j M Y · H.i') }}
                                WIB</span>
                        </p>
                        <p>Unit ditahan untuk Anda selama <span class="num">2 jam</span>. Lewat dari itu, pesanan
                            otomatis dibatalkan dan kendaraan dilepas ke penyewa lain.</p>
                    </div>
                </div>
            @endif

            <form class="checkout__form" id="payment-form" method="POST"
                action="{{ route('bookings.payment.store', $booking) }}" enctype="multipart/form-data">
                @csrf

                {{-- ---- 01 Metode bayar ------------------------------------------- --}}
                <section class="form-section" aria-labelledby="sec-metode">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">01</span>
                        <h2 class="form-section__title" id="sec-metode">Metode bayar</h2>
                        <p class="form-section__desc">Semua metode dicek manual oleh petugas, biasanya kurang dari <span
                                class="num">15 menit</span> di jam operasional.</p>
                    </header>

                    <fieldset class="fieldset">
                        <legend class="visually-hidden">Pilih metode bayar</legend>
                        <div class="choice-group choice-group--3">
                            <label class="choice">
                                <input class="check__input" type="radio" name="payment_method" value="bank_transfer"
                                    x-model="method" @change="provider = ''" @checked(old('payment_method', 'bank_transfer') === 'bank_transfer')>
                                <span class="choice__body">
                                    <span class="choice__title">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M3 10l9-6 9 6M5 10v8M10 10v8M14 10v8M19 10v8M3 20h18" />
                                        </svg>
                                        Transfer bank
                                    </span>
                                    <span class="choice__meta">BCA, Mandiri, BRI</span>
                                </span>
                            </label>
                            <label class="choice">
                                <input class="check__input" type="radio" name="payment_method" value="qris"
                                    x-model="method" @change="provider = ''" @checked(old('payment_method') === 'qris')>
                                <span class="choice__body">
                                    <span class="choice__title">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 18h2v2h-2zM14 18h2M18 14h2" />
                                        </svg>
                                        QRIS
                                    </span>
                                    <span class="choice__meta">Semua aplikasi bank &amp; e-wallet</span>
                                </span>
                            </label>
                            <label class="choice">
                                <input class="check__input" type="radio" name="payment_method" value="ewallet"
                                    x-model="method" @change="provider = ''" @checked(old('payment_method') === 'ewallet')>
                                <span class="choice__body">
                                    <span class="choice__title">
                                        <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M4 7h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7zM4 7l11-3v3M16 13.5h1" />
                                        </svg>
                                        E-wallet
                                    </span>
                                    <span class="choice__meta">GoPay, OVO, DANA</span>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="field__error" id="payment_method-error">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <div class="pay-info" x-show="method === 'bank_transfer'">
                        <h3 class="pay-info__title">Transfer bank</h3>
                        <p>Transfer <strong>tepat</strong> sesuai jumlah di bawah. Tiga digit terakhir adalah kode unik
                            pesanan Anda.</p>
                        <p class="pay-info__amount num">Rp {{ $amountPrefix }}<mark
                                class="pay-info__unique">{{ $amountUnique }}</mark></p>
                        <ul class="pay-info__accounts" role="list">
                            @foreach ($bankAccounts as $account)
                                @php
                                    $accountCode = $account['code'] ?? strtolower($account['bank']);
                                    $cleanNumber = preg_replace('/\D/', '', $account['number']);
                                @endphp
                                <li class="pay-info__account">
                                    <div>
                                        <p class="eyebrow">{{ $account['bank'] }}</p>
                                        <p class="pay-info__number num">{{ $account['number'] }}</p>
                                        <p class="pay-info__holder">a.n. {{ $account['holder'] }}</p>
                                    </div>
                                    <button class="btn btn--secondary btn--sm" type="button" hidden
                                        :hidden="false"
                                        @click="navigator.clipboard.writeText('{{ $cleanNumber }}'); copied = '{{ $accountCode }}'">
                                        <span
                                            x-text="copied === '{{ $accountCode }}' ? 'Tersalin' : 'Salin'">Salin</span>
                                        <span class="visually-hidden">nomor rekening {{ $account['bank'] }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pay-info pay-info--qris" x-show="method === 'qris'">
                        <h3 class="pay-info__title">QRIS</h3>
                        <img class="pay-info__qr"
                            src="{{ $booking->qris_image_url ? asset($booking->qris_image_url) : asset('assets/img/placeholder-qris.svg') }}"
                            alt="Kode QRIS untuk membayar pesanan {{ $booking->code }}" width="200" height="200">
                        <ol class="pay-info__steps">
                            <li>Buka aplikasi m-banking atau e-wallet, pilih <strong>Bayar / Scan QR</strong>.</li>
                            <li>Pindai kode di samping. Nama merchant: <strong>Goevetime Sewa Jambi</strong>.</li>
                            <li>Masukkan jumlah <span class="num">Rp {{ $formattedTotal }}</span>, lalu simpan
                                tangkapan layar bukti bayar.</li>
                        </ol>
                    </div>

                    <div class="pay-info" x-show="method === 'ewallet'">
                        <h3 class="pay-info__title">E-wallet</h3>
                        <p>Kirim ke nomor di bawah lewat GoPay, OVO, atau DANA sebesar <span class="num">Rp
                                {{ $formattedTotal }}</span>.</p>
                        <ul class="pay-info__accounts" role="list">
                            <li class="pay-info__account">
                                <div>
                                    <p class="eyebrow">GoPay · OVO · DANA</p>
                                    <p class="pay-info__number num">{{ $ewalletNumber }}</p>
                                    <p class="pay-info__holder">a.n. {{ $ewalletHolder }}</p>
                                </div>
                                <button class="btn btn--secondary btn--sm" type="button" hidden :hidden="false"
                                    @click="navigator.clipboard.writeText('{{ $ewalletClean }}'); copied = 'ewallet'">
                                    <span x-text="copied === 'ewallet' ? 'Tersalin' : 'Salin'">Salin</span>
                                    <span class="visually-hidden">nomor e-wallet</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </section>

                {{-- ---- 02 Bukti bayar -------------------------------------------- --}}
                <section class="form-section" aria-labelledby="sec-bukti">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">02</span>
                        <h2 class="form-section__title" id="sec-bukti">Bukti bayar</h2>
                        <p class="form-section__desc">Unggah setelah transfer berhasil. Bisa juga diunggah nanti dari
                            halaman Pesanan saya.</p>
                    </header>

                    <div class="form-grid">
                        <div class="field form-grid__full" x-show="method !== 'qris'">
                            <label class="field__label" for="payment_provider">
                                <span x-text="method === 'ewallet' ? 'E-wallet yang dipakai' : 'Rekening tujuan'">Rekening
                                    tujuan / e-wallet yang dipakai</span>
                                <span class="field__required" aria-hidden="true">*</span>
                            </label>
                            <div class="field__select">
                                <select class="field__input" id="payment_provider" name="payment_provider"
                                    aria-describedby="payment_provider-hint" x-model="provider"
                                    :required="method !== 'qris'" :disabled="method === 'qris'">
                                    <option value="" @selected(old('payment_provider', '') === '') disabled>Pilih salah satu</option>
                                    <optgroup label="Transfer bank" :disabled="method !== 'bank_transfer'">
                                        @foreach ($bankAccounts as $account)
                                            @php $accountCode = $account['code'] ?? strtolower($account['bank']); @endphp
                                            <option value="{{ $accountCode }}" @selected(old('payment_provider') === $accountCode)>
                                                {{ $account['bank'] }} · {{ $account['number'] }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="E-wallet" :disabled="method !== 'ewallet'">
                                        <option value="gopay" @selected(old('payment_provider') === 'gopay')>GoPay</option>
                                        <option value="ovo" @selected(old('payment_provider') === 'ovo')>OVO</option>
                                        <option value="dana" @selected(old('payment_provider') === 'dana')>DANA</option>
                                    </optgroup>
                                </select>
                            </div>
                            <p class="field__hint" id="payment_provider-hint">Supaya petugas langsung mencocokkan ke
                                mutasi yang benar. Tidak perlu diisi untuk QRIS.</p>
                            @error('payment_provider')
                                <p class="field__error" id="payment_provider-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="payer_name">Nama pengirim <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input" type="text" id="payer_name" name="payer_name"
                                value="{{ old('payer_name', $booking->payment?->payer_name) }}" autocomplete="name"
                                aria-describedby="payer_name-hint" required>
                            <p class="field__hint" id="payer_name-hint">Nama pemilik rekening atau akun e-wallet yang
                                dipakai membayar.</p>
                            @error('payer_name')
                                <p class="field__error" id="payer_name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label class="field__label" for="payment_proof">Bukti bayar <span class="field__required"
                                    aria-hidden="true">*</span></label>
                            <input class="field__input field__input--file" type="file" id="payment_proof"
                                name="payment_proof" accept="image/jpeg,image/png,application/pdf"
                                aria-describedby="payment_proof-hint" required>
                            <p class="field__hint" id="payment_proof-hint">Tangkapan layar atau PDF, maks. <span
                                    class="num">2 MB</span>.</p>
                            @error('payment_proof')
                                <p class="field__error" id="payment_proof-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- ---- 03 Syarat & ketentuan ------------------------------------- --}}
                <section class="form-section" aria-labelledby="sec-syarat">
                    <header class="form-section__head">
                        <span class="form-section__num num" aria-hidden="true">03</span>
                        <h2 class="form-section__title" id="sec-syarat">Syarat &amp; ketentuan</h2>
                    </header>

                    <div class="terms-box" tabindex="0" role="region" aria-labelledby="sec-syarat">
                        <ol class="terms-box__list">
                            <li><strong>Konfirmasi.</strong> Pesanan berstatus <em>Dibayar</em> setelah petugas mencocokkan
                                bukti bayar. Kode booking dan tiket dikirim lewat WhatsApp dan email.</li>
                            <li><strong>Pembatalan.</strong> Pembatalan sampai <span class="num">H-1</span> sebelum jam
                                ambil: dana kembali <span class="num">100%</span>. Kurang dari <span class="num">24
                                    jam</span>: dipotong <span class="num">50%</span>. Tidak datang tanpa kabar: tidak
                                ada pengembalian.</li>
                            <li><strong>Pengembalian dana.</strong> Diproses ke rekening pengirim dalam <span
                                    class="num">3 hari kerja</span>. Kode unik tidak ikut dikembalikan.</li>
                            <li><strong>Perubahan jadwal.</strong> Bisa sekali tanpa biaya sampai <span
                                    class="num">H-1</span>, selama unit tersedia di tanggal baru. Selisih harga dibayar
                                atau dikembalikan.</li>
                            <li><strong>Deposit.</strong> Dibayar tunai saat serah terima (kecuali sewa dengan sopir) dan
                                dikembalikan setelah kendaraan diperiksa, dikurangi denda kalau ada.</li>
                            <li><strong>Keterlambatan.</strong> <span class="num">Rp 50.000/jam</span> untuk mobil dan
                                <span class="num">Rp 10.000/jam</span> untuk motor. Lebih dari <span class="num">6
                                    jam</span> dihitung satu hari penuh.</li>
                            <li><strong>Kerusakan.</strong> Kerusakan karena kelalaian penyewa ditanggung penyewa sampai
                                risiko sendiri asuransi <span class="num">Rp 1.000.000</span> per kejadian.</li>
                        </ol>
                    </div>

                    <div class="field">
                        <label class="check">
                            <input class="check__input" type="checkbox" name="agree_terms" value="1"
                                @checked(old('agree_terms')) required>
                            <span class="check__text">
                                <span>Saya setuju dengan syarat &amp; ketentuan pembayaran, pembatalan, dan pengembalian
                                    dana di atas.</span>
                            </span>
                        </label>
                        @error('agree_terms')
                            <p class="field__error" id="agree_terms-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </form>
        </div>

        <aside class="checkout__summary">
            <section class="summary" aria-labelledby="summary-title">
                <h2 class="summary__title" id="summary-title">Rincian biaya</h2>

                <div class="summary__vehicle">
                    <img class="summary__thumb"
                        src="{{ $booking->vehicle->image_url ? asset($booking->vehicle->image_url) : asset($fallbackImg) }}"
                        alt="" width="160" height="100">
                    <div>
                        <p class="eyebrow">{{ ucfirst($booking->vehicle->type) }} · {{ $booking->vehicle->category }}</p>
                        <h3 class="summary__name">{{ $booking->vehicle->name }}</h3>
                        <p class="summary__plate num">{{ $booking->vehicle->plate_number }}</p>
                    </div>
                </div>

                <dl class="summary__list">
                    <div class="summary__row">
                        <dt>Ambil</dt>
                        <dd class="num">
                            {{ \Carbon\Carbon::parse($booking->pickup_date)->translatedFormat('D, j M Y') }} ·
                            {{ $booking->pickup_time }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Kembali</dt>
                        <dd class="num">
                            {{ \Carbon\Carbon::parse($booking->return_date)->translatedFormat('D, j M Y') }} ·
                            {{ $booking->pickup_time }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Serah terima</dt>
                        <dd>{{ $booking->delivery_option === 'delivery' ? 'Diantar ke alamat' : $booking->location->name ?? $booking->pickup_location }}
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Penyewa</dt>
                        <dd>{{ $booking->customer_name }}</dd>
                    </div>
                </dl>

                <dl class="summary__list summary__list--costs">
                    <div class="summary__row">
                        <dt>Sewa <span class="num">Rp {{ number_format($booking->price_per_day, 0, ',', '.') }}</span>
                            × <span class="num">{{ $booking->duration_days }}</span></dt>
                        <dd>Rp {{ number_format($booking->price_per_day * $booking->duration_days, 0, ',', '.') }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Sopir</dt>
                        <dd>{{ ($booking->driver_fee ?? 0) > 0 ? 'Rp ' . number_format($booking->driver_fee, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Antar ke alamat</dt>
                        <dd>{{ ($booking->delivery_fee ?? 0) > 0 ? 'Rp ' . number_format($booking->delivery_fee, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Kode unik</dt>
                        <dd>Rp {{ number_format($booking->unique_code ?? 0, 0, ',', '.') }}</dd>
                    </div>
                    <div class="summary__row summary__row--total">
                        <dt>Total bayar</dt>
                        <dd>Rp {{ $formattedTotal }}</dd>
                    </div>
                </dl>

                @if (!$booking->with_driver && ($booking->vehicle->deposit_amount ?? 0) > 0)
                    <p class="summary__note">
                        Deposit <span class="num">Rp
                            {{ number_format($booking->vehicle->deposit_amount, 0, ',', '.') }}</span> tidak termasuk di
                        sini. Dibayar tunai saat ambil kendaraan dan dikembalikan setelah kendaraan kembali.
                    </p>
                @endif

                <button class="btn btn--primary btn--lg btn--block" type="submit" form="payment-form">
                    Kirim bukti bayar
                </button>
                <a class="btn btn--ghost btn--block" href="{{ route('bookings.index') }}">Bayar nanti</a>
                <p class="summary__hint">Pesanan tetap tersimpan di Pesanan saya sampai batas waktu bayar.</p>
            </section>
        </aside>
    </div>
@endsection
