@extends('layouts.admin')
@section('title', 'Pesanan')

@push('styles')
    @vite('resources/css/pages/admin-pesanan.css')
@endpush

@section('content')
    <header class="admin-head">
        <div class="admin-head__text">
            {{-- DATA: now()->translatedFormat('l, j F Y') --}}
            <p class="eyebrow num">{{ now()->translatedFormat('l, j F Y') }}</p>
            <h1 class="admin-head__title">Pesanan</h1>
        </div>
    </header>

    <x-flash />

    @if ($errors->any())
        <div class="notice notice--warn" role="alert">
            <div class="notice__body">
                <p class="notice__title">Periksa kembali isian Anda</p>
                <p>{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    {{-- ================================================================== --}}
    {{-- VERIFIKASI PEMBAYARAN                                              --}}
    {{-- Urut dari yang paling lama menunggu. Target verifikasi 15 menit    --}}
    {{-- (dijanjikan ke penyewa di konfirmasi.html).                        --}}
    {{-- id kartu = kode booking -> tombol "Verifikasi" di dasbor & tabel.  --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" id="verifikasi" aria-labelledby="verify-title">
        @php
            $verifyTarget = (int) config('goevetime.verify_target_minutes', 15);
            $deadlineHours = (int) config('goevetime.payment_deadline_hours', 2);
        @endphp

        <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="verify-title">Perlu verifikasi pembayaran</h2>
            <p class="admin-panel__note">
                <span class="num">{{ $pendingVerifications->count() }}</span> bukti bayar · target
                <span class="num">{{ $verifyTarget }} menit</span> per bukti
            </p>
        </header>

        @if ($pendingVerifications->isNotEmpty())
            <ol class="verify-list" role="list">
                @foreach ($pendingVerifications as $booking)
                    @php
                        $payment = $booking->payment;
                        $submittedAt = $payment?->submitted_at ?? $booking->updated_at;
                        $waitMinutes = (int) $submittedAt->diffInMinutes(now());
                        $isLate = $waitMinutes > $verifyTarget;

                        $methodLabel = match ($payment?->method) {
                            'bank_transfer', 'transfer' => 'Transfer ' . strtoupper((string) $payment->provider),
                            'ewallet' => 'E-wallet · ' . strtoupper((string) $payment->provider),
                            'qris' => 'QRIS',
                            default => strtoupper((string) ($payment?->provider ?? ($payment?->method ?? '-'))),
                        };

                        $channelName = match ($payment?->method) {
                            'bank_transfer', 'transfer' => 'mutasi ' . strtoupper((string) $payment->provider),
                            'ewallet' => 'riwayat ' . strtoupper((string) $payment->provider),
                            'qris' => 'laporan QRIS',
                            default => 'mutasi rekening',
                        };

                        $formattedTotal = number_format($booking->total_with_unique_code, 0, ',', '.');
                        $amountPrefix = substr($formattedTotal, 0, -3);
                        $uniqueDigits = substr($formattedTotal, -3);

                        $proofUrl = route('admin.bookings.payment.proof', $booking);
                        $isPdf = $payment?->proof_mime === 'application/pdf';
                        $extLabel = strtoupper(
                            str_replace(
                                ['image/', 'application/', 'jpeg'],
                                ['', '', 'jpg'],
                                (string) ($payment?->proof_mime ?? 'file'),
                            ),
                        );
                        $sizeLabel = $payment?->proof_size
                            ? number_format((int) ceil($payment->proof_size / 1024), 0, ',', '.') . ' KB'
                            : null;
                        $payerDiffers =
                            $payment?->payer_name &&
                            strcasecmp(trim($payment->payer_name), trim($booking->customer_name)) !== 0;
                    @endphp
                    <li>
                        <article class="verify {{ $isLate ? 'verify--late' : '' }}" id="{{ $booking->code }}"
                            aria-labelledby="verify-{{ $booking->id }}-title">
                            <header class="verify__head">
                                <h3 class="verify__code num" id="verify-{{ $booking->id }}-title">
                                    <a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->code }}</a>
                                </h3>
                                <span class="badge badge--pending">Menunggu verifikasi</span>
                                <p class="verify__wait {{ $isLate ? 'verify__wait--late' : '' }}">
                                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="12" cy="12" r="8" />
                                        <path d="M12 8v4l3 2" />
                                    </svg>
                                    <span>
                                        Menunggu <span class="num">{{ $waitMinutes }}
                                            menit</span>{{ $isLate ? ', lewat target' : '' }}
                                    </span>
                                </p>
                            </header>

                            <div class="verify__body">
                                <a class="verify__proof" href="{{ $proofUrl }}" target="_blank" rel="noopener">
                                    <img class="verify__proof-image"
                                        src="{{ $isPdf ? asset('assets/img/placeholder-bukti.svg') : $proofUrl }}"
                                        alt="Bukti bayar {{ $booking->code }}" width="160" height="200"
                                        loading="lazy">
                                    <span class="verify__proof-label">
                                        Buka bukti<span class="visually-hidden"> {{ $booking->code }} di tab
                                            baru</span>
                                    </span>
                                    @if ($sizeLabel)
                                        <span class="verify__proof-meta num">{{ $extLabel }} ·
                                            {{ $sizeLabel }}</span>
                                    @endif
                                </a>

                                <dl class="verify__facts">
                                    <div class="verify__fact">
                                        <dt class="eyebrow">Penyewa</dt>
                                        <dd>{{ $booking->customer_name }} <span
                                                class="verify__sub num">{{ $booking->phone }}</span></dd>
                                    </div>
                                    <div class="verify__fact">
                                        <dt class="eyebrow">Kendaraan</dt>
                                        <dd>
                                            {{ $booking->vehicle?->name ?? 'Unit dihapus' }}
                                            @if ($booking->vehicle?->plate_number)
                                                <span class="verify__sub num">{{ $booking->vehicle->plate_number }}</span>
                                            @endif
                                        </dd>
                                    </div>
                                    <div class="verify__fact">
                                        <dt class="eyebrow">Jadwal ambil</dt>
                                        <dd>
                                            <span
                                                class="num">{{ $booking->pickup_date->translatedFormat('D, j M') }}</span>
                                            <span class="verify__sub">Jam <span
                                                    class="num">{{ substr((string) $booking->pickup_time, 0, 5) }}</span></span>
                                        </dd>
                                    </div>
                                    <div class="verify__fact">
                                        <dt class="eyebrow">Metode</dt>
                                        <dd>{{ $methodLabel }}</dd>
                                    </div>
                                    <div class="verify__fact">
                                        <dt class="eyebrow">Nama pengirim</dt>
                                        <dd>
                                            {{ $payment?->payer_name ?? '-' }}
                                            @if ($payerDiffers)
                                                <span class="verify__sub">Beda dengan nama penyewa</span>
                                            @endif
                                        </dd>
                                    </div>
                                    <div class="verify__fact">
                                        <dt class="eyebrow">Harus diterima</dt>
                                        <dd class="verify__amount num">
                                            Rp {{ $amountPrefix }}<mark class="verify__unique">{{ $uniqueDigits }}</mark>
                                            <span class="visually-hidden"> (kode unik {{ $uniqueDigits }})</span>
                                        </dd>
                                    </div>
                                </dl>

                                <div class="verify__actions">
                                    <form class="verify__approve" method="POST"
                                        action="{{ route('admin.bookings.payment.approve', $booking) }}">
                                        @csrf
                                        <label class="check">
                                            <input class="check__input" type="checkbox" name="amount_matched" value="1"
                                                required>
                                            <span class="check__text">
                                                <span>Nominal dan kode unik <span class="num">{{ $uniqueDigits }}</span>
                                                    cocok dengan {{ $channelName }}</span>
                                            </span>
                                        </label>
                                        <button class="btn btn--primary btn--block" type="submit">Terima
                                            pembayaran</button>
                                    </form>

                                    <details class="verify__reject">
                                        <summary class="btn btn--ghost btn--sm btn--block">Tolak pembayaran</summary>
                                        <form class="verify__reject-form" method="POST"
                                            action="{{ route('admin.bookings.payment.reject', $booking) }}">
                                            @csrf
                                            <div class="field">
                                                <label class="field__label" for="reason-{{ $booking->id }}">Alasan
                                                    <span class="field__required" aria-hidden="true">*</span></label>
                                                <div class="field__select">
                                                    <select class="field__input" id="reason-{{ $booking->id }}"
                                                        name="rejection_reason" required>
                                                        <option value="" selected disabled>Pilih alasan</option>
                                                        <option value="amount_mismatch">Nominal tidak sesuai</option>
                                                        <option value="not_received">Dana belum masuk</option>
                                                        <option value="unreadable">Bukti tidak terbaca</option>
                                                        <option value="other">Lainnya</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="field">
                                                <label class="field__label" for="note-{{ $booking->id }}">Pesan
                                                    untuk penyewa</label>
                                                <textarea class="field__input field__input--textarea" id="note-{{ $booking->id }}" name="rejection_note"
                                                    rows="2" maxlength="500" aria-describedby="note-{{ $booking->id }}-hint"></textarea>
                                                <p class="field__hint" id="note-{{ $booking->id }}-hint">Wajib diisi
                                                    jika memilih
                                                    alasan Lainnya. Penyewa bisa unggah ulang sebelum batas bayar.</p>
                                            </div>
                                            <button class="btn btn--secondary btn--sm" type="submit">Kirim
                                                penolakan</button>
                                        </form>
                                    </details>
                                </div>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ol>
        @else
            <div class="empty-state">
                <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12l5 5 9-10" />
                </svg>
                <p class="empty-state__title">Semua pembayaran sudah diperiksa</p>
                <p>Bukti bayar baru akan muncul di sini begitu penyewa mengunggahnya.</p>
            </div>
        @endif

        <p class="admin-panel__foot">
            Diterima: status jadi <strong>Dibayar</strong> dan pesanan siap serah terima.
            Ditolak: penyewa bisa unggah ulang sebelum batas bayar <span class="num">{{ $deadlineHours }}
                jam</span>.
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
            <p class="admin-panel__note"><span class="num">{{ $monthlyBookingCount }}</span> pesanan bulan ini</p>
        </header>

        <div class="admin-toolbar admin-toolbar--stack">
            @php
                $activeStatus = request('status');
                $baseQuery = array_filter([
                    'schedule' => request('schedule'),
                    'q' => request('q'),
                ]);
                $tabs = [
                    '' => ['label' => 'Semua', 'count' => $statusCounts['all']],
                    'waiting_verification' => [
                        'label' => 'Perlu verifikasi',
                        'count' => $statusCounts['waiting_verification'],
                    ],
                    'pending' => ['label' => 'Menunggu bayar', 'count' => $statusCounts['pending']],
                    'paid' => ['label' => 'Dibayar', 'count' => $statusCounts['paid']],
                    'active' => ['label' => 'Berjalan', 'count' => $statusCounts['active']],
                    'done' => ['label' => 'Selesai', 'count' => $statusCounts['done']],
                    'cancelled' => ['label' => 'Batal', 'count' => $statusCounts['cancelled']],
                ];
            @endphp
            <nav class="tabs" aria-label="Filter status pesanan">
                <ul class="tabs__list" role="list">
                    @foreach ($tabs as $statusKey => $tab)
                        @php
                            $tabParams =
                                $statusKey === '' ? $baseQuery : array_merge($baseQuery, ['status' => $statusKey]);
                            $isCurrent = $statusKey === '' ? !$activeStatus : $activeStatus === $statusKey;
                        @endphp
                        <li>
                            <a class="tabs__link" href="{{ route('admin.bookings.index', $tabParams) }}"
                                @if ($isCurrent) aria-current="page" @endif>
                                {{ $tab['label'] }} <span class="tabs__count num">{{ $tab['count'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <form class="admin-search" method="GET" action="{{ route('admin.bookings.index') }}" role="search">
                @if ($activeStatus)
                    <input type="hidden" name="status" value="{{ $activeStatus }}">
                @endif

                <div class="field__select admin-search__filter">
                    <label class="visually-hidden" for="schedule">Jadwal</label>
                    <select class="field__input" id="schedule" name="schedule">
                        <option value="" @selected(!request('schedule'))>Semua jadwal</option>
                        <option value="today_pickup" @selected(request('schedule') === 'today_pickup')>Ambil hari ini</option>
                        <option value="today_return" @selected(request('schedule') === 'today_return')>Kembali hari ini</option>
                        <option value="tomorrow_pickup" @selected(request('schedule') === 'tomorrow_pickup')>Ambil besok</option>
                    </select>
                </div>

                <label class="visually-hidden" for="q">Cari kode booking, nama, atau nomor HP</label>
                <input class="field__input admin-search__input" type="search" id="q" name="q"
                    value="{{ request('q') }}" placeholder="Kode, nama, atau no. HP" autocomplete="off">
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
                    @forelse ($bookings as $booking)
                        @php
                            $isWaitingVerify =
                                $booking->status === 'pending' && $booking->payment_status === 'waiting_verification';

                            $statusLabel = match (true) {
                                $isWaitingVerify => 'Menunggu verifikasi',
                                $booking->status === 'pending' && $booking->payment_status === 'rejected'
                                    => 'Bukti ditolak',
                                $booking->status === 'pending' => 'Menunggu bayar',
                                $booking->status === 'paid' => 'Dibayar',
                                $booking->status === 'active' => 'Berjalan',
                                $booking->status === 'done' => 'Selesai',
                                $booking->status === 'cancelled' => 'Dibatalkan',
                                default => ucfirst((string) $booking->status),
                            };

                            $provider = strtoupper(
                                (string) ($booking->payment?->provider ?? ($booking->payment?->method ?? '')),
                            );
                            $statusSub = match (true) {
                                $isWaitingVerify => ($provider ?: 'Bukti') .
                                    ' · bukti ' .
                                    ($booking->payment?->submitted_at?->format('H.i') ?? '-'),
                                $booking->status === 'pending' && $booking->payment_status === 'rejected'
                                    => 'Ditolak · batas ' . ($booking->payment_deadline?->format('H.i') ?? '-'),
                                $booking->status === 'pending' => 'Belum bayar · batas ' .
                                    ($booking->payment_deadline?->format('H.i') ?? '-'),
                                in_array($booking->status, ['paid', 'active', 'done'], true) => ($provider
                                    ? "{$provider} · "
                                    : '') .
                                    'diverifikasi ' .
                                    ($booking->paid_at?->translatedFormat('j M') ?? '-'),
                                $booking->status === 'cancelled' => match ($booking->cancel_reason) {
                                    'expired' => 'Lewat batas bayar',
                                    'customer' => 'Dibatalkan penyewa',
                                    'admin' => 'Dibatalkan petugas',
                                    default => 'Dibatalkan',
                                },
                                default => '',
                            };

                            $scheduleRange = $booking->pickup_date->isSameMonth($booking->return_date)
                                ? $booking->pickup_date->format('j') .
                                    '–' .
                                    $booking->return_date->translatedFormat('j M')
                                : $booking->pickup_date->translatedFormat('j M') .
                                    '–' .
                                    $booking->return_date->translatedFormat('j M');
                        @endphp
                        <tr
                            @if ($isWaitingVerify) class="table__row--attention" @else id="{{ $booking->code }}" @endif>
                            <td class="table__code num">
                                <a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->code }}</a>
                            </td>
                            <td>
                                {{ $booking->customer_name }}
                                <span class="table__sub num">{{ $booking->phone }}</span>
                            </td>
                            <td>
                                {{ $booking->vehicle?->name ?? 'Unit dihapus' }}
                                @if ($booking->vehicle?->plate_number)
                                    <span class="table__sub num">{{ $booking->vehicle->plate_number }}</span>
                                @endif
                            </td>
                            <td class="num">
                                {{ $scheduleRange }}
                                <span class="table__sub">
                                    @if (in_array($booking->status, ['active', 'done'], true))
                                        Kembali {{ $booking->return_date->translatedFormat('j M') }}
                                    @else
                                        Ambil {{ substr((string) $booking->pickup_time, 0, 5) }}
                                    @endif
                                </span>
                            </td>
                            <td class="table__num num">
                                Rp {{ number_format($booking->total_with_unique_code, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge badge--{{ $booking->status }}">{{ $statusLabel }}</span>
                                @if ($statusSub)
                                    <span class="table__sub">{{ $statusSub }}</span>
                                @endif
                            </td>
                            <td class="table__action">
                                @if ($isWaitingVerify)
                                    <a class="btn btn--primary btn--sm" href="#{{ $booking->code }}">
                                        Verifikasi<span class="visually-hidden"> {{ $booking->code }}</span>
                                    </a>
                                @elseif ($booking->status === 'pending')
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" x-data
                                        @submit="if (!confirm(@js("Batalkan {$booking->code}? Unit akan dilepas kembali ke katalog."))) $event.preventDefault()">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn--ghost btn--sm" type="submit">
                                            Batalkan<span class="visually-hidden"> {{ $booking->code }}</span>
                                        </button>
                                    </form>
                                @elseif ($booking->status === 'paid')
                                    <a class="btn btn--secondary btn--sm"
                                        href="{{ route('admin.bookings.show', $booking) }}#serah-terima">
                                        Serah terima<span class="visually-hidden"> {{ $booking->code }}</span>
                                    </a>
                                @elseif ($booking->status === 'active')
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" x-data
                                        @submit="if (!confirm(@js("Selesaikan {$booking->code}? Pastikan kendaraan sudah diperiksa dan deposit dikembalikan."))) $event.preventDefault()">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="done">
                                        <button class="btn btn--secondary btn--sm" type="submit">
                                            Selesaikan<span class="visually-hidden"> {{ $booking->code }}</span>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <svg class="icon empty-state__icon" viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="11" cy="11" r="6" />
                                        <path d="M20 20l-4.5-4.5" />
                                    </svg>
                                    <p class="empty-state__title">Tidak ada pesanan yang cocok</p>
                                    <p>Periksa lagi kode booking atau nomor HP, atau pilih tab
                                        <a href="{{ route('admin.bookings.index') }}">Semua</a>.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-pager">
            @if ($bookings->total() > 0)
                <p class="admin-pager__count">
                    Menampilkan <span class="num">{{ $bookings->firstItem() }}–{{ $bookings->lastItem() }}</span>
                    dari <span class="num">{{ $bookings->total() }}</span> pesanan
                </p>

                {{ $bookings->withQueryString()->links('vendor.pagination.pagination') }}
            @endif
        </div>
    </section>
@endsection
