@extends('layouts.admin')
@section('title', $booking->code ?? 'Detail Pesanan')

@push('styles')
    @vite('resources/css/pages/admin-pesanan-detail.css')
@endpush

@section('content')
    @php
        $vehicle = $booking->vehicle;
        $payment = $booking->payment;
        $isWaitingVerify = $booking->status === 'pending' && $booking->payment_status === 'waiting_verification';

        $statusLabel = match (true) {
            $isWaitingVerify => 'Menunggu verifikasi',
            $booking->status === 'pending' && $booking->payment_status === 'rejected' => 'Bukti ditolak',
            $booking->status === 'pending' => 'Menunggu bayar',
            $booking->status === 'paid' => 'Dibayar',
            $booking->status === 'active' => 'Berjalan',
            $booking->status === 'done' => 'Selesai',
            $booking->status === 'cancelled' => 'Dibatalkan',
            default => ucfirst((string) $booking->status),
        };

        $provider = strtoupper((string) ($payment?->provider ?? ($payment?->method ?? '')));
        $statusSub = match (true) {
            $isWaitingVerify => ($provider ?: 'Bukti') .
                ' · diunggah ' .
                ($payment?->submitted_at?->translatedFormat('D, j M Y · H.i') ?? '-'),
            $booking->status === 'pending' && $booking->payment_status === 'rejected'
                => 'Bukti ditolak · batas bayar ' .
                ($booking->payment_deadline?->translatedFormat('j M Y · H.i') ?? '-'),
            $booking->status === 'pending' => 'Belum bayar · batas ' .
                ($booking->payment_deadline?->translatedFormat('j M Y · H.i') ?? '-'),
            in_array($booking->status, ['paid', 'active', 'done'], true) => ($provider ? "{$provider} · " : '') .
                'diverifikasi ' .
                ($booking->paid_at?->translatedFormat('D, j M Y · H.i') ?? '-'),
            $booking->status === 'cancelled' => match ($booking->cancel_reason) {
                'expired' => 'Dibatalkan otomatis (lewat batas bayar)',
                'customer' => 'Dibatalkan penyewa',
                'admin' => 'Dibatalkan petugas',
                default => 'Pesanan dibatalkan',
            },
            default => '',
        };

        $digitsPhone = preg_replace('/\D+/', '', (string) $booking->phone);
        $waPhone = str_starts_with($digitsPhone, '0') ? '62' . substr($digitsPhone, 1) : $digitsPhone;
        $waText = rawurlencode(
            "Halo Kak {$booking->customer_name}, kami dari Goevetime soal pesanan {$booking->code}.",
        );

        $categoryLabel = match ($vehicle?->category) {
            'mpv' => 'MPV',
            'city-car' => 'City car',
            'suv' => 'SUV',
            'skuter-matic' => 'Skuter matic',
            'bebek' => 'Bebek',
            'sport' => 'Sport',
            default => ucfirst((string) ($vehicle?->category ?? '')),
        };

        $pickupTime = substr((string) $booking->pickup_time, 0, 5);
        $pickupPlace =
            $booking->delivery_option === 'delivery'
                ? 'Diantar ke alamat penyewa'
                : $booking->location?->name ?? 'Kantor Goevetime';
        $licenseType = $vehicle?->type === 'motor' ? 'SIM C' : 'SIM A';
        $lateFeePerHour = (int) config('goevetime.late_fee_per_hour.' . ($vehicle?->type ?? 'mobil'), 50000);

        $methodLabel = match ($payment?->method) {
            'bank_transfer','transfer' => 'Transfer bank · ' . strtoupper((string) $payment->provider),
            'ewallet' => 'E-wallet · ' . strtoupper((string) $payment->provider),
            'qris' => 'QRIS',
            default => strtoupper((string) ($payment?->provider ?? ($payment?->method ?? '-'))),
        };
    @endphp

    <header class="admin-head">
        <div class="admin-head__text">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb__list">
                    <li class="breadcrumb__item"><a href="{{ route('admin.bookings.index') }}">Pesanan</a></li>
                    <li class="breadcrumb__item"><span class="num" aria-current="page">{{ $booking->code }}</span></li>
                </ol>
            </nav>
            <h1 class="admin-head__title order-detail__code num">{{ $booking->code }}</h1>
            <div class="order-detail__status">
                <span class="badge badge--{{ $booking->status }}">{{ $statusLabel }}</span>
                @if ($statusSub)
                    <span class="order-detail__status-sub">{{ $statusSub }}</span>
                @endif
            </div>
        </div>
        <div class="admin-head__actions">
            @if ($waPhone)
                <a class="btn btn--secondary btn--sm" href="https://wa.me/{{ $waPhone }}?text={{ $waText }}"
                    target="_blank" rel="noopener">
                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 19l1.2-3.6A7.5 7.5 0 1 1 9 18.3z" />
                    </svg>
                    WhatsApp penyewa<span class="visually-hidden"> (tab baru)</span>
                </a>
            @endif
            @if ($isWaitingVerify)
                <a class="btn btn--primary btn--sm"
                    href="{{ route('admin.bookings.index') }}#{{ $booking->code }}">Verifikasi</a>
            @elseif ($booking->status === 'paid')
                <a class="btn btn--primary btn--sm" href="#serah-terima">Serah terima</a>
            @elseif ($booking->status === 'active')
                <a class="btn btn--primary btn--sm" href="#serah-terima">Selesaikan</a>
            @endif
        </div>
    </header>

    <x-flash />

    <div class="order-detail">
        {{-- ================================================================ --}}
        {{-- KOLOM UTAMA                                                      --}}
        {{-- ================================================================ --}}
        <div class="order-detail__main">

            {{-- ---- Jadwal & kendaraan --------------------------------------- --}}
            <section class="admin-panel" aria-labelledby="schedule-title">
                <header class="admin-panel__head">
                    <h2 class="admin-panel__title" id="schedule-title">Jadwal &amp; kendaraan</h2>
                </header>

                <div class="order-vehicle">
                    <img class="order-vehicle__image"
                        src="{{ $vehicle?->image_url ?? asset('assets/img/placeholder-mobil.svg') }}" alt=""
                        width="160" height="100">
                    <div class="order-vehicle__text">
                        @if ($vehicle)
                            <p class="eyebrow">{{ ucfirst($vehicle->type) }} · {{ $categoryLabel }}</p>
                            <p class="order-vehicle__name">{{ $vehicle->name }}</p>
                            <span class="plate plate--sm">
                                <span class="plate__number">{{ $vehicle->plate_number }}</span>
                                <span class="plate__expiry">{{ $vehicle->plate_expiry }}</span>
                            </span>
                            <p class="order-vehicle__specs">
                                {{ ucfirst($vehicle->transmission) }} ·
                                <span class="num">{{ $vehicle->capacity }}</span>
                                {{ $vehicle->type === 'motor' ? 'orang' : 'kursi' }} ·
                                {{ ucfirst($vehicle->fuel_type) }}
                            </p>
                        @else
                            <p class="order-vehicle__name">Unit sudah dihapus dari armada</p>
                        @endif
                    </div>
                </div>

                <dl class="order-facts">
                    <div class="order-facts__item">
                        <dt class="eyebrow">Ambil</dt>
                        <dd class="num">{{ $booking->pickup_date->translatedFormat('D, j M Y') }} · {{ $pickupTime }}
                        </dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">Kembali</dt>
                        <dd class="num">{{ $booking->return_date->translatedFormat('D, j M Y') }} · {{ $pickupTime }}
                        </dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">Durasi</dt>
                        <dd class="num">{{ $booking->duration_days }} hari</dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">Serah terima</dt>
                        <dd>
                            {{ $booking->delivery_option === 'delivery' ? 'Diantar ke alamat' : 'Ambil sendiri' }}
                            <span class="order-facts__sub">{{ $booking->location?->name ?? 'Kantor Goevetime' }}</span>
                        </dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">Sopir</dt>
                        <dd>{{ $booking->with_driver ? 'Pakai sopir' : 'Lepas kunci' }}</dd>
                    </div>
                    @if ($booking->delivery_option === 'delivery' && $booking->delivery_address)
                        <div class="order-facts__item order-facts__item--wide">
                            <dt class="eyebrow">Alamat antar</dt>
                            <dd>{{ $booking->delivery_address }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            {{-- ---- Data penyewa --------------------------------------------- --}}
            <section class="admin-panel" aria-labelledby="customer-title">
                <header class="admin-panel__head">
                    <h2 class="admin-panel__title" id="customer-title">Data penyewa</h2>
                    <p class="admin-panel__note">
                        Akun sejak <span
                            class="num">{{ $booking->user?->created_at?->translatedFormat('M Y') ?? '-' }}</span> ·
                        <span class="num">{{ $customerCompletedCount }}</span> sewa selesai
                    </p>
                </header>

                <dl class="order-facts">
                    <div class="order-facts__item">
                        <dt class="eyebrow">Nama (sesuai KTP)</dt>
                        <dd>{{ $booking->customer_name }}</dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">NIK</dt>
                        <dd class="num">{{ $booking->id_card_number }}</dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">Nomor HP / WhatsApp</dt>
                        <dd class="num"><a href="tel:+{{ $waPhone }}">{{ $booking->phone }}</a></dd>
                    </div>
                    <div class="order-facts__item">
                        <dt class="eyebrow">Email</dt>
                        <dd><a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a></dd>
                    </div>
                    <div class="order-facts__item order-facts__item--wide">
                        <dt class="eyebrow">Alamat domisili</dt>
                        <dd>{{ $booking->customer_address }}</dd>
                    </div>
                    @if ($booking->notes)
                        <div class="order-facts__item order-facts__item--wide">
                            <dt class="eyebrow">Catatan dari penyewa</dt>
                            <dd class="order-facts__note">“{{ $booking->notes }}”</dd>
                        </div>
                    @endif
                </dl>
            </section>

            {{-- ---- Dokumen (private storage via route admin) ---------------- --}}
            <section class="admin-panel" aria-labelledby="docs-title">
                <header class="admin-panel__head">
                    <h2 class="admin-panel__title" id="docs-title">Dokumen</h2>
                    <p class="admin-panel__note">Cocokkan dengan dokumen asli saat serah terima</p>
                </header>

                <ul class="doc-list" role="list">
                    <li>
                        @if ($booking->id_card_image)
                            @php
                                $ktpUrl = route('admin.bookings.document', [$booking, 'id_card']);
                                $ktpIsPdf = str_ends_with(strtolower($booking->id_card_image), '.pdf');
                            @endphp
                            <a class="doc" href="{{ $ktpUrl }}" target="_blank" rel="noopener">
                                <img class="doc__image"
                                    src="{{ $ktpIsPdf ? asset('assets/img/placeholder-ktp.svg') : $ktpUrl }}"
                                    alt="Foto KTP {{ $booking->customer_name }}" width="172" height="108"
                                    loading="lazy">
                                <span class="doc__label">Foto KTP<span class="visually-hidden">, buka di tab
                                        baru</span></span>
                                <span class="doc__meta">Diunggah <span
                                        class="num">{{ $booking->created_at->translatedFormat('j M Y') }}</span></span>
                            </a>
                        @else
                            <div class="doc">
                                <span class="doc__label">Foto KTP</span>
                                <span class="doc__meta">Belum tersedia</span>
                            </div>
                        @endif
                    </li>
                    <li>
                        @if ($booking->with_driver)
                            <div class="doc">
                                <span class="doc__label">Foto SIM</span>
                                <span class="doc__meta">Tidak diperlukan (sewa pakai sopir)</span>
                            </div>
                        @elseif ($booking->driver_license_image)
                            @php
                                $simUrl = route('admin.bookings.document', [$booking, 'driver_license']);
                                $simIsPdf = str_ends_with(strtolower($booking->driver_license_image), '.pdf');
                            @endphp
                            <a class="doc" href="{{ $simUrl }}" target="_blank" rel="noopener">
                                <img class="doc__image"
                                    src="{{ $simIsPdf ? asset('assets/img/placeholder-sim.svg') : $simUrl }}"
                                    alt="Foto {{ $licenseType }} {{ $booking->customer_name }}" width="172"
                                    height="108" loading="lazy">
                                <span class="doc__label">Foto {{ $licenseType }}<span class="visually-hidden">, buka di
                                        tab baru</span></span>
                                <span class="doc__meta">Diunggah <span
                                        class="num">{{ $booking->created_at->translatedFormat('j M Y') }}</span></span>
                            </a>
                        @else
                            <div class="doc">
                                <span class="doc__label">Foto {{ $licenseType }}</span>
                                <span class="doc__meta">Belum tersedia</span>
                            </div>
                        @endif
                    </li>
                </ul>
            </section>

            {{-- ---- Serah terima / aksi status ------------------------------- --}}
            @if (in_array($booking->status, ['pending', 'paid', 'active'], true))
                <section class="admin-panel handover" id="serah-terima" aria-labelledby="handover-title">
                    @if ($booking->status === 'paid')
                        <header class="admin-panel__head">
                            <h2 class="admin-panel__title" id="handover-title">Serah terima</h2>
                            <p class="admin-panel__note">
                                Dijadwalkan <span class="num">{{ $booking->pickup_date->translatedFormat('D, j M') }} ·
                                    {{ $pickupTime }}</span>
                                · {{ $pickupPlace }}
                            </p>
                        </header>

                        <form class="handover__form" method="POST"
                            action="{{ route('admin.bookings.status', $booking) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="active">

                            <fieldset class="fieldset">
                                <legend class="fieldset__legend field__label">Cek sebelum kunci diserahkan
                                    <span class="field__required" aria-hidden="true">*</span>
                                </legend>
                                <label class="check">
                                    <input class="check__input" type="checkbox" name="id_card_checked" value="1"
                                        required>
                                    <span class="check__text">
                                        <span>KTP asli atas nama <strong>{{ $booking->customer_name }}</strong> cocok
                                            dengan foto KTP di atas</span>
                                    </span>
                                </label>
                                @unless ($booking->with_driver)
                                    <label class="check">
                                        <input class="check__input" type="checkbox" name="license_checked" value="1"
                                            required>
                                        <span class="check__text">
                                            <span>{{ $licenseType }} asli masih berlaku dan atas nama yang sama</span>
                                        </span>
                                    </label>
                                @endunless
                                @if ($booking->deposit_amount > 0)
                                    <label class="check">
                                        <input class="check__input" type="checkbox" name="deposit_received"
                                            value="1" required>
                                        <span class="check__text">
                                            <span>Deposit <strong class="num">Rp
                                                    {{ number_format($booking->deposit_amount, 0, ',', '.') }}</strong>
                                                diterima tunai</span>
                                        </span>
                                    </label>
                                @endif
                                @if ($errors->hasAny(['id_card_checked', 'license_checked', 'deposit_received']))
                                    <p class="field__error" id="handover-error">
                                        {{ $errors->first('id_card_checked') ?: $errors->first('license_checked') ?: $errors->first('deposit_received') }}
                                    </p>
                                @endif
                            </fieldset>

                            <button class="btn btn--primary" type="submit">
                                Serahkan kendaraan
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </button>
                            <p class="handover__hint">Status berubah menjadi <strong>Berjalan</strong> dan unit tercatat
                                disewa sampai dikembalikan.</p>
                        </form>
                    @elseif ($booking->status === 'active')
                        <header class="admin-panel__head">
                            <h2 class="admin-panel__title" id="handover-title">Pengembalian kendaraan</h2>
                            <p class="admin-panel__note">
                                Jadwal kembali <span
                                    class="num">{{ $booking->return_date->translatedFormat('D, j M Y') }} ·
                                    {{ $pickupTime }}</span>
                            </p>
                        </header>

                        <form class="handover__form" method="POST"
                            action="{{ route('admin.bookings.status', $booking) }}" x-data
                            @submit="if (!confirm(@js("Selesaikan {$booking->code}? Pastikan kendaraan sudah diperiksa dan deposit dikembalikan."))) $event.preventDefault()">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="done">

                            <p class="handover__hint">
                                Pastikan kondisi kendaraan, kelengkapan STNK/helm, dan pengembalian deposit
                                @if ($booking->deposit_amount > 0)
                                    (<strong class="num">Rp
                                        {{ number_format($booking->deposit_amount, 0, ',', '.') }}</strong>)
                                @endif
                                sudah beres sebelum menyelesaikan pesanan.
                            </p>

                            <button class="btn btn--primary" type="submit">Selesaikan pesanan</button>
                        </form>
                    @elseif ($isWaitingVerify)
                        <header class="admin-panel__head">
                            <h2 class="admin-panel__title" id="handover-title">Menunggu verifikasi pembayaran</h2>
                        </header>
                        <p class="handover__hint">Penyewa sudah mengunggah bukti bayar. Periksa mutasi dan verifikasi
                            melalui panel verifikasi.</p>
                        <a class="btn btn--primary" href="{{ route('admin.bookings.index') }}#{{ $booking->code }}">
                            Buka panel verifikasi
                        </a>
                    @else
                        <header class="admin-panel__head">
                            <h2 class="admin-panel__title" id="handover-title">Menunggu pembayaran</h2>
                            @if ($booking->payment_deadline)
                                <p class="admin-panel__note">Batas bayar <span
                                        class="num">{{ $booking->payment_deadline->translatedFormat('D, j M · H.i') }}</span>
                                </p>
                            @endif
                        </header>
                        <form class="handover__form" method="POST"
                            action="{{ route('admin.bookings.status', $booking) }}" x-data
                            @submit="if (!confirm(@js("Batalkan {$booking->code}? Unit akan dilepas kembali ke katalog."))) $event.preventDefault()">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <button class="btn btn--ghost" type="submit">Batalkan pesanan</button>
                        </form>
                    @endif
                </section>
            @endif
        </div>

        {{-- ================================================================ --}}
        {{-- KOLOM SAMPING                                                    --}}
        {{-- ================================================================ --}}
        <aside class="order-detail__aside" aria-label="Biaya, pembayaran, dan riwayat">

            {{-- ---- Rincian biaya -------------------------------------------- --}}
            <section class="summary" aria-labelledby="cost-title">
                <h2 class="summary__title" id="cost-title">Rincian biaya</h2>
                <dl class="summary__list summary__list--costs">
                    <div class="summary__row">
                        <dt>Sewa <span class="num">Rp {{ number_format($booking->price_per_day, 0, ',', '.') }}</span>
                            × <span class="num">{{ $booking->duration_days }}</span></dt>
                        <dd>Rp {{ number_format($booking->price_per_day * $booking->duration_days, 0, ',', '.') }}</dd>
                    </div>
                    <div class="summary__row">
                        <dt>Sopir</dt>
                        <dd>{{ $booking->driver_fee > 0 ? 'Rp ' . number_format($booking->driver_fee, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Antar ke alamat</dt>
                        <dd>{{ $booking->delivery_fee > 0 ? 'Rp ' . number_format($booking->delivery_fee, 0, ',', '.') : '—' }}
                        </dd>
                    </div>
                    <div class="summary__row">
                        <dt>Kode unik</dt>
                        <dd>Rp {{ $booking->unique_code }}</dd>
                    </div>
                    <div class="summary__row summary__row--total">
                        <dt>Total dibayar</dt>
                        <dd>Rp {{ number_format($booking->total_with_unique_code, 0, ',', '.') }}</dd>
                    </div>
                </dl>
                @if ($booking->deposit_amount > 0)
                    <p class="summary__note">
                        Deposit <strong class="num">Rp
                            {{ number_format($booking->deposit_amount, 0, ',', '.') }}</strong>
                        dibayar tunai saat ambil, dikembalikan setelah kendaraan kembali tanpa kerusakan.
                    </p>
                @else
                    <p class="summary__note">Tanpa deposit karena menggunakan layanan sopir.</p>
                @endif
            </section>

            {{-- ---- Pembayaran ----------------------------------------------- --}}
            <section class="admin-panel" aria-labelledby="payment-title">
                <header class="admin-panel__head">
                    <h2 class="admin-panel__title" id="payment-title">Pembayaran</h2>
                </header>
                @if ($payment)
                    <dl class="order-facts order-facts--stack">
                        <div class="order-facts__item">
                            <dt class="eyebrow">Metode</dt>
                            <dd>{{ $methodLabel }}</dd>
                        </div>
                        <div class="order-facts__item">
                            <dt class="eyebrow">Nama pengirim</dt>
                            <dd>{{ $payment->payer_name }}</dd>
                        </div>
                        <div class="order-facts__item">
                            <dt class="eyebrow">
                                {{ $payment->status === 'verified' ? 'Diverifikasi' : ($payment->status === 'rejected' ? 'Ditolak' : 'Status') }}
                            </dt>
                            <dd>
                                @if ($payment->status === 'verified')
                                    {{ $payment->verifier?->name ?? 'Admin' }}
                                    @if ($payment->verified_at)
                                        <span
                                            class="order-facts__sub num">{{ $payment->verified_at->translatedFormat('D, j M Y · H.i') }}</span>
                                    @endif
                                @elseif ($payment->status === 'rejected')
                                    {{ $payment->rejection_note ?: $payment->rejection_reason }}
                                    @if ($payment->verified_at)
                                        <span
                                            class="order-facts__sub num">{{ $payment->verified_at->translatedFormat('D, j M Y · H.i') }}</span>
                                    @endif
                                @else
                                    Menunggu verifikasi
                                    @if ($payment->submitted_at)
                                        <span class="order-facts__sub num">Diunggah
                                            {{ $payment->submitted_at->translatedFormat('D, j M Y · H.i') }}</span>
                                    @endif
                                @endif
                            </dd>
                        </div>
                    </dl>
                    @if ($payment->proof_path)
                        <a class="order-detail__proof" href="{{ route('admin.bookings.payment.proof', $booking) }}"
                            target="_blank" rel="noopener">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7 3h7l5 5v13H7z" />
                                <path d="M14 3v5h5" />
                            </svg>
                            Lihat bukti bayar<span class="visually-hidden"> {{ $booking->code }} di tab baru</span>
                        </a>
                    @endif
                @else
                    <p class="admin-panel__note">Penyewa belum mengunggah bukti pembayaran.</p>
                @endif
            </section>

            {{-- ---- Riwayat status ------------------------------------------- --}}
            <section class="admin-panel" aria-labelledby="history-title">
                <header class="admin-panel__head">
                    <h2 class="admin-panel__title" id="history-title">Riwayat</h2>
                </header>
                <ol class="timeline" role="list">
                    @foreach ($booking->statusLogs as $log)
                        <li class="timeline__item timeline__item--done">
                            <p class="timeline__time num">{{ $log->created_at?->translatedFormat('D, j M · H.i') }}</p>
                            <p class="timeline__title">{{ $log->label }}</p>
                            @if ($log->note || $log->actor)
                                <p class="timeline__meta">
                                    {{ $log->note ?: 'oleh ' . $log->actor->name }}
                                    @if ($log->note && $log->actor)
                                        · {{ $log->actor->name }}
                                    @endif
                                </p>
                            @endif
                        </li>
                    @endforeach

                    @if ($booking->status === 'paid')
                        <li class="timeline__item timeline__item--next">
                            <p class="timeline__time num">{{ $booking->pickup_date->translatedFormat('D, j M') }} ·
                                {{ $pickupTime }}</p>
                            <p class="timeline__title">Serah terima <span class="timeline__tag">berikutnya</span></p>
                            <p class="timeline__meta">{{ $pickupPlace }}</p>
                        </li>
                        <li class="timeline__item">
                            <p class="timeline__time num">{{ $booking->return_date->translatedFormat('D, j M') }} ·
                                {{ $pickupTime }}</p>
                            <p class="timeline__title">Pengembalian <span class="timeline__tag">dijadwalkan</span></p>
                            <p class="timeline__meta">Terlambat dikenai <span class="num">Rp
                                    {{ number_format($lateFeePerHour, 0, ',', '.') }}/jam</span></p>
                        </li>
                    @elseif ($booking->status === 'active')
                        <li class="timeline__item timeline__item--next">
                            <p class="timeline__time num">{{ $booking->return_date->translatedFormat('D, j M') }} ·
                                {{ $pickupTime }}</p>
                            <p class="timeline__title">Pengembalian <span class="timeline__tag">berikutnya</span></p>
                            <p class="timeline__meta">Terlambat dikenai <span class="num">Rp
                                    {{ number_format($lateFeePerHour, 0, ',', '.') }}/jam</span></p>
                        </li>
                    @endif
                </ol>
            </section>
        </aside>
    </div>
@endsection
