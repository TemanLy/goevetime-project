@extends('layouts.frontend')

@section('title', 'Pesanan Saya')
@section('description', 'Riwayat dan status pesanan sewa kendaraan Anda di Goevetime.')

@push('styles')
    @vite('resources/css/pages/pesanan.css')
@endpush

@section('content')
    <header class="page-head">
        <div class="container page-head__inner">
            <p class="page-head__eyebrow eyebrow">Akun · {{ auth()->user()->name }}</p>
            <h1 class="page-head__title">Pesanan saya</h1>
            <p class="page-head__lead">Status pesanan diperbarui otomatis. Tiket bisa dibuka dan dicetak dari sini kapan
                saja.</p>
        </div>
    </header>

    <div class="container orders">

        @if (session('status'))
            <div class="notice notice--ok" role="status">
                <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <div class="notice__body">
                    <p>{{ session('status') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="notice notice--warn" role="alert">
                <svg class="icon notice__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="8" />
                    <path d="M12 8v4.5M12 16v.01" />
                </svg>
                <div class="notice__body">
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="orders__toolbar">
            <nav class="tabs" aria-label="Filter status pesanan">
                @php
                    $currentStatus = request('status');
                    $tabs = [
                        null => ['label' => 'Semua', 'count' => $statusCounts['all'] ?? 0],
                        'pending' => ['label' => 'Menunggu bayar', 'count' => $statusCounts['pending'] ?? 0],
                        'paid' => ['label' => 'Dibayar', 'count' => $statusCounts['paid'] ?? 0],
                        'active' => ['label' => 'Berjalan', 'count' => $statusCounts['active'] ?? 0],
                        'done' => ['label' => 'Selesai', 'count' => $statusCounts['done'] ?? 0],
                        'cancelled' => ['label' => 'Batal', 'count' => $statusCounts['cancelled'] ?? 0],
                    ];
                @endphp
                <ul class="tabs__list" role="list">
                    @foreach ($tabs as $key => $tab)
                        <li>
                            <a class="tabs__link"
                                href="{{ $key ? route('bookings.index', ['status' => $key]) : route('bookings.index') }}"
                                @if ($currentStatus === $key) aria-current="page" @endif>
                                {{ $tab['label'] }} <span class="tabs__count num">{{ $tab['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form class="orders__search" method="GET" action="{{ route('bookings.index') }}" role="search">
                @if (request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <label class="visually-hidden" for="q">Cari kode booking</label>
                <input class="field__input orders__search-input num" type="search" id="q" name="q"
                    value="{{ request('q') }}" placeholder="LJR-2611-0042" autocomplete="off">
                <button class="btn btn--secondary" type="submit">
                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="6" />
                        <path d="M20 20l-4.5-4.5" />
                    </svg>
                    Cari
                </button>
            </form>
        </div>

        <section class="orders__list" aria-labelledby="orders-title">
            <h2 class="visually-hidden" id="orders-title">Daftar pesanan</h2>
            <p class="orders__count" aria-live="polite"><span class="num">{{ $bookings->total() }}</span> pesanan,
                terbaru di atas</p>

            @php
                $rejectionLabels = [
                    'amount_mismatch' => 'nominal tidak sesuai',
                    'not_received' => 'dana belum masuk',
                    'unreadable' => 'bukti tidak terbaca',
                    'other' => 'lainnya',
                ];
                $waNumber = preg_replace('/\D/', '', config('goevetime.whatsapp', '6281274001234'));
            @endphp

            @forelse ($bookings as $booking)
                @php
                    $badgeClass = match ($booking->status) {
                        'paid' => 'badge--paid',
                        'active' => 'badge--active',
                        'done' => 'badge--done',
                        'cancelled' => 'badge--cancelled',
                        default => 'badge--pending',
                    };

                    $badgeLabel = match (true) {
                        $booking->status === 'pending' && $booking->payment_status === 'rejected'
                            => 'Pembayaran ditolak',
                        $booking->status === 'pending' && $booking->payment_status === 'waiting_verification'
                            => 'Menunggu verifikasi',
                        $booking->status === 'pending' => 'Menunggu bayar',
                        $booking->status === 'paid' => 'Dibayar',
                        $booking->status === 'active' => 'Berjalan',
                        $booking->status === 'done' => 'Selesai',
                        $booking->status === 'cancelled' => 'Dibatalkan',
                        default => ucfirst($booking->status),
                    };

                    $totalLabel = match (true) {
                        $booking->status === 'pending' && $booking->payment_status !== 'waiting_verification'
                            => 'Total bayar',
                        $booking->status === 'cancelled' => 'Total',
                        default => 'Total dibayar',
                    };
                @endphp

                <article class="ticket ticket--compact" aria-labelledby="code-{{ $booking->code }}">
                    <div class="ticket__body">
                        <div class="ticket__main">
                            <header class="ticket__header">
                                <p class="eyebrow">
                                    {{ ucfirst($booking->vehicle->type) }} · {{ $booking->duration_days }}
                                    hari{{ $booking->with_driver ? ' · dengan sopir' : '' }}
                                </p>
                                <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
                            </header>

                            <h3 class="ticket__vehicle">{{ $booking->vehicle->name }}</h3>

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
                                    <dd class="ticket__value">{{ $booking->location->name }}</dd>
                                </div>
                            </dl>

                            @if ($booking->status === 'pending' && $booking->payment_status === 'rejected')
                                <p class="ticket__note ticket__note--warn">
                                    <strong>Bukti bayar ditolak:
                                        {{ $rejectionLabels[$booking->payment?->rejection_reason] ?? 'lainnya' }}.</strong>
                                    @if ($booking->payment?->rejection_note)
                                        Catatan petugas: “{{ $booking->payment->rejection_note }}”
                                    @endif
                                    @if ($booking->payment_deadline)
                                        Unggah ulang sebelum <span
                                            class="num">{{ \Carbon\Carbon::parse($booking->payment_deadline)->translatedFormat('D, j M Y · H.i') }}</span>.
                                    @endif
                                </p>
                            @elseif ($booking->status === 'pending' && $booking->payment_status === 'waiting_verification')
                                <p class="ticket__note">
                                    Bukti bayar terkirim
                                    @if ($booking->payment?->submitted_at)
                                        <span
                                            class="num">{{ \Carbon\Carbon::parse($booking->payment->submitted_at)->translatedFormat('j M · H.i') }}</span>,
                                    @endif
                                    sedang dicek petugas.
                                </p>
                            @elseif ($booking->status === 'pending' && $booking->payment_deadline)
                                <p class="ticket__note ticket__note--pending">
                                    Bayar sebelum <span
                                        class="num">{{ \Carbon\Carbon::parse($booking->payment_deadline)->translatedFormat('D, j M Y · H.i') }}</span>
                                    atau pesanan dibatalkan otomatis.
                                </p>
                            @elseif ($booking->status === 'active')
                                <p class="ticket__note ticket__note--pending">
                                    Kembalikan <span
                                        class="num">{{ \Carbon\Carbon::parse($booking->return_date)->translatedFormat('D, j M Y') }}
                                        · {{ $booking->pickup_time }}</span>.
                                    Terlambat dikenai <span class="num">Rp 10.000/jam</span>.
                                </p>
                            @elseif ($booking->status === 'cancelled')
                                <p class="ticket__note ticket__note--warn">
                                    {{ $booking->cancellation_reason ?? 'Dibatalkan otomatis: tidak dibayar sampai batas waktu.' }}
                                </p>
                            @endif
                        </div>

                        <div class="ticket__tear" aria-hidden="true"></div>

                        <div class="ticket__stub">
                            <div class="ticket__stub-group">
                                <p class="eyebrow">Kode booking</p>
                                <p class="ticket__code num" id="code-{{ $booking->code }}">{{ $booking->code }}</p>
                            </div>
                            <div class="ticket__stub-group">
                                <p class="eyebrow">{{ $totalLabel }}</p>
                                <p class="ticket__total num">Rp
                                    {{ number_format($booking->total_with_unique_code, 0, ',', '.') }}</p>
                            </div>
                            <div class="ticket__actions">
                                @if ($booking->status === 'pending' && in_array($booking->payment_status, ['rejected', 'unpaid', null], true))
                                    <a class="btn btn--primary btn--sm btn--block"
                                        href="{{ route('bookings.payment', $booking) }}">
                                        {{ $booking->payment_status === 'rejected' ? 'Unggah ulang bukti' : 'Bayar sekarang' }}
                                    </a>
                                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" x-data
                                        @submit="if (!confirm('Batalkan pesanan {{ $booking->code }}?')) $event.preventDefault()">
                                        @csrf
                                        <button class="btn btn--ghost btn--sm btn--block" type="submit">Batalkan</button>
                                    </form>
                                @elseif ($booking->status === 'pending' && $booking->payment_status === 'waiting_verification')
                                    <a class="btn btn--secondary btn--sm btn--block"
                                        href="{{ route('bookings.show', $booking) }}">Lihat tiket</a>
                                @elseif ($booking->status === 'active')
                                    <a class="btn btn--primary btn--sm btn--block"
                                        href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Perpanjang sewa ' . $booking->code) }}"
                                        rel="noopener">
                                        Perpanjang sewa
                                    </a>
                                    <a class="btn btn--ghost btn--sm btn--block"
                                        href="{{ route('bookings.show', $booking) }}">Lihat tiket</a>
                                @elseif ($booking->status === 'paid')
                                    <a class="btn btn--secondary btn--sm btn--block"
                                        href="{{ route('bookings.show', $booking) }}">Lihat tiket</a>
                                    <a class="btn btn--ghost btn--sm btn--block"
                                        href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Ubah jadwal ' . $booking->code) }}"
                                        rel="noopener">
                                        Ubah jadwal
                                    </a>
                                @else
                                    <a class="btn btn--secondary btn--sm btn--block"
                                        href="{{ route('vehicles.show', $booking->vehicle) }}">Sewa lagi</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 7h16v4a2 2 0 0 0 0 4v4H4v-4a2 2 0 0 0 0-4z" />
                        <path d="M14 7v12" stroke-dasharray="2 2" />
                    </svg>
                    <h3 class="empty-state__title">Belum ada pesanan</h3>
                    <p>Pesanan yang Anda buat akan muncul di sini lengkap dengan tiket dan statusnya.</p>
                    <a class="btn btn--primary" href="{{ route('vehicles.index') }}">Cari kendaraan</a>
                </div>
            @endforelse

            {{ $bookings->withQueryString()->links('vendor.pagination.pagination') }}
        </section>
    </div>
@endsection
