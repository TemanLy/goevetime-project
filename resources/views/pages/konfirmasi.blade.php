@extends('layouts.frontend')

@section('title', 'Pesanan ' . $booking->code . ' diterima')
@section('description', 'Tiket booking dan langkah berikutnya untuk pesanan sewa kendaraan di Goevetime.')

@push('styles')
    @vite('resources/css/pages/konfirmasi.css')
@endpush

@section('content')
    @php
        $isWaiting = $booking->payment_status === 'waiting_verification';
        $isPaid = in_array($booking->status, ['paid', 'active', 'done'], true);
        $isHanded = in_array($booking->status, ['active', 'done'], true);
        $waNumber = preg_replace('/\D/', '', config('goevetime.whatsapp', '6281274001234'));
        $maskedPhone = \Illuminate\Support\Str::mask($booking->phone ?? '', 'x', 4, -4);
        $totalPaid = $booking->total_with_unique_code ?? $booking->total_price;

        $badgeClass = match ($booking->status) {
            'paid' => 'badge--paid',
            'active' => 'badge--active',
            'done' => 'badge--done',
            'cancelled' => 'badge--cancelled',
            default => 'badge--pending',
        };

        $badgeLabel = match (true) {
            $isWaiting => 'Menunggu verifikasi',
            $booking->status === 'paid' => 'Dibayar',
            $booking->status === 'active' => 'Berjalan',
            $booking->status === 'done' => 'Selesai',
            $booking->status === 'cancelled' => 'Dibatalkan',
            default => 'Menunggu bayar',
        };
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
                <li class="progress-steps__item progress-steps__item--done">
                    <span class="progress-steps__num num" aria-hidden="true">3</span>
                    <span class="progress-steps__label">Pembayaran</span>
                    <span class="visually-hidden">(selesai)</span>
                </li>
                <li class="progress-steps__item progress-steps__item--current" aria-current="step">
                    <span class="progress-steps__num num" aria-hidden="true">4</span>
                    <span class="progress-steps__label">Konfirmasi</span>
                </li>
            </ol>
            <h1 class="page-head__title">Pesanan diterima</h1>
            <p class="page-head__lead">Terima kasih, {{ $booking->customer_name }}. Simpan kode booking di bawah. Kode ini
                ditunjukkan saat serah terima kendaraan.</p>
        </div>
    </header>

    <div class="container confirm">

        @if ($isWaiting)
            <div class="notice notice--ok confirm__notice" role="status">
                <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <div class="notice__body">
                    <p class="notice__title">Bukti bayar sudah kami terima</p>
                    <p>
                        Petugas memverifikasi dalam <span class="num">15 menit</span> di jam operasional.
                        Setelah itu status berubah menjadi <strong>Dibayar</strong> dan tiket dikirim ke WhatsApp
                        <span class="num">{{ $maskedPhone }}</span> dan email <span
                            class="num">{{ $booking->email }}</span>.
                    </p>
                </div>
            </div>
        @elseif ($isPaid)
            <div class="notice notice--ok confirm__notice" role="status">
                <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <div class="notice__body">
                    <p class="notice__title">Pembayaran terverifikasi</p>
                    <p>Kendaraan sudah dipesan atas nama Anda. Sampai jumpa saat serah terima.</p>
                </div>
            </div>
        @endif

        <section class="confirm__ticket" aria-labelledby="ticket-title">
            <h2 class="visually-hidden" id="ticket-title">Tiket booking</h2>
            <article class="ticket" aria-labelledby="ticket-code">
                <div class="ticket__body">
                    <div class="ticket__main">
                        <header class="ticket__header">
                            <p class="eyebrow">Tiket sewa · {{ config('app.name', 'Goevetime') }}</p>
                            <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                        </header>
                        <h3 class="ticket__vehicle">{{ $booking->vehicle->name }}</h3>
                        <span class="plate">
                            <span class="plate__number">{{ $booking->vehicle->plate_number }}</span>
                            <span class="plate__expiry">{{ $booking->vehicle->plate_expiry }}</span>
                        </span>
                        <dl class="ticket__details">
                            <div class="ticket__item">
                                <dt class="eyebrow">Ambil</dt>
                                <dd class="ticket__value num">
                                    {{ \Carbon\Carbon::parse($booking->pickup_date)->translatedFormat('D, j M Y') }} ·
                                    {{ $booking->pickup_time }}
                                </dd>
                            </div>
                            <div class="ticket__item">
                                <dt class="eyebrow">Kembali</dt>
                                <dd class="ticket__value num">
                                    {{ \Carbon\Carbon::parse($booking->return_date)->translatedFormat('D, j M Y') }} ·
                                    {{ $booking->pickup_time }}
                                </dd>
                            </div>
                            <div class="ticket__item">
                                <dt class="eyebrow">Lokasi</dt>
                                <dd class="ticket__value">{{ $booking->location->name ?? $booking->pickup_location }}</dd>
                            </div>
                            <div class="ticket__item">
                                <dt class="eyebrow">Durasi</dt>
                                <dd class="ticket__value num">{{ $booking->duration_days }} hari</dd>
                            </div>
                        </dl>
                    </div>
                    <div class="ticket__tear" aria-hidden="true"></div>
                    <div class="ticket__stub">
                        <div class="ticket__stub-group">
                            <p class="eyebrow">Kode booking</p>
                            <p class="ticket__code num" id="ticket-code">{{ $booking->code }}</p>
                        </div>
                        <div class="ticket__stub-group">
                            <p class="eyebrow">Total dibayar</p>
                            <p class="ticket__total num">Rp {{ number_format($totalPaid, 0, ',', '.') }}</p>
                        </div>
                        <div class="ticket__barcode" aria-hidden="true"></div>
                    </div>
                </div>
            </article>

            <div class="confirm__actions">
                <button class="btn btn--primary" type="button" hidden :hidden="false" x-data
                    @click="window.print()">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M7 9V4h10v5M7 17H5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-2M7 14h10v6H7z" />
                    </svg>
                    Cetak tiket
                </button>
                <a class="btn btn--secondary" href="{{ route('bookings.index') }}">Lihat pesanan saya</a>
                <a class="btn btn--ghost" href="{{ url('/') }}">Kembali ke beranda</a>
            </div>
        </section>

        <section class="confirm__next" aria-labelledby="next-title">
            <h2 class="confirm__title" id="next-title">Langkah berikutnya</h2>

            <ol class="timeline" role="list">
                <li class="timeline__item timeline__item--done">
                    <span class="timeline__marker" aria-hidden="true">
                        <svg class="icon icon--sm" viewBox="0 0 24 24">
                            <path d="M5 12l5 5 9-10" />
                        </svg>
                    </span>
                    <div class="timeline__body">
                        <p class="timeline__meta num">
                            {{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('D, j M Y · H.i') }}</p>
                        <h3 class="timeline__title">Pesanan dibuat <span class="visually-hidden">(selesai)</span></h3>
                    </div>
                </li>

                <li
                    class="timeline__item {{ $booking->payment?->submitted_at ? 'timeline__item--done' : 'timeline__item--current' }}">
                    <span class="timeline__marker" aria-hidden="true">
                        @if ($booking->payment?->submitted_at)
                            <svg class="icon icon--sm" viewBox="0 0 24 24">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                        @endif
                    </span>
                    <div class="timeline__body">
                        @if ($booking->payment?->submitted_at)
                            <p class="timeline__meta num">
                                {{ \Carbon\Carbon::parse($booking->payment->submitted_at)->translatedFormat('D, j M Y · H.i') }}
                            </p>
                        @endif
                        <h3 class="timeline__title">
                            Bukti bayar dikirim
                            @if ($booking->payment?->submitted_at)
                                <span class="visually-hidden">(selesai)</span>
                            @endif
                        </h3>
                        @if ($booking->payment)
                            <p class="timeline__text">{{ $booking->payment->method }} sebesar <span class="num">Rp
                                    {{ number_format($totalPaid, 0, ',', '.') }}</span>.</p>
                        @endif
                    </div>
                </li>

                <li class="timeline__item {{ $isPaid ? 'timeline__item--done' : ($isWaiting ? 'timeline__item--current' : '') }}"
                    @if ($isWaiting) aria-current="step" @endif>
                    <span class="timeline__marker" aria-hidden="true">
                        @if ($isPaid)
                            <svg class="icon icon--sm" viewBox="0 0 24 24">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                        @endif
                    </span>
                    <div class="timeline__body">
                        <p class="timeline__meta">
                            @if ($booking->paid_at)
                                <span
                                    class="num">{{ \Carbon\Carbon::parse($booking->paid_at)->translatedFormat('D, j M Y · H.i') }}</span>
                            @else
                                Sekarang · maks. <span class="num">15 menit</span>
                            @endif
                        </p>
                        <h3 class="timeline__title">Verifikasi pembayaran</h3>
                        <p class="timeline__text">Petugas mencocokkan bukti bayar dengan mutasi rekening.</p>
                    </div>
                </li>

                <li class="timeline__item {{ $isPaid ? 'timeline__item--done' : '' }}">
                    <span class="timeline__marker" aria-hidden="true">
                        @if ($isPaid)
                            <svg class="icon icon--sm" viewBox="0 0 24 24">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                        @endif
                    </span>
                    <div class="timeline__body">
                        <h3 class="timeline__title">Tiket dikirim</h3>
                        <p class="timeline__text">Tiket dengan status <strong>Dibayar</strong> dikirim ke WhatsApp dan
                            email, dan bisa dibuka kapan saja di Pesanan saya.</p>
                    </div>
                </li>

                <li
                    class="timeline__item {{ $isHanded ? 'timeline__item--done' : ($isPaid ? 'timeline__item--current' : '') }}">
                    <span class="timeline__marker" aria-hidden="true">
                        @if ($isHanded)
                            <svg class="icon icon--sm" viewBox="0 0 24 24">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                        @endif
                    </span>
                    <div class="timeline__body">
                        <p class="timeline__meta">Paling lambat <span class="num">3 jam</span> sebelum jam ambil</p>
                        <h3 class="timeline__title">Petugas menghubungi Anda</h3>
                        <p class="timeline__text">Konfirmasi jam dan titik serah terima lewat WhatsApp.</p>
                    </div>
                </li>

                <li class="timeline__item {{ $isHanded ? 'timeline__item--done' : '' }}">
                    <span class="timeline__marker" aria-hidden="true">
                        @if ($isHanded)
                            <svg class="icon icon--sm" viewBox="0 0 24 24">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                        @endif
                    </span>
                    <div class="timeline__body">
                        <p class="timeline__meta num">
                            {{ \Carbon\Carbon::parse($booking->pickup_date)->translatedFormat('D, j M Y') }} ·
                            {{ $booking->pickup_time }}</p>
                        <h3 class="timeline__title">Serah terima kendaraan</h3>
                        <p class="timeline__text">Di {{ $booking->location->name ?? $booking->pickup_location }}.
                            Kendaraan dicek bersama petugas dan difoto sebelum dibawa.</p>
                    </div>
                </li>
            </ol>
        </section>

        <aside class="confirm__aside">
            <article class="card">
                <div class="card__body">
                    <p class="eyebrow">Saat serah terima</p>
                    <h2 class="card__title">Yang perlu dibawa</h2>
                    <ul class="bring-list" role="list">
                        <li class="bring-list__item">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="1" />
                                <circle cx="9" cy="11" r="2" />
                                <path d="M6 16c.5-1.5 1.6-2 3-2s2.5.5 3 2M14 10h4M14 13h3" />
                            </svg>
                            <span>KTP asli atas nama penyewa</span>
                        </li>
                        @if (!$booking->with_driver)
                            <li class="bring-list__item">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="1" />
                                    <path d="M7 10h6M7 13h10M7 16h4" />
                                </svg>
                                <span>{{ strtolower($booking->vehicle->type) === 'motor' ? 'SIM C' : 'SIM A' }} asli yang
                                    masih berlaku</span>
                            </li>
                        @endif
                        @if (($booking->vehicle->deposit_amount ?? 0) > 0)
                            <li class="bring-list__item">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <rect x="3" y="6" width="18" height="12" rx="1" />
                                    <circle cx="12" cy="12" r="2.5" />
                                    <path d="M6 9v.01M18 15v.01" />
                                </svg>
                                <span>Deposit tunai <span class="num">Rp
                                        {{ number_format($booking->vehicle->deposit_amount, 0, ',', '.') }}</span>,
                                    dikembalikan saat kendaraan kembali</span>
                            </li>
                        @endif
                        <li class="bring-list__item">
                            <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z" />
                                <path d="M14 7v12" stroke-dasharray="2 2" />
                            </svg>
                            <span>Kode booking <span class="num">{{ $booking->code }}</span> (cetak atau tunjukkan dari
                                HP)</span>
                        </li>
                    </ul>
                </div>
            </article>

            <article class="card">
                <div class="card__body">
                    <p class="eyebrow">Lokasi ambil</p>
                    <h2 class="card__title">{{ $booking->location->name ?? $booking->pickup_location }}</h2>
                    <address class="confirm__address">
                        {{ $booking->location->address ?? config('goevetime.address') }}<br>
                        Buka <span class="num">07.00–21.00</span> setiap hari
                    </address>
                    @if ($booking->location?->maps_url)
                        <a href="{{ $booking->location->maps_url }}" rel="noopener" target="_blank">
                            Buka di Google maps<span class="visually-hidden"> (tab baru)</span>
                        </a>
                    @endif
                </div>
                <div class="card__footer confirm__help">
                    <p>Mau ubah jadwal atau batal? Gratis sampai <span class="num">H-1</span>.</p>
                    <a class="btn btn--secondary btn--sm"
                        href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Goevetime, saya mau tanya pesanan ' . $booking->code) }}">
                        Chat WhatsApp
                    </a>
                </div>
            </article>
        </aside>
    </div>
@endsection
