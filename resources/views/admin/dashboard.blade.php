@extends('layouts.admin')
@section('title', 'Ringkasan')

@push('styles')
    @vite('resources/css/pages/admin-dashboard.css')
@endpush

@section('content')
    <header class="admin-head">
        <div class="admin-head__text">
            {{-- DATA: now()->translatedFormat('l, j F Y') --}}
            <p class="eyebrow num">{{ now()->translatedFormat('l, j F Y') }}</p>
            <h1 class="admin-head__title">Ringkasan</h1>
        </div>
        <div class="admin-head__actions">
            {{-- Laravel: route('admin.vehicles.create') --}}
            <a class="btn btn--primary btn--sm" href="{{ url('/admin/vehicles') }}#form-kendaraan">
                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah kendaraan
            </a>
        </div>
    </header>
    <x-flash />

    {{-- ================================================================== --}}
    {{-- KPI: angka utama hari ini                                          --}}
    {{-- ================================================================== --}}
    <section aria-labelledby="kpi-title">
        <h2 class="visually-hidden" id="kpi-title">Angka utama</h2>
        <ul class="stat-row" role="list">
            <li class="stat stat--action">
                <p class="stat__label">Perlu verifikasi pembayaran</p>
                <p class="stat__value num">{{ $pendingVerificationCount }}</p>
                <p class="stat__meta">Menunggu pemeriksaan bukti bayar</p>
                <a class="stat__link" href="{{ route('admin.bookings.index', ['status' => 'waiting_verification']) }}">
                    Verifikasi sekarang
                    <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            </li>
            <li class="stat">
                <p class="stat__label">Jadwal 24 jam ke depan</p>
                <p class="stat__value num">{{ $upcoming24hCount }}</p>
                <p class="stat__meta">Ambil &amp; kembali hari ini–besok</p>
            </li>
            <li class="stat">
                <p class="stat__label">Unit tersedia</p>
                <p class="stat__value num">{{ $fleetCounts['available'] }} <span class="stat__of">/
                        {{ $fleetCounts['total'] }}</span></p>
                <p class="stat__meta"><span class="num">{{ $fleetCounts['rented'] }}</span> disewa · <span
                        class="num">{{ $fleetCounts['service'] }}</span> servis</p>
            </li>
            <li class="stat">
                <p class="stat__label">Pendapatan {{ now()->translatedFormat('F') }}</p>
                <p class="stat__value num">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                <p class="stat__meta">Dari <span class="num">{{ $monthlyOrderCount }}</span> pesanan lunas</p>
            </li>
        </ul>
    </section>

    {{-- ================================================================== --}}
    {{-- PESANAN TERBARU                                                    --}}
    {{-- ================================================================== --}}
    <section class="admin-panel" aria-labelledby="recent-title">
        <header class="admin-panel__head">
            <h2 class="admin-panel__title" id="recent-title">Pesanan terbaru</h2>
            <a class="admin-panel__link" href="{{ url('/admin/bookings') }}">Semua pesanan</a>
        </header>

        {{-- Tabel bisa digeser ke samping di layar sempit --}}
        <div class="table-wrap" tabindex="0" role="region" aria-labelledby="recent-title">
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
                    @forelse ($recentBookings as $booking)
                        @php
                            $isWaiting =
                                $booking->status === 'pending' && $booking->payment_status === 'waiting_verification';
                            $statusLabel = match (true) {
                                $isWaiting => 'Menunggu verifikasi',
                                $booking->status === 'pending' && $booking->payment_status === 'rejected'
                                    => 'Pembayaran ditolak',
                                $booking->status === 'pending' => 'Menunggu bayar',
                                $booking->status === 'paid' => 'Dibayar',
                                $booking->status === 'active' => 'Berjalan',
                                $booking->status === 'done' => 'Selesai',
                                $booking->status === 'cancelled' => 'Dibatalkan',
                                default => $booking->status,
                            };
                        @endphp
                        <tr @class(['table__row--attention' => $isWaiting])>
                            <td class="table__code num">{{ $booking->code }}</td>
                            <td>{{ $booking->customer_name }}<span class="table__sub num">{{ $booking->phone }}</span>
                            </td>
                            <td>{{ $booking->vehicle?->name ?? '-' }}</td>
                            <td class="num">
                                {{ $booking->pickup_date->translatedFormat('j M') }}–{{ $booking->return_date->translatedFormat('j M') }}
                            </td>
                            <td class="table__num num">Rp
                                {{ number_format($booking->total_with_unique_code, 0, ',', '.') }}</td>
                            <td><span class="badge badge--{{ $booking->status }}">{{ $statusLabel }}</span></td>
                            <td class="table__action">
                                @if ($isWaiting)
                                    <a class="btn btn--primary btn--sm"
                                        href="{{ route('admin.bookings.index') }}#{{ $booking->code }}">
                                        Verifikasi<span class="visually-hidden"> {{ $booking->code }}</span>
                                    </a>
                                @else
                                    <a href="{{ route('admin.bookings.show', $booking) }}">
                                        Lihat<span class="visually-hidden"> {{ $booking->code }}</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="dash-grid">
        {{-- ================================================================ --}}
        {{-- JADWAL 24 JAM                                                    --}}
        {{-- ================================================================ --}}
        <section class="admin-panel" aria-labelledby="agenda-title">
            <header class="admin-panel__head">
                <h2 class="admin-panel__title" id="agenda-title">Jadwal 24 jam ke depan</h2>
            </header>
            <ol class="agenda" role="list">
                @forelse ($upcomingBookings as $booking)
                    @php $isReturn = $booking->status === 'active'; @endphp
                    <li class="agenda__item">
                        <p class="agenda__time num">
                            {{ substr((string) $booking->pickup_time, 0, 5) }}
                            <span class="agenda__day">
                                {{ ($isReturn ? $booking->return_date : $booking->pickup_date)->isToday() ? 'Hari ini' : 'Besok' }}
                            </span>
                        </p>
                        <div class="agenda__body">
                            <p class="agenda__type {{ $isReturn ? 'agenda__type--return' : 'agenda__type--pickup' }}">
                                <svg class="icon icon--sm" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="{{ $isReturn ? 'M19 12H5M11 6l-6 6 6 6' : 'M5 12h14M13 6l6 6-6 6' }}" />
                                </svg>
                                {{ $isReturn ? 'Kembali' : 'Ambil' }}
                            </p>
                            <p class="agenda__vehicle">
                                {{ $booking->vehicle?->name }} <span
                                    class="num">{{ $booking->vehicle?->plate_number }}</span>
                            </p>
                            <p class="agenda__meta">
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                    class="num">{{ $booking->code }}</a>
                                · {{ $booking->location?->name }}
                            </p>
                        </div>
                    </li>
                @empty
                    <li class="agenda__item">
                        <p>Tidak ada jadwal ambil atau kembali dalam 24 jam ke depan.</p>
                    </li>
                @endforelse
            </ol>
        </section>

        <section class="admin-panel" aria-labelledby="fleet-title">
            <header class="admin-panel__head">
                <h2 class="admin-panel__title" id="fleet-title">Status armada</h2>
                <p class="admin-panel__note"><span class="num">{{ $fleetCounts['available'] }}</span> dari <span
                        class="num">{{ $fleetCounts['total'] }}</span> unit tersedia</p>
            </header>

            <ul class="fleet-legend" role="list" aria-label="Keterangan warna">
                <li class="fleet-legend__item"><span class="fleet-legend__swatch fleet-legend__swatch--available"
                        aria-hidden="true"></span>Tersedia</li>
                <li class="fleet-legend__item"><span class="fleet-legend__swatch fleet-legend__swatch--rented"
                        aria-hidden="true"></span>Disewa</li>
                <li class="fleet-legend__item"><span class="fleet-legend__swatch fleet-legend__swatch--service"
                        aria-hidden="true"></span>Servis</li>
            </ul>

            <dl class="fleet">
                @foreach ($fleetByType as $row)
                    @php
                        $total = max(1, $row['total']);
                        $wAvail = round(($row['available'] / $total) * 100, 3);
                        $wRent = round(($row['rented'] / $total) * 100, 3);
                        $wServ = round(($row['service'] / $total) * 100, 3);
                    @endphp
                    <div class="fleet__row">
                        <dt class="fleet__name">{{ $row['label'] }}</dt>
                        <dd class="fleet__figure">
                            <span class="num">{{ $row['available'] }}</span> / <span
                                class="num">{{ $row['total'] }}</span> tersedia
                            <span class="fleet__detail"><span class="num">{{ $row['rented'] }}</span> disewa · <span
                                    class="num">{{ $row['service'] }}</span> servis</span>
                        </dd>
                        <dd class="fleet__bar">
                            <svg class="segbar" width="100%" height="8" role="img"
                                aria-label="{{ $row['label'] }}: {{ $row['available'] }} tersedia, {{ $row['rented'] }} disewa, {{ $row['service'] }} servis dari {{ $row['total'] }} unit">
                                <rect class="segbar__part segbar__part--available" x="0%" y="0"
                                    width="{{ $wAvail }}%" height="8" rx="4" />
                                <rect class="segbar__part segbar__part--rented" x="{{ $wAvail }}%" y="0"
                                    width="{{ $wRent }}%" height="8" rx="4" />
                                <rect class="segbar__part segbar__part--service" x="{{ $wAvail + $wRent }}%" y="0"
                                    width="{{ $wServ }}%" height="8" rx="4" />
                            </svg>
                        </dd>
                    </div>
                @endforeach
            </dl>

            {{-- DATA: kendaraan berstatus servis --}}
            <p class="admin-panel__foot">
                @if ($serviceVehicles->isNotEmpty())
                    Servis:
                    @foreach ($serviceVehicles as $sv)
                        {{ $sv->name }} <span class="num">{{ $sv->plate_number }}</span>
                        @if ($sv->service_note)
                            ({{ $sv->service_note }})
                        @endif{{ !$loop->last ? ', ' : '.' }}
                    @endforeach
                @else
                    Tidak ada unit yang sedang diservis.
                @endif
                <a href="{{ route('admin.vehicles.index', ['status' => 'service']) }}">Kelola</a>
            </p>
        </section>
    </div>
@endsection
